<?php
namespace EasyElements_Elementor\Pro\Widgets;
use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use Elementor\Group_Control_Image_Size;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Easyel_Product_Slider_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'eel-product-slider';
	}

	public function get_title() {
		return __( 'Product Slider', 'easy-elements-pro' );
	}

	public function get_icon() {
		return 'easyicon easyelIcon-process-grid';
	}

	public function get_categories() {
		return [ 'easyelements_category_pro' ];
	}

	/**
     * Enqueue styles and scripts specific to this widget
     */

	public function get_keywords()
    {
        return [
            'woo',
            'woocommerce',
            'woo product slider',
            'woocommerce product slider',
            'product gallery',
            'woocommerce slider',
            'gallery',
        ];
    }

	public function get_style_depends() {
        return [
            'eel-product-slider',
        ];
    }

	private function easyel_product_categories() {
        $options = array();
        $taxonomy = 'product_cat';

        if (!empty($taxonomy)) {
            // Get categories for post type.
            $terms = get_terms(
                    array(
                        'taxonomy' => $taxonomy,
                        'hide_empty' => false,
                    )
            );
            if (!empty($terms)) {
                foreach ($terms as $term) {
                    if (isset($term)) {
                        if (isset($term->slug) && isset($term->name)) {
                            $options[$term->slug] = $term->name;
                        }
                    }
                }
            }
        }

        return $options;
    }

	private function easyel_all_products() {
		$options = [];

		$args = [
			'post_type'      => 'product',
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'orderby'        => 'title',
			'order'          => 'ASC',
		];

		$products = get_posts($args);

		if (!empty($products)) {
			foreach ($products as $product) {
				$options[$product->ID] = $product->post_title;
			}
		}

		return $options;
	}

    protected function register_controls() {
		if (!function_exists('WC')) {
            return;
        }
		// content tab.
		$this->register_content_general_section();
		$this->register_product_badge_section();
		$this->register_product_display_section();
		$this->register_add_cart_text();
		$this->register_product_group_button();
		
		// style tab.
		$this->easyel_general_style_tab();
		$this->easyel_body_image_area();
		$this->easyel_body_content();
		$this->easyel_title_style();
		$this->easyel_desc_style();
		$this->easyel_add_to_cart();
		$this->easyel_badge_style();
		$this->easyel_price_style_tab();
		$this->easyel_rating_style_tab();
		$this->easyel_product_category();
		$this->easyel_quantity_content();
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
			'template_style',
			[
				'label'       => esc_html__( 'Style', 'easy-elements-pro' ),
				'type'           => Controls_Manager::SELECT,
				'options'        => array(
					'easyel-style-1'    => __( 'Style 1', 'easy-elements-pro' ),
					'easyel-style-2'    => __( 'Style 2', 'easy-elements-pro' ),
					'easyel-style-3'    => __( 'Style 3', 'easy-elements-pro' ),
					'easyel-style-4'    => __( 'Style 4', 'easy-elements-pro' ),
					'easyel-style-5'    => __( 'Style 5', 'easy-elements-pro' ),
					'easyel-style-6'    => __( 'Style 6', 'easy-elements-pro' ),
					'easyel-style-7'    => __( 'Style 7', 'easy-elements-pro' ),
					'easyel-style-8'    => __( 'Style 8', 'easy-elements-pro' ),
				),
				'default'     => 'easyel-style-1',
				'label_block' => true,             
			]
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
			'easyel_enable_title_link',
			[
				'label'        => esc_html__('Enable Title Link?', 'easy-elements'),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__('Yes', 'easy-elements'),
				'label_off'    => esc_html__('No', 'easy-elements'),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'grid_title_tag',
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
				],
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
			'easyel_enable_group_btn',
			[
				'label'        => esc_html__('Enable Group Button?', 'easy-elements'),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__('Yes', 'easy-elements'),
				'label_off'    => esc_html__('No', 'easy-elements'),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition' => [
					'template_style!' => ['easyel-style-1', 'easyel-style-3'],
				],
			]
		);

		$this->end_controls_section();

		/*******************************
		 * SLIDER Settings
		 *****/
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
            'easyel_product_grid_section', 
            [
            'label' => esc_html__('Query', 'easy-elements-pro'),
        ]);

		$this->add_control(
            'product_grid_type', 
			[
				'label' => esc_html__('Product Type', 'easy-elements-pro'),
				'type' => Controls_Manager::SELECT,
				'default' => 'recent_products',
				'options' => [
					'featured_products' => esc_html__('Featured Products', 'easy-elements-pro'),
					'sale_products' => esc_html__('Sale Products', 'easy-elements-pro'),
					'best_selling_products' => esc_html__('Best Selling Products', 'easy-elements-pro'),
					'recent_products' => esc_html__('Recent Products', 'easy-elements-pro'),
					'top_rated_products' => esc_html__('Top Rated Products', 'easy-elements-pro'),
					'custom' => esc_html__('Custom Selection', 'easy-elements-pro'),
				],
				
            ]
        );

        // Product categories.
        $this->add_control(
            'easyel_product_cat', [
				'type' => \Elementor\Controls_Manager::SELECT2,
				'label' => esc_html__('Include Categories', 'easy-elements-pro'),
				'options' => $this->easyel_product_categories(),
				'label_block' => true,
            	'multiple' => true,
				'condition' => ['product_grid_type!' => 'custom' ]
            ]
        );

		$this->add_control(
            'easyel_exclude_product', 
        	[
				'label'       => esc_html__('Exclude Products', 'easy-elements-pro'),
				'type'        => 'select2',
				'label_block' => true,
				'multiple'    => true,
				'options'     => $this->easyel_all_products(),
				'condition'   => [
					'product_grid_type!' => [ 'custom'],
				],
			]
		);

        $this->add_control(
            'easyel_exclude_categories', 
            [
            'label'       => esc_html__('Exclude Categories', 'easy-elements-pro'),
            'type'        => Controls_Manager::SELECT2,
            'label_block' => true,
            'multiple'    => true,
           	'options' => $this->easyel_product_categories(),
            'condition'   => [
              'product_grid_type!' => [ 'custom'  ],
            ],
        ]);

		$this->add_control(
            'product_per_page', 
			[
				'label' => esc_html__('Products Per Page', 'easy-elements-pro'),
				'type' => Controls_Manager::NUMBER,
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
					'_price'     => __('Price', 'easy-elements-pro'),
            		'_sku'       => __('SKU', 'easy-elements-pro'),
					'author' => esc_html__('Author', 'easy-elements-pro'),
					'title' => esc_html__('Title', 'easy-elements-pro'),
					'modified' => esc_html__('Modified', 'easy-elements-pro'),
					'rand' => esc_html__('Random', 'easy-elements-pro'),
					'comment_count' => esc_html__('Comment count', 'easy-elements-pro'),
					'menu_order' => esc_html__('Menu order', 'easy-elements-pro'),
				],
				'condition' => [
					'product_grid_type!' => [ 'best_selling_products', 'top_rated_products' ],
				]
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

		$this->add_control('offset_product', [
            'label' => __('Offset', 'easy-elements-pro'),
            'type' => Controls_Manager::NUMBER,
            'default' => 0,
            'condition' => [
                'product_grid_type!' => 'custom',
            ]
        ]);

		$this->add_control(
			'easeyel_custom_select_product', 
			[
				'label'       => esc_html__('Select Products', 'easy-elements-pro'),
				'type'        => Controls_Manager::SELECT2,
				'label_block' => true,
				'multiple'    => true,
				'options'     => $this->easyel_all_products(),
				'condition'   => [
					'product_grid_type' => 'custom',
				],
			]
		);

		$this->add_control(
			'hide_out_off_stock',
			[
				'label'        => esc_html__( 'Hide Out of Stock', 'easy-elements-pro' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'easy-elements-pro' ),
				'label_off'    => esc_html__( 'Hide', 'easy-elements-pro' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'description'  => sprintf(
					/* translators: %s: WooCommerce stock settings URL */
					__( 'Control visibility of out-of-stock products. This will <strong>not work</strong> if WooCommerce Out of Stock Visibility is checked. See <a href="%s" target="_blank">Inventory Settings</a>.', 'easy-elements-pro' ),
					admin_url( 'admin.php?page=wc-settings&tab=products&section=inventory' )
				),
			]
		);

		$this->end_controls_section();

	}

	public function register_product_badge_section() {
		$this->start_controls_section(
            'easyel_product_out_off_stock_badge', 
            [
            'label' => esc_html__('Sale / Stock Badge', 'easy-elements-pro'),
        ]);

		$this->add_control(
			'show_sale_badge',
			[
				'label'        => esc_html__( 'Show Sale Badge', 'easy-elements-pro' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'easy-elements-pro' ),
				'label_off'    => esc_html__( 'Hide', 'easy-elements-pro' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
		    'easyel_sale_text',
		    [
			    'label'       => esc_html__( 'Sale Text', 'easy-elements-pro' ),
			    'type'        => Controls_Manager::TEXT,
			    'separator' => 'before',
                'ai' => [
					'active' => false,
				],
				'condition' => ['show_sale_badge' => 'yes']
		    ]
	    );

		$this->add_control(
			'show_outof_stock_badge',
			[
				'label'        => esc_html__( 'Show Out of Stock', 'easy-elements-pro' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'easy-elements-pro' ),
				'label_off'    => esc_html__( 'Hide', 'easy-elements-pro' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

	    $this->add_control(
		    'outof_stock_text',
		    [
			    'label'   => esc_html__( 'Stock Out Text', 'easy-elements-pro' ),
			    'type'    => Controls_Manager::TEXT,
                'default' => esc_html__( 'Out of stock', 'easy-elements-pro' ),
                'ai'      => [ 'active' => false ],
				'condition' => ['show_outof_stock_badge' => 'yes']
		    ]
	    );

		$this->end_controls_section();
	}

	public function register_product_display_section() {
		$this->start_controls_section(
            'easyel_product_display_option', 
            [
            'label' => esc_html__('Product Display Option', 'easy-elements-pro'),
        ]);

		$this->add_control(
			'product_desc_on_off',
			[
				'label'        => esc_html__( 'Show Excerpt?', 'easy-elements-pro' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'easy-elements-pro' ),
				'label_off'    => esc_html__( 'Hide', 'easy-elements-pro' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);

		$this->add_control(
			'product_price_on_off',
			[
				'label'        => esc_html__( 'Product Price?', 'easy-elements-pro' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'easy-elements-pro' ),
				'label_off'    => esc_html__( 'Hide', 'easy-elements-pro' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'product_rating_on_off',
			[
				'label'        => esc_html__( 'Product Rating', 'easy-elements-pro' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'easy-elements-pro' ),
				'label_off'    => esc_html__( 'Hide', 'easy-elements-pro' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);

		$this->add_control(
			'product_category_on_off',
			[
				'label'        => esc_html__( 'Product Category', 'easy-elements-pro' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'easy-elements-pro' ),
				'label_off'    => esc_html__( 'Hide', 'easy-elements-pro' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);
		$this->add_control(
			'product_quantity_on_off',
			[
				'label'        => esc_html__( 'Quantity Button', 'easy-elements-pro' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'easy-elements-pro' ),
				'label_off'    => esc_html__( 'Hide', 'easy-elements-pro' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'title',
			[
				'type' => \Elementor\Controls_Manager::HEADING,
			]
		);

		$repeater->add_control(
			'item_key',
			[
				'type' => \Elementor\Controls_Manager::HIDDEN,
			]
		);

		$this->add_control(
			'enable_custom_ordering',
			[
				'label'        => esc_html__( 'Custom Ordering', 'easy-elements-pro' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'easy-elements-pro' ),
				'label_off'    => esc_html__( 'No', 'easy-elements-pro' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		$default_value = [
			[
				'title'    => esc_html__( 'Ratings', 'easy-elements-pro' ),
				'item_key' => 'ratings',
			],
			[
				'title'    => esc_html__( 'Title', 'easy-elements-pro' ),
				'item_key' => 'title',
			],
			[
				'title'    => esc_html__( 'Price', 'easy-elements-pro' ),
				'item_key' => 'price',
			],
			[
				'title'    => esc_html__( 'Description', 'easy-elements-pro' ),
				'item_key' => 'description',
			],
			[
				'title'    => esc_html__( 'Category', 'easy-elements-pro' ),
				'item_key' => 'category',
			],
		];

		$this->add_control(
			'easyel_custom_contents_ordering',
			[
				'label'       => esc_html__( 'Content Ordering', 'easy-elements-pro' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => $default_value,
				'title_field' => '{{{ title }}}',
				'condition'   => [
				 	'enable_custom_ordering' => 'yes',
				]
			]
		);

		$this->add_control(
		    'easyel_excerpt_length',
		    [
			    'label'       => esc_html__( 'Excerpt Length', 'easy-elements-pro' ),
			    'type'        => Controls_Manager::TEXT,
			    'separator' => 'before',
                'ai' => [
					'active' => false,
				],
				'condition' => ['product_desc_on_off' => 'yes'],
		    ]
	    );

		$this->end_controls_section();
	}

	public function register_add_cart_text() {

		$this->start_controls_section(
			'easyel_add_to_cart_section',
			[
				'label' => __( 'Add to Cart', 'easy-elements-pro' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'add_to_cart_text_simple',
			[
				'label'       => esc_html__('Simple Product Text', 'easy-elements-pro'),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				 'separator' => 'before',
                'ai' => [
					'active' => false,
				],
				'default'     => esc_html__('Add to Cart', 'easy-elements-pro'),
			]
		);

		$this->add_control(
			'add_to_cart_text_variable',
			[
				'label'   => esc_html__('Variable Product Text', 'easy-elements-pro'),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				 'separator' => 'before',
                'ai' => [
					'active' => false,
				],
				'default' => esc_html__('Select Options', 'easy-elements-pro'),
			]
		);

		$this->add_control(
			'add_to_cart_text_grouped',
			[
				'label'   => esc_html__('Grouped Product Text', 'easy-elements-pro'),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				 'separator' => 'before',
                'ai' => [
					'active' => false,
				],
				'default' => esc_html__('View Products', 'easy-elements-pro'),
			]
		);

		$this->add_control(
			'add_to_cart_text_external',
			[
				'label'   => esc_html__('External Product Text', 'easy-elements-pro'),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				 'separator' => 'before',
                'ai' => [
					'active' => false,
				],
				'default' => esc_html__('Buy Now', 'easy-elements-pro'),
			]
		);

		$this->add_control(
			'add_to_cart_text_outofstock',
			[
				'label'   => esc_html__('Out of Stock Text', 'easy-elements-pro'),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				 'separator' => 'before',
                'ai' => [
					'active' => false,
				],
				'default' => esc_html__('Out of Stock', 'easy-elements-pro'),
			]
		);

		$this->add_control(
			'add_to_cart_text_readmore',
			[
				'label'   => esc_html__('Read More Text (Not Purchasable)', 'easy-elements-pro'),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				 'separator' => 'before',
                'ai' => [
					'active' => false,
				],
				'default' => esc_html__('Read More', 'easy-elements-pro'),
			]
		);

		$this->add_control(
			'add_to_cart_icon',
			[
				'label' => __('Add to Cart Icon', 'easy-elements-pro'),
				'type'  => Controls_Manager::ICONS,
				'default' => [
					'value' => 'fas fa-shopping-cart',
					'library' => 'fa-solid',
				],
			]
		);


		$this->end_controls_section();
	}

	public function register_product_group_button() {

		$this->start_controls_section(
			'easyel_product_group_button_section',
			[
				'label' => __( 'Group Button Settings', 'easy-elements-pro' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
				'condition' => [
					'template_style!' => ['easyel-style-1', 'easyel-style-3'],
					'easyel_enable_group_btn' => 'yes',
				],
			]
		 );			
			$this->add_control(
				'easyel_group_btn_style', [
					'label' => esc_html__('Group Button Style', 'easy-elements-pro'),
					'type' => Controls_Manager::SELECT,
					'default'      => 'easyel_icon_text',
					'options' => [
						'easyel_only_icon' => esc_html__('Only Icon', 'easy-elements-pro'),
						'easyel_icon_text' => esc_html__('Icon + Text', 'easy-elements-pro')
					],
				]
			);
			$this->add_control(
				'easyel_group_btn_position', [
					'label' => esc_html__('Group Button Position', 'easy-elements-pro'),
					'type' => Controls_Manager::SELECT,
					'default'      => 'easyel_default_posi',
					'options' => [
						'easyel_default_posi' => esc_html__('Default', 'easy-elements-pro'),
						'easyel_left_posti' => esc_html__('Left Side', 'easy-elements-pro'),
						'easyel_right_posti' => esc_html__('Right Side', 'easy-elements-pro')
					],
					'condition' => [
						'template_style!' => ['easyel-style-8'],
					]
				]
			);
			$this->add_control(
				'easyel_group_btn_top_posi',
				[
					'label' => esc_html__( 'Top Position', 'easy-elements-pro' ),
					'type' => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px', '%','rem' ],
					'selectors' => [
						'{{WRAPPER}} .easyel-product-group-btn' => 'top: {{SIZE}}{{UNIT}} !important;',
					],
				]
			);
			$this->add_control(
				'easyel_group_btn_left_posi',
				[
					'label' => esc_html__( 'Left Position', 'easy-elements-pro' ),
					'type' => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px', '%','rem' ],
					'selectors' => [
						'{{WRAPPER}} .easyel-product-group-btn' => 'left: {{SIZE}}{{UNIT}} !important;',
					],
					'condition' => [
						'easyel_group_btn_position' => ['easyel_default_posi', 'easyel_left_posti'],
					],
				]
			);
			$this->add_control(
				'easyel_group_btn_right_posi',
				[
					'label' => esc_html__( 'Right Position', 'easy-elements-pro' ),
					'type' => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px', '%','rem' ],
					'selectors' => [
						'{{WRAPPER}} .easyel-product-group-btn' => 'right: {{SIZE}}{{UNIT}} !important;',
					],
					'condition' => [
						'easyel_group_btn_position' => ['easyel_default_posi', 'easyel_right_posti'],
					],
					'separator' => 'after',
				]
			);
			$this->add_control(
				'quick_view_icon',
				[
					'label' => __('Quick View Icon', 'easy-elements-pro'),
					'type'  => Controls_Manager::ICONS,
				]
			);
			$this->add_control(
				'quick_compare_icon',
				[
					'label' => __('Compare Icon', 'easy-elements-pro'),
					'type'  => Controls_Manager::ICONS,
				]
			);
			$this->add_control(
				'quick_wishlist_icon',
				[
					'label' => __('Wishlist Icon', 'easy-elements-pro'),
					'type'  => Controls_Manager::ICONS,
				]
			);
			$this->add_control(
				'easyel_product_group_button_style_section',
				[
					'label' => esc_html__( 'Style Options', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::HEADING,
					'separator' => 'before',
				]
			);
			$this->add_group_control(
				\Elementor\Group_Control_Typography::get_type(),
				[
					'name' => 'easyel_group_btn_typography',
					'selector' => '{{WRAPPER}} .easyel-woocommerce-product-grid .easyel-product-group-btn .easyel-pg-btn a > span, {{WRAPPER}} .easyel-pg-btn .added_to_cart',
				]
			);
			$this->add_control(
				'easyel_group_btn_icon_size',
				[
					'label' => esc_html__( 'Icon Size', 'easy-elements-pro' ),
					'type' => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px', '%','rem' ],
					'selectors' => [
						'{{WRAPPER}} .easyel-pg-btn a i' => 'font-size: {{SIZE}}{{UNIT}};',
						'{{WRAPPER}} .easyel-pg-btn a svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
					],
				]
			);
			$this->start_controls_tabs( 'easyel_group_button_tabs' );
				// Normal
				$this->start_controls_tab(
					'easyel_group_button_normal',
					[
						'label' => __( 'Normal', 'easy-elements-pro' ),
					]
				 );
				 	$this->add_control(
						'easyel_group_btn_color',
						[
							'label' => __( 'Text Color', 'easy-elements-pro' ),
							'type'  => \Elementor\Controls_Manager::COLOR,
							'selectors' => [
								'{{WRAPPER}} .easyel-pg-btn a'     => 'color: {{VALUE}};',
								'{{WRAPPER}} .easyel-pg-btn a svg'   => 'fill: {{VALUE}};',
							],
						]
					);
					$this->add_control(
						'easyel_group_btn_bg',
						[
							'label' => __( 'Background Color', 'easy-elements-pro' ),
							'type'  => \Elementor\Controls_Manager::COLOR,
							'selectors' => [
								'{{WRAPPER}} .easyel-pg-btn a' => 'background-color: {{VALUE}};',
							],
						]
					);
					$this->add_responsive_control(
						'easyel_group_btn_padding',
						[
							'label' => __( 'Padding', 'easy-elements-pro' ),
							'type'  => \Elementor\Controls_Manager::DIMENSIONS,
							'selectors' => [
								'{{WRAPPER}} .easyel-pg-btn a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							],
						]
					);
					$this->add_responsive_control(
						'easyel_group_btn_radius',
						[
							'label' => __( 'Border Radius', 'easy-elements-pro' ),
							'type'  => \Elementor\Controls_Manager::DIMENSIONS,
							'selectors' => [
								'{{WRAPPER}} .easyel-pg-btn a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							],
						]
					);
					$this->add_group_control(
						\Elementor\Group_Control_Border::get_type(),
						[
							'name' => 'easyel_group_btn_border',
							'selector' => '{{WRAPPER}} .easyel-pg-btn a',
						]
					);
					$this->add_control(
						'easyel_group_btn_width',
						[
							'label' => esc_html__( 'Button Width', 'easy-elements-pro' ),
							'type' => \Elementor\Controls_Manager::SLIDER,
							'size_units' => [ 'px', '%','rem' ],
							'selectors' => [
								'{{WRAPPER}} .easyel-pg-btn, {{WRAPPER}} .easyel-pg-btn a' => 'width: {{SIZE}}{{UNIT}};',
							],
						]
					);
					$this->add_control(
						'easyel_group_btn_height',
						[
							'label' => esc_html__( 'Button Height', 'easy-elements-pro' ),
							'type' => \Elementor\Controls_Manager::SLIDER,
							'size_units' => [ 'px', '%','rem' ],
							'selectors' => [
								'{{WRAPPER}} .easyel-pg-btn, {{WRAPPER}} .easyel-pg-btn a' => 'height: {{SIZE}}{{UNIT}};',
							],
						]
					);

				$this->end_controls_tab();

				// Hover 
				$this->start_controls_tab(
					'easyel_group_button_hover',
					[
						'label' => __( 'Hover', 'easy-elements-pro' ),
					]
				 );
					$this->add_control(
						'easyel_group_btn_bg_hover',
						[
							'label' => __( 'Background Color', 'easy-elements-pro' ),
							'type'  => \Elementor\Controls_Manager::COLOR,
							'selectors' => [
								'{{WRAPPER}} .easyel-pg-btn a:hover' => 'background-color: {{VALUE}};',
							],
						]
					);
					$this->add_control(
						'easyel_group_btn_color_hover',
						[
							'label' => __( 'Color', 'easy-elements-pro' ),
							'type'  => \Elementor\Controls_Manager::COLOR,
							'selectors' => [
								'{{WRAPPER}} .easyel-pg-btn a:hover'   => 'color: {{VALUE}};',
								'{{WRAPPER}} .easyel-pg-btn a:hover svg' => 'fill: {{VALUE}};',
							],
						]
					);
					$this->add_control(
						'easyel_group_btn_border_color_hover',
						[
							'label' => __( 'Hover Border Color', 'easy-elements-pro' ),
							'type'  => \Elementor\Controls_Manager::COLOR,
							'selectors' => [
								'{{WRAPPER}} .easyel-pg-btn a:hover'   => 'border-color: {{VALUE}};',
							],
						]
					);
				$this->end_controls_tab();
			$this->end_controls_tabs();
		$this->end_controls_section();
	}

	//-------------------------------------
		// Style Tab Area 
	//-------------------------------------
	public function easyel_general_style_tab() {
		$this->start_controls_section(
			'deals_general_style',
			[
				'label' => __('General', 'easy-elements-pro'),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'deals_bg_color',
			[
				'label' => __('Background Color', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name' => 'deals_border',
				'label' => __('Border', 'easy-elements-pro'),
				'selector' => '{{WRAPPER}} .easyel-single-shopping-card, {{WRAPPER}} .easyel-style-8',
			]
		);

		
		$this->add_responsive_control(
			'deals_border_radius',
			[
				'label' => __('Border Radius', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%', 'em'],
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		
		$this->add_responsive_control(
			'deals_padding',
			[
				'label' => __('Padding', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'deals_margin',
			[
				'label' => __('Margin', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

	}

	public function easyel_body_content() {
		$this->start_controls_section(
			'body_content_style',
			[
				'label' => __('Body Content', 'easy-elements-pro'),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'body_bg_color',
			[
				'label' => __('Background Color', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-body-content' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'body_margin',
			[
				'label' => __('Margin', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-body-content' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'body_padding',
			[
				'label' => __('Padding', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-body-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'body_border_radius',
			[
				'label' => __('Border Radius', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-body-content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'body_text_align',
			[
				'label' => __('Text Alignment', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => __('Left', 'easy-elements-pro'),
						'icon' => 'eicon-text-align-left',
					],
					'center' => [
						'title' => __('Center', 'easy-elements-pro'),
						'icon' => 'eicon-text-align-center',
					],
					'right' => [
						'title' => __('Right', 'easy-elements-pro'),
						'icon' => 'eicon-text-align-right',
					],
				],
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-body-content' => 'text-align: {{VALUE}};',
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-body-content .easyel-price-area .price, {{WRAPPER}} .easyel-product-grid-rating, {{WRAPPER}} .easyel-single-shopping-card .easyel-cart-counter-action' => 'justify-content: {{VALUE}};',
				],
			]
		);
		
		$this->end_controls_section();
	}

	public function easyel_body_image_area() {
		$this->start_controls_section(
			'image_area_style',
			[
				'label' => __('Image Area', 'easy-elements-pro'),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'image_area_bg_color',
			[
				'label' => __('Background Color', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-image-and-action-area-wrapper' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'image_area_margin',
			[
				'label' => __('Margin', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-image-and-action-area-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'image_area_padding',
			[
				'label' => __('Padding', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-image-and-action-area-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'image_area_border_radius',
			[
				'label' => __('Border Radius', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-image-and-action-area-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);		
		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name' => 'image_area_border',
				'selector' => '{{WRAPPER}} .easyel-single-shopping-card .easyel-image-and-action-area-wrapper',
			]
		);
		$this->end_controls_section();
	}

	public function easyel_title_style() {
		$this->start_controls_section(
			'title_style_section',
			[
				'label' => __('Title', 'easy-elements-pro'),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'label' => __('Typography', 'easy-elements-pro'),
				'selector' => '{{WRAPPER}} .easyel-single-shopping-card .easyel-body-content .easyel-title',
			]
		);

		$this->add_responsive_control(
			'title_margin',
			[
				'label' => __('Margin', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-body-content .easyel-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'title_color',
			[
				'label' => __('Text Color', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-body-content .easyel-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'title_hover_color',
			[
				'label' => __('Text Color (Hover)', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-body-content .easyel-title:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

	}

	public function easyel_desc_style() {
		$this->start_controls_section(
			'desc_style_section',
			[
				'label' => __('Description', 'easy-elements-pro'),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => ['product_desc_on_off' => 'yes']
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'desc_typography',
				'label' => __('Typography', 'easy-elements-pro'),
				'selector' => '{{WRAPPER}} .easyel-product-desc',
			]
		);

		$this->add_responsive_control(
			'desc_margin',
			[
				'label' => __('Margin', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'selectors' => [
					'{{WRAPPER}} .easyel-product-desc' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'desc_color',
			[
				'label' => __('Text Color', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-product-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'desc_hover_color',
			[
				'label' => __('Text Color (Hover)', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-product-desc:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

	}

	public function easyel_add_to_cart() {
		$this->start_controls_section(
			'add_to_cart_style_section',
			[
				'label' => __('Add To Cart', 'easy-elements-pro'),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);
		
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'add_to_cart_typography',
				'label' => __('Typography', 'easy-elements-pro'),
				'selector' => '{{WRAPPER}} .easyel-single-shopping-card .easyel-add-tocart-btn,
							{{WRAPPER}} .easyel-single-shopping-card .added_to_cart',
			]
		);

		// Tabs: Normal & Hover
		$this->start_controls_tabs('add_to_cart_tabs');

		// Normal Tab
		$this->start_controls_tab(
			'add_to_cart_normal_tab',
			[
				'label' => __('Normal', 'easy-elements-pro'),
			]
		);

		$this->add_control(
			'add_to_cart_bg',
			[
				'label' => __('Background Color', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-add-tocart-btn,
					{{WRAPPER}} .easyel-single-shopping-card .added_to_cart' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'add_to_cart_color',
			[
				'label' => __('Text Color', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-add-tocart-btn,
					{{WRAPPER}} .easyel-single-shopping-card .added_to_cart' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'add_to_cart_padding',
			[
				'label' => __('Padding', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-add-tocart-btn,
					{{WRAPPER}} .easyel-single-shopping-card .added_to_cart' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
				],
			]
		);
		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name' => 'add_to_cart_border',
				'label' => __('Border', 'easy-elements-pro'),
				'selector' => '{{WRAPPER}} .easyel-single-shopping-card .easyel-add-tocart-btn,
							{{WRAPPER}} .easyel-single-shopping-card .added_to_cart',
			]
		);

		$this->add_control(
			'add_to_cart_icon_color',
			[
				'label' => __('Icon Color', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .arrow-icon svg,
					{{WRAPPER}} .easyel-single-shopping-card .arrow-icon i' => 'color: {{VALUE}}; fill: {{VALUE}};',
				],
			]
		); 

		$this->add_responsive_control(
			'add_to_cart_icon_size',
			[
				'label' => __('Icon Size', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .arrow-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'add_to_cart_icon_spacing',
			[
				'label' => __('Icon Spacing', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .arrow-icon' => 'margin-left: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_tab(); 

		$this->start_controls_tab(
			'add_to_cart_hover_tab',
			[
				'label' => __('Hover', 'easy-elements-pro'),
			]
		);

		$this->add_control(
			'add_to_cart_bg_hover',
			[
				'label' => __('Background Color', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-add-tocart-btn:hover,
					{{WRAPPER}} .easyel-single-shopping-card .added_to_cart:hover' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'add_to_cart_color_hover',
			[
				'label' => __('Text Color', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-add-tocart-btn:hover,
					{{WRAPPER}} .easyel-single-shopping-card .added_to_cart:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'add_to_cart_icon_color_hover',
			[
				'label' => __('Icon Color (Hover)', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-add-tocart-btn:hover .arrow-icon svg,
					{{WRAPPER}} .easyel-single-shopping-card .easyel-add-tocart-btn:hover .arrow-icon i,
					{{WRAPPER}} .easyel-single-shopping-card .added_to_cart:hover .arrow-icon svg,
					{{WRAPPER}} .easyel-single-shopping-card .added_to_cart:hover .arrow-icon i' => 'color: {{VALUE}}; fill: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name' => 'add_to_cart_border_hover',
				'label' => __('Border', 'easy-elements-pro'),
				'selector' => '{{WRAPPER}} .easyel-single-shopping-card .easyel-add-tocart-btn:hover,
							{{WRAPPER}} .easyel-single-shopping-card .added_to_cart:hover',
			]
		);

		$this->end_controls_tab(); 
		$this->end_controls_tabs();

		$this->end_controls_section();

	}

	public function easyel_badge_style() {
		$this->start_controls_section(
			'easyel_badge_style_section',
			[
				'label' => __( 'Badge', 'easy-elements-pro' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'badge_position',
			[
				'label'   => __( 'Badge Position', 'easy-elements-pro' ),
				'type'    => \Elementor\Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => __( 'Left', 'easy-elements-pro' ),
						'icon'  => 'eicon-h-align-left',
					],
					'right' => [
						'title' => __( 'Right', 'easy-elements-pro' ),
						'icon'  => 'eicon-h-align-right',
					],
				],
				'default' => 'left',
				'toggle'  => true,
			]
		);

		$this->add_control(
			'badge_text_color_easyel',
			[
				'label'     => __( 'Text Color', 'easy-elements-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-onsale-offer span' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'badge_bg_color',
			[
				'label'     => __( 'Background Color', 'easy-elements-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-onsale-offer span' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'badge__padding',
			[
				'label'      => __( 'Padding', 'easy-elements-pro' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%'],
				'selectors'  => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-onsale-offer span' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'badge_border_radius',
			[
				'label'      => __( 'Border Radius', 'easy-elements-pro' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%'],
				'selectors'  => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-onsale-offer span' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'badge_border',
				'selector' => '{{WRAPPER}} .easyel-single-shopping-card .easyel-onsale-offer span',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'badge_shadow',
				'selector' => '{{WRAPPER}} .easyel-single-shopping-card .easyel-onsale-offer span',
			]
		);

		$this->end_controls_section();

	}

	public function easyel_price_style_tab() {
		$this->start_controls_section(
			'easyel_price_style_section',
			[
				'label' => esc_html__( 'Price', 'easy-elements' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => ['product_price_on_off' => 'yes'],
			]
		);

		$this->add_responsive_control(
			'easyel_price_margin',
			[
				'label'      => esc_html__('Margin', 'easy-elements'),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%', 'em'],
				'selectors'  => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-body-content .easyel-price-area .price' =>
					'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name'     => 'easyel_price_typography',
				'label'    => esc_html__('Typography', 'easy-elements'),
				'selector' => '{{WRAPPER}} .easyel-single-shopping-card .easyel-body-content .easyel-price-area .price .amount',
			]
		);
		$this->add_control(
			'easyel_normal_price_color',
			[
				'label'     => esc_html__('Price Color', 'easy-elements'),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-body-content .easyel-price-area .price ins' =>
					'color: {{VALUE}};',
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-body-content .easyel-price-area .price .amount' =>
					'color: {{VALUE}};',
				],
			]
		);


		$this->add_control(
			'easyel_del_line_color',
			[
				'label'     => esc_html__('Del Price Color', 'easy-elements'),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-body-content .easyel-price-area .price del .amount' => 'color: {{VALUE}};',
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-body-content .easyel-price-area .price del' => 'text-decoration-color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name'     => 'easyel_del_price_typography',
				'label'    => esc_html__('Del Price Typography', 'easy-elements'),
				'selector' => '{{WRAPPER}} .easyel-single-shopping-card .easyel-body-content .easyel-price-area .price del .amount',
			]
		);

		$this->end_controls_section();

	}

	public function easyel_rating_style_tab() {
		$this->start_controls_section(
			'easyel_star_rating_section',
			[
				'label' => esc_html__('Star Rating', 'easy-elements'),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => ['product_rating_on_off' => 'yes'],
			]
		);

		$this->add_control(
			'easyel_star_rating_color',
			[
				'label'     => esc_html__('Star Color', 'easy-elements'),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-body-content .star-rating::before' =>
					'color: {{VALUE}};',
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-body-content .star-rating span::before' =>
					'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'easyel_star_rating_size',
			[
				'label' => __('Star Size', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-body-content .star-rating' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'easyel_star_rating_margin',
			[
				'label'      => esc_html__('Margin', 'easy-elements'),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%', 'em'],
				'selectors'  => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-body-content .star-rating' =>
					'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

	}

	public function easyel_product_category() {
		$this->start_controls_section(
			'easyel_category_style',
			[
				'label' => __('Product Category', 'easyel'),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => ['product_category_on_off' => 'yes'],
			]
		);

		$this->add_control(
			'category_color',
			[
				'label' => __('Text Color', 'easyel'),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-product-category' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'category_hover_color',
			[
				'label' => __('Hover Color', 'easyel'),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-product-category:hover' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'category_hover_bg',
			[
				'label' => __('Background', 'easyel'),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-product-category' => 'background: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'category_hover_bg_color',
			[
				'label' => __('Hover Background', 'easyel'),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-product-category:hover' => 'background: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'category_typography',
				'label' => __('Typography', 'easyel'),
				'selector' => '{{WRAPPER}} .easyel-product-category',
			]
		);

		$this->add_responsive_control(
			'category_margin',
			[
				'label' => __('Margin', 'easyel'),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%', 'em'],
				'selectors' => [
					'{{WRAPPER}} .easyel-product-category' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'category_padding',
			[
				'label' => __('Padding', 'easyel'),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%', 'em'],
				'selectors' => [
					'{{WRAPPER}} .easyel-product-category' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'category_border_radius',
			[
				'label' => __('Border Radius', 'easyel'),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%', 'em'],
				'selectors' => [
					'{{WRAPPER}} .easyel-product-category' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name' => 'category_border',
				'selector' => '{{WRAPPER}} .easyel-product-category',
			]
		);
		$this->add_control(
			'category_hover_border_color',
			[
				'label' => __('Hover Border Color', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-product-category:hover' => 'border-color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_section();
	}

	public function easyel_quantity_content() {
		$this->start_controls_section(
			'quantity_style',
			[
				'label' => __('Quantity Content', 'easy-elements-pro'),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => ['product_quantity_on_off' => 'yes'],
			]
		);

		$this->add_control(
			'quantity_color',
			[
				'label' => __('Color', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-quantity-edit .input' => 'color: {{VALUE}};',
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-quantity-edit button svg' => 'fill: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'quantity_bg_color',
			[
				'label' => __('Background Color', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-quantity-edit' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'quantity_margin',
			[
				'label' => __('Margin', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-cart-counter-action' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'quantity_padding',
			[
				'label' => __('Padding', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-quantity-edit' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'quantity_border_radius',
			[
				'label' => __('Border Radius', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-quantity-edit' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name' => 'quantity_border',
				'selector' => '{{WRAPPER}} .easyel-single-shopping-card .easyel-quantity-edit',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'quantity_box_shadow',
				'selector' => '{{WRAPPER}} .easyel-single-shopping-card .easyel-quantity-edit',
			]
		);
		$this->add_control(
			'quantity_box_options',
			[
				'label' => esc_html__( 'Quantity Item Options', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
		$this->add_control(
			'quantity_item_bg_color',
			[
				'label' => __('Background Color', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-quantity-edit .easyel-button-wrapper-action' => 'background-color: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'quantity_item_border_radius',
			[
				'label' => __('Border Radius', 'easy-elements-pro'),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'selectors' => [
					'{{WRAPPER}} .easyel-single-shopping-card .easyel-quantity-edit .easyel-button-wrapper-action' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name' => 'quantity_item_border',
				'selector' => '{{WRAPPER}} .easyel-single-shopping-card .easyel-quantity-edit .easyel-button-wrapper-action,
				{{WRAPPER}} .easyel-single-shopping-card .easyel-quantity-edit .easyel-button-wrapper-action .button:first-child',
			]
		);
		
		$this->end_controls_section();
	}


	private function get_all_settings_map() {
		$s = $this->get_settings_for_display();

		return [
			'product_grid_type'          => $s['product_grid_type'],
			'product_per_page'           => $s['product_per_page'],
			'product_order'              => $s['product_order'],
			'product_order_by'           => $s['product_order_by'],
			'easyel_product_cat'         => $s['easyel_product_cat'],
			'template_style'             => $s['template_style'],
			'easyel_exclude_product'     => $s['easyel_exclude_product'],
			'easyel_exclude_categories'  => $s['easyel_exclude_categories'],
			'easeyel_custom_select_product' => $s['easeyel_custom_select_product'],
			'offset_product'             => $s['offset_product'],
			'show_sale_badge'            => $s['show_sale_badge'],
			'easyel_sale_text'           => $s['easyel_sale_text'],
			'image_size'                 => $s['thumbnail_image_size'],
			'position'                   => $s['badge_position'],
			'out_of_stock_enable'        => $s['show_outof_stock_badge'],
			'enable_image_link'          => $s['easyel_enable_image_link'],
			'enable_title_link'          => $s['easyel_enable_title_link'],
			'grid_title_tag'           	 => $s['grid_title_tag'],
			'enable_group_btn'           => $s['easyel_enable_group_btn'],
			'group_btn_style'  		 	 => $s['easyel_group_btn_style'],
			'group_btn_position'  		 => $s['easyel_group_btn_position'],
			'quick_view_icon'  		 	 => $s['quick_view_icon'],
			'quick_compare_icon'  		 => $s['quick_compare_icon'],
			'quick_wishlist_icon'  		 => $s['quick_wishlist_icon'],
			'product_ordering_items'     => $s['easyel_custom_contents_ordering'],
			'product_rating_on_off'      => $s['product_rating_on_off'],
			'product_price_on_off'       => $s['product_price_on_off'],
			'product_desc_on_off'        => $s['product_desc_on_off'],
			'product_category_on_off'    => $s['product_category_on_off'],
			'product_quantity_on_off'    => $s['product_quantity_on_off'],
			'enable_custom_ordering'     => $s['enable_custom_ordering'],
			'easyel_excerpt_length'      => $s['easyel_excerpt_length'],
			'add_to_cart_icon'           => $s['add_to_cart_icon'],
			'add_to_cart_text_simple'    => $s['add_to_cart_text_simple'],
			'add_to_cart_text_variable'  => $s['add_to_cart_text_variable'],
			'add_to_cart_text_grouped'   => $s['add_to_cart_text_grouped'],
			'add_to_cart_text_external'  => $s['add_to_cart_text_external'],
			'add_to_cart_text_readmore'  => $s['add_to_cart_text_readmore'],
			'add_to_cart_text_outofstock'=> $s['add_to_cart_text_outofstock'],
		];
	}

	private function prepare_ajax_settings( $settings ) {

		$map = $this->get_all_settings_map();

		$ajax_keys = [
			'product_grid_type',
			'product_per_page',
			'product_order',
			'product_order_by',
			'easyel_product_cat',
			'template_style',
			'easyel_exclude_product',
			'easyel_exclude_categories',
			'easeyel_custom_select_product',
			'offset_product',
			'show_sale_badge',
			'easyel_sale_text',
			'image_size',
			'position',
			'out_of_stock_enable',
			'enable_image_link',
			'enable_title_link',
			'grid_title_tag',
			'enable_group_btn',
			'group_btn_style',
			'group_btn_position',
			'quick_view_icon',
			'quick_compare_icon',
			'quick_wishlist_icon',
			'product_ordering_items',
			'product_rating_on_off',
			'product_price_on_off',
			'product_desc_on_off',
			'product_category_on_off',
			'product_quantity_on_off',
			'enable_custom_ordering',
			'easyel_excerpt_length',
			'add_to_cart_icon',
			'add_to_cart_text_simple',
			'add_to_cart_text_variable',
			'add_to_cart_text_grouped',
			'add_to_cart_text_external',
			'add_to_cart_text_readmore',
			'add_to_cart_text_outofstock',
		];

		return array_intersect_key( $map, array_flip($ajax_keys) );
	}

	private function get_common_product_settings() {

		$map = $this->get_all_settings_map();

		$common_keys = [
			'show_sale_badge',
			'easyel_sale_text',
			'image_size',
			'position',
			'out_of_stock_enable',
			'enable_image_link',
			'enable_title_link',
			'grid_title_tag',
			'enable_group_btn',
			'group_btn_style',
			'group_btn_position',
			'quick_view_icon',
			'quick_compare_icon',
			'quick_wishlist_icon',
			'product_ordering_items',
			'product_rating_on_off',
			'product_price_on_off',
			'product_desc_on_off',
			'product_category_on_off',
			'product_quantity_on_off',
			'enable_custom_ordering',
			'easyel_excerpt_length',
			'add_to_cart_icon',
			'add_to_cart_text_simple',
			'add_to_cart_text_variable',
			'add_to_cart_text_grouped',
			'add_to_cart_text_external',
			'add_to_cart_text_readmore',
			'add_to_cart_text_outofstock',
			'template_style',
		];

		return array_intersect_key( $map, array_flip($common_keys) );
	}

	protected function render()
	{
		$settings = $this->get_settings_for_display();
		if ( ! function_exists( 'WC' ) ) {
			return;
		}

		include plugin_dir_path( __FILE__ ) . 'slider.php';

		$common_settings = $this->get_common_product_settings();
		$ajax_settings = $this->prepare_ajax_settings($settings);
		$this->add_render_attribute(
			'wrapper',
			array(
				'class' => array(
					'easyel-woocommerce-product-slider',
					'easyel-woo-template-' . $settings['template_style'],
				),
				'data-settings' => wp_json_encode( $ajax_settings ),
			)
		);

		$query_args = $this->build_product_query($settings);

		$total_query = new \WP_Query($query_args);

		$total_products = $total_query->found_posts;
		echo '<div ' . wp_kses_post( $this->get_render_attribute_string( 'wrapper' ) ) . '>'; ?>

		<div id="<?php echo esc_attr( $unique_id ); ?>" class="eel-products-slider swiper eel-all-slider woocommerce" <?php echo $slider_data_attributes; ?>>
			<ul class="swiper-wrapper products <?php echo esc_attr( $settings['template_style'] );?>">
				<?php 
					ob_start();
					$this->render_product_list($query_args, $common_settings);
					$html = ob_get_clean();
					$html = str_replace('<li ', '<li class="swiper-slide" ', $html); 
					$html = str_replace('<li>', '<li class="swiper-slide">', $html);
					echo $html;
				?>
			</ul>			
		</div>

		<?php if ( $settings['pagination'] !== 'none' ) : ?>
            <div class="swiper-pagination"></div>
            <?php endif; ?>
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
		echo "</div>";

	}

	private function render_product_list($query_args, $common_settings) {
		$loop = new \WP_Query($query_args);

		echo easyel_render_products_loop(
			$loop,
			$common_settings['show_sale_badge'],
			$common_settings['easyel_sale_text'],
			$common_settings['image_size'],
			$common_settings['position'],
			$common_settings['out_of_stock_enable'],
			$common_settings['enable_image_link'],
			$common_settings['enable_title_link'],
			$common_settings['grid_title_tag'],
			$common_settings['enable_group_btn'],
			$common_settings['group_btn_style'],
			$common_settings['group_btn_position'],
			$common_settings['quick_view_icon'],
			$common_settings['quick_compare_icon'],
			$common_settings['quick_wishlist_icon'],
			$common_settings['product_ordering_items'],
			$common_settings['product_rating_on_off'],
			$common_settings['product_price_on_off'],
			$common_settings['product_desc_on_off'],
			$common_settings['product_category_on_off'],
			$common_settings['product_quantity_on_off'],
			$common_settings['enable_custom_ordering'],
			$common_settings['easyel_excerpt_length'],
			$common_settings['add_to_cart_icon'],
			$common_settings['add_to_cart_text_simple'],
			$common_settings['add_to_cart_text_variable'],
			$common_settings['add_to_cart_text_grouped'],
			$common_settings['add_to_cart_text_external'],
			$common_settings['add_to_cart_text_readmore'],
			$common_settings['add_to_cart_text_outofstock'],
			'grid_view',
			$common_settings['template_style'],
		);
	}

	private function build_product_query( $settings ) {
		return easyel_build_product_query_list_args( 
			$settings['product_grid_type'],
			$settings['product_per_page'],
			$settings['product_order'],
			$settings['product_order_by'],
			$settings['easyel_product_cat'],
			$settings['easyel_exclude_product'],
			$settings['easyel_exclude_categories'],
			$settings['easeyel_custom_select_product'],
			$settings['offset_product'],
			'no',
			 
		);
	}
}