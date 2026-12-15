<?php
/**
 * Elementor widget: the Login / Register button (ONE button that becomes Logout for logged-in users).
 * Every setting of the button is in this widget: texts, actions, visibility, colours, size, text and effects.
 *
 * @package Nexvio_For_WooCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class Nexvio_Login_Button_Widget extends Widget_Base {

	public function get_name() {
		return 'nexvio_login_button';
	}

	public function get_title() {
		return esc_html__( 'Login / Register Button', 'nexvio' );
	}

	public function get_icon() {
		return 'eicon-button';
	}

	public function get_categories() {
		return array( 'nexvio' );
	}

	public function get_keywords() {
		return array( 'nexvio', 'login', 'logout', 'register', 'sign in', 'sign out', 'button', 'account' );
	}

	public function get_style_depends() {
		return array( 'nexvio-login-register' );
	}

	public function get_script_depends() {
		return array( 'nexvio-login-register' );
	}

	protected function register_controls() {
		$d = Nexvio_Login_Register::button_defaults();

		/* ---------------------------------------------------------------- Content */
		$this->start_controls_section( 'section_content', array( 'label' => esc_html__( 'Texts and actions', 'nexvio' ) ) );
		$this->add_control(
			'note',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'One button: visitors see "Login / Register" and logged-in users see "Logout". Everything about this button is set in this widget.', 'nexvio' ),
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
			)
		);
		$this->add_control(
			'text_out',
			array(
				'label'       => esc_html__( 'Logged-out text', 'nexvio' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => $d['text_out'],
				'placeholder' => esc_html__( 'Login / Register', 'nexvio' ),
				'description' => esc_html__( 'Examples: Sign In / Register, Login Now.', 'nexvio' ),
				'label_block' => true,
			)
		);
		$this->add_control(
			'text_in',
			array(
				'label'       => esc_html__( 'Logged-in text', 'nexvio' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => $d['text_in'],
				'placeholder' => esc_html__( 'Logout', 'nexvio' ),
				'description' => esc_html__( 'Examples: Sign Out, Log Out, My Account.', 'nexvio' ),
				'label_block' => true,
			)
		);
		$this->add_control(
			'login_action',
			array(
				'label'   => esc_html__( 'Login button action', 'nexvio' ),
				'type'    => Controls_Manager::SELECT,
				'default' => $d['login_action'],
				'options' => array(
					'open'    => esc_html__( 'Open the Login & Register', 'nexvio' ),
					'account' => esc_html__( 'Go to the My Account page', 'nexvio' ),
					'custom'  => esc_html__( 'Go to a custom link', 'nexvio' ),
				),
				'description' => esc_html__( 'Open: a popup on normal pages; on the My Account page the inline form is used (no popup).', 'nexvio' ),
			)
		);
		$this->add_control(
			'login_url',
			array(
				'label'       => esc_html__( 'Custom link', 'nexvio' ),
				'type'        => Controls_Manager::TEXT,
				'input_type'  => 'url',
				'default'     => $d['login_url'],
				'placeholder' => 'https://',
				'condition'   => array( 'login_action' => 'custom' ),
				'label_block' => true,
			)
		);
		$this->add_control(
			'logout_redirect',
			array(
				'label'       => esc_html__( 'Logout redirect URL', 'nexvio' ),
				'type'        => Controls_Manager::TEXT,
				'input_type'  => 'url',
				'default'     => $d['logout_redirect'],
				'placeholder' => esc_url( home_url( '/' ) ),
				'description' => esc_html__( 'Where the visitor goes after logging out. Empty: the home page. Only links on this site are used.', 'nexvio' ),
				'label_block' => true,
			)
		);
		$this->end_controls_section();

		/* ------------------------------------------------------------- Visibility */
		$this->start_controls_section( 'section_visibility', array( 'label' => esc_html__( 'Visibility', 'nexvio' ) ) );
		$this->add_control(
			'show_out',
			array(
				'label'        => esc_html__( 'Show to logged-out visitors', 'nexvio' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes' === $d['show_out'] ? 'yes' : '',
			)
		);
		$this->add_control(
			'show_in',
			array(
				'label'        => esc_html__( 'Show to logged-in users', 'nexvio' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes' === $d['show_in'] ? 'yes' : '',
			)
		);
		$this->add_control(
			'login_on',
			array(
				'label'        => esc_html__( 'Login & Register action', 'nexvio' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes' === $d['login_on'] ? 'yes' : '',
				'description'  => esc_html__( 'When off, the logged-out button is shown but does nothing.', 'nexvio' ),
			)
		);
		$this->add_control(
			'logout_on',
			array(
				'label'        => esc_html__( 'Logout action', 'nexvio' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes' === $d['logout_on'] ? 'yes' : '',
				'description'  => esc_html__( 'When off, the logged-in button is shown but does nothing.', 'nexvio' ),
			)
		);
		$this->end_controls_section();

		/* ----------------------------------------------------------------- Colours */
		$this->start_controls_section( 'section_colors', array( 'label' => esc_html__( 'Colours', 'nexvio' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_control(
			'colors_note',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Leave a colour empty to use the main colour of Nexvio > Login & Register (the text turns black or white automatically).', 'nexvio' ),
				'content_classes' => 'elementor-descriptor',
			)
		);
		$colors = array(
			'bg'     => esc_html__( 'Background colour', 'nexvio' ),
			'color'  => esc_html__( 'Text colour', 'nexvio' ),
			'hbg'    => esc_html__( 'Hover background colour', 'nexvio' ),
			'hcolor' => esc_html__( 'Hover text colour', 'nexvio' ),
			'bc'     => esc_html__( 'Border colour', 'nexvio' ),
		);
		foreach ( $colors as $key => $label ) {
			$this->add_control(
				$key,
				array(
					'label'  => $label,
					'type'   => Controls_Manager::COLOR,
					'alpha'  => false,
					'default' => $d[ $key ],
				)
			);
		}
		$this->end_controls_section();

		/* -------------------------------------------------------------------- Size */
		$this->start_controls_section( 'section_size', array( 'label' => esc_html__( 'Size and shape', 'nexvio' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_responsive_control(
			'align',
			array(
				'label'     => esc_html__( 'Alignment in this place', 'nexvio' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'flex-start' => array( 'title' => esc_html__( 'Left', 'nexvio' ), 'icon' => 'eicon-h-align-left' ),
					'center'     => array( 'title' => esc_html__( 'Center', 'nexvio' ), 'icon' => 'eicon-h-align-center' ),
					'flex-end'   => array( 'title' => esc_html__( 'Right', 'nexvio' ), 'icon' => 'eicon-h-align-right' ),
				),
				'selectors' => array( '{{WRAPPER}} .nxlr-lbtn' => 'justify-content: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'width',
			array(
				'label'   => esc_html__( 'Button width', 'nexvio' ),
				'type'    => Controls_Manager::SELECT,
				'default' => $d['width'],
				'options' => array(
					'auto'   => esc_html__( 'Fit the text', 'nexvio' ),
					'full'   => esc_html__( 'Full width', 'nexvio' ),
					'custom' => esc_html__( 'Custom (px)', 'nexvio' ),
				),
			)
		);
		$this->add_control(
			'width_px',
			array(
				'label'     => esc_html__( 'Custom width (px)', 'nexvio' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 80,
				'max'       => 800,
				'step'      => 1,
				'default'   => (int) $d['width_px'],
				'condition' => array( 'width' => 'custom' ),
			)
		);
		$this->add_control( 'height', array( 'label' => esc_html__( 'Button height (px)', 'nexvio' ), 'type' => Controls_Manager::NUMBER, 'min' => 0, 'max' => 120, 'step' => 1, 'default' => (int) $d['height'], 'description' => esc_html__( '0 = automatic.', 'nexvio' ) ) );
		$this->add_control( 'radius', array( 'label' => esc_html__( 'Border radius (px)', 'nexvio' ), 'type' => Controls_Manager::NUMBER, 'min' => 0, 'max' => 60, 'step' => 1, 'default' => (int) $d['radius'] ) );
		$this->add_control( 'bw', array( 'label' => esc_html__( 'Border width (px)', 'nexvio' ), 'type' => Controls_Manager::NUMBER, 'min' => 0, 'max' => 12, 'step' => 1, 'default' => (int) $d['bw'] ) );
		$this->add_control( 'py', array( 'label' => esc_html__( 'Padding top / bottom (px)', 'nexvio' ), 'type' => Controls_Manager::NUMBER, 'min' => 0, 'max' => 40, 'step' => 1, 'default' => (int) $d['py'] ) );
		$this->add_control( 'px', array( 'label' => esc_html__( 'Padding left / right (px)', 'nexvio' ), 'type' => Controls_Manager::NUMBER, 'min' => 0, 'max' => 80, 'step' => 1, 'default' => (int) $d['px'] ) );
		$this->end_controls_section();

		/* -------------------------------------------------------------------- Text */
		$this->start_controls_section( 'section_text', array( 'label' => esc_html__( 'Text', 'nexvio' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_control( 'fs', array( 'label' => esc_html__( 'Font size (px)', 'nexvio' ), 'type' => Controls_Manager::NUMBER, 'min' => 10, 'max' => 40, 'step' => 1, 'default' => (int) $d['fs'] ) );
		$this->add_control(
			'fw',
			array(
				'label'   => esc_html__( 'Font weight', 'nexvio' ),
				'type'    => Controls_Manager::SELECT,
				'default' => (string) $d['fw'],
				'options' => array(
					'400' => esc_html__( 'Regular', 'nexvio' ),
					'500' => esc_html__( 'Medium', 'nexvio' ),
					'600' => esc_html__( 'Semi-bold', 'nexvio' ),
					'700' => esc_html__( 'Bold', 'nexvio' ),
					'800' => esc_html__( 'Extra bold', 'nexvio' ),
				),
			)
		);
		$this->add_control(
			'ta',
			array(
				'label'       => esc_html__( 'Text alignment', 'nexvio' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => $d['ta'],
				'options'     => array(
					'left'   => esc_html__( 'Left', 'nexvio' ),
					'center' => esc_html__( 'Center', 'nexvio' ),
					'right'  => esc_html__( 'Right', 'nexvio' ),
				),
				'description' => esc_html__( 'Visible when the button is wider than its text.', 'nexvio' ),
			)
		);
		$this->end_controls_section();

		/* ----------------------------------------------------------- Shadow and hover */
		$this->start_controls_section( 'section_effects', array( 'label' => esc_html__( 'Shadow and hover', 'nexvio' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_control(
			'shadow',
			array(
				'label'   => esc_html__( 'Box shadow', 'nexvio' ),
				'type'    => Controls_Manager::SELECT,
				'default' => $d['shadow'],
				'options' => array(
					'none'   => esc_html__( 'None', 'nexvio' ),
					'soft'   => esc_html__( 'Soft', 'nexvio' ),
					'medium' => esc_html__( 'Medium', 'nexvio' ),
					'strong' => esc_html__( 'Strong', 'nexvio' ),
				),
			)
		);
		$this->add_control(
			'hover',
			array(
				'label'   => esc_html__( 'Hover effect', 'nexvio' ),
				'type'    => Controls_Manager::SELECT,
				'default' => $d['hover'],
				'options' => array(
					'none'    => esc_html__( 'None', 'nexvio' ),
					'lift'    => esc_html__( 'Lift', 'nexvio' ),
					'grow'    => esc_html__( 'Grow', 'nexvio' ),
					'darken'  => esc_html__( 'Darken', 'nexvio' ),
					'glow'    => esc_html__( 'Glow', 'nexvio' ),
				),
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		if ( ! Nexvio_Login_Register::enabled() ) {
			return;
		}
		$editor   = Nexvio_Login_Register::in_elementor_editor() || ( class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->editor->is_edit_mode() );
		$settings = Nexvio_Login_Register::all();
		$settings['button'] = Nexvio_Login_Register::button_from( $this->get_settings_for_display() );
		echo Nexvio_Login_Register::button_html( $settings, array( 'editor' => $editor ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from escaped parts and filtered with wp_kses.
	}
}
