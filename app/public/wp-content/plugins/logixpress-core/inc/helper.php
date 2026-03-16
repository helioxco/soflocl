<?php 
if ( ! defined( 'ABSPATH' ) ) exit;

add_filter( 'single_template', 'eel_load_custom_single_template' );
function eel_load_custom_single_template( $single ) {
    global $post;
    if ( $post->post_type === 'eel-tracking' ) {
        $plugin_template = plugin_dir_path( __FILE__ ) . 'templates/single-rt-tracking.php';
        if ( file_exists( $plugin_template ) ) {
            return $plugin_template;
        }
    }
    return $single;
}

// Repair Tracking Form Url 
function get_tracking_page_action_url( $template_name = 'rt-track.php' ) {
    $action = '#';
    $args = array(
        'post_type'      => 'page',
        'meta_key'       => '_wp_page_template',
        'meta_value'     => $template_name,
        'posts_per_page' => 1,
        'no_found_rows'  => true,
    );

    $query = new WP_Query( $args );

    if ( $query->have_posts() ) {
        $query->the_post();
        $action = get_permalink();
        wp_reset_postdata();
    }

    return esc_url( $action );
}

// Add plugin page template support
add_filter('theme_page_templates', function($templates) {
    $templates['rt-track.php'] = 'Tracking Result Template Page';
    return $templates;
});
// Load the template from plugin folder
add_filter('template_include', function($template) {
    if (is_page_template('rt-track.php')) {
        $plugin_template = plugin_dir_path(__FILE__) . 'rt-track.php';
        if (file_exists($plugin_template)) {
            return $plugin_template;
        }
    }
    return $template;
});