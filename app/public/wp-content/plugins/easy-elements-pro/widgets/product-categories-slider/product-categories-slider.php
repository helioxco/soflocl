<?php
namespace EasyElements_Elementor\Pro\Widgets;
use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Image_Size;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Easyel_Product_Categories_Slider_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'eel-product-categories-slider';
	}

	public function get_title() {
		return __( 'Product categories Slider', 'easy-elements-pro' );
	}

	public function get_icon() {
		return 'easyicon easyelIcon-process-grid';
	}

	public function get_categories() {
		return [ 'easyelements_category_pro' ];
	}

	public function get_style_depends() {
		return ['eel-product-categories-slider'];
	}

	public function get_keywords()
    {
        return [
            'woo',
            'woocommerce',
            'woo category',
            'woocommerce category',
            'woocommerce category slider',
            'woocommerce slider',
            'slider',
        ];
    }

	protected function register_controls() {
		if (!function_exists('WC')) {
            return;
        }
		// content tab.
		$this->register_content_general_section();
		$this->easyel_advanced_settings();
		$this->easyel_slider_settings_tab();
		$this->easyel_general_style_tab();
		$this->easyel_content_part_style_tab();
		$this->easyel_title_style_tab();
		$this->easyel_desc_style_tab();
		$this->easyel_product_count_style_tabs();
		$this->easyel_image_style_tab();
	}

	/**
	 * Register content general section.
	 *
	 * @access public
	 * @since 4.8.3
	 *
	 * @param boolean $papro_activated  true|false.
	 * @param array   $pro_skins   pro skins.
	 */


   	public function register_content_general_section() {

		$this->start_controls_section(
			'general_section',
			array(
				'label' => __( 'General', 'easy-elements-pro' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'layout_style',
			[
				'label'       => esc_html__( 'Layout Style', 'easy-elements-pro' ),
				'type'           => Controls_Manager::SELECT,
				'options'        => array(
					'easyel-style-default'    => __( 'Default', 'easy-elements-pro' ),
					'easyel-style-1'    => __( 'Style 1', 'easy-elements-pro' ),
					'easyel-style-2'    => __( 'Style 2', 'easy-elements-pro' ),
					'easyel-style-3'    => __( 'Style 3', 'easy-elements-pro' ),
				),
				'default'     => 'easyel-style-default',
				'label_block' => true,
			]
		);

		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			array(
				'name'      => 'thumbnail_image',
				'default'   => 'full',
			)
		);

        $this->add_control(
			'easyel_enable_image_link',
			[
				'label'        => esc_html__('Enable Image Link?', 'easy-elements'),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__('Yes', 'easy-elements'),
				'label_off'    => esc_html__('No', 'easy-elements'),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'easyel_link_new_tab',
			[
				'label'        => esc_html__('Link New Tab?', 'easy-elements'),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__('Yes', 'easy-elements'),
				'label_off'    => esc_html__('No', 'easy-elements'),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->end_controls_section();

		// Query	
		$this->start_controls_section(
            'easyel_product_grid_section', 
            [
            	'label' => esc_html__('Query', 'easy-elements-pro'),
			]
		);

		$this->add_control(
			'easyel_data_source',
			array(
				'label'     => __( 'Data Source', 'easy-elements-pro' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'custom_query',
				'options'   => array(
					'custom_query'     => __( 'Custom Query', 'easy-elements-pro' ),
					'wc_query'     => __( 'Product Query', 'easy-elements-pro' ),
				),
			)
		);

        // Product categories.
		$this->add_control(
			'easyel_product_cat',
			array(
				'label'       => esc_html__( 'Include Categories', 'easy-elements' ),
				'description' => esc_html__( 'List of product categories.', 'easy-elements' ),
				'type'        => 'easyel_autocomplete',
				'search'      => 'easyel_get_taxonomies_by_query',
				'render'      => 'easyel_get_taxonomies_title_by_id',
				'taxonomy'    => 'product_cat',
				'multiple'    => true,
				'label_block' => true,
				'condition'   => array(
					'easyel_data_source' => array('custom_query'),
				),
			)
		);

		$this->add_control(
			'easyel_exclude_categories',
			array(
				'label'       => esc_html__( 'Exclude Categories', 'easy-elements' ),
				'description' => esc_html__( 'List of product categories.', 'easy-elements' ),
				'type'        => 'easyel_autocomplete',
				'search'      => 'easyel_get_taxonomies_by_query',
				'render'      => 'easyel_get_taxonomies_title_by_id',
				'taxonomy'    => 'product_cat',
				'multiple'    => true,
				'label_block' => true,
				'condition'   => array(
					'easyel_data_source' => array('custom_query','wc_query'),
				),
			)
		);

		$this->add_control(
			'hide_empty_categories',
			[
				'label'        => esc_html__( 'Hide empty', 'easy-elements-pro' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'easy-elements-pro' ),
				'label_off'    => esc_html__( 'Hide', 'easy-elements-pro' ),
				'description' => 'Don’t display categories that don’t have any products assigned.',
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);

        $this->add_control(
            'number_categories_page', 
			[
				'label' => esc_html__('Categories Per Page', 'easy-elements-pro'),
				'type' => Controls_Manager::NUMBER,
				'description' => esc_html__( 'Enter the number of categories to display for this element.', 'easy-elements-pro' ),
				'default' => esc_html__(6, 'easy-elements-pro')
            ]
        );

        $this->add_control(
            'product_order_by', 
			[
				'label' => esc_html__('Order By', 'easy-elements-pro'),
				'type' => Controls_Manager::SELECT,
				'default' => 'date',
				'options' => [
					'date' => esc_html__('Date', 'easy-elements-pro'),
					'ID' => esc_html__('ID', 'easy-elements-pro'),
					'title' => esc_html__('Title', 'easy-elements-pro'),
					'modified' => esc_html__('Modified', 'easy-elements-pro'),
					'menu_order' => esc_html__('Menu order', 'easy-elements-pro'),
				],
            ]
        );

        $this->add_control(
            'product_order', [
				'label' => esc_html__('Product Order', 'easy-elements-pro'),
				'type' => Controls_Manager::SELECT,
				'default' => 'desc',
				'options' => [
					'desc' => esc_html__('Desc', 'easy-elements-pro'),
					'asc' => esc_html__('Asc', 'easy-elements-pro')
				]
            ]
        );
		
		$this->end_controls_section();
	}

	public function easyel_advanced_settings() {
		$this->start_controls_section(
			'cat_advanced_section',
			[
				'label' => __( 'Advanced Settings', 'easy-elements-pro' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'title_tag',
			[
				'label'   => __( 'Title HTML Tag', 'easy-elements-pro' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h6',
				'options' => [
					'h1' => 'H1',
					'h2' => 'H2',
					'h3' => 'H3',
					'h4' => 'H4',
					'h5' => 'H5',
					'h6' => 'H6',
				],
			]
		);

		$this->add_control(
			'show_image',
			[
				'label'        => __( 'Show Image', 'easy-elements-pro' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'easy-elements-pro' ),
				'label_off'    => __( 'Hide', 'easy-elements-pro' ),
				'default'      => 'yes',
				'condition'   => [
					'layout_style' => ['easyel-style-default'],
				],
			]
		);

		$this->add_control(
			'title_position',
			[
				'label'   => __( 'Title Position', 'easy-elements-pro' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'above'  => __( 'Above Image', 'easy-elements-pro' ),
					'below'  => __( 'Below Image', 'easy-elements-pro' ),
					'side'   => __( 'Side', 'easy-elements-pro' ),
				],
				'default' => 'below',
				'condition'   => [
					'layout_style' => ['easyel-style-default'],
				],
			]
		);

		$this->add_control(
			'content_position',
			[
				'label'   => __( 'Content Position', 'easy-elements-pro' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'top_posi'  => __( 'Top Position', 'easy-elements-pro' ),
					'bottom_posi'  => __( 'Bottom Position', 'easy-elements-pro' ),
				],
				'default' => 'bottom_posi',
				'condition'   => [
					'layout_style' => ['easyel-style-1','easyel-style-2','easyel-style-3'],
				],
			]
		);
		$this->add_responsive_control(
			'vertical_content_position',
			[
				'label' => __( 'Vertical Position', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px','%','rem','custom'],
				'range' => [
					'px' => ['min' => -500, 'max' => 500],
					'rem'  => ['min' => -100,  'max' => 100],
				],
				'selectors' => [
					'{{WRAPPER}} .easyel-product-categories-slider .easyel-category-item .easyel-cat-content' => 'transform: translateY({{SIZE}}{{UNIT}});',
				],
				'condition'   => [
					'layout_style' => ['easyel-style-1','easyel-style-2'],
				],
			]
		);
		$this->add_responsive_control(
			'hover_vertical_content_position',
			[
				'label' => __( 'Hover Vertical Position', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px','%','rem','custom'],
				'range' => [
					'px' => ['min' => -500, 'max' => 500],
					'rem'  => ['min' => -100,  'max' => 100],
				],
				'selectors' => [
					'{{WRAPPER}} .easyel-product-categories-slider .easyel-category-item:hover .easyel-cat-content' => 'transform: translateY({{SIZE}}{{UNIT}});',
				],
				'separator' => 'after',
				'condition'   => [
					'layout_style' => ['easyel-style-2'],
				],
			]
		);

		$this->add_control(
			'show_description',
			[
				'label'        => __( 'Description', 'easy-elements-pro' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Enable', 'easy-elements-pro' ),
				'label_off'    => __( 'Disable', 'easy-elements-pro' ),
				'default'      => 'no',
			]
		);

		$this->add_control(
			'show_product_count',
			[
				'label'        => __( 'Product Count', 'easy-elements-pro' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Enable', 'easy-elements-pro' ),
				'label_off'    => __( 'Disable', 'easy-elements-pro' ),
				'default'      => 'yes',
			]
		);
		$this->add_control(
			'product_count_text',
			[
				'label' => esc_html__( 'Product Text', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Product', 'easy-elements-pro' ),
			]
		);

		$this->end_controls_section();

	}

	public function easyel_slider_settings_tab() {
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
                        'min' => -1000,
                        'max' => 1000,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => -100,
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
		$this->add_responsive_control(
            'pagination_left_spacing',
            [
                'label' => esc_html__( 'Left Spacing', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ '%', 'px', 'em', 'rem', 'custom' ],
                'range' => [
                    'px' => [
                        'min' => -1000,
                        'max' => 1000,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => -100,
                        'max' => 100,
                    ],
                ],
                'condition' => [
                    'pagination' => ['bullets', 'fraction']
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-pagination' => 'left: {{SIZE}}{{UNIT}};',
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
                    '{{WRAPPER}} .swiper-next' => 'color: {{VALUE}}',                  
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
            'arrow_border_radius',
            [
                'label' => esc_html__('Border Radius', 'easy-elements'),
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

        $this->end_controls_section();
    }

	public function easyel_general_style_tab() {
		$this->start_controls_section(
			'easyel_category_grid_style',
			[
				'label' => __( 'General', 'easy-elements-pro' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'item_alignment',
			[
				'label'   => __( 'Item Alignment', 'easy-elements-pro' ),
				'type'    => Controls_Manager::CHOOSE,
				'options' => [
					'flex-start' => [
						'title' => __( 'Left', 'easy-elements-pro' ),
						'icon'  => 'eicon-align-start-v',
					],
					'center' => [
						'title' => __( 'Center', 'easy-elements-pro' ),
						'icon'  => 'eicon-align-center-v',
					],
					'flex-end' => [
						'title' => __( 'Right', 'easy-elements-pro' ),
						'icon'  => 'eicon-align-end-v',
					],
				],
				'toggle'  => true,
				'default' => 'center',
				'selectors' => [
					'{{WRAPPER}} .easyel-product-categories-slider .easyel-category-item' => 'align-items: {{VALUE}};',
				],
				'condition'   => [
					'layout_style' => ['easyel-style-3'],
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'category_background',
				'types' => [ 'classic', 'gradient',  ],
				'selector' => '{{WRAPPER}} .easyel-product-categories-slider .easyel-category-item',
				'condition'   => [
					'layout_style' => ['easyel-style-1','easyel-style-2','easyel-style-3'],
				],
			]
		);

		$this->add_responsive_control(
			'easyel_box_padding',
			[
				'label' => __( 'Padding', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .easyel-product-categories-slider .easyel-category-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'easyel_box_border_radius',
			[
				'label' => __( 'Border Radius', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .easyel-product-categories-slider .easyel-category-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		
		$this->add_control(
			'cat_overly_options',
			[
				'label' => esc_html__( 'Overly Background Options', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'category_overly_background',
				'types' => [ 'classic', 'gradient',  ],
				'selector' => '{{WRAPPER}} .easyel-product-categories-slider .easyel-category-item .easyel-overly-bg',
			]
		);

		$this->end_controls_section();
	}

	public function easyel_content_part_style_tab() {
		$this->start_controls_section(
			'easyel_cat_content_style',
			[
				'label' => __( 'Content Part', 'easy-elements-pro' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'cat_content_background',
				'types' => [ 'classic', 'gradient',  ],
				'selector' => '{{WRAPPER}} .easyel-product-categories-slider .easyel-cat-content',
			]
		);

		$this->add_responsive_control(
			'easyel_cat_content_margin',
			[
				'label' => __( 'Margin', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .easyel-product-categories-slider .easyel-cat-content' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'easyel_cat_content_padding',
			[
				'label' => __( 'Padding', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .easyel-product-categories-slider .easyel-cat-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'easyel_cat_border_radius',
			[
				'label' => __( 'Border Radius', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .easyel-product-categories-slider .easyel-cat-content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'content_alignment',
			[
				'label'   => __( 'Content Alignment', 'easy-elements-pro' ),
				'type'    => Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => __( 'Left', 'easy-elements-pro' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [
						'title' => __( 'Center', 'easy-elements-pro' ),
						'icon'  => 'eicon-text-align-center',
					],
					'right' => [
						'title' => __( 'Right', 'easy-elements-pro' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'toggle'  => true,
				'default' => 'center',
				'selectors' => [
					'{{WRAPPER}} .easyel-product-categories-slider .easyel-category-item' => 'text-align: {{VALUE}};',
				],
			]
		);
		$this->end_controls_section();
	}

	public function easyel_title_style_tab() {
		$this->start_controls_section(
			'easyel_title_style_section',
			[
				'label' => __( 'Category Title', 'easy-elements-pro' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'easyel_title_color',
			[
				'label' => __( 'Title Color', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-category-item .easyel-title a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'easyel_title_hover_color',
			[
				'label' => __( 'Hover Color', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-category-item .easyel-title a:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'easyel_title_typography',
				'selector' => '{{WRAPPER}} .easyel-category-item .easyel-title, {{WRAPPER}} .easyel-category-item .easyel-title a',
			]
		);

		$this->add_responsive_control(
			'easyel_title_margin',
			[
				'label' => __( 'Title Margin', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'default' => [
					'top' => '',
					'right' => '',
					'bottom' => '8',
					'left' => '',
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .easyel-category-item .easyel-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	public function easyel_desc_style_tab() {
		$this->start_controls_section(
			'easyel_description_style_section',
			[
				'label' => __( 'Description', 'easy-elements-pro' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => ['show_description' => 'yes'],
			]
		);

		$this->add_control(
			'easyel_desc_color',
			[
				'label' => __( 'Text Color', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-category-item .easyel-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'easyel_deschover_color',
			[
				'label' => __( 'Hover Text Color', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-category-item .easyel-desc:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'easyel_desc_typography',
				'selector' => '{{WRAPPER}} .easyel-category-item .easyel-desc',
			]
		);

		$this->add_responsive_control(
			'easyel_desc_margin',
			[
				'label' => __( 'Margin', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .easyel-category-item .easyel-desc' => 
						'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_section();
	}

	public function easyel_product_count_style_tabs() {
		$this->start_controls_section(
			'easyel_product_count_style_section',
			[
				'label' => __( 'Product Count', 'easy-elements-pro' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => ['show_product_count' => 'yes']
			]
		);

		$this->add_control(
			'easyel_product_count_color',
			[
				'label' => __( 'Text Color', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-category-item .easyel-product-count' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'easyel_product_hover_count_color',
			[
				'label' => __( 'Hover Text Color', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-category-item .easyel-product-count:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'easyel_product_count_typography',
				'selector' => '{{WRAPPER}} .easyel-category-item .easyel-product-count',
			]
		);

		$this->add_responsive_control(
			'easyel_product_count_margin',
			[
				'label' => __( 'Margin', 'easy-elements-pro' ),
				'type'  => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .easyel-category-item .easyel-product-count' => 
					'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_section();

	}

	public function easyel_image_style_tab() {
		$this->start_controls_section(
			'easyel_cat_image_style',
			[
				'label' => esc_html__('Image', 'easy-elements-pro'),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => ['show_image' => 'yes'],
			]
		);
		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'cat_image_background',
				'types' => [ 'classic', 'gradient'],
				'selector' => '{{WRAPPER}} .easyel-category-item .easyel-cat-image',
			]
		);

		$this->add_responsive_control(
			'easyel_cat_image_width',
			[
				'label' => __('Width', 'easy-elements-pro'),
				'type' => Controls_Manager::SLIDER,
				'size_units' => ['px', '%'],
				'range' => [
					'px' => ['min' => 20, 'max' => 300],
					'%'  => ['min' => 5,  'max' => 100],
				],
				'selectors' => [
					'{{WRAPPER}} .easyel-category-item .easyel-cat-image' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'easyel_cat_image_height',
			[
				'label' => __('Height', 'easy-elements-pro'),
				'type' => Controls_Manager::SLIDER,
				'size_units' => ['px', '%'],
				'range' => [
					'px' => ['min' => 20, 'max' => 300],
					'%'  => ['min' => 5,  'max' => 100],
				],
				'selectors' => [
					'{{WRAPPER}} .easyel-category-item .easyel-cat-image' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'easyel_cat_image_padding',
			[
				'label' => __( 'Padding', 'easy-elements-pro' ),
				'type'  => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .easyel-category-item .easyel-cat-image' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'easyel_cat_image_radius',
			[
				'label' => __( 'Border Radius', 'easy-elements-pro' ),
				'type'  => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .easyel-category-item .easyel-cat-image, {{WRAPPER}} .easyel-category-item .easyel-cat-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'easyel_cat_image_hover_effect',
			[
				'label' => __('Hover Effect', 'easy-elements-pro'),
				'type' => Controls_Manager::SELECT,
				'default' => 'zoom_in',
				'options' => [
					'none'     => __('None', 'easy-elements-pro'),
					'zoom_in'  => __('Zoom In', 'easy-elements-pro'),
					'zoom_out' => __('Zoom Out', 'easy-elements-pro'),
				],
			]
		);

		$this->add_control(
			'easyel_cat_image_hover_scale',
			[
				'label' => __('Hover Scale', 'easy-elements-pro'),
				'type' => Controls_Manager::SLIDER,
				'range' => [
					'px' => ['min' => 0.5, 'max' => 2, 'step' => 0.01],
				],
				'selectors' => [
					'{{WRAPPER}} .easyel-category-item:hover .easyel-cat-image img' => 'transform: scale({{SIZE}});',
				],
				'condition' => [
					'easyel_cat_image_hover_effect!' => 'none',
				],
			]
		);

		$this->add_control(
			'easyel_cat_image_transition',
			[
				'label' => __('Transition Duration', 'easy-elements-pro'),
				'type' => Controls_Manager::SLIDER,
				'range' => [
					'px' => ['min' => 0.1, 'max' => 2, 'step' => 0.01],
				],
				'selectors' => [
					'{{WRAPPER}} .easyel-category-item .easyel-cat-image img' => 'transition: transform {{SIZE}}s ease, filter {{SIZE}}s ease;',
				],
			]
		);
		$this->end_controls_section();

	}

	protected function render()
	{
		if ( ! function_exists('WC') ) {
			return;
		}

		$settings = $this->get_settings_for_display();
		$layout_style = $settings['layout_style'];

		$args = [
			'taxonomy'   => 'product_cat',
			'hide_empty' => ($settings['hide_empty_categories'] === 'yes'),
			'orderby'    => $settings['product_order_by'],
			'order'      => strtoupper($settings['product_order']),
			'number'     => $settings['number_categories_page'],
		];
		
		if ( !empty($settings['easyel_product_cat']) ) {
			$args['include'] = $settings['easyel_product_cat'];
		}

		if ( !empty($settings['easyel_exclude_categories']) ) {
			$args['exclude'] = $settings['easyel_exclude_categories'];
		}

		$terms = get_terms($args);
		if ( empty($terms) || is_wp_error($terms) ) {
			echo "<p>No categories found.</p>";
			return;
		}

		$thumb_size = $settings['thumbnail_image_size'];
		$cat_image_hover_effect = $settings['easyel_cat_image_hover_effect'];
		$tag = $settings['title_tag'];
		
		include plugin_dir_path( __FILE__ ) . 'slider.php';
?>

		<div id="<?php echo esc_attr( $unique_id ); ?>" class="easyel-product-categories-slider woocommerce swiper eel-all-slider" <?php echo $slider_data_attributes; ?>>
			<div class="swiper-wrapper easyel-category-slider <?php echo esc_attr( $layout_style )?>">
				<?php foreach ( $terms as $term ):
					$thumbnail_id = get_term_meta( $term->term_id, 'thumbnail_id', true );
					$image_url = $thumbnail_id ? wp_get_attachment_image_url( $thumbnail_id, $thumb_size ) : wc_placeholder_img_src();

					$link = get_term_link($term);
					$open_new_tab = ($settings['easyel_link_new_tab'] === 'yes') ? 'target="_blank"' : '';
					$product_count_text = !empty($settings['product_count_text']) ? $settings['product_count_text'] : '';

					if($layout_style):
						$file_name = str_replace( 'easyel-', '', $layout_style);
						include plugin_dir_path(__FILE__) . 'skins/' . $file_name . '.php';
					endif;

				endforeach; ?>
			</div>
		</div>
		<?php if ( $settings['pagination'] !== 'none' ) : ?>
            <div class="easyel-product-cat-slider-pagination swiper-pagination"></div>
        <?php endif; ?>
		<?php 
			echo '<div class="easyel-product-cat-slider-navigation">';                                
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
			echo '</div>';
        ?>
		<?php 

	}
}