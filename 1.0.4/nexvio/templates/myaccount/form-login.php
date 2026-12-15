<?php
/**
 * My Account for visitors who are not logged in: the Nexvio Login & Register widget replaces the WooCommerce
 * login and register forms. Nothing of the account is shown here.
 *
 * @package Nexvio_For_WooCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

Nexvio_Login_Register::enqueue_front();

do_action( 'woocommerce_before_customer_login_form' );

if ( ! Nexvio_Login_Register::inline_rendered() ) {
	echo Nexvio_Login_Register::container_html( 'login', 'inline' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from escaped parts and filtered with wp_kses.
}

do_action( 'woocommerce_after_customer_login_form' );
