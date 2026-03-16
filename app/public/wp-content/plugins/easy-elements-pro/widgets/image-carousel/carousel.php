<?php
namespace EasyElements_Elementor\Pro\Widgets;
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Controls_Manager;
use Elementor\Responsive_Control;
use Elementor\Group_Control_Image_Size;

defined( 'ABSPATH' ) || die();
class Easyel_Image_Carousel__Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'eel-image-carousel';
    }

    public function get_title() {
        return esc_html__( 'Image Carousel', 'easy-elements' );
    }

    public function get_icon() {
        return 'easyicon easyelIcon-image-carousel';
    }

    public function get_categories() {
        return [ 'easyelements_category_pro' ];
    }

    public function get_keywords() {
        return [ 'image', 'clients', 'brand', 'partner', 'carousel', 'slider', 'slide' ];
    }

    public function get_style_depends() {
        return [
            'eel-image-carousel',
        ];
    }

    public function get_script_depends() {
        return [
            'eel-image-carousel',
        ];
    }

    protected function register_controls() {
        $this->start_controls_section(
            '_section_image',
            [
                'label' => esc_html__( 'Item Settings', 'easy-elements' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
            'slider_style',
            [
                'label' => esc_html__( 'Carousel Layout', 'easy-elements' ),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'default' => esc_html__( 'Layout 01', 'easy-elements' ),
                    'skin-2' => esc_html__( 'Layout 02', 'easy-elements' ),
                ],
                'default' => 'default',
            ]
        );
        // Repeater
        $repeater = new Repeater();

        $repeater->add_control(
            'content_source',
            [
                'label' => esc_html__( 'Select Source', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'default' => esc_html__( 'Default', 'easy-elements' ),
                    'template' => esc_html__( 'Template', 'easy-elements' ),
                ],
                'default' => 'default',
            ]
        );

        $repeater->add_control(
            'content_template',
            [
                'label' => esc_html__( 'Select Template', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => $this->get_eligible_templates(),
                'condition' => [
                    'content_source' => 'template',
                ],
            ]
        );

        $repeater->add_control(
          'show_content',
            [
                'label' => esc_html__( 'Show Content', 'easy-elements' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'easy-elements' ),
                'label_off' => esc_html__( 'Hide', 'easy-elements' ),
                'return_value' => 'yes',
                'default' => 'no',
                'condition' => [
                    'content_source' => 'default',
                ],
            ]  
        );

        $repeater->add_control(
            'image',
            [
                'label' => esc_html__('Image', 'easy-elements'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'content_source' => 'default',
                ],
            ]
        );

        $repeater->add_control(
            'link',
            [
                'label' => esc_html__('Link', 'easy-elements'),
                'type' => Controls_Manager::URL,
                'placeholder' => 'https://example.com',
                'condition' => [
                    'content_source' => 'default',
                ],
            ]
        );
        $repeater->add_control(
            'easy_image_ca_title',[
                'label' => esc_html__( 'Title', 'easy-elements' ),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__( 'Title', 'easy-elements' ),
                'conditions' => [
                    'terms' => [
                        [
                            'name' => 'show_content',
                            'operator' => '==',
                            'value' => 'yes',
                        ],
                    ],
                ],
                'condition' => [
                    'content_source' => 'default',
                ],
            ]
        );

        $repeater->add_control(
            'easy_image_ca_description',[
                'label' => esc_html__( 'Description', 'easy-elements' ),
                'type' => Controls_Manager::TEXTAREA,
                'default' => esc_html__( 'Description', 'easy-elements' ),
                'description' => esc_html__( 'Description will only work in layout 2', 'easy-elements' ),
                'conditions' => [
                    'terms' => [
                        [
                            'name' => 'show_content',
                            'operator' => '==',
                            'value' => 'yes',
                        ],
                    ],
                ],
                'condition' => [
                    'content_source' => 'default',
                ],
            ]  
        );

        $repeater->add_control(
            'easy_image_ca_button_text',[
                'label' => esc_html__( 'Button Text', 'easy-elements' ),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__( 'Read More', 'easy-elements' ),
                'conditions' => [
                    'terms' => [
                        [
                            'name' => 'show_content',
                            'operator' => '==',
                            'value' => 'yes',
                        ],
                    ],
                ],
                'condition' => [
                    'content_source' => 'default',
                ],
            ]
        );
        $repeater->add_control(
            'show_center_image',[
                'label' => esc_html__( 'Show Center Image', 'easy-elements' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'easy-elements' ),
                'label_off' => esc_html__( 'Hide', 'easy-elements' ),
                'return_value' => 'yes',
                'default' => 'no',
                'description' => esc_html__( 'center image will only work in layout 2', 'easy-elements' ),
                'condition' => [
                    'content_source' => 'default',
                ],
            ]
        );

        $repeater->add_control(
            'easy_image_center_image',[
                'label' => esc_html__( 'Center Image', 'easy-elements' ),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'conditions' => [
                    'terms' => [
                        [
                            'name' => 'show_center_image',
                            'operator' => '==',
                            'value' => 'yes',
                        ],
                    ],
                ],
                'condition' => [
                    'content_source' => 'default',
                ],
            ]
        );

        $repeater->add_control(
           'easy_title_tag',[
               'label' => esc_html__( 'Title Tag', 'easy-elements' ),
               'type' => Controls_Manager::SELECT,
               'options' => [
                   'h1' => 'H1',
                   'h2' => 'H2',
                   'h3' => 'H3',
                   'h4' => 'H4',
                   'h5' => 'H5',
                   'h6' => 'H6',
               ],
               'default' => 'h3',
               'conditions' => [
                   'terms' => [
                       [
                           'name' => 'show_content',
                           'operator' => '==',
                           'value' => 'yes',
                       ],
                   ],
                ],
                'condition' => [
                    'content_source' => 'default',
                ],
            ]
        );

        $this->add_control(
            'easy_image_ca_list',
            [
                'label' => esc_html__( 'All Items Here', 'easy-elements' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'title_field' => '{{{ easy_image_ca_title || image.url }}}',
                'default' => array_fill(0, 4, [
                    'image' => ['url' => Utils::get_placeholder_image_src()],
                ]),
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'image', 
                'exclude' => ['custom'],
                'default' => 'full',
            ]
        );

        $this->add_control(
            'enable_popup',
            [
                'label' => esc_html__( 'Enable Lightbox', 'easy-elements' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'easy-elements' ),
                'label_off' => esc_html__( 'No', 'easy-elements' ),
                'default' => '',
                'condition' => [
                    'slider_style' => 'default',
                ],
            ]
        );

        $this->add_control(
            'hover_style',
            [
                'label' => esc_html__( 'Select On Hover', 'easy-elements' ),
                'type' => Controls_Manager::SELECT,
                'default' => 'default',
                'options' => [
                    'default' => esc_html__( 'Default', 'easy-elements' ),
                    'icon'      => esc_html__( 'Icon', 'easy-elements' ),
                    'text'         => esc_html__( 'Text', 'easy-elements' ),
                ],
                'condition' => [
                    'slider_style' => 'default',
                ],
            ]
        );

        $this->add_control(
            'hover_text',
            [
                'label' => esc_html__( 'Hover Text', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__( 'View', 'easy-elements' ),
                'placeholder' => esc_html__( 'Enter hover text', 'easy-elements' ),
                'condition' => [
                    'slider_style' => 'default',
                    'hover_style' => 'text',
                ],
            ]
        );

        $this->add_control(
            'hover_icon',
            [
                'label' => esc_html__( 'Hover Icon', 'easy-elements' ),
                'type'  => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-plus',
                    'library' => 'fa-solid',
                ],
                'condition' => [
                    'slider_style' => 'default',
                    'hover_style' => 'icon',
                ],
            ]
        );

        $this->add_responsive_control(
			'image_height',
			[
				'label' => esc_html__( 'Image Height', 'easy-elements' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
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
				'selectors' => [
					'{{WRAPPER}} .eel--image-img img' => 'height: {{SIZE}}{{UNIT}}; object-fit: cover;',
				],
			]
		);

        $this->add_responsive_control(
			'active_image_height',
			[
				'label' => esc_html__( 'Active Image Height', 'easy-elements' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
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
				'selectors' => [
					'{{WRAPPER}} .eel-image-carousel .swiper-slide.swiper-slide-active .eel--image-img' => 'height: {{SIZE}}{{UNIT}} !important;',
				],
			]
		);      
        
        $this->add_responsive_control(
            'item__border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .e-e-grid-img, {{WRAPPER}} .eel--image-img, {{WRAPPER}} .eel-image-overlay'   => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        

        $this->add_control(
          'image_hover_effect',[
            'label' => esc_html__( 'Image Hover Effect', 'easy-elements' ),
            'type' => Controls_Manager::SELECT,
            'options' => [
              'none' => esc_html__( 'None', 'easy-elements' ),
              'zoom' => esc_html__( 'Zoom', 'easy-elements' ),
              'jello' => esc_html__( 'Jello', 'easy-elements' ),
              'grayscale' => esc_html__( 'Grayscale', 'easy-elements' ),

            ],
            'default' => 'none',
            'condition' => [
                'slider_style' => 'default',                    
            ],
          ]  
        );

        $this->add_control(
            'image_bottom_gradient',[
                'label' => esc_html__( 'Image Bottom Gradient', 'easy-elements' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'easy-elements' ),
                'label_off' => esc_html__( 'No', 'easy-elements' ),
                'return_value' => 'yes',
                'default' => 'no',
                'condition' => [
                    'slider_style' => 'default',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'image_bottom_gradient_color',
                'label' => esc_html__( 'Image Bottom Gradient Color', 'easy-elements' ),
                'types' => [ 'gradient' ],
                'selector' => '{{WRAPPER}} .image_bottom_gradient',
                'condition' => [
                    'slider_style' => 'default',
                    'image_bottom_gradient' => 'yes',
                ],
            ]
        );
        $this->add_control(
            'image_bottom_gradient_opacity',
            [
                'label' => esc_html__( 'Image Bottom Gradient Opacity', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1,
                        'step' => 0.01,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .image_bottom_gradient' => 'opacity: {{SIZE}};',
                ],
                'condition' => [
                    'slider_style' => 'default',
                    'image_bottom_gradient' => 'yes',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
           'slider__part_section',
            [
               'label' => esc_html__( 'Slider Settings', 'easy-elements' ),
               'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'loop',
            [
                'label' => esc_html__( 'Loop', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'easy-elements' ),
                'label_off' => esc_html__( 'No', 'easy-elements' ),
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

       $this->add_control(
       'autoplay',
       [
           'label' => esc_html__('Autoplay', 'easy-elements'),
           'type' => \Elementor\Controls_Manager::SWITCHER,
           'label_on' => esc_html__('On', 'easy-elements'),
           'label_off' => esc_html__('Off', 'easy-elements'),
           'return_value' => 'yes',
           'default' => '',
       ]
        );

        $this->add_control(
          'autoplay_delay',
          [
              'label' => esc_html__('Autoplay Delay (ms)', 'easy-elements'),
              'type' => \Elementor\Controls_Manager::NUMBER,
              'default' => 3000,
          ]
        );

        // Speed
        $this->add_control(
            'speed',
            [
                'label' => esc_html__('Speed (ms)', 'easy-elements'),
                'type' => Controls_Manager::NUMBER,
                'default' => 900,
            ]
        );

        $this->add_control(
            'centered_slides',
            [
                'label' => esc_html__('Centered Slides', 'easy-elements'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'easy-elements'),
                'label_off' => esc_html__('No', 'easy-elements'),
                'return_value' => 'yes',
                'default' => '',
            ]
        );
        $this->add_control(
            'free_mode',
            [
                'label' => esc_html__('Free Mode', 'easy-elements'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'easy-elements'),
                'label_off' => esc_html__('No', 'easy-elements'),
                'return_value' => 'yes',
                'default' => '',
            ]
        );

        $this->add_control(
            'effect',
            [
                'label' => esc_html__('Slide Animation', 'easy-elements'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'slide',
                'description' => esc_html__('Choose the animation effect for slide transitions. Some effects may not support all features (e.g., fade disables slidesPerView > 1).', 'easy-elements'),
                'options' => [
                    'slide' => esc_html__('Slide', 'easy-elements'),
                    'fade' => esc_html__('Fade', 'easy-elements'),
                    'cube' => esc_html__('Cube', 'easy-elements'),
                    'coverflow' => esc_html__('Coverflow', 'easy-elements'),
                    'flip' => esc_html__('Flip', 'easy-elements'),
                    'cards' => esc_html__('Cards', 'easy-elements'),
                    'creative' => esc_html__('Creative', 'easy-elements'),                                        
                ],
            ]
        );

       $this->add_control(
          'slides_per_view',
          [
              'label' => esc_html__('Slides Per View', 'easy-elements'),
              'type' => \Elementor\Controls_Manager::NUMBER,
              'default' => 3,
          ]
       );

       $this->add_control(
         'slides_per_view_tablet',
         [
             'label' => esc_html__('Slides Per View (Tablet)', 'easy-elements'),
             'type' => \Elementor\Controls_Manager::NUMBER,
             'default' => 2,
         ]
       );

       $this->add_control(
         'slides_per_view_mobile',
         [
             'label' => esc_html__('Slides Per View (Mobile)', 'easy-elements'),
             'type' => \Elementor\Controls_Manager::NUMBER,
             'default' => 1,
         ]
       );

       $this->add_control(
          'space_between',
          [
              'label' => esc_html__('Space Between (px)', 'easy-elements'),
              'type' => \Elementor\Controls_Manager::NUMBER,
              'default' => 20,
          ]
       );

       $this->add_control(
           'pagination',
           [
               'label' => esc_html__('Pagination', 'easy-elements'),
               'type' => \Elementor\Controls_Manager::SELECT,
               'default' => 'none',
               'options' => [
                   'none' => esc_html__('None', 'easy-elements'),
                   'bullets' => esc_html__('Bullets', 'easy-elements'),
                   'fraction' => esc_html__('Fraction', 'easy-elements'),
                   'progressbar' => esc_html__('Progressbar', 'easy-elements'),
               ],
           ]
       );
         
        $this->add_responsive_control(
            'pagination_top_spacing',
            [
                'label' => esc_html__( 'Top Spacing', 'easy-elements' ),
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
                    'pagination' => ['bullets', 'fraction']
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-pagination' => 'top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );  

        $this->add_control(
            'pagination_color',
            [
                'label' => esc_html__( 'Pagination Color', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .swiper-pagination .swiper-pagination-bullet' => 'background: {{VALUE}}',
                    '{{WRAPPER}} .swiper-pagination-progressbar' => 'background: {{VALUE}}',
                    '{{WRAPPER}} .swiper-pagination-fraction' => 'color: {{VALUE}}',
                    
                ],
                'condition' => [
                    'pagination' => ['bullets', 'fraction', 'progressbar']
                ],
            ]
        ); 

        $this->add_control(
            'pagination_active_color',
            [
                'label' => esc_html__( 'Pagination Active Color', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .swiper-pagination .swiper-pagination-bullet-active' => 'background: {{VALUE}}',
                    '{{WRAPPER}} .swiper-pagination-progressbar-fill' => 'background: {{VALUE}}',
                    '{{WRAPPER}} .swiper-pagination-fraction .swiper-pagination-current' => 'color: {{VALUE}}',
                ],
                'condition' => [
                    'pagination' => ['bullets', 'fraction', 'progressbar']
                ],
            ]
        );
        
        $this->add_control(
            'pagination_normal_width',
            [
                'label' => esc_html__( 'Dot Width', 'easy-elements' ),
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
                    '{{WRAPPER}} .swiper-pagination .swiper-pagination-bullet' => 'width: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'pagination' => ['bullets']
                ],
            ]
        );

        $this->add_control(
            'pagination_normal_height',
            [
                'label' => esc_html__( 'Dot Height', 'easy-elements' ),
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
                    '{{WRAPPER}} .swiper-pagination .swiper-pagination-bullet' => 'height: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'pagination' => ['bullets']
                ],
            ]
        );

        $this->add_control(
            'pagination_dot_border_radius',
            [
                'label' => esc_html__( 'Dot Border Radius', 'easy-elements' ),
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
                    '{{WRAPPER}} .swiper-pagination .swiper-pagination-bullet' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'pagination' => ['bullets']
                ],
            ]
        );

        $this->add_control(
            'pagination_active_width',
            [
                'label' => esc_html__( 'Active Dot Width', 'easy-elements' ),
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
                    'pagination' => ['bullets']
                ],
            ]
        );

        $this->add_control(
            'pagination_active_height',
            [
                'label' => esc_html__( 'Active Dot Height', 'easy-elements' ),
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
                    'pagination' => ['bullets']
                ],
            ]
        );

        $this->add_control(
            'pagination_active_border_radius',
            [
                'label' => esc_html__( 'Active Dot Border Radius', 'easy-elements' ),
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
                    'pagination' => ['bullets']
                ],
            ]
        );

        $this->add_control(
           'navigation',
           [
               'label' => esc_html__('Navigation Arrows', 'easy-elements'),
               'type' => \Elementor\Controls_Manager::SWITCHER,
               'label_on' => esc_html__('Show', 'easy-elements'),
               'label_off' => esc_html__('Hide', 'easy-elements'),
               'return_value' => 'yes',
               'default' => 'yes',
           ]
        );

        $this->start_controls_tabs( 'tabs_navigation_style' );

        // Normal tab
        $this->start_controls_tab(
            'tab_navigation_normal',
            [
                'label' => esc_html__( 'Normal', 'easy-elements' ),
                'condition' => [ 'navigation' => 'yes' ],
            ]
        );

        $this->add_control(
            'navigation_color',
            [
                'label' => esc_html__( 'Color', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .swiper-prev' => 'color: {{VALUE}}',                   
                    '{{WRAPPER}} .swiper-prev svg' => 'fill: {{VALUE}}',                   
                    '{{WRAPPER}} .swiper-next' => 'color: {{VALUE}}',                   
                    '{{WRAPPER}} .swiper-next svg' => 'fill: {{VALUE}}',                   
                ],
                'condition' => [ 'navigation' => 'yes' ],
            ]
        );

        $this->add_control(
            'navigation_bgcolor',
            [
                'label' => esc_html__( 'Background Color', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .swiper-prev' => 'background-color: {{VALUE}} !important; border-color: {{VALUE}} !important;',
                    '{{WRAPPER}} .swiper-next' => 'background-color: {{VALUE}} !important; border-color: {{VALUE}} !important;',            
                ],
                'condition' => [ 'navigation' => 'yes' ],
            ]
        );

        $this->add_control(
            'arrow_border_radius_prev',
            [
                'label' => esc_html__('Border Radius Prev', 'easy-elements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-navigation .swiper-prev' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',                    
                    '{{WRAPPER}} .swiper-navigation-top .swiper-prev' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',                    
                    '{{WRAPPER}} .swiper-prev' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'navigation' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'arrow_border_radius_next',
            [
                'label' => esc_html__('Border Radius Next', 'easy-elements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors' => [                    
                    '{{WRAPPER}} .swiper-navigation .swiper-next' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',                    
                    '{{WRAPPER}} .swiper-navigation-top .swiper-next' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',                    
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
                'label' => esc_html__('Width & Height', 'easy-elements'),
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
                'label' => esc_html__('Arrow Horizontal Offset Left', 'easy-elements'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [ 'min' => -400, 'max' => 400, 'step' => 1 ],
                    '%' => [ 'min' => -100, 'max' => 100 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-navigation .swiper-prev' => 'left: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .swiper-prev' => 'left: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .swiper-next' => 'right: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'navigation' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'arrow_left_right_position_right',
            [
                'label' => esc_html__('Arrow Horizontal Offset Right', 'easy-elements'),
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
                'label' => esc_html__('Arrow Vertical Offset', 'easy-elements'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [ 'min' => -400, 'max' => 400, 'step' => 1 ],
                    '%' => [ 'min' => -100, 'max' => 100 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-navigation .swiper-next, {{WRAPPER}} .swiper-navigation .swiper-prev' => 'top: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .swiper-next' => 'top: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .swiper-prev' => 'top: {{SIZE}}{{UNIT}};',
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
                'label' => esc_html__( 'Hover', 'easy-elements' ),
                'condition' => [ 'navigation' => 'yes' ],
            ]
        );

        $this->add_control(
            'navigation_hover_color',
            [
                'label' => esc_html__( 'Color', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .swiper-prev:hover' => 'color: {{VALUE}}',                 
                    '{{WRAPPER}} .swiper-prev:hover svg' => 'fill: {{VALUE}}',                 
                    '{{WRAPPER}} .swiper-next:hover svg' => 'fill: {{VALUE}}',                     
                    '{{WRAPPER}} .swiper-next:hover' => 'color: {{VALUE}}',                     
                ],
                'condition' => [ 'navigation' => 'yes' ],
            ]
        );

        $this->add_control(
            'navigation_hover_bgcolor',
            [
                'label' => esc_html__( 'Background Color', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .swiper-prev:hover' => 'background: {{VALUE}} !important; border-color: {{VALUE}} !important;',
                    '{{WRAPPER}} .swiper-next:hover' => 'background: {{VALUE}} !important; border-color: {{VALUE}} !important;',        
                ],
                'condition' => [ 'navigation' => 'yes' ],
            ]
        );

        $this->end_controls_tab();
        $this->end_controls_tabs();


        $this->add_control(
           'ee_customicon_',
           [
               'label' => esc_html__('Need Custom Icon?', 'easy-elements'),
               'type' => \Elementor\Controls_Manager::SWITCHER,
               'label_on' => esc_html__('Show', 'easy-elements'),
               'label_off' => esc_html__('Hide', 'easy-elements'),
               'return_value' => 'yes',
               'default' => 'no',
           ]
        );

        $this->add_control(
            'arrow_prev_icon',
            [
                'label' => esc_html__( 'Prev Arrow', 'easy-elements' ),
                'type'  => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-chevron-left',
                    'library' => 'fa-solid',
                ],
                'condition' => [
                    'ee_customicon_' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'arrow_next_icon',
            [
                'label' => esc_html__( 'Next Arrow', 'easy-elements' ),
                'type'  => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-chevron-right',
                    'library' => 'fa-solid',
                ],
                'condition' => [
                    'ee_customicon_' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'mousewheel',
            [
                'label' => esc_html__('Enable Mousewheel', 'easy-elements'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'easy-elements'),
                'label_off' => esc_html__('No', 'easy-elements'),
                'return_value' => 'yes',
                'default' => '',
                'description' => esc_html__('Allow navigation with mouse wheel.', 'easy-elements'),
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'slider_section_style',[
                'label' => esc_html__( 'Item Settings', 'easy-elements' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                
            ]
        );

        
        $this->add_control(
            'item_overlay_background_style',[
                'label' => esc_html__( 'Overlay Background', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
                'condition' => [
                    'slider_style' => 'skin-2',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'item_overlay_background',
                'label' => esc_html__( 'Overlay Background', 'easy-elements' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .eel-slider-overlay',
                'condition' => [
                    'slider_style' => 'skin-2',
                ],
            ]
        );

      $this->add_control(
        'item_overlay_background_opacity',
            [
                'label' => esc_html__( 'Overlay Background Opacity', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1,
                        'step' => 0.01,
                    ],
                ],
                'default' => [
                    'size' => 0.3,
                ],
                'selectors' => [
                    '{{WRAPPER}} .eel-slider-overlay' => 'opacity: {{SIZE}};',
                ],
                'condition' => [
                    'slider_style' => 'skin-2',
                ],
            ]
        );


        $this->add_control(
            'hover_overlay_background_style',[
                'label' => esc_html__( 'Hover Overlay Background', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
                'condition' => [
                    'slider_style' => 'skin-2',
                ],
            ]
        );
        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'hover_overlay_background',
                'label' => esc_html__( 'Hover Overlay Background', 'easy-elements' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .eel-image-overlay',
                'condition' => [
                    'slider_style' => 'skin-2',
                ],
            ]
        );

        $this->add_control(
            'slider_meta_title',[
                'label' => esc_html__( 'Title Settings', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'slider_typography',
                'selector' => '{{WRAPPER}} .easy_slider__meta__title',
            ]
        );

        $this->add_control(
            'slider_meta_color',
            [
                'label' => esc_html__( 'Title Color', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easy_slider__meta__title' => 'color: {{VALUE}}',
                ],
            ]
        );
        $this->add_control(
            'slider_meta_title_margin',[
                'label' => esc_html__( 'Title Margin', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .easy_slider__meta__title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_control(
            'slider_meta_description',[
                'label' => esc_html__( 'Read More Settings', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
                'condition' => [
                    'slider_style' => 'default',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'slider_description_typography',
                'selector' => '{{WRAPPER}} .easy_slider__meta__button',
                'condition' => [
                    'slider_style' => 'default',
                ],
            ]
        );

        $this->add_control(
            'slider_meta_description_color',
            [
                'label' => esc_html__( 'Read More Color', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easy_slider__meta__button' => 'color: {{VALUE}}',
                ],
                'condition' => [
                    'slider_style' => 'default',
                ],
            ]
        );

        $this->add_control(
            'slider_image_button_option',[
                'label' => esc_html__( 'Button Settings', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
                'condition' => [
                    'slider_style' => 'skin-2',
                ],
            ]
        );

        $this->add_control(
            'slider_meta_image_button_color',
            [
                'label' => esc_html__( 'Color', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .eel-widget-button' => 'color: {{VALUE}}',
                ],
                'condition' => [
                    'slider_style' => 'skin-2',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'slider_meta_image_button_bgcolor',
                'label' => esc_html__( 'Background', 'easy-elements' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .eel-widget-button',
                'condition' => [
                    'slider_style' => 'skin-2',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'slider_meta_image_button_typography',
                'selector' => '{{WRAPPER}} .eel-widget-button',
                'condition' => [
                    'slider_style' => 'skin-2',
                ],
            ]
        );

        $this->add_control(
            'slider_meta_image_button_margin',[
                'label' => esc_html__( 'Padding', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .eel-widget-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'slider_style' => 'skin-2',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'slider_meta_image_button_border',
                'label' => esc_html__( 'Border', 'easy-elements' ),
                'selector' => '{{WRAPPER}} .eel-widget-button',
                'condition' => [
                    'slider_style' => 'skin-2',
                ],
            ]
        );

        $this->add_control(
            'slider_meta_image_button_border_radius',[
                'label' => esc_html__( 'Border Radius', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .eel-widget-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'slider_style' => 'skin-2',
                ],
            ]
        );

        $this->end_controls_section();

         $this->start_controls_section(
            'section_hover_overlay_style',
            [
                'label' => esc_html__('Hover Overlay', 'easy-elements'),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'hover_style!' => 'default',
                ],
            ]
        );
        $this->add_control(
            'hover_overlay_color',
            [
                'label' => esc_html__( 'Hover Overlay Color', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => 'rgba(0,0,0,0.6)',
                'selectors' => [
                    '{{WRAPPER}} .eel-hover-content' => 'background-color: {{VALUE}};',
                ],                
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'section_hover_icon_style',
            [
                'label' => esc_html__('Hover Icon', 'easy-elements'),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'hover_style' => 'icon',
                ],
            ]
        );
        $this->add_responsive_control(
            'hover_icon_size',
            [
                'label' => esc_html__( 'Size', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [ 'min' => 10, 'max' => 100 ],
                ],
                'default' => [ 'size' => 16 ],
                'selectors' => [
                    '{{WRAPPER}} .eel-hover-icon i' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .eel-hover-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'hover_icon_color',
            [
                'label' => esc_html__( 'Color', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .eel-hover-icon i, {{WRAPPER}} .eel-hover-icon svg, {{WRAPPER}} .eel-hover-icon svg path' => 'color: {{VALUE}}; fill: {{VALUE}};',
                ],
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'section_hover_text_style',
            [
                'label' => esc_html__('Hover Text', 'easy-elements'),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'hover_style' => 'text',
                ],
            ]
        );

        // Color
        $this->add_control(
            'hover_text_color',
            [
                'label' => esc_html__('Color', 'easy-elements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .eel-hover-text span' => 'color: {{VALUE}};',
                ],
            ]
        );

        // Typography
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'hover_text_color_typography',
                'label' => esc_html__('Typography', 'easy-elements'),
                'selector' => '{{WRAPPER}} .eel-hover-text span',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'slider_meta_image_description_style',[
                'label' => esc_html__( 'Description Settings', 'easy-elements' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'slider_style' => 'skin-2',
                ]
            ]
        );
 
        $this->add_control(
            'slider_meta_image_description_margin',[
                'label' => esc_html__( 'Description Margin', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .eel-image-description' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'slider_meta_image_description_color',
            [
                'label' => esc_html__( 'Description Color', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .eel-image-description' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'slider_meta_image_description_typography',
                'selector' => '{{WRAPPER}} .eel-image-description',
            ]
        );

        $this->add_control(
            'slider_meta_image_description_alignment',
            [
                'label' => esc_html__( 'Description Alignment', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__( 'Left', 'easy-elements' ),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__( 'Center', 'easy-elements' ),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__( 'Right', 'easy-elements' ),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .eel-image-description' => 'text-align: {{VALUE}};',
                ],
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'slider_image_center_style',[
                'label' => esc_html__( 'Center Image Settings', 'easy-elements' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'slider_style' => 'skin-2',
                ],
            ]
        );

        $this->add_control(
            'slider_image_center_opacity',[
                'label' => esc_html__( 'Opacity', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1,
                        'step' => 0.1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .eel-image-center-item' => 'opacity: {{SIZE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'slider_image_center_size',
                'label' => esc_html__( 'Image Size', 'easy-elements' ),
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .eel-image-center-item img' => 'width: {{size.width}}{{size.unit}}; height: {{size.height}}{{size.unit}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'slider_image_center_width',
            [
                'label' => esc_html__( 'Width', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'vw' ],
                'range' => [
                    'px' => [
                        'min' => 100,
                        'max' => 1000,
                        'step' => 10,
                    ],
                    '%' => [
                        'min' => 10,
                        'max' => 100,
                        'step' => 1,
                    ],
                    'vw' => [
                        'min' => 10,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => '',
                ],
                'selectors' => [
                    '{{WRAPPER}} .eel-image-center-item img' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'slider_image_center_height',
            [
                'label' => esc_html__( 'Height', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'vh' ],
                'range' => [
                    'px' => [
                        'min' => 100,
                        'max' => 1000,
                        'step' => 10,
                    ],
                    '%' => [
                        'min' => 10,
                        'max' => 100,
                        'step' => 1,
                    ],
                    'vh' => [
                        'min' => 10,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => '',
                ],
                'selectors' => [
                    '{{WRAPPER}} .eel-image-center-item img' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();
    }

    private function get_eligible_templates() {
        $templates = [];

        $posts = get_posts([
            'post_type' => 'elementor_library',
            'posts_per_page' => -1,
            'post_status' => 'publish',
        ]);

        foreach ( $posts as $post ) {
            $templates[ $post->ID ] = $post->post_title;
        }

        return $templates;
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $slider_style = $settings['slider_style'] ?? '';

        if ( empty( $settings['easy_image_ca_list'] ) ) {
            return;
        }       
        include plugin_dir_path( __FILE__ ) . 'slider.php';

        $popup_enabled = isset( $settings['enable_popup'] ) && $settings['enable_popup'] === 'yes';
        $popup_class   = $popup_enabled ? 'eel-popup-enabled-carousel' : '';
        ?>
        
        <div id="<?php echo esc_attr($unique_id); ?>" class="eel-image-carousel swiper eel-all-slider <?php echo esc_attr($popup_class); ?>" <?php echo $slider_data_attributes; ?>>
            <div class="swiper-wrapper">
                <?php                 
                foreach ( $settings['easy_image_ca_list'] as $item ) :
                    $image_id = $item['image']['id'] ?? '';
                    $image_size = isset( $settings['image_size'] ) ? $settings['image_size'] : 'full';
                    $image_data = $image_id ? wp_get_attachment_image_src( $image_id, $image_size ) : '';
                    $alt = $image_id ? get_post_meta( $image_id, '_wp_attachment_image_alt', true ) : '';
                    $title = $image_id ? get_the_title( $image_id ) : '';
                    $description = $item['easy_image_ca_description'] ?? '';
                    $img_hover_effect = $settings['image_hover_effect'] ?? '';
                    $link     = $item['link']['url'] ?? '';
                    $btn_text = $item['easy_image_ca_button_text'] ?? '';
                    $target   = ! empty( $item['link']['is_external'] ) ? ' target="_blank"' : '';
                    $nofollow = ! empty( $item['link']['nofollow'] ) ? ' rel="nofollow"' : '';
                    $center_image = $item['easy_image_center_image']['url'] ?? '';
                    $skin = $settings['slider_style'] ?? 'default';
                    $template_path = plugin_dir_path(__FILE__) . 'skins/' . $skin . '.php';
                    ?>
                    <div class="swiper-slide">
                        <?php if ( isset( $item['content_source'] ) && $item['content_source'] === 'template' && ! empty( $item['content_template'] ) ) {
                                echo \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $item['content_template'] );
                            } else {
                         if ( file_exists( $template_path ) ) {
                            
                            include $template_path;
                            
                        }
                    }
                        ?>                           
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ( $settings['pagination'] !== 'none' ) : ?>
                <div class="swiper-pagination"></div>
            <?php endif; ?>
        </div>
        <?php
            $settings = $this->get_settings_for_display();
            if ( 'yes' === $settings['ee_customicon_'] ) {
                echo '<div class="swiper-navigation">';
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
        $is_default_style = isset($settings['slider_style']) && $settings['slider_style'] === 'default';
        if ( $popup_enabled && $is_default_style ) :
            ?>
            <div class="eel-lightbox-carousel">
                <span class="eel-close">&times;</span>
                <img class="eel-lightbox-image-carousel" src="" alt="">
                <button class="eel-prev">&#10094;</button>
                <button class="eel-next">&#10095;</button>
            </div>
            <?php
        endif;
    }
} 