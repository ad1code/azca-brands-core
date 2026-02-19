<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class AZCA_Brands_Modules {

    public static function init() {

        $defaults = array(
            'grid'              => 1,
            'az_listing'        => 1,
            'current_brand_img' => 1,
            'elementor'         => 0,
        );

        $options = get_option( 'azca_brands_modules', array() );
        $options = wp_parse_args( $options, $defaults );

        if ( ! empty( $options['grid'] ) ) {
            require_once AZCA_BRANDS_PATH . 'includes/module-grid.php';
        }

        if ( ! empty( $options['az_listing'] ) ) {
            require_once AZCA_BRANDS_PATH . 'includes/module-az-listing.php';
        }        

        if ( ! empty( $options['current_brand_img'] ) ) {
            require_once AZCA_BRANDS_PATH . 'includes/module-current-brand-image.php';
        }

        if ( ! empty( $options['elementor'] ) ) {
            require_once AZCA_BRANDS_PATH . 'includes/module-elementor.php';
        }
    }
}
