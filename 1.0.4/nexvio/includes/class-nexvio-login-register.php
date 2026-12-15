<?php
/**
 * Login & Register builder: settings, the 9 form templates, secure AJAX login / register / lost password,
 * the automatic My Account popup and the saved registration details.
 *
 * @package Nexvio_For_WooCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Nexvio_Login_Register {

	const OPTION      = 'nexvio_login_register';
	const NONCE       = 'nexvio_lr';
	const META_PREFIX = 'nxlr_';

	/** @var array|null */
	private static $cache = null;

	/** @var int */
	private static $uid = 0;

	/** @var bool */
	private static $assets_done = false;

	/** @var bool Set by the widget when it shows a popup button, so the popup markup is printed. */
	public static $force_popup = false;

	/** @var bool Set when an inline widget has been printed, so it is never printed twice on one page. */
	private static $inline_done = false;

	public static function inline_rendered() {
		return self::$inline_done;
	}

	/**
	 * Names that are saved in the WordPress user table / core profile.
	 *
	 * @return string[]
	 */
	public static function core_names() {
		return array( 'user_login', 'user_email', 'user_pass', 'first_name', 'last_name', 'nickname', 'display_name', 'description', 'user_url' );
	}

	/**
	 * WooCommerce customer meta keys that keep their own name (shown in My Account > Addresses).
	 *
	 * @return string[]
	 */
	public static function woo_names() {
		return array( 'billing_first_name', 'billing_last_name', 'billing_company', 'billing_phone', 'billing_address_1', 'billing_address_2', 'billing_city', 'billing_postcode', 'billing_country', 'billing_state' );
	}

	/**
	 * Names that can never be used for a field.
	 *
	 * @return string[]
	 */
	private static function blocked_names() {
		return array( 'id', 'action', 'nonce', 'nxlr_hp', 'redirect_to', 'remember', 'role', 'roles', 'user_registered', 'user_activation_key', 'user_status', 'user_nicename', 'confirm', 'f', 'log', 'pwd' );
	}

	public static function templates() {
		return array(
			1 => __( 'Classic card', 'nexvio' ),
			2 => __( 'Split left', 'nexvio' ),
			3 => __( 'Split right', 'nexvio' ),
			4 => __( 'Underline', 'nexvio' ),
			5 => __( 'Pill', 'nexvio' ),
			6 => __( 'Glass', 'nexvio' ),
			7 => __( 'Banner', 'nexvio' ),
			8 => __( 'Side stripe', 'nexvio' ),
			9 => __( 'Outlined', 'nexvio' ),
		);
	}

	public static function field_types() {
		return array(
			'text'     => __( 'Text', 'nexvio' ),
			'email'    => __( 'Email', 'nexvio' ),
			'password' => __( 'Password', 'nexvio' ),
			'number'   => __( 'Number', 'nexvio' ),
			'phone'    => __( 'Phone', 'nexvio' ),
			'textarea' => __( 'Textarea', 'nexvio' ),
			'select'   => __( 'Select dropdown', 'nexvio' ),
			'radio'    => __( 'Radio buttons', 'nexvio' ),
			'checkbox' => __( 'Checkbox', 'nexvio' ),
			'date'     => __( 'Date', 'nexvio' ),
			'url'      => __( 'URL', 'nexvio' ),
		);
	}

	public static function default_fields() {
		return array(
			array( 'id' => 'f1', 'label' => __( 'Name', 'nexvio' ), 'name' => 'first_name', 'type' => 'text', 'placeholder' => __( 'Your name', 'nexvio' ), 'required' => 1, 'default' => '', 'help' => '', 'options' => '', 'enabled' => 1, 'confirm' => 0 ),
			array( 'id' => 'f2', 'label' => __( 'Email', 'nexvio' ), 'name' => 'user_email', 'type' => 'email', 'placeholder' => 'you@example.com', 'required' => 1, 'default' => '', 'help' => '', 'options' => '', 'enabled' => 1, 'confirm' => 0 ),
			array( 'id' => 'f3', 'label' => __( 'Password', 'nexvio' ), 'name' => 'user_pass', 'type' => 'password', 'placeholder' => __( 'At least 8 characters', 'nexvio' ), 'required' => 1, 'default' => '', 'help' => '', 'options' => '', 'enabled' => 1, 'confirm' => 0 ),
		);
	}

	/**
	 * True when the saved fields are still the first long default (First name, Last name, Email, Password + confirm).
	 * Such a form is replaced by the compact default; any form the administrator changed is kept as it is.
	 */
	private static function is_legacy_default( $fields ) {
		if ( ! is_array( $fields ) || 4 !== count( $fields ) ) {
			return false;
		}
		$names = array();
		foreach ( $fields as $f ) {
			if ( ! is_array( $f ) || empty( $f['name'] ) || empty( $f['enabled'] ) ) {
				return false;
			}
			$names[] = $f['name'];
		}
		if ( array( 'first_name', 'last_name', 'user_email', 'user_pass' ) !== $names ) {
			return false;
		}
		return empty( $fields[0]['placeholder'] ) && empty( $fields[1]['placeholder'] ) && ! empty( $fields[3]['confirm'] ) && empty( $fields[3]['options'] ) && empty( $fields[0]['default'] ) && empty( $fields[1]['default'] );
	}

	public static function defaults() {
		return array(
			'enabled'          => 'yes',
			'popup'            => 'no',
			'myaccount'        => 'yes',
			'theme'            => 'light',
			'main_color'       => '#3d8bff',
			'login_tpl'        => 2,
			'register_tpl'     => 2,
			'register_enabled' => 'yes',
			'after_login'      => 'default',
			'after_login_page' => 0,
			'after_register'   => 'default',
			'after_register_page' => 0,
			'login'            => array(
				'title'      => __( 'Log in', 'nexvio' ),
				'subtitle'   => __( 'Welcome back. Log in to see your orders and account details.', 'nexvio' ),
				'button'     => __( 'Log in', 'nexvio' ),
				'side_title' => __( 'Welcome back', 'nexvio' ),
				'side_text'  => __( 'Log in to follow your orders, save your details and check out faster.', 'nexvio' ),
				'color'      => '',
			),
			'register' => array(
				'title'      => __( 'Create account', 'nexvio' ),
				'subtitle'   => __( 'It only takes a minute. Fill in your details below.', 'nexvio' ),
				'button'     => __( 'Create account', 'nexvio' ),
				'side_title' => __( 'Join us', 'nexvio' ),
				'side_text'  => __( 'Create an account to track orders, keep your details safe and enjoy a faster checkout.', 'nexvio' ),
				'color'      => '',
			),
			'button'           => array(
				'enabled'         => 'yes',
				'show_out'        => 'yes',
				'show_in'         => 'yes',
				'login_on'        => 'yes',
				'logout_on'       => 'yes',
				'text_out'        => __( 'Login / Register', 'nexvio' ),
				'text_in'         => __( 'Logout', 'nexvio' ),
				'login_action'    => 'open',
				'login_url'       => '',
				'logout_redirect' => '',
				'bg'              => '',
				'color'           => '',
				'hbg'             => '',
				'hcolor'          => '',
				'bc'              => '',
				'radius'          => 12,
				'bw'              => 0,
				'py'              => 12,
				'px'              => 24,
				'height'          => 0,
				'fs'              => 15,
				'fw'              => '600',
				'width'           => 'auto',
				'width_px'        => 220,
				'ta'              => 'center',
				'align'           => 'left',
				'shadow'          => 'none',
				'hover'           => 'lift',
			),
			'fields'           => self::default_fields(),
		);
	}

	/**
	 * Cheap check used while the plugin boots (no translations are loaded yet).
	 */
	public static function enabled() {
		$o = get_option( self::OPTION, array() );
		return ! is_array( $o ) || ! isset( $o['enabled'] ) || 'no' !== $o['enabled'];
	}

	public static function all() {
		if ( null === self::$cache ) {
			$saved = get_option( self::OPTION, array() );
			$saved = is_array( $saved ) ? $saved : array();
			$d     = self::defaults();
			$out   = array_merge( $d, $saved );
			foreach ( array( 'login', 'register' ) as $k ) {
				$out[ $k ] = array_merge( $d[ $k ], isset( $saved[ $k ] ) && is_array( $saved[ $k ] ) ? $saved[ $k ] : array() );
			}
			$out['button'] = array_merge( $d['button'], isset( $saved['button'] ) && is_array( $saved['button'] ) ? $saved['button'] : array() );
			if ( ! isset( $saved['fields'] ) || ! is_array( $saved['fields'] ) || ! $saved['fields'] || self::is_legacy_default( $saved['fields'] ) ) {
				$out['fields'] = $d['fields'];
			}
			self::$cache = $out;
		}
		return self::$cache;
	}

	public static function reset_cache() {
		self::$cache = null;
	}

	/* ---------------------------------------------------------------- sanitizing */

	public static function sanitize_fields( $list ) {
		$types = self::field_types();
		$out   = array();
		$seen  = array();
		if ( ! is_array( $list ) ) {
			$list = array();
		}
		foreach ( array_slice( $list, 0, 40 ) as $i => $f ) {
			if ( ! is_array( $f ) ) {
				continue;
			}
			$label = isset( $f['label'] ) ? sanitize_text_field( $f['label'] ) : '';
			$name  = isset( $f['name'] ) ? sanitize_key( str_replace( '-', '_', (string) $f['name'] ) ) : '';
			if ( '' === $name ) {
				$name = sanitize_key( str_replace( '-', '_', sanitize_title( $label ) ) );
			}
			if ( '' === $name ) {
				$name = 'field_' . ( $i + 1 );
			}
			if ( in_array( $name, self::blocked_names(), true ) ) {
				$name = 'custom_' . $name;
			}
			$base = $name;
			$n    = 2;
			while ( isset( $seen[ $name ] ) ) {
				$name = $base . '_' . $n++;
			}
			$seen[ $name ] = true;
			$type          = isset( $f['type'], $types[ $f['type'] ] ) ? $f['type'] : 'text';
			$required      = ! empty( $f['required'] ) ? 1 : 0;
			$enabled       = ! isset( $f['enabled'] ) || ! empty( $f['enabled'] ) ? 1 : 0;
			if ( 'user_email' === $name ) {
				$type     = 'email';
				$required = 1;
				$enabled  = 1;
			} elseif ( 'user_pass' === $name ) {
				$type = 'password';
			} elseif ( 'user_login' === $name ) {
				$type = 'text';
			}
			$out[] = array(
				'id'          => isset( $f['id'] ) ? sanitize_key( $f['id'] ) : 'f' . ( $i + 1 ),
				'label'       => '' !== $label ? $label : $name,
				'name'        => $name,
				'type'        => $type,
				'placeholder' => isset( $f['placeholder'] ) ? sanitize_text_field( $f['placeholder'] ) : '',
				'required'    => $required,
				'default'     => isset( $f['default'] ) ? sanitize_text_field( $f['default'] ) : '',
				'help'        => isset( $f['help'] ) ? sanitize_text_field( $f['help'] ) : '',
				'options'     => isset( $f['options'] ) ? mb_substr( sanitize_textarea_field( $f['options'] ), 0, 3000 ) : '',
				'enabled'     => $enabled,
				'confirm'     => 0,
			);
		}
		$has_email = false;
		foreach ( $out as $f ) {
			if ( 'user_email' === $f['name'] ) {
				$has_email = true;
			}
		}
		if ( ! $has_email ) {
			$d = self::default_fields();
			array_unshift( $out, $d[2] );
		}
		return $out;
	}

	public static function sanitize_button( $b ) {
		$b   = is_array( $b ) ? $b : array();
		$d   = self::defaults();
		$d   = $d['button'];
		$out = array();
		foreach ( array( 'enabled', 'show_out', 'show_in', 'login_on', 'logout_on' ) as $k ) {
			$out[ $k ] = isset( $b[ $k ] ) && 'yes' === $b[ $k ] ? 'yes' : 'no';
		}
		foreach ( array( 'text_out', 'text_in' ) as $k ) {
			$v         = isset( $b[ $k ] ) ? sanitize_text_field( $b[ $k ] ) : '';
			$out[ $k ] = '' !== $v ? mb_substr( $v, 0, 60 ) : $d[ $k ];
		}
		$pick = function ( $k, $allowed ) use ( $b, $d ) {
			return isset( $b[ $k ] ) && in_array( (string) $b[ $k ], $allowed, true ) ? (string) $b[ $k ] : $d[ $k ];
		};
		$out['login_action'] = $pick( 'login_action', array( 'open', 'account', 'custom' ) );
		$out['fw']           = $pick( 'fw', array( '400', '500', '600', '700', '800' ) );
		$out['width']        = $pick( 'width', array( 'auto', 'full', 'custom' ) );
		$out['ta']           = $pick( 'ta', array( 'left', 'center', 'right' ) );
		$out['align']        = $pick( 'align', array( 'left', 'center', 'right' ) );
		$out['shadow']       = $pick( 'shadow', array( 'none', 'soft', 'medium', 'strong' ) );
		$out['hover']        = $pick( 'hover', array( 'none', 'lift', 'grow', 'darken', 'glow' ) );
		foreach ( array( 'login_url', 'logout_redirect' ) as $k ) {
			$out[ $k ] = isset( $b[ $k ] ) ? esc_url_raw( trim( (string) $b[ $k ] ) ) : '';
		}
		foreach ( array( 'bg', 'color', 'hbg', 'hcolor', 'bc' ) as $k ) {
			$c         = isset( $b[ $k ] ) ? sanitize_hex_color( $b[ $k ] ) : '';
			$out[ $k ] = $c ? $c : '';
		}
		$num = function ( $k, $min, $max ) use ( $b, $d ) {
			$v = isset( $b[ $k ] ) && is_numeric( $b[ $k ] ) ? (int) $b[ $k ] : (int) $d[ $k ];
			return max( $min, min( $max, $v ) );
		};
		$out['radius']   = $num( 'radius', 0, 60 );
		$out['bw']       = $num( 'bw', 0, 12 );
		$out['py']       = $num( 'py', 0, 40 );
		$out['px']       = $num( 'px', 0, 80 );
		$out['height']   = $num( 'height', 0, 120 );
		$out['fs']       = $num( 'fs', 10, 40 );
		$out['width_px'] = $num( 'width_px', 80, 800 );
		return $out;
	}

	public static function sanitize_settings( $raw ) {
		$raw = is_array( $raw ) ? $raw : array();
		$d   = self::defaults();
		$yes = function ( $k ) use ( $raw ) {
			return isset( $raw[ $k ] ) && 'yes' === $raw[ $k ] ? 'yes' : 'no';
		};
		$tpl = function ( $k, $def ) use ( $raw ) {
			$v = isset( $raw[ $k ] ) ? absint( $raw[ $k ] ) : $def;
			return $v >= 1 && $v <= 9 ? $v : $def;
		};
		$color = isset( $raw['main_color'] ) ? sanitize_hex_color( $raw['main_color'] ) : '';
		$out   = array(
			'enabled'          => $yes( 'enabled' ),
			'popup'            => $yes( 'popup' ),
			'myaccount'        => $yes( 'myaccount' ),
			'register_enabled' => $yes( 'register_enabled' ),
			'theme'            => isset( $raw['theme'] ) && 'dark' === $raw['theme'] ? 'dark' : 'light',
			'main_color'       => $color ? $color : $d['main_color'],
			'login_tpl'        => $tpl( 'login_tpl', $d['login_tpl'] ),
			'register_tpl'     => $tpl( 'register_tpl', $d['register_tpl'] ),
		);
		foreach ( array( 'login', 'register' ) as $k ) {
			$r         = isset( $raw[ $k ] ) && is_array( $raw[ $k ] ) ? $raw[ $k ] : array();
			$out[ $k ] = array();
			foreach ( array( 'title', 'subtitle', 'button', 'side_title', 'side_text' ) as $t ) {
				$out[ $k ][ $t ] = isset( $r[ $t ] ) ? sanitize_text_field( $r[ $t ] ) : $d[ $k ][ $t ];
			}
			$c                   = isset( $r['color'] ) ? sanitize_hex_color( $r['color'] ) : '';
			$out[ $k ]['color'] = $c ? $c : '';
		}
		$modes = array( 'default', 'account', 'home', 'page' );
		foreach ( array( 'after_login', 'after_register' ) as $k ) {
			$out[ $k ]             = isset( $raw[ $k ] ) && in_array( $raw[ $k ], $modes, true ) ? $raw[ $k ] : 'default';
			$out[ $k . '_page' ]   = isset( $raw[ $k . '_page' ] ) ? absint( $raw[ $k . '_page' ] ) : 0;
		}
		$out['fields'] = self::sanitize_fields( isset( $raw['fields'] ) ? $raw['fields'] : array() );
		return $out;
	}

	/* ------------------------------------------------------------------ helpers */

	public static function on_color( $hex ) {
		$hex = ltrim( (string) $hex, '#' );
		if ( 3 === strlen( $hex ) ) {
			$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
		}
		if ( 6 !== strlen( $hex ) || ! ctype_xdigit( $hex ) ) {
			return '#ffffff';
		}
		$ch = array();
		foreach ( str_split( $hex, 2 ) as $p ) {
			$c    = hexdec( $p ) / 255;
			$ch[] = $c <= 0.03928 ? $c / 12.92 : pow( ( $c + 0.055 ) / 1.055, 2.4 );
		}
		$l = 0.2126 * $ch[0] + 0.7152 * $ch[1] + 0.0722 * $ch[2];
		return ( ( $l + 0.05 ) / 0.05 ) >= ( 1.05 / ( $l + 0.05 ) ) ? '#000000' : '#ffffff';
	}

	public static function parse_options( $text ) {
		$out = array();
		foreach ( preg_split( '/\r\n|\r|\n/', (string) $text ) as $line ) {
			$line = trim( $line );
			if ( '' === $line ) {
				continue;
			}
			if ( false !== strpos( $line, '|' ) ) {
				list( $v, $l ) = array_map( 'trim', explode( '|', $line, 2 ) );
			} else {
				$v = $line;
				$l = $line;
			}
			if ( '' !== $v ) {
				$out[ $v ] = '' !== $l ? $l : $v;
			}
		}
		return $out;
	}

	public static function active_fields() {
		$s = self::all();
		return array_values(
			array_filter(
				$s['fields'],
				function ( $f ) {
					return ! empty( $f['enabled'] );
				}
			)
		);
	}

	public static function safe_style_css( $props ) {
		return array_merge( (array) $props, array( '--nxlr-main', '--nxlr-on', '--nxlb-bg', '--nxlb-c', '--nxlb-hbg', '--nxlb-hc', '--nxlb-bc', '--nxlb-r', '--nxlb-bw', '--nxlb-py', '--nxlb-px', '--nxlb-w', '--nxlb-h', '--nxlb-fs', '--nxlb-fw', '--nxlb-ta', '--nxlb-al' ) );
	}

	private static function allowed() {
		return Nexvio_Plugin::allowed_html();
	}

	private static function account_url() {
		return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/' );
	}

	/* --------------------------------------------------------------- init / hooks */

	public static function init() {
		add_filter( 'safe_style_css', array( __CLASS__, 'safe_style_css' ) );
		if ( ! self::enabled() ) {
			return;
		}
		foreach ( array( 'login', 'register', 'lost' ) as $a ) {
			add_action( 'wp_ajax_nopriv_nexvio_lr_' . $a, array( __CLASS__, 'ajax_' . $a ) );
			add_action( 'wp_ajax_nexvio_lr_' . $a, array( __CLASS__, 'ajax_' . $a ) );
		}
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'register_assets' ), 5 );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'maybe_enqueue' ), 20 );
		add_filter( 'wc_get_template', array( __CLASS__, 'swap_login_template' ), 20, 2 );
		add_action( 'wp_footer', array( __CLASS__, 'print_popup' ), 20 );
		add_shortcode( 'nexvio_login_register', array( __CLASS__, 'shortcode' ) );
		add_shortcode( 'nexvio_login_button', array( __CLASS__, 'button_shortcode' ) );
		foreach ( array( 'state', 'logout' ) as $a ) {
			add_action( 'wp_ajax_nopriv_nexvio_lr_' . $a, array( __CLASS__, 'ajax_' . $a ) );
			add_action( 'wp_ajax_nexvio_lr_' . $a, array( __CLASS__, 'ajax_' . $a ) );
		}
		add_action( 'woocommerce_edit_account_form', array( __CLASS__, 'account_fields' ) );
		add_action( 'woocommerce_save_account_details_errors', array( __CLASS__, 'account_validate' ), 10, 2 );
		add_action( 'woocommerce_save_account_details', array( __CLASS__, 'account_save' ) );
		add_action( 'woocommerce_account_dashboard', array( __CLASS__, 'dashboard_details' ) );
		add_action( 'show_user_profile', array( __CLASS__, 'admin_profile' ) );
		add_action( 'edit_user_profile', array( __CLASS__, 'admin_profile' ) );
	}

	public static function in_elementor_editor() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only request state; nothing is saved.
		if ( isset( $_GET['elementor-preview'] ) ) {
			return true;
		}
		return class_exists( '\Elementor\Plugin' ) && ! empty( \Elementor\Plugin::$instance->preview ) && \Elementor\Plugin::$instance->preview->is_preview_mode();
	}

	/**
	 * True on the My Account page for a visitor who is not logged in, when the inline widget is switched on.
	 */
	public static function inline_account() {
		if ( is_admin() || is_user_logged_in() || ! function_exists( 'is_account_page' ) || ! is_account_page() ) {
			return false;
		}
		$s = self::all();
		return 'yes' === $s['myaccount'];
	}

	/**
	 * The popup is for other pages: it opens from a link or button (data-nxlr-open, #nexvio-login, #nexvio-register).
	 * It is never shown on the My Account page, which shows the widget inline instead.
	 */
	public static function should_popup() {
		if ( is_admin() || wp_doing_ajax() || is_user_logged_in() ) {
			return false;
		}
		$s = self::all();
		if ( 'yes' !== $s['popup'] ) {
			return false;
		}
		if ( function_exists( 'is_account_page' ) && is_account_page() ) {
			return false;
		}
		if ( self::in_elementor_editor() ) {
			return false;
		}
		return (bool) apply_filters( 'nexvio_lr_show_popup', true );
	}

	public static function register_assets() {
		wp_register_style( 'nexvio-login-register', NEXVIO_URL . 'assets/css/login-register.css', array(), Nexvio_Plugin::ver( 'assets/css/login-register.css' ) );
		wp_register_script( 'nexvio-login-register', NEXVIO_URL . 'assets/js/login-register.js', array(), Nexvio_Plugin::ver( 'assets/js/login-register.js' ), true );
		wp_localize_script(
			'nexvio-login-register',
			'NEXVIO_LR',
			array(
				'ajax' => admin_url( 'admin-ajax.php' ),
				'i18n' => array(
					'working' => __( 'Please wait…', 'nexvio' ),
					'error'   => __( 'Something went wrong. Please try again.', 'nexvio' ),
					'close'   => __( 'Close', 'nexvio' ),
				),
			)
		);
	}

	public static function maybe_enqueue() {
		if ( self::inline_account() || self::should_popup() ) {
			self::enqueue_front();
		}
	}

	public static function enqueue_front() {
		if ( ! wp_script_is( 'nexvio-login-register', 'registered' ) ) {
			self::register_assets();
		}
		wp_enqueue_style( 'nexvio-login-register' );
		wp_enqueue_script( 'nexvio-login-register' );
	}

	public static function print_popup() {
		if ( self::$force_popup ) {
			if ( is_user_logged_in() || self::in_elementor_editor() || self::inline_account() ) {
				return;
			}
		} elseif ( ! self::should_popup() ) {
			return;
		}
		echo self::popup_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from escaped parts and filtered with wp_kses.
	}

	/**
	 * Replaces the WooCommerce login / register forms of the My Account page (logged-out visitors only) with the
	 * Login & Register widget, so the default forms are not shown twice and no account content is exposed.
	 */
	public static function swap_login_template( $template, $template_name ) {
		if ( 'myaccount/form-login.php' === $template_name && ! is_user_logged_in() ) {
			$s = self::all();
			if ( 'yes' === $s['myaccount'] ) {
				return NEXVIO_PATH . 'templates/myaccount/form-login.php';
			}
		}
		return $template;
	}

	/* ------------------------------------------------- Login / Register button */

	/**
	 * Starting values for the Elementor widget "Login / Register Button" and the shortcode.
	 * A site that had designed the button in the old dashboard Button tab keeps that design here;
	 * every other site gets the built-in design.
	 *
	 * @return array
	 */
	public static function button_defaults() {
		return self::all()['button'];
	}

	/**
	 * Turns the values of one widget (or shortcode) into a checked button design.
	 *
	 * @param array $raw Values with the same keys as button_defaults(); switches are 'yes' or ''.
	 * @return array
	 */
	public static function button_from( $raw ) {
		$raw            = is_array( $raw ) ? $raw : array();
		$raw['enabled'] = 'yes';
		return self::sanitize_button( $raw );
	}

	public static function button_shortcode() {
		return self::button_html();
	}

	/**
	 * ONE button: "Login / Register" for visitors, "Logout" for logged-in users. Rendered for the current state;
	 * the script confirms the real state (cached pages) and updates the label, the action and the logout nonce.
	 *
	 * @param array|null $settings Settings to use (preview), defaults to the saved ones.
	 * @param array      $args     state (in|out) to force a state, preview (bool), editor (bool).
	 */
	public static function button_html( $settings = null, $args = array() ) {
		$args = array_merge( array( 'state' => '', 'preview' => false, 'editor' => false ), $args );
		$s    = is_array( $settings ) ? $settings : self::all();
		$b    = $s['button'];
		if ( 'yes' !== $b['enabled'] ) {
			return '';
		}
		$preview = $args['preview'] || $args['editor'];
		$state   = in_array( $args['state'], array( 'in', 'out' ), true ) ? $args['state'] : ( is_user_logged_in() ? 'in' : 'out' );
		$show    = 'in' === $state ? 'yes' === $b['show_in'] : 'yes' === $b['show_out'];
		$bg      = $b['bg'] ? $b['bg'] : $s['main_color'];
		$c       = $b['color'] ? $b['color'] : self::on_color( $bg );
		$hbg     = $b['hbg'] ? $b['hbg'] : $bg;
		$hc      = $b['hcolor'] ? $b['hcolor'] : $c;
		$bc      = $b['bc'] ? $b['bc'] : 'transparent';
		$just    = array( 'left' => 'flex-start', 'center' => 'center', 'right' => 'flex-end' );
		$w       = 'full' === $b['width'] ? '100%' : ( 'custom' === $b['width'] ? (int) $b['width_px'] . 'px' : 'auto' );
		$vars    = '--nxlb-bg:' . $bg . ';--nxlb-c:' . $c . ';--nxlb-hbg:' . $hbg . ';--nxlb-hc:' . $hc . ';--nxlb-bc:' . $bc
			. ';--nxlb-r:' . (int) $b['radius'] . 'px;--nxlb-bw:' . (int) $b['bw'] . 'px;--nxlb-py:' . (int) $b['py'] . 'px;--nxlb-px:' . (int) $b['px'] . 'px'
			. ';--nxlb-w:' . $w . ';--nxlb-h:' . ( (int) $b['height'] > 0 ? (int) $b['height'] . 'px' : 'auto' ) . ';--nxlb-fs:' . (int) $b['fs'] . 'px;--nxlb-fw:' . (int) $b['fw']
			. ';--nxlb-ta:' . $just[ $b['ta'] ] . ';--nxlb-al:' . $just[ $b['align'] ];
		$on      = 'in' === $state ? 'yes' === $b['logout_on'] : 'yes' === $b['login_on'];
		$target  = 'custom' === $b['login_action'] && $b['login_url'] ? $b['login_url'] : self::account_url();

		if ( ! $preview ) {
			self::enqueue_front();
			if ( 'open' === $b['login_action'] && ! is_user_logged_in() && ! self::inline_account() ) {
				self::$force_popup = true;
			}
		}

		$html  = '<div class="nxlr-lbtn nxlr-lbtn--s-' . esc_attr( $b['shadow'] ) . ' nxlr-lbtn--h-' . esc_attr( $b['hover'] ) . '" style="' . esc_attr( $vars ) . '" data-nxlr-btn data-state="' . esc_attr( $state ) . '"';
		$html .= ' data-out="' . esc_attr( $b['text_out'] ) . '" data-in="' . esc_attr( $b['text_in'] ) . '" data-show-out="' . esc_attr( $b['show_out'] ) . '" data-show-in="' . esc_attr( $b['show_in'] ) . '"';
		$html .= ' data-login-on="' . esc_attr( $b['login_on'] ) . '" data-logout-on="' . esc_attr( $b['logout_on'] ) . '" data-action="' . esc_attr( $b['login_action'] ) . '" data-url="' . esc_url( $target ) . '" data-account="' . esc_url( self::account_url() ) . '"';
		$html .= ' data-logout-redirect="' . esc_url( $b['logout_redirect'] ) . '"';
		if ( $preview ) {
			$html .= ' data-nxlr-preview';
		} elseif ( 'in' === $state ) {
			$html .= ' data-nonce="' . esc_attr( wp_create_nonce( 'nexvio_lr_logout' ) ) . '"';
		}
		$html .= $show || $preview ? '' : ' hidden';
		$html .= '><button type="button" class="nxlr-lbtn__btn"' . ( $on ? '' : ' disabled aria-disabled="true"' ) . '><span class="nxlr-lbtn__t">' . esc_html( 'in' === $state ? $b['text_in'] : $b['text_out'] ) . '</span></button></div>';
		return wp_kses( $html, self::allowed() );
	}

	public static function ajax_state() {
		nocache_headers();
		$in = is_user_logged_in();
		wp_send_json_success( array( 'logged_in' => $in, 'nonce' => $in ? wp_create_nonce( 'nexvio_lr_logout' ) : '' ) );
	}

	public static function ajax_logout() {
		nocache_headers();
		$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
		if ( is_user_logged_in() && ! wp_verify_nonce( $nonce, 'nexvio_lr_logout' ) ) {
			wp_send_json_error( array( 'message' => __( 'Your session expired. Please reload the page and try again.', 'nexvio' ) ), 403 );
		}
		// The redirect is the one set on the button that was clicked. Only links on this site are accepted.
		$target = isset( $_POST['redirect'] ) ? esc_url_raw( wp_unslash( $_POST['redirect'] ) ) : '';
		$target = $target ? wp_validate_redirect( $target, home_url( '/' ) ) : home_url( '/' );
		if ( is_user_logged_in() ) {
			wp_logout();
		}
		wp_send_json_success( array( 'redirect' => $target ) );
	}

	public static function shortcode( $atts ) {
		if ( is_admin() && ! wp_doing_ajax() ) {
			return '';
		}
		$atts = shortcode_atts( array( 'view' => 'login' ), $atts, 'nexvio_login_register' );
		if ( is_user_logged_in() && ! self::in_elementor_editor() ) {
			return '';
		}
		self::enqueue_front();
		return self::container_html( 'register' === $atts['view'] ? 'register' : 'login', 'inline' );
	}

	/* ---------------------------------------------------------------- rendering */

	private static function style_attr( $color ) {
		return '--nxlr-main:' . $color . ';--nxlr-on:' . self::on_color( $color );
	}

	private static function site_logo() {
		$icon = get_site_icon_url( 96 );
		if ( $icon ) {
			return '<span class="nxlr__logo"><img src="' . esc_url( $icon ) . '" alt="" width="48" height="48"></span>';
		}
		$name = trim( wp_strip_all_tags( get_bloginfo( 'name' ) ) );
		$ch   = '' !== $name ? mb_strtoupper( mb_substr( $name, 0, 1 ) ) : 'N';
		return '<span class="nxlr__logo nxlr__logo--text" aria-hidden="true">' . esc_html( $ch ) . '</span>';
	}

	/**
	 * One field of the register form (or the account details form).
	 */
	private static function field_html( $f, $uid, $value = '' ) {
		$name = $f['name'];
		$id   = 'nxlr-' . $uid . '-' . $name;
		$type = $f['type'];
		$req  = ! empty( $f['required'] );
		$opts = self::parse_options( $f['options'] );
		$ph   = '' !== $f['placeholder'] ? ' placeholder="' . esc_attr( $f['placeholder'] ) . '"' : '';
		$rq   = $req ? ' required' : '';
		$star = $req ? ' <span class="nxlr__req" aria-hidden="true">*</span>' : '';
		$desc = '' !== $f['help'] ? ' aria-describedby="' . esc_attr( $id ) . '-h"' : '';
		$lab  = '<label id="' . esc_attr( $id ) . '-l" for="' . esc_attr( $id ) . '">' . esc_html( $f['label'] ) . $star . '</label>';
		$nm   = 'f[' . $name . ']';
		$in   = '';
		switch ( $type ) {
			case 'textarea':
				$in = '<textarea class="nxlr__input" id="' . esc_attr( $id ) . '" name="' . esc_attr( $nm ) . '" rows="4"' . $ph . $rq . $desc . '>' . esc_textarea( (string) $value ) . '</textarea>';
				break;
			case 'select':
				$in = '<select class="nxlr__input" id="' . esc_attr( $id ) . '" name="' . esc_attr( $nm ) . '"' . $rq . $desc . '><option value="">' . esc_html( '' !== $f['placeholder'] ? $f['placeholder'] : __( 'Select…', 'nexvio' ) ) . '</option>';
				foreach ( $opts as $v => $l ) {
					$in .= '<option value="' . esc_attr( $v ) . '"' . selected( (string) $value, (string) $v, false ) . '>' . esc_html( $l ) . '</option>';
				}
				$in .= '</select>';
				break;
			case 'radio':
				$lab = '<span class="nxlr__lab" id="' . esc_attr( $id ) . '-l">' . esc_html( $f['label'] ) . $star . '</span>';
				$in  = '<div class="nxlr__grp" role="radiogroup" aria-labelledby="' . esc_attr( $id ) . '-l"' . $desc . '>';
				foreach ( $opts as $v => $l ) {
					$in .= '<label class="nxlr__opt"><input type="radio" name="' . esc_attr( $nm ) . '" value="' . esc_attr( $v ) . '"' . checked( (string) $value, (string) $v, false ) . $rq . '><span>' . esc_html( $l ) . '</span></label>';
				}
				$in .= '</div>';
				break;
			case 'checkbox':
				$vals = is_array( $value ) ? array_map( 'strval', $value ) : array( (string) $value );
				if ( $opts ) {
					$lab = '<span class="nxlr__lab" id="' . esc_attr( $id ) . '-l">' . esc_html( $f['label'] ) . $star . '</span>';
					$in  = '<div class="nxlr__grp" role="group" aria-labelledby="' . esc_attr( $id ) . '-l"' . $desc . '>';
					foreach ( $opts as $v => $l ) {
						$in .= '<label class="nxlr__opt"><input type="checkbox" name="' . esc_attr( $nm ) . '[]" value="' . esc_attr( $v ) . '"' . checked( in_array( (string) $v, $vals, true ), true, false ) . '><span>' . esc_html( $l ) . '</span></label>';
					}
					$in .= '</div>';
				} else {
					$lab = '';
					$in  = '<label class="nxlr__opt nxlr__opt--single" for="' . esc_attr( $id ) . '"><input type="checkbox" id="' . esc_attr( $id ) . '" name="' . esc_attr( $nm ) . '" value="yes"' . checked( in_array( 'yes', $vals, true ), true, false ) . $rq . $desc . '><span>' . esc_html( $f['label'] ) . $star . '</span></label>';
				}
				break;
			default:
				$map  = array( 'text' => 'text', 'email' => 'email', 'password' => 'password', 'number' => 'number', 'phone' => 'tel', 'date' => 'date', 'url' => 'url' );
				$t    = isset( $map[ $type ] ) ? $map[ $type ] : 'text';
				$ac   = 'password' === $type ? ' autocomplete="new-password"' : ( 'email' === $type ? ' autocomplete="email"' : ( 'phone' === $type ? ' autocomplete="tel" inputmode="tel"' : '' ) );
				$step = 'number' === $type ? ' step="any"' : '';
				$val  = 'password' === $type ? '' : ' value="' . esc_attr( is_array( $value ) ? '' : (string) $value ) . '"';
				$in   = '<input class="nxlr__input" type="' . esc_attr( $t ) . '" id="' . esc_attr( $id ) . '" name="' . esc_attr( $nm ) . '"' . $val . $ph . $rq . $ac . $step . $desc . '>';
		}
		$help = '' !== $f['help'] ? '<small class="nxlr__help" id="' . esc_attr( $id ) . '-h">' . esc_html( $f['help'] ) . '</small>' : '';
		$out  = '<div class="nxlr__f nxlr__f--' . esc_attr( $type ) . '" data-field="' . esc_attr( $name ) . '">' . $lab . $in . $help . '<span class="nxlr__err"></span></div>';
		return $out;
	}

	private static function plain_field( $label, $name, $id, $type, $auto, $extra = '' ) {
		return '<div class="nxlr__f nxlr__f--text" data-field="' . esc_attr( $name ) . '"><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label><input class="nxlr__input" type="' . esc_attr( $type ) . '" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" autocomplete="' . esc_attr( $auto ) . '" required' . $extra . '><span class="nxlr__err"></span></div>';
	}

	/**
	 * One form (login, register or lost password), already filtered with wp_kses.
	 *
	 * @param string $type login|register|lost.
	 * @param array  $args switch (bool), uid (string), settings (array), redirect (string).
	 */
	public static function form_html( $type, $args = array() ) {
		$args = array_merge( array( 'switch' => true, 'uid' => 'x', 'settings' => null, 'redirect' => '' ), $args );
		$s    = is_array( $args['settings'] ) ? $args['settings'] : self::all();
		$key  = 'register' === $type ? 'register' : 'login';
		$t    = $s[ $key ];
		$tpl  = (int) $s[ $key . '_tpl' ];
		$tpl  = $tpl >= 1 && $tpl <= 9 ? $tpl : 1;
		$col  = ! empty( $t['color'] ) ? $t['color'] : $s['main_color'];
		$uid  = $args['uid'];
		$can  = 'yes' === $s['register_enabled'];

		$tabs = '';
		if ( $args['switch'] && $can && 'lost' !== $type ) {
			$tabs = '<div class="nxlr__tabs" role="tablist"><button type="button" role="tab" class="nxlr__tab" aria-selected="' . ( 'login' === $type ? 'true' : 'false' ) . '" data-nxlr-go="login">' . esc_html__( 'Log in', 'nexvio' ) . '</button><button type="button" role="tab" class="nxlr__tab" aria-selected="' . ( 'register' === $type ? 'true' : 'false' ) . '" data-nxlr-go="register">' . esc_html__( 'Register', 'nexvio' ) . '</button></div>';
		}

		$side = '<aside class="nxlr__side">' . self::site_logo() . '<h3 class="nxlr__side-title">' . esc_html( $t['side_title'] ) . '</h3><p class="nxlr__side-text">' . esc_html( $t['side_text'] ) . '</p></aside>';

		$msg = '<div class="nxlr__msg" role="alert" aria-live="polite" hidden></div>';
		$hp  = '<div class="nxlr__hp" aria-hidden="true"><label>' . esc_html__( 'Leave this field empty', 'nexvio' ) . '<input type="text" name="nxlr_hp" tabindex="-1" autocomplete="off"></label></div>';
		$nonce = '<input type="hidden" name="action" value="nexvio_lr_' . esc_attr( $type ) . '"><input type="hidden" name="nonce" value="' . esc_attr( wp_create_nonce( self::NONCE ) ) . '">';
		if ( 'lost' !== $type && '' !== $args['redirect'] ) {
			$nonce .= '<input type="hidden" name="redirect_to" value="' . esc_url( $args['redirect'] ) . '">';
		}

		$fields = '';
		$alt    = '';
		$btn    = $t['button'];
		if ( 'login' === $type ) {
			$title  = $t['title'];
			$sub    = $t['subtitle'];
			$fields = self::plain_field( __( 'Username or email', 'nexvio' ), 'log', 'nxlr-' . $uid . '-log', 'text', 'username' ) . self::plain_field( __( 'Password', 'nexvio' ), 'pwd', 'nxlr-' . $uid . '-pwd', 'password', 'current-password' );
			$fields .= '<div class="nxlr__row"><label class="nxlr__opt nxlr__opt--single"><input type="checkbox" name="remember" value="1"><span>' . esc_html__( 'Remember me', 'nexvio' ) . '</span></label><button type="button" class="nxlr__link" data-nxlr-go="lost">' . esc_html__( 'Forgot password?', 'nexvio' ) . '</button></div>';
			if ( $args['switch'] && $can ) {
				$alt = '<p class="nxlr__alt">' . esc_html__( 'New here?', 'nexvio' ) . ' <button type="button" class="nxlr__link" data-nxlr-go="register">' . esc_html__( 'Register', 'nexvio' ) . '</button></p>';
			}
		} elseif ( 'register' === $type ) {
			$title = $t['title'];
			$sub   = $t['subtitle'];
			foreach ( self::fields_from( $s ) as $f ) {
				$fields .= self::field_html( $f, $uid, $f['default'] );
			}
			$alt = ! $args['switch'] ? '' : '<p class="nxlr__alt">' . esc_html__( 'Already have an account?', 'nexvio' ) . ' <button type="button" class="nxlr__link" data-nxlr-go="login">' . esc_html__( 'Log in', 'nexvio' ) . '</button></p>';
		} else {
			$title  = __( 'Forgot your password?', 'nexvio' );
			$sub    = __( 'Enter your email or username and we will send you a link to choose a new password.', 'nexvio' );
			$btn    = __( 'Send reset link', 'nexvio' );
			$fields = self::plain_field( __( 'Username or email', 'nexvio' ), 'user_login', 'nxlr-' . $uid . '-lost', 'text', 'username' );
			$alt    = '<p class="nxlr__alt"><button type="button" class="nxlr__link" data-nxlr-go="login">&larr; ' . esc_html__( 'Back to log in', 'nexvio' ) . '</button></p>';
			$tpl    = (int) $s['login_tpl'];
			$col    = ! empty( $s['login']['color'] ) ? $s['login']['color'] : $s['main_color'];
		}

		$html  = '<div class="nxlr nxlr--t' . (int) $tpl . ' nxlr--' . ( 'dark' === $s['theme'] ? 'dark' : 'light' ) . ' nxlr--' . esc_attr( $type ) . '" style="' . esc_attr( self::style_attr( $col ) ) . '" data-nxlr-form="' . esc_attr( $type ) . '">';
		$html .= $side;
		$html .= '<div class="nxlr__main">' . $tabs;
		$html .= '<h2 class="nxlr__title" id="nxlr-' . esc_attr( $uid ) . '-title-' . esc_attr( $type ) . '">' . esc_html( $title ) . '</h2>';
		if ( '' !== $sub ) {
			$html .= '<p class="nxlr__sub">' . esc_html( $sub ) . '</p>';
		}
		$html .= $msg;
		$html .= '<form class="nxlr__form" method="post" action="" novalidate>' . $nonce . $fields . $hp;
		$html .= '<button type="submit" class="nxlr__btn"><span class="nxlr__btn-t">' . esc_html( $btn ) . '</span></button></form>';
		$html .= $alt . '</div></div>';
		return wp_kses( $html, self::allowed() );
	}

	private static function fields_from( $s ) {
		return array_values(
			array_filter(
				$s['fields'],
				function ( $f ) {
					return ! empty( $f['enabled'] );
				}
			)
		);
	}

	/**
	 * All the views (login, register, lost password) that can be switched without a reload.
	 *
	 * @param string $first  login|register: the view that is shown first.
	 * @param string $mode   popup|inline.
	 */
	public static function container_html( $first = 'login', $mode = 'inline', $settings = null, $only = 'both' ) {
		++self::$uid;
		$uid   = 'p' . self::$uid;
		$s     = is_array( $settings ) ? $settings : self::all();
		$can   = 'yes' === $s['register_enabled'] && 'login' !== $only;
		$login = 'register' !== $only || ! $can;
		$first = ( 'register' === $first && $can ) || ! $login ? 'register' : 'login';
		$red   = self::account_url();
		if ( 'inline' === $mode && ! ( function_exists( 'is_account_page' ) && is_account_page() ) ) {
			$red = is_singular() ? get_permalink() : $red;
		}
		if ( 'inline' === $mode ) {
			self::$inline_done = true;
		}
		$switch = $login && $can;
		$views  = array();
		if ( $login ) {
			$views[] = 'login';
		}
		if ( $can ) {
			$views[] = 'register';
		}
		if ( $login ) {
			$views[] = 'lost';
		}
		$html = '';
		foreach ( $views as $v ) {
			$html .= '<div class="nxlr-view" data-view="' . esc_attr( $v ) . '"' . ( $v === $first ? '' : ' hidden' ) . '>' . self::form_html( $v, array( 'switch' => $switch, 'uid' => $uid, 'settings' => $s, 'redirect' => $red ) ) . '</div>';
		}
		return '<div class="nxlr-wrap nxlr-wrap--' . esc_attr( $mode ) . '" data-nxlr-uid="' . esc_attr( $uid ) . '">' . $html . '</div>';
	}

	public static function popup_html() {
		$inner = self::container_html( 'login', 'popup' );
		$html  = '<div class="nxlr-pop" id="nxlr-pop" hidden role="dialog" aria-modal="true" aria-label="' . esc_attr__( 'Log in or create an account', 'nexvio' ) . '"><div class="nxlr-pop__ov" data-nxlr-close></div><div class="nxlr-pop__box"><button type="button" class="nxlr-pop__x" data-nxlr-close aria-label="' . esc_attr__( 'Close', 'nexvio' ) . '"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" fill="none"/></svg></button>' . $inner . '</div></div>';
		return wp_kses( $html, self::allowed() );
	}

	/* --------------------------------------------------------------------- AJAX */

	/**
	 * Checks the nonce and the honeypot field, then returns the request values.
	 * Every AJAX handler reads its input from the returned array, so no value is used before it was verified.
	 *
	 * @return array
	 */
	private static function request() {
		$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, self::NONCE ) ) {
			wp_send_json_error( array( 'message' => __( 'Your session expired. Please reload the page and try again.', 'nexvio' ) ), 403 );
		}
		$req = wp_unslash( $_POST ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Each value is sanitized or validated where it is used.
		if ( ! empty( $req['nxlr_hp'] ) ) {
			wp_send_json_error( array( 'message' => __( 'Something went wrong. Please try again.', 'nexvio' ) ) );
		}
		return $req;
	}

	private static function clean_error( $err ) {
		if ( ! is_wp_error( $err ) ) {
			return __( 'Something went wrong. Please try again.', 'nexvio' );
		}
		if ( in_array( $err->get_error_code(), array( 'invalid_username', 'invalid_email', 'incorrect_password', 'authentication_failed' ), true ) ) {
			return __( 'The username, email or password is not correct.', 'nexvio' );
		}
		$m = trim( wp_strip_all_tags( $err->get_error_message() ) );
		return '' !== $m ? $m : __( 'Something went wrong. Please try again.', 'nexvio' );
	}

	/**
	 * Where a visitor goes after login or registration.
	 * "default" (the setting that is used when nothing was chosen): the page the form was on, or My Account.
	 *
	 * @param array  $req Request values (redirect_to).
	 * @param string $key after_login or after_register.
	 */
	private static function redirect_url( $req, $key = 'after_login' ) {
		$default = self::account_url();
		$raw     = isset( $req['redirect_to'] ) ? esc_url_raw( $req['redirect_to'] ) : '';
		$here    = $raw ? wp_validate_redirect( $raw, $default ) : $default;
		$s       = self::all();
		switch ( $s[ $key ] ) {
			case 'account':
				return self::account_url();
			case 'home':
				return home_url( '/' );
			case 'page':
				$url = $s[ $key . '_page' ] ? get_permalink( (int) $s[ $key . '_page' ] ) : '';
				return $url ? $url : $here;
		}
		return $here;
	}

	public static function ajax_login() {
		$req = self::request();
		if ( is_user_logged_in() ) {
			wp_send_json_success( array( 'message' => __( 'You are already logged in.', 'nexvio' ), 'redirect' => self::redirect_url( $req ) ) );
		}
		$login = isset( $req['log'] ) ? trim( sanitize_text_field( $req['log'] ) ) : '';
		// Passwords must reach WordPress exactly as typed, so they are not sanitized.
		$pass = isset( $req['pwd'] ) ? (string) $req['pwd'] : '';
		$errs = array();
		if ( '' === $login ) {
			$errs['log'] = __( 'Enter your username or email.', 'nexvio' );
		}
		if ( '' === $pass ) {
			$errs['pwd'] = __( 'Enter your password.', 'nexvio' );
		}
		if ( $errs ) {
			wp_send_json_error( array( 'message' => __( 'Please fix the highlighted fields.', 'nexvio' ), 'errors' => $errs ) );
		}
		$user = wp_signon(
			array(
				'user_login'    => $login,
				'user_password' => $pass,
				'remember'      => ! empty( $req['remember'] ),
			),
			is_ssl()
		);
		if ( is_wp_error( $user ) ) {
			wp_send_json_error( array( 'message' => self::clean_error( $user ) ) );
		}
		wp_send_json_success( array( 'message' => __( 'You are logged in.', 'nexvio' ), 'redirect' => self::redirect_url( $req ), 'logged_in' => true ) );
	}

	public static function ajax_lost() {
		$req   = self::request();
		$login = isset( $req['user_login'] ) ? trim( sanitize_text_field( $req['user_login'] ) ) : '';
		if ( '' === $login ) {
			wp_send_json_error( array( 'message' => __( 'Please fix the highlighted fields.', 'nexvio' ), 'errors' => array( 'user_login' => __( 'Enter your username or email.', 'nexvio' ) ) ) );
		}
		$res = retrieve_password( $login );
		if ( is_wp_error( $res ) && ! in_array( $res->get_error_code(), array( 'invalidcombo', 'invalid_email' ), true ) ) {
			wp_send_json_error( array( 'message' => self::clean_error( $res ) ) );
		}
		wp_send_json_success( array( 'message' => __( 'If an account exists for that email or username, a link to choose a new password has been sent.', 'nexvio' ) ) );
	}

	/**
	 * Validates and sanitizes the value of one field.
	 *
	 * @return mixed|WP_Error
	 */
	public static function clean_value( $f, $raw ) {
		$type  = $f['type'];
		$label = $f['label'];
		$req   = ! empty( $f['required'] );
		$opts  = self::parse_options( $f['options'] );
		/* translators: %s: field label. */
		$need = sprintf( __( '%s is required.', 'nexvio' ), $label );

		if ( 'password' === $type ) {
			$v = is_string( $raw ) ? $raw : '';
			if ( '' === $v ) {
				return $req ? new WP_Error( 'req', $need ) : '';
			}
			if ( strlen( $v ) < 8 ) {
				return new WP_Error( 'short', __( 'Use at least 8 characters.', 'nexvio' ) );
			}
			return $v;
		}
		if ( 'checkbox' === $type && $opts ) {
			$list = array();
			foreach ( (array) $raw as $r ) {
				$r = is_string( $r ) ? sanitize_text_field( $r ) : '';
				if ( '' !== $r && isset( $opts[ $r ] ) ) {
					$list[] = $r;
				}
			}
			return ( $req && ! $list ) ? new WP_Error( 'req', $need ) : $list;
		}
		if ( is_array( $raw ) ) {
			return new WP_Error( 'bad', __( 'This value is not valid.', 'nexvio' ) );
		}
		$v = is_string( $raw ) ? trim( $raw ) : '';
		if ( 'checkbox' === $type ) {
			$on = 'yes' === $v;
			return ( $req && ! $on ) ? new WP_Error( 'req', $need ) : ( $on ? 'yes' : '' );
		}
		if ( '' === $v ) {
			return $req ? new WP_Error( 'req', $need ) : '';
		}
		switch ( $type ) {
			case 'email':
				$v = sanitize_email( $v );
				return is_email( $v ) ? $v : new WP_Error( 'email', __( 'Enter a valid email address.', 'nexvio' ) );
			case 'number':
				$v = sanitize_text_field( $v );
				return is_numeric( $v ) ? $v : new WP_Error( 'num', __( 'Enter a number.', 'nexvio' ) );
			case 'phone':
				$v = sanitize_text_field( $v );
				return preg_match( '/^\+?[0-9\s().\-]{6,20}$/', $v ) ? $v : new WP_Error( 'phone', __( 'Enter a valid phone number.', 'nexvio' ) );
			case 'url':
				$v = esc_url_raw( $v );
				return ( $v && preg_match( '#^https?://#i', $v ) ) ? $v : new WP_Error( 'url', __( 'Enter a valid web address starting with http:// or https://.', 'nexvio' ) );
			case 'date':
				$ok = preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/', $v, $m ) && checkdate( (int) $m[2], (int) $m[3], (int) $m[1] );
				return $ok ? $v : new WP_Error( 'date', __( 'Enter a valid date.', 'nexvio' ) );
			case 'select':
			case 'radio':
				$v = sanitize_text_field( $v );
				if ( $opts && ! isset( $opts[ $v ] ) ) {
					return new WP_Error( 'opt', __( 'Choose one of the options.', 'nexvio' ) );
				}
				return $v;
			case 'textarea':
				return mb_substr( sanitize_textarea_field( $v ), 0, 5000 );
			default:
				if ( 'user_login' === $f['name'] ) {
					$v = sanitize_user( $v, true );
					if ( '' === $v || ! validate_username( $v ) ) {
						return new WP_Error( 'login', __( 'This username is not valid.', 'nexvio' ) );
					}
					if ( username_exists( $v ) ) {
						return new WP_Error( 'login', __( 'This username is already taken.', 'nexvio' ) );
					}
					return $v;
				}
				return mb_substr( sanitize_text_field( $v ), 0, 255 );
		}
	}

	public static function meta_key( $name ) {
		return in_array( $name, self::woo_names(), true ) ? $name : self::META_PREFIX . $name;
	}

	public static function yes() {
		return 'yes';
	}

	public static function ajax_register() {
		$req = self::request();
		$s   = self::all();
		if ( 'yes' !== $s['register_enabled'] ) {
			wp_send_json_error( array( 'message' => __( 'Registration is closed.', 'nexvio' ) ) );
		}
		if ( is_user_logged_in() ) {
			wp_send_json_error( array( 'message' => __( 'You are already logged in.', 'nexvio' ) ) );
		}
		if ( ! function_exists( 'wc_create_new_customer' ) ) {
			wp_send_json_error( array( 'message' => __( 'Registration is not available right now.', 'nexvio' ) ) );
		}
		// Each value is validated and sanitized per field type in clean_value().
		$raw     = isset( $req['f'] ) && is_array( $req['f'] ) ? $req['f'] : array();
		$errors  = array();
		$clean   = array();
		foreach ( self::fields_from( $s ) as $f ) {
			$name = $f['name'];
			$res  = self::clean_value( $f, isset( $raw[ $name ] ) ? $raw[ $name ] : '' );
			if ( is_wp_error( $res ) ) {
				$errors[ $name ] = $res->get_error_message();
				continue;
			}
			$clean[ $name ] = $res;
		}
		$email = isset( $clean['user_email'] ) ? $clean['user_email'] : '';
		if ( '' !== $email && email_exists( $email ) ) {
			$errors['user_email'] = __( 'An account with this email already exists. Please log in.', 'nexvio' );
		}
		if ( $errors ) {
			wp_send_json_error( array( 'message' => __( 'Please fix the highlighted fields.', 'nexvio' ), 'errors' => $errors ) );
		}
		if ( '' === $email ) {
			wp_send_json_error( array( 'message' => __( 'Enter a valid email address.', 'nexvio' ), 'errors' => array( 'user_email' => __( 'Enter a valid email address.', 'nexvio' ) ) ) );
		}

		$username  = ! empty( $clean['user_login'] ) ? $clean['user_login'] : wc_create_new_customer_username( $email, array() );
		$password  = isset( $clean['user_pass'] ) ? $clean['user_pass'] : '';
		$generated = '' === $password;
		$args      = array();
		foreach ( array( 'first_name', 'last_name', 'nickname', 'display_name', 'description', 'user_url' ) as $core ) {
			if ( isset( $clean[ $core ] ) && '' !== $clean[ $core ] ) {
				$args[ $core ] = $clean[ $core ];
			}
		}
		if ( ! isset( $args['display_name'] ) && ! empty( $args['first_name'] ) ) {
			$args['display_name'] = trim( $args['first_name'] . ( ! empty( $args['last_name'] ) ? ' ' . $args['last_name'] : '' ) );
		}
		if ( $generated ) {
			add_filter( 'pre_option_woocommerce_registration_generate_password', array( __CLASS__, 'yes' ) );
		}
		$uid = wc_create_new_customer( $email, $username, $password, $args );
		if ( $generated ) {
			remove_filter( 'pre_option_woocommerce_registration_generate_password', array( __CLASS__, 'yes' ) );
		}
		if ( is_wp_error( $uid ) ) {
			wp_send_json_error( array( 'message' => self::clean_error( $uid ) ) );
		}
		foreach ( $clean as $name => $value ) {
			if ( in_array( $name, self::core_names(), true ) || '' === $value || array() === $value ) {
				continue;
			}
			update_user_meta( $uid, self::meta_key( $name ), $value );
		}

		$login = ! $generated && apply_filters( 'woocommerce_registration_auth_new_customer', true, $uid );
		if ( $login ) {
			wc_set_customer_auth_cookie( $uid );
			wp_send_json_success( array( 'message' => __( 'Your account has been created. Welcome!', 'nexvio' ), 'redirect' => self::redirect_url( $req, 'after_register' ), 'logged_in' => true ) );
		}
		wp_send_json_success( array( 'message' => $generated ? __( 'Your account has been created. We sent you an email with a link to set your password.', 'nexvio' ) : __( 'Your account has been created. You can log in now.', 'nexvio' ), 'logged_in' => false ) );
	}

	/* ------------------------------------------------------- saved information */

	private static function profile_fields() {
		$skip = array( 'user_pass', 'user_email', 'user_login', 'first_name', 'last_name' );
		return array_values(
			array_filter(
				self::fields_from( self::all() ),
				function ( $f ) use ( $skip ) {
					return ! in_array( $f['name'], $skip, true ) && 0 !== strpos( $f['name'], 'billing_' );
				}
			)
		);
	}

	public static function get_value( $user_id, $f ) {
		$name = $f['name'];
		if ( in_array( $name, array( 'nickname', 'description' ), true ) ) {
			return get_user_meta( $user_id, $name, true );
		}
		if ( in_array( $name, array( 'display_name', 'user_url' ), true ) ) {
			$u = get_userdata( $user_id );
			return $u ? $u->$name : '';
		}
		return get_user_meta( $user_id, self::meta_key( $name ), true );
	}

	private static function set_value( $user_id, $f, $value ) {
		$name = $f['name'];
		if ( in_array( $name, array( 'display_name', 'user_url' ), true ) ) {
			wp_update_user( array( 'ID' => $user_id, $name => $value ) );
			return;
		}
		if ( in_array( $name, array( 'nickname', 'description' ), true ) ) {
			update_user_meta( $user_id, $name, $value );
			return;
		}
		if ( '' === $value || array() === $value ) {
			delete_user_meta( $user_id, self::meta_key( $name ) );
			return;
		}
		update_user_meta( $user_id, self::meta_key( $name ), $value );
	}

	public static function display_value( $f, $v ) {
		if ( is_array( $v ) ) {
			$opts = self::parse_options( $f['options'] );
			$v    = array_map(
				function ( $x ) use ( $opts ) {
					return isset( $opts[ $x ] ) ? $opts[ $x ] : $x;
				},
				$v
			);
			return implode( ', ', $v );
		}
		if ( 'checkbox' === $f['type'] ) {
			return 'yes' === $v ? __( 'Yes', 'nexvio' ) : '';
		}
		if ( in_array( $f['type'], array( 'select', 'radio' ), true ) ) {
			$opts = self::parse_options( $f['options'] );
			return isset( $opts[ $v ] ) ? $opts[ $v ] : (string) $v;
		}
		return (string) $v;
	}

	public static function account_fields() {
		$fields = self::profile_fields();
		if ( ! $fields ) {
			return;
		}
		$uid = get_current_user_id();
		foreach ( $fields as $f ) {
			$value = self::get_value( $uid, $f );
			echo '<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide nxlr-acc">' . wp_kses( self::account_input( $f, $value ), self::allowed() ) . '</p>';
		}
	}

	private static function account_input( $f, $value ) {
		$id   = 'nxlr-acc-' . $f['name'];
		$nm   = 'nxlr_acc[' . $f['name'] . ']';
		$opts = self::parse_options( $f['options'] );
		$star = ! empty( $f['required'] ) ? ' <span class="required">*</span>' : '';
		$lab  = '<label for="' . esc_attr( $id ) . '">' . esc_html( $f['label'] ) . $star . '</label>';
		switch ( $f['type'] ) {
			case 'textarea':
				return $lab . '<textarea class="woocommerce-Input input-text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $nm ) . '" rows="4">' . esc_textarea( (string) $value ) . '</textarea>';
			case 'select':
				$h = $lab . '<select class="woocommerce-Input" id="' . esc_attr( $id ) . '" name="' . esc_attr( $nm ) . '"><option value=""></option>';
				foreach ( $opts as $v => $l ) {
					$h .= '<option value="' . esc_attr( $v ) . '"' . selected( (string) $value, (string) $v, false ) . '>' . esc_html( $l ) . '</option>';
				}
				return $h . '</select>';
			case 'radio':
			case 'checkbox':
				$vals = is_array( $value ) ? array_map( 'strval', $value ) : array( (string) $value );
				if ( 'checkbox' === $f['type'] && ! $opts ) {
					return '<label for="' . esc_attr( $id ) . '"><input type="checkbox" id="' . esc_attr( $id ) . '" name="' . esc_attr( $nm ) . '" value="yes"' . checked( in_array( 'yes', $vals, true ), true, false ) . '> ' . esc_html( $f['label'] ) . $star . '</label>';
				}
				$h = '<span class="nxlr-acc__lab">' . esc_html( $f['label'] ) . $star . '</span>';
				foreach ( $opts as $v => $l ) {
					$h .= '<label class="nxlr-acc__opt"><input type="' . ( 'radio' === $f['type'] ? 'radio' : 'checkbox' ) . '" name="' . esc_attr( $nm ) . ( 'radio' === $f['type'] ? '' : '[]' ) . '" value="' . esc_attr( $v ) . '"' . checked( in_array( (string) $v, $vals, true ), true, false ) . '> ' . esc_html( $l ) . '</label> ';
				}
				return $h;
			default:
				$map = array( 'text' => 'text', 'email' => 'email', 'password' => 'text', 'number' => 'number', 'phone' => 'tel', 'date' => 'date', 'url' => 'url' );
				$t   = isset( $map[ $f['type'] ] ) ? $map[ $f['type'] ] : 'text';
				return $lab . '<input type="' . esc_attr( $t ) . '" class="woocommerce-Input input-text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $nm ) . '" value="' . esc_attr( is_array( $value ) ? '' : (string) $value ) . '"' . ( 'number' === $f['type'] ? ' step="any"' : '' ) . '>';
		}
	}

	/**
	 * Reads the posted account fields. Called inside the My Account form handler, which has already verified its own nonce.
	 */
	private static function posted_account() {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Nonce is checked by WooCommerce before these hooks run; every value is validated in clean_value().
		return isset( $_POST['nxlr_acc'] ) && is_array( $_POST['nxlr_acc'] ) ? wp_unslash( $_POST['nxlr_acc'] ) : array();
	}

	public static function account_validate( $errors, $user ) {
		$raw = self::posted_account();
		foreach ( self::profile_fields() as $f ) {
			$res = self::clean_value( $f, isset( $raw[ $f['name'] ] ) ? $raw[ $f['name'] ] : '' );
			if ( is_wp_error( $res ) ) {
				$errors->add( 'nxlr_' . $f['name'], $res->get_error_message() );
			}
		}
	}

	public static function account_save( $user_id ) {
		$raw = self::posted_account();
		foreach ( self::profile_fields() as $f ) {
			$res = self::clean_value( $f, isset( $raw[ $f['name'] ] ) ? $raw[ $f['name'] ] : '' );
			if ( ! is_wp_error( $res ) ) {
				self::set_value( $user_id, $f, $res );
			}
		}
	}

	public static function dashboard_details() {
		$uid  = get_current_user_id();
		$rows = '';
		foreach ( self::fields_from( self::all() ) as $f ) {
			if ( in_array( $f['name'], array( 'user_pass', 'user_login' ), true ) ) {
				continue;
			}
			if ( 'user_email' === $f['name'] ) {
				$u = get_userdata( $uid );
				$v = $u ? $u->user_email : '';
			} elseif ( in_array( $f['name'], array( 'first_name', 'last_name' ), true ) ) {
				$v = get_user_meta( $uid, $f['name'], true );
			} else {
				$v = self::get_value( $uid, $f );
			}
			$v = self::display_value( $f, $v );
			if ( '' !== trim( (string) $v ) ) {
				$rows .= '<dt>' . esc_html( $f['label'] ) . '</dt><dd>' . esc_html( $v ) . '</dd>';
			}
		}
		if ( '' === $rows ) {
			return;
		}
		wp_enqueue_style( 'nexvio-login-register', NEXVIO_URL . 'assets/css/login-register.css', array(), Nexvio_Plugin::ver( 'assets/css/login-register.css' ) );
		echo '<section class="nxlr-details"><h3>' . esc_html__( 'Your details', 'nexvio' ) . '</h3><dl>' . $rows . '</dl></section>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Every part of $rows is escaped above.
	}

	public static function admin_profile( $user ) {
		$rows = '';
		foreach ( self::profile_fields() as $f ) {
			$v = self::display_value( $f, self::get_value( $user->ID, $f ) );
			if ( '' !== trim( (string) $v ) ) {
				$rows .= '<tr><th>' . esc_html( $f['label'] ) . '</th><td>' . esc_html( $v ) . '</td></tr>';
			}
		}
		if ( '' === $rows ) {
			return;
		}
		echo '<h2>' . esc_html__( 'Registration details (Nexvio)', 'nexvio' ) . '</h2><table class="form-table" role="presentation">' . $rows . '</table>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Every part of $rows is escaped above.
	}
}
