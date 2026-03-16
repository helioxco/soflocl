<?php
class ReacTheme_Project_Tracking{	

	public function __construct() {
		add_action( 'init', array( $this, 'eel_tracking_register_post_type' ) );	
	}

	// Register Tracking Post Type
	function eel_tracking_register_post_type() {
		$labels = array(
			'name'               => esc_html__( 'Tracking', 'rsaddons'),
			'singular_name'      => esc_html__( 'Tracking', 'rsaddons'),
			'add_new'            => esc_html_x( 'Add New Tracking', 'rsaddons'),
			'add_new_item'       => esc_html__( 'Add New Tracking', 'rsaddons'),
			'edit_item'          => esc_html__( 'Edit Tracking', 'rsaddons'),
			'new_item'           => esc_html__( 'New Tracking', 'rsaddons'),
			'all_items'          => esc_html__( 'All Tracking', 'rsaddons'),
			'view_item'          => esc_html__( 'View Tracking', 'rsaddons'),
			'search_items'       => esc_html__( 'Search Tracking', 'rsaddons'),
			'not_found'          => esc_html__( 'No Tracking found', 'rsaddons'),
			'not_found_in_trash' => esc_html__( 'No Tracking found in Trash', 'rsaddons'),
			'parent_item_colon'  => esc_html__( 'Parent Tracking:', 'rsaddons'),
			'menu_name'          => esc_html__( 'Tracking', 'rsaddons'),
		);
		global $gadgetfix_option;
	   	$tracking_slug = (!empty($gadgetfix_option['tracking_slug']))? $gadgetfix_option['tracking_slug'] :'eel-tracking';
		$args = array(
			'labels'             => $labels,
			'public'             => true,	
			'show_in_menu'       => true,
			'show_in_admin_bar'  => true,
			'can_export'         => true,
			'has_archive'        => false,
			'hierarchical'       => false,
			'menu_position'      => 20,		
			'rewrite' 			 => array('slug' => $tracking_slug,'with_front' => false),
			'menu_icon'          => plugins_url( 'img/icon.png', __FILE__ ),
			'supports'           => array( 'title'),		
		);
		register_post_type( 'eel-tracking', $args );
	}
}
new ReacTheme_Project_Tracking();