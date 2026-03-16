<?php
namespace EasyElements_Elementor\Pro\Extension\MouseMove;
use EasyElements_Elementor\Pro\TraitSingleton\Singleton;
use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

class MouseMoveParallax {

	use Singleton;

	public function __construct() {

		add_action('init', [$this, 'easyel_mouse_move_init']);

	}

	public function easyel_mouse_move_init() {

		if ( function_exists( 'easy_element_is_enabled' ) && ! easy_element_is_enabled( 'enable_cursor_move_effect' ) ) {
            return;
        }

		add_action( 'elementor/element/section/section_advanced/after_section_end', [ $this, 'register_section' ], -1, 2 );

        add_action( 'elementor/frontend/section/before_render', array( $this, 'easy_cursor_before_render' ) );
		add_action( 'elementor/frontend/column/before_render', array( $this, 'easy_cursor_before_render' ) );
        add_action( 'elementor/section/print_template', [ $this, 'easy_print_template' ], 10, 2 );
		add_action( 'elementor/column/print_template', [ $this, 'easy_print_template' ], 10, 2 );
		add_action( 'elementor/widget/print_template', [ $this, 'easy_print_template' ], 10, 2 );

		add_action( 'elementor/element/container/section_layout/after_section_end', [ $this, 'register_section' ], -1, 2 );
        add_action( 'elementor/container/print_template', array( $this, 'easy_print_template' ), 10, 2 );
		add_action( 'elementor/frontend/container/before_render', array( $this, 'easy_cursor_before_render' ) );
	}

	public function register_section( $element, $args ) {
		$element->start_controls_section(
			'easy_cursor_move_effects_sections',
			[
				'label' => EASY_EXTENSION_BADGE. __( 'Cursor Move Effect', 'easy-elements' ),
				'tab'   => Controls_Manager::TAB_ADVANCED,
			]
		);

		$element->add_control(
            'eel_mouse_parallax_enable',
            [
                'label'        => __('Enable Mouse Move Parallax', 'easy-elements-pro'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => __('Yes', 'easy-elements-pro'),
                'label_off'    => __('No', 'easy-elements-pro'),
                'return_value' => 'yes',
                'default'      => 'no',
                'prefix_class' => 'eel-mouse-move-paralax-', 
				'render_type' => 'template',
            ]
        );

        $element->add_control(
            'eel_mouse_parallax_strength',
            [
                'label'     => __('Movement Strength', 'easy-elements-pro'),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'default'   => [
                    'size' => 100,
                    'unit' => 'px',
                ],
                'range'     => [
                    'px' => ['min' => 10, 'max' => 300],
                ],
                'condition' => ['eel_mouse_parallax_enable' => 'yes'],
            ]
        );

        $element->add_control(
            'eel_mouse_parallax_depth',
            [
                'label'     => __('Image Depth Variation', 'easy-elements-pro'),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'default'   => [
                    'size' => 0.15,
                    'unit' => '',
                ],
                'range'     => [
                    '' => ['min' => 0.05, 'max' => 0.5, 'step' => 0.05],
                ],
                'condition' => ['eel_mouse_parallax_enable' => 'yes'],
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
			var hasParallax = ( 'yes' === settings.eel_mouse_parallax_enable ) ? true : false;

			if ( hasParallax ) {
				var strength = settings.eel_mouse_parallax_strength ? settings.eel_mouse_parallax_strength.size : 100,
					depth    = settings.eel_mouse_parallax_depth ? settings.eel_mouse_parallax_depth.size : 0.15;

				view.addRenderAttribute('parallax_data', {
					'class': 'easyel-mouse-move-parallax-wrapper eel-mouse-move-paralax-yes ' + view.container.type,
					'data-parallax-strength': strength,
					'data-parallax-depth': depth
				});
		#>

			<div {{{ view.getRenderAttributeString('parallax_data') }}}></div>

		<#
			}
		#>
		<?php

		$parallax_content = ob_get_clean();
		$template = $parallax_content . $before_template;

		return $template;
	}

    public function easy_cursor_before_render( $element ) {
		$settings = $element->get_settings_for_display();

		if ( ! empty( $settings['eel_mouse_parallax_enable'] ) && $settings['eel_mouse_parallax_enable'] === 'yes' ) {
			$strength = ! empty( $settings['eel_mouse_parallax_strength']['size'] ) ? $settings['eel_mouse_parallax_strength']['size'] : 100;
			$depth    = ! empty( $settings['eel_mouse_parallax_depth']['size'] ) ? $settings['eel_mouse_parallax_depth']['size'] : 0.15;

			$element->add_render_attribute( '_wrapper', 'class', 'eel-mouse-move-paralax-yes ' );
			$element->add_render_attribute( '_wrapper', [
				'data-parallax-strength' => esc_attr( $strength ),
				'data-parallax-depth'    => esc_attr( $depth ),
			] );
		}

	}
}