<?php
namespace EasyElements_Elementor\Pro\Extension\BackgroundParallax;
use EasyElements_Elementor\Pro\TraitSingleton\Singleton;
use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

class BackgroundParallax {

   
    use Singleton;

    public function __construct() {
        add_action( 'init', [ $this, 'easyel_parallax_init' ] );
    }

    public function easyel_parallax_init() {
        if ( function_exists( 'easy_element_is_enabled' ) && ! easy_element_is_enabled( 'enable_parallax_image' ) ) {
            return;
        }

        // Section / Container / Column controls
        add_action( 'elementor/element/container/section_background/after_section_end', [ $this, 'bg_parallax_register_section' ], -1 );
        add_action( 'elementor/element/container/easy_background_parallax_sections/before_section_end', [ $this, 'register_controls' ], 10, 2 );
        add_action( 'elementor/element/section/section_background/after_section_end', [ $this, 'bg_parallax_register_section' ], -1 );
        add_action( 'elementor/element/section/easy_background_parallax_sections/before_section_end', [ $this, 'register_controls' ], 10, 2 );

        add_filter( 'elementor/section/print_template', [ $this, 'easy_print_template' ], 10, 2 );
        add_filter( 'elementor/container/print_template', [ $this, 'easy_print_template' ], 10, 2 );
        add_filter( 'elementor/column/print_template', [ $this, 'easy_print_template' ], 10, 2 );
       
        add_action( 'elementor/frontend/section/before_render', [ $this, 'easy_parallax_before_render' ] );
        add_action( 'elementor/frontend/container/before_render', [ $this, 'easy_parallax_before_render' ] );
        add_action( 'elementor/frontend/column/before_render', [ $this, 'easy_parallax_before_render' ] );

        // Print template
     
        add_filter( 'elementor/widget/print_template', [ $this, 'easy_print_template' ], 10, 2 );
    }

    public function bg_parallax_register_section( $element ) {
        $element->start_controls_section(
            'easy_background_parallax_sections',
            [
                'label' => EASY_EXTENSION_BADGE . __( 'Background Parallax Move', 'easy-elements-pro' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $element->end_controls_section();
    }

    public function register_controls( $element, $args ) {
        $element->add_control(
            'eel_parallax',
            [
                'label'        => __('Enable Parallax Move', 'easy-elements-pro'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __('Yes', 'easy-elements-pro'),
                'label_off'    => __('No'),
                'return_value' => 'yes',
                'default'      => 'no',
                'frontend_available' => true,
                'prefix_class' => 'eel-parallax-bg-',
            ]
        );

        $element->add_control(
            'eel_parallax_size',
            [
                'label' => __('Background Size', 'easy-elements-pro'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['%', 'px'],
                'range' => [
                    'px' => ['min' => 100,'max' => 300],
                    '%' => ['min' => 100,'max' => 300],
                ],
                'default' => ['unit' => '%','size' => 160],
                'condition' => ['eel_parallax' => 'yes'],
                'frontend_available' => true,
            ]
        );
    }

    public function easy_print_template( $template, $element ) {
        if ( ! $template ) {
            return $template;
        }

        $before_template = $template;
        ob_start();
        ?>
        <#
            // Background Parallax
            var parallaxSize = settings.eel_parallax_size ? settings.eel_parallax_size.size + (settings.eel_parallax_size.unit || '%') : '180%';
            if ( settings.eel_parallax === 'yes' ) {
                view.addRenderAttribute('background_parallax_data', {
                    'class': 'eel-parallax-bg-yes',
                    'data-parallax-size': parallaxSize
                });
        #>
            <div {{{ view.getRenderAttributeString('background_parallax_data') }}}></div>
        <#
            }
        #>
        <?php

        $parallax_content = ob_get_clean();
        return $parallax_content . $before_template;
    }


    public function easy_parallax_before_render( $element ) {
        $settings = $element->get_settings_for_display();

        if ( ! empty( $settings['eel_parallax'] ) && $settings['eel_parallax'] === 'yes' ) {
            $size = '180%';
            if ( ! empty( $settings['eel_parallax_size']['size'] ) ) {
                $unit = ! empty( $settings['eel_parallax_size']['unit'] ) ? $settings['eel_parallax_size']['unit'] : '%';
                $size = $settings['eel_parallax_size']['size'] . $unit;
            }

            // Add class
            $element->add_render_attribute( '_wrapper', 'class', 'eel-parallax-bg-yes' );
            // Add data attribute
            $element->add_render_attribute( '_wrapper', 'data-parallax-size', esc_attr( $size ) );
        }
    }

   
}