<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function azca_brands_register_settings() {
    register_setting( 'azca_brands_settings', 'azca_brands_modules' );
}
add_action( 'admin_init', 'azca_brands_register_settings' );

function azca_brands_add_admin_menu() {

    add_menu_page(
        __( 'AZCA Brands', 'azca-brands-core' ),
        __( 'AZCA Brands', 'azca-brands-core' ),
        'manage_options',
        'azca-brands-dashboard',
        'azca_brands_render_dashboard_page',
        'dashicons-tag',
        56
    );

    add_submenu_page(
        'azca-brands-dashboard',
        __( 'Módulos', 'azca-brands-core' ),
        __( 'Módulos', 'azca-brands-core' ),
        'manage_options',
        'azca-brands-dashboard',
        'azca_brands_render_dashboard_page'
    );
}
add_action( 'admin_menu', 'azca_brands_add_admin_menu' );

function azca_brands_render_dashboard_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $defaults = array(
        'grid'              => 1,
        'az_listing'        => 1,
        'current_brand_img' => 1,
        'elementor'         => 0,
    );

    $modules = wp_parse_args(
        get_option( 'azca_brands_modules', array() ),
        $defaults
    );
    ?>
    <div class="wrap azca-brands-dashboard">
        <h1><?php esc_html_e( 'AZCA Brands - Módulos', 'azca-brands-core' ); ?></h1>
        <p><?php esc_html_e( 'Activa o desactiva los módulos de marcas disponibles en tu tienda.', 'azca-brands-core' ); ?></p>

        <form method="post" action="options.php">
            <?php settings_fields( 'azca_brands_settings' ); ?>

            <table class="widefat fixed striped" style="max-width: 900px; margin-top: 20px;">
                <thead>
                    <tr>
                        <th><?php esc_html_e( 'Módulo', 'azca-brands-core' ); ?></th>
                        <th><?php esc_html_e( 'Descripción', 'azca-brands-core' ); ?></th>
                        <th style="width:120px;"><?php esc_html_e( 'Activo', 'azca-brands-core' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong><?php esc_html_e( 'Grid de marcas', 'azca-brands-core' ); ?></strong></td>
                        <td>
                            <?php esc_html_e( 'Muestra una galería de logos de marcas en grid.', 'azca-brands-core' ); ?>
                            <br><code>[brands_grid parent="216" max="20"]</code>
                        </td>
                        <td>
                            <input type="checkbox" name="azca_brands_modules[grid]" value="1" <?php checked( $modules['grid'], 1 ); ?>>
                        </td>
                    </tr>
                    <tr>
                        <td><strong><?php esc_html_e( 'Listado A‑Z', 'azca-brands-core' ); ?></strong></td>
                        <td>
                            <?php esc_html_e( 'Listado alfabético de marcas con índice A‑Z.', 'azca-brands-core' ); ?>
                            <br><code>[brands_az]</code> &nbsp; / &nbsp; <code>[brands_az parent="216"]</code>
                        </td>
                        <td>
                            <input type="checkbox" name="azca_brands_modules[az_listing]" value="1" <?php checked( $modules['az_listing'], 1 ); ?>>
                        </td>
                    </tr>
                    <tr>
                        <td><strong><?php esc_html_e( 'Imagen de marca actual', 'azca-brands-core' ); ?></strong></td>
                        <td>
                            <?php esc_html_e( 'Logo de la marca en la página de archivo de la marca.', 'azca-brands-core' ); ?>
                            <br><code>[brand_image size="full"]</code>
                        </td>
                        <td>
                            <input type="checkbox" name="azca_brands_modules[current_brand_img]" value="1" <?php checked( $modules['current_brand_img'], 1 ); ?>>
                        </td>
                    </tr>
                    <tr>
                        <td><strong><?php esc_html_e( 'Widgets Elementor', 'azca-brands-core' ); ?></strong></td>
                        <td>
                            <?php esc_html_e( 'Activa los widgets de marcas para Elementor (Grid, A‑Z, Imagen).', 'azca-brands-core' ); ?>
                            <br><?php esc_html_e( 'Los verás en Elementor bajo la categoría "AZCA Brands".', 'azca-brands-core' ); ?>
                        </td>
                        <td>
                            <input type="checkbox" name="azca_brands_modules[elementor]" value="1" <?php checked( $modules['elementor'], 1 ); ?>>
                        </td>
                    </tr>
                </tbody>
            </table>

            <?php submit_button( __( 'Guardar módulos', 'azca-brands-core' ) ); ?>
        </form>
    </div>
    <?php
}
