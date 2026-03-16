<?php
namespace EasyElements_Elementor\Pro\Widgets;
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Controls_Manager;
use Elementor\Responsive_Control;
use Elementor\Group_Control_Image_Size;
use EasyElements_Elementor\Pro\Widgets\TraitSingleton\SliderControl;

defined( 'ABSPATH' ) || die();
class Easyel_Easy_Slider_Widget extends \Elementor\Widget_Base {
   // code load from trait
    use SliderControl;

    public function get_name() {
        return 'eel-easy-slider';
    }

    public function get_title() {
        return esc_html__( 'Hero Slider', 'easy-elements-pro' );
    }

    public function get_icon() {
        return 'easyicon easyelIcon-slider';
    }

    public function get_categories() {
        return [ 'easyelements_category_pro' ];
    }

    public function get_keywords() {
        return [ 'easy', 'slider', 'text', 'image', 'slide' ];
    }

    public function get_style_depends() {
        return [
            'eel-easy-slider',
        ];
    }

    protected function register_controls() {

        $this->start_controls_section(
            '_section_logo',
            [
                'label' => esc_html__( 'All Slides', 'easy-elements-pro' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'slide_image',
            [
                'label' => esc_html__( 'Slide Image', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $repeater->add_group_control(
            \Elementor\Group_Control_Image_Size::get_type(),
            [
                'name' => 'slide_image',
                'default' => 'large',
            ]
        );
         $repeater->add_control(
            'sub__title',
            [
                'label' => esc_html__( 'Sub Title', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => esc_html__( '', 'easy-elements-pro' ),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            '_title',
            [
                'label' => esc_html__( 'Title', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => esc_html__( 'Powerful Slider for Your Website', 'easy-elements-pro' ),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            '_description',
            [
                'label' => esc_html__( 'Description', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => esc_html__( 'Create stunning hero sections with beautiful images, compelling titles, and engaging descriptions. Add call-to-action buttons to drive conversions.', 'easy-elements-pro' ),
            ]
        );

        $repeater->add_control(
            'button_text',
            [
                'label' => esc_html__( 'Button Text', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__( 'Learn More', 'easy-elements-pro' ),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'button_link',
            [
                'label' => esc_html__('Button Link', 'easy-elements-pro'),
                'type' => Controls_Manager::URL,
                'placeholder' => 'https://example.com',
                'default' => [
                    'url' => '#',
                ],
            ]
        );

        $repeater->add_control(
            'slide_link',
            [
                'label' => esc_html__('Slide Link (Optional)', 'easy-elements-pro'),
                'type' => Controls_Manager::URL,
                'placeholder' => 'https://example.com',
                'description' => esc_html__('Make entire slide clickable', 'easy-elements-pro'),
            ]
        );


        $this->add_control(
            'easy_icon_box',
            [
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'title_field' => '{{{ _title }}}',
                'default' => [
                    [
                        'slide_image' => [
                            'url' => \Elementor\Utils::get_placeholder_image_src(),
                        ],
                        '_title' => esc_html__( 'Powerful Slider for Your Website', 'easy-elements-pro' ),
                        '_description' => esc_html__( 'Create stunning hero sections with beautiful images, compelling titles, and engaging descriptions. Add call-to-action buttons to drive conversions.', 'easy-elements-pro' ),
                        'button_text' => esc_html__( 'Learn More', 'easy-elements-pro' ),
                        'button_link' => ['url' => '#'],
                        'slide_link' => ['url' => ''],
                    ],

                    [
                        'slide_image' => [
                            'url' => \Elementor\Utils::get_placeholder_image_src(),
                        ],
                        '_title' => esc_html__( 'Amazing Features & Benefits', 'easy-elements-pro' ),
                        '_description' => esc_html__( 'Discover the amazing features and benefits that make our product stand out from the competition. Experience excellence in every detail.', 'easy-elements-pro' ),
                        'button_text' => esc_html__( 'Get Started', 'easy-elements-pro' ),
                        'button_link' => ['url' => '#'],
                        'slide_link' => ['url' => ''],
                    ],

                    [
                        'slide_image' => [
                            'url' => \Elementor\Utils::get_placeholder_image_src(),
                        ],
                        '_title' => esc_html__( 'Premium Quality Service', 'easy-elements-pro' ),
                        '_description' => esc_html__( 'We provide premium quality services that exceed expectations. Our team is dedicated to delivering excellence in everything we do.', 'easy-elements-pro' ),
                        'button_text' => esc_html__( 'Contact Us', 'easy-elements-pro' ),
                        'button_link' => ['url' => '#'],
                        'slide_link' => ['url' => ''],
                    ],
                ],
            ]
        );

        $this->add_control(
            'show_feature_switcher',
            [
                'label' => esc_html__( 'Enable Feature', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'easy-elements-pro' ),
                'label_off' => esc_html__( 'Hide', 'easy-elements-pro' ),
                'return_value' => 'yes',
                'default' => '',
            ]  
        );

        $this->add_control(
            'title_tag',
            [
                'label' => esc_html__( 'Title HTML Tag', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'h3',
                'options' => [
                    'h1' => 'H1',
                    'h2' => 'H2',
                    'h3' => 'H3',
                    'h4' => 'H4',
                    'h5' => 'H5',
                    'h6' => 'H6',
                    'div' => 'div',
                    'span' => 'span',
                    'p'   => 'p',
                ],
            ]
        );

        $this->add_responsive_control(
            'text_alignment',
            [
                'label' => esc_html__( 'Alignment', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__( 'Left', 'easy-elements-pro' ),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__( 'Center', 'easy-elements-pro' ),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__( 'Right', 'easy-elements-pro' ),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'toggle' => true,
                'selectors' => [
                    '{{WRAPPER}} .hero-content-wrapper' => 'text-align: {{VALUE}};',
                ],
                'condition' => [
                    'slider_style' => 'default',
                ],
            ]
        );       
        
        $this->add_responsive_control(
            'text_alignment_style_2',
            [
                'label' => esc_html__( 'Alignment', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__( 'Left', 'easy-elements-pro' ),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__( 'Center', 'easy-elements-pro' ),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__( 'Right', 'easy-elements-pro' ),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'toggle' => true,
                'selectors' => [
                    '{{WRAPPER}} .hero-content-wrapper' => 'text-align: {{VALUE}}; justify-content: {{VALUE}};',
                ],
                'condition' => [
                    'slider_style' => ['skin-2', 'skin-4'],
                ]
            ]
        );

        $this->end_controls_section();  

        $this->start_controls_section(
            'slider_style_section',
            [
                'label' => esc_html__( 'Overlay', 'easy-elements-pro' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'slider_style',
            [
                'label' => esc_html__( 'Image Overlay Style', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'default',
                'description' => esc_html__( 'Select here to add an overlay in the style tab.', 'easy-elements-pro' ),
                'options' => [
                    'default' => esc_html__( 'Overlay 01', 'easy-elements-pro' ),
                    'skin-2' => esc_html__( 'Overlay 02', 'easy-elements-pro' ),
                    'skin-3' => esc_html__( 'Overlay 03', 'easy-elements-pro' ),
                    'skin-4' => esc_html__( 'Overlay 04', 'easy-elements-pro' ),
                ],
            ]
        );

        $this->end_controls_section();
        
        $this->start_controls_section(
            'slider__feature',
            [
                'label' => esc_html__( 'Feature', 'easy-elements-pro' ),
                'tab' => Controls_Manager::TAB_CONTENT,
                'condition' => [
                    'show_feature_switcher' => 'yes',
                ],
            ]
        );

        $features = new \Elementor\Repeater();

        $features->add_control(
            'feature_text',
            [
                'label' => esc_html__( 'Feature Text', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__( 'Feature Text', 'easy-elements-pro' ),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'slider_features',
            [
                'label' => esc_html__( 'Features', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $features->get_controls(),
                'default' => [
                    [
                        'feature_text' => esc_html__( 'Feature Text', 'easy-elements-pro' ),
                    ],
                ],
                'title_field' => '{{{ feature_text }}}',
            ]
        );

        $this->end_controls_section();

        // code load from trait
        $this->register_common_slider_controls();

    
        // Hero Slider Styling Section
        $this->start_controls_section(
            'hero_slider_styling',
            [
                'label' => esc_html__( 'Hero Slider Style', 'easy-elements-pro' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'container_width',
            [
                'label' => esc_html__( 'Container Width', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'em' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1920,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                    'em' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 1200,
                ],
                'selectors' => [
                    '{{WRAPPER}} .hero-content-wrapper' => 'max-width: {{SIZE}}{{UNIT}}; margin: 0 auto;',
                ],
            ]
        );

        $this->add_responsive_control(
            'container_border_radius',[
                'label' => esc_html__( 'Border Radius', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .eel-all-slider .eel-hero-slide' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'slider_style' => ['skin-2', 'skin-3'],
                ],
            ]
        );
        

        $this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'overlay_background',
				'types' => [ 'classic', 'gradient'],
				'selector' => '{{WRAPPER}} .eel-hero-slide .hero-slide-content',
			]
		);

        $this->add_responsive_control(
            'slide_height',
            [
                'label' => esc_html__( 'Slide Height', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'vh', '%' ],
                'range' => [
                    'px' => [
                        'min' => 200,
                        'max' => 1000,
                        'step' => 10,
                    ],
                    'vh' => [
                        'min' => 20,
                        'max' => 100,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 20,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 600,
                ],
                'selectors' => [
                    '{{WRAPPER}} .eel-hero-slide' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'content_padding',
            [
                'label' => esc_html__( 'Content Area Padding', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .eel-hero-slide .hero-slide-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'content_area_width',
            [
                'label' => esc_html__( 'Content Area Width', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'em' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1920,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                    'em' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 1200,
                ],
                'selectors' => [
                    '{{WRAPPER}} .eel-hero-slide .hero-slide-content .hero-content-main' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'slider_style' => ['skin-2', 'skin-3', 'skin-4'],
                ],
            ]
        );

        $this->add_control(
            'slider_background_overlay_heading',[
                'label' => esc_html__( 'Overlay Full', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
                'condition' => [
                    'slider_style' => ['skin-2', 'skin-3', 'skin-4'],
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'slider_background_overlay',
                'label' => esc_html__( 'Background', 'easy-elements-pro' ),
                'types' => [ 'classic', 'gradient'],
                'selector' => '{{WRAPPER}} .eel-hero-slide .swiper-overlay',
                'condition' => [
                    'slider_style' => ['skin-2', 'skin-3', 'skin-4'],
                ],
            ]
        );

        $this->add_control(
            'slider_overlay_opacity',
            [
                'label' => esc_html__( 'Overlay Opacity', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 0,
                'max' => 1,
                'step' => 0.1,
                'default' => 0.5,
                'selectors' => [
                    '{{WRAPPER}} .eel-hero-slide .swiper-overlay' => 'opacity: {{VALUE}};',
                ],
                'condition' => [
                    'slider_style' => ['skin-2', 'skin-3', 'skin-4'],
                ],
            ]
        );


        $this->add_control(
            'slider_left_background_overlay_title',[
                'label' => esc_html__( ' Background Overlay Left', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
                'condition' => [
                    'slider_style' => 'skin-3',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'slider_left_background_overlay',
                'label' => esc_html__( 'Background', 'easy-elements-pro' ),
                'types' => [ 'classic', 'gradient'],
                'selector' => '{{WRAPPER}} .eel-hero-slide .swiper-gradient-edge-start',
                'condition' => [
                    'slider_style' => 'skin-3',
                ],
            ]
        );

        $this->add_control(
            'slider_left_overlay_opacity',[
                'label' => esc_html__( 'Left Overlay Opacity', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 0,
                'max' => 1,
                'step' => 0.1,
                'default' => 0.5,
                'selectors' => [
                    '{{WRAPPER}} .eel-hero-slide .swiper-gradient-edge-start' => 'opacity: {{VALUE}};',
                ],
                'condition' => [
                    'slider_style' => ['skin-3'],
                ],
            ]
        );

        $this->add_control(
            'slider_bottom_background_overlay_title',[
                'label' => esc_html__( 'Slider Bottom Background Overlay', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
                'condition' => [
                    'slider_style' => 'skin-4',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'slider_bottom_background_overlay',
                'label' => esc_html__( 'Background', 'easy-elements-pro' ),
                'types' => [ 'classic', 'gradient'],
                'selector' => '{{WRAPPER}} .eel-hero-slide .swiper-gradient-edge-bottom',
                'condition' => [
                    'slider_style' => 'skin-4',
                ],
            ]
        );

        $this->add_control(
            'slider_bottom_overlay_opacity',[
                'label' => esc_html__( 'Bottom Overlay Opacity', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 0,
                'max' => 1,
                'step' => 0.1,
                'default' => 0.5,
                'selectors' => [
                    '{{WRAPPER}} .eel-hero-slide .swiper-gradient-edge-bottom' => 'opacity: {{VALUE}};',
                ],
                'condition' => [
                    'slider_style' => ['skin-4'],
                ],
            ]
        );


        $this->end_controls_section();

        // Sub Title Styling
        $this->start_controls_section(
            'sub_title_styling',
            [
                'label' => esc_html__( 'Sub Title Styling', 'easy-elements-pro' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'sub_title_typography',
                'selector' => '{{WRAPPER}} .hero-slide-sub-title',
            ]
        );

        $this->add_control(
            'sub_title_color',
            [
                'label' => esc_html__( 'Sub Title Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .hero-slide-sub-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'sub_title_margin',
            [
                'label' => esc_html__( 'Sub Title Margin', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .hero-slide-sub-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Padding
        $this->add_responsive_control(
            'sub_title_padding',
            [
                'label' => esc_html__( 'Sub Title Padding', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .hero-slide-sub-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Border
        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'sub_title_border',
                'label' => esc_html__( 'Sub Title Border', 'easy-elements-pro' ),
                'selector' => '{{WRAPPER}} .hero-slide-sub-title',
            ]
        );

        // Border Radius (optional)
        $this->add_control(
            'sub_title_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .hero-slide-sub-title' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
		    'show_gradient_border',
		    [
		        'label' => esc_html__( 'Show Gradient Border', 'easy-elements-pro' ),
		        'type' => \Elementor\Controls_Manager::SWITCHER,
		        'label_on' => esc_html__( 'Show', 'easy-elements-pro' ),
		        'label_off' => esc_html__( 'Hide', 'easy-elements-pro' ),
		        'return_value' => 'yes',
		        'default' => '',
		    ]
		);

		$this->add_control(
			'gradient_color_1',
			[
				'label' => esc_html__( 'Gradient Color 1', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => 'rgba(0, 0, 0, 0.15)',
				'selectors' => [
					'{{WRAPPER}} .hero-slide-sub-title.easy_gradiant_border::before' => '--grad-color-1: {{VALUE}};',
				],
				'condition' => [
					'show_gradient_border' => 'yes',
				],
			]
		);
		
		$this->add_control(
			'gradient_color_2',
			[
				'label' => esc_html__( 'Gradient Color 2', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => 'rgba(0, 0, 0, 0.30)',
				'selectors' => [
					'{{WRAPPER}} .hero-slide-sub-title.easy_gradiant_border::before' => '--grad-color-2: {{VALUE}};',
				],
				'condition' => [
					'show_gradient_border' => 'yes',
				],
			]
		);
		
		$this->add_control(
			'gradient_color_3',
			[
				'label' => esc_html__( 'Gradient Color 3', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => 'rgba(0, 0, 0, 0.50)',
				'selectors' => [
					'{{WRAPPER}} .hero-slide-sub-title.easy_gradiant_border::before' => '--grad-color-3: {{VALUE}};',
				],
				'condition' => [
					'show_gradient_border' => 'yes',
				],
			]
		);
		

		$this->add_responsive_control(
		    'sub_gradient_border_padding',
		    [
		        'label' => __('Gradient Border Padding', 'easy-elements-pro'),
		        'type' => \Elementor\Controls_Manager::DIMENSIONS,
		        'size_units' => ['px', '%', 'em'],
		        'selectors' => [
		            '{{WRAPPER}} .hero-slide-sub-title.easy_gradiant_border' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
		        ],
				'condition' => [
					'show_gradient_border' => 'yes',
				],
		    ]
		);

		$this->add_responsive_control(
			'gradient_border_radius',
			[
				'label' => esc_html__( 'Border Radius', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 200,
					],
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'default' => [
					'unit' => 'px',
					'size' => 40,
				],
				'selectors' => [
					'{{WRAPPER}} .hero-slide-sub-title.easy_gradiant_border::before' => '--grad-border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);
		

        $this->end_controls_section();

        // Title Styling
        $this->start_controls_section(
            'title_styling',
            [
                'label' => esc_html__( 'Title Styling', 'easy-elements-pro' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'selector' => '{{WRAPPER}} .hero-slide-title',
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => esc_html__( 'Title Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .hero-slide-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'title_margin',
            [
                'label' => esc_html__( 'Title Margin', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .hero-slide-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Description Styling
        $this->start_controls_section(
            'description_styling',
            [
                'label' => esc_html__( 'Description Styling', 'easy-elements-pro' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'description_typography',
                'selector' => '{{WRAPPER}} .hero-slide-description',
            ]
        );

        $this->add_control(
            'description_color',
            [
                'label' => esc_html__( 'Description Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .hero-slide-description' => 'color: {{VALUE}};',
                ],
                'default' => '#ffffff',
            ]
        );

        $this->add_responsive_control(
            'description_margin',
            [
                'label' => esc_html__( 'Description Margin', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .hero-slide-description' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'description_padding',
            [
                'label' => esc_html__( 'Description Padding', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .hero-slide-description' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'description_max_width',[
                'label' => esc_html__( 'Max Width', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 2000,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .hero-slide-description' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Button Styling
        $this->start_controls_section(
            'button_styling',
            [
                'label' => esc_html__( 'Button Styling', 'easy-elements-pro' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'button_typography',
                'selector' => '{{WRAPPER}} .hero-btn',
            ]
        );

        $this->start_controls_tabs( 'button_styles' );

        $this->start_controls_tab(
            'button_normal',
            [
                'label' => esc_html__( 'Normal', 'easy-elements-pro' ),
            ]
        );

        $this->add_control(
            'button_text_color',
            [
                'label' => esc_html__( 'Text Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .hero-btn' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_background_color',
            [
                'label' => esc_html__( 'Background Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .hero-btn' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'button_hover',
            [
                'label' => esc_html__( 'Hover', 'easy-elements-pro' ),
            ]
        );

        $this->add_control(
            'button_hover_text_color',
            [
                'label' => esc_html__( 'Text Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .hero-btn:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_hover_background_color',
            [
                'label' => esc_html__( 'Background Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .hero-btn:hover' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'button_padding',
            [
                'label' => esc_html__( 'Button Padding', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .hero-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'button_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .hero-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'feature_text_style',[
                'label' => esc_html__( 'Feature Style', 'easy-elements-pro' ),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_feature_switcher' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'feature_content_margin',
            [
                'label' => esc_html__( 'Feature Margin', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .eel-hero-slide .hero_feature' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'feature_text_color',
            [
                'label' => esc_html__( 'Feature Text Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .hero_feature_title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'feature_text_typography',
                'selector' => '{{WRAPPER}} .hero_feature_title',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $slider_style = $settings['slider_style'] ?? '';

        if ( empty( $settings['easy_icon_box'] ) ) {
            return;
        }
        include plugin_dir_path( __FILE__ ) . 'slider.php';
        $this->add_render_attribute( 'slider_wrapper', 'data-kenburns-direction', $settings['kenburns_direction'] );
        
        $effect = $settings['effect'] ?? 'eel-default';
        
        ?>
        <div id="<?php echo esc_attr($unique_id); ?>" class="eel-icon-box-wrap swiper eel-all-slider eel---<?php echo esc_attr($effect); ?>" <?php echo $slider_data_attributes; ?> <?php echo $this->get_render_attribute_string( 'slider_wrapper' ); ?>>
            <div class="swiper-wrapper">
                <?php foreach ( $settings['easy_icon_box'] as $item ) :
                    $slide_link = $item['slide_link']['url'] ?? '';
                    $slide_target = ! empty( $item['slide_link']['is_external'] ) ? ' target="_blank"' : '';
                    $slide_nofollow = ! empty( $item['slide_link']['nofollow'] ) ? ' rel="nofollow"' : '';
                    
                    $button_link = $item['button_link']['url'] ?? '';
                    $button_target = ! empty( $item['button_link']['is_external'] ) ? ' target="_blank"' : '';
                    $button_nofollow = ! empty( $item['button_link']['nofollow'] ) ? ' rel="nofollow"' : '';
                   
                    $skin = $settings['slider_style'] ?? 'default';
                    $template_path = plugin_dir_path(__FILE__) . 'skins/' . $skin . '.php';
                   ?>
                    <div class="swiper-slide">
                        <?php 
                            if ( file_exists( $template_path ) ) {
                                include $template_path;
                            }
                        ?>                          
                    </div>
                <?php endforeach; ?>
            </div>      
        </div>
        <?php if ( $settings['pagination'] !== 'none' ) : ?>
                <div class="swiper-pagination eel-pagination-number-<?php echo $settings['number_mode_enable']; ?>"></div>
            <?php endif; ?>

            <?php
                $settings = $this->get_settings_for_display();                                    
                if ( 'yes' === $settings['ee_customicon_'] ) {
                    echo '<div class="swiper-navigation ">';
                    if ( ! empty( $settings['arrow_prev_icon']['value'] ) ) {
                        echo '<div class="swiper-prev">';
                        \Elementor\Icons_Manager::render_icon( $settings['arrow_prev_icon'], [ 'aria-hidden' => 'true' ] );
                        echo '</div>';
                    }

                    if ( ! empty( $settings['arrow_next_icon']['value'] ) ) {
                        echo '<div class="swiper-next">';
                        \Elementor\Icons_Manager::render_icon( $settings['arrow_next_icon'], [ 'aria-hidden' => 'true' ] );
                        echo '</div>';
                    }
                    echo '</div>';
                } else {
                    if ( $data_navigation === 'true' ) :
                        echo '<div class="swiper-button-prev swiper-prev"></div>';
                        echo '<div class="swiper-button-next swiper-next"></div>';
                    endif;
                }                
            ?>
        <?php
        
    }
} 