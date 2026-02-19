<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class AZCA_Brand_Image_Widget extends Widget_Base {

    public function get_name() {
        return 'azca_brand_image';
    }

    public function get_title() {
        return __( 'Brand Image (AZCA)', 'azca-brands-core' );
    }

    public function get_icon() {
        return 'eicon-image';
    }

    public function get_categories() {
        return [ 'azca-brands-category' ];
    }

    public function get_keywords() {
        return [ 'brand', 'marca', 'logo', 'woocommerce' ];
    }

    protected function register_controls() {

        $this->start_controls_section(
            'section_content',
            [
                'label' => __( 'Contenido', 'azca-brands-core' ),
            ]
        );

        $this->add_control(
            'size',
            [
                'label'       => __( 'Tamaño de imagen', 'azca-brands-core' ),
                'type'        => Controls_Manager::TEXT,
                'default'     => 'full',
                'description' => __( 'thumbnail, medium, large, full, etc.', 'azca-brands-core' ),
            ]
        );

        $this->add_control(
            'class',
            [
                'label'   => __( 'Clase CSS adicional', 'azca-brands-core' ),
                'type'    => Controls_Manager::TEXT,
                'default' => 'current-brand-image',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        $size  = ! empty( $settings['size'] ) ? $settings['size'] : 'full';
        $class = ! empty( $settings['class'] ) ? $settings['class'] : 'current-brand-image';

        echo do_shortcode( sprintf(
            '[brand_image size="%s" class="%s"]',
            esc_attr( $size ),
            esc_attr( $class )
        ) );
    }
}
