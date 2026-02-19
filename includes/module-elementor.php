<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Categoría para los widgets de AZCA Brands.
 */
function azca_brands_register_elementor_category( $elements_manager ) {
    $elements_manager->add_category(
        'azca-brands-category',
        [
            'title' => __( 'AZCA Brands', 'azca-brands-core' ),
            'icon'  => 'fa fa-tags',
        ]
    );
}
add_action( 'elementor/elements/categories_registered', 'azca_brands_register_elementor_category' );

/**
 * Registrar widgets de AZCA Brands en Elementor.
 */
function azca_brands_register_elementor_widgets( $widgets_manager ) {

    // Asegurarse de que Elementor está cargado
    if ( ! did_action( 'elementor/loaded' ) ) {
        return;
    }

    require_once AZCA_BRANDS_PATH . 'includes/widgets/class-widget-brands-grid.php';
    require_once AZCA_BRANDS_PATH . 'includes/widgets/class-widget-brands-az.php';
    require_once AZCA_BRANDS_PATH . 'includes/widgets/class-widget-brand-image.php';

    $widgets_manager->register( new \AZCA_Brands_Grid_Widget() );
    $widgets_manager->register( new \AZCA_Brands_AZ_Widget() );
    $widgets_manager->register( new \AZCA_Brand_Image_Widget() );
}
add_action( 'elementor/widgets/register', 'azca_brands_register_elementor_widgets' );
