<?php
use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Image_Size;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Easyel_Product_Collection_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'eel-product-collection';
	}

	public function get_title() {
		return __( 'Product Collection', 'easy-elements-pro' );
	}

	public function get_icon() {
		return 'easyicon easyelIcon-process-grid';
	}

	public function get_categories() {
		return [ 'easyelements_category_pro' ];
	}

    public function get_style_depends() {
		return [ 'eel-product-collection' ];
	}

	public function get_keywords()
    {
        return [
            'woo',
            'woocommerce',
            'woo product collection',
			'woocommerce collection',
            'woocommerce product collection',
            'product',
            'collection',
        ];
    }

    //=========== Serial based Control Register  ===========//
    protected function register_controls() {
		if ( !function_exists('WC') ) return ;

		// content tab.
		$this->register_content_general_section();
        // style tab.
		$this->easyel_general_style_tab();
        $this->easyel_image_style_tab();
		$this->easyel_content_part_style_tab();
		$this->easyel_title_style_tab();
		$this->easyel_desc_style_tab();
		$this->easyel_discount_style_tab();
		$this->easyel_button_style_tab();
	}

    //=========== Register content section ===========//
    public function register_content_general_section() {
        // General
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
                        'style-default'  => __( 'Default', 'easy-elements-pro' ),
                        'style-1'    => __( 'Style 1', 'easy-elements-pro' ),
                        'style-2'    => __( 'Style 2', 'easy-elements-pro' ),
                        'style-3'    => __( 'Style 3', 'easy-elements-pro' ),
                    ),
                    'default'     => 'style-default',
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
                'easyel_enable_wrapper_link',
                [
                    'label'        => esc_html__('Enable Wrapper Link?', 'easy-elements'),
                    'type'         => \Elementor\Controls_Manager::SWITCHER,
                    'label_on'     => esc_html__('Yes', 'easy-elements'),
                    'label_off'    => esc_html__('No', 'easy-elements'),
                    'return_value' => 'yes',
                    'default'      => 'no',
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
                        'layout_style' => ['style-1','style-3'],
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
                        '%'  => ['min' => -100,  'max' => 100],
                        'rem'  => ['min' => -100,  'max' => 100],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .easyel-collection-item .easyel-collection-content' => 'transform: translateY({{SIZE}}{{UNIT}});',
                    ],
                    'condition'   => [
                        'layout_style' => ['style-1','style-3'],
                    ],
                ]
            );
            $this->add_responsive_control(
                'horizontal_content_position',
                [
                    'label' => __( 'Horizontal Position', 'easy-elements-pro' ),
                    'type' => \Elementor\Controls_Manager::SLIDER,
                    'size_units' => [ 'px','%','rem','custom'],
                    'range' => [
                        'px' => ['min' => -500, 'max' => 500],
                        '%'  => ['min' => -100,  'max' => 100],
                        'rem'  => ['min' => -100,  'max' => 100],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .easyel-collection-item .easyel-collection-content' => 'transform: translateX({{SIZE}}{{UNIT}});',
                    ],
                    'condition'   => [
                        'layout_style' => ['style-1','style-3'],
                    ],
                ]
            );
            $this->add_control(
                'content_direction',
                [
                    'label'   => __( 'Content Direction', 'easy-elements-pro' ),
                    'type'    => Controls_Manager::SELECT,
                    'options' => [
                        'column'  => __( 'Column', 'easy-elements-pro' ),
                        'column-reversed'  => __( 'Column Reversed', 'easy-elements-pro' ),
                    ],
                    'default' => 'column',
                    'condition'   => [
                        'layout_style' => ['style-2'],
                    ],
                ]
            );
		$this->end_controls_section();

		// Content Section	
		$this->start_controls_section(
            'easyel_product_content_section', 
            [
            	'label' => esc_html__('Content Section', 'easy-elements-pro'),
			]
		 );
            $this->add_control(
                'collection_type',
                [
                    'label' => __( 'Collection Type', 'easy-elements-pro' ),
                    'type' => \Elementor\Controls_Manager::SELECT,
                    'options' => [
                        'product' => __( 'Product', 'easy-elements-pro' ),
                        'category' => __( 'Category', 'easy-elements-pro' ),
                        'custom' => __( 'Custom', 'easy-elements-pro' ),
                    ],
                    'default' => 'custom',
                ]
            ); 
            // Product Select
            $this->add_control(
                'selected_product',
                [
                    'label' => __( 'Select Product', 'easy-elements-pro' ),
                    'type' => \Elementor\Controls_Manager::SELECT2,
                    'options' => $this->easyel_product_list(),
                    'label_block' => true,
                    'condition' => [
                        'collection_type' => 'product',
                    ],
                ]
            );
            // Category Select
            $this->add_control(
                'selected_category',
                [
                    'label' => __( 'Select Category', 'easy-elements-pro' ),
                    'type' => \Elementor\Controls_Manager::SELECT2,
                    'options' => $this->easyel_product_categories(),
                    'label_block' => true,
                    'condition' => [
                        'collection_type' => 'category',
                    ],
                ]
            );
            $this->add_control(
                'custom_thumb_image',
                [
                    'label' => esc_html__('Custom Image', 'easy-elements'),
                    'type' => \Elementor\Controls_Manager::MEDIA,
                    'default' => [
                        'url' => \Elementor\Utils::get_placeholder_image_src(),
                    ],
                    'dynamic' => [
                        'active' => true,
                    ],
                    'condition' => [
                        'collection_type' => 'custom',
                    ],
                ]
            );
            $this->add_control(
                'title_text',
                [
                    'label' => __( 'Title', 'easy-elements-pro' ),
                    'type' => \Elementor\Controls_Manager::TEXT,
                    'default' => 'Collection Title',
                    'label_block' => true,
                    'dynamic' => [
                        'active' => true,
                    ],
                    'condition' => [
                        'collection_type' => 'custom',
                    ],
                ]
            );
            $this->add_control(
                'desc_text',
                [
                    'label' => __( 'Description', 'easy-elements-pro' ),
                    'type' => \Elementor\Controls_Manager::TEXTAREA,
                    'dynamic' => [
                        'active' => true,
                    ],
                ]
            );
            $this->add_control(
                'discount_text',
                [
                    'label' => __( 'Discount', 'easy-elements-pro' ),
                    'type' => \Elementor\Controls_Manager::TEXTAREA,
                    'default' => '50% Discount',
                    'dynamic' => [
                        'active' => true,
                    ],
                ]
            );
            $this->add_control(
                'button_text',
                [
                    'label' => __( 'Button Text', 'easy-elements-pro' ),
                    'type' => \Elementor\Controls_Manager::TEXT,
                    'default' => 'Shop Now',
                    'dynamic' => [
                        'active' => true,
                    ],
                ]
            );
            $this->add_control(
                'button_url',
                [
                    'label' => __( 'Button Url', 'easy-elements-pro' ),
                    'type' => \Elementor\Controls_Manager::URL,
                    'description' => 'Enter url to change collection default url.',
                    'default' => [
                        'url' => '',
                        'is_external' => false,
                        'nofollow' => false,
                    ],
                ]
            );
            $this->add_control(
                'button_icon',
                [
                    'label' => esc_html__( 'Button Icon', 'easy-elements-pro' ),
                    'type' => \Elementor\Controls_Manager::ICONS,
                ]
            );
            $this->add_control(
                'icon_position',
                [
                    'label'   => __( 'Icon Position', 'easy-elements-pro' ),
                    'type'    => \Elementor\Controls_Manager::SELECT,
                    'default' => 'after',
                    'options' => [
                        'after' => 'After',
                        'before' => 'Before',
                    ],
                ]
            );
            $this->add_control(
                'title_tag',
                [
                    'label'   => __( 'Title HTML Tag', 'easy-elements-pro' ),
                    'type'    => \Elementor\Controls_Manager::SELECT,
                    'default' => 'h4',
                    'options' => [
                        'h1' => 'H1',
                        'h2' => 'H2',
                        'h3' => 'H3',
                        'h4' => 'H4',
                        'h5' => 'H5',
                        'h6' => 'H6',
                        'div' => 'div',
                        'span' => 'span',
                        'p' => 'p',
                    ],
                    'separator' => 'before',
                ]
            );
		$this->end_controls_section();
	}

    //=========== Style section ===========//
    // General Style 
    public function easyel_general_style_tab() {
		$this->start_controls_section(
			'easyel_collection_style',
			[
				'label' => __( 'General', 'easy-elements-pro' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'category_background',
				'types' => [ 'classic', 'gradient',  ],
				'selector' => '{{WRAPPER}} .easyel-product-collection .easyel-collection-item',
			]
		);

		$this->add_responsive_control(
			'easyel_box_padding',
			[
				'label' => __( 'Padding', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .easyel-product-collection .easyel-collection-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .easyel-product-collection .easyel-collection-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
				'selector' => '{{WRAPPER}} .easyel-product-collection .easyel-collection-item .easyel-overly-bg',
			]
		);

		$this->end_controls_section();
	}
    // Image Style 
    public function easyel_image_style_tab() {
		$this->start_controls_section(
			'easyel_cat_image_style',
			[
				'label' => esc_html__('Image', 'easy-elements-pro'),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'cat_image_background',
				'types' => [ 'classic', 'gradient'],
				'selector' => '{{WRAPPER}} .easyel-collection-item .easyel-collection-image',
			]
		);

		$this->add_responsive_control(
			'easyel_cat_image_width',
			[
				'label' => __('Width', 'easy-elements-pro'),
				'type' => Controls_Manager::SLIDER,
				'size_units' => ['px', '%'],
				'range' => [
					'px' => ['min' => 20, 'max' => 500],
				],
				'selectors' => [
					'{{WRAPPER}} .easyel-collection-item .easyel-collection-image' => 'width: {{SIZE}}{{UNIT}};',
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
					'px' => ['min' => 20, 'max' => 500],
				],
				'selectors' => [
					'{{WRAPPER}} .easyel-collection-item .easyel-collection-image' => 'height: {{SIZE}}{{UNIT}};',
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
					'{{WRAPPER}} .easyel-collection-item .easyel-collection-image' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .easyel-collection-item .easyel-collection-image, {{WRAPPER}} .easyel-collection-item .easyel-collection-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .easyel-collection-item:hover .easyel-collection-image img' => 'transform: scale({{SIZE}});',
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
					'{{WRAPPER}} .easyel-collection-item .easyel-collection-image img' => 'transition: transform {{SIZE}}s ease, filter {{SIZE}}s ease;',
				],
			]
		);
		$this->end_controls_section();

	}
    // Content Part 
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
				'selector' => '{{WRAPPER}} .easyel-product-collection .easyel-collection-content',
			]
		);

		$this->add_responsive_control(
			'easyel_cat_content_margin',
			[
				'label' => __( 'Margin', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .easyel-product-collection .easyel-collection-content' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .easyel-product-collection .easyel-collection-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .easyel-product-collection .easyel-collection-content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
				'selectors' => [
					'{{WRAPPER}} .easyel-product-collection .easyel-collection-item' => 'text-align: {{VALUE}};',
				],
			]
		);
		$this->end_controls_section();
	}
    // Title Style 
    public function easyel_title_style_tab() {
		$this->start_controls_section(
			'easyel_title_style_section',
			[
				'label' => __( 'Title', 'easy-elements-pro' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'easyel_title_color',
			[
				'label' => __( 'Color', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-collection-item .easyel-collection-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'easyel_title_typography',
				'selector' => '{{WRAPPER}} .easyel-collection-item .easyel-collection-title',
			]
		);
		$this->add_responsive_control(
			'easyel_title_margin',
			[
				'label' => __( 'Margin', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .easyel-collection-item .easyel-collection-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}
    // Description Style 
    public function easyel_desc_style_tab() {
		$this->start_controls_section(
			'easyel_description_style_section',
			[
				'label' => __( 'Description', 'easy-elements-pro' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'easyel_desc_color',
			[
				'label' => __( 'Color', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-collection-item .easyel-collection-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'easyel_desc_typography',
				'selector' => '{{WRAPPER}} .easyel-collection-item .easyel-collection-desc',
			]
		);

		$this->add_responsive_control(
			'easyel_desc_margin',
			[
				'label' => __( 'Margin', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .easyel-collection-item .easyel-collection-desc' => 
						'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
        $this->add_responsive_control(
            'easyel_desc_padding',
            [
                'label' => __( 'Padding', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .easyel-collection-item .easyel-collection-desc' => 
                        'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'easyel_desc_border_radius',
            [
                'label' => __( 'Border Radius', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .easyel-collection-item .easyel-collection-desc' => 
                        'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'easyel_desc_border',
                'selector' => '{{WRAPPER}} .easyel-collection-item .easyel-collection-desc',
            ]
        );
		$this->end_controls_section();
	}
    // Discount Style 
    public function easyel_discount_style_tab() {
		$this->start_controls_section(
			'easyel_discount_style_section',
			[
				'label' => __( 'Discount', 'easy-elements-pro' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'easyel_discount_color',
			[
				'label' => __( 'Color', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-collection-item .easyel-collection-discount' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'easyel_discount_bg_color',
			[
				'label' => __( 'Background Color', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-collection-item .easyel-collection-discount' => 'background: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'easyel_discount_typography',
				'selector' => '{{WRAPPER}} .easyel-collection-item .easyel-collection-discount',
			]
		);

		$this->add_responsive_control(
			'easyel_discount_margin',
			[
				'label' => __( 'Margin', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .easyel-collection-item .easyel-collection-discount' => 
						'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'easyel_discount_padding',
			[
				'label' => __( 'Padding', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .easyel-collection-item .easyel-collection-discount' => 
						'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'easyel_discount_border_radius',
			[
				'label' => __( 'Border Radius', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .easyel-collection-item .easyel-collection-discount' => 
						'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name' => 'easyel_discount_border',
				'selector' => '{{WRAPPER}} .easyel-collection-item .easyel-collection-discount',
			]
		);
        $this->add_responsive_control(
            'discount_vertical_position',
            [
                'label' => __( 'Vertical Position', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px','%','rem','custom'],
                'range' => [
                    'px' => ['max' => 500],
                ],
                'selectors' => [
                    '{{WRAPPER}} .easyel-collection-item .easyel-collection-discount' => 'top: {{SIZE}}{{UNIT}};',
                ],
                'condition'   => [
                    'layout_style' => ['style-default','style-3'],
                ],
            ]
        );
        $this->add_responsive_control(
            'discount_horizontal_position',
            [
                'label' => __( 'Horizontal Position', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px','%','rem','custom'],
                'range' => [
                    'px' => ['max' => 500],
                ],
                'selectors' => [
                    '{{WRAPPER}} .easyel-collection-item .easyel-collection-discount' => 'left: {{SIZE}}{{UNIT}};',
                ],
                'condition'   => [
                    'layout_style' => ['style-default','style-3'],
                ],
            ]
        );
		$this->end_controls_section();
	}
    // Button Style 
    public function easyel_button_style_tab() {
		$this->start_controls_section(
			'easyel_btn_style_section',
			[
				'label' => __( 'Button', 'easy-elements-pro' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'easyel_btn_typography',
				'selector' => '{{WRAPPER}} .easyel-collection-item .easyel-collection-discount',
			]
		);
        $this->start_controls_tabs( 'tabs_button_style' );
            /* ---------- NORMAL ---------- */
            $this->start_controls_tab(
                'easyel_btn_normal',
                [
                    'label' => __( 'Normal', 'easy-elements' ),
                ]
             );
                $this->add_control(
                    'easyel_btn_color',
                    [
                        'label' => __( 'Color', 'easy-elements-pro' ),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .easyel-collection-item .easyel-collection-btn' => 'color: {{VALUE}};',
                        ],
                    ]
                );
                $this->add_control(
                    'easyel_btn_bg_color',
                    [
                        'label' => __( 'Background Color', 'easy-elements-pro' ),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .easyel-collection-item .easyel-collection-btn' => 'background: {{VALUE}};',
                        ],
                    ]
                );
                $this->add_responsive_control(
                    'easyel_btn_margin',
                    [
                        'label' => __( 'Margin', 'easy-elements-pro' ),
                        'type' => \Elementor\Controls_Manager::DIMENSIONS,
                        'size_units' => [ 'px', '%', 'em' ],
                        'selectors' => [
                            '{{WRAPPER}} .easyel-collection-item .easyel-collection-btn' => 
                                'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                        ],
                    ]
                );
                $this->add_responsive_control(
                    'easyel_btn_padding',
                    [
                        'label' => __( 'Padding', 'easy-elements-pro' ),
                        'type' => \Elementor\Controls_Manager::DIMENSIONS,
                        'size_units' => [ 'px', '%', 'em' ],
                        'selectors' => [
                            '{{WRAPPER}} .easyel-collection-item .easyel-collection-btn' => 
                                'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                        ],
                    ]
                );
                $this->add_responsive_control(
                    'easyel_btn_border_radius',
                    [
                        'label' => __( 'Border Radius', 'easy-elements-pro' ),
                        'type' => \Elementor\Controls_Manager::DIMENSIONS,
                        'size_units' => [ 'px', '%', 'em' ],
                        'selectors' => [
                            '{{WRAPPER}} .easyel-collection-item .easyel-collection-btn' => 
                                'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                        ],
                    ]
                );
                $this->add_group_control(
                    \Elementor\Group_Control_Border::get_type(),
                    [
                        'name' => 'easyel_btn_border',
                        'selector' => '{{WRAPPER}} .easyel-collection-item .easyel-collection-btn',
                    ]
                );
            $this->end_controls_tab();
            /* ---------- HOVER ---------- */
            $this->start_controls_tab(
                'easyel_btn_hover',
                [
                    'label' => __( 'Hover', 'easy-elements' ),
                ]
             );
                $this->add_control(
                    'easyel_btn_hover_color',
                    [
                        'label' => __( 'Hover Color', 'easy-elements' ),
                        'type'  => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .easyel-collection-item .easyel-collection-btn:hover' => 'color: {{VALUE}};',
                        ],
                    ]
                );
                $this->add_control(
                    'easyel_btn_hover_bg',
                    [
                        'label' => __( 'Hover Background', 'easy-elements' ),
                        'type'  => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .easyel-collection-item .easyel-collection-btn:hover' => 'background-color: {{VALUE}};',
                        ],
                    ]
                );
                $this->add_control(
                    'easyel_btn_hover_border_color',
                    [
                        'label' => __( 'Hover Border Color', 'easy-elements' ),
                        'type'  => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .easyel-collection-item .easyel-collection-btn:hover' => 'border-color: {{VALUE}};',
                        ],
                    ]
                );
            $this->end_controls_tab();
        $this->end_controls_tabs();	

        /* ======== ICON STYLES ======== */
        $this->add_control(
            'easyel_btn_icon_heading',
            [
                'label' => __( 'Icon', 'easy-elements' ),
                'type'  => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );
        $this->add_responsive_control(
            'easyel_btn_icon_size',
            [
                'label' => __( 'Icon Size', 'easy-elements' ),
                'type'  => \Elementor\Controls_Manager::SLIDER,
                'selectors' => [
                    '{{WRAPPER}} .easyel-collection-item .easyel-collection-btn i' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .easyel-collection-item .easyel-collection-btn svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'easyel_btn_icon_spacing',
            [
                'label' => __( 'Icon Spacing', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .easyel-collection-item .easyel-collection-btn-icon' => 
                        'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

		$this->end_controls_section();
	}
    

    //=========== Render section ===========//
    protected function render() {

        if ( ! function_exists( 'WC' ) ) return;

        $settings = $this->get_settings_for_display();
		$layout_style   = $settings['layout_style'];
        $thumb_size     = $settings['thumbnail_image_size'];
        
        // Common Data 
        $title_tag      = $settings['title_tag'];
        $desc_text      = !empty($settings['desc_text']) ? $settings['desc_text'] : '';
        $discount       = !empty($settings['discount_text']) ? $settings['discount_text'] : '';
        $button_text    = !empty($settings['button_text']) ? $settings['button_text'] : '';
        $icon_position  = $settings['icon_position'];
        $cat_image_hover_effect = $settings['easyel_cat_image_hover_effect'];
        
        $wrapper_link = ( $settings['easyel_enable_wrapper_link'] === 'yes' );

        $button_icon = '';
        if ( ! empty( $settings['button_icon']['value'] ) ) {
            ob_start();
            \Elementor\Icons_Manager::render_icon(
                $settings['button_icon'],
                [ 'aria-hidden' => 'true' ]
            );
            $button_icon = '<span class="easyel-collection-btn-icon">'.ob_get_clean().'</span>';
        }
        $item_data = [
            'title'       => !empty($settings['title_text']) ? $settings['title_text'] : '',
            'link'        => !empty($settings['button_url']['url']) ? $settings['button_url']['url'] : '',
            'image'       => !empty($item['custom_thumb_image']['url']) ? $item['custom_thumb_image']['url'] : wc_placeholder_img_src(),
        ];
        ?>
        <div class="easyel-product-collection-wrapper">
            <div class="easyel-product-collection easyel-<?php echo esc_attr($layout_style );?>">
                <?php 
                    // Conditional Logic By Data 
                    if ( $settings['collection_type'] === 'product' && !empty($settings['selected_product']) ) {
                        $product = wc_get_product($settings['selected_product']);
                        if ( $product ) {
                            $item_data['title'] = $item_data['title'] ?: $product->get_name();
                            $item_data['link']  = $item_data['link'] ?: get_permalink($product->get_id());
                            $item_data['image'] = get_the_post_thumbnail_url($product->get_id(), $thumb_size) ?: wc_placeholder_img_src();
                        }

                    } elseif ( $settings['collection_type'] === 'category' && !empty($settings['selected_category']) ) {
                        $term = get_term( $settings['selected_category'], 'product_cat' );
                        if ( $term && !is_wp_error($term) ) {
                            $item_data['title'] = $item_data['title'] ?: $term->name;
                            $item_data['link']  = $item_data['link'] ?: get_term_link($term);
                            $thumbnail_id = get_term_meta( $term->term_id, 'thumbnail_id', true );
                            $item_data['image'] = $thumbnail_id ? wp_get_attachment_image_url($thumbnail_id, $thumb_size) : wc_placeholder_img_src();
                        }
                    }
                    // output skins
                    if ( $layout_style ) {
                        include plugin_dir_path(__FILE__) . 'skins/' . $layout_style . '.php';
                    }
                ?>
            </div>
        </div>
        <?php 
    }
  
    //=========== Helper Function ===========//
     private function easyel_product_list() {
        $options = [];
        $products = get_posts([
			'post_type'      => 'product',
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'orderby'        => 'title',
			'order'          => 'ASC',
		]);
        
        if (!empty($products)) {
            foreach ( $products as $product ) {
                $options[ $product->ID ] = $product->post_title;
            }
        }
        return $options;
    }

    private function easyel_product_categories() {
        $terms = get_terms([
            'taxonomy'   => 'product_cat',
            'hide_empty' => false,
        ]);

        if ( is_wp_error( $terms ) || empty( $terms ) ) {
            return []; 
        }
        $options = [];
        foreach ( $terms as $term ) {
            $options[ $term->term_id ] = $term->name;
        }       
        return $options;
    }
}