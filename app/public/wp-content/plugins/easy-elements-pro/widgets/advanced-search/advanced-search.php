<?php
namespace EasyElements_Elementor\Pro\Widgets;
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
class Easyel_Advanced_Search_Filter extends Widget_Base {

    protected $style_handles = [];

    public function __construct( $data = [], $args = null ) {
        parent::__construct( $data, $args );

        $css_files = [
            'widgets/advanced-search/assets/css/advanced-search.css',
            'widgets/advanced-search/assets/css/nice-select.css',
        ];

        foreach ( $css_files as $css ) {

            $path = EASYELEMENTS_PRO_PATH . $css;

            if ( file_exists( $path ) ) {

                $handle = 'easyel-' . md5( $css );

                wp_register_style(
                    $handle,
                    EASYELEMENTS_PRO_URL . $css,
                    [],
                    filemtime( $path )
                );

                $this->style_handles[] = $handle;
            }
        }


        // -------------------------------
        // Advanced Search JS
        // -------------------------------
        $asw_js_path = EASYELEMENTS_PRO_PATH . 'assets/js/advanced-search.js';
        $asw_js_url  = EASYELEMENTS_PRO_URL . 'assets/js/advanced-search.js';

        if ( file_exists( $asw_js_path ) ) {
            wp_register_script(
                'easy-advanced-search',
                $asw_js_url,
                ['jquery'],
                EASYELEMENTS_PRO_VER,
                true
            );

            $post_types = get_post_types( ['public' => true], 'objects' );
            $post_type_urls = [];
            foreach ( $post_types as $pt ) {
                if ( $pt->has_archive ) {
                    $post_type_urls[ $pt->name ] = get_post_type_archive_link( $pt->name );
                }
            }
            if ( class_exists('WooCommerce') ) {
                $post_type_urls['product'] = wc_get_page_permalink('shop');
            }

            wp_localize_script( 'easy-advanced-search', 'easyel_ee_asw_ajax', [
                'ajax_url'        => admin_url( 'admin-ajax.php' ),
                'nonce'           => wp_create_nonce( 'easyel_asw_search_nonce' ),
                'search_page_url' => site_url('/search-results/'),
                'post_type_urls'  => $post_type_urls,
            ] );
        }

    }

    public function get_name() {
        return 'easy_advanced_search_filter';
    }

    public function get_title() {
        return esc_html__( 'Advanced Search', 'easy-elements-pro' );
    }

    public function get_icon() {
        return 'easyicon easyelIcon-advance-search';
    }

    public function get_categories() {
        return array( 'easyelements_category_pro' );
    }

    public function get_style_depends() {
        return $this->style_handles;
    }

    public function get_script_depends() {
        return ['easy-advanced-search'];
    }

    protected function get_taxonomies_by_post_type( $post_type = 'post' ) {
        $taxonomies = get_object_taxonomies( $post_type, 'objects' );
        $options = [];

        if ( ! empty( $taxonomies ) ) {
            foreach ( $taxonomies as $taxonomy ) {
                $options[ $taxonomy->name ] = $taxonomy->label;
            }
        }

        return $options;
    }

    public function get_keywords() {
        return [ 'search', 'text', 'input', 'field' ];
    }

    protected function register_controls() {

        // Search Bar settings
        $this->start_controls_section(
            'section_search_bar',
            [
                'label' => esc_html__( 'Query Control', 'easy-elements-pro' ),
            ]
        );

        $this->add_control(
            'select_source',
            [
                'label' => esc_html__( 'Select Source', 'easy-elements-pro' ),
                'type' => Controls_Manager::SELECT,
                'default' => 'post',
                'options' => [
                    'post' => esc_html__( 'Post', 'easy-elements-pro' ),
                    'taxonomy' => esc_html__( 'Taxonomy', 'easy-elements-pro' ),
                ],
            ]
        );

        $post_types = get_post_types( [ 'public' => true ], 'objects' );
        $post_type_options = [];

        if ( ! empty( $post_types ) ) {
            foreach ( $post_types as $slug => $pt ) {
                if ( 'attachment' === $slug ) {
                    continue;
                }
                $post_type_options[ $slug ] = $pt->labels->singular_name;
            }
        }

        $this->add_control(
            'post_type',
            [
                'label' => esc_html__( 'Select Post Type', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => $post_type_options,
                'default' => 'post',
                'condition' => [
                    'select_source' => 'post',
                ],
            ]
        );

        $taxonomies = get_taxonomies( [ 'public' => true ], 'objects' );
        $taxonomy_options = [];

        if ( ! empty( $taxonomies ) ) {
            foreach ( $taxonomies as $slug => $tx ) {
                if ( ! empty( $tx->object_type ) ) {
                   
                    foreach ( $tx->object_type as $pt ) {
                        $post_type_obj = get_post_type_object( $pt );
                        if ( $post_type_obj ) {
                            $pt_label = $post_type_obj->labels->singular_name;
                            $taxonomy_options[ $slug ] = $pt_label . " " . $tx->labels->singular_name;
                            break; 
                        }
                    }
                } else {
                    $taxonomy_options[ $slug ] = $tx->labels->singular_name;
                }
            }
        }

        $this->add_control(
            'taxonomy',
            [
                'label' => esc_html__( 'Select Taxonomy', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => $taxonomy_options,
                'default' => 'category',
                'condition' => [
                    'select_source' => 'taxonomy',
                ],
            ]
        );

        $this->end_controls_section();

        // Results settings
        $this->start_controls_section(
            'section_results',
            [ 
                'label' => esc_html__( 'Results Area', 'easy-elements-pro' ) 
            ]
        );

        $this->add_control(
            'result_layout',
            [
                'label' => esc_html__( 'Result Layout', 'easy-elements-pro' ),
                'type' => Controls_Manager::SELECT,
                'options' => [ 
                    'list' => 'List', 
                ],
                'default' => 'list',
            ]
        );

        $this->add_control(
            'enable_content', 
            [
                'label' => esc_html__( 'Enable Content', 'easy-elements-pro' ),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default' => '',
            ]
        );

        $this->add_control(
            'content_limit', [
                'label' => esc_html__( 'Content Word Limit', 'easy-elements-pro' ),
                'type' => Controls_Manager::NUMBER,
                'default' => 20,
                'min' => 5,
                'max' => 200,
                'step' => 1,
                'condition' => ['enable_content' => 'yes']
            ]
        );

        $this->add_control(
            'enable_thumb', 
            [
                'label' => esc_html__( 'Enable Thumbnail', 'easy-elements-pro' ),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'results_count', 
            [
                'label' => esc_html__( 'Show Results Count', 'easy-elements-pro' ),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'result_per_page', 
            [
                'label' => esc_html__( 'Results Per Page', 'easy-elements-pro' ),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__( '4', 'easy-elements-pro' ),
            ]
        );

        $this->add_control(
            'results_link_enable', 
            [
                'label' => esc_html__( 'Results Link Enable', 'easy-elements-pro' ),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        $this->add_control(
            'link_target',
            [
                'label' => esc_html__( 'LInk Target', 'easy-elements-pro' ),
                'type' => Controls_Manager::SELECT,
                'options' => [ 
                    'blank' => 'Blank', 
                    'self' => 'Self', 
                ],
                'default' => 'blank',
                'condition' => ['results_link_enable' => 'yes' ]
            ]
        );



        $this->end_controls_section();

        // Load More
        $this->start_controls_section(
            'section_load_more', 
            [
                'label' => esc_html__('Load More', 'easy-elements-pro')
            ]
        );

        $this->add_control(
            'load_more_enable',
            [
                'label' => esc_html__( 'Enable Load More', 'easy-elements-pro' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => 'Yes',
                'label_off' => 'No',
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control('load_more_type', [
            'label' => esc_html__( 'Loading Type', 'easy-elements-pro' ),
            'type' => Controls_Manager::SELECT,
            'options' => [ 
                'load_more' => 'Load More', 
            ],
            'default' => 'load_more',
            'condition' => ['load_more_enable' => 'yes']
        ]);

        $this->add_control(
            'load_more_text', 
            [
                'label' => esc_html__( 'Load More Text', 'easy-elements-pro' ),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__( 'Load More', 'easy-elements-pro' ),
                'condition' => ['load_more_enable' => 'yes']
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'search_fields_section', 
            [
                'label' => esc_html__('Search Input Fields', 'easy-elements-pro')
            ]
        );

        $this->add_control(
            'enable_placeholder_icon',
            [
                'label' => esc_html__( 'Show Placeholder Icon', 'easy-elements-pro' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => 'Yes',
                'label_off' => 'No',
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
			'search_icon',
			[
				'label' => esc_html__( 'Search Icon', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::ICONS,
				'default' => [
					'value' => 'fas fa-circle',
					'library' => 'fa-solid',
				],
				'recommended' => [
					'fa-solid' => [
						'circle',
						'dot-circle',
						'square-full',
					],
					'fa-regular' => [
						'circle',
						'dot-circle',
						'square-full',
					],
				],
                'condition' => ['enable_placeholder_icon' => 'yes']
			]
		);

        $this->add_control(
            'placeholder_text',
            [
                'label' => esc_html__( 'Search Placeholder', 'easy-elements-pro' ),
                'type' => Controls_Manager::TEXTAREA,
                'default' => esc_html__( 'Search Here', 'easy-elements-pro' ),
            ]
        );

        $this->add_control(
            'show_search_btn',
            [
                'label' => esc_html__( 'Show Search Button', 'easy-elements-pro' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => 'Yes',
                'label_off' => 'No',
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'search_btn_text', 
            [
                'label' => esc_html__( 'Button Text', 'easy-elements-pro' ),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__( 'Search Now', 'easy-elements-pro' ),
                'condition' => ['show_search_btn' => 'yes']
            ]
        );

        $this->add_control(
            'easyel_all_cat_text', 
            [
                'label' => esc_html__( 'All Categories Text', 'easy-elements-pro' ),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__( 'All Categories', 'easy-elements-pro' ),
            ]
        );

        $this->add_control(
            'easyel_all_post_text', 
            [
                'label' => esc_html__( 'All Post Text', 'easy-elements-pro' ),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__( 'All Post', 'easy-elements-pro' ),
            ]
        );

        $this->end_controls_section();

       $this->start_controls_section(
            'easyel_wrapper_style',
            [
                'label' => esc_html__( 'Main Wrapper', 'easy-elements-pro' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'easyel_wrapper_bg',
                'label' => esc_html__( 'Background', 'easy-elements-pro' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .easyel-advanced-search-wrapper',
            ]
        );

        $this->add_responsive_control(
            'easyel_wrapper_max_width',
            [
                'label' => esc_html__( 'Max Width', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'vw' ],
                'range' => [
                    'px' => [
                        'min' => 200,
                        'max' => 2000,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .easyel-advanced-search-wrapper' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'easyel_wrapper_padding',
            [
                'label' => esc_html__( 'Padding', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .easyel-advanced-search-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'easyel_wrapper_border',
                'label' => esc_html__( 'Border', 'easy-elements-pro' ),
                'selector' => '{{WRAPPER}} .easyel-advanced-search-wrapper',
            ]
        );

        $this->add_responsive_control(
            'easyel_wrapper_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .easyel-advanced-search-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'easyel_wrapper_box_shadow',
                'label' => esc_html__( 'Box Shadow', 'easy-elements-pro' ),
                'selector' => '{{WRAPPER}} .easyel-advanced-search-wrapper',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_form_area',
            [
                'label' => __('Form Area', 'easy-elements-pro'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        // Background
        $this->add_control(
            'form_background',
            [
                'label' => __('Background Color', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easyel-ee-asw-form' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        // Padding
        $this->add_responsive_control(
            'form_padding',
            [
                'label' => __('Padding', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .easyel-ee-asw-form' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Border radius
        $this->add_responsive_control(
            'form_border_radius',
            [
                'label' => __('Border Radius', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .easyel-ee-asw-form' => 'border-radius: {{TOP}}{{UNIT}};',
                ],
            ]
        );

        // Border
        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'form_border',
                'label' => __('Border', 'easy-elements-pro'),
                'selector' => '{{WRAPPER}} .easyel-ee-asw-form',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'easyel_asw_input_section',
            [
                'label' => esc_html__( 'Search Input', 'easy-elements-pro' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'search_icon_color',
            [
                'label' => __('Search Icon Color', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easyel-normal-search i, {{WRAPPER}} .easyel-normal-search svg' => 'color: {{VALUE}}; fill: {{VALUE}};',
                ],
                'condition' => ['enable_placeholder_icon' => 'yes']
            ]
        );

        $this->add_responsive_control(
            'search_icon_size',
            [
                'label' => __('Search Icon Size', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => [
                    'px' => ['min' => 10, 'max' => 100],
                ],
                'selectors' => [
                    '{{WRAPPER}} .easyel-normal-search i' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .easyel-normal-search svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
                 'condition' => ['enable_placeholder_icon' => 'yes']
            ]
        );

        $this->add_control(
            'easyel_asw_input_text_color',
            [
                'label' => esc_html__( 'Text Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easyel-advanced-search-wrapper .easyel-ee-asw-form .easyel-ee-asw-input' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'easyel_asw_input_bg_color',
            [
                'label' => esc_html__( 'Background Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easyel-advanced-search-wrapper .easyel-ee-asw-form .easyel-ee-asw-input' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'easyel_asw_input_border_color',
            [
                'label' => esc_html__( 'Border Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easyel-advanced-search-wrapper .easyel-ee-asw-form .easyel-ee-asw-input' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'easyel_asw_input_border_focus_color',
            [
                'label' => esc_html__( 'Focus Border Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easyel-advanced-search-wrapper .easyel-ee-asw-form .easyel-ee-asw-input:focus' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'easyel_asw_input_border_width',
            [
                'label' => esc_html__( 'Border Width', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px' ],
                'selectors' => [
                    '{{WRAPPER}} .easyel-advanced-search-wrapper .easyel-ee-asw-form .easyel-ee-asw-input' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'easyel_asw_input_width',
            [
                'label' => esc_html__( 'Input Width', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px','%' ],
                'range' => [
                    'px' => [
                        'min' => 30,
                        'max' => 1000,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .easyel-advanced-search-wrapper .easyel-ee-asw-form .easyel-ee-asw-input' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'easyel_asw_input_height',
            [
                'label' => esc_html__( 'Input Height', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 30,
                        'max' => 1200,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .easyel-advanced-search-wrapper .easyel-ee-asw-form .easyel-ee-asw-input' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'easyel_asw_input_typography',
                'selector' => '{{WRAPPER}} .easyel-advanced-search-wrapper .easyel-ee-asw-form .easyel-ee-asw-input',
            ]
        );

        $this->add_responsive_control(
            'easyel_asw_input_padding',
            [
                'label' => esc_html__( 'Padding', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .easyel-advanced-search-wrapper .easyel-ee-asw-form .easyel-ee-asw-input' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'easyel_asw_input_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .easyel-advanced-search-wrapper .easyel-ee-asw-form .easyel-ee-asw-input' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'easyel_asw_input_box_shadow',
                'selector' => '{{WRAPPER}} .easyel-advanced-search-wrapper .easyel-ee-asw-form .easyel-ee-asw-input',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'easyel_asw_select_section',
            [
                'label' => esc_html__( 'Search Dropdown', 'easy-elements-pro' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'easyel_asw_select_text_color',
            [
                'label' => esc_html__( 'Text Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easy-custom-select .easy-select-selected' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'easyel_asw_select_bg',
                'label' => esc_html__( 'Background', 'easy-elements-pro' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .easy-custom-select .easy-select-selected',
            ]
        );

        $this->add_control(
            'easyel_asw_select_border_color',
            [
                'label' => esc_html__( 'Border Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easy-custom-select .easy-select-selected' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'easyel_asw_select_focus_border_shadow',
            [
                'label' => esc_html__( 'Focus Border & Shadow', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easy-custom-select .easy-select-selected:focus' => 'border-color: {{VALUE}}; box-shadow: 0 0 8px {{VALUE}}33;',
                ],
            ]
        );

        $this->add_responsive_control(
            'easyel_asw_select_border_width',
            [
                'label' => esc_html__( 'Border Width', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px','%' ],
                'selectors' => [
                    '{{WRAPPER}} .easy-custom-select .easy-select-selected' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'easyel_asw_select_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .easy-custom-select .easy-select-selected' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'easyel_asw_select_typography',
                'selector' => '{{WRAPPER}} .easy-custom-select .easy-select-selected',
            ]
        );

        $this->add_responsive_control(
            'easyel_asw_select_width',
            [
                'label' => esc_html__( 'Width', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px','%' ],
                'range' => [
                    'px' => [
                        'min' => 30,
                        'max' => 1000,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .easy-custom-select .easy-select-selected' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'easyel_asw_select_height',
            [
                'label' => esc_html__( 'Height', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px','%' ],
                'range' => [
                    'px' => [
                        'min' => 30,
                        'max' => 1000,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .easy-custom-select .easy-select-selected' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'easyel_asw_select_padding',
            [
                'label' => esc_html__( 'Padding', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .easy-custom-select .easy-select-selected' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'easyel_asw_select_box_shadow',
                'selector' => '{{WRAPPER}} .easy-custom-select .easy-select-selected',
            ]
        );

        $this->end_controls_section();

       $this->start_controls_section(
            'section_dropdown_style',
            [
                'label' => __( 'Search Dropdown Items', 'easy-elements-pro' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->start_controls_tabs('easyel_dropdown_item_tabs');

        $this->start_controls_tab(
            'easyel_dropdown_item_normal',
            [ 'label' => esc_html__( 'Normal', 'easy-elements-pro' ) ]
        );

        $this->add_control(
            'dropdown_bg_color',
            [
                'label' => __( 'Background Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easy-select-items' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'dropdown_text_color',
            [
                'label' => __( 'Text Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easy-select-items div, {{WRAPPER}} .easy-select-selected' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'easyel_dropdown_item_hover',
            [ 'label' => esc_html__( 'Hover', 'easy-elements-pro' ) ]
        );

        $this->add_control(
            'dropdown_hover_bg_color',
            [
                'label' => __( 'Hover Background Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easy-select-items div:hover, {{WRAPPER}} .easy-search-as-selected' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'dropdown_hover_text_color',
            [
                'label' => __( 'Hover Text Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easy-select-items div:hover, {{WRAPPER}} .easy-search-as-selected' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'dropdown_item_padding',
            [
                'label' => __( 'Item Padding', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .easy-select-items div, {{WRAPPER}} .easy-select-selected' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'dropdown_border_radius',
            [
                'label' => __( 'Border Radius', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .easy-select-items' => 'border-radius: {{TOP}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'dropdown_box_shadow',
                'label' => __( 'Box Shadow', 'easy-elements-pro' ),
                'selector' => '{{WRAPPER}} .easy-select-items',
            ]
        );

        $this->add_responsive_control(
            'dropdown_margin_top',
            [
                'label' => __( 'Margin Top', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .easy-select-items' => 'margin-top: {{SIZE}}px;',
                ],
            ]
        );

        $this->end_controls_section();


        $this->start_controls_section(
            'easyel_asw_button_section',
            [
                'label' => esc_html__( 'Search Button', 'easy-elements-pro' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->start_controls_tabs('easyel_asw_button_color_tabs');

        $this->start_controls_tab(
            'easyel_asw_button_normal',
            [ 'label' => esc_html__( 'Normal', 'easy-elements-pro' ) ]
        );

        $this->add_control(
            'easyel_asw_button_text_color',
            [
                'label' => esc_html__( 'Text Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easyel-asw-search-submit' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'easyel_asw_button_bg_color',
            [
                'label' => esc_html__( 'Background Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easyel-asw-search-submit' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();


        $this->start_controls_tab(
            'easyel_asw_button_hover',
            [ 'label' => esc_html__( 'Hover', 'easy-elements-pro' ) ]
        );

        $this->add_control(
            'easyel_asw_button_hover_text_color',
            [
                'label' => esc_html__( 'Text Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easyel-asw-search-submit:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'easyel_asw_button_hover_bg_color',
            [
                'label' => esc_html__( 'Background Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easyel-asw-search-submit:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();
        $this->end_controls_tabs();

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'easyel_asw_button_typography',
                'selector' => '{{WRAPPER}} .easyel-asw-search-submit',
            ]
        );

         $this->add_responsive_control(
            'easyel_asw_button_height',
            [
                'label' => esc_html__( 'Button Height', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 30,
                        'max' => 1200,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .easyel-asw-search-submit' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'easyel_asw_button_padding',
            [
                'label' => esc_html__( 'Padding', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .easyel-asw-search-submit' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'easyel_asw_button_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .easyel-asw-search-submit' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'easyel_asw_button_box_shadow',
                'selector' => '{{WRAPPER}} .easyel-asw-search-submit',
            ]
        );

        $this->end_controls_section();

         $this->start_controls_section(
            'section_search_results',
            [
                'label' => __('Search Results', 'easy-elements-pro'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'results_background',
            [
                'label' => __('Background Color', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easyel-asw-results-list' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'results_border_radius',
            [
                'label' => __('Border Radius', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .easyel-asw-results-list' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'results_border',
                'label' => __('Border', 'easy-elements-pro'),
                'selector' => '{{WRAPPER}} .easyel-asw-results-list',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'results_box_shadow',
                'label' => __('Box Shadow', 'easy-elements-pro'),
                'selector' => '{{WRAPPER}} .easyel-asw-results-list',
            ]
        );

        $this->add_responsive_control(
            'easye_search_results_padding',
            [
                'label' => esc_html__( 'Padding', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .easyel-asw-results-list' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'results_max_width',
            [
                'label' => __('Max Width', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em'],
                'range' => [
                    'px' => [
                        'min' => 200,
                        'max' => 2000,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .easyel-asw-results-list' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

       $this->start_controls_section(
            'section_load_more_style',
            [
                'label' => __('Load More', 'easy-elements-pro'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->start_controls_tabs('load_more_style_tabs');

        $this->start_controls_tab(
            'load_more_normal_tab',
            [
                'label' => __('Normal', 'easy-elements-pro'),
            ]
        );

        $this->add_control(
            'load_more_background',
            [
                'label' => __('Background Color', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easyel-asw-load-more' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'load_more_color',
            [
                'label' => __('Text Color', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easyel-asw-load-more' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'load_more_hover_tab',
            [
                'label' => __('Hover', 'easy-elements-pro'),
            ]
        );

        $this->add_control(
            'load_more_hover_background',
            [
                'label' => __('Background Color (Hover)', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easyel-asw-load-more:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'load_more_hover_color',
            [
                'label' => __('Text Color (Hover)', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easyel-asw-load-more:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab(); 

        $this->end_controls_tabs(); 
        $this->add_control(
            'load_more_border_radius',
            [
                'label' => __('Border Radius', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .easyel-asw-load-more' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'load_more_padding',
            [
                'label' => __('Padding', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .easyel-asw-load-more' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'load_more_border',
                'label' => __('Border', 'easy-elements-pro'),
                'selector' => '{{WRAPPER}} .easyel-asw-load-more',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'load_more_box_shadow',
                'label' => __('Box Shadow', 'easy-elements-pro'),
                'selector' => '{{WRAPPER}} .easyel-asw-load-more',
            ]
        );

        $this->add_responsive_control(
            'load_more_margin_top',
            [
                'label' => __('Margin Top', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .easyel-asw-load-more' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_search_item',
            [
                'label' => __('Search Results Item', 'easy-elements-pro'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'title_typography_heading',
            [
                'label' => __('Title Typography', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before', 
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => __('Typography', 'easy-elements-pro'),
                'selector' => '{{WRAPPER}} .ee-asw-title',
            ]
        );

        $this->add_control(
            'excerpt_typography_heading',
            [
                'label' => __('Excerpt Typography', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'excerpt_typography',
                'label' => __('Typography', 'easy-elements-pro'),
                'selector' => '{{WRAPPER}} .ee-asw-excerpt',
            ]
        );

        $this->start_controls_tabs('item_style_tabs');

        $this->start_controls_tab(
            'item_normal_tab',
            [
                'label' => __('Normal', 'easy-elements-pro'),
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => __('Title Color', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .ee-asw-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'excerpt_color',
            [
                'label' => __('Content Color', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .ee-asw-excerpt' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'item_normal_background',
            [
                'label' => __('Background', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .ee-asw-item' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'item_normal_padding',
            [
                'label' => __('Padding', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .ee-asw-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'item_normal_border_radius',
            [
                'label' => __('Border Radius', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .ee-asw-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'item_normal_box_shadow',
                'label' => __('Box Shadow', 'easy-elements-pro'),
                'selector' => '{{WRAPPER}} .ee-asw-item',
            ]
        );

        $this->end_controls_tab(); 

        $this->start_controls_tab(
            'item_hover_tab',
            [
                'label' => __('Hover', 'easy-elements-pro'),
            ]
        );

        $this->add_control(
            'title_hover_color',
            [
                'label' => __('Title Color', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .ee-asw-item:hover .ee-asw-title' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'excerpt_hovercolor',
            [
                'label' => __('Content Color', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .ee-asw-item:hover .ee-asw-excerpt' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'item_hover_background',
            [
                'label' => __('Background', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .ee-asw-item:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'item_hover_box_shadow',
                'label' => __('Box Shadow', 'easy-elements-pro'),
                'selector' => '{{WRAPPER}} .ee-asw-item:hover',
            ]
        );

        $this->add_control(
            'item_hover_transform',
            [
                'label' => __('Transform', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', '%'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 20,
                    ],
                ],
                'default' => [
                    'size' => 2,
                ],
                'selectors' => [
                    '{{WRAPPER}} .ee-asw-item:hover' => 'transform: translateY(-{{SIZE}}{{UNIT}});',
                ],
            ]
        );

        $this->end_controls_tab(); 

        $this->end_controls_tabs(); 

        $this->end_controls_section(); 

        $this->start_controls_section(
            'section_results_count',
            [
                'label' => __('Results Count', 'easy-elements-pro'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'results_count_color',
            [
                'label' => __('Text Color', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easyel-asw-results-count' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'results_count_font_size',
            [
                'label' => __('Font Size', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .easyel-asw-results-count' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'results_count_padding',
            [
                'label' => __('Padding', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .easyel-asw-results-count' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'results_count_border',
                'label' => __('Border Bottom', 'easy-elements-pro'),
                'selector' => '{{WRAPPER}} .easyel-asw-results-count',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_resutls_image',
            [
                'label' => __('Results Image', 'easy-elements-pro'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'easyel_image_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .ee-asw-item .ee-asw-thumb' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'easyel_image_width',
            [
                'label' => esc_html__( 'Width', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'vw' ],
                'range' => [
                    'px' => [
                        'min' => 200,
                        'max' => 2000,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .ee-asw-item .ee-asw-thumb' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'easyel_image_height',
            [
                'label' => esc_html__( 'Height', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'vw' ],
                'range' => [
                    'px' => [
                        'min' => 200,
                        'max' => 2000,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .ee-asw-item .ee-asw-thumb' => 'Height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

    }

    protected function render() {

        $settings = $this->get_settings_for_display();

        $placeholder = ! empty( $settings['placeholder_text'] ) ? $settings['placeholder_text'] : __( 'Search...', 'easy-elements-pro' );
        $source = ! empty( $settings['select_source'] ) ? $settings['select_source'] : 'post';
        $post_type = ! empty( $settings['post_type'] ) ? $settings['post_type'] : '';
        $taxonomy = ! empty( $settings['taxonomy'] ) ? $settings['taxonomy'] : '';

        if( empty( $post_type ) ) {
            $tax_object = get_taxonomy( $taxonomy );
            if ( $tax_object && ! empty( $tax_object->object_type ) ) {
                $post_type = reset( $tax_object->object_type ); 
            }
        }
 
        $result_per_page = ! empty( $settings['result_per_page'] ) ? $settings['result_per_page'] : '';

        $search_btn_text = ! empty( $settings['search_btn_text'] ) ? $settings['search_btn_text'] : '';
        $easyel_all_cat_text = ! empty( $settings['easyel_all_cat_text'] ) ? $settings['easyel_all_cat_text'] : '';
        $easyel_all_post_text = ! empty( $settings['easyel_all_post_text'] ) ? $settings['easyel_all_post_text'] : '';

        $enable_placeholder_icon = $settings['enable_placeholder_icon'];
        $show_search_btn = $settings['show_search_btn'];
        $content_limit = $settings['content_limit'];

        $enable_content = $settings['enable_content'];
        $enable_thumb = $settings['enable_thumb'];
        $results_link_enable = $settings['results_link_enable'];
        $link_target = $settings['link_target'];

        $load_more_enable = ( $settings['load_more_enable'] === 'yes' ) ? 'easyel-load-more' : 'easyel-no-load-more';

        $data_attrs = sprintf( 
            'data-source="%s" 
            data-post-type="%s" 
            data-taxonomy="%s"
            data-perpage="%s"
            data-enablecontent="%s"
            data-enablethumb="%s"
            data-contentlimit="%s"
            data-resultslinkenable="%s"
            data-linktarget="%s"
            ', 
            esc_attr( $source ), 
            esc_attr( $post_type ), 
            esc_attr( $taxonomy ), 
            esc_attr( $result_per_page ),
            esc_attr( $enable_content ),
            esc_attr( $enable_thumb  ),
            esc_attr( $content_limit  ),
            esc_attr( $results_link_enable ),
            esc_attr( $link_target ),
        );

        ?>

        <div class="easyel-advanced-search-wrapper" <?php echo  $data_attrs; ?>>
            <form role="search" class="easyel-ee-asw-form" method="get" action="javascript:void(0);">
                <div class="search-input easyel-search-input <?php echo ( $enable_placeholder_icon != 'yes' ) ? 'easyel-no-search-icon' : ''; ?>">
                    <span class="easy-search-loading-bar">
                        <span class="easy-advanced-search-loadmore" style="display:none;"></span>
                        <span class="easyel-search-close"><svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-x" viewBox="0 0 16 16"><path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z"></path></svg></span>
                    </span>
                    <?php 
                        if( $enable_placeholder_icon == 'yes') {
                    ?>
                    <span class="easyel-normal-search"><?php \Elementor\Icons_Manager::render_icon( $settings['search_icon'], [ 'aria-hidden' => 'true' ] ); ?></span>
                    <?php } ?>
                    <input type="text" class="easyel-ee-asw-input" value="<?php echo get_search_query(); ?>" name="s" placeholder="<?php echo esc_attr( $placeholder ); ?>" />
                </div>

                <div class="search-input easyel-asw-select-wrap easy-custom-select">
                    <?php if ( 'taxonomy' === $source && ! empty( $taxonomy ) ) :
                        $terms = get_terms( array( 'taxonomy' => $taxonomy, 'hide_empty' => false ) ); ?>
                        <select class="easyel-asw-select easyel-asw-taxonomy-select ">
                            <option value=""><?php echo esc_html( $easyel_all_cat_text ); ?></option>
                            <?php if ( ! is_wp_error( $terms ) ):
                                foreach ( $terms as $term ) : ?>
                                    <option value="<?php echo esc_attr( $term->term_id ); ?>" data-slug="<?php echo esc_attr($term->slug); ?>"><?php echo esc_html( $term->name ); ?></option>
                                <?php endforeach;
                            endif; ?>
                        </select>
                    <?php else: ?>
                        <select class="easyel-asw-select easyel-asw-posttype-select">
                            <option value=""><?php echo esc_html( $easyel_all_post_text ); ?></option>
                            <?php
                           
                            $args = array( 
                                'post_type' => $post_type, 
                                'posts_per_page' => -1 
                            );

                            $posts = get_posts( $args );

                            if ( ! empty( $posts ) ) {
                                foreach ( $posts as $p ) { 
                                    $post_id = is_object( $p ) ? $p->ID : (int) $p; // ensure ID
                                    $post_title = get_the_title( $post_id );
                                    ?>
                                    <option value="<?php echo esc_attr( $post_id ); ?>"><?php echo esc_html( $post_title ); ?></option>
                                    <?php
                                }
                            } ?>
                        </select>
                    <?php endif; ?>
                </div>
                <?php if( $show_search_btn == 'yes' ) { ?> 
                <button class="rts-btn btn-primary easyel-asw-search-submit" type="submit"><?php echo esc_html(  $search_btn_text ); ?></button>
                <?php } ?>
            </form>

            <div class="easyel-asw-results">
               
                <div class="easyel-asw-results-list">
                    <div class="easyel-search-result-count">
                         <?php if ( $settings['results_count'] === 'yes' ) : ?>
                            <div class="easyel-asw-results-count" style="display:none;"></div>
                        <?php endif; ?>
                    </div>
                    <div class="easyel-search-result-list <?php echo esc_attr( $load_more_enable ); ?>">

                    </div>
                    <div class="easyel-asw-load-more-wrap">
                        <?php if ( $settings['load_more_type'] === 'load_more' && $settings['load_more_enable'] === 'yes' ) : ?>
                            <button class="easyel-asw-load-more" style="display:none;"><?php echo esc_html( $settings['load_more_text'] ); ?></button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}