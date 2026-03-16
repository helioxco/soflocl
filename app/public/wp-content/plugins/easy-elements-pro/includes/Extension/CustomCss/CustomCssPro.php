<?php
namespace EasyElements_Elementor\Pro\Extension\CustomCss;
use EasyElements_Elementor\Pro\TraitSingleton\Singleton;
use Elementor\Controls_Manager;
use Elementor\Controls_Stack;
use Elementor\Element_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CustomCssPro {

	use Singleton;

    public static function init() {
		$tab_slug = 'extensions';
        $extensions_settings = get_option('easy_element_' . $tab_slug, [] );

        $enable_easy_custom_css = isset( $extensions_settings['enable_easy_custom_css'] ) ? $extensions_settings['enable_easy_custom_css'] : 0;
		
		add_action( 'elementor/element/parse_css', [ __CLASS__, 'easy_add_post_css' ], 10, 2 );	
        add_action( 'elementor/editor/after_enqueue_scripts', [ __CLASS__, "easy_custom_css_apply_editor_js"] );  
	}

    public static function easy_custom_css_apply_editor_js() {
        wp_enqueue_script(
            'easy-elements-pro-editor-pro-js',
            EASYELEMENTS_PRO_URL . 'includes/Extension/CustomCss/js/easy-custom-css.js',
            ['jquery', 'elementor-editor'],
            EASYELEMENTS_PRO_VER,
            true
        );
    }

	public static function easy_add_custom_css_section( Controls_Stack $element ) {

		$element->start_controls_section(
			'section_easy_custom_css',
			[
				'label' => EASY_EXTENSION_BADGE . __( 'Custom CSS', 'easy-elements-pro' ),
				'tab'   => Controls_Manager::TAB_ADVANCED,
			]
		);

		$element->add_control(
			'easy_custom_css',
			[
				'label'       => __( 'Add your own custom CSS', 'easy-elements-pro' ),
				'type'        => Controls_Manager::CODE,
				'language'    => 'css',
				'description' => sprintf(
					/* translators: 1: Link opening tag, 2: Link opening tag, 3: Link closing tag. */
					__( 'Use %1$scustom CSS%3$s to style your content or add %2$sthe "selector" prefix%3$s to target specific elements.', 'easy-elements-pro' ),
					'<a href="https://developer.mozilla.org/en-US/docs/Web/CSS" target="_blank">',
					'<a href="https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_Selectors" target="_blank">',
					'</a>'
				),
				'render_type' => 'ui',
			]
		);

		$element->end_controls_section();
	}

	public static function easy_add_post_css( $post_css, Element_Base $element ) {

		if ( $post_css instanceof \Elementor\Core\DynamicTags\Dynamic_CSS ) {
			return;
		}

		$settings = $element->get_settings();

		if ( empty( $settings['easy_custom_css'] ) ) {
			return;
		}

		$css = trim( $settings['easy_custom_css'] );
		if ( empty( $css ) ) {
			return;
		}

		$css = str_replace( 'selector', $post_css->get_element_unique_selector( $element ), $css );

		$css = sprintf( '/* Start Easy Elements Custom CSS for %s, class: %s */', $element->get_name(), $element->get_unique_selector() ) . $css . '/* End Easy Elements Custom CSS */';

		$post_css->get_stylesheet()->add_raw_css( $css );

	}
}
