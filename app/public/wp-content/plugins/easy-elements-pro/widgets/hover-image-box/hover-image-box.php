<?php
namespace EasyElements_Elementor\Pro\Widgets;
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Image_Size;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Easyel_Feature_Widget extends Widget_Base {

    public function get_name() {
        return 'eel-feature';
    }

    public function get_title() {
        return __( 'Hover Image Box', 'easy-elements' );
    }

    public function get_icon() {
        return 'easyicon easyelIcon-marquee-logo';
    }
    public function get_categories() {
		return [ 'easyelements_category_pro' ];
	}
    public function get_keywords() {
        return [ 'image', 'image-hover', 'hover', 'hover-box','image-hover-box' ];
    }

    public function get_style_depends() {
        return [
            'eel-feature',
        ];
    }

    protected function register_controls(){
        $this->start_controls_section(
            'easy_content_section',
            [
                'label' => __( 'Content Settings', 'easy-elements' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
            'item_style',
            [
                'label' => esc_html__( 'Style', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'default',
                'options' => [
                    'default' => esc_html__( 'Default', 'easy-elements' ),
                    'style1' => esc_html__( 'Style1', 'easy-elements' ),
                    'style2' => esc_html__( 'Style2', 'easy-elements' ),
                    'style3' => esc_html__( 'Style3', 'easy-elements' ),
                    'style4' => esc_html__( 'Style4', 'easy-elements' ),
                    'style5' => esc_html__( 'Style5', 'easy-elements' ),
                ],
            ]
        );
    
        $this->add_control(
            'easy_feature_image',
            [
                'label' => __( 'Image', 'easy-elements' ),
                'type' => Controls_Manager::MEDIA,
                'label_block' => true,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );
        $this->add_control(
            'easy_feature_center_image',
            [
                'label' => __( 'Badge Image', 'easy-elements' ),
                'type' => Controls_Manager::MEDIA,
                'label_block' => true,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
                'dynamic' => [
                    'active' => true,
                ],
                'condition' => [
                    'item_style' => 'style4',
                ],
            ]
        );
        $this->add_group_control(
           Group_Control_Image_Size::get_type(),
           [
               'name' => 'thumbnail',
               'exclude' => ['custom'],
               'default' => 'medium',
           ]
        );
       

        $this->add_control(
            'easy_title',
            [
                'label' => __( 'Title', 'easy-elements' ),
                'type' => Controls_Manager::TEXT,
                'default' => __( 'Enter Title Here', 'easy-elements' ),
                'label_block' => true,
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        $this->add_control(
            'easy_title_tag',
            [
                'label' => __( 'Title Tag', 'easy-elements' ),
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
            ]
        );

        $this->add_control(
          'easy_description',
          [
              'label' => __( 'Description', 'easy-elements' ),
              'type' => Controls_Manager::TEXTAREA,
              'default' => __( 'Enter Description Here', 'easy-elements' ),
              'dynamic' => [
                  'active' => true,
              ],
              'label_block' => true,
          ]
        );        
        $this->add_control(
            'easy_readmore',
            [
                'label' => __( 'Button Text', 'easy-elements' ),
                'type' => Controls_Manager::TEXT,
                'default' => __( 'Read More', 'easy-elements' ),
                'dynamic' => [
                    'active' => true,
                ],
                'label_block' => true,
                'condition' => [
                    'item_style!' => 'style1',
                ],
            ]
        );

        $this->add_control(
            'easy_item_link',
            [
                'label' => __( 'Link', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::URL,
                'show_external' => true,
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );
        
        $this->add_control(
            'easy_readmore_icon',
            [
                'label' => esc_html__( 'Button Icon', 'easy-elements-pro' ),
                'type'  => \Elementor\Controls_Manager::ICONS,
            ]
        );

        $this->add_control(
            'content_position',
            [
                'label' => __( 'Content Style', 'easy-elements' ),
                'type' => Controls_Manager::SELECT,
                'default' => 'inside_image',
                'options' => [
                    'inside_image' => 'Inside Imgae',
                    'outside_image' => 'Outside Imgae',
                ],
                'condition' => [
                    'item_style!' => ['default', 'style4' , 'style5'],
                ],

            ]
        );
        $this->add_control(
            'content_show',
            [
                'label' => __( 'Hover Content Show', 'easy-elements' ),
                'type' => Controls_Manager::SELECT,
                'default' => 'bottom_side',
                'options' => [
                    'bottom_side' => 'Bottom Side',
                    'left_side' => 'Left Side',
                    'fadein' => 'FadeIn',
                ],
                'condition' => [
                    'item_style!' => ['default', 'style4', 'style5'],
                    'content_position' => 'inside_image',
                ],
            ]
        );
        // Style 2 View More 
        $this->add_control(
            'view_option',
            [
                'label' => __( 'View Options', 'easy-elements' ),
                'type' => Controls_Manager::SELECT,
                'default' => 'icon',
                'options' => [
                    'icon' => 'Icon',
                    'text' => 'Text',
                    'hide' => 'Hide',
                ],
                'condition' => [
                    'item_style' => 'style2',
                ],
            ]
        );
        $this->add_control(
            'view_icon',
            [
                'label' => esc_html__( 'View Icon', 'easy-elements-pro' ),
                'type'  => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-arrow-right',
                    'library' => 'fa-solid',
                ],
                'condition' => [
                    'item_style' => 'style2',
                    'view_option' => 'icon',
                ],
            ]
        );
        $this->add_control(
            'view_text',
            [
                'label' => __( 'View Text', 'easy-elements' ),
                'type' => Controls_Manager::TEXT,
                'default' => __( 'View', 'easy-elements' ),
                'dynamic' => [
                    'active' => true,
                ],
                'condition' => [
                    'item_style' => 'style2',
                    'view_option' => 'text',
                ],
            ]
        );
        $this->add_control(
            'view_icon_only_hover',
            [
                'label' => esc_html__( 'View Only Hover Show', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'easy-elements' ),
                'label_off' => esc_html__( 'Hide', 'easy-elements' ),
                'return_value' => 'only_hover',
                'default' => 'only_hover',
                'separator' => 'before',
                'condition' => [
                    'item_style' => 'style2',
                    'view_option!' => 'hide',
                ],
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'easy_top_experience_section',
            [
                'label' => __( 'Badge Settings', 'easy-elements' ),
                'tab' => Controls_Manager::TAB_CONTENT,
                'condition' => [
                    'item_style' => 'default',
                ],
            ]
        );
        // easy feature meta
        $this->add_control(
            'easy_meta_switcher',
            [
                'label' => __( 'Show Badge Part', 'easy-elements' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __( 'Show', 'easy-elements' ),
                'label_off' => __( 'Hide', 'easy-elements' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'easy_experience_year',
            [
                'label' => __( 'Title', 'easy-elements' ),
                'type' => Controls_Manager::TEXT,
                'label_block' => true,
                'condition' => [
                    'easy_meta_switcher' => 'yes'
                ],
            ]
        );

        $this->add_control(
            'easy_experience_title',
            [
                'label' => __( 'Text', 'easy-elements' ),
                'type' => Controls_Manager::TEXT,
                'label_block' => true,
                'condition' => [
                    'easy_meta_switcher' => 'yes'
                ],
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'easy_style_section',
            [
                'label' => __( 'Item Style', 'easy-elements' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'item_overly_background',
                'label' => __( 'Background', 'easy-elements' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .feature_gradient_overly::before, {{WRAPPER}} .eel-slider-overlay',
                'condition' => [
                    'item_style!' => 'default',
                ],
            ]
        );
         $this->add_control(
			'item_overly_hover_options',
			[
				'label' => esc_html__( 'Hover Overly Background', 'easy-elements' ),
				'type' => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
                'condition' => [
                    'item_style!' => 'default',
                ],
			]
		);
        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'item_hover_overly_background',
                'label' => __( 'Background', 'easy-elements' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .easy__feature__box:hover .feature_gradient_overly::after, {{WRAPPER}} .eel-image-overlay',
                'condition' => [
                    'item_style!' => 'default',
                ],
            ]
        );
        $this->add_responsive_control(
            'item_overly_opacity',
            [
                'label' => esc_html__('Background Opacity', 'easy-elements'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [ 'min' => 0, 'max' => 1, 'step' => .1 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__box .feature_gradient_overly::before, {{WRAPPER}} .easy__feature__box .feature_gradient_overly::after' => 'opacity: {{SIZE}};',
                ],
                'condition' => [
                    'item_style!' => 'default',
                ],
            ]
        );
        $this->add_responsive_control(
            'easy_item_radius',
            [
                'label' => __( 'Border Radius', 'easy-elements' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__box' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]  
        );
        
        $this->add_control(
            'show_gradient',[
                'label' => __( 'Show Overly Gradient', 'easy-elements' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __( 'Show', 'easy-elements' ),
                'label_off' => __( 'Hide', 'easy-elements' ),
                'return_value' => 'yes',
                'default' => 'yes',
                'separator' => 'before',
                'condition' => [
                    'item_style' => 'default',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'background',
                'label' => __( 'Background', 'easy-elements' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .feature__bottom__gradient',
                'condition' => [
                    'item_style' => 'default',
                    'show_gradient' => 'yes',
                ],
            ]
        );
        $this->add_control(
			'overly_hover_options',
			[
				'label' => esc_html__( 'Hover Overly Background', 'easy-elements' ),
				'type' => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
                'condition' => [
                    'item_style' => 'default',
                    'show_gradient' => 'yes',
                ],
			]
		);
        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'overly_hover_background',
                'label' => __( 'Hover Background', 'easy-elements' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .easy__feature__box:hover .feature__bottom__gradient {{WRAPPER}}',
                'condition' => [
                    'item_style' => 'default',
                    'show_gradient' => 'yes',
                ],
            ]
        );
        $this->add_responsive_control(
            'item_overly_gradient_height',
            [
                'label' => esc_html__('Background Height', 'easy-elements'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%','custom'],
                'range' => [
                    'px' => [ 'min' => 0, 'max' => 1000 ],
                    '%'  => [ 'min' => 0, 'max' => 100 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .feature__bottom__gradient' => 'height: {{SIZE}}{{UNIT}};',
                ],
                'separator' => 'after',
                'condition' => [
                    'item_style' => 'default',
                    'show_gradient' => 'yes',
                ],
            ]
        );
        
        $this->end_controls_section();
        
        $this->start_controls_section(
            'easy_meta_image_section',
            [
                'label' => __( 'Image', 'easy-elements' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'image_background',
                'label' => __( 'Background', 'easy-elements' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .easy__feature__image_area',
            ]
        );
        $this->add_responsive_control(
            'easy_meta_image_area_padding',
            [
                'label' => __( 'Padding', 'easy-elements' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__image_area' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'easy_meta_image_area_border_radius',
            [
                'label' => __( 'Border Radius', 'easy-elements' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__image_area' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_control(
			'image_options',
			[
				'label' => esc_html__( 'Image Option', 'easy-elements' ),
				'type' => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
        $this->add_responsive_control(
            'image_width',
            [
                'label' => esc_html__('Image Width', 'easy-elements'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', '%','custom'],
                'range' => [
                    'px' => [ 'min' => 0, 'max' => 1000 ],
                    '%'  => [ 'min' => 0, 'max' => 100 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__image' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'image_height',
            [
                'label' => esc_html__('Image Height', 'easy-elements'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', '%','custom'],
                'range' => [
                    'px' => [ 'min' => 0, 'max' => 1000 ],
                    '%'  => [ 'min' => 0, 'max' => 100 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__image' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'image_object_fit',
            [
                'label' => esc_html__( 'Object Fit', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'fill' => esc_html__( 'Fill', 'easy-elements' ),
                    'cover' => esc_html__( 'Cover', 'easy-elements' ),
                    'contain' => esc_html__( 'Contain', 'easy-elements' ),
                ],
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__image' => 'object-fit: {{VALUE}};',
                ],
                'condition' => [
                    'image_height[size]!' => '',
                ],
            ]
        );
        $this->add_responsive_control(
            'easy_meta_image_border_radius',
            [
                'label' => __( 'Image Border Radius', 'easy-elements' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'image_hover_scale_width',
            [
                'label' => esc_html__('Hover Scale', 'easy-elements'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [ 
                        'min' => 0.1, 
                        'max' => 2,
                        'step' => 0.1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__box:hover .easy__feature__image' => 'transform: scale({{SIZE}});',
                ],
            ]
        );

        $this->end_controls_section();

        // Content Options 
        $this->start_controls_section(
            'easy_meta_content_section',
            [
                'label' => __( 'Content Option', 'easy-elements' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'easy_meta_content_bg',
            [
                'label'     => __( 'Background', 'easy-elements' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__meta' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'easy_meta_content_margin',
            [
                'label' => __( 'Margin', 'easy-elements' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__meta' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'easy_meta_content_padding',
            [
                'label' => __( 'Padding', 'easy-elements' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__meta, {{WRAPPER}} .eel-image-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'easy_meta_content_border_radius',
            [
                'label' => __( 'Image Border Radius', 'easy-elements' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__meta' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'easy_meta_content_width',
            [
                'label' => esc_html__( 'Content Area Width', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'custom' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1000,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__meta' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'content_text_alignment',
            [
                'label' => esc_html__( 'Alignment', 'easy-elements' ),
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
                'toggle' => true,
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__meta' => 'text-align: {{VALUE}};',
                ],
            ]
        );  

        $this->end_controls_section();

        $this->start_controls_section(
            'easy_meta_title_section',
            [
                'label' => __( 'Title', 'easy-elements' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'easy_meta_title_top_border',
            [
                'label'     => __( 'Top Border', 'easy-elements' ),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#e5e5e5',
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__meta__title' => 'border-top-color: {{VALUE}};',
                ],
                'condition' => [
                    'item_style' => 'default',
                ],
            ]
        );

        $this->add_control(
            'easy_meta_title_color2',
            [
                'label'     => __( 'Title Color', 'easy-elements' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__meta__title, {{WRAPPER}} .easy_slider__meta__title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'easy_meta_title_typography2',
                'label'    => __( 'Title Typography', 'easy-elements' ),
                'selector' => '{{WRAPPER}} .easy__feature__meta__title, {{WRAPPER}} .easy_slider__meta__title',
            ]
        );
        $this->add_responsive_control(
            'easy_meta_title_margin',
            [
                'label' => __( 'Margin', 'easy-elements' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__meta__title, {{WRAPPER}} .easy_slider__meta__title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'easy_meta_title_padding',
            [
                'label' => __( 'Padding', 'easy-elements' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__meta__title, {{WRAPPER}} .easy-image-meta-title.style4' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'easy_meta_description_section',
            [
                'label' => __( 'Description', 'easy-elements' ),
                'tab'   => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'easy_description!' => '',
                ],
            ]
        );

        $this->add_control(
            'easy_meta_description_color',
            [
                'label'     => __( 'Description Color', 'easy-elements' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__meta__description, {{WRAPPER}} .eel-image-description' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'easy_meta_description_typography',
                'label'    => __( 'Typography', 'easy-elements' ),
                'selector' => '{{WRAPPER}} .easy__feature__meta__description, {{WRAPPER}} .eel-image-description',
            ]
        );
        $this->add_responsive_control(
            'easy_meta_description_margin',
            [
                'label' => __( 'Margin', 'easy-elements' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__meta__description p' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .easy__feature__meta__description' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .eel-image-description' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Read More
        $this->start_controls_section(
            'easy_meta_readmore_section',
            [
                'label' => __( 'Read More', 'easy-elements' ),
                'tab'   => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'item_style' => ['default','style2','style3'],
                ],
            ]
        );
        $this->start_controls_tabs( 'btn_styles_tabs' );

            $this->start_controls_tab(
                'btn_style_normal',
                [
                    'label' => esc_html__( 'Normal', 'easy-elements' ),
                ]
             );
                $this->add_group_control(
                    Group_Control_Typography::get_type(),
                    [
                        'name'     => 'easy_meta_readmore_typography',
                        'label'    => __( 'Read More Typography', 'easy-elements' ),
                        'selector' => '{{WRAPPER}} .easy__feature__meta__readmore',
                    ]
                );
                $this->add_control(
                    'easy_meta_readmore_color',
                    [
                        'label'     => __( 'Read More Color', 'easy-elements' ),
                        'type'      => Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .easy__feature__meta__readmore' => 'color: {{VALUE}};',
                        ],
                    ]
                );
                $this->add_control(
                    'btn_bg_color',
                    [
                        'label' => esc_html__( 'Background Color', 'easy-elements' ),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .easy__feature__meta__readmore' => 'background-color: {{VALUE}};',
                        ],
                    ]
                );
                $this->add_responsive_control(
                    'btn_padding',
                    [
                        'label' => __( 'Padding', 'easy-elements' ),
                        'type' => Controls_Manager::DIMENSIONS,
                        'size_units' => [ 'px', '%', 'em' ],
                        'selectors' => [
                            '{{WRAPPER}} .easy__feature__meta__readmore' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                        ],
                    ]
                );
                $this->add_responsive_control(
                    'btn_border_radius',
                    [
                        'label' => __( 'Border Radius', 'easy-elements' ),
                        'type' => Controls_Manager::DIMENSIONS,
                        'size_units' => [ 'px', '%', 'em' ],
                        'selectors' => [
                            '{{WRAPPER}} .easy__feature__meta__readmore' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                        ],
                    ]
                );
                $this->add_group_control(
                    \Elementor\Group_Control_Border::get_type(),
                    [
                        'name' => 'btn_border',
                        'label' => esc_html__( 'Border', 'easy-elements' ),
                        'selector' => '{{WRAPPER}} .easy__feature__meta__readmore',
                    ]
                );
            $this->end_controls_tab();

            $this->start_controls_tab(
                'btn_style_hover',
                [
                    'label' => esc_html__( 'Hover', 'easy-elements' ),
                ]
             );
                $this->add_control(
                    'easy_meta_btn_hover_color',
                    [
                        'label'     => __( 'Color', 'easy-elements' ),
                        'type'      => Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .easy__feature__meta__readmore' => 'color: {{VALUE}};',
                        ],
                    ]
                );
                $this->add_control(
                    'btn_hover_bg_color',
                    [
                        'label' => esc_html__( 'Background Color', 'easy-elements' ),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .easy__feature__meta__readmore' => 'background-color: {{VALUE}};',
                        ],
                    ]
                );
                $this->add_control(
                    'btn_hover_border_color',
                    [
                        'label' => esc_html__( 'Hover Border Color', 'easy-elements' ),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .easy__feature__meta__readmore' => 'border-color: {{VALUE}};',
                        ],
                    ]
                );
            $this->end_controls_tab();
        $this->end_controls_tabs();   

        $this->end_controls_section();

        // Button Icon Style 
        $this->start_controls_section(
            'easy_meta_icon_section',
            [
                'label' => __( 'Icon Style', 'easy-elements' ),
                'tab'   => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'easy_readmore_icon[value]!' => '',
                ],
            ]
         );
            $this->add_responsive_control(
                'icon_gap',
                [
                    'label' => esc_html__( 'Icon Gap', 'easy-elements' ),
                    'type' => \Elementor\Controls_Manager::SLIDER,
                    'size_units' => [ 'px', '%', 'custom' ],
                    'default' => [
                        'unit' => 'px',
                        'size' => 5,
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .easy__feature__meta__readmore__icon' => 'margin-left: {{SIZE}}{{UNIT}} !important;',
                    ],
                    'condition' => [
                        'easy_readmore[value]!' => '',
                    ],
                ]
            );
            $this->start_controls_tabs( 'icon_styles_tabs' );

                $this->start_controls_tab(
                    'icon_style_normal',
                    [
                        'label' => esc_html__( 'Normal', 'easy-elements' ),
                    ]
                );
                    $this->add_group_control(
                        Group_Control_Typography::get_type(),
                        [
                            'name'     => 'easy_meta_icon_typography',
                            'label'    => __( 'Typography', 'easy-elements' ),
                            'selector' => '{{WRAPPER}} .easy__feature__meta__readmore__icon',
                        ]
                    ); 
                    $this->add_control(
                        'easy_meta_icon_color',
                        [
                            'label'     => __( 'Color', 'easy-elements' ),
                            'type'      => Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .easy__feature__meta__readmore__icon' => 'color: {{VALUE}};',
                            ],
                        ]
                    );
                    $this->add_control(
                        'icon_bg_color',
                        [
                            'label' => esc_html__( 'Background Color', 'easy-elements' ),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .easy__feature__meta__readmore__icon' => 'background-color: {{VALUE}};',
                                '{{WRAPPER}} .easy__feature__meta__readmore__icon::before' => 'background-color: {{VALUE}};',
                            ],
                        ]
                    );
                    $this->add_responsive_control(
                        'icon_padding',
                        [
                            'label' => __( 'Padding', 'easy-elements' ),
                            'type' => Controls_Manager::DIMENSIONS,
                            'size_units' => [ 'px', '%', 'em' ],
                            'selectors' => [
                                '{{WRAPPER}} .easy__feature__meta__readmore__icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                            ],
                        ]
                    );
                    $this->add_responsive_control(
                        'icon_border_radius',
                        [
                            'label' => __( 'Border Radius', 'easy-elements' ),
                            'type' => Controls_Manager::DIMENSIONS,
                            'size_units' => [ 'px', '%', 'em' ],
                            'selectors' => [
                                '{{WRAPPER}} .easy__feature__meta__readmore__icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                            ],
                        ]
                    );
                    $this->add_group_control(
                        \Elementor\Group_Control_Border::get_type(),
                        [
                            'name' => 'icon_border',
                            'label' => esc_html__( 'Border', 'easy-elements' ),
                            'selector' => '{{WRAPPER}} .easy__feature__meta__readmore__icon',
                        ]
                    );
                $this->end_controls_tab();

                $this->start_controls_tab(
                    'icon_style_hover',
                    [
                        'label' => esc_html__( 'Hover', 'easy-elements' ),
                    ]
                );
                    $this->add_control(
                        'easy_meta_icon_hover_color',
                        [
                            'label'     => __( 'Color', 'easy-elements' ),
                            'type'      => Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .easy__feature__meta__readmore__icon' => 'color: {{VALUE}};',
                            ],
                        ]
                    );
                    $this->add_control(
                        'icon_hover_bg_color',
                        [
                            'label' => esc_html__( 'Background Color', 'easy-elements' ),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .easy__feature__meta__readmore__icon' => 'background-color: {{VALUE}};',
                                '{{WRAPPER}} .easy__feature__meta__readmore__icon::before' => 'background-color: {{VALUE}};',
                            ],
                        ]
                    );
                    $this->add_control(
                        'icon_hover_border_color',
                        [
                            'label' => esc_html__( 'Hover Border Color', 'easy-elements' ),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .easy__feature__meta__readmore__icon' => 'border-color: {{VALUE}};',
                            ],
                        ]
                    );
                    $this->add_responsive_control(
                        'icon_hover_rotate',
                        [
                            'label' => esc_html__( 'Icon Hover Rotate', 'easy-elements' ),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'range' => [
                                'px' => [
                                    'min' => 0,
                                    'max' => 360,
                                ],
                            ],
                            'separator' => 'before',
                            'selectors' => [
                                '{{WRAPPER}} .easy__feature__meta__readmore__icon:hover svg, {{WRAPPER}} .easy__feature__meta__readmore__icon:hover i' => 'transform: rotate({{SIZE}}deg);',
                            ],
                        ]
                    );
                $this->end_controls_tab();

            $this->end_controls_tabs();  
            $this->add_responsive_control(
                'icon_area_width',
                [
                    'label' => esc_html__( 'Icon Area Width', 'easy-elements' ),
                    'type' => \Elementor\Controls_Manager::SLIDER,
                    'size_units' => [ 'px', '%', 'custom' ],
                    'range' => [
                        'px' => [
                            'min' => 0,
                            'max' => 200,
                        ],
                    ],
                    'separator' => 'before',
                    'selectors' => [
                        '{{WRAPPER}} .easy__feature__meta__readmore__icon' => 'width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
                    ],
                ]
            );
            $this->add_responsive_control(
                'icon_area_before_width',
                [
                    'label' => esc_html__( 'Icon Area Before Width', 'easy-elements' ),
                    'type' => \Elementor\Controls_Manager::SLIDER,
                    'size_units' => [ 'px', '%', 'custom' ],
                    'range' => [
                        'px' => [
                            'min' => 0,
                            'max' => 200,
                        ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .easy__feature__meta__readmore__icon:before' => 'width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
                    ],
                    'condition' => [
                        'item_style' => 'style1',
                    ],
                ]
            );
            $this->add_responsive_control(
                'icon_area_vertical_posi',
                [
                    'label' => esc_html__('Vertical Position', 'easy-elements'),
                    'type' => Controls_Manager::SLIDER,
                    'size_units' => [ 'px', '%', 'custom' ],
                    'range' => [
                        'px' => [ 
                            'min' => 0, 
                            'max' => 1000,
                        ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .easy__feature__meta__readmore__icon' => 'top: {{SIZE}}{{UNIT}} !important;',
                    ],
                    'condition' => [
                        'item_style' => 'style1',
                    ],
                ]
            );
            $this->add_responsive_control(
                'icon_area_horizontal_posi',
                [
                    'label' => esc_html__('Horizontal Position', 'easy-elements'),
                    'type' => Controls_Manager::SLIDER,
                    'size_units' => [ 'px', '%', 'custom' ],
                    'range' => [
                        'px' => [ 
                            'min' => 0, 
                            'max' => 1000,
                        ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .easy__feature__meta__readmore__icon' => 'left: {{SIZE}}{{UNIT}} !important;',
                    ],
                    'condition' => [
                        'item_style' => 'style1',
                    ],
                ]
            );  

        $this->end_controls_section();

        // View Icon/Text Style 
        $this->start_controls_section(
            'easy_meta_view_icon_section',
            [
                'label' => __( 'View Icon/Text Style', 'easy-elements' ),
                'tab'   => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'item_style' => 'style2',
                    'view_option' => ['icon','text'],
                ],
            ]
         );
            $this->start_controls_tabs( 'view_styles_tabs' );

                $this->start_controls_tab(
                    'view_icon_style_normal',
                    [
                        'label' => esc_html__( 'Normal', 'easy-elements' ),
                    ]
                );
                    $this->add_group_control(
                        Group_Control_Typography::get_type(),
                        [
                            'name'     => 'easy_meta_view_icon_typography',
                            'label'    => __( 'Typography', 'easy-elements' ),
                            'selector' => '{{WRAPPER}} .easy_view_icon_area',
                        ]
                    ); 
                    $this->add_control(
                        'easy_meta_view_icon_color',
                        [
                            'label'     => __( 'Color', 'easy-elements' ),
                            'type'      => Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .easy_view_icon_area' => 'color: {{VALUE}};',
                            ],
                        ]
                    );
                    $this->add_control(
                        'view_icon_bg_color',
                        [
                            'label' => esc_html__( 'Background Color', 'easy-elements' ),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .easy_view_icon_area' => 'background-color: {{VALUE}};',
                            ],
                        ]
                    );
                    $this->add_responsive_control(
                        'view_icon_padding',
                        [
                            'label' => __( 'Padding', 'easy-elements' ),
                            'type' => Controls_Manager::DIMENSIONS,
                            'size_units' => [ 'px', '%', 'em' ],
                            'selectors' => [
                                '{{WRAPPER}} .easy_view_icon_area' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                            ],
                        ]
                    );
                    $this->add_responsive_control(
                        'view_icon_border_radius',
                        [
                            'label' => __( 'Border Radius', 'easy-elements' ),
                            'type' => Controls_Manager::DIMENSIONS,
                            'size_units' => [ 'px', '%', 'em' ],
                            'selectors' => [
                                '{{WRAPPER}} .easy_view_icon_area' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                            ],
                        ]
                    );
                    $this->add_group_control(
                        \Elementor\Group_Control_Border::get_type(),
                        [
                            'name' => 'view_icon_border',
                            'label' => esc_html__( 'Border', 'easy-elements' ),
                            'selector' => '{{WRAPPER}} .easy_view_icon_area',
                        ]
                    );
                $this->end_controls_tab();

                $this->start_controls_tab(
                    'view_icon_style_hover',
                    [
                        'label' => esc_html__( 'Hover', 'easy-elements' ),
                    ]
                );
                    $this->add_control(
                        'easy_meta_view_icon_hover_color',
                        [
                            'label'     => __( 'Color', 'easy-elements' ),
                            'type'      => Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .easy_view_icon_area' => 'color: {{VALUE}};',
                            ],
                        ]
                    );
                    $this->add_control(
                        'view_icon_hover_bg_color',
                        [
                            'label' => esc_html__( 'Background Color', 'easy-elements' ),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .easy_view_icon_area' => 'background-color: {{VALUE}};',
                            ],
                        ]
                    );
                    $this->add_control(
                        'view_icon_hover_border_color',
                        [
                            'label' => esc_html__( 'Hover Border Color', 'easy-elements' ),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .easy_view_icon_area' => 'border-color: {{VALUE}};',
                            ],
                        ]
                    );
                    $this->add_responsive_control(
                        'view_icon_hover_rotate',
                        [
                            'label' => esc_html__( 'Icon Hover Rotate', 'easy-elements' ),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'range' => [
                                'px' => [
                                    'min' => 0,
                                    'max' => 360,
                                ],
                            ],
                            'separator' => 'before',
                            'selectors' => [
                                '{{WRAPPER}} .easy_view_icon_area:hover .easy_feature_view_icon' => 'transform: rotate({{SIZE}}deg);',
                            ],
                        ]
                    );
                $this->end_controls_tab();

            $this->end_controls_tabs();  
            $this->add_responsive_control(
                'view_icon_area_width',
                [
                    'label' => esc_html__( 'Icon Area Width', 'easy-elements' ),
                    'type' => \Elementor\Controls_Manager::SLIDER,
                    'size_units' => [ 'px', '%', 'custom' ],
                    'range' => [
                        'px' => [
                            'min' => 0,
                            'max' => 200,
                        ],
                    ],
                    'separator' => 'before',
                    'selectors' => [
                        '{{WRAPPER}} .easy_view_icon_area' => 'width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
                    ],
                ]
            );
            $this->add_responsive_control(
                'view_icon_area_vertical_posi',
                [
                    'label' => esc_html__('Vertical Position', 'easy-elements'),
                    'type' => Controls_Manager::SLIDER,
                    'size_units' => [ 'px', '%', 'custom' ],
                    'range' => [
                        'px' => [ 
                            'min' => 0, 
                            'max' => 1000,
                        ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .easy_view_icon_area' => 'top: {{SIZE}}{{UNIT}} !important;',
                    ],
                ]
            );
            $this->add_responsive_control(
                'view_icon_area_horizontal_posi',
                [
                    'label' => esc_html__('Horizontal Position', 'easy-elements'),
                    'type' => Controls_Manager::SLIDER,
                    'size_units' => [ 'px', '%', 'custom' ],
                    'range' => [
                        'px' => [ 
                            'min' => 0, 
                            'max' => 1000,
                        ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .easy_view_icon_area' => 'left: {{SIZE}}{{UNIT}} !important;',
                    ],
                ]
            );  

        $this->end_controls_section();

        // Badge Style 
        $this->start_controls_section(
            'easy_item_date_style_section',
            [
                'label' => __( 'Badge Style', 'easy-elements' ),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'item_style' => 'default',
                    'easy_meta_switcher' => 'yes'
                ],
            ]
        );

        $this->add_control(
			'text_options',
			[
				'label' => esc_html__( 'Badge Text', 'easy-elements' ),
				'type' => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

        $this->add_control(
            'easy_date_color',
            [
                'label' => __( 'Text Color', 'easy-elements' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__meta__experience__year' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'easy_date_typography',
                'label' => __( 'Bigt Text Typography', 'easy-elements' ),
                'selector' => '{{WRAPPER}} .easy__feature__meta__experience__year',
            ]
        );

        $this->add_responsive_control(
            'easy_date_margin',
            [
                'label' => __( 'Margin', 'easy-elements' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__meta__experience__year' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
			'title_badge_options',
			[
				'label' => esc_html__( 'Badge Title', 'easy-elements' ),
				'type' => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

        $this->add_control(
            'easy_meta_title_color',
            [
                'label' => __( 'Title Color', 'easy-elements' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__meta__experience__title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'easy_meta_title_typography',
                'label' => __( 'Title Typography', 'easy-elements' ),
                'selector' => '{{WRAPPER}} .easy__feature__meta__experience__title',
            ]
        );

        $this->add_control(
			'global_badge_options',
			[
				'label' => esc_html__( 'Global', 'easy-elements' ),
				'type' => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

        $this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'easy_date_bg',
				'types' => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .easy__feature__meta__experience',
			]
		);

        $this->add_responsive_control(
            'easy_badge_padding',
            [
                'label' => __( 'Padding', 'easy-elements' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__meta__experience' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'badge__border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__meta__experience' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'badge_top_btm',
            [
                'label' => esc_html__( 'Vertical Position', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => -100,
                        'max' => 100,
                    ],
                    '%' => [
                        'min' => -100,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__meta__experience' => 'top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'badge_left_right',
            [
                'label' => esc_html__( 'Horizontal Position', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => -100,
                        'max' => 100,
                    ],
                    '%' => [
                        'min' => -100,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .easy__feature__meta__experience' => 'left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'image_hover_button_style',
            [
                'label' => esc_html__( 'Button', 'easy-elements' ),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'item_style' => 'style4',
                ],
            ]
        );

        $this->add_control(
          'image_hover_button_color',
          [
              'label' => __( 'Color', 'easy-elements' ),
              'type' => Controls_Manager::COLOR,
              'selectors' => [
                  '{{WRAPPER}} .eel-widget-button' => 'color: {{VALUE}};',
              ],
          ]  
        );

        $this->add_control(
          'image_hover_button_hover_color',
          [
              'label' => __( 'Hover Color', 'easy-elements' ),
              'type' => Controls_Manager::COLOR,
              'selectors' => [
                  '{{WRAPPER}} .eel-widget-button:hover' => 'color: {{VALUE}};',
              ],
          ]  
        );

        $this->add_control(
          'image_hover_button_bg',
          [
              'label' => __( 'Background', 'easy-elements' ),
              'type' => Controls_Manager::COLOR,
              'selectors' => [
                  '{{WRAPPER}} .eel-widget-button' => 'background-color: {{VALUE}};',
              ],
          ]  
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'image_hover_button_typography',
                'label' => __( 'Typography', 'easy-elements' ),
                'selector' => '{{WRAPPER}} .eel-widget-button',
            ]
        );

        $this->add_responsive_control(
            'image_hover_button_padding',
            [
                'label' => __( 'Padding', 'easy-elements' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .eel-widget-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

       $this->add_group_control(
           \Elementor\Group_Control_Border::get_type(),
           [
               'name' => 'image_hover_button_border',
               'label' => __( 'Border', 'easy-elements' ),
               'selector' => '{{WRAPPER}} .eel-widget-button',
           ]
       );

        $this->add_responsive_control(
            'image_hover_button_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .eel-widget-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'image_hover_button_border_color_hover',
            [
                'label' => __( 'Hover Border Color', 'easy-elements' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .eel-widget-button:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'image_hover_button_bg_hover',
            [
                'label' => __( 'Hover Background', 'easy-elements' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .eel-widget-button:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render(){
        $settings = $this->get_settings_for_display();
        $style = $settings['item_style'];
        $title = $settings['easy_title'];
        $description = $settings['easy_description'];
        $readmore = $settings['easy_readmore'];
        $feature_image = $settings['easy_feature_image']['url'];
        $experience_year = $settings['easy_experience_year'];
        $experience_title = $settings['easy_experience_title'];
        $title_tag = $settings['easy_title_tag'];
        $link = $settings['easy_item_link'];    
        $item_link = $settings['easy_item_link']['url'];
        $link_url = ! empty( $item_link ) ? esc_url( $item_link ) : '';
        $has_link = ! empty( $link_url );
        $center_image = $settings['easy_feature_center_image']['url'] ?? '';
        $content_show = ($settings['content_position'] == 'inside_image' ) ? $settings['content_show'] : ''; 

        $target   = ( ! empty( $link['is_external'] ) && $link['is_external'] ) ? ' target="_blank"' : '';
        $nofollow = ( ! empty( $link['nofollow'] ) && $link['nofollow'] ) ? ' rel="nofollow"' : '';
        
        
        
        if($style == 'default'):
        ?>
            <?php if ( $has_link ) : ?>
                <a href="<?php echo $link_url; ?>"<?php echo $target . $nofollow; ?>> 
            <?php endif; ?>       
                <div class="easy__feature__box__wrapper easy__feature__box <?php echo esc_attr($style)?>"> 
                <?php do_action( 'easy_elements_before_hover_image_box', $settings ); ?>
                <img src="<?php echo esc_url($feature_image); ?>" alt="Feature Image" class="easy__feature__image">
                <?php if ( ! empty( $settings['easy_meta_switcher'] ) && $settings['easy_meta_switcher'] === 'yes' && ! empty( $experience_year ) ) : ?>
                    <div class="easy__feature__meta__experience">
                        <div class="easy__feature__meta__experience__year">
                            <?php echo esc_html($experience_year); ?>
                        </div>
                        <div class="easy__feature__meta__experience__title">
                            <?php echo esc_html($experience_title); ?>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="easy__feature__meta">
                    <<?php echo esc_attr($title_tag); ?> class="easy__feature__meta__title"><?php echo esc_html($title); ?></<?php echo esc_attr($title_tag); ?>>
                    <?php if($description) : ?>
                    <div class="easy__feature__meta__description">
                        <p><?php echo esc_html($description); ?></p>
                    </div>
                    <?php endif; ?>

                    <div class="easy__feature__meta__readmore">
                        <?php echo esc_html($readmore); ?>
                        <?php if ( ! empty( $settings['easy_readmore_icon']['value'] ) ) {
                            echo '<span class="easy__feature__meta__readmore__icon">';
                                \Elementor\Icons_Manager::render_icon( $settings['easy_readmore_icon'], [ 'aria-hidden' => 'true' ] );
                            echo '</span>';
                        }?>
                    </div>
                </div>
                <?php if($settings['show_gradient'] == 'yes') : ?>
                    <div class="feature__bottom__gradient">
                    </div>
                <?php endif; ?>
                <?php
                    do_action( 'easy_elements_after_hover_image_box', $settings );
                ?>
            </div>        
            <?php if ( $has_link ) : ?>
                </a>
            <?php endif; ?>
        <?php
        else:
            include plugin_dir_path(__FILE__) . 'style/' . $style . '.php';
        endif;
    }

}