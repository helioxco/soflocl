<?php
namespace EasyElements_Elementor\Pro\Extension\ScrollTrigger;
use EasyElements_Elementor\Pro\TraitSingleton\Singleton;
use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

class ScrollTriggerEffect {

    use Singleton;
	public function __construct() {

        add_action('init', [$this, 'scroll_trigger_init']);

	}

    public function scroll_trigger_init() {
        if ( function_exists( 'easy_element_is_enabled' ) && ! easy_element_is_enabled( 'enable_scroll_trigger' ) ) {
            return;
        }

		add_action( 'elementor/element/section/section_advanced/after_section_end', [ $this, 'scrolltrigger_register_section' ], -1, 2 );

        add_action( 'elementor/frontend/section/before_render', array( $this, 'easy_scrolltrigger_before_render' ) );
		add_action( 'elementor/frontend/column/before_render', array( $this, 'easy_scrolltrigger_before_render' ) );
        add_action( 'elementor/section/print_template', [ $this, 'easy_scrolltrigger_print_template' ], 10, 2 );
		add_action( 'elementor/column/print_template', [ $this, 'easy_scrolltrigger_print_template' ], 10, 2 );
		add_action( 'elementor/widget/print_template', [ $this, 'easy_scrolltrigger_print_template' ], 10, 2 );

		add_action( 'elementor/element/container/section_layout/after_section_end', [ $this, 'scrolltrigger_register_section' ], -1, 2 );
        add_action( 'elementor/container/print_template', array( $this, 'easy_scrolltrigger_print_template' ), 10, 2 );
		add_action( 'elementor/frontend/container/before_render', array( $this, 'easy_scrolltrigger_before_render' ) );
    }

	public function scrolltrigger_register_section( $element, $args ) {
		$element->start_controls_section(
			'easy_scrolltrigger_sections',
			[
				'label' => EASY_EXTENSION_BADGE. __( 'ScrollTrigger', 'easy-elements' ),
				'tab'   => Controls_Manager::TAB_ADVANCED,
			]
		);

        $element->add_control(
            'eel_scroll_zoom_type',
            [
                'label'   => __('Zoom Type', 'easy-elements-pro'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    ''         => __('None', 'easy-elements-pro'),
                    'in'       => __('Zoom In (Big → Small)', 'easy-elements-pro'),
                    'out'      => __('Zoom Out (Small → Big)', 'easy-elements-pro'),
                ],
                'default' => '',
                'prefix_class' => 'eel-scroll-zoom-type-',
                'render_type' => 'template',
            ]
        );

        $element->add_control(
            'eel_scroll_zoom_width',
            [
                'label'       => __('Target Width (%)', 'easy-elements-pro'),
                'type'        => \Elementor\Controls_Manager::NUMBER,
                'default'     => 90,            
                'step'        => 1,
                'condition'   => [
                    'eel_scroll_zoom_type!' => '',
                ],
            ]
        );

        $element->add_control(
            'eel_scroll_zoom_start',
            [
                'label'       => __('Scroll Start (e.g. top 80%)', 'easy-elements-pro'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'top 80%',
                'condition'   => [
                    'eel_scroll_zoom_type!' => '',
                ],
            ]
        );

        $element->add_control(
            'eel_scroll_zoom_end',
            [
                'label'       => __('Scroll End (e.g. top 30%)', 'easy-elements-pro'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'top 30%',
                'condition'   => [
                    'eel_scroll_zoom_type!' => '',
                ],
            ]
        );

		$element->end_controls_section();
	}

    /**
	 * Live Preview for Elementor Editor
	 */

    public function easy_scrolltrigger_print_template( $template, $element ) {
        if ( ! $template ) {
            return $template;
        }

        $before_template = $template;
        ob_start();
        ?>
        <#
            var zoomType  = settings.eel_scroll_zoom_type || '',
                zoomWidth = settings.eel_scroll_zoom_width || 90,
                zoomStart = settings.eel_scroll_zoom_start || 'top 80%',
                zoomEnd   = settings.eel_scroll_zoom_end || 'top 30%';

            if ( zoomType !== '' ) {
               
                var wrapperClass = 'easyel-scrolltrigger-wrapper ';
                wrapperClass += view.container.type + ' ';
                if ( zoomType === 'in' ) {
                    wrapperClass += 'eel-scroll-zoom-type-in ';
                } else if ( zoomType === 'out' ) {
                    wrapperClass += 'eel-scroll-zoom-type-out ';
                }

                view.addRenderAttribute( 'scrolltrigger_data', {
                    'class': wrapperClass.trim(),
                    'data-zoom-type': zoomType,
                    'data-zoom-width': zoomWidth,
                    'data-zoom-start': zoomStart,
                    'data-zoom-end': zoomEnd
                });
        #>
            <div {{{ view.getRenderAttributeString( 'scrolltrigger_data' ) }}}></div>
        <#
            }
        #>
        <?php

        $scrolltrigger_content = ob_get_clean();
        $template = $scrolltrigger_content . $before_template;

        return $template;
    }


    public function easy_scrolltrigger_before_render( $element ) {

		$settings = $element->get_settings_for_display();

        if ( ! empty( $settings['eel_scroll_zoom_type'] ) ) {
            $zoom_type  = $settings['eel_scroll_zoom_type'];
            $zoom_width = ! empty( $settings['eel_scroll_zoom_width'] ) ? intval( $settings['eel_scroll_zoom_width'] ) : 90;
            $zoom_start = ! empty( $settings['eel_scroll_zoom_start'] ) ? $settings['eel_scroll_zoom_start'] : 'top 80%';
            $zoom_end   = ! empty( $settings['eel_scroll_zoom_end'] ) ? $settings['eel_scroll_zoom_end'] : 'top 30%';

            if ( $zoom_type === 'in' ) {
                $element->add_render_attribute( '_wrapper', 'class', 'eel-scroll-zoom-type-in' );
            } elseif ( $zoom_type === 'out' ) {
                $element->add_render_attribute( '_wrapper', 'class', 'eel-scroll-zoom-type-out' );
            }

            $element->add_render_attribute( '_wrapper', [
                'data-zoom-type'  => esc_attr( $zoom_type ),
                'data-zoom-width' => esc_attr( $zoom_width ),
                'data-zoom-start' => esc_attr( $zoom_start ),
                'data-zoom-end'   => esc_attr( $zoom_end ),
            ] );
        }

	}
}