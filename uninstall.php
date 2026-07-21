<?php
// Fired by WordPress when the plugin is deleted.
defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

if ( function_exists( 'letsdesign_testimonials_uninstall' ) ) {
    letsdesign_testimonials_uninstall();
}
