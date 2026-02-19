<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Background;

class AZCA_Brands_AZ_Widget extends Widget_Base {

    public function get_name() {
        return 'azca_brands_az';
    }

    public function get_title() {
        return __( 'Brands A‑Z Listing (AZCA)', 'azca-brands-core' );
    }

    public function get_icon() {
        return 'eicon-navigation-horizontal';
    }

    public function get_categories() {
        return [ 'azca-brands-category' ];
    }

    public function get_keywords() {
        return [ 'brand', 'brands', 'marca', 'listing', 'alphabet', 'woocommerce' ];
    }

    protected function register_controls() {

        /* ========= CONTENIDO ========= */

        $this->start_controls_section(
            'section_content',
            [ 'label' => __( 'Contenido', 'azca-brands-core' ) ]
        );

        $this->add_control(
            'parent',
            [
                'label'       => __( 'ID o slug del padre', 'azca-brands-core' ),
                'type'        => Controls_Manager::TEXT,
                'default'     => '',
                'description' => __( 'Ejemplo: 216 o hifi. Vacío = todas las marcas.', 'azca-brands-core' ),
            ]
        );

        $this->add_control(
            'taxonomy',
            [
                'label'       => __( 'Taxonomía', 'azca-brands-core' ),
                'type'        => Controls_Manager::TEXT,
                'default'     => 'product_brand',
                'description' => __( 'Normalmente product_brand.', 'azca-brands-core' ),
            ]
        );

        $this->end_controls_section();

        /* ========= ESTILO: ÍNDICE A‑Z ========= */

        $this->start_controls_section(
            'section_style_index',
            [
                'label' => __( 'Índice A‑Z', 'azca-brands-core' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'index_typography',
                'selector' => '{{WRAPPER}} .azca-brands-az-index-item',
            ]
        );

        $this->add_responsive_control(
            'index_gap',
            [
                'label' => __( 'Espacio entre letras', 'azca-brands-core' ),
                'type'  => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [ 'min' => 0, 'max' => 30 ],
                ],
                'default' => [ 'size' => 8, 'unit' => 'px' ],
                'selectors' => [
                    '{{WRAPPER}} .azca-brands-az-index' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'index_item_border',
                'selector' => '{{WRAPPER}} .azca-brands-az-index-item',
            ]
        );

        $this->add_responsive_control(
            'index_item_radius',
            [
                'label'      => __( 'Radio bordes letras', 'azca-brands-core' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors'  => [
                    '{{WRAPPER}} .azca-brands-az-index-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'index_item_background',
                'selector' => '{{WRAPPER}} .azca-brands-az-index-item',
            ]
        );

        $this->end_controls_section();

        /* ========= ESTILO: LETRA DE SECCIÓN ========= */

        $this->start_controls_section(
            'section_style_letter',
            [
                'label' => __( 'Letra de sección', 'azca-brands-core' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'letter_typography',
                'selector' => '{{WRAPPER}} .azca-brands-az-letter',
            ]
        );

        $this->add_responsive_control(
            'letter_margin_bottom',
            [
                'label' => __( 'Espacio debajo de letra', 'azca-brands-core' ),
                'type'  => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [ 'min' => 0, 'max' => 40 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .azca-brands-az-letter' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        /* ========= ESTILO: LISTA DE MARCAS ========= */

        $this->start_controls_section(
            'section_style_items',
            [
                'label' => __( 'Marcas', 'azca-brands-core' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'items_typography',
                'selector' => '{{WRAPPER}} .azca-brands-az-item',
            ]
        );

        $this->add_responsive_control(
            'items_gap',
            [
                'label' => __( 'Espacio entre marcas', 'azca-brands-core' ),
                'type'  => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [ 'min' => 0, 'max' => 40 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .azca-brands-az-list' => 'gap: {{SIZE}}{{UNIT}} {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'items_border',
                'selector' => '{{WRAPPER}} .azca-brands-az-item',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        $parent   = ! empty( $settings['parent'] )   ? $settings['parent']   : '';
        $taxonomy = ! empty( $settings['taxonomy'] ) ? $settings['taxonomy'] : 'product_brand';

        // Llamar directamente a la función PHP del listado A‑Z.
        if ( function_exists( 'azca_brands_az_listing_shortcode' ) ) {
            echo azca_brands_az_listing_shortcode( [
                'parent'   => $parent,
                'taxonomy' => $taxonomy,
            ] );
        }
    }
}
