<?php
function logixpress_scripts() {
	wp_enqueue_style( 'logixpress-plugins', get_template_directory_uri() .'/assets/css/plugins.css' );
	wp_enqueue_style( 'logixpress-theme-check', get_template_directory_uri() .'/assets/scss/theme.css' );
	wp_enqueue_style( 'logixpress-responsive', get_template_directory_uri() .'/assets/css/responsive.css' );
	wp_enqueue_style( 'logixpress-style', get_stylesheet_uri() );
	wp_enqueue_script('logixpress-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), wp_get_theme()->get( 'Version' ), true);	
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}

add_action( 'wp_enqueue_scripts', 'logixpress_scripts' );

add_action( 'admin_enqueue_scripts', 'logixpress_load_admin_styles' );
function logixpress_load_admin_styles($screen) {
	wp_enqueue_style( 'logixpress-admin-style', get_template_directory_uri() . '/assets/css/admin-style.css', true, '1.0.0' );
	wp_enqueue_script( 'logixpress-admin-script', get_template_directory_uri() . '/assets/js/admin-script.js', array('jquery'), '1.0.0', true );
} 
