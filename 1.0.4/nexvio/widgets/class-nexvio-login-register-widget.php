<?php
/**
 * Elementor widget: ONE Login & Register widget that contains both forms.
 *
 * @package Nexvio_For_WooCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

class Nexvio_Login_Register_Widget extends Widget_Base {

	public function get_name() {
		return 'nexvio_login_register';
	}

	public function get_title() {
		return esc_html__( 'Login & Register', 'nexvio' );
	}

	public function get_icon() {
		return 'eicon-lock-user';
	}

	public function get_categories() {
		return array( 'nexvio' );
	}

	public function get_keywords() {
		return array( 'nexvio', 'login', 'register', 'sign up', 'account', 'my account', 'woocommerce' );
	}

	public function get_style_depends() {
		return array( 'nexvio-login-register' );
	}

	public function get_script_depends() {
		return array( 'nexvio-login-register' );
	}

	protected function register_controls() {
		$w = '{{WRAPPER}} .nxlr';

		$this->start_controls_section( 'section_content', array( 'label' => esc_html__( 'Login & Register', 'nexvio' ) ) );
		$this->add_control(
			'note',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'One widget with the Login form and the Register form. Designs, colours and registration fields come from Nexvio > Login Register; the options here only change this widget.', 'nexvio' ),
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
			)
		);
		$this->add_control(
			'display',
			array(
				'label'   => esc_html__( 'Display', 'nexvio' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'inline',
				'options' => array(
					'inline' => esc_html__( 'Inline (in the page)', 'nexvio' ),
					'popup'  => esc_html__( 'Popup (opens from a button)', 'nexvio' ),
				),
			)
		);
		$this->add_control(
			'forms',
			array(
				'label'   => esc_html__( 'Forms shown', 'nexvio' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'both',
				'options' => array(
					'both'     => esc_html__( 'Login and Register', 'nexvio' ),
					'login'    => esc_html__( 'Login only', 'nexvio' ),
					'register' => esc_html__( 'Register only', 'nexvio' ),
				),
			)
		);
		$this->add_control(
			'start',
			array(
				'label'     => esc_html__( 'Show first', 'nexvio' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'login',
				'options'   => array(
					'login'    => esc_html__( 'Login', 'nexvio' ),
					'register' => esc_html__( 'Register', 'nexvio' ),
				),
				'condition' => array( 'forms' => 'both', 'display' => 'inline' ),
			)
		);
		$this->add_control(
			'button_text',
			array(
				'label'       => esc_html__( 'Button text', 'nexvio' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Log in or register', 'nexvio' ),
				'condition'   => array( 'display' => 'popup' ),
				'label_block' => true,
			)
		);
		$this->add_control(
			'hide_logged_in',
			array(
				'label'        => esc_html__( 'Hide for logged-in visitors', 'nexvio' ),
				'description'  => esc_html__( 'The forms are only for visitors who are not logged in. In the Elementor editor you always see them.', 'nexvio' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);
		$this->end_controls_section();

		$this->start_controls_section( 'section_design', array( 'label' => esc_html__( 'Design for this widget', 'nexvio' ) ) );
		$picker = class_exists( 'Nexvio_Layout_Control' ) ? Nexvio_Layout_Control::TYPE : Controls_Manager::SELECT;
		$tpl    = array( '' => array( 'title' => esc_html__( 'As in Nexvio > Login Register', 'nexvio' ), 'image' => self::preview_uri( 'default' ) ) );
		foreach ( Nexvio_Login_Register::templates() as $n => $name ) {
			$tpl[ (string) $n ] = array( 'title' => $n . '. ' . $name, 'desc' => $name, 'image' => self::preview_uri( 'tpl' . $n ) );
		}
		$this->add_control( 'login_tpl', array( 'label' => esc_html__( 'Login design', 'nexvio' ), 'type' => $picker, 'default' => '', 'options' => self::picker_options( $tpl, $picker ) ) );
		$this->add_control( 'register_tpl', array( 'label' => esc_html__( 'Register design', 'nexvio' ), 'type' => $picker, 'default' => '', 'options' => self::picker_options( $tpl, $picker ) ) );
		$theme = array(
			''      => array( 'title' => esc_html__( 'As in Nexvio > Login Register', 'nexvio' ), 'image' => self::preview_uri( 'default' ) ),
			'light' => array( 'title' => esc_html__( 'Light', 'nexvio' ), 'image' => self::preview_uri( 'light' ) ),
			'dark'  => array( 'title' => esc_html__( 'Dark', 'nexvio' ), 'image' => self::preview_uri( 'dark' ) ),
		);
		$this->add_control( 'theme', array( 'label' => esc_html__( 'Appearance', 'nexvio' ), 'type' => $picker, 'default' => '', 'options' => self::picker_options( $theme, $picker ) ) );
		$this->add_control( 'main_color', array( 'label' => esc_html__( 'Main colour', 'nexvio' ), 'type' => Controls_Manager::COLOR, 'default' => '', 'description' => esc_html__( 'Leave empty to use the dashboard colour. Text on it turns black or white automatically.', 'nexvio' ) ) );
		$this->end_controls_section();

		$this->start_controls_section( 'section_layout', array( 'label' => esc_html__( 'Layout', 'nexvio' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_responsive_control(
			'align',
			array(
				'label'     => esc_html__( 'Alignment', 'nexvio' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'flex-start' => array( 'title' => esc_html__( 'Left', 'nexvio' ), 'icon' => 'eicon-h-align-left' ),
					'center'     => array( 'title' => esc_html__( 'Center', 'nexvio' ), 'icon' => 'eicon-h-align-center' ),
					'flex-end'   => array( 'title' => esc_html__( 'Right', 'nexvio' ), 'icon' => 'eicon-h-align-right' ),
				),
				'default'   => 'center',
				'selectors' => array( '{{WRAPPER}} .nxlr-wrap, {{WRAPPER}} .nxlr-view, {{WRAPPER}} .nxlr-trigger' => 'justify-content: {{VALUE}};' ),
			)
		);
		$this->add_responsive_control(
			'max_width',
			array(
				'label'      => esc_html__( 'Maximum width', 'nexvio' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array( 'px' => array( 'min' => 280, 'max' => 1100 ), '%' => array( 'min' => 30, 'max' => 100 ) ),
				'selectors'  => array( $w => '--nxlr-w: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->add_responsive_control(
			'radius',
			array(
				'label'      => esc_html__( 'Corner radius', 'nexvio' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 48 ) ),
				'selectors'  => array( $w => '--nxlr-r: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->add_responsive_control(
			'padding',
			array(
				'label'      => esc_html__( 'Form padding', 'nexvio' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array( $w . ' .nxlr__main' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
			)
		);
		$this->end_controls_section();

		$this->start_controls_section( 'section_text', array( 'label' => esc_html__( 'Text and button', 'nexvio' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'title_typo', 'label' => esc_html__( 'Title typography', 'nexvio' ), 'selector' => $w . ' .nxlr__title' ) );
		$this->add_control( 'title_color', array( 'label' => esc_html__( 'Title colour', 'nexvio' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( $w . ' .nxlr__title' => 'color: {{VALUE}};' ) ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'btn_typo', 'label' => esc_html__( 'Button typography', 'nexvio' ), 'selector' => $w . ' .nxlr__btn, ' . '{{WRAPPER}} .nxlr-trigger__btn', 'separator' => 'before' ) );
		$this->add_responsive_control(
			'btn_radius',
			array(
				'label'      => esc_html__( 'Button radius', 'nexvio' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'selectors'  => array( '{{WRAPPER}} .nxlr.nxlr .nxlr__btn, {{WRAPPER}} .nxlr-trigger__btn' => 'border-radius: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		$set     = $this->get_settings_for_display();
		$editor  = Nexvio_Login_Register::in_elementor_editor() || ( class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->editor->is_edit_mode() );
		$display = isset( $set['display'] ) && 'popup' === $set['display'] ? 'popup' : 'inline';

		if ( ! Nexvio_Login_Register::enabled() ) {
			if ( $editor ) {
				echo '<p class="nxlr-note">' . esc_html__( 'Login & Register is switched off in Nexvio > Login Register.', 'nexvio' ) . '</p>';
			}
			return;
		}
		if ( ! $editor && is_user_logged_in() && 'yes' === ( isset( $set['hide_logged_in'] ) ? $set['hide_logged_in'] : 'yes' ) ) {
			return;
		}

		if ( 'inline' === $display && ! $editor && Nexvio_Login_Register::inline_rendered() ) {
			return;
		}
		Nexvio_Login_Register::enqueue_front();

		if ( 'popup' === $display ) {
			$label = '' !== trim( (string) $set['button_text'] ) ? $set['button_text'] : __( 'Log in or register', 'nexvio' );
			if ( ! $editor ) {
				Nexvio_Login_Register::$force_popup = true;
			}
			echo '<div class="nxlr-trigger"><button type="button" class="nxlr-trigger__btn" data-nxlr-open="' . ( isset( $set['start'] ) && 'register' === $set['start'] ? 'register' : 'login' ) . '">' . esc_html( $label ) . '</button></div>';
			return;
		}

		$s = Nexvio_Login_Register::all();
		if ( ! empty( $set['login_tpl'] ) ) {
			$s['login_tpl'] = absint( $set['login_tpl'] );
		}
		if ( ! empty( $set['register_tpl'] ) ) {
			$s['register_tpl'] = absint( $set['register_tpl'] );
		}
		if ( ! empty( $set['theme'] ) && in_array( $set['theme'], array( 'light', 'dark' ), true ) ) {
			$s['theme'] = $set['theme'];
		}
		$color = ! empty( $set['main_color'] ) ? sanitize_hex_color( $set['main_color'] ) : '';
		if ( $color ) {
			$s['main_color']        = $color;
			$s['login']['color']    = '';
			$s['register']['color'] = '';
		}
		$only  = isset( $set['forms'] ) && in_array( $set['forms'], array( 'login', 'register' ), true ) ? $set['forms'] : 'both';
		$first = 'register' === $only || ( 'both' === $only && isset( $set['start'] ) && 'register' === $set['start'] ) ? 'register' : 'login';
		echo Nexvio_Login_Register::container_html( $first, 'inline', $s, $only ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from escaped parts and filtered with wp_kses.
	}

	/**
	 * Options for the picture picker (image + title). Falls back to a plain select when the picker is not loaded.
	 */
	private static function picker_options( $items, $type ) {
		if ( Controls_Manager::SELECT === $type ) {
			return array_map( function ( $item ) { return $item['title']; }, $items );
		}
		return $items;
	}

	/**
	 * Small preview picture for each design, built as an SVG data URI (no extra files in the plugin).
	 */
	private static function preview_uri( $kind ) {
		$ink = '#3b4252';
		$acc = '#7c5cff';
		$lin = '#d5d8dc';
		$fld = '#f3f4f7';
		$dk  = '#13171d';
		$dc  = '#1f252e';
		$dfl = '#2b3550';
		$lt  = '#e8edf4';
		$k   = array(
			'default' => array( '#eef1f6', array( array( 20, 14, 180, 112, 'none', 8, '#9aa6ff' ) ) ),
			'tpl1'    => array( '#eef1f6', array( array( 60, 14, 100, 112, '#ffffff', 8, $lin ), array( 78, 32, 64, 8, $ink, 2 ), array( 72, 56, 76, 12, $fld, 3, $lin ), array( 72, 74, 76, 12, $fld, 3, $lin ), array( 72, 94, 76, 14, $acc, 7 ) ) ),
			'tpl2'    => array( '#ffffff', array( array( 0, 0, 96, 140, $acc, 0 ), array( 112, 30, 80, 8, $ink, 2 ), array( 112, 52, 92, 12, $fld, 3, $lin ), array( 112, 70, 92, 12, $fld, 3, $lin ), array( 112, 92, 92, 14, $ink, 3 ) ) ),
			'tpl3'    => array( '#ffffff', array( array( 124, 0, 96, 140, $acc, 0 ), array( 16, 30, 80, 8, $ink, 2 ), array( 16, 52, 92, 12, $fld, 3, $lin ), array( 16, 70, 92, 12, $fld, 3, $lin ), array( 16, 92, 92, 14, $ink, 3 ) ) ),
			'tpl4'    => array( '#ffffff', array( array( 40, 30, 140, 8, $ink, 2 ), array( 40, 62, 140, 2, $ink, 0 ), array( 40, 84, 140, 2, $ink, 0 ), array( 40, 104, 140, 12, $acc, 2 ) ) ),
			'tpl5'    => array( '#eef1f6', array( array( 60, 30, 100, 8, $ink, 4 ), array( 50, 50, 120, 14, '#ffffff', 7, $lin ), array( 50, 72, 120, 14, '#ffffff', 7, $lin ), array( 50, 96, 120, 16, $acc, 8 ) ) ),
			'tpl6'    => array( '#6d5ae6', array( array( 50, 18, 120, 104, '#ffffff', 12, '', 0.25 ), array( 72, 36, 76, 8, '#ffffff', 2 ), array( 66, 56, 88, 12, '#ffffff', 3, '', 0.3 ), array( 66, 76, 88, 12, '#ffffff', 3, '', 0.3 ), array( 66, 98, 88, 14, '#ffffff', 7 ) ) ),
			'tpl7'    => array( '#ffffff', array( array( 0, 0, 220, 44, $acc, 0 ), array( 70, 19, 80, 8, '#ffffff', 2 ), array( 50, 60, 120, 12, $fld, 2, $lin ), array( 50, 80, 120, 12, $fld, 2, $lin ), array( 50, 102, 120, 16, $ink, 3 ) ) ),
			'tpl8'    => array( '#eef1f6', array( array( 40, 16, 140, 108, '#ffffff', 6, $lin ), array( 40, 16, 5, 108, $acc, 0 ), array( 60, 36, 80, 8, $ink, 2 ), array( 60, 60, 100, 12, $fld, 2, $lin ), array( 60, 80, 100, 12, $fld, 2, $lin ), array( 60, 102, 100, 14, $acc, 3 ) ) ),
			'tpl9'    => array( '#eef1f6', array( array( 50, 18, 120, 104, 'none', 8, $acc ), array( 72, 36, 76, 8, $ink, 2 ), array( 66, 56, 88, 12, 'none', 3, $acc ), array( 66, 76, 88, 12, 'none', 3, $acc ), array( 66, 98, 88, 14, 'none', 3, $acc ) ) ),
			'light'   => array( '#ffffff', array( array( 30, 16, 160, 108, '#ffffff', 10, $lin ), array( 90, 34, 40, 8, $ink, 2 ), array( 56, 56, 108, 12, $fld, 3, $lin ), array( 56, 74, 108, 12, $fld, 3, $lin ), array( 56, 96, 108, 14, $acc, 7 ) ) ),
			'dark'    => array( $dk, array( array( 30, 16, 160, 108, $dc, 10, '#313945' ), array( 90, 34, 40, 8, $lt, 2 ), array( 56, 56, 108, 12, $dfl, 3 ), array( 56, 74, 108, 12, $dfl, 3 ), array( 56, 96, 108, 14, '#3d8bff', 7 ) ) ),
		);
		list( $bg, $items ) = isset( $k[ $kind ] ) ? $k[ $kind ] : $k['default'];

		$svg = '<svg xmlns="http://www.w3.org/2000/svg" width="220" height="140" viewBox="0 0 220 140"><rect width="220" height="140" fill="' . $bg . '"/>';
		foreach ( $items as $it ) {
			list( $x, $y, $w, $h, $fill, $rx, $stroke ) = array_pad( $it, 7, '' );
			$op = isset( $it[7] ) ? $it[7] : 1;
			$svg .= '<rect x="' . $x . '" y="' . $y . '" width="' . $w . '" height="' . $h . '" rx="' . $rx . '" fill="' . $fill . '" fill-opacity="' . $op . '"' . ( $stroke ? ' stroke="' . $stroke . '" stroke-width="1.5"' : '' ) . '/>';
		}
		$svg .= '</svg>';
		return 'data:image/svg+xml;charset=utf-8,' . rawurlencode( $svg );
	}
}
