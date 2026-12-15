<?php
/**
 * Cart page totals: only the Subtotal is shown.
 *
 * Shipping (e.g. "Standard delivery: £15.00", "Calculate shipping"), VAT / tax and the Total
 * are hidden on the cart page and are shown on the checkout page only.
 *
 * Works with the WooCommerce cart (shortcode / block) and the Elementor Pro Cart widget.
 * To switch it off:  add_filter( 'nexvio_simplify_cart_totals', '__return_false' );
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Nexvio_Cart_Page {

	const DONE       = 'nexvio_cart_page_done';
	const TEMPLATE   = 'default';               /* the page layout stays the default one */
	const WIDGET     = 'shortcode';               /* Elementor core Shortcode widget, used when Elementor Pro is not active */
	const PRO_WIDGET = 'woocommerce-cart';        /* Elementor Pro Cart widget: follows the Elementor global colours */

	public static function init() {
		add_action( 'admin_init', array( __CLASS__, 'finish' ) ); /* sets up the cart page once (same padding as the My Account page) */
		add_filter( 'woocommerce_cart_needs_shipping', array( __CLASS__, 'needs_shipping' ), 99 );
		add_filter( 'woocommerce_cart_tax_totals', array( __CLASS__, 'tax_totals' ), 99 );
		add_action( 'wp_head', array( __CLASS__, 'css' ), 99 );
	}

	/* true on the cart page only (never on checkout, never in the admin) */
	private static function on_cart() {
		if ( is_admin() && ! wp_doing_ajax() ) {
			return false;
		}
		/* is_cart() is only safe once the main query is ready (or inside a WooCommerce cart ajax call) */
		if ( ! did_action( 'wp' ) && ! defined( 'WOOCOMMERCE_CART' ) ) {
			return false;
		}
		if ( ! function_exists( 'is_cart' ) || ! is_cart() ) {
			return false;
		}
		if ( function_exists( 'is_checkout' ) && is_checkout() ) {
			return false;
		}
		/* phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Nexvio hook */
		return (bool) apply_filters( 'nexvio_simplify_cart_totals', true );
	}

	/* no shipping row (and no shipping price) on the cart page */
	public static function needs_shipping( $needs ) {
		return self::on_cart() ? false : $needs;
	}

	/* no VAT / tax rows on the cart page */
	public static function tax_totals( $taxes ) {
		return self::on_cart() ? array() : $taxes;
	}

	/* the same rows hidden in the page itself: also covers the single "Tax" row, the Total row and ajax refreshes */
	public static function css() {
		if ( ! self::on_cart() ) {
			return;
		}
		$sel = array(
			'.cart_totals tr.shipping',
			'.cart_totals tr.woocommerce-shipping-totals',
			'.cart_totals tr.tax-rate',
			'.cart_totals tr.tax-total',
			'.cart_totals tr.order-total',
			'.cart_totals .woocommerce-shipping-calculator',
			'.cart_totals .shipping-calculator-button',
			'.e-cart__totals tr.shipping',
			'.e-cart__totals tr.woocommerce-shipping-totals',
			'.e-cart__totals tr.tax-rate',
			'.e-cart__totals tr.tax-total',
			'.e-cart__totals tr.order-total',
			'.e-cart__totals .woocommerce-shipping-calculator',
			'.e-cart__totals .shipping-calculator-button',
			'.elementor-widget-woocommerce-cart tr.shipping',
			'.elementor-widget-woocommerce-cart tr.woocommerce-shipping-totals',
			'.elementor-widget-woocommerce-cart tr.tax-rate',
			'.elementor-widget-woocommerce-cart tr.tax-total',
			'.elementor-widget-woocommerce-cart tr.order-total',
			'.elementor-widget-woocommerce-cart .woocommerce-shipping-calculator',
			'.elementor-widget-woocommerce-cart .shipping-calculator-button',
		);
		echo '<style id="nexvio-cart-totals">' . implode( ',', $sel ) . '{display:none!important}</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static CSS
	}

	/* ---------- Cart page design: Elementor Full Width, Cart widget, same padding as My Account ---------- */

	public static function finish() {
		self::apply(); /* runs on every admin page: a deleted page is rebuilt and its design is kept */
	}

	private static function ready() {
		return defined( 'ELEMENTOR_VERSION' ) && class_exists( '\Elementor\Plugin' ) && class_exists( 'WooCommerce' );
	}

	private static function page_id() {
		$id = function_exists( 'wc_get_page_id' ) ? (int) wc_get_page_id( 'cart' ) : 0;
		return $id > 0 && 'publish' === get_post_status( $id ) ? $id : 0;
	}

	private static function el_id() {
		return substr( md5( wp_generate_password( 12, false ) . microtime() ), 0, 7 );
	}

	private static function pad( $top, $right, $bottom, $left ) {
		return array( 'unit' => 'px', 'top' => (string) $top, 'right' => (string) $right, 'bottom' => (string) $bottom, 'left' => (string) $left, 'isLinked' => false );
	}

	private static function is_pro() {
		return defined( 'ELEMENTOR_PRO_VERSION' );
	}

	private static function containers_on() {
		try {
			$exp = \Elementor\Plugin::$instance->experiments;
			return $exp && $exp->is_feature_active( 'container' );
		} catch ( \Throwable $e ) {
			return false;
		}
	}

	private static function widget() {
		$pro = self::is_pro();
		return array(
			'id'         => self::el_id(),
			'elType'     => 'widget',
			'widgetType' => $pro ? self::PRO_WIDGET : self::WIDGET,
			'settings'   => $pro ? array() : array( 'shortcode' => '[woocommerce_cart]' ),
			'elements'   => array(),
		);
	}

	/* true when the page holds nothing but the cart shortcode, WooCommerce cart blocks, or is empty */
	private static function is_plain( $content ) {
		$content = (string) $content;
		if ( '' === trim( $content ) ) {
			return true;
		}
		$rest = str_replace( '[woocommerce_cart]', '', $content );
		preg_match_all( '/<!--\s*\/?wp:([a-z0-9\/_-]+)/i', $rest, $m );
		foreach ( $m[1] as $name ) {
			if ( 0 !== strpos( $name, 'woocommerce/' ) ) {
				return false;
			}
		}
		if ( $m[1] ) {
			return true;
		}
		$rest = preg_replace( '/<!--.*?-->/s', '', $rest );
		$rest = preg_replace( '/<[^>]*>/', '', $rest );
		return '' === trim( (string) $rest );
	}

	/* replaces a [woocommerce_cart] shortcode widget with the Elementor Pro widget; returns true when it did */
	private static function swap_shortcode( &$elements ) {
		$done = false;
		foreach ( $elements as &$el ) {
			if ( ! is_array( $el ) ) {
				continue;
			}
			if ( isset( $el['widgetType'] ) && 'shortcode' === $el['widgetType'] && isset( $el['settings']['shortcode'] ) && false !== strpos( (string) $el['settings']['shortcode'], 'woocommerce_cart' ) ) {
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
			if ( self::is_pro() && self::swap_shortcode( $data ) ) {
				update_post_meta( $page_id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
				delete_post_meta( $page_id, '_elementor_css' );
			}
			return true; /* the page already has an Elementor design: leave the rest of it */
		}

		$post = get_post( $page_id );
		if ( ! $post || ! self::is_plain( $post->post_content ) ) {
			return true; /* the page has its own content: leave it */
		}

		$pad_block = array(
			'padding'        => self::pad( 60, 20, 60, 20 ),
			'padding_tablet' => self::pad( 60, 20, 60, 20 ),
			'padding_mobile' => self::pad( 40, 20, 40, 20 ),
		);
		if ( self::containers_on() ) {
			$data[] = array(
				'id'       => self::el_id(),
				'elType'   => 'container',
				'settings' => array( 'flex_direction' => 'column' ) + $pad_block,
				'elements' => array( self::widget() ),
				'isInner'  => false,
			);
		} else {
			$data[] = array(
				'id'       => self::el_id(),
				'elType'   => 'section',
				'settings' => $pad_block,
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

		/* Full Width page; the old cart shortcode / block is kept in a backup field */
		update_post_meta( $page_id, '_wp_page_template', self::TEMPLATE );
		if ( '' !== trim( (string) $post->post_content ) ) {
			update_post_meta( $page_id, '_nexvio_cart_backup', $post->post_content );
			wp_update_post( array( 'ID' => $page_id, 'post_content' => '' ) );
		}
		update_post_meta( $page_id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
		update_post_meta( $page_id, '_elementor_edit_mode', 'builder' );
		update_post_meta( $page_id, '_elementor_template_type', 'wp-page' );
		if ( defined( 'ELEMENTOR_VERSION' ) ) {
			update_post_meta( $page_id, '_elementor_version', ELEMENTOR_VERSION );
		}
		delete_post_meta( $page_id, '_elementor_css' );
		return true;
	}
}
