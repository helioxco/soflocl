<?php
namespace EasyElements_Elementor\Pro\Widgets;
use Elementor\Utils;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;

defined( 'ABSPATH' ) || die();

class Easyel_Flip_Box_Widget extends \Elementor\Widget_Base {
    

    public function get_name() {
        return 'eel-flipbox';
    }   

    public function get_title() {
        return esc_html__( 'Flip Box', 'easy-elements-pro' );
    }

    /**
     * Get widget icon.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget icon.
     */
    public function get_icon() {
        return 'easyicon easyelIcon-flip-box';
    }


    public function get_categories() {
        return [ 'easyelements_category_pro' ];
    }

    public function get_keywords() {
        return [ 'image', 'flip', 'flipbox', 'hover', 'text' ];
    }

    public function get_style_depends() {
        return [
            'eel-flipbox',
        ];
    }

    protected function register_controls() {
        $this->start_controls_section(
            'flip_box_front',
            [
                'label' => esc_html__( 'Flip Front Part', 'easy-elements-pro' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->start_controls_tabs( 'tabs_front' );
        $this->start_controls_tab(
            'front_tab_content',
            [
                'label' => esc_html__( 'Content Part', 'easy-elements-pro' ),
            ]
        );
        $this->add_control(
            'front_content_source',
            [
                'label' => esc_html__( 'Source', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'default' => esc_html__( 'Default', 'easy-elements' ),
                    'template' => esc_html__( 'Template', 'easy-elements' ),
                ],
                'default' => 'default',
            ]
        );
        
        $this->add_control(
            'front_content_template',
            [
                'label' => esc_html__( 'Select Template', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => $this->get_eligible_templates_front(),
                'condition' => [
                    'front_content_source' => 'template',
                ],
            ]
        );

        $this->add_control(
            'front_icon_type',
            [
                'label' => esc_html__( 'Type', 'easy-elements-pro' ),
                'type' => Controls_Manager::CHOOSE,
                'label_block' => false,
                'default' => 'icon',
                'options' => [
                    'none' => [
                        'title' => esc_html__( 'None', 'easy-elements-pro' ),
                        'icon' => 'eicon-close',
                    ],
                    'icon' => [
                        'title' => esc_html__( 'Icon', 'easy-elements-pro' ),
                        'icon' => 'eicon-star',
                    ],
                    'image' => [
                        'title' => esc_html__( 'Image', 'easy-elements-pro' ),
                        'icon' => 'eicon-image',
                    ],
                ],
                'toggle' => false,
            ]
        );

        $this->add_control(
			'front_icon',
			[
				'label' => esc_html__( 'Icon', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::ICONS,
				'default' => [
					'value' => 'far fa-hand-pointer',
					'library' => 'fa-solid',
                ],
                'condition' => [
                    'front_icon_type' => 'icon'
                ]
			]
		);

        $this->add_control(
            'front_image',
            [
                'label' => esc_html__( 'Image', 'easy-elements-pro' ),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'front_icon_type' => 'image'
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'front_image_thumbnail',
                'default' => 'thumbnail',
                'exclude' => [
                    'full',
                    'shop_catalog',
                    'shop_single',
                ],
                'condition' => [
                    'front_icon_type' => 'image'
                ]
            ]
        );

        $this->add_control(
            'front_title',
            [
                'label' => esc_html__( 'Title', 'easy-elements-pro' ),
                'type' => Controls_Manager::TEXT,
                'label_block' => true,
                'default' => esc_html__('Please Enter Title Here', 'easy-elements-pro' ),
                'dynamic' => [
                    'active' => true,
                ]
            ]
        );

        $this->add_control(
            'front_title_tag',
            [
                'label' => esc_html__( 'Title Tag', 'easy-elements-pro' ),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'h1'  => [
                        'title' => esc_html__( 'H1', 'easy-elements-pro' ),
                        'icon' => 'eicon-editor-h1'
                    ],
                    'h2'  => [
                        'title' => esc_html__( 'H2', 'easy-elements-pro' ),
                        'icon' => 'eicon-editor-h2'
                    ],
                    'h3'  => [
                        'title' => esc_html__( 'H3', 'easy-elements-pro' ),
                        'icon' => 'eicon-editor-h3'
                    ],
                    'h4'  => [
                        'title' => esc_html__( 'H4', 'easy-elements-pro' ),
                        'icon' => 'eicon-editor-h4'
                    ],
                    'h5'  => [
                        'title' => esc_html__( 'H5', 'easy-elements-pro' ),
                        'icon' => 'eicon-editor-h5'
                    ],
                    'h6'  => [
                        'title' => esc_html__( 'H6', 'easy-elements-pro' ),
                        'icon' => 'eicon-editor-h6'
                    ]
                ],
                'default' => 'h3',
                'toggle' => false,
            ]
        );

        $this->add_control(
            'front_desc',
            [
                'label' => esc_html__( 'Description', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::WYSIWYG,
                'label_block' => true,
                'default' => esc_html__( 'It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.', 'easy-elements-pro' ),
                'dynamic' => [
                    'active' => true,
                ]
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'front_tab_background',
            [
                'label' => esc_html__( 'Background Part', 'easy-elements-pro' ),
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'front_part_bg_color',
                'label' => esc_html__( 'Background', 'easy-elements-pro' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .eel-flip-box-inner .eel-front-part',
            ]
        );

        $this->end_controls_tab();
        $this->end_controls_tabs();
        $this->end_controls_section();

        $this->start_controls_section(
            'flip_box_back',
            [
                'label' => esc_html__( 'Flip Back Part', 'easy-elements-pro' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->start_controls_tabs( 'tabs_back' );
        $this->start_controls_tab(
            'back_tab_content',
            [
                'label' => esc_html__( 'Content Part', 'easy-elements-pro' ),
            ]
        );

        $this->add_control(
            'back_content_source',
            [
                'label' => esc_html__( 'Source', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'default' => esc_html__( 'Default', 'easy-elements' ),
                    'template' => esc_html__( 'Template', 'easy-elements' ),
                ],
                'default' => 'default',
            ]
        );
        $this->add_control(
            'back_content_template',
            [
                'label' => esc_html__( 'Select Template', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => $this->get_eligible_templates_back(),
                'condition' => [
                    'back_content_source' => 'template',
                ],
            ]
        );

        $this->add_control(
            'back_icon_type',
            [
                'label' => esc_html__( 'Type', 'easy-elements-pro' ),
                'type' => Controls_Manager::CHOOSE,
                'label_block' => false,
                'default' => 'icon',
                'options' => [
                    'none' => [
                        'title' => esc_html__( 'None', 'easy-elements-pro' ),
                        'icon' => 'eicon-close',
                    ],
                    'icon' => [
                        'title' => esc_html__( 'Icon', 'easy-elements-pro' ),
                        'icon' => 'eicon-star',
                    ],
                    'image' => [
                        'title' => esc_html__( 'Image', 'easy-elements-pro' ),
                        'icon' => 'eicon-image',
                    ],
                ],
                'toggle' => false,
            ]
        );

        $this->add_control(
			'back_icon',
			[
				'label' => esc_html__( 'Icon', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::ICONS,
				'default' => [
					'value' => 'far fa-hand-pointer',
					'library' => 'fa-solid',
                ],
                'condition' => [
                    'back_icon_type' => 'icon'
                ]
			]
		);

        $this->add_control(
            'back_image',
            [
                'label' => esc_html__( 'Image', 'easy-elements-pro' ),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'back_icon_type' => 'image'
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'back_image_thumbnail',
                'default' => 'thumbnail',
                'exclude' => [
                    'full',
                    'shop_catalog',
                    'shop_single',
                ],
                'condition' => [
                    'back_icon_type' => 'image'
                ]
            ]
        );

        $this->add_control(
            'back_title',
            [
                'label' => esc_html__( 'Title', 'easy-elements-pro' ),
                'type' => Controls_Manager::TEXT,
                'label_block' => true,
                'default' => esc_html__('Please Enter Title Here', 'easy-elements-pro' ),
                'separator' => 'before', 
            ]
        );

        $this->add_control(
            'back_title_tag',
            [
                'label' => esc_html__( 'Title Tag', 'easy-elements-pro' ),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'h1'  => [
                        'title' => esc_html__( 'H1', 'easy-elements-pro' ),
                        'icon' => 'eicon-editor-h1'
                    ],
                    'h2'  => [
                        'title' => esc_html__( 'H2', 'easy-elements-pro' ),
                        'icon' => 'eicon-editor-h2'
                    ],
                    'h3'  => [
                        'title' => esc_html__( 'H3', 'easy-elements-pro' ),
                        'icon' => 'eicon-editor-h3'
                    ],
                    'h4'  => [
                        'title' => esc_html__( 'H4', 'easy-elements-pro' ),
                        'icon' => 'eicon-editor-h4'
                    ],
                    'h5'  => [
                        'title' => esc_html__( 'H5', 'easy-elements-pro' ),
                        'icon' => 'eicon-editor-h5'
                    ],
                    'h6'  => [
                        'title' => esc_html__( 'H6', 'easy-elements-pro' ),
                        'icon' => 'eicon-editor-h6'
                    ]
                ],
                'default' => 'h3',
                'toggle' => false,
            ]
        );

        $this->add_control(
            'back_title_link',
            [
                'label' => esc_html__( 'Link', 'easy-elements-pro' ),
                'type' => Controls_Manager::URL,
                'label_block' => true,
                'placeholder' => esc_html__( 'https://example.com/', 'easy-elements-pro' ),
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        $this->add_control(
            'back_desc',
            [
                'label' => esc_html__( 'Description', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::WYSIWYG,
                'label_block' => true,
                'default' => esc_html__('It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.', 'easy-elements-pro' ),
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        $this->add_control(
            'back_btn_text',
            [
                'label' => esc_html__( 'Read More', 'easy-elements-pro' ),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Read More', 'easy-elements-pro' ),
                'placeholder' => esc_html__( 'Type button text here', 'easy-elements-pro' ),
                'label_block' => true,
                'separator' => 'before',
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        $this->add_control(
            'back_btn_link',
            [
                'label' => esc_html__( 'Link', 'easy-elements-pro' ),
                'type' => Controls_Manager::URL,
                'label_block' => true,
                'placeholder' => esc_html__( 'https://example.com/', 'easy-elements-pro' ),
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

         $this->end_controls_tab();

        $this->start_controls_tab(
            'back_tab_background',
            [
                'label' => esc_html__( 'Background Part', 'easy-elements-pro' ),
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'back_part_bg_color',
                'label' => esc_html__( 'Background', 'easy-elements-pro' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .eel-flip-box-inner .eel-back-part',
            ]
        );

        $this->end_controls_tab();
        $this->end_controls_tabs();
        $this->end_controls_section(); 

        $this->start_controls_section(
            'flip_box_settings',
            [
                'label' => esc_html__( 'Flip Settings', 'easy-elements-pro' ),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'flip_effect',
            [
                'label' => esc_html__( 'Flip Effect', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'eel-choose' => esc_html__( 'Flip', 'easy-elements' ),
                    'eel-slide' => esc_html__( 'Slide', 'easy-elements' ),
                    'eel-push' => esc_html__( 'Push', 'easy-elements' ),
                    'eel-zoom-in' => esc_html__( 'Zoom In', 'easy-elements' ),
                    'eel-zoom-out' => esc_html__( 'Zoom Out', 'easy-elements' ),
                    'eel-fade' => esc_html__( 'Fade', 'easy-elements' ),
                ],
                'default' => 'eel-choose',
            ]
        );

        $this->add_control(
            'flip_position',
            [
                'label' => esc_html__( 'Flip Direction', 'easy-elements-pro' ),
                'type' => Controls_Manager::CHOOSE,
                'default' => 'eel-flip-right',
                'label_block' => false,
                'options' => [
                    'eel-flip-right' => [
                        'title' => esc_html__( 'Left To Right', 'easy-elements-pro' ),
                        'icon' => 'eicon-h-align-right',
                    ],
                    'eel-flip-up' => [
                        'title' => esc_html__( 'Bottom To Top', 'easy-elements-pro' ),
                        'icon' => 'eicon-v-align-top',
                    ],
                    'eel-flip-down' => [
                        'title' => esc_html__( 'Top To Bottom', 'easy-elements-pro' ),
                        'icon' => 'eicon-v-align-bottom',
                    ],
                    'eel-flip-left' => [
                        'title' => esc_html__( 'Right To Left', 'easy-elements-pro' ),
                        'icon' => 'eicon-h-align-left',
                    ],
                ],
                'toggle' => false,
                'condition' => [
                    'flip_effect' => [ 'eel-choose', 'eel-slide', 'eel-push' ],
                ],
            ]
        );

        $this->add_responsive_control(
            'flip_box_height',
            [
                'label' => esc_html__( 'Height', 'easy-elements-pro' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px'],
                'range' => [
                    'px' => [
                        'min' => 100,
                        'max' => 1000,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .eel-flip-box .eel-flip-box-inner .eel-back-part, 
                    {{WRAPPER}} .eel-flip-box .eel-flip-box-inner .eel-front-part' => 'height: {{SIZE}}{{UNIT}};',
                ],                
            ]
        );

        $this->add_responsive_control(
            'flip_box_transition',
            [
                'label' => esc_html__( 'Transition', 'easy-elements-pro' ),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0.10,
                        'max' => 1,
                        'step' => 0.01,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .eel-flip-box .eel-flip-box-inner .eel-back-part, 
                    {{WRAPPER}} .eel-flip-box .eel-flip-box-inner .eel-front-part' => 'transition: {{SIZE}}s;',
                ],
            ]
        );

        $this->end_controls_section(); 

        $this->start_controls_section(
            'flip_box_front_style',
            [
                'label' => esc_html__( 'Front Part', 'easy-elements-pro' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'flip_box_front_align',
            [
                'label' => esc_html__( 'Alignment', 'easy-elements-pro' ),
                'type' => Controls_Manager::CHOOSE,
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
                    'justify' => [
                        'title' => esc_html__( 'Justify', 'easy-elements-pro' ),
                        'icon' => 'eicon-text-align-justify',
                    ],
                ],
                'toggle' => true,
                'selectors' => [
                    '{{WRAPPER}} .eel-front-part' => 'text-align: {{VALUE}}'
                ]
            ]
        );

        $this->add_responsive_control(
            'front_part_padding',
            [
                'label' => esc_html__( 'Padding', 'easy-elements-pro' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .eel-front-part' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'front_part_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'easy-elements-pro' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .eel-front-part' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'front_part_border',
                'selector' => '{{WRAPPER}} .eel-front-part',
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'front_part_box_shadow',
                'selector' => '{{WRAPPER}} .eel-front-part',
            ]
        );

        $this->end_controls_section(); 

        $this->start_controls_section(
            'flip_box_front_image',
            [
                'label' => esc_html__( 'Front Part Image', 'easy-elements-pro' ),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'front_icon_type' => 'image'
                ],
            ]
        );

        $this->add_responsive_control(
            'front_part_image_width',
            [
                'label' => esc_html__( 'Width', 'easyelements' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 400,
                    ],
                    '%' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .eel-flip-box-inner .eel-front-img img' => 'width: {{SIZE}}{{UNIT}};',
                ],            
            ]
        );

        $this->add_responsive_control(
            'front_part_image_height',
            [
                'label' => esc_html__( 'Height', 'easyelements' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 400,
                    ],
                    '%' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .eel-flip-box-inner .eel-front-img img' => 'height: {{SIZE}}{{UNIT}};',
                ],            
            ]
        );

        $this->add_responsive_control(
            'front_part_image_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'easyelements' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .eel-flip-box-inner .eel-front-img img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section(); 

        $this->start_controls_section(
            'flip_box_front_icon',
            [
                'label' => esc_html__( 'Front Part Icon', 'easy-elements-pro' ),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'front_icon_type' => 'icon'
                ],
            ]
        );

        $this->add_control(
            'front_part_icon_color',
            [
                'label' => esc_html__( 'Color', 'easyelements' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .eel-flip-box-inner .eel-front-icon svg, {{WRAPPER}} .eel-flip-box-inner .eel-back-icon svg path' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'front_part_icon_bg',
                'label' => esc_html__( 'Background', 'easyelements' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .eel-flip-box-inner .eel-front-icon',
            ]
        );

        $this->add_responsive_control(
            'front_part_icon_padding',
            [
                'label' => esc_html__( 'Padding', 'easyelements' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .eel-flip-box-inner .eel-front-icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'front_part_icon_width',
            [
                'label' => esc_html__( 'Width/Height', 'easyelements' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 400,
                    ],
                    '%' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .eel-flip-box-inner .eel-front-icon' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
                ],            
            ]
        );

        $this->add_responsive_control(
            'front_part_icon_size',
            [
                'label' => esc_html__( 'Size', 'easyelements' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 400,
                    ],
                    '%' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .eel-flip-box-inner .eel-front-icon svg' => 'height: {{SIZE}}{{UNIT}}; width: {{SIZE}}{{UNIT}};',
                ],               
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'front_part_icon_border',
                'selector' => '{{WRAPPER}} .eel-flip-box-inner .eel-front-icon',
            ]
        );

        $this->add_responsive_control(
            'front_part_icon_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'easyelements' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .eel-flip-box-inner .eel-front-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'front_part_icon_box_shadow',
                'selector' => '{{WRAPPER}} .eel-flip-box-inner .eel-front-icon',
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'flip_box_front_style_title',
            [
                'label' => esc_html__( 'Front Part Title', 'easy-elements-pro' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'front_part_title_color',
            [
                'label' => esc_html__( 'Color', 'easy-elements-pro' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .eel-flip-box-inner .eel-front-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'front_title_typography',
                'label' => esc_html__( 'Typography', 'easy-elements-pro' ),
                'selector' => '{{WRAPPER}} .eel-flip-box-inner .eel-front-title',
                
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'flip_box_front_style_description',
            [
                'label' => esc_html__( 'Front Part Description', 'easy-elements-pro' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'front_part_description_color',
            [
                'label' => esc_html__( 'Color', 'easy-elements-pro' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .eel-flip-box-inner .eel-front-desc, {{WRAPPER}} .eel-flip-box-inner .eel-front-desc p' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'front_description_typography',
                'label' => esc_html__( 'Typography', 'easy-elements-pro' ),
                'selector' => '{{WRAPPER}} .eel-flip-box-inner .eel-front-desc, {{WRAPPER}} .eel-flip-box-inner .eel-front-desc p',
                
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'flip_box_back_style',
            [
                'label' => esc_html__( 'Back Part', 'easy-elements-pro' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'flip_box_back_align',
            [
                'label' => esc_html__( 'Alignment', 'easy-elements-pro' ),
                'type' => Controls_Manager::CHOOSE,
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
                    'justify' => [
                        'title' => esc_html__( 'Justify', 'easy-elements-pro' ),
                        'icon' => 'eicon-text-align-justify',
                    ],
                ],
                'toggle' => true,
                'selectors' => [
                    '{{WRAPPER}} .eel-back-part' => 'text-align: {{VALUE}}'
                ]
            ]
        );

        $this->add_responsive_control(
            'back_part_padding',
            [
                'label' => esc_html__( 'Padding', 'easy-elements-pro' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .eel-back-part' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );        

        $this->add_responsive_control(
            'back_part_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'easy-elements-pro' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .eel-back-part' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'back_part_border',
                'selector' => '{{WRAPPER}} .eel-back-part',
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'back_part_box_shadow',
                'selector' => '{{WRAPPER}} .eel-back-part',
            ]
        );
        $this->end_controls_section(); 
        
        $this->start_controls_section(
            'flip_box_back_image',
            [
                'label' => esc_html__( 'Back Part Image', 'easy-elements-pro' ),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'back_icon_type' => 'image'
                ],
            ]
        );
        
        $this->add_responsive_control(
            'flip_back_image_width',
            [
                'label' => esc_html__( 'Width', 'easyelements' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 400,
                    ],
                    '%' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .eel-flip-box-inner .eel-back-img img' => 'width: {{SIZE}}{{UNIT}};',
                ],            
            ]
        );

        $this->add_responsive_control(
            'back_part_image_height',
            [
                'label' => esc_html__( 'Height', 'easyelements' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 400,
                    ],
                    '%' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .eel-flip-box-inner .eel-back-img img' => 'height: {{SIZE}}{{UNIT}};',
                ],            
            ]
        );

        $this->add_responsive_control(
            'back_part_image_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'easyelements' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .eel-flip-box-inner .eel-back-img img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section(); 

        $this->start_controls_section(
            'flip_box_back_icon',
            [
                'label' => esc_html__( 'Back Part Icon', 'easy-elements-pro' ),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'back_icon_type' => 'icon'
                ],
            ]
        );

        $this->add_control(
            'back_part_icon_color',
            [
                'label' => esc_html__( 'Color', 'easyelements' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .eel-flip-box-inner .eel-back-icon svg, {{WRAPPER}} .eel-flip-box-inner .eel-back-icon svg path' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'back_part_icon_bg',
                'label' => esc_html__( 'Background', 'easyelements' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .eel-flip-box-inner .eel-back-icon',
            ]
        );

        $this->add_responsive_control(
            'back_part_icon_padding',
            [
                'label' => esc_html__( 'Padding', 'easyelements' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .eel-flip-box-inner .eel-back-icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'back_part_icon_width',
            [
                'label' => esc_html__( 'Width/Height', 'easyelements' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 400,
                    ],
                    '%' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .eel-flip-box-inner .eel-back-icon' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
                ],            
            ]
        );

        $this->add_responsive_control(
            'back_part_icon_size',
            [
                'label' => esc_html__( 'Size', 'easyelements' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 400,
                    ],
                    '%' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .eel-flip-box-inner .eel-back-icon svg' => 'height: {{SIZE}}{{UNIT}}; width: {{SIZE}}{{UNIT}};',
                ],               
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'back_part_icon_border',
                'selector' => '{{WRAPPER}} .eel-flip-box-inner .eel-back-icon',
            ]
        );

        $this->add_responsive_control(
            'back_part_icon_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'easyelements' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .eel-flip-box-inner .eel-back-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'back_part_icon_box_shadow',
                'selector' => '{{WRAPPER}} .eel-flip-box-inner .eel-back-icon',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'flip_box_back_style_title',
            [
                'label' => esc_html__( 'Back Part Title', 'easy-elements-pro' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'back_part_title_color',
            [
                'label' => esc_html__( 'Color', 'easy-elements-pro' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .eel-flip-box-inner .eel-back-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'back_title_typography',
                'label' => esc_html__( 'Typography', 'easy-elements-pro' ),
                'selector' => '{{WRAPPER}} .eel-flip-box-inner .eel-back-title',
                
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'flip_box_back_style_description',
            [
                'label' => esc_html__( 'Back Part Description', 'easy-elements-pro' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'back_part_description_color',
            [
                'label' => esc_html__( 'Color', 'easy-elements-pro' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .eel-flip-box-inner .eel-back-desc, {{WRAPPER}} .eel-flip-box-inner .eel-back-desc p' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'back_description_typography',
                'label' => esc_html__( 'Typography', 'easy-elements-pro' ),
                'selector' => '{{WRAPPER}} .eel-flip-box-inner .eel-back-desc, {{WRAPPER}} .eel-flip-box-inner .eel-back-desc p',
                
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'flip_box_back_style_button',
            [
                'label' => esc_html__( 'Back Part Button', 'easy-elements-pro' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->start_controls_tabs( 'tabs_front_btn_style' );

        $this->start_controls_tab(
            'back_button_normal',
            [
                'label' => esc_html__( 'Normal', 'easy-elements-pro' ),
            ]
        );
        $this->add_control(
            'back_part_btn_color',
            [
                'label' => esc_html__( 'Color', 'easy-elements-pro' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .eel-flip-box-inner .eel-back-btn-part a.eel-back-btn' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'back_btn_typography',
                'label' => esc_html__( 'Typography', 'easy-elements-pro' ),
                'selector' => '{{WRAPPER}} .eel-flip-box-inner .eel-back-btn-part a.eel-back-btn',
                
            ]
        );

        $this->add_responsive_control(
            'back_btn_padding',
            [
                'label' => esc_html__( 'Padding', 'easy-elements-pro' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .eel-flip-box-inner .eel-back-btn-part a.eel-back-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'back_btn_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'easy-elements-pro' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .eel-flip-box-inner .eel-back-btn-part a.eel-back-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'back_btn_border',
                'selector' => '{{WRAPPER}} .eel-flip-box-inner .eel-back-btn-part a.eel-back-btn',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'back_button_hover',
            [
                'label' => esc_html__( 'Hover', 'easy-elements-pro' ),
            ]
        );

        $this->add_control(
            'back_part_btn_color_hover',
            [
                'label' => esc_html__( 'Color', 'easy-elements-pro' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .eel-flip-box-inner .eel-back-btn-part a.eel-back-btn:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'back_btn_typography_hover',
                'label' => esc_html__( 'Typography', 'easy-elements-pro' ),
                'selector' => '{{WRAPPER}} .eel-flip-box-inner .eel-back-btn-part a.eel-back-btn:hover',
                
            ]
        );

        $this->add_responsive_control(
            'back_btn_padding_hover',
            [
                'label' => esc_html__( 'Padding', 'easy-elements-pro' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .eel-flip-box-inner .eel-back-btn-part a.eel-back-btn:hover' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'back_btn_border_radius_hover',
            [
                'label' => esc_html__( 'Border Radius', 'easy-elements-pro' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .eel-flip-box-inner .eel-back-btn-part a.eel-back-btn:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'back_btn_border_hover',
                'selector' => '{{WRAPPER}} .eel-flip-box-inner .eel-back-btn-part a.eel-back-btn:hover',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();
    }

    private function get_eligible_templates_front() {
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

    private function get_eligible_templates_back() {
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
    ?>       
    <?php
    $allowed_tags = [ 'h1','h2','h3','h4','h5','h6','p','div','span' ];

    $front_tag = in_array( $settings['front_title_tag'], $allowed_tags ) ? $settings['front_title_tag'] : 'h3';
    $back_tag  = in_array( $settings['back_title_tag'],  $allowed_tags ) ? $settings['back_title_tag']  : 'h3';
    $flip_effect = isset( $settings['flip_effect'] ) ? $settings['flip_effect'] : '';
    ?>

    <div class="eel-flip-box">
        <div class="eel-flip-box-inner <?php echo esc_attr( $settings['flip_position'] ); ?> <?php echo esc_attr( $settings['flip_effect'] ); ?>">
            <div class="eel-flip-box-wrap">
                <!-- FRONT PART -->                
                <div class="eel-front-part">
                    <?php
                    if ( isset( $settings['front_content_source'] ) && $settings['front_content_source'] === 'template' && ! empty( $settings['front_content_template'] ) ) {
                        echo \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $settings['front_content_template'] );
                    } else { ?>
                    <div class="eel-front-content-part">
                        <?php if ( ! empty( $settings['front_icon'] ) || ! empty( $settings['front_image']['url'] ) ) : ?>
                            <div class="eel-front-icon-part">
                                <?php if ( ! empty( $settings['front_icon'] ) ) : ?>
                                    <span class="eel-front-icon">
                                        <?php \Elementor\Icons_Manager::render_icon( $settings['front_icon'], [ 'aria-hidden' => 'true' ] ); ?>
                                    </span>
                                <?php endif; ?>
                                <?php if ( ! empty( $settings['front_image'] ) ) : ?>
                                    <span class="eel-front-img">
                                        <?php 
                                        echo Group_Control_Image_Size::get_attachment_image_html(
                                            $settings,
                                            'front_image_thumbnail',
                                            'front_image'
                                        ); 
                                        ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <!-- Front Title -->
                        <?php if ( ! empty( $settings['front_title'] ) ) : ?>
                            <div class="eel-front-title-part">
                                <<?php echo esc_attr( $front_tag ); ?> class="eel-front-title">
                                    <?php echo esc_html( $settings['front_title'] ); ?>
                                </<?php echo esc_attr( $front_tag ); ?>>
                            </div>
                        <?php endif; ?>

                        <!-- Front Description -->
                        <?php if ( ! empty( $settings['front_desc'] ) ) : ?>
                            <div class="eel-front-desc-part">
                                <div class="eel-front-desc"><?php echo wp_kses_post( $settings['front_desc'] ); ?></div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php } ?>
                </div>
                
                <!-- BACK PART -->
                <div class="eel-back-part">
                    <?php
                    if ( isset( $settings['back_content_source'] ) && $settings['back_content_source'] === 'template' && ! empty( $settings['back_content_template'] ) ) {
                        echo \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $settings['back_content_template'] );
                    } else { ?>
                    <div class="eel-back-content-part">
                        <?php if ( ! empty( $settings['back_icon'] ) || ! empty( $settings['back_image']['url'] ) ) : ?>
                            <div class="eel-back-icon-part">
                                <?php if ( ! empty( $settings['back_icon'] ) ) : ?>
                                    <span class="eel-back-icon">
                                        <?php \Elementor\Icons_Manager::render_icon( $settings['back_icon'], [ 'aria-hidden' => 'true' ] ); ?>
                                    </span>
                                <?php endif; ?>

                                <?php if ( ! empty( $settings['back_image'] ) ) : ?>
                                    <span class="eel-back-img">
                                        <?php 
                                        echo Group_Control_Image_Size::get_attachment_image_html(
                                            $settings,
                                            'back_image_thumbnail',
                                            'back_image'
                                        ); 
                                        ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <!-- Back Title -->
                        <?php if ( ! empty( $settings['back_title'] ) ) : ?>
                            <div class="eel-back-title-part">
                                <?php if ( ! empty( $settings['back_title_link']['url'] ) ) : ?>
                                    <<?php echo esc_attr( $back_tag ); ?> class="eel-back-title">
                                        <a href="<?php echo esc_url( $settings['back_title_link']['url'] ); ?>">
                                            <?php echo esc_html( $settings['back_title'] ); ?>
                                        </a>
                                    </<?php echo esc_attr( $back_tag ); ?>>

                                <?php else : ?>
                                    <<?php echo esc_attr( $back_tag ); ?> class="eel-back-title">
                                        <?php echo esc_html( $settings['back_title'] ); ?>
                                    </<?php echo esc_attr( $back_tag ); ?>>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <!-- Back Description -->
                        <?php if ( ! empty( $settings['back_desc'] ) ) : ?>
                            <div class="eel-back-desc-part">
                                <div class="eel-back-desc"><?php echo wp_kses_post( $settings['back_desc'] ); ?></div>
                            </div>
                        <?php endif; ?>

                        <!-- Back Button -->
                        <?php if ( ! empty( $settings['back_btn_text'] ) ) : ?>
                            <div class="eel-back-btn-part">
                                <a class="eel-back-btn"
                                href="<?php echo esc_url( $settings['back_btn_link']['url'] ); ?>">
                                    <?php echo esc_html( $settings['back_btn_text'] ); ?>                              
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
<?php
    }
}
?>