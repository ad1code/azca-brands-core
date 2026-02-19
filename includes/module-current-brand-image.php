<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * [brand_image size="full" class="current-brand-image"]
 */
function azca_current_brand_image_shortcode( $atts ) {

    $atts = shortcode_atts(
        array(
            'size'     => 'full',
            'class'    => 'current-brand-image',
            'taxonomy' => 'product_brand',
        ),
        $atts,
        'brand_image'
    );

    $term = get_queried_object();

    if ( ! isset( $term->taxonomy ) || $term->taxonomy !== $atts['taxonomy'] ) {
        return '';
    }

    $thumbnail_id = get_term_meta( $term->term_id, 'thumbnail_id', true );

    if ( ! $thumbnail_id ) {
        $image_url  = wc_placeholder_img_src( $atts['size'] );
        $image_html = '<img src="' . esc_url( $image_url ) . '" alt="' . esc_attr( $term->name ) . '" class="' . esc_attr( $atts['class'] ) . '" />';
    } else {
        $image_html = wp_get_attachment_image(
            $thumbnail_id,
            $atts['size'],
            false,
            array(
                'class' => esc_attr( $atts['class'] ),
                'alt'   => esc_attr( $term->name ),
            )
        );
    }

    return '<div class="current-brand-image-wrapper">' . $image_html . '</div>';
}
//add_shortcode( 'brand_image', 'azca_current_brand_image_shortcode' );
