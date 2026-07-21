<?php
/**
 * Plugin Name:       LetSDesign Testimonials Carousel
 * Plugin URI:        https://letsdesign.com
 * Description:       Testimonial / review carousel — product image + name on the left, review title, text, star rating and customer on the right. Managed from the WP admin, output via shortcode.
 * Version:           1.0.0
 * Author:            LetSDesign
 * License:           GPL v2 or later
 */

defined( 'ABSPATH' ) || exit;

define( 'LETSDESIGN_TESTI_VERSION', '1.0.0' );
define( 'LETSDESIGN_TESTI_DIR', plugin_dir_path( __FILE__ ) );
define( 'LETSDESIGN_TESTI_URL', plugin_dir_url( __FILE__ ) );

require_once LETSDESIGN_TESTI_DIR . 'includes/class-testimonials.php';
require_once LETSDESIGN_TESTI_DIR . 'includes/class-admin.php';
require_once LETSDESIGN_TESTI_DIR . 'includes/class-shortcode.php';

// Boot plugin
add_action( 'plugins_loaded', function() {
    new LetSDesign_Testimonials();
    new LetSDesign_Testimonials_Admin();
    new LetSDesign_Testimonials_Shortcode();
} );

// Activation hook
register_activation_hook( __FILE__, function() {
    LetSDesign_Testimonials::register_post_type();
    flush_rewrite_rules();
} );

// Deactivation hook
register_deactivation_hook( __FILE__, function() {
    flush_rewrite_rules();
} );

// Uninstall cleanup
register_uninstall_hook( __FILE__, 'letsdesign_testimonials_uninstall' );

function letsdesign_testimonials_uninstall() {
    global $wpdb;

    $sets = get_posts( [
        'post_type'   => 'ld_testimonial',
        'numberposts' => -1,
        'fields'      => 'ids',
        'post_status' => 'any',
    ] );

    foreach ( $sets as $set_id ) {
        wp_delete_post( $set_id, true );
    }

    $wpdb->query( "DELETE FROM {$wpdb->postmeta} WHERE meta_key LIKE 'letsdesign_testi_%'" );
}
