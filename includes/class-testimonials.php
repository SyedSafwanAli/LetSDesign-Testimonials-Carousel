<?php
defined( 'ABSPATH' ) || exit;

class LetSDesign_Testimonials {

    public function __construct() {
        add_action( 'init', [ $this, 'register_post_type' ] );
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_frontend' ] );
    }

    public static function register_post_type() {
        register_post_type( 'ld_testimonial', [
            'label'           => __( 'Testimonials', 'letsdesign-testimonials' ),
            'singular_name'   => __( 'Testimonial Carousel', 'letsdesign-testimonials' ),
            'public'          => false,
            'show_ui'         => true,
            'show_in_menu'    => true,
            'capability_type' => 'post',
            'supports'        => [ 'title' ],
            'menu_position'   => 21,
            'menu_icon'       => 'dashicons-format-quote',
        ] );
    }

    public function enqueue_frontend() {
        if ( is_singular() || is_page() ) {
            $post_content = get_post_field( 'post_content', get_the_ID() );
            if ( has_shortcode( $post_content, 'letsdesign_testimonials' ) ) {
                wp_enqueue_style(
                    'letsdesign-testimonials',
                    LETSDESIGN_TESTI_URL . 'assets/css/testimonials.css',
                    [],
                    LETSDESIGN_TESTI_VERSION
                );

                wp_enqueue_script(
                    'letsdesign-testimonials',
                    LETSDESIGN_TESTI_URL . 'assets/js/testimonials.js',
                    [ 'jquery' ],
                    LETSDESIGN_TESTI_VERSION,
                    true
                );
            }
        }
    }

    public static function get_items( $set_id ) {
        return get_post_meta( $set_id, 'letsdesign_testi_items', true ) ?: [];
    }

    public static function save_items( $set_id, $items ) {
        return update_post_meta( $set_id, 'letsdesign_testi_items', $items );
    }

    public static function get_settings( $set_id ) {
        return [
            'autoplay' => (bool) get_post_meta( $set_id, 'letsdesign_testi_autoplay', true ),
            'speed'    => (int) get_post_meta( $set_id, 'letsdesign_testi_speed', true ) ?: 5000,
            'color'    => get_post_meta( $set_id, 'letsdesign_testi_color', true ) ?: '#7b5ea7',
            'star'     => get_post_meta( $set_id, 'letsdesign_testi_star', true ) ?: '#f5b301',
        ];
    }
}
