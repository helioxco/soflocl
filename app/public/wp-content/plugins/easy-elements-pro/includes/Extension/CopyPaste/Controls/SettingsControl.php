<?php
namespace EasyElements_Elementor\Pro\Extension\CopyPaste\Controls;
if ( ! defined( 'ABSPATH' ) ) exit;

class SettingsControl {

	public static function register_controls( $element ) {
		
		$element->add_control(
			'easy_enable_copy_paste',
			[
				'label'        => __( 'Enable Live Copy', 'easy-elements-pro' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => __( 'On', 'easy-elements-pro' ),
				'label_off'    => __( 'Off', 'easy-elements-pro' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'prefix_class'  => 'easy-live-copy-enabled-',
                'render_type'   => 'template'
			]
		);

	}
}