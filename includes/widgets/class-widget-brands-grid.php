<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

class AZCA_Brands_Grid_Widget extends Widget_Base {

    public function get_name() {
        return 'azca_brands_grid';
    }

    public function get_title() {
        return __( 'Brands Grid (AZCA)', 'azca-brands-core' );
    }

    public function get_icon() {
        return 'eicon-posts-grid';
    }

    public function get_categories() {
        return [ 'azca-brands-category' ];
    }

    public function get_keywords() {
        return [ 'brand', 'brands', 'marca', 'grid', 'woocommerce' ];
    }

    protected function register_controls() {

        /* ========= CONTENIDO ========= */

        $this->start_controls_section(
            'section_content',
            [
                'label' => __( 'Contenido', 'azca-brands-core' ),
            ]
        );

        $this->add_control(
            'query_type',
            [
                'label'   => __( 'Origen de marcas', 'azca-brands-core' ),
                'type'    => Controls_Manager::SELECT,
                'default' => 'all',
                'options' => [
                    'all'       => __( 'Todas las marcas', 'azca-brands-core' ),
                    'by_parent' => __( 'Por marca padre', 'azca-brands-core' ),
                    'by_ids'    => __( 'Por IDs concretos', 'azca-brands-core' ),
                ],
            ]
        );

        $this->add_control(
            'parent',
            [
                'label'       => __( 'ID o slug del padre', 'azca-brands-core' ),
                'type'        => Controls_Manager::TEXT,
                'default'     => '',
                'description' => __( 'Ejemplo: 216 o hifi.', 'azca-brands-core' ),
                'condition'   => [
                    'query_type' => 'by_parent',
                ],
            ]
        );

        $this->add_control(
            'brand_ids',
            [
                'label'       => __( 'IDs de marcas', 'azca-brands-core' ),
                'type'        => Controls_Manager::TEXT,
                'default'     => '',
                'description' => __( 'Ejemplo: 12,34,56. Solo estas marcas.', 'azca-brands-core' ),
                'condition'   => [
                    'query_type' => 'by_ids',
                ],
            ]
        );

        $this->add_control(
            'max',
            [
                'label'   => __( 'Máximo de marcas', 'azca-brands-core' ),
                'type'    => Controls_Manager::NUMBER,
                'default' => 20,
                'min'     => 1,
                'step'    => 1,
            ]
        );

        // Un control de columnas responsive (hereda por dispositivo)
        $this->add_responsive_control(
            'columns',
            [
                'label'   => __( 'Columnas', 'azca-brands-core' ),
                'type'    => Controls_Manager::NUMBER,
                'default' => 4,
                'min'     => 1,
                'max'     => 6,
                'selectors' => [
                    '{{WRAPPER}} .azca-brands-grid' => 'display:grid;grid-template-columns:repeat({{VALUE}},minmax(0,1fr));',
                ],
            ]
        );

        // Gap
        $this->add_responsive_control(
            'gap',
            [
                'label' => __( 'Espacio entre items', 'azca-brands-core' ),
                'type'  => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [ 'min' => 0, 'max' => 60 ],
                ],
                'default' => [ 'size' => 10, 'unit' => 'px' ],
                'selectors' => [
                    '{{WRAPPER}} .azca-brands-grid' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'show_title',
            [
                'label'        => __( 'Mostrar nombre de marca', 'azca-brands-core' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __( 'Sí', 'azca-brands-core' ),
                'label_off'    => __( 'No', 'azca-brands-core' ),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'equal_height',
            [
                'label'        => __( 'Misma altura de imagen', 'azca-brands-core' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __( 'Sí', 'azca-brands-core' ),
                'label_off'    => __( 'No', 'azca-brands-core' ),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'pagination',
            [
                'label'        => __( 'Paginación (visual)', 'azca-brands-core' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __( 'Sí', 'azca-brands-core' ),
                'label_off'    => __( 'No', 'azca-brands-core' ),
                'return_value' => 'yes',
                'default'      => '',
            ]
        );

        $this->end_controls_section();

        /* ========= ESTILO: ITEM ========= */

        $this->start_controls_section(
            'section_style_item',
            [
                'label' => __( 'Item de marca', 'azca-brands-core' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        // Borde solo en la imagen
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'thumb_border',
                'selector' => '{{WRAPPER}} .azca-brands-grid-thumb img',
            ]
        );

        // Tamaño de imagen en porcentaje
        $this->add_responsive_control(
            'thumb_width',
            [
                'label' => __( 'Tamaño de imagen (%)', 'azca-brands-core' ),
                'type'  => Controls_Manager::SLIDER,
                'size_units' => [ '%' ],
                'range' => [
                    '%' => [ 'min' => 10, 'max' => 100 ],
                ],
                'default' => [
                    'size' => 100,
                    'unit' => '%',
                ],
                'selectors' => [
                    '{{WRAPPER}} .azca-brands-grid-thumb img' => 'width: {{SIZE}}{{UNIT}}; height: auto;',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'item_shadow',
                'selector' => '{{WRAPPER}} .azca-brands-grid-item',
            ]
        );

        $this->add_responsive_control(
            'item_padding',
            [
                'label'      => __( 'Padding interno', 'azca-brands-core' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors'  => [
                    '{{WRAPPER}} .azca-brands-grid-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        /* ========= ESTILO: TÍTULO ========= */

        $this->start_controls_section(
            'section_style_title',
            [
                'label' => __( 'Título de marca', 'azca-brands-core' ),
                'tab'   => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_title' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'title_align',
            [
                'label'   => __( 'Alineación título', 'azca-brands-core' ),
                'type'    => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => __( 'Izquierda', 'azca-brands-core' ),
                        'icon'  => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => __( 'Centro', 'azca-brands-core' ),
                        'icon'  => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => __( 'Derecha', 'azca-brands-core' ),
                        'icon'  => 'eicon-text-align-right',
                    ],
                ],
                'default'  => 'center',
                'toggle'   => true,
                'selectors' => [
                    '{{WRAPPER}} .azca-brands-grid-title' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label'     => __( 'Color del título', 'azca-brands-core' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .azca-brands-grid-title-link' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'title_typography',
                'selector' => '{{WRAPPER}} .azca-brands-grid-title-link',
            ]
        );

        $this->add_responsive_control(
            'title_margin_top',
            [
                'label' => __( 'Espacio arriba del título', 'azca-brands-core' ),
                'type'  => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [ 'min' => 0, 'max' => 40 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .azca-brands-grid-title' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        $args = [
            'query_type'   => ! empty( $settings['query_type'] ) ? $settings['query_type'] : 'all',
            'parent'       => ! empty( $settings['parent'] ) ? $settings['parent'] : '',
            'brand_ids'    => ! empty( $settings['brand_ids'] ) ? $settings['brand_ids'] : '',
            'max'          => ! empty( $settings['max'] ) ? intval( $settings['max'] ) : 20,
            'show_title'   => ! empty( $settings['show_title'] ),
            'equal_height' => ! empty( $settings['equal_height'] ),
            'pagination'   => ! empty( $settings['pagination'] ),
            'page'         => 1,
        ];

        echo azca_render_brands_grid( $args );
    }
}
