<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * Render Brands Grid
 * Usado internamente por el widget Elementor.
 */
function azca_render_brands_grid( $args = [] ) {

    $args = wp_parse_args(
        $args,
        [
            'query_type'      => 'all',           // all | by_parent | by_ids
            'parent'          => '',
            'brand_ids'       => '',
            'taxonomy'        => 'product_brand',
            'max'             => 20,
            'page'            => 1,
            'show_title'      => true,
            'equal_height'    => true,
            'pagination'      => false,
        ]
    );

    $taxonomy = $args['taxonomy'];
    $paged    = max( 1, intval( $args['page'] ) );
    $per_page = intval( $args['max'] );

    $query_args = [
        'taxonomy'   => $taxonomy,
        'hide_empty' => false,
        'orderby'    => 'name',
        'order'      => 'ASC',
        'number'     => $per_page,
        'offset'     => ( $paged - 1 ) * $per_page,
    ];

    // Filtro por tipo de query
    if ( 'by_parent' === $args['query_type'] && ! empty( $args['parent'] ) ) {

        if ( is_numeric( $args['parent'] ) ) {
            $query_args['parent'] = intval( $args['parent'] );
        } else {
            $parent_term = get_term_by( 'slug', sanitize_title( $args['parent'] ), $taxonomy );
            if ( $parent_term && ! is_wp_error( $parent_term ) ) {
                $query_args['parent'] = $parent_term->term_id;
            }
        }

    } elseif ( 'by_ids' === $args['query_type'] && ! empty( $args['brand_ids'] ) ) {

        $ids = array_filter( array_map( 'intval', explode( ',', $args['brand_ids'] ) ) );
        if ( ! empty( $ids ) ) {
            $query_args['include'] = $ids;
        }
    }

    $brands = get_terms( $query_args );
    if ( empty( $brands ) || is_wp_error( $brands ) ) {
        return '';
    }

    // Contar total para paginación visual
    $count_args = $query_args;
    unset( $count_args['number'], $count_args['offset'] );
    $total_brands = wp_count_terms( $count_args );
    $total_pages  = $per_page > 0 ? ceil( $total_brands / $per_page ) : 1;
    $pagination   = ! empty( $args['pagination'] );

    ob_start();
    ?>
    <div class="azca-brands-grid-wrapper">
        <div class="azca-brands-grid">
            <?php foreach ( $brands as $brand ) :
                $thumbnail_id = get_term_meta( $brand->term_id, 'thumbnail_id', true );
                $image        = $thumbnail_id ? wp_get_attachment_image_url( $thumbnail_id, 'full' ) : wc_placeholder_img_src( 'full' );
                $brand_link   = get_term_link( $brand, $taxonomy );
                if ( is_wp_error( $brand_link ) ) { continue; }
                ?>
                <div class="azca-brands-grid-item">
                    <a href="<?php echo esc_url( $brand_link ); ?>" class="azca-brands-grid-thumb">
                        <img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $brand->name ); ?>">
                    </a>
                    <?php if ( ! empty( $args['show_title'] ) ) : ?>
                        <div class="azca-brands-grid-title">
                            <a href="<?php echo esc_url( $brand_link ); ?>" class="azca-brands-grid-title-link">
                                <?php echo esc_html( $brand->name ); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ( $pagination && $total_pages > 1 ) : ?>
            <div class="azca-brands-grid-pagination">
                <?php for ( $i = 1; $i <= $total_pages; $i++ ) : ?>
                    <?php if ( $i === $paged ) : ?>
                        <span class="azca-brands-grid-page current"><?php echo esc_html( $i ); ?></span>
                    <?php else : ?>
                        <span class="azca-brands-grid-page"><?php echo esc_html( $i ); ?></span>
                    <?php endif; ?>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}
