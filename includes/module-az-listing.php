<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

function azca_brands_az_listing_shortcode( $atts ) {

    $atts = shortcode_atts(
        array(
            'parent'   => '',
            'taxonomy' => 'product_brand',
        ),
        $atts,
        'brands_az'
    );

    $taxonomy = $atts['taxonomy'];

    // Construir query de marcas (ejemplo similar a tu grid)
    $args = array(
        'taxonomy'   => $taxonomy,
        'hide_empty' => false,
        'orderby'    => 'name',
        'order'      => 'ASC',
    );

    if ( ! empty( $atts['parent'] ) ) {
        if ( is_numeric( $atts['parent'] ) ) {
            $args['parent'] = intval( $atts['parent'] );
        } else {
            $parent_term = get_term_by( 'slug', sanitize_title( $atts['parent'] ), $taxonomy );
            if ( $parent_term && ! is_wp_error( $parent_term ) ) {
                $args['parent'] = $parent_term->term_id;
            }
        }
    }

    $brands = get_terms( $args );
    if ( empty( $brands ) || is_wp_error( $brands ) ) {
        return '';
    }

    // Agrupar por letra inicial
    $groups = array();
    foreach ( $brands as $brand ) {
        $first = strtoupper( mb_substr( $brand->name, 0, 1 ) );
        if ( ! preg_match( '/[A-Z]/', $first ) ) {
            $first = '#';
        }
        if ( ! isset( $groups[ $first ] ) ) {
            $groups[ $first ] = array();
        }
        $groups[ $first ][] = $brand;
    }

    ksort( $groups );

    ob_start();
    ?>
    <div class="azca-brands-az-section">
        <div class="azca-brands-az-wrapper">
            <div class="azca-brands-az-index">
                <?php
                $letters_used = array_keys( $groups );
                foreach ( range( 'A', 'Z' ) as $char ) {
                    $has  = in_array( $char, $letters_used, true );
                    $tag  = $has ? 'a' : 'span';
                    $href = $has ? ' href="#brand-letter-' . esc_attr( $char ) . '"' : '';
                    echo '<' . $tag . $href . ' class="azca-brands-az-index-item">' . esc_html( $char ) . '</' . $tag . '>';
                }
                if ( isset( $groups['#'] ) ) {
                    echo '<a href="#brand-letter-num" class="azca-brands-az-index-item">#</a>';
                } else {
                    echo '<span class="azca-brands-az-index-item">#</span>';
                }
                ?>
            </div>

            <?php foreach ( $groups as $letter => $items ) :
                $anchor = ( '#' === $letter ) ? 'num' : $letter;
                ?>
                <div class="azca-brands-az-group" id="brand-letter-<?php echo esc_attr( $anchor ); ?>">
                    <div class="azca-brands-az-letter">
                        <?php echo esc_html( $letter ); ?>
                    </div>
                    <div class="azca-brands-az-list">
                        <?php foreach ( $items as $brand ) :
                            $brand_link = get_term_link( $brand, $taxonomy );
                            if ( is_wp_error( $brand_link ) ) { continue; }
                            ?>
                            <a href="<?php echo esc_url( $brand_link ); ?>" class="azca-brands-az-item">
                                <?php echo esc_html( $brand->name ); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
//add_shortcode( 'brands_az', 'azca_brands_az_listing_shortcode' );
