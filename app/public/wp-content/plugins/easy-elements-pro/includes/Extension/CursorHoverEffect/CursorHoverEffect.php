<?php
namespace EasyElements_Elementor\Pro\Extension\CursorHoverEffect;
use EasyElements_Elementor\Pro\TraitSingleton\Singleton;
use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

class CursorHoverEffect {

	use Singleton;

	public function __construct() {

		add_action('init', [$this, 'easyel_cursor_hover_init']);
	}

	public function easyel_cursor_hover_init() {

		if ( function_exists( 'easy_element_is_enabled' ) && ! easy_element_is_enabled( 'enable_cursor_hover_effect' ) ) {
			return;
		}

		add_action( 'elementor/element/common/_section_style/after_section_end', [ $this, 'register_section' ], -1, 2 );
		add_action( 'elementor/element/section/section_advanced/after_section_end', [ $this, 'register_section' ], -1, 2 );
        add_action( 'elementor/frontend/section/before_render', array( $this, 'easy_cursor_before_render' ) );
		add_action( 'elementor/frontend/column/before_render', array( $this, 'easy_cursor_before_render' ) );
		add_action( 'elementor/widget/before_render_content', array( $this, 'easy_cursor_before_render' ), 10, 1 );

        add_action( 'elementor/section/print_template', [ $this, 'easy_print_template' ], 10, 2 );
		add_action( 'elementor/column/print_template', [ $this, 'easy_print_template' ], 10, 2 );
		add_action( 'elementor/widget/print_template', [ $this, 'easy_print_template' ], 10, 2 );

		add_action( 'elementor/element/container/section_layout/after_section_end', [ $this, 'register_section' ], -1, 2 );

        add_action( 'elementor/container/print_template', array( $this, 'easy_print_template' ), 10, 2 );
		add_action( 'elementor/frontend/container/before_render', array( $this, 'easy_cursor_before_render' ) );

	}

	public function register_section( $element, $args ) {
		$element->start_controls_section(
			'easy_cursor_effects_sections',
			[
				'label' => EASY_EXTENSION_BADGE. __( 'Cursor Hover Effect', 'easy-elements' ),
				'tab'   => Controls_Manager::TAB_ADVANCED,
			]
		);

		$element->add_control(
			'eel_hover_cursor_enabled',
			[
				'label'        => __( 'Enable Hover Cursor', 'easy-elements' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'easy-elements' ),
				'label_off'    => __( 'No', 'easy-elements' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'prefix_class' => 'eel-mouse-hover-preview-', 
			]
		);

		$element->add_control(
			'eel_hover_cursor_text',
			[
				'label'     => __( 'Hover Text', 'easy-elements' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'View Details', 'easy-elements' ),
				'condition' => [ 'eel_hover_cursor_enabled' => 'yes' ],
			]
		);

		$element->add_control(
			'eel_hover_cursor_bg_color',
			[
				'label'     => __( 'Background Color', 'easy-elements' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'condition' => [ 'eel_hover_cursor_enabled' => 'yes' ],
			]
		);

		$element->add_control(
			'eel_hover_cursor_text_color',
			[
				'label'     => __( 'Text Color', 'easy-elements' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#121212',
				'condition' => [ 'eel_hover_cursor_enabled' => 'yes' ],
			]
		);

		$element->add_control(
			'eel_hover_cursor_width',
			[
				'label'       => __( 'Width', 'easy-elements' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px', '%' ],
				'range'       => [
					'px' => [
						'min' => 10,
						'max' => 500,
					],
					'%' => [
						'min' => 1,
						'max' => 100,
					],
				],
				'condition'   => [ 'eel_hover_cursor_enabled' => 'yes' ],
			]
		);

		$element->add_control(
			'eel_hover_cursor_height',
			[
				'label'       => __( 'Height', 'easy-elements' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px', '%' ],
				'range'       => [
					'px' => [
						'min' => 10,
						'max' => 500,
					],
					'%' => [
						'min' => 1,
						'max' => 100,
					],
				],
				'condition'   => [ 'eel_hover_cursor_enabled' => 'yes' ],
			]
		);

		$element->add_control(
			'eel_hover_cursor_border_radius',
			[
				'label'       => __( 'Border Radius', 'easy-elements' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px', '%' ],
				'range'       => [
					'px' => [
						'min' => 0,
						'max' => 500,
					],
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'condition'   => [ 'eel_hover_cursor_enabled' => 'yes' ],
			]
		);


		$element->end_controls_section();
	}

    /**
	 * Live Preview for Elementor Editor
	 */
	public function easy_print_template( $template, $element ) {
        if ( ! $template ) {
			return $template;
		}

        $before_template = $template;
        ob_start();

        ?>
        <#
            var isEnabled = ( 'yes' === settings.eel_hover_cursor_enabled ) ? true : false;

            if ( isEnabled ) {
                var hoverText = settings.eel_hover_cursor_text || 'View Details',
                    bgColor   = settings.eel_hover_cursor_bg_color || '#ffffff',
                    cursorWidth  = settings.eel_hover_cursor_width  ? settings.eel_hover_cursor_width.size + settings.eel_hover_cursor_width.unit : '120px',
					cursorHeight = settings.eel_hover_cursor_height ? settings.eel_hover_cursor_height.size + settings.eel_hover_cursor_height.unit : '120px',
					borderRadius = settings.eel_hover_cursor_border_radius ? settings.eel_hover_cursor_border_radius.size + settings.eel_hover_cursor_border_radius.unit : '100%';
                    textColor = settings.eel_hover_cursor_text_color || '#121212';

                view.addRenderAttribute( 'hover_cursor_data', {
                    'class': 'easyel-mouse-hover-preview-wrapper eel-mouse-hover-preview-yes ' + view.container.type,
                    'data-hover-text': hoverText,
                    'data-hover-bg': bgColor,
                    'data-hover-color': textColor,
                    'data-cursor-width': cursorWidth,
                    'data-cursor-height': cursorHeight,
                    'data-cursor-borderradius': borderRadius,

                } );
        #>
            <div {{{ view.getRenderAttributeString( 'hover_cursor_data' ) }}}></div>
        <#
            } 
        #>
        <?php

        $hover_content = ob_get_clean();
        $template = $hover_content . $before_template;

        return $template;
    }

	public function easy_cursor_before_render( $element ) {
		$settings = $element->get_settings_for_display();

		if ( ! empty( $settings['eel_hover_cursor_enabled'] ) && $settings['eel_hover_cursor_enabled'] === 'yes' ) {

			$hover_text = ! empty( $settings['eel_hover_cursor_text'] ) ? esc_attr( $settings['eel_hover_cursor_text'] ) : 'View Details';
			$bg_color   = ! empty( $settings['eel_hover_cursor_bg_color'] ) ? esc_attr( $settings['eel_hover_cursor_bg_color'] ) : '#ffffff';
			$text_color = ! empty( $settings['eel_hover_cursor_text_color'] ) ? esc_attr( $settings['eel_hover_cursor_text_color'] ) : '#121212';

			$cursor_width = ! empty( $settings['eel_hover_cursor_width']['size'] )
				? esc_attr( $settings['eel_hover_cursor_width']['size'] . $settings['eel_hover_cursor_width']['unit'] )
				: '120px';

			$cursor_height = ! empty( $settings['eel_hover_cursor_height']['size'] )
				? esc_attr( $settings['eel_hover_cursor_height']['size'] . $settings['eel_hover_cursor_height']['unit'] )
				: '120px';

			$border_radius = ! empty( $settings['eel_hover_cursor_border_radius']['size'] )
				? esc_attr( $settings['eel_hover_cursor_border_radius']['size'] . $settings['eel_hover_cursor_border_radius']['unit'] )
				: '100%';

			$element->add_render_attribute( '_wrapper', 'class', 'eel-mouse-hover-preview-yes' );
			$element->add_render_attribute( '_wrapper', 'data-hover-text', $hover_text );
			$element->add_render_attribute( '_wrapper', 'data-hover-bg', $bg_color );
			$element->add_render_attribute( '_wrapper', 'data-hover-color', $text_color );
			$element->add_render_attribute( '_wrapper', 'data-cursor-width', $cursor_width );
			$element->add_render_attribute( '_wrapper', 'data-cursor-height', $cursor_height );
			$element->add_render_attribute( '_wrapper', 'data-cursor-borderradius', $border_radius );
			
		}
	}

}