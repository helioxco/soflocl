<?php

if ( ! function_exists( 'logixpress_setup' ) ) :
function logixpress_setup() {
	load_theme_textdomain( 'logixpress', get_template_directory() . '/languages' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'align-wide' );

	register_nav_menus( array(
		'menu-1' => esc_html__( 'Primary Menu', 'logixpress' ),
	) );
}
endif;
add_action( 'after_setup_theme', 'logixpress_setup' );

// Custom image size
add_image_size( 'logixpress-blog-sideabr', 87, 87, true );

// Content width
function logixpress_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'logixpress_content_width', 640 );
}
add_action( 'after_setup_theme', 'logixpress_content_width', 0 );

// Required files
require_once get_template_directory() . '/inc/template-tags.php';
require_once get_template_directory() . '/inc/theme-scripts.php';
require_once get_template_directory() . '/inc/theme-functions.php';
require_once get_template_directory() . '/inc/theme-sidebar.php';
require_once get_template_directory() . '/inc/dyanamic-css.php';

if (class_exists( 'Kirki' ) ) {
	require_once get_template_directory() . '/inc/kirki_customizer.php';
}


// WooCommerce Functions
function logixpress_is_woocommerce_page() {
    // Ensure WooCommerce is active and frontend
    if ( ! class_exists( 'WooCommerce' ) || is_admin() ) {
        return false;
    }

    // Safely check WooCommerce pages
    return ( 
        function_exists('is_woocommerce') && is_woocommerce() ||
        function_exists('is_cart') && is_cart() ||
        function_exists('is_checkout') && is_checkout() ||
        function_exists('is_account_page') && is_account_page()
    );
}

function logixpress_load_woocommerce_functions() {
    if ( logixpress_is_woocommerce_page() ) {
        $file = get_template_directory() . '/inc/woocommerce-functions.php';
        if ( file_exists( $file ) ) {
            require_once $file;
        }
    }
}
add_action( 'template_redirect', 'logixpress_load_woocommerce_functions' );


/**
 * TGM Plugin Activation.
 */
if (is_admin()) {
	require_once get_template_directory() . '/inc/tgm/class-tgm-plugin-activation.php';
	require_once get_template_directory() . '/inc/tgm/tgm-config.php';	
}

// Editor style
function logixpress_theme_add_editor_styles() {
	add_editor_style( 'css/custom-editor-style.css' );
}
add_action( 'admin_init', 'logixpress_theme_add_editor_styles' );


// Optimize comment form field order
function logixpress_wpb_move_comment_field_to_bottom( $fields ) {
	if ( isset( $fields['comment'] ) ) {
		$comment_field = $fields['comment'];
		unset( $fields['comment'] );
		$fields['comment'] = $comment_field;
	}
	return $fields;
}
add_filter( 'comment_form_fields', 'logixpress_wpb_move_comment_field_to_bottom' );

add_filter( 'use_default_gallery_style', '__return_false' );

// Placeholder for comment textarea
function logixpress_comment_textarea_placeholder( $args ) {
	if ( isset( $args['comment_field'] ) ) {
		$args['comment_field'] = str_replace(
			'<textarea',
			'<textarea placeholder="' . esc_attr__( 'Comment Here', 'logixpress' ) . '"',
			$args['comment_field']
		);
	}
	return $args;
}
add_filter( 'comment_form_defaults', 'logixpress_comment_textarea_placeholder' );

// Placeholder for comment fields
function logixpress_comment_form_fields( $fields ) {
	foreach( $fields as $key => $field ) {
		if ( $key === 'author' ) {
			$fields[$key] = str_replace(
				'id="author"',
				'id="author" placeholder="' . esc_attr__( 'Name*', 'logixpress' ) . '"',
				$field
			);
		}
		if ( $key === 'email' ) {
			$fields[$key] = str_replace(
				'id="email"',
				'id="email" placeholder="' . esc_attr__( 'Email*', 'logixpress' ) . '"',
				$field
			);
		}
	}
	return $fields;
}
add_filter( 'comment_form_default_fields', 'logixpress_comment_form_fields' );

// Remove default WordPress comment cookies checkbox and make dynamic
function logixpress_remove_default_comment_cookies( $defaults ) {
	$defaults['cookies'] = ''; // Remove default checkbox
	return $defaults;
}
add_filter( 'comment_form_defaults', 'logixpress_remove_default_comment_cookies', 20 );

// Customize default comment form text
function logixpress_custom_comment_form_texts( $args ) {
    $args['title_reply'] = esc_html__( 'Leave a Reply', 'logixpress' );
    $args['comment_notes_before'] = esc_html__( 'Your email address will not be published. Required fields are marked *', 'logixpress' );
    $args['label_submit'] = esc_html__( 'Post Comment', 'logixpress' );
    return $args;
}
add_filter( 'comment_form_defaults', 'logixpress_custom_comment_form_texts', 20 );



// Add menu description
function logixpress_menu_add_description_to_menu($item_output, $item, $depth, $args) {
	if (strlen($item->description) > 0 ) {
		$item_output .= sprintf('<span class="description">%s</span>', esc_html($item->description));
	}
	return $item_output;
}
add_filter('walker_nav_menu_start_el', 'logixpress_menu_add_description_to_menu', 10, 4);

// Optional: Disable emoji support
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );


// Optional: Remove dashicons for non-logged-in users
function logixpress_dequeue_dashicons() {
	if ( ! is_user_logged_in() ) {
		wp_dequeue_style( 'dashicons' );
	}
}
add_action( 'wp_enqueue_scripts', 'logixpress_dequeue_dashicons' );