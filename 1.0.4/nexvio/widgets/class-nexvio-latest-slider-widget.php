<?php
/**
 * Latest Products Slider: a white panel with a title (purple highlight word and lines),
 * arrows outside the cards, and product cards with a heart, price and purple Add to Cart button.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

class Nexvio_Latest_Slider_Widget extends Widget_Base {

	use Nexvio_Card_Trait;

	public function get_name() {
		return 'nexvio_latest_slider';
	}

	public function get_title() {
		return esc_html__( 'Latest Products Slider', 'nexvio' );
	}

	public function get_icon() {
		return 'eicon-slides';
	}

	public function get_categories() {
		return array( 'nexvio' );
	}

	public function get_keywords() {
		return array( 'nexvio', 'woocommerce', 'products', 'latest', 'slider', 'carousel', 'cards' );
	}

	public function get_style_depends() {
		return array( 'nexvio-layout', 'nexvio' );
	}

	public function get_script_depends() {
		return array( 'nexvio' );
	}

	protected function register_controls() {
		$this->register_query_section();
		$this->register_card_section();
		$this->register_slider_section();
		$this->register_style_sections();
	}

	/* ---------- Content ---------- */

	protected function register_card_section() {
		$this->start_controls_section( 'section_card', array( 'label' => esc_html__( 'Card', 'nexvio' ) ) );
		$this->switcher( 'show_title', esc_html__( 'Show product name', 'nexvio' ) );
		$this->add_control( 'name_tag', array(
			'label'     => esc_html__( 'Product name HTML tag', 'nexvio' ),
			'type'      => Controls_Manager::SELECT,
			'default'   => 'h3',
			'options'   => array( 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'div' => 'div' ),
			'condition' => array( 'show_title' => 'yes' ),
		) );
		$this->switcher( 'show_price', esc_html__( 'Show price', 'nexvio' ) );
		$this->switcher( 'show_heart', esc_html__( 'Show wishlist heart', 'nexvio' ) );
		$this->switcher( 'show_btn', esc_html__( 'Show button', 'nexvio' ), 'yes', array( 'separator' => 'before' ) );
		$this->text( 'btn_text', esc_html__( 'Button text', 'nexvio' ), 'Add to Cart', array( 'condition' => array( 'show_btn' => 'yes' ) ) );
		$this->switcher( 'btn_icon', esc_html__( 'Button cart icon', 'nexvio' ), 'yes', array( 'condition' => array( 'show_btn' => 'yes' ) ) );
		$this->switcher( 'btn_full', esc_html__( 'Full-width button', 'nexvio' ), 'yes', array( 'condition' => array( 'show_btn' => 'yes' ) ) );
		$this->add_control( 'content_align', array(
			'label'        => esc_html__( 'Content alignment', 'nexvio' ),
			'type'         => Controls_Manager::CHOOSE,
			'default'      => 'center',
			'options'      => array(
				'left'   => array( 'title' => esc_html__( 'Left', 'nexvio' ), 'icon' => 'eicon-text-align-left' ),
				'center' => array( 'title' => esc_html__( 'Center', 'nexvio' ), 'icon' => 'eicon-text-align-center' ),
				'right'  => array( 'title' => esc_html__( 'Right', 'nexvio' ), 'icon' => 'eicon-text-align-right' ),
			),
			'prefix_class' => 'nexvio-ls--ta-',
			'selectors'    => array( '{{WRAPPER}} .nexvio-ls__body' => 'text-align: {{VALUE}};' ),
			'separator'    => 'before',
		) );
		$this->end_controls_section();
	}

	protected function register_slider_section() {
		$this->start_controls_section( 'section_slider', array( 'label' => esc_html__( 'Slider', 'nexvio' ) ) );
		$this->add_responsive_control( 'spv', array(
			'label'          => esc_html__( 'Cards visible', 'nexvio' ),
			'type'           => Controls_Manager::NUMBER,
			'min'            => 1,
			'max'            => 8,
			'step'           => 1,
			'default'        => 4,
			'tablet_default' => 3,
			'mobile_default' => 1,
			'selectors'      => array( '{{WRAPPER}} .nexvio-ps' => '--nexvio-ps-spv: {{VALUE}};' ),
		) );
		$this->add_responsive_control( 'gap', array(
			'label'          => esc_html__( 'Space between cards', 'nexvio' ),
			'type'           => Controls_Manager::SLIDER,
			'size_units'     => array( 'px' ),
			'range'          => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
			'default'        => array( 'size' => 24, 'unit' => 'px' ),
			'tablet_default' => array( 'size' => 18, 'unit' => 'px' ),
			'mobile_default' => array( 'size' => 12, 'unit' => 'px' ),
			'selectors'      => array( '{{WRAPPER}} .nexvio-ps' => '--nexvio-ps-gap: {{SIZE}}{{UNIT}};' ),
		) );
		$this->add_responsive_control( 'peek', array(
			'label'      => esc_html__( 'Peek of next card', 'nexvio' ),
			'type'       => Controls_Manager::NUMBER,
			'min'        => 0,
			'max'        => 0.9,
			'step'       => 0.05,
			'default'    => 0,
			'description' => esc_html__( '0 = no partial card. 0.15 = 15% of the next card shows.', 'nexvio' ),
			'selectors'  => array( '{{WRAPPER}} .nexvio-ps' => '--nexvio-ps-peek: {{VALUE}};' ),
		) );
		$this->switcher( 'arrows', esc_html__( 'Arrows (outside the cards)', 'nexvio' ), 'yes', array( 'separator' => 'before' ) );
		$this->switcher( 'dots', esc_html__( 'Dots', 'nexvio' ), '', array( 'condition' => array( 'motion' => 'slide' ) ) );
		$this->add_control( 'scroll_by', array(
			'label'   => esc_html__( 'Arrows move', 'nexvio' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'one',
			'options' => array( 'one' => esc_html__( 'One card', 'nexvio' ), 'page' => esc_html__( 'A full page', 'nexvio' ) ),
		) );
		$this->switcher( 'loop', esc_html__( 'Infinite loop', 'nexvio' ), 'yes', array( 'condition' => array( 'motion' => 'slide' ) ) );
		$this->switcher( 'drag', esc_html__( 'Drag with mouse', 'nexvio' ), 'yes' );
		$this->add_control( 'motion', array(
			'label'     => esc_html__( 'Motion', 'nexvio' ),
			'type'      => Controls_Manager::SELECT,
			'default'   => 'slide',
			'options'   => array(
				'marquee' => esc_html__( 'Smooth auto slide (continuous)', 'nexvio' ),
				'slide'   => esc_html__( 'Step by step (card by card)', 'nexvio' ),
			),
			'separator' => 'before',
		) );
		$this->add_responsive_control( 'marquee_speed', array(
			'label'     => esc_html__( 'Speed (pixels per second)', 'nexvio' ),
			'type'      => Controls_Manager::NUMBER,
			'min'       => 5,
			'max'       => 300,
			'step'      => 5,
			'default'   => 40,
			'condition' => array( 'motion' => 'marquee' ),
		) );
		$this->add_control( 'marquee_dir', array(
			'label'     => esc_html__( 'Direction', 'nexvio' ),
			'type'      => Controls_Manager::CHOOSE,
			'default'   => 'left',
			'options'   => array(
				'left'  => array( 'title' => esc_html__( 'Right to left', 'nexvio' ), 'icon' => 'eicon-arrow-left' ),
				'right' => array( 'title' => esc_html__( 'Left to right', 'nexvio' ), 'icon' => 'eicon-arrow-right' ),
			),
			'toggle'    => false,
			'condition' => array( 'motion' => 'marquee' ),
		) );
		$this->switcher( 'autoplay', esc_html__( 'Autoplay (step by step)', 'nexvio' ), 'yes', array( 'condition' => array( 'motion' => 'slide' ) ) );
		$this->add_control( 'autoplay_speed', array(
			'label'     => esc_html__( 'Autoplay delay (ms)', 'nexvio' ),
			'type'      => Controls_Manager::NUMBER,
			'min'       => 1000,
			'max'       => 20000,
			'step'      => 250,
			'default'   => 4000,
			'condition' => array( 'autoplay' => 'yes', 'motion' => 'slide' ),
		) );
		$this->switcher( 'pause_hover', esc_html__( 'Pause on hover', 'nexvio' ), 'yes', array( 'condition' => array( 'motion' => array( 'slide', 'marquee' ) ) ) );
		$this->end_controls_section();
	}

	/* ---------- Style ---------- */

	protected function register_style_sections() {
		$this->start_controls_section( 'style_card', array( 'label' => esc_html__( 'Card', 'nexvio' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->ls_color( 'card_bg', esc_html__( 'Card background', 'nexvio' ), '#f7f7fa', array( '{{WRAPPER}} .nexvio-ls__card' => 'background-color: {{VALUE}};' ) );
		$this->add_group_control( Group_Control_Border::get_type(), array( 'name' => 'card_border', 'label' => esc_html__( 'Card border', 'nexvio' ), 'selector' => '{{WRAPPER}} .nexvio-ls__card' ) );
		$this->add_responsive_control( 'card_radius', array(
			'label'      => esc_html__( 'Card corner radius', 'nexvio' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => array( 'px' ),
			'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
			'default'    => array( 'size' => 10, 'unit' => 'px' ),
			'selectors'  => array( '{{WRAPPER}} .nexvio-ls__card' => 'border-radius: {{SIZE}}{{UNIT}};' ),
		) );
		$this->add_responsive_control( 'card_pad', array(
			'label'      => esc_html__( 'Card padding', 'nexvio' ),
			'type'       => Controls_Manager::DIMENSIONS,
			'size_units' => array( 'px', '%' ),
			'default'    => array( 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'unit' => 'px', 'isLinked' => true ),
			'selectors'  => array( '{{WRAPPER}} .nexvio-ls__card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
		) );
		$this->add_group_control( Group_Control_Box_Shadow::get_type(), array( 'name' => 'card_shadow', 'selector' => '{{WRAPPER}} .nexvio-ls__card' ) );
		$this->end_controls_section();

		$this->start_controls_section( 'style_media', array( 'label' => esc_html__( 'Image area', 'nexvio' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_control( 'ratio', array(
			'label'     => esc_html__( 'Shape', 'nexvio' ),
			'type'      => Controls_Manager::SELECT,
			'default'   => '1/1',
			'options'   => array( '1/1' => esc_html__( 'Square', 'nexvio' ), '4/5' => '4:5', '3/4' => '3:4', '4/3' => '4:3', '16/9' => '16:9' ),
			'selectors' => array( '{{WRAPPER}} .nexvio-ls__media' => 'aspect-ratio: {{VALUE}};' ),
		) );
		$this->ls_color( 'media_bg', esc_html__( 'Image area background', 'nexvio' ), '#eeeef2', array( '{{WRAPPER}} .nexvio-ls__media' => 'background-color: {{VALUE}};' ) );
		$this->add_control( 'media_radius', array(
			'label'      => esc_html__( 'Image area corner radius (px)', 'nexvio' ),
			'type'       => Controls_Manager::NUMBER,
			'min'        => 0,
			'max'        => 60,
			'default'    => 8,
			'selectors'  => array( '{{WRAPPER}} .nexvio-ls__media' => 'border-radius: {{VALUE}}px;' ),
		) );
		$this->add_control( 'img_fit', array(
			'label'     => esc_html__( 'Image fit', 'nexvio' ),
			'type'      => Controls_Manager::SELECT,
			'default'   => 'cover',
			'options'   => array( 'cover' => esc_html__( 'Cover (full width, crop)', 'nexvio' ), 'contain' => esc_html__( 'Contain (whole image)', 'nexvio' ) ),
			'selectors' => array( '{{WRAPPER}} .nexvio-ls__img img' => 'object-fit: {{VALUE}};' ),
		) );
		$this->add_responsive_control( 'img_pad', array(
			'label'      => esc_html__( 'Space around the image', 'nexvio' ),
			'type'       => Controls_Manager::DIMENSIONS,
			'size_units' => array( 'px', '%' ),
			'default'    => array( 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'unit' => 'px', 'isLinked' => true ),
			'selectors'  => array( '{{WRAPPER}} .nexvio-ls__img' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
		) );
		$this->end_controls_section();

		$this->start_controls_section( 'style_name', array( 'label' => esc_html__( 'Product name and price', 'nexvio' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array(
			'name'           => 'name_typo',
			'label'          => esc_html__( 'Name typography', 'nexvio' ),
			'selector'       => '{{WRAPPER}} .nexvio-ls__name',
			'fields_options' => array(
				'typography'  => array( 'default' => 'custom' ),
				'font_size'   => array( 'default' => array( 'unit' => 'px', 'size' => 14 ) ),
				'font_weight' => array( 'default' => '500' ),
			),
		) );
		$this->ls_color( 'name_color', esc_html__( 'Name colour', 'nexvio' ), '#111827', array( '{{WRAPPER}} .nexvio-ls__name, {{WRAPPER}} .nexvio-ls__name a' => 'color: {{VALUE}};' ) );
		$this->ls_color( 'name_hover', esc_html__( 'Name colour on hover', 'nexvio' ), '#a016c9', array( '{{WRAPPER}} .nexvio-ls__name a:hover' => 'color: {{VALUE}};' ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array(
			'name'           => 'price_typo',
			'label'          => esc_html__( 'Price typography', 'nexvio' ),
			'selector'       => '{{WRAPPER}} .nexvio-ls__price',
			'fields_options' => array(
				'typography'  => array( 'default' => 'custom' ),
				'font_size'   => array( 'default' => array( 'unit' => 'px', 'size' => 15 ) ),
				'font_weight' => array( 'default' => '600' ),
			),
		) );
		$this->ls_color( 'price_color', esc_html__( 'Price colour', 'nexvio' ), '#a016c9', array( '{{WRAPPER}} .nexvio-ls__price' => 'color: {{VALUE}};' ) );
		$this->ls_color( 'old_price_color', esc_html__( 'Old price colour', 'nexvio' ), '#9ca3af', array( '{{WRAPPER}} .nexvio-ls__price del' => 'color: {{VALUE}};' ) );
		$this->end_controls_section();

		$this->start_controls_section( 'style_button', array( 'label' => esc_html__( 'Button', 'nexvio' ), 'tab' => Controls_Manager::TAB_STYLE, 'condition' => array( 'show_btn' => 'yes' ) ) );
		$this->ls_color( 'btn_bg', esc_html__( 'Background', 'nexvio' ), '#a016c9', array( '{{WRAPPER}} .nexvio-ls__btn' => 'background-color: {{VALUE}};' ) );
		$this->ls_color( 'btn_text', esc_html__( 'Text and icon colour', 'nexvio' ), '#ffffff', array( '{{WRAPPER}} .nexvio-ls__btn' => 'color: {{VALUE}};' ) );
		$this->ls_color( 'btn_bg_h', esc_html__( 'Background on hover', 'nexvio' ), '#8a10b0', array( '{{WRAPPER}} .nexvio-ls__btn:hover' => 'background-color: {{VALUE}};' ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array(
			'name'           => 'btn_typo',
			'label'          => esc_html__( 'Typography', 'nexvio' ),
			'selector'       => '{{WRAPPER}} .nexvio-ls__btn',
			'fields_options' => array(
				'typography'  => array( 'default' => 'custom' ),
				'font_size'   => array( 'default' => array( 'unit' => 'px', 'size' => 14 ) ),
				'font_weight' => array( 'default' => '600' ),
			),
		) );
		$this->add_responsive_control( 'btn_pad', array(
			'label'      => esc_html__( 'Padding', 'nexvio' ),
			'type'       => Controls_Manager::DIMENSIONS,
			'size_units' => array( 'px', 'em' ),
			'default'    => array( 'top' => '10', 'right' => '14', 'bottom' => '10', 'left' => '14', 'unit' => 'px', 'isLinked' => false ),
			'selectors'  => array( '{{WRAPPER}} .nexvio-ls__btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
		) );
		$this->add_responsive_control( 'btn_radius', array(
			'label'      => esc_html__( 'Corner radius', 'nexvio' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => array( 'px' ),
			'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
			'default'    => array( 'size' => 6, 'unit' => 'px' ),
			'selectors'  => array( '{{WRAPPER}} .nexvio-ls__btn' => 'border-radius: {{SIZE}}{{UNIT}};' ),
		) );
		$this->add_responsive_control( 'btn_space', array(
			'label'      => esc_html__( 'Space above the button', 'nexvio' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => array( 'px' ),
			'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
			'default'    => array( 'size' => 12, 'unit' => 'px' ),
			'selectors'  => array( '{{WRAPPER}} .nexvio-ls__btn' => 'margin-top: {{SIZE}}{{UNIT}};' ),
		) );
		$this->end_controls_section();

		$this->start_controls_section( 'style_heart', array( 'label' => esc_html__( 'Wishlist heart', 'nexvio' ), 'tab' => Controls_Manager::TAB_STYLE, 'condition' => array( 'show_heart' => 'yes' ) ) );
		$this->ls_color( 'heart_bg', esc_html__( 'Background', 'nexvio' ), '#ffffff', array( '{{WRAPPER}} .nexvio-ls__wish' => 'background-color: {{VALUE}};' ) );
		$this->ls_color( 'heart_color', esc_html__( 'Icon colour', 'nexvio' ), '#6b7280', array( '{{WRAPPER}} .nexvio-ls__wish' => 'color: {{VALUE}};' ) );
		$this->ls_color( 'heart_on', esc_html__( 'Icon colour when saved or on hover', 'nexvio' ), '#a016c9', array( '{{WRAPPER}} .nexvio-ls__wish.is-on, {{WRAPPER}} .nexvio-ls__wish:hover' => 'color: {{VALUE}};' ) );
		$this->add_responsive_control( 'heart_size', array(
			'label'      => esc_html__( 'Size', 'nexvio' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => array( 'px' ),
			'range'      => array( 'px' => array( 'min' => 20, 'max' => 60 ) ),
			'default'    => array( 'size' => 32, 'unit' => 'px' ),
			'selectors'  => array( '{{WRAPPER}} .nexvio-ls__wish' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};' ),
		) );
		$this->end_controls_section();

		$this->start_controls_section( 'style_arrows', array( 'label' => esc_html__( 'Arrows and dots', 'nexvio' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->ls_color( 'arrow_bg', esc_html__( 'Arrow background', 'nexvio' ), '#a016c9', array( '{{WRAPPER}} .nexvio-ls__arrow' => 'background-color: {{VALUE}};' ) );
		$this->ls_color( 'arrow_color', esc_html__( 'Arrow icon', 'nexvio' ), '#ffffff', array( '{{WRAPPER}} .nexvio-ls__arrow' => 'color: {{VALUE}};' ) );
		$this->ls_color( 'arrow_bg_h', esc_html__( 'Arrow background on hover', 'nexvio' ), '#8a10b0', array( '{{WRAPPER}} .nexvio-ls__arrow:hover' => 'background-color: {{VALUE}};' ) );
		$this->add_responsive_control( 'arrow_size', array(
			'label'      => esc_html__( 'Arrow size', 'nexvio' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => array( 'px' ),
			'range'      => array( 'px' => array( 'min' => 24, 'max' => 64 ) ),
			'default'    => array( 'size' => 38, 'unit' => 'px' ),
			'selectors'  => array( '{{WRAPPER}} .nexvio-ls__arrow' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};' ),
		) );
		$this->add_responsive_control( 'arrow_gap', array(
			'label'      => esc_html__( 'Space for arrows (each side)', 'nexvio' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => array( 'px' ),
			'range'      => array( 'px' => array( 'min' => 0, 'max' => 120 ) ),
			'default'    => array( 'size' => 50, 'unit' => 'px' ),
			'selectors'  => array( '{{WRAPPER}} .nexvio-ls__stage' => 'padding: 0 {{SIZE}}{{UNIT}};' ),
		) );
		$this->ls_color( 'dot_c', esc_html__( 'Dot', 'nexvio' ), '#d1d5db', array( '{{WRAPPER}} .nexvio-ps__dot' => 'background-color: {{VALUE}};' ), array( 'dots' => 'yes' ) );
		$this->ls_color( 'dot_a', esc_html__( 'Active dot', 'nexvio' ), '#a016c9', array( '{{WRAPPER}} .nexvio-ps__dot.is-active' => 'background-color: {{VALUE}};' ), array( 'dots' => 'yes' ) );
		$this->end_controls_section();
	}

	/**
	 * Colour control with a default and CSS selectors.
	 */
	private function ls_color( $id, $label, $default, $selectors, $condition = array() ) {
		$args = array(
			'label'     => $label,
			'type'      => Controls_Manager::COLOR,
			'default'   => $default,
			'selectors' => $selectors,
		);
		if ( $condition ) {
			$args['condition'] = $condition;
		}
		$this->add_control( $id, $args );
	}

	/* ---------- Output ---------- */

	private function cart_icon() {
		return '<svg class="nexvio-ls__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/><path d="M2.5 3.5h2.6l2.4 11.2a1.6 1.6 0 0 0 1.6 1.3h8.6a1.6 1.6 0 0 0 1.6-1.2l1.6-7.1H6.2"/></svg>';
	}

	private function latest_button( $product, $s ) {
		$label = '' !== trim( (string) $s['btn_text'] ) ? (string) $s['btn_text'] : __( 'Add to Cart', 'nexvio' );
		$inner = ( 'yes' === $s['btn_icon'] ? $this->cart_icon() : '' ) . '<span class="nexvio-ls__btn-label">' . esc_html( $label ) . '</span>';

		if ( ! $product->is_in_stock() ) {
			return '<span class="nexvio-ls__btn is-disabled">' . esc_html__( 'Sold out', 'nexvio' ) . '</span>';
		}
		if ( $product->is_type( 'simple' ) && $product->is_purchasable() ) {
			return '<a class="nexvio-ls__btn add_to_cart_button ajax_add_to_cart product_type_simple" href="' . esc_url( $product->add_to_cart_url() ) . '" data-quantity="1" data-product_id="' . (int) $product->get_id() . '" data-product_sku="' . esc_attr( $product->get_sku() ) . '" rel="nofollow" aria-label="' . esc_attr( $label . ': ' . $product->get_name() ) . '">' . $inner . '</a>';
		}
		return '<a class="nexvio-ls__btn" href="' . esc_url( $product->get_permalink() ) . '">' . $inner . '</a>';
	}

	private function latest_card( $product, $s, $name_tag, $wish_on ) {
		$link = $product->get_permalink();
		$html = '<div class="nexvio-ls__card"><div class="nexvio-ls__media">';

		if ( $wish_on ) {
			$html .= wp_kses( $this->heart_button( $product->get_id(), esc_html__( 'Add to wishlist', 'nexvio' ), 'nexvio-ls__wish' ), Nexvio_Plugin::allowed_html() );
		}
		$html .= '<a class="nexvio-ls__img" href="' . esc_url( $link ) . '" tabindex="-1" aria-hidden="true">' . wp_kses_post( $product->get_image( 'woocommerce_thumbnail' ) ) . '</a>';
		$html .= '</div><div class="nexvio-ls__body">';

		if ( 'yes' === $s['show_title'] ) {
			$html .= '<' . $name_tag . ' class="nexvio-ls__name"><a href="' . esc_url( $link ) . '">' . esc_html( $product->get_name() ) . '</a></' . $name_tag . '>';
		}
		if ( 'yes' === $s['show_price'] ) {
			$html .= '<div class="nexvio-ls__price">' . wp_kses_post( $product->get_price_html() ) . '</div>';
		}
		if ( 'yes' === $s['show_btn'] ) {
			$html .= $this->latest_button( $product, $s );
		}
		return $html . '</div></div>';
	}

	protected function render() {
		$s        = $this->get_settings_for_display();
		$products = $this->get_products( $s );
		$is_edit  = class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->editor->is_edit_mode();

		if ( empty( $products ) ) {
			if ( $is_edit ) {
				echo wp_kses( '<div class="nexvio-ps nexvio-ls"><div class="nexvio-ps__empty">' . esc_html__( 'No products match these settings. Check the query section (categories, IDs, stock).', 'nexvio' ) . '</div></div>', Nexvio_Plugin::allowed_html() );
			}
			return;
		}
		if ( wp_script_is( 'wc-add-to-cart', 'registered' ) ) {
			wp_enqueue_script( 'wc-add-to-cart' );
		}

		$arrows  = 'yes' === $s['arrows'];
		$dots    = 'yes' === $s['dots'];
		$wish_on = 'yes' === $s['show_heart'] && Nexvio_Plugin::feature_enabled( 'wishlist' );
		$name_tag = in_array( $s['name_tag'], array( 'h2', 'h3', 'h4', 'div' ), true ) ? $s['name_tag'] : 'h3';

		$cards = '';
		foreach ( $products as $product ) {
			if ( $product instanceof WC_Product ) {
				$cards .= '<div class="nexvio-ps__slide nexvio-ls__slide">' . $this->latest_card( $product, $s, $name_tag, $wish_on ) . '</div>';
			}
		}

		$continuous = 'marquee' === $s['motion'];
		$js = array(
			'loop'          => 'yes' === $s['loop'],
			'dots'          => $dots,
			'drag'          => 'yes' === $s['drag'],
			'autoplay'      => ! $continuous && 'yes' === $s['autoplay'],
			'autoplaySpeed' => max( 1000, (int) $s['autoplay_speed'] ),
			'scrollBy'      => 'page' === $s['scroll_by'] ? 'page' : 'one',
			'pauseOnHover'  => 'yes' === $s['pause_hover'],
			'mode'          => $continuous ? 'marquee' : 'slide',
			'speed'         => array( 'desktop' => (float) $s['marquee_speed'], 'tablet' => 0, 'mobile' => 0 ),
			'direction'     => 'right' === $s['marquee_dir'] ? 'right' : 'left',
			'dotLabel'      => __( 'Slide', 'nexvio' ),
			'wish'          => array( 'toast' => false, 'added' => '', 'removed' => '', 'view' => '', 'error' => '' ),
		);

		$classes = array( 'nexvio-ps', 'nexvio-ls' );
		if ( 'yes' === $s['btn_full'] ) {
			$classes[] = 'nexvio-ls--btn-full';
		}
		$prev = $arrows ? '<button type="button" class="nexvio-ps__prev nexvio-ls__arrow nexvio-ls__prev" aria-label="' . esc_attr__( 'Previous', 'nexvio' ) . '">' . $this->svg( 'left' ) . '</button>' : '';
		$next = $arrows ? '<button type="button" class="nexvio-ps__next nexvio-ls__arrow nexvio-ls__next" aria-label="' . esc_attr__( 'Next', 'nexvio' ) . '">' . $this->svg( 'right' ) . '</button>' : '';
		?>
		<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" data-settings="<?php echo esc_attr( wp_json_encode( $js ) ); ?>">
			<div class="nexvio-ls__panel">
				<div class="nexvio-ls__stage">
					<?php echo wp_kses( $prev, Nexvio_Plugin::allowed_html() ); ?>
					<div class="nexvio-ps__track nexvio-ls__track" tabindex="0" role="region" aria-label="<?php echo esc_attr__( 'Products', 'nexvio' ); ?>">
						<?php echo wp_kses( $cards, Nexvio_Plugin::allowed_html() ); ?>
					</div>
					<?php echo wp_kses( $next, Nexvio_Plugin::allowed_html() ); ?>
				</div>
				<?php if ( $dots ) : ?>
					<div class="nexvio-ps__dots nexvio-ls__dots"></div>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}
}
