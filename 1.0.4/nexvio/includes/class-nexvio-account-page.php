<?php
/**
 * The WooCommerce My Account page, set up by default as an Elementor Full Width page.
 *
 * Default design: Elementor Full Width page, default container width,
 * padding 60px 20px (desktop), 60px 20px (tablet), 40px 20px (mobile).
 * The WooCommerce My Account (the [woocommerce_my_account] shortcode) is placed in an Elementor Shortcode widget.
 *
 * It only touches a My Account page that has no Elementor design yet and holds nothing but the My Account
 * shortcode. A page you already designed in Elementor (or in the block editor) is never changed.
 * It is checked once, when the administrator opens the dashboard, and is not checked again after that.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Nexvio_Account_Page {

	const DONE     = 'nexvio_account_page_done_v2';
	const TEMPLATE = 'default';               /* the page layout stays the default one */
	const WIDGET   = 'shortcode';               /* Elementor core Shortcode widget, used when Elementor Pro is not active */
	const PRO_WIDGET = 'woocommerce-my-account'; /* Elementor Pro My Account widget: follows the Elementor global colours */

	public static function init() {
		add_action( 'admin_init', array( __CLASS__, 'finish' ) );
	}

	/* Sets the page up once. It waits while Elementor or WooCommerce is not ready yet. */
	public static function finish() {
		self::apply(); /* runs on every admin page: a deleted page is rebuilt and its design is kept */
	}

	private static function ready() {
		return defined( 'ELEMENTOR_VERSION' ) && class_exists( '\Elementor\Plugin' ) && class_exists( 'WooCommerce' );
	}

	private static function page_id() {
		$id = function_exists( 'wc_get_page_id' ) ? (int) wc_get_page_id( 'myaccount' ) : 0;
		return $id > 0 && 'publish' === get_post_status( $id ) ? $id : 0;
	}

	private static function el_id() {
		return substr( md5( wp_generate_password( 12, false ) . microtime() ), 0, 7 );
	}

	private static function pad( $top, $right, $bottom, $left ) {
		return array( 'unit' => 'px', 'top' => (string) $top, 'right' => (string) $right, 'bottom' => (string) $bottom, 'left' => (string) $left, 'isLinked' => false );
	}

	private static function containers_on() {
		try {
			$exp = \Elementor\Plugin::$instance->experiments;
			return $exp && $exp->is_feature_active( 'container' );
		} catch ( \Throwable $e ) {
			return false;
		}
	}

	private static function is_pro() {
		return defined( 'ELEMENTOR_PRO_VERSION' );
	}

	private static function widget() {
		$pro = self::is_pro();
		return array(
			'id'         => self::el_id(),
			'elType'     => 'widget',
			'widgetType' => $pro ? self::PRO_WIDGET : self::WIDGET,
			'settings'   => $pro ? array() : array( 'shortcode' => '[woocommerce_my_account]' ),
			'elements'   => array(),
		);
	}

	/* replaces a [woocommerce_my_account] shortcode widget with the Elementor Pro widget; returns true when it did */
	private static function swap_shortcode( &$elements ) {
		$done = false;
		foreach ( $elements as &$el ) {
			if ( ! is_array( $el ) ) {
				continue;
			}
			if ( isset( $el['widgetType'] ) && 'shortcode' === $el['widgetType'] && isset( $el['settings']['shortcode'] ) && false !== strpos( (string) $el['settings']['shortcode'], 'woocommerce_my_account' ) ) {
				$el   = self::widget();
				$done = true;
				continue;
			}
			if ( ! empty( $el['elements'] ) && self::swap_shortcode( $el['elements'] ) ) {
				$done = true;
			}
		}
		unset( $el );
		return $done;
	}

	/* true when the page holds nothing but the My Account shortcode (or is empty) */
	private static function is_plain( $post ) {
		$rest = str_replace( '[woocommerce_my_account]', '', (string) $post->post_content );
		$rest = preg_replace( '/<!--.*?-->/s', '', $rest );
		return '' === trim( (string) $rest );
	}

	/* Returns true when the page is done (or must be left alone), false when it has to wait */
	public static function apply() {
		if ( ! self::ready() ) {
			return false;
		}
		$page_id = self::page_id();
		if ( ! $page_id ) {
			return false;
		}
		nexvio_hide_page_title( $page_id );
		$raw  = get_post_meta( $page_id, '_elementor_data', true );
		$data = is_string( $raw ) && '' !== $raw ? json_decode( $raw, true ) : ( is_array( $raw ) ? $raw : array() );
		$data = is_array( $data ) ? $data : array();
		if ( $data ) {
			/* the page already has an Elementor design: only its My Account shortcode is changed to the Elementor widget */
			if ( self::is_pro() && self::swap_shortcode( $data ) ) {
				self::save_data( $page_id, $data );
			}
			return true;
		}
		$post = get_post( $page_id );
		if ( ! $post || ! self::is_plain( $post ) ) {
			return true; /* the page has its own content: leave it */
		}

		if ( self::containers_on() ) {
			$data[] = array(
				'id'       => self::el_id(),
				'elType'   => 'container',
				'settings' => array(
					'flex_direction' => 'column',
					'padding'        => self::pad( 60, 20, 60, 20 ),
					'padding_tablet' => self::pad( 60, 20, 60, 20 ),
					'padding_mobile' => self::pad( 40, 20, 40, 20 ),
				),
				'elements' => array( self::widget() ),
				'isInner'  => false,
			);
		} else {
			$data[] = array(
				'id'       => self::el_id(),
				'elType'   => 'section',
				'settings' => array(
					'padding'        => self::pad( 60, 20, 60, 20 ),
					'padding_tablet' => self::pad( 60, 20, 60, 20 ),
					'padding_mobile' => self::pad( 40, 20, 40, 20 ),
				),
				'elements' => array(
					array(
						'id'       => self::el_id(),
						'elType'   => 'column',
						'settings' => array( '_column_size' => 100, '_inline_size' => null ),
						'elements' => array( self::widget() ),
						'isInner'  => false,
					),
				),
				'isInner'  => false,
			);
		}
		self::save( $page_id, $data );
		return true;
	}

	private static function save_data( $page_id, $data ) {
		update_post_meta( $page_id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
		delete_post_meta( $page_id, '_elementor_css' );
	}

	private static function save( $page_id, $data ) {
		update_post_meta( $page_id, '_wp_page_template', self::TEMPLATE );
		update_post_meta( $page_id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
		update_post_meta( $page_id, '_elementor_edit_mode', 'builder' );
		update_post_meta( $page_id, '_elementor_template_type', 'wp-page' );
		if ( defined( 'ELEMENTOR_VERSION' ) ) {
			update_post_meta( $page_id, '_elementor_version', ELEMENTOR_VERSION );
		}
		delete_post_meta( $page_id, '_elementor_css' );
	}
}
