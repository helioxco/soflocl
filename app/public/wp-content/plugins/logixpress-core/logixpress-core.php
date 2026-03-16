<?php
/**
 * Plugin Name: Logixpress Core
 * Description: Core functionalities for Reacthemes themes including post types, header-footer integration, Kirki, and more.
 * Version: 1.0.0
 * Author: Reacthemes
 * Text Domain: logixpress-core
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

// Define plugin constants
define( 'REACTHEMES_CORE_PATH', plugin_dir_path( __FILE__ ) );
define( 'REACTHEMES_CORE_URL', plugin_dir_url( __FILE__ ) );

// Include required files
$required_files = [
	'post-type/post-type.php',
    'kirki/kirki.php',
    'inc/helper.php',
    'inc/jarallax.php',
    'inc/all-meta.php',
    'inc/remove.php',
    'inc/remove.php',
    'widgets/post_recent_widget.php',
];

foreach ( $required_files as $file ) {
    $file_path = REACTHEMES_CORE_PATH . $file;
    if ( file_exists( $file_path ) ) {
        require_once $file_path;
    } else {
        error_log( 'Reacthemes Core: Missing required file - ' . $file_path );
    }
}

// Enqueue admin styles
function reacthemes_core_admin_assets() {
    wp_enqueue_style( 'reacthemes-core-admin-style', REACTHEMES_CORE_URL . 'assets/css/admin/admin.css' );
}
add_action( 'admin_enqueue_scripts', 'reacthemes_core_admin_assets' );

function back__register_plugin_styles() {
		$dir = plugin_dir_url(__FILE__);  
        wp_enqueue_script( 'back-loadmore', $dir.'assets/js/back-loadmore.js' , array('jquery'), '201513434', true); 
        wp_localize_script('back-loadmore', 'ajax_posts', array('ajaxurl' => admin_url('admin-ajax.php')));
    }
add_action('wp_enqueue_scripts', 'back__register_plugin_styles');

// Enqueue custom styles
function reacthemes_core_custom_assets() {
    wp_enqueue_style( 'reacthemes-core-custom-style', REACTHEMES_CORE_URL . 'assets/css/custom.css' );
}
add_action( 'wp_enqueue_scripts', 'reacthemes_core_custom_assets' );

function reacthemes_core_custom_assets_frontend() {
    wp_enqueue_script( 'reacthemes-core-custom-style', REACTHEMES_CORE_URL . 'assets/js/plugins.js', array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'reacthemes_core_custom_assets_frontend' );


add_action( 'elementor/widgets/register', function( $widgets_manager ) {
    

    require_once plugin_dir_path( __FILE__ ) . 'widgets/tracking/tracking.php';
    if ( class_exists( 'Easyel_Tracking_Widget' ) ) {
        $widgets_manager->register( new \Easyel_Tracking_Widget() );
    }
});

// Load More Post Function End

function entro_remove_site_identity_section( $wp_customize ) {
    $wp_customize->remove_section( 'title_tagline' );
}
add_action( 'customize_register', 'entro_remove_site_identity_section', 20 );

//added elementor support for custom post type
function entro_enable_elementor_for_custom_post_type() {
    add_post_type_support( 'eel-tracking', 'elementor' );
}
add_action( 'init', 'entro_enable_elementor_for_custom_post_type' );

function entro_preloader() {
    $entro_preloader = get_theme_mod('logixpress_preloader', false);
    if ( $entro_preloader ) :
        if ( function_exists( 'get_template_part' ) ) {
            get_template_part( 'inc/header/preloader' ); 
        }
    endif;
}
add_action( 'wp_body_open', 'entro_preloader' );


function entro_offcanvas() {
    if ( function_exists( 'get_template_part' ) ) {
        get_template_part( 'inc/header/off-canvas' );
    }
}
add_action( 'wp_body_open', 'entro_offcanvas' );



function entro_backtotop_button() {
    if ( function_exists( 'get_theme_mod' ) ) {
        $entro_backtotop = get_theme_mod('logixpress_backtotop', false);
        if ( $entro_backtotop ) : ?>
            <div id="top-to-bottom">
                <i class="unicon-arrow-up"></i>
            </div>
        <?php endif;
    }
}
add_action( 'wp_footer', 'entro_backtotop_button' );


// Remove URL and cookies consent fields from comment form
add_filter( 'comment_form_default_fields', function( $fields ) {
	if ( isset( $fields['url'] ) ) {
		unset( $fields['url'] );
	}
	if ( isset( $fields['cookies'] ) ) {
		unset( $fields['cookies'] );
	}
	return $fields;
} );


// Gzip Compression
// Gzip Compression (Safe, Notice-free)
add_action( 'init', 'easy_elements_apply_gzip_safe', 1 );
function easy_elements_apply_gzip_safe() {

    // Customizer switch check
    $enable_gzip = get_theme_mod( 'gzip_compression', false );
    if ( ! $enable_gzip ) {
        return; // Disabled → do nothing
    }

    // Check if headers already sent
    if ( headers_sent() ) {
        return; // Can't send compression header
    }

    // Check if zlib extension loaded
    if ( ! extension_loaded('zlib') ) {
        return; // zlib not available
    }

    // Only start output buffering if not already active
    if ( ! ini_get('zlib.output_compression') && !ob_get_level() ) {
        ob_start("ob_gzhandler"); // Safe Gzip handler
    }
}



// Minify CSS

add_action( 'wp_enqueue_scripts', 'minify_theme_css_strict', 100 );
function minify_theme_css_strict() {
    if ( ! get_theme_mod( 'minify_css', false ) ) return;

    global $wp_styles;

    foreach ( $wp_styles->queue as $handle ) {
        $style = $wp_styles->registered[$handle];

        if ( isset($style->src) && !empty($style->src) ) {

            // Theme CSS only
            if ( strpos($style->src, get_template_directory_uri()) === false &&
                 strpos($style->src, get_stylesheet_directory_uri()) === false ) {
                continue;
            }

            $file_path = ABSPATH . str_replace( home_url('/'), '', strtok($style->src, '?') );

            if ( file_exists($file_path) ) {
                $content = file_get_contents($file_path);

                // Remove comments
                $content = preg_replace( '!/\*.*?\*/!s', '', $content );
                // Remove newlines, tabs, extra spaces
                $content = str_replace(["\r\n", "\r", "\n", "\t"], '', $content);
                $content = preg_replace('/\s{2,}/', ' ', $content);
                // Remove spaces around symbols
                $content = preg_replace('/\s*([{};:,+>])\s*/', '$1', $content);

                // Inject inline
                wp_add_inline_style( $handle, $content );
            }
        }
    }
}


// Minify JS
// Hook for minify JS
add_action( 'wp_enqueue_scripts', 'entro_minify_js_assets', 999 );

function entro_minify_js_assets() {
    $minify_js = get_theme_mod( 'minify_js', false );
    if ( ! $minify_js ) {
        return;
    }

    if ( did_action( 'entro_minify_js_done' ) ) {
        return;
    }

    global $wp_scripts;

    if ( empty( $wp_scripts->queue ) ) {
        return;
    }

    $content = '';
    $upload_dir = wp_upload_dir();
    $file_path = trailingslashit( $upload_dir['basedir'] ) . 'entro-scripts.min.js';
    $file_url  = trailingslashit( $upload_dir['baseurl'] ) . 'entro-scripts.min.js';

    foreach ( $wp_scripts->queue as $handle ) {
        $src = $wp_scripts->registered[ $handle ]->src;

        // external file হলে skip
        if ( strpos( $src, 'http' ) === 0 && strpos( $src, home_url() ) === false ) {
            continue;
        }

        $path = str_replace( home_url(), ABSPATH, $src );
        if ( file_exists( $path ) ) {
            $content .= file_get_contents( $path ) . "\n";
            wp_dequeue_script( $handle ); 
        }
    }

    if ( ! empty( $content ) ) {
        $content = preg_replace( '/\s+/', ' ', $content );
        $content = preg_replace( '/\/\*.*?\*\//s', '', $content );

        file_put_contents( $file_path, $content );

        wp_enqueue_script( 'entro-minified-js', $file_url, [], null, true );
    }

    do_action( 'entro_minify_js_done' );
}



add_action( 'init', function() {
    $debug_mode = get_theme_mod( 'debug_mode', false );

    if ( $debug_mode ) {
        // Enable debug features
        if ( ! defined( 'WP_DEBUG' ) ) {
            define( 'WP_DEBUG', true );
        }
        if ( ! defined( 'WP_DEBUG_LOG' ) ) {
            define( 'WP_DEBUG_LOG', true ); 
        }
        if ( ! defined( 'WP_DEBUG_DISPLAY' ) ) {
            define( 'WP_DEBUG_DISPLAY', true ); 
        }
        if ( ! defined( 'SCRIPT_DEBUG' ) ) {
            define( 'SCRIPT_DEBUG', true );
        }
    } else {
        // Disable debug features
        if ( ! defined( 'WP_DEBUG' ) ) {
            define( 'WP_DEBUG', false );
        }
        if ( ! defined( 'SCRIPT_DEBUG' ) ) {
            define( 'SCRIPT_DEBUG', false );
        }
    }
});