<?php
/**
 * Plugin Name: AZCA Brands Core
 * Description: Funcionalidades de marcas para WooCommerce (grid, listado A‑Z, imagen y widgets Elementor) de forma nativa.
 * Version: 1.0.0
 * Author: AZCA
 * Text Domain: azca-brands-core
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'AZCA_BRANDS_VERSION', '1.0.0' );
define( 'AZCA_BRANDS_PATH', plugin_dir_path( __FILE__ ) );
define( 'AZCA_BRANDS_URL',  plugin_dir_url( __FILE__ ) );

/**
 * (Opcional) si quieres seguir usando el dashboard para otras cosas,
 * puedes mantener la página de ajustes, pero SIN el toggle de “Widgets Elementor”.
 */
require_once AZCA_BRANDS_PATH . 'admin/settings-page.php';

/**
 * Cargar módulos de funcionalidad (grid, A‑Z, imagen, etc.)
 * Siempre activos, sin depender de opciones de módulo.
 */
function azca_brands_core_load_modules() {
    // Si tu class-modules.php solo sirve para activar/desactivar módulos,
    // puedes eliminarla y requerir directamente los módulos.
    // Si también hace otras cosas, ajústalo allí.

    // Ejemplo sin sistema de módulos:
    require_once AZCA_BRANDS_PATH . 'includes/module-grid.php';
    require_once AZCA_BRANDS_PATH . 'includes/module-az-listing.php';
    // require_once AZCA_BRANDS_PATH . 'includes/module-current-brand-image.php';

    // Si quieres seguir usando la clase de módulos para otros módulos,
    // puedes dejar esta línea, pero asegúrate de que NO controla Elementor:
    // require_once AZCA_BRANDS_PATH . 'includes/class-modules.php';
    // AZCA_Brands_Modules::init();
}
add_action( 'plugins_loaded', 'azca_brands_core_load_modules' );

/**
 * Registrar widgets de Elementor SIEMPRE, sin opción de activación.
 */
function azca_brands_core_register_elementor_widgets( $widgets_manager ) {
    if ( ! did_action( 'elementor/loaded' ) ) {
        return;
    }

    require_once AZCA_BRANDS_PATH . 'includes/widgets/class-widget-brands-grid.php';
    require_once AZCA_BRANDS_PATH . 'includes/widgets/class-widget-brands-az.php';
    

    $widgets_manager->register( new \AZCA_Brands_Grid_Widget() );
    $widgets_manager->register( new \AZCA_Brands_AZ_Widget() );
}
add_action( 'elementor/widgets/register', 'azca_brands_core_register_elementor_widgets' );



/**
 * Añadir categoría personalizada "AZCA Brands" en Elementor.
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
