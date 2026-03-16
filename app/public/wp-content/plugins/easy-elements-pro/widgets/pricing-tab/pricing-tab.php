<?php
namespace EasyElements_Elementor\Pro\Widgets;
use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Icons_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Repeater;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Easyel_Pricing_Tab_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'eel-pricing-tab';
	}
	public function get_title() {
		return __( 'Pricing Tab', 'easy-elements' );
	}
	public function get_icon() {
		return 'easyicon easyelIcon-pricing-table';
	}
	public function get_categories() {
		return [ 'easyelements_category_pro' ];
	}
	public function get_keywords() {
        return [ 'pricing', 'pricing-table', 'pricing-tab', 'tab', 'table' ];
    }

	public function get_style_depends() {
        return [
            'eel-pricing-tab',
        ];
    }

	public function get_script_depends() {
        return [
            'eel-pricing-tab',
        ];
    }


	protected function register_controls() {

		$this->start_controls_section('section_settings', [
			'label' => __('Pricing Settings', 'easy-elements'),
		 ]);

			$this->add_control('skin_style', [
				'label' => __('Pricing Skin', 'easy-elements'),
				'type' => Controls_Manager::SELECT,
				'options' => [
					'skin1' => 'Skin 01',
				],
				'default' => 'skin1',
			]);
			$this->add_responsive_control('skin_column', [
				'label' => __('Column', 'easy-elements'),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'desktop_default' => [
					'size' => 3,
				],
				'tablet_default' => [
					'size' => 2,
				],
				'mobile_default' => [
					'size' => 1,
				],
				'selectors' => [
					'{{WRAPPER}} .eel-pricing-tab-row' => 'grid-template-columns: repeat({{SIZE}}, 1fr);',
				],
			]);
			$this->add_responsive_control('skin_column_gap', [
				'label' => __('Column Gap', 'easy-elements'),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'selectors' => [
					'{{WRAPPER}} .eel-pricing-tab-row' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]);
		$this->end_controls_section();

		// Tabs Title
		$this->start_controls_section(
            '_section_tabs',
            [
                'label' => esc_html__( 'Tabs Title', 'easy-elements' ),
            ]
         );
			$this->add_control(
				'tab_switcher_style',
				[
					'label'   => esc_html__( 'Tab Style', 'easy-elements' ),
					'type'    => Controls_Manager::SELECT,
					'default' => 'switcher_tab_button',
					'options' => [					
						'switcher_tab_button' => esc_html__( 'Tab Button', 'easy-elements'),
						'tab_switcher' => esc_html__( 'Tab Switcher', 'easy-elements'),
					],
				]
			);
			$this->add_control(
				'tab_switcher_msg',
				[
					'label' => esc_html__('Tab Switcher Must be Just Only 2 Tab Item (Ex: Monthly and Yearly)', 'easy-elements'),
					'type' => Controls_Manager::HEADING,
					'separator' => 'before',
					'condition' => [					
						'tab_switcher_style' => 'tab_switcher',
					],
				]
			);
			$repeater = new Repeater();
			$repeater->add_control(
				'tab_title',
				[
					'label' => esc_html__( 'Title', 'easy-elements' ),
					'label_block' => true,
					'type' => Controls_Manager::TEXT,
					'default' => esc_html__( 'Monthly', 'easy-elements' ),
					'dynamic' => [
						'active' => true,
					],
				]
			);
			$repeater->add_control(
				'tab_panel_id',
				[
					'label' => esc_html__( 'Tab ID', 'easy-elements' ),
					'label_block' => true,
					'type' => Controls_Manager::TEXT,
					'default' => esc_html__( 'monthly', 'easy-elements' ),
					'dynamic' => [
						'active' => true,
					],
				]
			);
			$this->add_control(
				'tab_list',
				[
					'type' => Controls_Manager::REPEATER,
					'fields' => $repeater->get_controls(),
					'show_label' => false,
					'default' => [
						[
							'tab_title' => esc_html__( 'Monthly', 'easy-elements' ),
							'tab_panel_id' => 'monthly'
						],
						[
							'tab_title' => esc_html__( 'Yearly', 'easy-elements' ),
							'tab_panel_id' => 'yearly'
						],
					],
					'title_field' => '{{{ tab_title }}}',
				]
			);
        $this->end_controls_section();

		// Tabs Plans
		$this->start_controls_section('section_tabs_plan', [
			'label' => __('Plans', 'easy-elements'),
		 ]);
		 	// Plan Item Repeater 
			$plan_repeater = new \Elementor\Repeater();
			$plan_repeater->add_control('is_active', [
				'label' => __('Active Item', 'easy-elements'),
				'type' => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
			]);
			$plan_repeater->add_control('is_featured', [
				'label' => __('Featured', 'easy-elements'),
				'type' => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
			]);
			$plan_repeater->add_control('featured_tag_text', [
				'label' => __('Featured Text', 'easy-elements'),
				'type' => Controls_Manager::TEXT,
				'default' => __('Featured', 'easy-elements'),
				'dynamic' => [
					'active' => true,
				],
				'condition' => [
					'is_featured' => 'yes',
				],
			]);
			$plan_repeater->add_control('panel_id', [
				'label' => __('Panel Id', 'easy-elements'),
				'type' => Controls_Manager::TEXT,
				'default' => __('monthly', 'easy-elements'),
				'dynamic' => [
					'active' => true,
				],
			]);
			$plan_repeater->add_control('title', [
				'label' => __('Title', 'easy-elements'),
				'description' => esc_html__('if you highlight your title text use span. Ex: Basic <span>Plan<span/>', 'easy-elements'),
				'type' => Controls_Manager::TEXT,
				'default' => __('Basic Plan', 'easy-elements'),
				'dynamic' => [
					'active' => true,
				],
			]);

			$plan_repeater->add_control('description', [
				'label' => __('Description', 'easy-elements'),
				'type' => Controls_Manager::TEXT,
				'default' => __('', 'easy-elements'),
				'dynamic' => [
					'active' => true,
				],
			]);
			$plan_repeater->add_control('on_sale', [
				'label' => __('On Sale?', 'easy-elements'),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => __('Yes', 'easy-elements'),
				'label_off' => __('No', 'easy-elements'),
				'return_value' => 'yes',
				'default' => '',
			]);

			$plan_repeater->add_control('regular_price', [
				'label' => __('Regular Price', 'easy-elements'),
				'type' => Controls_Manager::TEXT,
				'default' => '59',
				'dynamic' => [
					'active' => true,
				],
				'condition' => [
					'on_sale' => 'yes',
				],
			]);

			$plan_repeater->add_control('sale_price', [
				'label' => __('Sale Price', 'easy-elements'),
				'type' => Controls_Manager::TEXT,
				'default' => '49',
				'dynamic' => [
					'active' => true,
				],
				'condition' => [
					'on_sale' => 'yes',
				],
			]);

			$plan_repeater->add_control('price', [
				'label' => __('Price', 'easy-elements'),
				'type' => Controls_Manager::TEXT,
				'default' => '59',
				'dynamic' => [
					'active' => true,
				],
				'condition' => [
					'on_sale!' => 'yes',
				],
			]);

			$plan_repeater->add_control('price_currency', [
				'label' => __('Currency', 'easy-elements'),
				'type' => Controls_Manager::TEXT,
				'default' => '$',
				'dynamic' => [
					'active' => true,
				],
			]);
			$plan_repeater->add_control('currency_placement', [
				'label' => __('Currency Position', 'easy-elements'),
				'type' => \Elementor\Controls_Manager::CHOOSE,
				'default' => 'left',
				'options' => [
					'left' => [
						'title' => __('Left', 'easy-elements'),
						'icon'  => 'eicon-h-align-left',
					],
					'right' => [
						'title' => __('Right', 'easy-elements'),
						'icon'  => 'eicon-h-align-right',
					],
				],
				'toggle' => true,
			]);
			$plan_repeater->add_control('price_period', [
				'label' => __('Period', 'easy-elements'),
				'type' => Controls_Manager::TEXT,
				'default' => 'month',
				'dynamic' => [
					'active' => true,
				],
			]);
			$plan_repeater->add_control('period_separator', [
				'label' => __('Period Separator', 'easy-elements'),
				'type' => Controls_Manager::TEXT,
				'default' => '/',
				'dynamic' => [
					'active' => true,
				],
			]);
			$plan_repeater->add_control('show_button', [
				'label' => __('Show Button', 'easy-elements'),
				'type' => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default' => 'yes',
				'separator' => 'before',
			]);
			$plan_repeater->add_control('button_text', [
				'label' => __('Button Text', 'easy-elements'),
				'type' => Controls_Manager::TEXT,
				'default' => 'Choose Plan',
				'dynamic' => [
					'active' => true,
				],
				'condition' => [
					'show_button' => 'yes',
				],
			]);
			$plan_repeater->add_control('button_subtext', [
				'label' => __('Bottom SubText', 'easy-elements'),
				'type' => Controls_Manager::TEXT,
				'dynamic' => [
					'active' => true,
				],
				'default' => 'No credit card required!',
				'placeholder' => __('Enter subtext below button', 'easy-elements'),
				'condition' => [
					'show_button' => 'yes',
				],
			]);

			$plan_repeater->add_control('button_link', [
				'label' => __('Link', 'easy-elements'),
				'type' => Controls_Manager::URL,
				'default' => [ 'url' => '#' ],
				'dynamic' => [
					'active' => true,
				],
				'condition' => [
					'show_button' => 'yes',
				],
			]);
			$plan_repeater->add_control('button_icon', [
				'label' => __('Icon', 'easy-elements'),
				'type' => Controls_Manager::ICONS,
				'default' => [ 'value' => '', 'library' => 'solid' ],
				'condition' => [
					'show_button' => 'yes',
				],
			]);

			// Feature Item Repeater 
			$feature_repeater = new \Elementor\Repeater();        
			$feature_repeater->add_control('feature_icon', [
				'label' => __('Feature Icon', 'easy-elements'),
				'type' => Controls_Manager::ICONS,
				'default' => [
					'value' => 'fas fa-check',
					'library' => 'fa-solid',
				],
			]);
			$feature_repeater->add_control('feature_text', [
				'label' => __('Feature Text', 'easy-elements'),
				'type' => Controls_Manager::TEXT,
				'default' => '99.9% Uptime Guarantee',
				'dynamic' => [
					'active' => true,
				],
			]);  
			$plan_repeater->add_control(
				'features_list_heading',
				[
					'label' => __('Feature Items', 'easy-elements'),
					'type' => \Elementor\Controls_Manager::HEADING,
					'separator' => 'before',
				]
			);
			$plan_repeater->add_control(
				'features_list',
				[
					'type' => \Elementor\Controls_Manager::REPEATER,
					'fields' => $feature_repeater->get_controls(),
					'title_field' => '{{{ feature_text }}}',
					'default' => [
						[
							'feature_text' => '99.9% Uptime Guarantee',
						],
						[
							'feature_text' => 'Free SSL Certificate',
						],
						[
							'feature_text' => '24/7 Expert Support',
						],
						[
							'feature_text' => 'One-Click WordPress Install',
						],
						[
							'feature_text' => 'Unlimited Bandwidth',
						],
						[
							'feature_text' => 'SSD Storage',
						],
						[
							'feature_text' => 'Free Daily Backups',
						],
						[
							'feature_text' => 'Enhanced Security',
						],
					],
				]
			);

			$this->add_control(
				'plan_list',
				[
					'label' => esc_html__('Plans', 'easy-elements'),
					'type' => \Elementor\Controls_Manager::REPEATER,
					'fields' => $plan_repeater->get_controls(),
					'title_field' => '{{{ title }}}',
					'default' => [
						[
							'title' => 'Basic Plan',
						],
					],
				]
			);
		$this->end_controls_section();

		// Featured Settings 
		$this->start_controls_section('section_ribbon', [
			'label' => __('Featured Badge Settings', 'easy-elements'),
		 ]);
			$this->add_control('ribbon_style', [
				'label' => __('Ribbon Style', 'easy-elements'),
				'type' => Controls_Manager::SELECT,
				'options' => [
					'style1' => 'Style 1',
					'style2' => 'Style 2',
				],
				'default' => 'style1',
			]);
			
			$this->add_control('ribbon_alignment', [
				'label' => __('Alignment', 'easy-elements'),
				'type' => Controls_Manager::SELECT,
				'options' => [ 'left' => 'Left', 'right' => 'Right' ],
				'default' => 'right',
				'condition' => [
					'ribbon_style' => 'style2',
				],
			]);

			$this->add_control(
				'featured__text_color',
				[
					'label' => __('Text Color', 'easy-elements'),
					'type' => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .featured.style2 .eel-ribbon, {{WRAPPER}} .eel-ribbon' => 'color: {{VALUE}} !important;',
					],
				]
			);
			$this->add_control(
				'plane_active_featured__text_color',
				[
					'label' => __('Text Color (Plane Active)', 'easy-elements'),
					'type' => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .eel-pricing-tab:hover .eel-ribbon, {{WRAPPER}} .eel-pricing-tab.active .eel-ribbon' => 'color: {{VALUE}} !important;',
					],
				]
			);

			$this->add_group_control(
				Group_Control_Background::get_type(),
				[
					'name' => 'featured__bg',
					'label' => __('Background', 'easy-elements'),
					'types' => ['classic', 'gradient'],
					'selector' => '{{WRAPPER}} .eel-pricing-tab .featured.style2 .eel-ribbon, {{WRAPPER}} .eel-pricing-tab .eel-ribbon',
				]
			);
			$this->add_control(
				'plane_active_featured__bg',
				[
					'label' => __('Background (Plane Active)', 'easy-elements'),
					'type' => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .eel-pricing-tab:hover .eel-ribbon, {{WRAPPER}} .eel-pricing-tab.active .eel-ribbon' => 'background: {{VALUE}} !important;',
					],
				]
			);

			$this->add_group_control(
				\Elementor\Group_Control_Typography::get_type(),
				[
					'name' => 'featured__typography',
					'label' => __('Typography', 'easy-elements'),
					'selector' => '{{WRAPPER}} .eel-pricing-tab .featured.style2 .eel-ribbon, {{WRAPPER}} .eel-pricing-tab .eel-ribbon',
				]
			);

			$this->add_responsive_control(
				'fea_box_padding',
				[
					'label' => __('Padding', 'easy-elements'),
					'type' => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => ['px', '%', 'em'],
					'selectors' => [
						'{{WRAPPER}} .eel-ribbon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
					],
					'condition' => [
						'ribbon_style' => 'style1',
					],
				]
			);

			$this->add_responsive_control(
				'fea_box_border_radius',
				[
					'label' => __('Border Radius', 'easy-elements'),
					'type' => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => ['px', '%'],
					'selectors' => [
						'{{WRAPPER}} .eel-ribbon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
					],
					'condition' => [
						'ribbon_style' => 'style1',
					],
				]
			);

		$this->end_controls_section();

		// Button Settings
		$this->start_controls_section('section_button', [
				'label' => __('Button Settings', 'easy-elements'),
		 ]);
			$this->add_control('button_icon_position', [
				'label' => __('Icon Position', 'easy-elements'),
				'type' => Controls_Manager::SELECT,
				'options' => [ 'before' => 'Before', 'after' => 'After' ],
				'default' => 'after',
			]);
			$this->add_responsive_control('button_icon_spacing', [
				'label' => __('Icon Spacing', 'easy-elements'),
				'type' => Controls_Manager::SLIDER,
				'range' => [
					'px' => ['min' => 0, 'max' => 50],
				],
				'default' => [],
				'selectors' => [
					'{{WRAPPER}} .eel-button .eel-icon-before' => 'margin-right: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .eel-button .eel-icon-after' => 'margin-left: {{SIZE}}{{UNIT}};',
				],
			]);

			$this->add_responsive_control('button_icon_spacing_vertical', [
				'label' => __('Icon Vertical Spacing', 'easy-elements'),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'range' => [
					'px' => ['min' => 0, 'max' => 60],
				],
				'selectors' => [
					'{{WRAPPER}} .eel-button .eel-icon-before, {{WRAPPER}} .eel-button .eel-icon-after' => 'top: {{SIZE}}{{UNIT}}; position:relative;',
				],
			]);

			$this->add_control('button_position', [
				'label' => __('Button Position', 'easy-elements'),
				'type' => Controls_Manager::SELECT,
				'options' => [
					'after_features' => __('After Features', 'easy-elements'),
					'in_features' => __('Before Features', 'easy-elements'),
				],
				'default' => 'after_features',
			]);

			$this->add_responsive_control('btn_alignment', [
				'label' => __('Alignment', 'easy-elements'),
				'type' => \Elementor\Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => __('Left', 'easy-elements'),
						'icon' => 'eicon-text-align-left',
					],
					'center' => [
						'title' => __('Center', 'easy-elements'),
						'icon' => 'eicon-text-align-center',
					],
					'right' => [
						'title' => __('Right', 'easy-elements'),
						'icon' => 'eicon-text-align-right',
					],
				],
				'default' => 'left',
				'toggle' => true,
				'selectors' => [
					'{{WRAPPER}} .eel-btn-part' => 'text-align: {{VALUE}};',
				],
			]);

			$this->add_control('button_full_width', [
				'label' => __('Enable Full Button Width', 'easy-elements'),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => __('Yes', 'easy-elements'),
				'label_off' => __('No', 'easy-elements'),
				'return_value' => 'yes',
				'default' => '',
			]);

		$this->end_controls_section();

		// Start Tab Button Title Style 
		$this->start_controls_section(
            '_section_style_tab_header',
            [
                'label' => esc_html__( 'Tab Header', 'easy-elements' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_responsive_control('tab_align', [
			'label' => __('Tab Alignments', 'easy-elements'),
			'type' => \Elementor\Controls_Manager::CHOOSE,
			'options' => [
				'flex-start' => [
					'title' => __('Start', 'easy-elements'),
					'icon'  => 'eicon-h-align-left',
				],
				'center' => [
					'title' => __('Center', 'easy-elements'),
					'icon'  => 'eicon-h-align-center',
				],
				'flex-end' => [
					'title' => __('End', 'easy-elements'),
					'icon'  => 'eicon-h-align-right',
				],
			],
			'toggle' => true,
			'selectors' => [
		        '{{WRAPPER}} .eel-pricing-tab-title' => 'justify-content: {{VALUE}};',
		    ],
		]);
		$this->add_responsive_control(
		    'tab_button_gap',
		    [
		        'label' => esc_html__( 'Tab Item Gap', 'easy-elements' ),
		        'type' => Controls_Manager::SLIDER,
		        'selectors' => [
		            '{{WRAPPER}} .eel-pricing-tab-title .eel-tab-button' => 'gap: {{SIZE}}px;',
		            '{{WRAPPER}} .eel-pricing-tab-title .eel-tab-pricing-switcher' => 'gap: {{SIZE}}px;',
		        ],
		    ]
		);
		$this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'tab_button_typography',
                'selector' => '{{WRAPPER}} .eel-pricing-tab-title .eel-tab-button button, {{WRAPPER}} .eel-pricing-tab-title .eel-tab-pricing-switcher .eel-switcher-text',
            ]
        ); 
		// Only Switcher Text Color Options
        $this->add_control(
            'tab_button_switcher_color',
            [
                'label' => esc_html__( 'Text Color', 'easy-elements' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .eel-pricing-tab-title .eel-tab-pricing-switcher .eel-switcher-text' => 'color: {{VALUE}};',
                ],
                'condition' => [					
					'tab_switcher_style' => 'tab_switcher',
				],
            ]
        );
        $this->start_controls_tabs( '_tabs_tab_button' );
            $this->start_controls_tab(
                'tab_tab_button_normal',
                [
                    'label' => esc_html__( 'Normal', 'easy-elements' ),
                ]
             );

                $this->add_control(
                    'tab_button_color',
                    [
                        'label' => esc_html__( 'Color', 'easy-elements' ),
                        'type' => Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .eel-pricing-tab-title .eel-tab-button button' => 'color: {{VALUE}};',
                            '{{WRAPPER}} .eel-pricing-tab-title .eel-tab-pricing-switcher .slider:before' => 'background-color: {{VALUE}};',
                        ],
                    ]
                );

                $this->add_control(
                    'tab_button_bg_color',
                    [
                        'label' => esc_html__( 'Background Color', 'easy-elements' ),
                        'type' => Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .eel-pricing-tab-title .eel-tab-button button' => 'background-color: {{VALUE}};',
                            '{{WRAPPER}} .eel-pricing-tab-title .eel-tab-pricing-switcher .slider' => 'background-color: {{VALUE}};',
                        ],
                    ]
                );

                $this->add_group_control(
                    Group_Control_Border::get_type(),
                    [
                        'name' => 'tab_button_border',
                        'selector' => '{{WRAPPER}} .eel-pricing-tab-title .eel-tab-button button, {{WRAPPER}} .eel-pricing-tab-title .eel-tab-pricing-switcher .slider',
                    ]
                );

                $this->add_responsive_control(
                    'tab_button_border_radius',
                    [
                        'label' => esc_html__( 'Border Radius', 'easy-elements' ),
                        'type' => Controls_Manager::DIMENSIONS,
                        'size_units' => [ 'px', '%' ],
                        'selectors' => [
                            '{{WRAPPER}} .eel-pricing-tab-title .eel-tab-button button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                            '{{WRAPPER}} .eel-pricing-tab-title .eel-tab-pricing-switcher .slider' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                        ],
                    ]
                );

                $this->add_group_control(
                    Group_Control_Box_Shadow::get_type(),
                    [
                        'name' => 'tab_button_box_shadow',
                        'selector' => '{{WRAPPER}} .eel-pricing-tab-title .eel-tab-button button, {{WRAPPER}} .eel-pricing-tab-title .eel-tab-pricing-switcher .slider',
                    ]
                );
            $this->end_controls_tab();

            $this->start_controls_tab(
                'tab_tab_button_hover',
                [
                    'label' => esc_html__( 'Hover/Active', 'easy-elements' ),
                ]
             );

                $this->add_control(
                    'tab_button_hover_color',
                    [
                        'label' => esc_html__( 'Color', 'easy-elements' ),
                        'type' => Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .eel-pricing-tab-title .eel-tab-button button.active, {{WRAPPER}} .eel-pricing-tab-title .eel-tab-button button:hover' => 'color: {{VALUE}};',
                            '{{WRAPPER}} .eel-pricing-tab-title .eel-tab-pricing-switcher input:checked + .slider:before ' => 'background-color: {{VALUE}};',
                        ],
                    ]
                );

                $this->add_control(
                    'tab_button_hover_bg_color',
                    [
                        'label' => esc_html__( 'Background Color', 'easy-elements' ),
                        'type' => Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .eel-pricing-tab-title .eel-tab-button button.active, {{WRAPPER}} .eel-pricing-tab-title .eel-tab-button button:hover' => 'background-color: {{VALUE}};',
                            '{{WRAPPER}} .eel-pricing-tab-title .eel-tab-pricing-switcher input:checked + .slider' => 'background-color: {{VALUE}};',
                        ],
                    ]
                );

                $this->add_group_control(
                    Group_Control_Border::get_type(),
                    [
                        'name' => 'tab_button_hover_border',
                        'selector' => '{{WRAPPER}} .eel-pricing-tab-title .eel-tab-button button.active, {{WRAPPER}} .eel-pricing-tab-title .eel-tab-button button:hover, {{WRAPPER}} .eel-pricing-tab-title .eel-tab-pricing-switcher input:checked + .slider',
                    ]
                );

                $this->add_responsive_control(
                    'tab_button_hover_border_radius',
                    [
                        'label' => esc_html__( 'Border Radius', 'easy-elements' ),
                        'type' => Controls_Manager::DIMENSIONS,
                        'size_units' => [ 'px', '%' ],
                        'selectors' => [
                            '{{WRAPPER}} .eel-pricing-tab-title .eel-tab-button button.active, {{WRAPPER}} .eel-pricing-tab-title .eel-tab-button button:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                            '{{WRAPPER}} .eel-pricing-tab-title .eel-tab-pricing-switcher input:checked + .slider' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                        ],
                    ]
                );

                $this->add_group_control(
                    Group_Control_Box_Shadow::get_type(),
                    [
                        'name' => 'tab_button_hover_box_shadow',
                        'selector' => '{{WRAPPER}} .eel-pricing-tab-title .eel-tab-button button.active, {{WRAPPER}} .eel-pricing-tab-title .eel-tab-pricing-switcher input:checked + .slider',
                    ]
                );
            $this->end_controls_tab();
        $this->end_controls_tabs();
		// Only Button Options
		$this->add_responsive_control(
            'tab_button_padding',
            [
                'label' => esc_html__( 'Padding', 'easy-elements' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
				'seperator' => 'before',
                'selectors' => [
                    '{{WRAPPER}} .eel-pricing-tab-title .eel-tab-button button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [					
					'tab_switcher_style' => 'switcher_tab_button',
				],
            ]
        );
		$this->add_control(
		    'tab_area_style_heading',
		    [
		        'label' => __('Tab Button Area Options', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::HEADING,
		        'separator' => 'before',
		    ]
		);
		$this->add_control(
			'tab_area_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'easy-elements' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .eel-pricing-tab-title .eel-tab-button, {{WRAPPER}} .eel-pricing-tab-title .eel-tab-pricing-switcher' => 'background-color: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
            'tab_button_area_padding',
            [
                'label' => esc_html__( 'Tab Area Padding', 'easy-elements' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .eel-pricing-tab-title .eel-tab-button, {{WRAPPER}} .eel-pricing-tab-title .eel-tab-pricing-switcher' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
		$this->add_responsive_control(
            'tab_button_area_border_radius',
            [
                'label' => esc_html__( 'Tab Area Border Radius', 'easy-elements' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .eel-pricing-tab-title .eel-tab-button, {{WRAPPER}} .eel-pricing-tab-title .eel-tab-pricing-switcher' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
		$this->add_group_control(
				Group_Control_Border::get_type(),
				[
					'name' => 'tab_area_border',
					'selector' => '{{WRAPPER}} .eel-pricing-tab-title .eel-tab-button, {{WRAPPER}} .eel-pricing-tab-title .eel-tab-pricing-switcher',
				]
			);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'tab_area_box_shadow',
				'selector' => '{{WRAPPER}} .eel-pricing-tab-title .eel-tab-button, {{WRAPPER}} .eel-pricing-tab-title .eel-tab-pricing-switcher',
			]
		);
		$this->add_responsive_control(
            'tab_button_area_margin',
            [
                'label' => esc_html__( 'Tab Area Margin', 'easy-elements' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .eel-pricing-tab-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

		// Tab Plans Section
		$this->start_controls_section(
		    'tab_plans_style',
		    [
		        'label' => __('Plans', 'easy-elements'),
		        'tab' => \Elementor\Controls_Manager::TAB_STYLE,
		    ]
		);
		$this->start_controls_tabs( '_tabs_plans_style' );
            $this->start_controls_tab(
                'tab_plans_normal',
                [
                    'label' => esc_html__( 'Normal', 'easy-elements' ),
                ]
             );
				$this->add_group_control(
					\Elementor\Group_Control_Background::get_type(),
					[
						'name' => 'tab_plans_bg_color',
						'types' => [ 'classic', 'gradient', 'video' ],
						'selector' => '{{WRAPPER}} .eel-pricing-tab',
					]
				);
                $this->add_group_control(
                    Group_Control_Border::get_type(),
                    [
                        'name' => 'tab_plans_border',
                        'selector' => '{{WRAPPER}} .eel-pricing-tab',
                    ]
                );
                $this->add_group_control(
                    Group_Control_Box_Shadow::get_type(),
                    [
                        'name' => 'tab_plans_box_shadow',
                        'selector' => '{{WRAPPER}} .eel-pricing-tab',
                    ]
                );
            $this->end_controls_tab();

            $this->start_controls_tab(
                'tab_tab_plans_hover',
                [
                    'label' => esc_html__( 'Hover', 'easy-elements' ),
                ]
             );
                $this->add_control(
                    'tab_plans_hover_color',
                    [
                        'label' => esc_html__( 'All Color', 'easy-elements' ),
                        'type' => Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .eel-pricing-tab:hover *' => 'color: {{VALUE}} !important;',
                            '{{WRAPPER}} .eel-pricing-tab:hover svg' => 'fill: {{VALUE}} !important;',
                        ],
                    ]
                );
				$this->add_group_control(
					\Elementor\Group_Control_Background::get_type(),
					[
						'name' => 'tab_plans_hover_bg_color',
						'types' => [ 'classic', 'gradient', 'video' ],
						'selector' => '{{WRAPPER}} .eel-pricing-tab:hover',
					]
				);

                $this->add_group_control(
                    Group_Control_Border::get_type(),
                    [
                        'name' => 'tab_plans_hover_border',
                        'selector' => '{{WRAPPER}} .eel-pricing-tab:hover',
                    ]
                );
                $this->add_group_control(
                    Group_Control_Box_Shadow::get_type(),
                    [
                        'name' => 'tab_plans_hover_box_shadow',
                        'selector' => '{{WRAPPER}} .eel-pricing-tab:hover',
                    ]
                );
            $this->end_controls_tab();
            $this->start_controls_tab(
                'tab_tab_plans_active',
                [
                    'label' => esc_html__( 'Active', 'easy-elements' ),
                ]
             );
                $this->add_control(
                    'tab_plans_active_color',
                    [
                        'label' => esc_html__( 'All Color', 'easy-elements' ),
                        'type' => Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .eel-pricing-tab.active *' => 'color: {{VALUE}} !important;',
                            '{{WRAPPER}} .eel-pricing-tab.active svg' => 'fill: {{VALUE}} !important;',
                        ],
                    ]
                );
				$this->add_group_control(
					\Elementor\Group_Control_Background::get_type(),
					[
						'name' => 'tab_plans_active_bg_color',
						'types' => [ 'classic', 'gradient', 'video' ],
						'selector' => '{{WRAPPER}} .eel-pricing-tab.active',
					]
				);

                $this->add_group_control(
                    Group_Control_Border::get_type(),
                    [
                        'name' => 'tab_plans_active_border',
                        'selector' => '{{WRAPPER}} .eel-pricing-tab.active',
                    ]
                );
                $this->add_group_control(
                    Group_Control_Box_Shadow::get_type(),
                    [
                        'name' => 'tab_plans_active_box_shadow',
                        'selector' => '{{WRAPPER}} .eel-pricing-tab.active',
                    ]
                );
            $this->end_controls_tab();
        $this->end_controls_tabs();

		$this->add_responsive_control(
			'tab_plans_padding',
			[
				'label' => esc_html__( 'Padding', 'easy-elements' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'rem' ],
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .eel-pricing-tab' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'tab_plans_border_radius',
			[
				'label' => esc_html__( 'Border Radius', 'easy-elements' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'rem' ],
				'selectors' => [
					'{{WRAPPER}} .eel-pricing-tab' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
        $this->end_controls_section();

		// Title & Price Section
		$this->start_controls_section(
		    'section_style_title_price',
		    [
		        'label' => __('Title & Price Style', 'easy-elements'),
		        'tab' => \Elementor\Controls_Manager::TAB_STYLE,
		    ]
		);

		// Title Style
		$this->add_control(
		    'title_heading',
		    [
		        'label' => __('Title', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::HEADING,
		        'separator' => 'after',
		    ]
		);
		$this->add_control(
		    'title_color',
		    [
		        'label' => __('Title Color', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::COLOR,
		        'selectors' => [
		            '{{WRAPPER}} .eel-price-title' => 'color: {{VALUE}};',
		        ],
		    ]
		);
		$this->add_control(
		    'title_hilight_color',
		    [
		        'label' => __('Highlight Color', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::COLOR,
		        'selectors' => [
		            '{{WRAPPER}} .eel-price-title span' => 'color: {{VALUE}};',
		        ],
		    ]
		);
		$this->add_group_control(
		    \Elementor\Group_Control_Typography::get_type(),
		    [
		        'name' => 'title_typography',
		        'selector' => '{{WRAPPER}} .eel-price-title',
		    ]
		);

		$this->add_responsive_control(
		    'title_margin',
		    [
		        'label' => __('Margin', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::DIMENSIONS,
		        'size_units' => ['px', 'em', '%'],
		        'selectors' => [
		            '{{WRAPPER}} .eel-price-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
		        ],
		    ]
		);

		// Title Style
		$this->add_control(
		    'description_heading',
		    [
		        'label' => __('Description', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::HEADING,
		        'separator' => 'after',
		    ]
		);

		$this->add_control(
		    'description_color',
		    [
		        'label' => __('Description Color', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::COLOR,
		        'selectors' => [
		            '{{WRAPPER}} .eel-subtitle-price' => 'color: {{VALUE}};',
		        ],
		    ]
		);
		$this->add_group_control(
		    \Elementor\Group_Control_Typography::get_type(),
		    [
		        'name' => 'description_typography',
		        'selector' => '{{WRAPPER}} .eel-subtitle-price',
		    ]
		);

		$this->add_responsive_control(
		    'description_margin',
		    [
		        'label' => __('Margin', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::DIMENSIONS,
		        'size_units' => ['px', 'em', '%'],
		        'selectors' => [
		            '{{WRAPPER}} .eel-subtitle-price' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
		        ],
		    ]
		);

		// Regular Price Style
		$this->add_control(
		    'price_heading',
		    [
		        'label' => __('Price', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::HEADING,
		        'separator' => 'before',
		    ]
		);
		$this->add_control(
		    'price_color',
		    [
		        'label' => __('Price Color', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::COLOR,
		        'selectors' => [
		            '{{WRAPPER}} .eel-price .eel-amount' => 'color: {{VALUE}};',
		            '{{WRAPPER}} .eel-price .eel-old-price' => 'color: {{VALUE}};',
		        ],
		    ]
		);
		$this->add_group_control(
		    \Elementor\Group_Control_Typography::get_type(),
		    [
		        'name' => 'price_typography',
		        'selector' => '{{WRAPPER}} .eel-price .eel-amount, {{WRAPPER}} .eel-price .eel-old-price',
		    ]
		);

		$this->add_responsive_control(
		    'price__margin',
		    [
		        'label' => __('Margin', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::DIMENSIONS,
		        'size_units' => ['px', 'em', '%'],
		        'selectors' => [
		            '{{WRAPPER}} .eel-price' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
		        ],
		    ]
		);

		// Sale Price Del Style (optional)
		$this->add_control(
		    'sale_price_heading',
		    [
		        'label' => __('Regular (Sale) Price', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::HEADING,
		        'separator' => 'before',
		    ]
		);
		$this->add_control(
		    'regular_price_color',
		    [
		        'label' => __('Regular Price Color', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::COLOR,
				'description' => __('when on sale price is on then work it', 'easy-elements'),
		        'selectors' => [
		            '{{WRAPPER}} .eel-sale-price' => 'color: {{VALUE}};',
		        ],
		    ]
		);
		$this->add_group_control(
		    \Elementor\Group_Control_Typography::get_type(),
		    [
		        'name' => 'regular_price_typography',
		        'selector' => '{{WRAPPER}} .eel-sale-price',
				'description' => __('when on sale price is on then work it', 'easy-elements'),
		    ]
		);

		// Period Style
		$this->add_control(
		    'period_heading',
		    [
		        'label' => __('Period', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::HEADING,
		        'separator' => 'before',
		    ]
		);
		$this->add_control(
		    'period_color',
		    [
		        'label' => __('Period Color', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::COLOR,
		        'selectors' => [
		            '{{WRAPPER}} .eel-period' => 'color: {{VALUE}};',
		        ],
		    ]
		);
		$this->add_group_control(
		    \Elementor\Group_Control_Typography::get_type(),
		    [
		        'name' => 'period_typography',
		        'selector' => '{{WRAPPER}} .eel-period',
		    ]
		);

		$this->add_responsive_control(
		    'period_margin',
		    [
		        'label' => __('Margin', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::DIMENSIONS,
		        'size_units' => ['px', 'em', '%'],
		        'selectors' => [
		            '{{WRAPPER}} .eel-price .eel-period' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
		        ],
		    ]
		);

		$this->add_control(
		    'currency_style_heading',
		    [
		        'label' => __('Currency Symbol', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::HEADING,
		        'separator' => 'before',
		    ]
		);

		$this->add_control(
		    'currency_symbol_color',
		    [
		        'label' => __('Color', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::COLOR,
		        'selectors' => [
		            '{{WRAPPER}} .eel-currency' => 'color: {{VALUE}};',
		        ],
		    ]
		);

		$this->add_group_control(
		    \Elementor\Group_Control_Typography::get_type(),
		    [
		        'name' => 'currency_symbol_typography',
		        'selector' => '{{WRAPPER}} .eel-currency',
		    ]
		);

		$this->add_responsive_control(
		    'currency_symbol_margin',
		    [
		        'label' => __('Currency Margin', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::DIMENSIONS,
		        'size_units' => ['px', 'em', '%'],
		        'selectors' => [
		            '{{WRAPPER}} .eel-currency' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
		        ],
		    ]
		);

		$this->add_responsive_control(
		    'currency_symbol_vertical_position',
		    [
		        'label' => __('Vertical Position', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::SLIDER,
		        'size_units' => ['px', '%'],
		        'range' => [
		            'px' => [
		                'min' => -50,
		                'max' => 50,
		            ],
		            '%' => [
		                'min' => -100,
		                'max' => 100,
		            ],
		        ],
		        'selectors' => [
		            '{{WRAPPER}} .eel-currency' => 'display: inline-block; transform: translateY({{SIZE}}{{UNIT}});',
		        ],
		    ]
		);
		$this->add_responsive_control('header_alignment', [
		    'label' => __('Alignment', 'easy-elements'),
		    'type' => \Elementor\Controls_Manager::CHOOSE,
		    'options' => [
		        'left' => [
		            'title' => __('Left', 'easy-elements'),
		            'icon' => 'eicon-text-align-left',
		        ],
		        'center' => [
		            'title' => __('Center', 'easy-elements'),
		            'icon' => 'eicon-text-align-center',
		        ],
		        'right' => [
		            'title' => __('Right', 'easy-elements'),
		            'icon' => 'eicon-text-align-right',
		        ],
		    ],
		    'default' => 'left',
		    'toggle' => true,
		    'selectors' => [
		        '{{WRAPPER}} .eel-price-title, {{WRAPPER}} .eel-price, {{WRAPPER}} .eel-subtitle-price' => 'text-align: {{VALUE}};',
		    ],
		]);

		$this->end_controls_section();


		$this->start_controls_section(
		    'section_features_style',
		    [
		        'label' => __('Features Style', 'easy-elements'),
		        'tab' => \Elementor\Controls_Manager::TAB_STYLE,
		    ]
		);
		$this->add_control('feature_icon_style', [
		    'label' => __('Icon Style', 'easy-elements'),
		    'type' => Controls_Manager::SELECT,
		    'options' => [
		        'icon-only' => __('Icon Only', 'easy-elements'),
		        'icon-bg' => __('Icon with Background', 'easy-elements'),
		        'icon-border' => __('Icon with Border', 'easy-elements'),
		    ],
		    'default' => 'icon-only',
		]);
		$this->add_responsive_control('feature_icon_size', [
		    'label' => __('Icon Size (px)', 'easy-elements'),
		    'type' => \Elementor\Controls_Manager::SLIDER,
		    'size_units' => ['px'],
		    'selectors' => [
		        '{{WRAPPER}} .eel-features svg.feature-icon' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
		        '{{WRAPPER}} .eel-features i.feature-icon' => 'font-size: {{SIZE}}{{UNIT}};',
		    ],
		]);
		$this->add_control('feature_icon_color', [
		    'label' => __('Icon Color', 'easy-elements'),
		    'type' => Controls_Manager::COLOR,
		    'condition' => [
		        'feature_icon_style!' => '',
		    ],
		    'selectors' => [
		        '{{WRAPPER}} .eel-features .feature-icon' => 'color: {{VALUE}}; fill: {{VALUE}};',
		    ],
		]);
		$this->add_group_control(
		    Group_Control_Background::get_type(),
		    [
		        'name' => 'feature_icon_bg',
		        'label' => __('Icon Background', 'easy-elements'),
		        'types' => ['classic', 'gradient'],
		        'selector' => '{{WRAPPER}} .eel-features .feature-icon.icon-bg',
		        'condition' => [
		            'feature_icon_style' => 'icon-bg',
		        ],
		    ]
		);
		$this->add_group_control(
		    Group_Control_Border::get_type(),
		    [
		        'name' => 'feature_icon_border',
		        'label' => __('Icon Border', 'easy-elements'),
		        'condition' => ['feature_icon_style' => 'icon-border'],
		        'selector' => '{{WRAPPER}} .eel-features .feature-icon.icon-border',
		    ]
		);
		$this->add_responsive_control('feature_icon_padding', [
		    'label' => __('Icon Padding', 'easy-elements'),
		    'type' => \Elementor\Controls_Manager::DIMENSIONS,
		    'size_units' => ['px', '%', 'em'],
		    'condition' => [
		        'feature_icon_style' => ['icon-border', 'icon-bg'],
		    ],
		    'selectors' => [
		        '{{WRAPPER}} .eel-features .feature-icon.icon-border' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
		        '{{WRAPPER}} .eel-features .feature-icon.icon-bg' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
		    ],
		]);
		$this->add_responsive_control('feature_icon_border_radius', [
		    'label' => __('Icon Border Radius', 'easy-elements'),
		    'type' => Controls_Manager::DIMENSIONS,
		    'size_units' => ['px', '%'],
		    'condition' => [
		        'feature_icon_style' => ['icon-border', 'icon-bg'],
		    ],
		    'selectors' => [
		        '{{WRAPPER}} .eel-features .feature-icon.icon-border' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
		        '{{WRAPPER}} .eel-features .feature-icon.icon-bg' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
		    ],
		]);
		$this->add_control(
		    'features_text_color',
		    [
		        'label' => __('Text Color', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::COLOR,
		        'selectors' => [
		            '{{WRAPPER}} .eel-features li' => 'color: {{VALUE}};',
		        ],
		    ]
		);
		$this->add_group_control(
		    \Elementor\Group_Control_Typography::get_type(),
		    [
		        'name' => 'features_text_typography',
		        'selector' => '{{WRAPPER}} .eel-features li',
		    ]
		);
		$this->add_group_control(
		    \Elementor\Group_Control_Border::get_type(),
		    [
		        'name' => 'features_border',
		        'label' => __('Border', 'easy-elements'),
		        'selector' => '{{WRAPPER}} .eel-features li',
		    ]
		);
		$this->add_responsive_control(
		    'features_padding',
		    [
		        'label' => __('Padding', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::DIMENSIONS,
		        'size_units' => ['px', 'em', '%'],
		        'selectors' => [
		            '{{WRAPPER}} .eel-features li' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
		        ],
		    ]
		);
		// Features list margin
		$this->add_responsive_control(
		    'features_margin',
		    [
		        'label' => __('Margin', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::DIMENSIONS,
		        'size_units' => ['px', 'em', '%'],
		        'selectors' => [
		            '{{WRAPPER}} .eel-features li' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
		        ],
		    ]
		);
		$this->add_responsive_control('feature_text_alignment', [
		    'label' => __('Alignment', 'easy-elements'),
		    'type' => \Elementor\Controls_Manager::CHOOSE,
		    'options' => [
		        'flex-start' => [
		            'title' => __('Left', 'easy-elements'),
		            'icon' => 'eicon-text-align-left',
		        ],
		        'center' => [
		            'title' => __('Center', 'easy-elements'),
		            'icon' => 'eicon-text-align-center',
		        ],
		        'flex-end' => [
		            'title' => __('Right', 'easy-elements'),
		            'icon' => 'eicon-text-align-right',
		        ],
		    ],
		    'default' => 'flex-start',
		    'toggle' => true,
		    'selectors' => [
		        '{{WRAPPER}} ul.eel-features li' => 'justify-content: {{VALUE}};',
		    ],
		]);
		$this->end_controls_section();

		$this->start_controls_section(
		    'section_button_style',
		    [
		        'label' => __('Button Style', 'easy-elements'),
		        'tab' => \Elementor\Controls_Manager::TAB_STYLE,
		    ]
		);

		$this->start_controls_tabs('button_style_tabs');

		// Normal Tab
		$this->start_controls_tab(
		    'button_style_normal',
		    [
		        'label' => __('Normal', 'easy-elements'),
		    ]
		);

		// Normal Text Color
		$this->add_control(
		    'button_text_color',
		    [
		        'label' => __('Color', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::COLOR,
		        'selectors' => [
		            '{{WRAPPER}} .eel-button' => 'color: {{VALUE}};',
		        ],
		    ]
		);

		$this->add_control(
		    'button_icon_color',
		    [
		        'label' => __('Icon Color', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::COLOR,
		        'selectors' => [
		            '{{WRAPPER}} .eel-button .eel-icon-before, {{WRAPPER}} .eel-button .eel-icon-after' => 'color: {{VALUE}};',
		            '{{WRAPPER}} .eel-button .eel-icon-before svg, {{WRAPPER}} .eel-button .eel-icon-after svg' => 'fill: {{VALUE}};',
		        ],
		    ]
		);

		// Normal Background
		$this->add_group_control(
		    \Elementor\Group_Control_Background::get_type(),
		    [
		        'name' => 'button_background',
		        'label' => __('Background', 'easy-elements'),
		        'types' => ['classic', 'gradient'],
		        'selector' => '{{WRAPPER}} .eel-button',
		    ]
		);

		$this->add_group_control(
		    \Elementor\Group_Control_Typography::get_type(),
		    [
		        'name' => 'button_typography',
		        'selector' => '{{WRAPPER}} .eel-button',
		    ]
		);

		// Normal Border
		$this->add_group_control(
		    \Elementor\Group_Control_Border::get_type(),
		    [
		        'name' => 'button_border',
		        'label' => __('Border', 'easy-elements'),
		        'selector' => '{{WRAPPER}} .eel-button',
		    ]
		);

		// Normal Box Shadow
		$this->add_group_control(
		    \Elementor\Group_Control_Box_Shadow::get_type(),
		    [
		        'name' => 'button_box_shadow',
		        'label' => __('Box Shadow', 'easy-elements'),
		        'selector' => '{{WRAPPER}} .eel-button',
		    ]
		);

		$this->end_controls_tab();

		// Hover Tab
		$this->start_controls_tab(
		    'button_style_hover',
		    [
		        'label' => __('Hover', 'easy-elements'),
		    ]
		);

		$this->add_control(
		    'button_text_color_hover',
		    [
		        'label' => __('Text Color', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::COLOR,
		        'selectors' => [
		            '{{WRAPPER}} .eel-button:hover' => 'color: {{VALUE}};',
		        ],
		    ]
		);
		$this->add_control(
		    'plane_hover_button_text_color',
		    [
		        'label' => __('Text Color (Plane Hover/Active)', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::COLOR,
		        'selectors' => [
		            '{{WRAPPER}} .eel-pricing-tab:hover .eel-button, {{WRAPPER}} .eel-pricing-tab.active .eel-button' => 'color: {{VALUE}} !important;',
		        ],
		    ]
		);
		$this->add_control(
		    'button_icon_color_hover',
		    [
		        'label' => __('Icon Color', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::COLOR,
		        'selectors' => [
		            '{{WRAPPER}} .eel-button:hover .eel-icon-before, {{WRAPPER}} .eel-button:hover .eel-icon-after' => 'color: {{VALUE}};',
		            '{{WRAPPER}} .eel-button:hover .eel-icon-before svg, {{WRAPPER}} .eel-button:hover .eel-icon-after svg' => 'fill: {{VALUE}};',
		        ],
		    ]
		);
		$this->add_control(
		    'plane_hover_button_icon_color',
		    [
		        'label' => __('Icon Color (Plane Hover/Active)', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::COLOR,
		        'selectors' => [
		            '{{WRAPPER}} {{WRAPPER}} .eel-pricing-tab:hover .eel-button .eel-icon-before, {{WRAPPER}} .eel-pricing-tab:hover .eel-button .eel-icon-after' => 'color: {{VALUE}} !important;',
		            '{{WRAPPER}} {{WRAPPER}} .eel-pricing-tab:hover .eel-button .eel-icon-before svg, {{WRAPPER}} .eel-pricing-tab:hover .eel-button .eel-icon-after svg' => 'fill: {{VALUE}} !important;',
		            '{{WRAPPER}} {{WRAPPER}} .eel-pricing-tab.active .eel-button .eel-icon-before, {{WRAPPER}} .eel-pricing-tab.active .eel-button .eel-icon-after' => 'color: {{VALUE}} !important;',
		            '{{WRAPPER}} {{WRAPPER}} .eel-pricing-tab.active .eel-button .eel-icon-before svg, {{WRAPPER}} .eel-pricing-tab.active .eel-button .eel-icon-after svg' => 'fill: {{VALUE}} !important;',
		        ],
		    ]
		);

		$this->add_group_control(
		    \Elementor\Group_Control_Background::get_type(),
		    [
		        'name' => 'button_background_hover',
		        'label' => __('Background', 'easy-elements'),
		        'types' => ['classic', 'gradient'],
		        'selector' => '{{WRAPPER}} .eel-button:hover',
		    ]
		);
		$this->add_control(
		    'plane_hover_button_background_heading',
		    [
		        'label' => __('Background (Plane Hover/Active)', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::HEADING,
		        'separator' => 'before',
		    ]
		);
		$this->add_group_control(
		    \Elementor\Group_Control_Background::get_type(),
		    [
		        'name' => 'plane_hover_button_background',
		        'label' => __('Background (Plane Hover/Active)', 'easy-elements'),
		        'types' => ['classic', 'gradient'],
		        'selector' => '{{WRAPPER}} .eel-pricing-tab:hover .eel-button, {{WRAPPER}} .eel-pricing-tab.active .eel-button',
		    ]
		);

		$this->add_group_control(
		    \Elementor\Group_Control_Border::get_type(),
		    [
		        'name' => 'button_border_hover',
		        'label' => __('Border', 'easy-elements'),
		        'selector' => '{{WRAPPER}} .eel-button:hover',
		    ]
		);

		$this->add_group_control(
		    \Elementor\Group_Control_Box_Shadow::get_type(),
		    [
		        'name' => 'button_box_shadow_hover',
		        'label' => __('Box Shadow', 'easy-elements'),
		        'selector' => '{{WRAPPER}} .eel-button:hover',
		    ]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_responsive_control(
		    'button_border_radius',
		    [
		        'label' => __('Border Radius', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::DIMENSIONS,
		        'size_units' => ['px', '%', 'em'],
				'separator' => 'before',
		        'selectors' => [
		            '{{WRAPPER}} .eel-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
		        ],
		    ]
		);

		$this->add_responsive_control(
		    'button_padding',
		    [
		        'label' => __('Padding', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::DIMENSIONS,
		        'size_units' => ['px', 'em', '%'],
		        'selectors' => [
		            '{{WRAPPER}} .eel-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
		        ],
		    ]
		);

		$this->add_responsive_control(
		    'button_margin',
		    [
		        'label' => __('Margin', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::DIMENSIONS,
		        'size_units' => ['px', 'em', '%'],
		        'selectors' => [
		            '{{WRAPPER}} .eel-button' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
		        ],
		    ]
		);

		$this->end_controls_section();

		$this->start_controls_section(
		    'section_button_subtext_style',
		    [
		        'label' => __('Button Subtext Style', 'easy-elements'),
		        'tab' => \Elementor\Controls_Manager::TAB_STYLE,
		    ]
		);

		$this->add_control(
		    'button_subtext_color',
		    [
		        'label' => __('Color', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::COLOR,
		        'selectors' => [
		            '{{WRAPPER}} .eel-button-subtext' => 'color: {{VALUE}};',
		        ],
		    ]
		);

		$this->add_group_control(
		    \Elementor\Group_Control_Typography::get_type(),
		    [
		        'name' => 'button_subtext_typography',
		        'label' => __('Typography', 'easy-elements'),
		        'selector' => '{{WRAPPER}} .eel-button-subtext',
		    ]
		);

		$this->add_responsive_control(
		    'button_margin_sub',
		    [
		        'label' => __('Margin', 'easy-elements'),
		        'type' => \Elementor\Controls_Manager::DIMENSIONS,
		        'size_units' => ['px', 'em', '%'],
		        'selectors' => [
		            '{{WRAPPER}} .eel-button-subtext' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
		        ],
		    ]
		);

		$this->end_controls_section();
	}

	protected function render() {
	    $settings = $this->get_settings_for_display();
		$skin_style    = $settings['skin_style'] ?? '';
		$tabs = $settings['tab_list'];
        $plans = $settings['plan_list'];
		?>
		<div class="eel-pricing-tab-area eel-<?php echo esc_attr($skin_style); ?>">
			<?php		
				if($skin_style){
					include plugin_dir_path(__FILE__) . 'skins/' . $skin_style . '.php';
				}
			?>
		</div>
		<?php 
	}
}
