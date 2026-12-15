<?php
/**
 * Plugin Name:       Nexvio for WooCommerce
 * Description:       Elementor widgets for WooCommerce: product slider, grid, AJAX filter, side cart and a built-in wishlist.
 * Version:           1.0.4
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce, elementor
 * WC requires at least: 6.0
 * WC tested up to:      9.5
 * Author:            Md. Farhan Sadik
 * Text Domain:       nexvio
 * Domain Path:       /languages
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 *
 * @package Nexvio_For_WooCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* a second copy of the plugin is active: stop here instead of crashing the site */
if ( defined( 'NEXVIO_VERSION' ) || class_exists( 'Nexvio_Plugin', false ) ) {
	return;
}

define( 'NEXVIO_VERSION', '1.0.4' );
/* asset revision: raise it when CSS/JS changes without a version bump, so browsers load the new files */
define( 'NEXVIO_ASSET_REV', '57' );
define( 'NEXVIO_FILE', __FILE__ );
define( 'NEXVIO_PATH', plugin_dir_path( __FILE__ ) );
define( 'NEXVIO_URL', plugin_dir_url( __FILE__ ) );

/* WooCommerce HPOS compatibility (the plugin does not touch orders) */
add_action( 'before_woocommerce_init', function () {
	if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
	}
} );

/* install log: reports Active / Deactive to the developer sheet (no settings, nothing visible) */
require_once NEXVIO_PATH . 'includes/class-nexvio-install-tracker.php';
require_once NEXVIO_PATH . 'includes/class-nexvio-wishlist-page.php';
Nexvio_Wishlist_Page::init();
require_once NEXVIO_PATH . 'includes/class-nexvio-checkout-page.php';
Nexvio_Checkout_Page::init();
require_once NEXVIO_PATH . 'includes/class-nexvio-account-page.php';
Nexvio_Account_Page::init(); /* the My Account page: Elementor Full Width, padding 60/20 (40/20 mobile) */
require_once NEXVIO_PATH . 'includes/class-nexvio-cart-page.php';
Nexvio_Cart_Page::init();
/* hides the page title of the Cart, Checkout and My Account pages (Elementor setting + common themes) */
function nexvio_hide_page_title( $page_id ) {
	$ps = get_post_meta( $page_id, '_elementor_page_settings', true );
	$ps = is_array( $ps ) ? $ps : array();
	if ( ! isset( $ps['hide_title'] ) || 'yes' !== $ps['hide_title'] ) {
		$ps['hide_title'] = 'yes';
		update_post_meta( $page_id, '_elementor_page_settings', $ps );
	}
	update_post_meta( $page_id, 'site-post-title', 'disabled' ); /* Astra and similar themes */
}

/* creates a WooCommerce page (Cart, Checkout, My Account) when it is missing; returns [ id, created ] */
function nexvio_ensure_wc_page( $key, $slug, $title, $shortcode ) {
	if ( ! function_exists( 'wc_get_page_id' ) ) {
		return array( 0, false );
	}
	$id = (int) wc_get_page_id( $key );
	if ( $id > 0 && 'publish' === get_post_status( $id ) ) {
		return array( $id, false );
	}
	$id = wp_insert_post( array(
		'post_title'   => $title,
		'post_name'    => $slug,
		'post_content' => $shortcode,
		'post_status'  => 'publish',
		'post_type'    => 'page',
	) );
	if ( is_wp_error( $id ) || ! $id ) {
		return array( 0, false );
	}
	update_option( 'woocommerce_' . $key . '_page_id', $id );
	return array( (int) $id, true );
}

/* once WooCommerce is ready: make the missing Cart / Checkout / My Account pages. Runs before the page designs (priority 5). */
add_action( 'admin_init', function () {
	if ( ! function_exists( 'wc_get_page_id' ) ) {
		return;
	}
	nexvio_ensure_wc_page( 'myaccount', 'my-account', __( 'My account', 'nexvio' ), '[woocommerce_my_account]' );
	$cart = nexvio_ensure_wc_page( 'cart', 'cart', __( 'Cart', 'nexvio' ), '[woocommerce_cart]' );
	$chk  = nexvio_ensure_wc_page( 'checkout', 'checkout', __( 'Checkout', 'nexvio' ), '[woocommerce_checkout]' );
	if ( $chk[1] && class_exists( 'Nexvio_Checkout_Page' ) ) {
		Nexvio_Checkout_Page::on_activate(); /* a new checkout page gets the Full Width design and the Checkout widget */
	}
}, 5 );
register_activation_hook( __FILE__, array( 'Nexvio_Install_Tracker', 'activated' ) );
register_deactivation_hook( __FILE__, array( 'Nexvio_Install_Tracker', 'deactivated' ) );

add_action( 'plugins_loaded', function () {
	require_once NEXVIO_PATH . 'includes/class-nexvio-plugin.php';
	Nexvio_Plugin::instance()->boot();
}, 20 );

register_activation_hook( __FILE__, function () {
	add_option( 'nexvio_disabled_widgets', array() );
	add_option( 'nexvio_features_off', array( 'extra_options', 'checkout_fields' ) ); /* Extra Options and Checkout Field Editor off by default */
	add_option( 'nexvio_defaults_103', 1, '', 'no' );
	add_option( 'nexvio_wishlist_guests', 'yes' );
	add_option( 'nexvio_wishlist_days', 60 );
	add_option( 'nexvio_auto_related', 'no' );
	update_option( 'nexvio_do_activation_redirect', 1, false ); /* open the dashboard once */
	Nexvio_Wishlist_Page::on_activate(); /* the "My Wishlist" page, full width, with the Wishlist Card widget */
	Nexvio_Checkout_Page::on_activate(); /* the checkout page: Elementor Full Width, title hidden, Elementor Checkout widget */
} );
