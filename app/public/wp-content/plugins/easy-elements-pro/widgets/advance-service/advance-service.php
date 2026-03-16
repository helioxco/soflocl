<?php
namespace EasyElements_Elementor\Pro\Widgets;
use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Background;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Easyel_Advance_Service_Widget extends \Elementor\Widget_Base {

	

	public function get_name() {
		return 'eel-advance-service';
	}

	public function get_title() {
		return __( 'Advance Service', 'easy-elements-pro' );
	}

	public function get_icon() {
		return 'easyicon easyelIcon-service-list';
	}

	public function get_categories() {
		return [ 'easyelements_category' ];
	}

	public function get_keywords() {
        return [ 'service', 'advance service', 'link', 'click', 'text' ];
    }

	public function get_style_depends() {
        return [
            'eel-advance-service',
        ];
    }

	public function get_script_depends() {
        return [
            'eel-advance-service',
        ];
    }

	protected function register_controls() {

		$this->start_controls_section(
			'skin_sections',
			[
				'label' => __( 'Service Skin', 'easy-elements-pro' ),
			]
		);

		$this->add_control(
			'skin_style',
			[
				'label' => __( 'Select Skin', 'easy-elements-pro' ),
				'type' => Controls_Manager::SELECT,
				'options' => [
					'skin1' => __( 'Skin 1', 'easy-elements-pro' ),
					'skin2' => __( 'Skin 2', 'easy-elements-pro' ),
				],
				'default' => 'skin1',
			]
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'section_content',
			[
				'label' => __( 'Content', 'easy-elements-pro' ),				
			]
		);	

		$this->add_control(
		    'service_image',
		    [
				'label' => __('Image', 'easy-elements-pro'),
				'type' => Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
				'condition' => [
					'skin_style' => 'skin1'
				]
		    ]
		);

		$this->add_control(
		    'service_icon',
		    [
				'label' => __('Icon', 'easy-elements-pro'),
				'type' => Controls_Manager::ICONS,
				'default' => [
					'value' => 'fas fa-star',
					'library' => 'fa-solid',
				],
				'condition' => [
					'skin_style' => 'skin1'
				]
		    ]
		);

		$this->add_control(
			'title',
			[
				'label' => __( 'Title', 'easy-elements-pro' ),
				'type' => Controls_Manager::TEXT,
				'default' => __( 'Managed IT Services', 'easy-elements-pro' ),
				'label_block' => true,
				'condition' => [
					'skin_style' => 'skin1'
				]
			]
		);

		$this->add_control(
			'description',
			[
				'label' => __( 'Description', 'easy-elements-pro' ),
				'type' => Controls_Manager::TEXTAREA,
				'default' => __( 'To empower businesses by connecting them with exceptional talent and HR that drive growth, efficiency', 'easy-elements-pro' ),
				'condition' => [
					'skin_style' => 'skin1'
				]
			]
		);
		
		$this->add_control(
		    'button_icon',
		    [
		        'label' => __('Button Icon', 'easy-elements-pro'),
		        'type' => Controls_Manager::ICONS,
					'condition' => [
						'skin_style' => 'skin1'
					]
		    ]
		);

		$this->add_control(
			'readmore_link',
			[
				'label' => __( 'URL', 'easy-elements-pro' ),
				'type' => Controls_Manager::URL,
				'default' => [
					'url' => '#',
					'is_external' => false,
					'nofollow' => false,
				],
				'show_external' => true,
				'condition' => [
					'skin_style' => 'skin1'
				]
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->remove_control('skin_style');

		$repeater->add_control(
			'adv_srv_repeat_img',
			[
				'label' => esc_html__('Image', 'easy-elements-pro'),
				'type'  => Controls_Manager::MEDIA,
				'default' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
			]
		);

		$repeater->add_control(
			'adv_srv_repeat_icon',
			[
				'label' => esc_html__('Icon', 'easy-elements-pro'),
				'type'  => Controls_Manager::ICONS,
			]
		);

		$repeater->add_control(
			'adv_srv_repeat_title',
			[
				'label' => __('Title', 'easy-elements-pro'),
				'type'  => Controls_Manager::TEXT,
				'default' => __('Any Content Title Here', 'easy-elements-pro'),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'adv_srv_repeat_desc',
			[
				'label' => __('Description', 'easy-elements-pro'),
				'type'  => Controls_Manager::TEXTAREA,
				'default' => __('Web design And Development', 'easy-elements-pro'),
			]
		);

		$repeater->add_control(
			'adv_srv_repeat_year',
			[
				'label' => __('Year', 'easy-elements-pro'),
				'type'  => Controls_Manager::TEXT,
				'default' => __('2025', 'easy-elements-pro'),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'adv_srv_repeat_link',
			[
				'label' => __('URL', 'easy-elements-pro'),
				'type' => Controls_Manager::URL,
				'placeholder' => __('https://your-link.com', 'easy-elements-pro'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'adv_srv_repeat_items',
			[
				'label'       => __('All Items', 'easy-elements-pro'),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ adv_srv_repeat_title }}}',
				// Default 3 items
				'default' => [
						[
							'adv_srv_repeat_img'  => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
							'adv_srv_repeat_title' => 'Best web design agency',
							'adv_srv_repeat_desc'  => 'Web design And Development',
							'adv_srv_repeat_year'  => '2025',
						],
						[
							'adv_srv_repeat_img'  => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
							'adv_srv_repeat_title' => 'Awards Nominees',
							'adv_srv_repeat_desc'  => 'Web design And Development',
							'adv_srv_repeat_year'  => '2025',
						],
						[
							'adv_srv_repeat_img'  => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
							'adv_srv_repeat_title' => 'Behance Award',
							'adv_srv_repeat_desc'  => 'Web design And Development',
							'adv_srv_repeat_year'  => '2025',
						],
				],
				'condition' => [
					'skin_style' => 'skin2'
				],
			]
		);
		
		$this->add_control(
		    'title_tag',
		    [
		        'label' => __('Title HTML Tag', 'easy-elements-pro'),
		        'type' => Controls_Manager::SELECT,
		        'options' => [
		            'h1'   => 'H1',
		            'h2'   => 'H2',
		            'h3'   => 'H3',
		            'h4'   => 'H4',
		            'h5'   => 'H5',
		            'h6'   => 'H6',
		            'div'  => 'div',
		            'span' => 'span',
		            'p'    => 'p',
		        ],
		        'default' => 'h3',
		    ]
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'item_styles',
			[
				'label' => esc_html__('Box', 'easy-elements-pro'),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->start_controls_tabs('item_tabs_style');

		$this->start_controls_tab(
			'item_tab_normal',
			[
				'label' => esc_html__('Normal', 'easy-elements-pro'),
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'     => 'item_bg',
				'types'    => [ 'classic', 'gradient', 'video' ],
				'selector' => '{{WRAPPER}} .eel-adv-srv-ecs',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name' => 'item_border',
				'selector' => '{{WRAPPER}} .eel-adv-srv-ecs',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'item_shadow',
				'label' => __('Box Shadow', 'easy-elements-pro'),
				'selector' => '{{WRAPPER}} .eel-adv-srv-ecs',
			]
		);

		$this->add_responsive_control(
			'item_radius',
			[
				'label'      => esc_html__('Border Radius', 'easy-elements-pro'),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
						'{{WRAPPER}} .eel-adv-srv-ecs' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'item_padding',
			[
				'label' => esc_html__( 'Padding', 'easy-elements-pro' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors' => [
						'{{WRAPPER}} .eel-adv-srv-ecs' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'item_margin',
			[
				'label' => esc_html__( 'Margin', 'easy-elements-pro' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors' => [
						'{{WRAPPER}} .eel-adv-srv-ecs' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_tab();

		$this->start_controls_tab(
			'item_tab_hover',
			[
				'label' => esc_html__('Hover', 'easy-elements-pro'),
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'     => 'item_hover_bg',
				'types'    => [ 'classic', 'gradient', 'video' ],
				'selector' => '{{WRAPPER}} .eel-adv-srv-ecs:hover',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name' => 'item_hover_border',
				'selector' => '{{WRAPPER}} .eel-adv-srv-ecs:hover',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section(
		    'section_icon_style',
		    [
		        'label' => __('Icon', 'easy-elements-pro'),
		        'tab' => \Elementor\Controls_Manager::TAB_STYLE,
				  'condition' => [
						'skin_style' => 'skin1'
					]
		    ]
		);

		$this->add_control(
		    'icon_color',
		    [
		        'label' => __('Color', 'easy-elements-pro'),
		        'type' => \Elementor\Controls_Manager::COLOR,
		        'selectors' => [
		            '{{WRAPPER}} .eel-adv-srv-icon i' => 'color: {{VALUE}};',
		            '{{WRAPPER}} .eel-adv-srv-icon svg' => 'fill: {{VALUE}};',
						'{{WRAPPER}} .eel-adv-srv-icon svg path' => 'fill: {{VALUE}};',
		        ],
		    ]
		);

		$this->add_group_control(
		    \Elementor\Group_Control_Background::get_type(),
		    [
		        'name' => 'icon_background',
		        'label' => __('Background', 'easy-elements-pro'),
		        'types' => ['classic', 'gradient'],
		        'selector' => '{{WRAPPER}} .eel-adv-srv-icon',
		    ]
		);

		$this->add_responsive_control(
		    'icon_size',
		    [
		        'label' => __('Size', 'easy-elements-pro'),
		        'type' => \Elementor\Controls_Manager::SLIDER,
				  'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
		        'selectors' => [
		            '{{WRAPPER}} .eel-adv-srv-icon svg' => 'width: {{SIZE}}{{UNIT}};',
		            '{{WRAPPER}} .eel-adv-srv-icon i' => 'font-size: {{SIZE}}{{UNIT}};',
		        ],
		    ]
		);

		$this->add_responsive_control(
		    'icon_box_size',
		    [
		        'label' => __('Box Size', 'easy-elements-pro'),
		        'type' => \Elementor\Controls_Manager::SLIDER,
				  'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
		        'selectors' => [
		            '{{WRAPPER}} .eel-adv-srv-icon' => 'min-width: {{SIZE}}{{UNIT}};min-height: {{SIZE}}{{UNIT}};max-width: {{SIZE}}{{UNIT}};max-height: {{SIZE}}{{UNIT}};',
		        ],
		    ]
		);

		$this->add_responsive_control(
		    'icon_border_radius',
		    [
		        'label' => __('Border Radius', 'easy-elements-pro'),
		        'type' => \Elementor\Controls_Manager::DIMENSIONS,
		        'size_units' => ['px', '%'],
		        'selectors' => [
		            '{{WRAPPER}} .eel-adv-srv-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
		        ],
		    ]
		);

		$this->end_controls_section();

		$this->start_controls_section(
		    'section_title_style',
		    [
		        'label' => __('Title', 'easy-elements-pro'),
		        'tab' => \Elementor\Controls_Manager::TAB_STYLE,
		    ]
		);

		$this->add_control(
		    'title_color',
		    [
		        'label' => __('Color', 'easy-elements-pro'),
		        'type' => \Elementor\Controls_Manager::COLOR,
		        'selectors' => [
		            '{{WRAPPER}} .eel-adv-srv-title' => 'color: {{VALUE}};',
		        ],
		    ]
		);

		$this->add_group_control(
		    \Elementor\Group_Control_Typography::get_type(),
		    [
		        'name' => 'title_typography',
		        'label' => __('Typography', 'easy-elements-pro'),
		        'selector' => '{{WRAPPER}} .eel-adv-srv-title',
		    ]
		);

		$this->add_responsive_control(
			'title_margin',
			[
				'label' => __('Margin', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%', 'em'],
				'selectors' => [
					'{{WRAPPER}} .eel-adv-srv-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);		
		$this->end_controls_section();
		
		$this->start_controls_section(
		    'section_des_style',
		    [
		        'label' => __('Description', 'easy-elements-pro'),
		        'tab' => \Elementor\Controls_Manager::TAB_STYLE,
		    ]
		);

		$this->add_control(
		    'des_color',
		    [
		        'label' => __('Color', 'easy-elements-pro'),
		        'type' => \Elementor\Controls_Manager::COLOR,
		        'selectors' => [
		            '{{WRAPPER}} .eel-adv-srv-des' => 'color: {{VALUE}};',
		        ],
		    ]
		);

		$this->add_group_control(
		    \Elementor\Group_Control_Typography::get_type(),
		    [
		        'name' => 'des_typography',
		        'label' => __('Typography', 'easy-elements-pro'),
		        'selector' => '{{WRAPPER}} .eel-adv-srv-des',
		    ]
		);

		$this->add_responsive_control(
		    'des_margin',
		    [
		        'label' => __('Margin', 'easy-elements-pro'),
		        'type' => \Elementor\Controls_Manager::DIMENSIONS,
		        'size_units' => ['px', '%', 'em'],
		        'selectors' => [
		            '{{WRAPPER}} .eel-adv-srv-des' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
		        ],
		    ]
		);
		$this->end_controls_section();

		$this->start_controls_section(
		    'section_year_style',
		    [
				'label' => __('Year', 'easy-elements-pro'),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => [
					'skin_style' => 'skin2'
				]
		    ]
		);

		$this->add_control(
		    'year_color',
		    [
		        'label' => __('Color', 'easy-elements-pro'),
		        'type' => \Elementor\Controls_Manager::COLOR,
		        'selectors' => [
		            '{{WRAPPER}} .eel-adv-srv-year' => 'color: {{VALUE}};',
		        ],
		    ]
		);

		$this->add_group_control(
		    \Elementor\Group_Control_Typography::get_type(),
		    [
		        'name' => 'year_typography',
		        'label' => __('Typography', 'easy-elements-pro'),
		        'selector' => '{{WRAPPER}} .eel-adv-srv-year',
		    ]
		);

		$this->add_responsive_control(
		    'year_margin',
		    [
		        'label' => __('Margin', 'easy-elements-pro'),
		        'type' => \Elementor\Controls_Manager::DIMENSIONS,
		        'size_units' => ['px', '%', 'em'],
		        'selectors' => [
		            '{{WRAPPER}} .eel-adv-srv-year' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
		        ],
		    ]
		);

		$this->end_controls_section();

		$this->start_controls_section(
		    'section_btn_style',
		    [
		        'label' => __('Button', 'easy-elements-pro'),
		        'tab' => \Elementor\Controls_Manager::TAB_STYLE,
		    ]
		);

		$this->start_controls_tabs('tabs_btn_style');

		$this->start_controls_tab(
		    'tab_btn_normal',
		    [
		        'label' => __('Normal', 'easy-elements-pro'),
		    ]
		);

		$this->add_control(
		    'btn_color',
		    [
		        'label' => __('Color', 'easy-elements-pro'),
		        'type' => \Elementor\Controls_Manager::COLOR,
		        'selectors' => [
		            '{{WRAPPER}} .eel-adv-srv-button i' => 'color: {{VALUE}};',
		            '{{WRAPPER}} .eel-adv-srv-button svg' => 'fill: {{VALUE}};',
		            '{{WRAPPER}} .eel-adv-srv-button svg path' => 'fill: {{VALUE}};',
		        ],
		    ]
		);

		$this->add_control(
		    'btn_bgcolor',
		    [
		        'label' => __('Background', 'easy-elements-pro'),
		        'type' => \Elementor\Controls_Manager::COLOR,
		        'selectors' => [
		            '{{WRAPPER}} .eel-adv-srv-button' => 'background: {{VALUE}};',
		        ],
		    ]
		);

		$this->add_control(
		    'btn_border_color',
		    [
		        'label' => __('Border Color', 'easy-elements-pro'),
		        'type' => \Elementor\Controls_Manager::COLOR,
		        'selectors' => [
		            '{{WRAPPER}} .eel-adv-srv-button' => 'border-color: {{VALUE}};',
		        ],
		    ]
		);

		$this->add_responsive_control(
			'btn_icon_size',
			[
				'label' => __('Size', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'selectors' => [
					'{{WRAPPER}} .eel-adv-srv-button svg' => 'width: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .eel-adv-srv-button i' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'btn_box_size',
			[
				'label' => __('Box Size', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'selectors' => [
					'{{WRAPPER}} .eel-adv-srv-button' => 'width: {{SIZE}}{{UNIT}};height: {{SIZE}}{{UNIT}};line-height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .eel-adv-srv-skin2 .eel-adv-srv-button' => 'min-width: {{SIZE}}{{UNIT}};min-height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_tab();

		$this->start_controls_tab(
		    'tab_btn_hover',
		    [
		        'label' => __('Hover', 'easy-elements-pro'),
		    ]
		);

		$this->add_control(
		    'btn_hover_color',
		    [
		        'label' => __('Color', 'easy-elements-pro'),
		        'type' => \Elementor\Controls_Manager::COLOR,
		        'selectors' => [
		            '{{WRAPPER}} .eel-adv-srv-button:hover i' => 'color: {{VALUE}};',
		            '{{WRAPPER}} .eel-adv-srv-button:hover svg' => 'fill: {{VALUE}};',
		            '{{WRAPPER}} .eel-adv-srv-button:hover svg path' => 'fill: {{VALUE}};',
		        ],
		    ]
		);

		$this->add_control(
		    'btn_hover_bgcolor',
		    [
		        'label' => __('Background', 'easy-elements-pro'),
		        'type' => \Elementor\Controls_Manager::COLOR,
		        'selectors' => [
		            '{{WRAPPER}} .eel-adv-srv-button:hover' => 'background: {{VALUE}};border-color: {{VALUE}};',
		        ],
		    ]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section(
		    'section_img_style',
		    [
		        'label' => __('Image', 'easy-elements-pro'),
		        'tab' => \Elementor\Controls_Manager::TAB_STYLE,
		    ]
		);

		$this->add_responsive_control(
		    'img_height',
		    [
				'label' => __('Height', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'selectors' => [
					'{{WRAPPER}} .eel-adv-srv-image img' => 'height: {{SIZE}}{{UNIT}};',
				],
				'condition' => [
					'skin_style' => 'skin1'
				]
		   ]
		);

		$this->add_responsive_control(
		    'img_height_wrap',
		    [
		        'label' => __('Height', 'easy-elements-pro'),
		        'type' => \Elementor\Controls_Manager::SLIDER,
				  'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
		        'selectors' => [
		            '{{WRAPPER}} .eel-adv-srv-image' => 'height: {{SIZE}}{{UNIT}};',
		        ],
				  'condition' => [
						'skin_style' => 'skin2'
					]
		    ]
		);

		$this->add_responsive_control(
		    'img_width',
		    [
		        'label' => __('Width', 'easy-elements-pro'),
		        'type' => \Elementor\Controls_Manager::SLIDER,
				  'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
		        'selectors' => [
		            '{{WRAPPER}} .eel-adv-srv-image' => 'max-width: {{SIZE}}{{UNIT}} !important;',
		        ],
				  'condition' => [
						'skin_style' => 'skin1'
					]
		    ]
		);

		$this->add_responsive_control(
		    'img_position_x',
		    [
		        'label' => __('Position Horizontal', 'easy-elements-pro'),
		        'type' => \Elementor\Controls_Manager::SLIDER,
				  'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				  'range' => [
						'px' => [
							'min' => -50,
							'max' => 200,
							'step' => 1,
						],
						'%' => [
							'min' => -50,
							'max' => 100,
						],
					],
		        'selectors' => [
		            '{{WRAPPER}} .eel-adv-srv-image' => 'top: {{SIZE}}{{UNIT}};',
		        ],
				  'condition' => [
						'skin_style' => 'skin1'
					]
		    ]
		);

		$this->add_responsive_control(
		    'img_border_radius',
		    [
		        'label' => __('Border Radius', 'easy-elements-pro'),
		        'type' => \Elementor\Controls_Manager::DIMENSIONS,
		        'size_units' => ['px', '%'],
		        'selectors' => [
		            '{{WRAPPER}} .eel-adv-srv-image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
		        ],
		    ]
		);
		$this->end_controls_section();
	}

	protected function render() {
	    $settings = $this->get_settings_for_display();
	    $title     = $settings['title'];
	    $desc      = $settings['description'];
	    $link      = !empty( $settings['readmore_link']['url'] ) ? $settings['readmore_link']['url'] : '';
	    $is_external = !empty($settings['readmore_link']['is_external']) ? 'target="_blank"' : '';
	    $nofollow    = !empty($settings['readmore_link']['nofollow']) ? 'rel="nofollow"' : '';

	    $title_tag = $settings['title_tag'];
	    $title     = $settings['title'];

	    $skin = $settings['skin_style'] ?? 'skin1';
	    $template_path = plugin_dir_path(__FILE__) . 'skins/' . $skin . '.php';

	    if ( file_exists( $template_path ) ) {
			include $template_path;			
	   }
	}
}
