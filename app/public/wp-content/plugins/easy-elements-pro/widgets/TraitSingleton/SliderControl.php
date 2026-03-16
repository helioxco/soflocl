<?php 
namespace EasyElements_Elementor\Pro\Widgets\TraitSingleton;
use Elementor\Controls_Manager;

trait SliderControl {
    public function register_common_slider_controls( $section_id = 'easy_slider_section' ) {
        $this->start_controls_section(
             $section_id,
             [
                'label' => esc_html__( 'Settings', 'easy-elements-pro' ),
                'tab' => Controls_Manager::TAB_CONTENT,
             ]
        );

        $this->add_control(
             'loop',
             [
                 'label' => esc_html__( 'Loop', 'easy-elements-pro' ),
                 'type' => \Elementor\Controls_Manager::SWITCHER,
                 'label_on' => esc_html__( 'Yes', 'easy-elements-pro' ),
                 'label_off' => esc_html__( 'No', 'easy-elements-pro' ),
                 'return_value' => 'yes',
                 'default' => 'yes',
             ]
         );

        $this->add_control(
        'autoplay',
        [
            'label' => esc_html__('Autoplay', 'easy-elements-pro'),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'label_on' => esc_html__('On', 'easy-elements-pro'),
            'label_off' => esc_html__('Off', 'easy-elements-pro'),
            'return_value' => 'yes',
            'default' => 'yes',
        ]
         );

         $this->add_control(
           'autoplay_delay',
           [
               'label' => esc_html__('Autoplay Delay (ms)', 'easy-elements-pro'),
               'type' => \Elementor\Controls_Manager::NUMBER,
               'default' => 3000,
           ]
         );

         // Speed
        $this->add_control(
             'speed',
             [
                 'label' => esc_html__('Speed (ms)', 'easy-elements-pro'),
                 'type' => Controls_Manager::NUMBER,
                 'default' => 900,
             ]
        );

        $this->add_control(
           'space_between',
           [
               'label' => esc_html__('Space Between (px)', 'easy-elements-pro'),
               'type' => \Elementor\Controls_Manager::NUMBER,
               'default' => 0,
           ]
        );

        $this->add_control(
            'effect',
            [
                'label' => esc_html__('Transition Effect', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'slide',
                'options' => [
                    'slide' => esc_html__('Slide', 'easy-elements-pro'),
                    'fade' => esc_html__('Fade', 'easy-elements-pro'),
                    'cube' => esc_html__('Cube', 'easy-elements-pro'),
                    'coverflow' => esc_html__('Coverflow', 'easy-elements-pro'),
                    'flip' => esc_html__('Flip', 'easy-elements-pro'),
                    'cards' => esc_html__('Cards', 'easy-elements-pro'),
                    'creative'      => esc_html__('Creative', 'easy-elements-pro'),
                    'kenburns' => esc_html__('Ken Burns', 'easy-elements-pro'),
                ],
            ]
        );        

        $this->add_control(
            'creative_style',
            [
                'label' => esc_html__('Creative Animation Style', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'default',
                'options' => [
                    'default' => esc_html__('Default (Slide Push)', 'easy-elements-pro'),
                    'zoom'    => esc_html__('Zoom In & Scale', 'easy-elements-pro'),
                ],
                'condition' => [
                    'effect' => 'creative',
                ],
            ]
        );

        $this->add_control(
            'cube_effect_shadow',
            [
                'label' => esc_html__('Cube Shadow', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'easy-elements-pro'),
                'label_off' => esc_html__('No', 'easy-elements-pro'),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => [
                    'effect' => 'cube',
                ],
            ]
        );

        $this->add_control(
            'kenburns_direction',
            [
                'label' => esc_html__('Direction', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'in',
                'options' => [
                    'in' => esc_html__('In', 'easy-elements-pro'),
                    'out' => esc_html__('Out', 'easy-elements-pro'),
                ],
                'condition' => [
                    'effect' => 'kenburns',
                ],
            ]
        );

        $this->add_control(
            'coverflow_rotate',
            [
                'label' => esc_html__('Coverflow Rotate', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'deg' ],
                'range' => [
                    'deg' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'deg',
                    'size' => 50,
                ],
                'condition' => [
                    'effect' => 'coverflow',
                ],
            ]
        );

        $this->add_control(
            'coverflow_stretch',
            [
                'label' => esc_html__('Coverflow Stretch', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 0,
                ],
                'condition' => [
                    'effect' => 'coverflow',
                ],
            ]
        );

        $this->add_control(
            'pagination',
            [
                'label' => esc_html__('Pagination', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'none',
                'options' => [
                    'none' => esc_html__('None', 'easy-elements-pro'),
                    'bullets' => esc_html__('Bullets', 'easy-elements-pro'),
                    'fraction' => esc_html__('Fraction', 'easy-elements-pro'),
                ],
            ]
        );

        $this->add_control(
            'number_mode_enable',
            [
                'label' => esc_html__('Number Mode', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'easy-elements-pro'),
                'label_off' => esc_html__('No', 'easy-elements-pro'),
                'return_value' => 'yes',
                'default' => '',
                'condition' => [
                    'pagination' => ['bullets']
                ],
            ]
        ); 

        $this->add_control(
            'navigation',
            [
                'label' => esc_html__('Navigation Arrows', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Show', 'easy-elements-pro'),
                'label_off' => esc_html__('Hide', 'easy-elements-pro'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );
        
        $this->end_controls_section();

        $this->start_controls_section(
            $section_id . '_pagination',
            [
                'label' => esc_html__( 'Pagination', 'easy-elements-pro' ),
                'tab' => Controls_Manager::TAB_CONTENT,
                'condition' => [
                    'pagination' => ['bullets', 'fraction'],
                    'number_mode_enable' => '',
                ],
            ]
        );

        $this->add_responsive_control(
            'pagination_top_spacing',
             [
                 'label' => esc_html__( 'Top Spacing', 'easy-elements-pro' ),
                 'type' => \Elementor\Controls_Manager::SLIDER,
                 'size_units' => [ '%', 'px', 'em', 'rem', 'custom' ],
                 'range' => [
                    'px' => [
                         'min' => 0,
                         'max' => 1000,
                         'step' => 1,
                    ],
                    '%' => [
                         'min' => 0,
                         'max' => 100,
                    ],
                 ],
                 'condition' => [
                     'pagination' => ['bullets', 'fraction'],
                    'number_mode_enable' => '',
                ],
                 'selectors' => [
                     '{{WRAPPER}} .swiper-pagination' => 'top: {{SIZE}}{{UNIT}};',
                ],
            ]
        ); 

        $this->add_responsive_control(
            'paginationleft_right_spacing',
            [
                'label' => esc_html__( 'Left/Right Spacing', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ '%', 'px', 'em', 'rem', 'custom' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1000,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => -100,
                        'max' => 100,
                    ],
                ],
                'condition' => [
                    'pagination' => ['bullets', 'fraction'],
                    'number_mode_enable' => '',
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-pagination' => 'right: {{SIZE}}{{UNIT}}; left: auto; transform: translateX({{SIZE}}{{UNIT}});',                 
                ],
            ]
        );

        $this->add_responsive_control(
            'pagination_active_width_size',
            [
                'label' => esc_html__( 'Size', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em', 'rem', '%' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                        'step' => 1,
                    ],
                    'em' => [
                        'min' => 0,
                        'max' => 5,
                        'step' => 0.1,
                    ],
                    'rem' => [
                        'min' => 0,
                        'max' => 5,
                        'step' => 0.1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 8,
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-pagination .swiper-pagination-bullet' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'pagination' => ['bullets'],
                    'number_mode_enable' => '',
                ],
            ]
        );

        $this->add_responsive_control(
            'pagination_active_width',
            [
                'label' => esc_html__( 'Active Width', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em', 'rem', '%' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                        'step' => 1,
                    ],
                    'em' => [
                        'min' => 0,
                        'max' => 5,
                        'step' => 0.1,
                    ],
                    'rem' => [
                        'min' => 0,
                        'max' => 5,
                        'step' => 0.1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 8,
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-pagination .swiper-pagination-bullet-active' => 'width: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'pagination' => ['bullets'],
                    'number_mode_enable' => '',
                ],
            ]
        );
        
        $this->add_responsive_control(
            'pagination_active_height',
            [
                'label' => esc_html__( 'Active Height', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em', 'rem', '%' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                        'step' => 1,
                    ],
                    'em' => [
                        'min' => 0,
                        'max' => 5,
                        'step' => 0.1,
                    ],
                    'rem' => [
                        'min' => 0,
                        'max' => 5,
                        'step' => 0.1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 8,
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-pagination .swiper-pagination-bullet-active' => 'height: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'pagination' => ['bullets'],
                    'number_mode_enable' => '',
                ],
            ]
        );

        $this->add_control(
            'pagination_active_border_radius',
            [
                'label' => esc_html__( 'Active Border Radius', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em', 'rem', '%' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                        'step' => 1,
                    ],
                    'em' => [
                        'min' => 0,
                        'max' => 5,
                        'step' => 0.1,
                    ],
                    'rem' => [
                        'min' => 0,
                        'max' => 5,
                        'step' => 0.1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 4,
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-pagination .swiper-pagination-bullet-active' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'pagination' => ['bullets'],
                    'number_mode_enable' => '',
                ],
            ]
        );

        $this->add_control(
             'pagination_color',
             [
                 'label' => esc_html__( 'Color', 'easy-elements-pro' ),
                 'type' => \Elementor\Controls_Manager::COLOR,
                 'selectors' => [
                     '{{WRAPPER}} .swiper-pagination .swiper-pagination-bullet' => 'background: {{VALUE}}',
                     '{{WRAPPER}} .swiper-pagination-fraction' => 'color: {{VALUE}};',                     
                 ],
                 'condition' => [
                    'pagination' => ['bullets', 'fraction'],
                    'number_mode_enable' => '',
                 ],
             ]
         ); 

        $this->add_control(
             'pagination_active_color',
             [
                 'label' => esc_html__( 'Active Color', 'easy-elements-pro' ),
                 'type' => \Elementor\Controls_Manager::COLOR,
                 'selectors' => [
                     '{{WRAPPER}} .swiper-pagination .swiper-pagination-bullet-active' => 'background: {{VALUE}}',
                     '{{WRAPPER}} .swiper-pagination-fraction .swiper-pagination-current' => 'color: {{VALUE}}',
                 ],
                 'condition' => [
                     'pagination' => ['bullets', 'fraction'],
                     'number_mode_enable' => '',
                 ],
             ]
        ); 

        $this->add_control(
			'number__mode_title',
			[
				'label' => esc_html__( 'Number Mode', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
                'condition' => [
                    'number_mode_enable' => ['yes']
                ]
			]
		);

        $this->add_responsive_control(
            'arrow_alignment',
            [
                'label' => esc_html__( 'Pagination Alignment', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'flex-start' => [
                        'title' => esc_html__( 'Left', 'easy-elements-pro' ),
                        'icon' => 'eicon-h-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__( 'Center', 'easy-elements-pro' ),
                        'icon' => 'eicon-h-align-center',
                    ],
                    'flex-end' => [
                        'title' => esc_html__( 'Right', 'easy-elements-pro' ),
                        'icon' => 'eicon-h-align-right',
                    ],
                ],
                'default' => 'center',
                'selectors' => [
                    '{{WRAPPER}} .eel-pagination-number-yes.swiper-pagination, {{WRAPPER}} .swiper-pagination' => 'justify-content: {{VALUE}};',
                ],
                'condition' => [
                    'number_mode_enable' => ['yes']
                ],
            ]
        ); 
         
        $this->add_control(
            'number_color',
            [
                'label' => esc_html__( 'Number Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .swiper-pagination .swiper-pagination-bullet' => 'color: {{VALUE}}; opacity: .5;',
                    '{{WRAPPER}} .eel-pagination-number-yes.swiper-pagination span.swiper-pagination-bullet-active::after' => 'background: {{VALUE}};',                    
                ],
                'condition' => [
                   'number_mode_enable' => 'yes'
                ],
            ]
        ); 

        $this->add_control(
            'number_color_color',
            [
                'label' => esc_html__( 'Number Color (Active)', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .swiper-pagination .swiper-pagination-bullet.swiper-pagination-bullet-active' => 'color: {{VALUE}}; opacity: 1;',                                       
                ],
                'condition' => [
                   'number_mode_enable' => 'yes'
                ],
            ]
        ); 

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'number_typography',
                'selector' => '{{WRAPPER}} .eel-pagination-number-yes.swiper-pagination span',
                'condition' => [
                    'number_mode_enable' => 'yes'
                ],
            ]
        );

        $this->add_responsive_control(
            'pagination_top_spacing_number',
             [
                 'label' => esc_html__( 'Top Spacing', 'easy-elements-pro' ),
                 'type' => \Elementor\Controls_Manager::SLIDER,
                 'size_units' => [ '%', 'px', 'em', 'rem', 'custom' ],
                 'range' => [
                    'px' => [
                         'min' => 0,
                         'max' => 1000,
                         'step' => 1,
                    ],
                    '%' => [
                         'min' => 0,
                         'max' => 100,
                    ],
                 ],
                 'condition' => [
                    'number_mode_enable' => 'yes',
                 ],
                 'selectors' => [
                     '{{WRAPPER}} .swiper-pagination' => 'top: {{SIZE}}{{UNIT}};',
                ],
            ]
        ); 

        $this->add_responsive_control(
            'paginationleft_right_spacing_number',
            [
                'label' => esc_html__( 'Left/Right Spacing', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ '%', 'px', 'em', 'rem', 'custom' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1000,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => -100,
                        'max' => 100,
                    ],
                ],
                'condition' => [
                    'number_mode_enable' => 'yes',
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-pagination' => 'right: {{SIZE}}{{UNIT}}; left: auto; transform: translateX({{SIZE}}{{UNIT}});',                 
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            $section_id . '_navigation',
            [
                'label' => esc_html__( 'Navigation', 'easy-elements-pro' ),
                'tab' => Controls_Manager::TAB_CONTENT,
                'condition' => [ 'navigation' => 'yes' ],
            ]
        );

        $this->start_controls_tabs( 'tabs_navigation_style' );
         // Normal tab
         $this->start_controls_tab(
             'tab_navigation_normal',
             [
                 'label' => esc_html__( 'Normal', 'easy-elements-pro' ),
                 'condition' => [ 'navigation' => 'yes' ],
             ]
         );

         $this->add_control(
             'navigation_color',
             [
                 'label' => esc_html__( 'Color', 'easy-elements-pro' ),
                 'type' => \Elementor\Controls_Manager::COLOR,
                 'selectors' => [
                     '{{WRAPPER}} .swiper-prev' => 'color: {{VALUE}}',                   
                     '{{WRAPPER}} .swiper-prev svg' => 'fill: {{VALUE}}',                   
                     '{{WRAPPER}} .swiper-next' => 'color: {{VALUE}}',                   
                     '{{WRAPPER}} .swiper-next svg' => 'fill: {{VALUE}}',   
                     '{{WRAPPER}} .swiper-navigation .swiper-next svg' => 'fill: {{VALUE}}',
                     '{{WRAPPER}} .swiper-navigation .swiper-next svg path' => 'fill: {{VALUE}}',
                     '{{WRAPPER}} .swiper-navigation .swiper-prev svg' => 'fill: {{VALUE}}',     
                     '{{WRAPPER}} .swiper-navigation .swiper-prev svg path' => 'fill: {{VALUE}}',                
                     '{{WRAPPER}} .swiper-navigation .swiper-prev' => 'color: {{VALUE}}',
                 ],
                 'condition' => [ 'navigation' => 'yes' ],
             ]
         );

         $this->add_control(
             'navigation_bgcolor',
             [
                 'label' => esc_html__( 'Background Color', 'easy-elements-pro' ),
                 'type' => \Elementor\Controls_Manager::COLOR,
                 'selectors' => [
                     '{{WRAPPER}} .swiper-prev' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',
                     '{{WRAPPER}} .swiper-next' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',            
                     '{{WRAPPER}} .swiper-navigation .swiper-next' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',
                     '{{WRAPPER}} .swiper-navigation .swiper-prev' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',
                 ],
                 'condition' => [ 'navigation' => 'yes' ],
             ]
        );
        $this->add_control(
            'arrow_border_radius',
            [
                'label' => esc_html__('Border Radius', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-navigation .swiper-prev' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .swiper-navigation .swiper-next' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .swiper-navigation-top .swiper-prev' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .swiper-navigation-top .swiper-next' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .swiper-prev' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .swiper-next' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'navigation' => 'yes',
                ],
            ]
        );
        
        $this->add_responsive_control(
            'arrow_width',
            [
                'label' => esc_html__('Width & Height', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [ 'min' => 10, 'max' => 100, 'step' => 1 ],
                    '%' => [ 'min' => 5, 'max' => 100 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-navigation .swiper-prev' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .swiper-navigation .swiper-next' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .swiper-prev' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .swiper-next' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'navigation' => 'yes',
                ],
            ]
        );
        
        $this->add_responsive_control(
            'arrow_left_right_position',
            [
                'label' => esc_html__('Arrow Horizontal Offset Left', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [ 'min' => -400, 'max' => 400, 'step' => 1 ],
                    '%' => [ 'min' => -100, 'max' => 100 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-navigation .swiper-prev' => 'left: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .swiper-prev' => 'left: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'navigation' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'arrow_left_right_position_right',
            [
                'label' => esc_html__('Arrow Horizontal Offset Right', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [ 'min' => -400, 'max' => 400, 'step' => 1 ],
                    '%' => [ 'min' => -100, 'max' => 100 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-navigation .swiper-next' => 'right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .swiper-next' => 'right: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'navigation' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'arrow_top_bottom_position',
            [
                'label' => esc_html__('Arrow Vertical Offset', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [ 'min' => -400, 'max' => 400, 'step' => 1 ],
                    '%' => [ 'min' => -100, 'max' => 100 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-navigation .swiper-next, {{WRAPPER}} .swiper-navigation .swiper-prev, {{WRAPPER}} .swiper-navigation' => 'top: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .swiper-next' => 'top: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .swiper-prev' => 'top: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'navigation' => 'yes',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'arrow_box_shadow ',
                'selector' => '{{WRAPPER}} .swiper-navigation .swiper-next, {{WRAPPER}} .swiper-navigation .swiper-prev',
                'condition' => [ 'navigation' => 'yes' ],
            ]
        );

        $this->add_responsive_control(
            'arrow_icon_size',
            [
                'label' => esc_html__('Arrow Icon Size', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em', 'rem' ],
                'range' => [
                    'px' => [ 'min' => 5, 'max' => 200, 'step' => 1 ],
                    'em' => [ 'min' => 0.1, 'max' => 10, 'step' => 0.1 ],
                    'rem' => [ 'min' => 0.1, 'max' => 10, 'step' => 0.1 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-button-next:after, {{WRAPPER}} .swiper-button-prev:after, 
                    {{WRAPPER}} .swiper-navigation .swiper-prev i' => 'font-size: {{SIZE}}{{UNIT}};',
                
                    '{{WRAPPER}} .swiper-navigation .swiper-next svg, 
                    {{WRAPPER}} .swiper-navigation .swiper-prev svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'navigation' => 'yes',
                ],
            ]
        );


        $this->end_controls_tab();

         // Hover tab
         $this->start_controls_tab(
             'tab_navigation_hover',
             [
                 'label' => esc_html__( 'Hover', 'easy-elements-pro' ),
                 'condition' => [ 'navigation' => 'yes' ],
             ]
         );

         $this->add_control(
             'navigation_hover_color',
             [
                 'label' => esc_html__( 'Color', 'easy-elements-pro' ),
                 'type' => \Elementor\Controls_Manager::COLOR,
                 'selectors' => [
                     '{{WRAPPER}} .swiper-prev:hover' => 'color: {{VALUE}}',                 
                     '{{WRAPPER}} .swiper-prev:hover svg' => 'fill: {{VALUE}}',                 
                     '{{WRAPPER}} .swiper-next:hover svg' => 'fill: {{VALUE}}',                     
                     '{{WRAPPER}} .swiper-next:hover' => 'color: {{VALUE}}',                     
                     '{{WRAPPER}} .swiper-navigation .swiper-next:hover' => 'color: {{VALUE}}',
                     '{{WRAPPER}} .swiper-navigation .swiper-prev:hover' => 'color: {{VALUE}}',
                     '{{WRAPPER}} .swiper-navigation .swiper-next:hover svg path' => 'fill: {{VALUE}}',
                     '{{WRAPPER}} .swiper-navigation .swiper-prev:hover svg path' => 'fill: {{VALUE}}',
                 ],
                 'condition' => [ 'navigation' => 'yes' ],
             ]
         );

        $this->add_control(
             'navigation_hover_bgcolor',
             [
                 'label' => esc_html__( 'Background Color', 'easy-elements-pro' ),
                 'type' => \Elementor\Controls_Manager::COLOR,
                 'selectors' => [
                     '{{WRAPPER}} .swiper-prev:hover' => 'background: {{VALUE}} !important; border-color: {{VALUE}} !important;',
                     '{{WRAPPER}} .swiper-next:hover' => 'background: {{VALUE}} !important; border-color: {{VALUE}} !important;',        
                     '{{WRAPPER}} .swiper-navigation .swiper-next:hover' => 'background: {{VALUE}} !important; border-color: {{VALUE}} !important;',
                     '{{WRAPPER}} .swiper-navigation .swiper-prev:hover' => 'background: {{VALUE}} !important; border-color: {{VALUE}} !important;',
                     '{{WRAPPER}} .swiper-next:hover' => 'background: {{VALUE}} !important; border-color: {{VALUE}} !important;',
                     '{{WRAPPER}} .swiper-prev:hover' => 'background: {{VALUE}} !important; border-color: {{VALUE}} !important;',
                 ],
                 'condition' => [ 'navigation' => 'yes' ],
             ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'arrow_box_shadow_hover',
                'selector' => '{{WRAPPER}} .swiper-navigation .swiper-button-prev:hover, {{WRAPPER}} .swiper-navigation .swiper-button-next:hover',
                'condition' => [ 'navigation' => 'yes' ],
            ]
        );        

        $this->end_controls_tab();
        $this->end_controls_tabs();

        $this->add_control(
            'ee_customicon_',
            [
                'label' => esc_html__('Need Custom Icon?', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Show', 'easy-elements-pro'),
                'label_off' => esc_html__('Hide', 'easy-elements-pro'),
                'return_value' => 'yes',
                'default' => 'no',
                'condition' => [ 'navigation' => 'yes' ],
            ]
        );

        $this->add_control(
            'arrow_prev_icon',
            [
                 'label' => esc_html__( 'Prev Arrow', 'easy-elements-pro' ),
                 'type'  => \Elementor\Controls_Manager::ICONS,
                 'default' => [
                     'value' => 'fas fa-chevron-left',
                     'library' => 'fa-solid',
                 ],
                 'condition' => [
                    'navigation' => 'yes',
                     'ee_customicon_' => 'yes',
                 ],
            ]
        );

        $this->add_control(
             'arrow_next_icon',
             [
                 'label' => esc_html__( 'Next Arrow', 'easy-elements-pro' ),
                 'type'  => \Elementor\Controls_Manager::ICONS,
                 'default' => [
                     'value' => 'fas fa-chevron-right',
                     'library' => 'fa-solid',
                 ],
                 'condition' => [
                    'navigation' => 'yes',
                     'ee_customicon_' => 'yes',
                 ],
             ]
        );

        $this->end_controls_section();
    }
}