<?php
defined( 'ABSPATH' ) || exit;

class LetSDesign_Testimonials_Shortcode {

    public function __construct() {
        add_shortcode( 'letsdesign_testimonials', [ $this, 'render' ] );
    }

    /**
     * Output five stars, filled up to $rating.
     */
    protected function stars( $rating ) {
        $rating = max( 0, min( 5, (int) $rating ) );
        $out    = '<div class="ld-testi__stars" aria-label="' . esc_attr( $rating . ' / 5' ) . '">';
        for ( $i = 1; $i <= 5; $i++ ) {
            $cls = $i <= $rating ? 'ld-testi__star ld-testi__star--on' : 'ld-testi__star';
            $out .= '<svg class="' . $cls . '" width="22" height="22" viewBox="0 0 24 24" aria-hidden="true">'
                  . '<path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2z"/>'
                  . '</svg>';
        }
        $out .= '</div>';
        return $out;
    }

    public function render( $atts ) {
        $atts   = shortcode_atts( [ 'id' => 0 ], $atts, 'letsdesign_testimonials' );
        $set_id = absint( $atts['id'] );

        if ( empty( $set_id ) ) {
            return '';
        }

        $set = get_post( $set_id );
        if ( ! $set || $set->post_type !== 'ld_testimonial' ) {
            return '';
        }

        $items    = LetSDesign_Testimonials::get_items( $set_id );
        $settings = LetSDesign_Testimonials::get_settings( $set_id );

        // Drop empty items (no image and no review text).
        $items = array_values( array_filter( (array) $items, function ( $item ) {
            return ! empty( $item['image'] ) || ! empty( $item['review'] ) || ! empty( $item['title'] );
        } ) );

        if ( empty( $items ) ) {
            return '';
        }

        $color = sanitize_hex_color( $settings['color'] ) ?: '#7b5ea7';
        $star  = sanitize_hex_color( $settings['star'] ) ?: '#f5b301';

        // Per-instance accent colors.
        static $styles_added = [];
        if ( ! isset( $styles_added[ $set_id ] ) ) {
            wp_register_style( 'letsdesign-testimonials-' . $set_id, false );
            wp_enqueue_style( 'letsdesign-testimonials-' . $set_id );
            wp_add_inline_style( 'letsdesign-testimonials-' . $set_id,
                '.ld-testi-wrapper-' . intval( $set_id ) . '{'
                    . '--ld-testi-color:' . esc_attr( $color ) . ';'
                    . '--ld-testi-star:' . esc_attr( $star ) . ';'
                . '}'
            );
            $styles_added[ $set_id ] = true;
        }

        ob_start();
        ?>
        <div class="ld-testi-wrapper ld-testi-wrapper-<?php echo intval( $set_id ); ?>"
             data-autoplay="<?php echo esc_attr( $settings['autoplay'] ? 'true' : 'false' ); ?>"
             data-speed="<?php echo esc_attr( $settings['speed'] ); ?>">

            <button class="ld-testi__arrow ld-testi__arrow--prev" aria-label="<?php esc_attr_e( 'Previous', 'letsdesign-testimonials' ); ?>">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>

            <div class="ld-testi__viewport">
                <div class="ld-testi__track">
                    <?php foreach ( $items as $idx => $item ) :
                        $image        = $item['image']        ?? '';
                        $product_name = $item['product_name'] ?? '';
                        $product_link = $item['product_link'] ?? '';
                        $title        = $item['title']        ?? '';
                        $review       = $item['review']       ?? '';
                        $disclaimer   = $item['disclaimer']   ?? '';
                        $rating       = $item['rating']       ?? 5;
                        $customer     = $item['customer']     ?? '';
                        $read_more    = $item['read_more']    ?? '';
                        ?>
                        <div class="ld-testi__slide">
                            <div class="ld-testi__media">
                                <?php if ( $image ) : ?>
                                    <div class="ld-testi__image">
                                        <img src="<?php echo esc_url( $image ); ?>"
                                             alt="<?php echo esc_attr( $product_name ?: $title ); ?>"
                                             loading="lazy">
                                    </div>
                                <?php endif; ?>

                                <?php if ( $product_name ) : ?>
                                    <?php if ( $product_link ) : ?>
                                        <a class="ld-testi__product" href="<?php echo esc_url( $product_link ); ?>">
                                            <?php echo esc_html( $product_name ); ?>
                                        </a>
                                    <?php else : ?>
                                        <span class="ld-testi__product"><?php echo esc_html( $product_name ); ?></span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>

                            <div class="ld-testi__content">
                                <?php if ( $title ) : ?>
                                    <h3 class="ld-testi__title"><?php echo esc_html( $title ); ?></h3>
                                <?php endif; ?>

                                <?php if ( $review ) : ?>
                                    <div class="ld-testi__review"><?php echo wp_kses_post( wpautop( $review ) ); ?></div>
                                <?php endif; ?>

                                <?php if ( $disclaimer ) : ?>
                                    <p class="ld-testi__disclaimer"><?php echo esc_html( $disclaimer ); ?></p>
                                <?php endif; ?>

                                <?php echo $this->stars( $rating ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

                                <?php if ( $customer ) : ?>
                                    <p class="ld-testi__customer">&ndash;&ndash; <?php echo esc_html( $customer ); ?></p>
                                <?php endif; ?>

                                <?php if ( $read_more ) : ?>
                                    <a class="ld-testi__more" href="<?php echo esc_url( $read_more ); ?>">
                                        <?php esc_html_e( 'Read more', 'letsdesign-testimonials' ); ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <button class="ld-testi__arrow ld-testi__arrow--next" aria-label="<?php esc_attr_e( 'Next', 'letsdesign-testimonials' ); ?>">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M9 6L15 12L9 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>

            <?php if ( count( $items ) > 1 ) : ?>
                <div class="ld-testi__dots">
                    <?php foreach ( $items as $idx => $item ) : ?>
                        <button class="ld-testi__dot <?php echo 0 === $idx ? 'active' : ''; ?>"
                                data-slide="<?php echo intval( $idx ); ?>"
                                aria-label="<?php echo esc_attr( sprintf( __( 'Testimonial %d', 'letsdesign-testimonials' ), $idx + 1 ) ); ?>"></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        <?php
        return ob_get_clean();
    }
}
