<?php
/**
 * Login & Register dashboard tab (General, Login Form, Register Form).
 *
 * @package Nexvio_For_WooCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Nexvio_Login_Register_Admin {

	public static function init() {
		add_action( 'admin_post_nexvio_save_login_register', array( __CLASS__, 'save' ) );
		add_action( 'wp_ajax_nexvio_lr_preview', array( __CLASS__, 'ajax_preview' ) );
	}

	public static function enqueue() {
		wp_enqueue_style( 'nexvio-lr-admin', NEXVIO_URL . 'admin/assets/login-register.css', array( 'nexvio-admin' ), Nexvio_Plugin::ver( 'admin/assets/login-register.css' ) );
		wp_enqueue_script( 'nexvio-lr-admin', NEXVIO_URL . 'admin/assets/login-register.js', array( 'jquery', 'wp-color-picker', 'nexvio-admin' ), Nexvio_Plugin::ver( 'admin/assets/login-register.js' ), true );
		$s = Nexvio_Login_Register::all();
		wp_localize_script(
			'nexvio-lr-admin',
			'NEXVIO_LR_ADMIN',
			array(
				'ajax'   => admin_url( 'admin-ajax.php' ),
				'nonce'  => wp_create_nonce( 'nexvio_admin' ),
				'css'    => NEXVIO_URL . 'assets/css/login-register.css?ver=' . Nexvio_Plugin::ver( 'assets/css/login-register.css' ),
				'fields' => $s['fields'],
				'types'  => Nexvio_Login_Register::field_types(),
				'i18n'   => array(
					'newField'    => __( 'New field', 'nexvio' ),
					'empty'       => __( 'No fields yet. Add one below.', 'nexvio' ),
					'label'       => __( 'Field label', 'nexvio' ),
					'name'        => __( 'Field name', 'nexvio' ),
					'nameHelp'    => __( 'Letters, numbers and underscores. Used to save the value in the user account.', 'nexvio' ),
					'type'        => __( 'Field type', 'nexvio' ),
					'placeholder' => __( 'Placeholder', 'nexvio' ),
					'default'     => __( 'Default value', 'nexvio' ),
					'help'        => __( 'Help text', 'nexvio' ),
					'options'     => __( 'Options', 'nexvio' ),
					'optionsHelp' => __( 'One option per line. Use value|Label to show a different label.', 'nexvio' ),
					'required'    => __( 'Required', 'nexvio' ),
					'enabled'     => __( 'Show this field', 'nexvio' ),
					'confirm'     => __( 'Ask to confirm the password', 'nexvio' ),
					'up'          => __( 'Move up', 'nexvio' ),
					'down'        => __( 'Move down', 'nexvio' ),
					'remove'      => __( 'Remove field', 'nexvio' ),
					'edit'        => __( 'Edit', 'nexvio' ),
					'close'       => __( 'Close', 'nexvio' ),
					'locked'      => __( 'The email field is needed to create the account, so it cannot be removed.', 'nexvio' ),
					'confirmDel'  => __( 'Remove this field?', 'nexvio' ),
					'drag'        => __( 'Drag to reorder', 'nexvio' ),
					'previewErr'  => __( 'The preview could not be loaded.', 'nexvio' ),
					'saveErr'     => __( 'Please fill in the field names correctly before saving.', 'nexvio' ),
				),
			)
		);
	}

	private static function thumb( $n ) {
		return '<span class="nxlra-th nxlra-th--' . (int) $n . '" aria-hidden="true"><i class="a"></i><i class="b"></i><i class="c"></i><i class="d"></i><i class="e"></i></span>';
	}

	private static function grid( $key, $current ) {
		echo '<div class="nxlra-grid" role="radiogroup" data-for="' . esc_attr( $key ) . '" aria-label="' . esc_attr__( 'Design template', 'nexvio' ) . '">';
		foreach ( Nexvio_Login_Register::templates() as $n => $name ) {
			$on = (int) $current === (int) $n;
			echo '<button type="button" class="nxlra-card' . ( $on ? ' is-on' : '' ) . '" role="radio" aria-checked="' . ( $on ? 'true' : 'false' ) . '" data-tpl="' . (int) $n . '">';
			echo self::thumb( $n ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static markup with an integer.
			echo '<span class="nxlra-card__name">' . esc_html( $n . '. ' . $name ) . '</span><span class="nxlra-card__tick dashicons dashicons-yes" aria-hidden="true"></span></button>';
		}
		echo '</div>';
	}

	private static function head( $icon, $title, $text ) {
		echo '<header class="nexvio-set__head"><span class="nexvio-set__icon dashicons ' . esc_attr( $icon ) . '" aria-hidden="true"></span><div><h2>' . esc_html( $title ) . '</h2><p>' . esc_html( $text ) . '</p></div></header>';
	}

	private static function text_row( $form, $key, $label, $value, $help = '' ) {
		$id = 'nxlr-' . $form . '-' . $key;
		echo '<div class="nexvio-row"><div class="nexvio-row__label"><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label>';
		if ( '' !== $help ) {
			echo '<p>' . esc_html( $help ) . '</p>';
		}
		echo '</div><div class="nexvio-row__control"><input type="text" id="' . esc_attr( $id ) . '" name="nxlr[' . esc_attr( $form ) . '][' . esc_attr( $key ) . ']" value="' . esc_attr( $value ) . '" data-nxlr-live></div></div>';
	}

	private static function form_panel( $form, $s ) {
		$t = $s[ $form ];
		self::text_row( $form, 'title', __( 'Title', 'nexvio' ), $t['title'] );
		self::text_row( $form, 'subtitle', __( 'Text under the title', 'nexvio' ), $t['subtitle'] );
		self::text_row( $form, 'button', __( 'Button text', 'nexvio' ), $t['button'] );
		self::text_row( $form, 'side_title', __( 'Side panel title', 'nexvio' ), $t['side_title'], __( 'Shown beside or above the form in the templates that have a side panel.', 'nexvio' ) );
		self::text_row( $form, 'side_text', __( 'Side panel text', 'nexvio' ), $t['side_text'] );
		$id = 'nxlr-' . $form . '-color';
		echo '<div class="nexvio-row"><div class="nexvio-row__label"><label for="' . esc_attr( $id ) . '">' . esc_html__( 'Own main colour (optional)', 'nexvio' ) . '</label><p>' . esc_html__( 'Leave empty to use the main colour from the General tab. Press Clear to go back to it.', 'nexvio' ) . '</p></div><div class="nexvio-row__control"><input type="text" class="nxlra-ownc" id="' . esc_attr( $id ) . '" name="nxlr[' . esc_attr( $form ) . '][color]" value="' . esc_attr( $t['color'] ) . '" data-default-color=""></div></div>';
	}

	private static function after_options() {
		return array(
			'default' => __( 'Same as now (the page the form was on, or My Account)', 'nexvio' ),
			'account' => __( 'My Account page', 'nexvio' ),
			'home'    => __( 'Home page', 'nexvio' ),
			'page'    => __( 'A page (choose below)', 'nexvio' ),
		);
	}

	public static function page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$s = Nexvio_Login_Register::all();
		Nexvio_Admin::open( Nexvio_Admin::LOGINREG, __( 'Login & Register', 'nexvio' ), __( 'One Login & Register widget with both forms: choose the designs, add your own registration fields and show it directly on the My Account page.', 'nexvio' ) );
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only request state (saved notice, tab); nothing is saved, so no nonce is needed.
		$tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'general';
		$tab = in_array( $tab, array( 'general', 'login', 'register' ), true ) ? $tab : 'general';
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only request state; nothing is saved.
		if ( isset( $_GET['updated'] ) ) {
			echo '<div class="nexvio-alert nexvio-alert--ok"><span class="dashicons dashicons-yes-alt" aria-hidden="true"></span>' . esc_html__( 'Login & Register settings saved.', 'nexvio' ) . '</div>';
		}
		?>
		<div class="nexvio-cart-layout nxlra" id="nxlra" data-tab="<?php echo esc_attr( $tab ); ?>">
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="nexvio-settings" id="nxlra-form">
				<input type="hidden" name="action" value="nexvio_save_login_register">
				<input type="hidden" name="nxlr_tab" id="nxlra-tab" value="<?php echo esc_attr( $tab ); ?>">
				<input type="hidden" name="nxlr[login_tpl]" id="nxlra-login-tpl" value="<?php echo esc_attr( $s['login_tpl'] ); ?>">
				<input type="hidden" name="nxlr[register_tpl]" id="nxlra-register-tpl" value="<?php echo esc_attr( $s['register_tpl'] ); ?>">
				<input type="hidden" name="nxlr_fields_json" id="nxlra-fields-json" value="">
				<?php wp_nonce_field( 'nexvio_save_login_register' ); ?>

				<section class="nexvio-glass nexvio-set">
					<?php self::head( 'dashicons-admin-users', __( 'Login & Register', 'nexvio' ), __( 'Switch the whole feature on or off. When it is off, no Login & Register form or popup is shown on your site; your other Nexvio features are not affected.', 'nexvio' ) ); ?>
					<?php Nexvio_Admin::cart_field( 'enabled', array( 'toggle', __( 'Enable Login & Register', 'nexvio' ), 'yes' ), $s['enabled'], 'nxlr' ); ?>
				</section>

				<nav class="nexvio-subtabs" role="tablist" aria-label="<?php esc_attr_e( 'Login & Register sections', 'nexvio' ); ?>">
					<a href="#nxlra-general" role="tab" data-tab="general" class="<?php echo 'general' === $tab ? 'is-active' : ''; ?>" aria-selected="<?php echo 'general' === $tab ? 'true' : 'false'; ?>"><span class="dashicons dashicons-admin-appearance" aria-hidden="true"></span><?php esc_html_e( 'General', 'nexvio' ); ?></a>
					<a href="#nxlra-login" role="tab" data-tab="login" class="<?php echo 'login' === $tab ? 'is-active' : ''; ?>" aria-selected="<?php echo 'login' === $tab ? 'true' : 'false'; ?>"><span class="dashicons dashicons-unlock" aria-hidden="true"></span><?php esc_html_e( 'Login Form', 'nexvio' ); ?></a>
					<a href="#nxlra-register" role="tab" data-tab="register" class="<?php echo 'register' === $tab ? 'is-active' : ''; ?>" aria-selected="<?php echo 'register' === $tab ? 'true' : 'false'; ?>"><span class="dashicons dashicons-id-alt" aria-hidden="true"></span><?php esc_html_e( 'Register Form', 'nexvio' ); ?></a>
				</nav>

				<!-- General -->
				<div class="nxlra-panel" data-panel="general" role="tabpanel"<?php echo 'general' === $tab ? '' : ' hidden'; ?>>
					<section class="nexvio-glass nexvio-set" id="nxlra-look">
						<?php self::head( 'dashicons-art', __( 'Look', 'nexvio' ), __( 'Choose Light or Dark, then pick the main colour (checkboxes, radio buttons, selected buttons, focus rings, form buttons). The Login and the Register form both use it; a colour set in one of the form tabs replaces it for that form only.', 'nexvio' ) ); ?>
						<?php
						Nexvio_Admin::cart_field( 'theme', array( 'style', __( 'Style', 'nexvio' ), 'light', array( 'options' => array( 'light' => __( 'Light', 'nexvio' ), 'dark' => __( 'Dark', 'nexvio' ) ) ) ), $s['theme'], 'nxlr' );
						Nexvio_Admin::cart_field( 'main_color', array( 'color', __( 'Main colour', 'nexvio' ), '#3d8bff', array( 'help' => __( 'Text on it turns black or white automatically so it stays readable.', 'nexvio' ) ) ), $s['main_color'], 'nxlr' );
						?>
					</section>

					<section class="nexvio-glass nexvio-set">
						<?php self::head( 'dashicons-admin-users', __( 'Where it is shown', 'nexvio' ), __( 'One Login & Register widget with both forms. Use the Elementor widget "Login & Register", the shortcode [nexvio_login_register], or the automatic My Account display below.', 'nexvio' ) ); ?>
						<?php Nexvio_Admin::cart_field( 'myaccount', array( 'toggle', __( 'Show Login & Register on the My Account page', 'nexvio' ), 'yes', array( 'help' => __( 'Visitors who are not logged in see the widget directly in the page (no popup), instead of the WooCommerce login and register forms. They see no account content. After login or registration the normal My Account dashboard appears.', 'nexvio' ) ) ), $s['myaccount'], 'nxlr' ); ?>
						<?php Nexvio_Admin::cart_field( 'popup', array( 'toggle', __( 'Popup on other pages', 'nexvio' ), 'no', array( 'help' => __( 'Lets any link or button open the Login & Register in a popup: use the link #nexvio-login or #nexvio-register, or add the attribute data-nxlr-open. It never opens by itself and is not used on the My Account page.', 'nexvio' ) ) ), $s['popup'], 'nxlr' ); ?>
					</section>

					<section class="nexvio-glass nexvio-set">
						<?php self::head( 'dashicons-admin-links', __( 'After login and registration', 'nexvio' ), __( 'Where the visitor goes after logging in or creating an account. "Same as now" keeps the current behaviour: the page the form was on, or My Account.', 'nexvio' ) ); ?>
						<?php
						Nexvio_Admin::cart_field( 'after_login', array( 'select', __( 'After login, go to', 'nexvio' ), 'default', array( 'options' => self::after_options() ) ), $s['after_login'], 'nxlr' );
						Nexvio_Admin::cart_field( 'after_login_page', array( 'page', __( 'Page for after login', 'nexvio' ), 0, array( 'help' => __( 'Used when "A page" is chosen above.', 'nexvio' ) ) ), $s['after_login_page'], 'nxlr' );
						Nexvio_Admin::cart_field( 'after_register', array( 'select', __( 'After registration, go to', 'nexvio' ), 'default', array( 'options' => self::after_options() ) ), $s['after_register'], 'nxlr' );
						Nexvio_Admin::cart_field( 'after_register_page', array( 'page', __( 'Page for after registration', 'nexvio' ), 0, array( 'help' => __( 'Used when "A page" is chosen above.', 'nexvio' ) ) ), $s['after_register_page'], 'nxlr' );
						?>
					</section>

					<section class="nexvio-glass nexvio-set">
						<?php self::head( 'dashicons-layout', __( 'Design templates', 'nexvio' ), __( '9 ready-made layouts. Choose one for the Login form and one for the Register form; they are independent.', 'nexvio' ) ); ?>
						<div class="nxlra-tpls" id="nxlra-gen-tpls">
							<?php foreach ( Nexvio_Login_Register::templates() as $n => $name ) : ?>
								<div class="nxlra-gcard" data-tpl="<?php echo esc_attr( $n ); ?>">
									<?php echo self::thumb( $n ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static markup with an integer. ?>
									<span class="nxlra-card__name"><?php echo esc_html( $n . '. ' . $name ); ?></span>
									<span class="nxlra-gcard__use">
										<button type="button" class="nxlra-use" data-for="login_tpl" data-tpl="<?php echo esc_attr( $n ); ?>" aria-pressed="<?php echo (int) $s['login_tpl'] === (int) $n ? 'true' : 'false'; ?>"><?php esc_html_e( 'Login', 'nexvio' ); ?></button>
										<button type="button" class="nxlra-use" data-for="register_tpl" data-tpl="<?php echo esc_attr( $n ); ?>" aria-pressed="<?php echo (int) $s['register_tpl'] === (int) $n ? 'true' : 'false'; ?>"><?php esc_html_e( 'Register', 'nexvio' ); ?></button>
									</span>
								</div>
							<?php endforeach; ?>
						</div>
					</section>
				</div>

				<!-- Login -->
				<div class="nxlra-panel" data-panel="login" role="tabpanel"<?php echo 'login' === $tab ? '' : ' hidden'; ?>>
					<section class="nexvio-glass nexvio-set">
						<?php self::head( 'dashicons-layout', __( 'Login form design', 'nexvio' ), __( 'Pick the layout of the Login form. The live preview on the right shows it with your colour and texts.', 'nexvio' ) ); ?>
						<div class="nxlra-pad"><?php self::grid( 'login_tpl', $s['login_tpl'] ); ?></div>
					</section>
					<section class="nexvio-glass nexvio-set">
						<?php self::head( 'dashicons-edit', __( 'Texts and colour', 'nexvio' ), __( 'The form always has Username or email, Password, Remember me, Forgot password and the Log in button. Change the words around them here.', 'nexvio' ) ); ?>
						<?php self::form_panel( 'login', $s ); ?>
					</section>
				</div>

				<!-- Register -->
				<div class="nxlra-panel" data-panel="register" role="tabpanel"<?php echo 'register' === $tab ? '' : ' hidden'; ?>>
					<section class="nexvio-glass nexvio-set">
						<?php self::head( 'dashicons-layout', __( 'Register form design', 'nexvio' ), __( 'Pick the layout of the Register form. It can be different from the Login form.', 'nexvio' ) ); ?>
						<div class="nxlra-pad"><?php self::grid( 'register_tpl', $s['register_tpl'] ); ?></div>
						<?php Nexvio_Admin::cart_field( 'register_enabled', array( 'toggle', __( 'Allow new registrations', 'nexvio' ), 'yes', array( 'help' => __( 'When off, the popup and the forms show Login only.', 'nexvio' ) ) ), $s['register_enabled'], 'nxlr' ); ?>
					</section>
					<section class="nexvio-glass nexvio-set">
						<?php self::head( 'dashicons-edit', __( 'Texts and colour', 'nexvio' ), __( 'Change the words of the Register form and, if you like, give it its own colour.', 'nexvio' ) ); ?>
						<?php self::form_panel( 'register', $s ); ?>
					</section>
					<section class="nexvio-glass nexvio-set" id="nxlra-builder">
						<?php self::head( 'dashicons-forms', __( 'Registration fields', 'nexvio' ), __( 'Add, edit, remove and reorder the fields. Everything a visitor types is checked on the server and saved in their WordPress account (name, email and website in the user profile, the rest as user meta) and shown in My Account.', 'nexvio' ) ); ?>
						<ul class="nexvio-fb__list" id="nxlra-fields" aria-live="polite"></ul>
						<div class="nexvio-fb__add">
							<button type="button" class="nexvio-btn" id="nxlra-add" aria-expanded="false" aria-controls="nxlra-palette"><span class="dashicons dashicons-plus-alt2" aria-hidden="true"></span><?php esc_html_e( 'Add a field', 'nexvio' ); ?></button>
						</div>
						<div class="nxlra-palette" id="nxlra-palette" hidden>
							<?php foreach ( Nexvio_Login_Register::field_types() as $k => $l ) : ?>
								<button type="button" class="nexvio-fb__look" data-add="<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $l ); ?></button>
							<?php endforeach; ?>
						</div>
					</section>
				</div>

				<div class="nexvio-glass nexvio-savebar">
					<span><?php esc_html_e( 'Tip: after saving, log out (or open a private window) and visit the My Account page to see the popup.', 'nexvio' ); ?></span>
					<button type="submit" class="nexvio-btn"><span class="dashicons dashicons-yes-alt" aria-hidden="true"></span><?php esc_html_e( 'Save Login & Register', 'nexvio' ); ?></button>
				</div>
			</form>

			<aside class="nexvio-preview" aria-label="<?php esc_attr_e( 'Live preview', 'nexvio' ); ?>">
				<div class="nexvio-preview__label"><span class="dashicons dashicons-visibility" aria-hidden="true"></span><?php esc_html_e( 'Live preview', 'nexvio' ); ?></div>
				<div class="nxlra-pvbar">
					<div class="nxlra-seg" id="nxlra-seg-form" role="group" aria-label="<?php esc_attr_e( 'Form shown in the preview', 'nexvio' ); ?>">
						<button type="button" data-pv="login" aria-pressed="true"><?php esc_html_e( 'Login', 'nexvio' ); ?></button>
						<button type="button" data-pv="register" aria-pressed="false"><?php esc_html_e( 'Register', 'nexvio' ); ?></button>
					</div>
					<div class="nxlra-seg" id="nxlra-seg-size" role="group" aria-label="<?php esc_attr_e( 'Preview size', 'nexvio' ); ?>">
						<button type="button" data-size="desktop" aria-pressed="true"><?php esc_html_e( 'Desktop', 'nexvio' ); ?></button>
						<button type="button" data-size="mobile" aria-pressed="false"><?php esc_html_e( 'Mobile', 'nexvio' ); ?></button>
					</div>
				</div>
				<div class="nxlra-frame" id="nxlra-frame-wrap"><iframe id="nxlra-frame" title="<?php esc_attr_e( 'Form preview', 'nexvio' ); ?>" tabindex="-1"></iframe></div>
				<p class="nexvio-preview__note"><?php esc_html_e( 'The preview uses the same code as your site. Buttons in it do not submit.', 'nexvio' ); ?></p>
			</aside>
		</div>
		<?php
		Nexvio_Admin::close();
	}

	public static function save() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'nexvio' ) );
		}
		check_admin_referer( 'nexvio_save_login_register' );
		$raw = isset( $_POST['nxlr'] ) && is_array( $_POST['nxlr'] ) ? map_deep( wp_unslash( $_POST['nxlr'] ), 'sanitize_text_field' ) : array();
		$raw['fields'] = array();
		if ( isset( $_POST['nxlr_fields_json'] ) ) {
			$list = json_decode( sanitize_textarea_field( wp_unslash( $_POST['nxlr_fields_json'] ) ), true );
			if ( is_array( $list ) ) {
				$raw['fields'] = $list;
			}
		}
		$new = Nexvio_Login_Register::sanitize_settings( $raw );
		// The button design is set in its Elementor widget; keep the stored values untouched.
		$old = get_option( Nexvio_Login_Register::OPTION, array() );
		if ( is_array( $old ) && isset( $old['button'] ) ) {
			$new['button'] = $old['button'];
		}
		update_option( Nexvio_Login_Register::OPTION, $new, false );
		Nexvio_Login_Register::reset_cache();
		$tab = isset( $_POST['nxlr_tab'] ) ? sanitize_key( wp_unslash( $_POST['nxlr_tab'] ) ) : 'general';
		$tab = in_array( $tab, array( 'general', 'login', 'register' ), true ) ? $tab : 'general';
		wp_safe_redirect( admin_url( 'admin.php?page=' . Nexvio_Admin::LOGINREG . '&updated=1&tab=' . $tab ) );
		exit;
	}

	public static function ajax_preview() {
		check_ajax_referer( 'nexvio_admin', 'nonce' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array(), 403 );
		}
		$cfg = isset( $_POST['config'] ) ? json_decode( sanitize_textarea_field( wp_unslash( $_POST['config'] ) ), true ) : array();
		$s   = Nexvio_Login_Register::sanitize_settings( is_array( $cfg ) ? $cfg : array() );
		$s['register_enabled'] = 'yes';
		$args = array( 'switch' => true, 'uid' => 'pv', 'settings' => $s );
		wp_send_json_success(
			array(
				'login'    => Nexvio_Login_Register::form_html( 'login', $args ),
				'register' => Nexvio_Login_Register::form_html( 'register', $args ),
			)
		);
	}
}
