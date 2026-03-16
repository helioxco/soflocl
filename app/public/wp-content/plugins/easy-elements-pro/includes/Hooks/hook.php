<?php
if ( ! defined( 'ABSPATH' ) ) exit; 

add_action( 'elementor/element/eel-heading/content_section/before_section_end', function( $element, $args ) {

    $animation_options = [
        'default'      => 'Default',
        'split-text'   => 'Split Text (Letter)',
        'split-words'  => 'Split Words',
        'split-lines'       => 'Split Line Bottom',
        'split-lines-bottom-v2'  => 'Split Line Bottom v2',
        'split-lines-left'  => 'Split Line Left v1',
        'split-lines-leftv2'  => 'Split Line Left v2',        
        'text-reveal'  => 'Text Reveal',
        'split-lines-up'    => 'Split Line Up',
        'typewriter'        => 'Typewriter',
        'text-bounce'       => 'Text Bounce',
        'text-word'       => 'Word',
        'characters'  => 'Characters',
    ];

    $element->add_control(
        'animation_type',
        [
            'label'   => esc_html__( 'Animation Type', 'easy-elements' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'default',
            'options' => $animation_options,
        ]
    );

    $element->add_control(
        'eel_parallax_title',
        [
            'label'        => __('Enable Parallax', 'easy-elements'),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'label_on'     => __('Yes', 'easy-elements'),
            'label_off'    => __('No', 'easy-elements'),
            'return_value' => 'yes',
        ]
    );

    // Direction: Left → Right / Right → Left
    $element->add_control(
        'eel_parallax_direction',
        [
            'label'     => __('Direction', 'easy-elements'),
            'type'      => \Elementor\Controls_Manager::SELECT,
            'options'   => [
                'left'  => __('Right to Left', 'easy-elements'),
                'right' => __('Left to Right', 'easy-elements'),
            ],
            'default'   => 'left',
            'condition' => [
                'eel_parallax_title' => 'yes',
            ],
        ]
    );

    // Movement percent
    $element->add_control(
        'eel_parallax_percent',
        [
            'label'     => __('Movement Percent', 'easy-elements'),
            'type'      => \Elementor\Controls_Manager::SLIDER,
            'size_units' => ['%'],
            'range'     => [
                '%' => [
                    'min' => 0,
                    'max' => 200,
                    'step'=> 1,
                ],
            ],
            'default' => [
                'unit' => '%',
                'size' => 36,
            ],
            'condition' => [
                'eel_parallax_title' => 'yes',
            ],
        ]
    );
    

}, 10, 2 );

add_action( 'elementor/element/container/section_layout/after_section_end', 'easyea_sticky_elements_func' ,10,2 );
// Section Sticky Option
function easyea_sticky_elements_func ( $element, $args ) {

    $tab_slug = 'extensions';
    $settings = get_option( 'easy_element_' . $tab_slug, [] );

    $value = isset( $settings[ "enable_sticky_elements" ] ) ? (int) $settings[ "enable_sticky_elements" ] : 0;

    if(  ( int ) $value === 1 ) {


        $element->start_controls_section(
            "id_sticky_elements_section",
            [
                'label' => EASY_EXTENSION_BADGE . __("Sticky Elements",'easy-elements-pro'),
                'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
            ]
        );

        // Sticky Enable
        $element->add_control(
            'eel_sticky',
            [
                'label'        => __('Enable Sticky', 'easy-elements-pro'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => __('Yes', 'easy-elements-pro'),
                'label_off'    => __('No'),
                'return_value' => 'yes',
                'default'      => '',
                'description'  => __('Note: If you want sticky inside a column, You need to add a container inside the column and enable sticky on that container.', 'easy-elements-pro'),
            ]
        );

        // Sticky Top Position
        $element->add_control(
            'eel_sticky_top',
            [
                'label' => __('Sticky Top Position', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 300,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 150,
                ],
                'condition' => [
                    'eel_sticky' => 'yes',
                ],
            ]
        );

        $element->end_controls_section();
    }
}



// Image Scrolling Option
add_action('elementor/element/image/section_image/before_section_end', function($element, $args) {
   
    $tab_slug = 'extensions';
    $extensions_settings = get_option('easy_element_' . $tab_slug, [] );

    $enable_image_3d_effect = isset( $extensions_settings['enable_image_3d_effect'] ) 
        ? (int) $extensions_settings['enable_image_3d_effect'] 
        : 0;
    $enable_vertical_scroll_trigger = isset( $extensions_settings['enable_vertical_scroll_trigger'] ) 
        ? (int) $extensions_settings['enable_vertical_scroll_trigger'] 
        : 0;
    if ( $enable_vertical_scroll_trigger === 1 ) {
        $element->add_control(
            'enable_img_scrolling',
            [
                'label' => esc_html__('Enable Image Scrolling', 'easy-elements'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'easy-elements'),
                'label_off' => esc_html__('No', 'easy-elements'),
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );
        $element->add_responsive_control(
            'scrolling_vertical_posi',
            [
                'label' => esc_html__('Scrolling Vertical Position', 'easy-elements'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ '%', 'px' ],
                'range'      => [
                    'px' => [ 'min' => -1000, 'max' => 1000 ],
                    '%'  => [ 'min' => -100, 'max' => 100 ],
                ],
                'default'    => [
                    'unit' => '%',
                    'size' => 20,
                ],
                'condition'  => [
                    'enable_img_scrolling' => 'yes',
                ],
            ]
        );
    }
    
    if ( $enable_image_3d_effect === 1 ) {
        $element->add_control(
            'enable_flip_scrolling',
            [
                'label' => esc_html__('Enable Flip Scrolling', 'easy-elements'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'easy-elements'),
                'label_off' => esc_html__('No', 'easy-elements'),
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        $element->add_control(
            'flip_rotate_x',
            [
                'label' => __('Flip Rotate X (deg)', 'easy-elements'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'deg' => ['min'=>0,'max'=>90],
                ],
                'default' => ['unit'=>'deg','size'=>30],
                'condition' => ['enable_flip_scrolling'=>'yes'],
            ]
        );
    }

},10, 2);


function easyel_scroll_trigger( $element, $args ) {

    if ( function_exists( 'easy_element_is_enabled' ) && ! easy_element_is_enabled( 'enable_scroll_trigger' ) ) {
        return;
    }

}

// Rendering 
add_action('elementor/frontend/before_render', function( $element ) {
    $settings = $element->get_settings_for_display();
    if ( 'container' === $element->get_name() ) {
        if ( ! empty( $settings['eel_sticky'] ) && $settings['eel_sticky'] === 'yes' ) {
            
            $top = $element->get_settings('eel_sticky_top')['size'] ?? 150;
            $unit = $element->get_settings('eel_sticky_top')['unit'] ?? 'px';
            $element->add_render_attribute('_wrapper', 'class', 'eel-sticky-section');
            $element->add_render_attribute('_wrapper', 'style', 'position: sticky; top: ' . $top . $unit . ';');
        }

    }

    if ( 'eel-heading' === $element->get_name() ) {
        if ( ! empty( $settings['eel_parallax_title'] ) && $settings['eel_parallax_title'] === 'yes' ) {
            $element->add_render_attribute( '_wrapper', 'class', 'eel-hr-scroll-text' );
            $element->add_render_attribute( '_wrapper', 'data-parallax-direction', $settings['eel_parallax_direction'] );
            $element->add_render_attribute( '_wrapper', 'data-parallax-percent', $settings['eel_parallax_percent']['size'] );
        }
    }

    // Image Scrolling Option Rendering
    if ( 'image' === $element->get_name() ) {
        $settings = $element->get_settings_for_display();
        if ( ! empty( $settings['enable_img_scrolling'] ) && $settings['enable_img_scrolling'] === 'yes' ) {
            $scroll_val = ! empty( $settings['scrolling_vertical_posi']['size'] )
                ? $settings['scrolling_vertical_posi']['size'] . $settings['scrolling_vertical_posi']['unit']
                : '20%';
                
            $element->add_render_attribute( '_wrapper', 'class', 'eel-vertical-scroll-img');
            $element->add_render_attribute( '_wrapper', 'data-scroll-y', $scroll_val );
        }

        if ( ! empty($settings['enable_flip_scrolling']) && $settings['enable_flip_scrolling'] === 'yes' ) {
            $rotateX = ! empty($settings['flip_rotate_x']['size']) ? $settings['flip_rotate_x']['size'] : 30;
            $element->add_render_attribute('_wrapper', 'class', 'eel-flip-img-scroll', true);
            $element->add_render_attribute('_wrapper', 'data-flip-rotate-x', esc_attr($rotateX), true);
        }
    }
}, 10);
