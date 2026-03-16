<?php
namespace EasyElements_Elementor\Pro\Widgets;
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Controls_Manager;
use Elementor\Responsive_Control;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Image_Size;

defined( 'ABSPATH' ) || die();
class Easyel_Team_Slider__Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'eel-team-slider';
    }

    public function get_title() {
        return esc_html__( 'Team Slider', 'easy-elements' );
    }

    public function get_icon() {
        return 'easyicon easyelIcon-team-slider';
    }

    public function get_categories() {
        return [ 'easyelements_category_pro' ];
    }

    public function get_keywords() {
        return [ 'member', 'team', 'brand', 'partner', 'image' ];
    }

    public function get_style_depends() {
        return [
            'eel-team-slider',
        ];
    }

    protected function register_controls() {
        $this->start_controls_section(
            '_section_team',
            [
                'label' => esc_html__( 'Team Settings', 'easy-elements' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
         );

            $this->add_control(
                'team_skin',
                [
                    'label'   => esc_html__('Skin Type', 'easy-elements'),
                    'type'    => \Elementor\Controls_Manager::SELECT,
                    'default' => 'skin1',
                    'options' => [
                        'skin1' => esc_html__('Skin 01', 'easy-elements'),
                        'skin2' => esc_html__('Skin 02', 'easy-elements'),
                        'skin3' => esc_html__('Skin 03', 'easy-elements'),
                        'skin4' => esc_html__('Skin 04', 'easy-elements'),
                    ],
                ]
            );

            $this->add_control(
                'team_content_part_position',
                [
                    'label'   => esc_html__('Content Part Position', 'easy-elements'),
                    'type'    => \Elementor\Controls_Manager::SELECT,
                    'default' => 'top',
                    'options' => [
                        'top' => esc_html__('Top', 'easy-elements'),
                        'bottom' => esc_html__('Bottom', 'easy-elements'),
                    ],
                    'condition' => [
                        'team_skin' => ['skin1', 'skin4'],
                    ],
                ]
            );

            // Repeater
            $repeater = new Repeater();

            $repeater->add_control(
                'image',
                [
                    'label' => esc_html__('Image', 'easy-elements'),
                    'type' => Controls_Manager::MEDIA,
                    'default' => [
                        'url' => Utils::get_placeholder_image_src(),
                    ],
                ]
            );

            $repeater->add_control(
                '_name',
                [
                    'label' => esc_html__( 'Name', 'easy-elements' ),
                    'type' => \Elementor\Controls_Manager::TEXT,
                    'default' => esc_html__( 'Harry Nelson', 'easy-elements' ),
                    'label_block' => true,
                ]
            );

            $repeater->add_control(
                'designation',
                [
                    'label' => esc_html__('Designation', 'easy-elements'),
                    'type' => Controls_Manager::TEXT,
                    'default' => esc_html__( 'Head of Operations', 'easy-elements' ),
                    'label_block' => true,
                ]
            );

            $repeater->add_control(
                'description',
                [
                    'label' => esc_html__( 'Description', 'easy-elements' ),
                    'type' => \Elementor\Controls_Manager::TEXTAREA,
                    'placeholder' => esc_html__( 'Simple Description here...', 'easy-elements' ),
                    'label_block' => true,
                ]
            );


            $repeater->add_control(
                'socials',
                [
                    'label' => esc_html__('Social Icons', 'easy-elements'),
                    'type' => Controls_Manager::REPEATER,
                    'fields' => [
                        [
                            'name' => 'icon',
                            'label' => esc_html__('Icon', 'easy-elements'),
                            'type' => Controls_Manager::ICONS,
                            'label_block' => true,
                            'default' => [
                                'value' => 'fab fa-facebook-f',
                                'library' => 'fa-brands',
                            ],
                        ],
                        [
                            'name' => 'url',
                            'label' => esc_html__('URL', 'easy-elements'),
                            'type' => Controls_Manager::URL,
                            'placeholder' => 'https://facebook.com/',
                        ],
                    ],
                    'title_field' => '{{{ icon.value }}}',
                ]
            );

            $repeater->add_control(
                'link',
                [
                    'label' => esc_html__('Link', 'easy-elements'),
                    'type' => Controls_Manager::URL,
                    'placeholder' => 'https://example.com',
                    'description' => esc_html__('You can add a page link here, such as the team member’s profile page.', 'easy-elements'),
                ]
            );

            $this->add_control(
                'easy_team_list',
                [
                    'type' => Controls_Manager::REPEATER,
                    'fields' => $repeater->get_controls(),
                    'title_field' => '{{{ image.url }}}',
                    'default' => array_fill(0, 4, [
                        'image' => ['url' => Utils::get_placeholder_image_src()],
                    ]),
                ]
            );

            $this->add_control(
                'title_tag',
                [
                    'label' => esc_html__( 'Title HTML Tag', 'easy-elements' ),
                    'type' => \Elementor\Controls_Manager::SELECT,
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
                        'p'   => 'p',
                    ],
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
                'fetchpriority',
                [
                    'label' => __('Image Fetch Priority', 'easy-elements'),
                    'type' => \Elementor\Controls_Manager::SELECT,
                    'options' => [
                        ''      => __('Default', 'easy-elements'),
                        'high'  => __('High', 'easy-elements'),
                        'low'   => __('Low', 'easy-elements'),
                    ],
                    'default' => 'low',
                ]
            );

            $this->add_control(
                'image_overlay_note',
                [
                    'type' => \Elementor\Controls_Manager::RAW_HTML,
                    'raw' => '<div class="eel-popup-note">' . esc_html__('Note: The Image Overlay supports both classic (solid color) and gradient backgrounds.', 'easy-elements') . '</div>',
                    'separator' => 'before',
                ]
            );
            $this->add_group_control(
                \Elementor\Group_Control_Background::get_type(),
                [
                    'name' => 'image_overlay',
                    'label' => esc_html__('Image Overlay', 'easy-elements'),
                    'types' => [ 'classic', 'gradient' ],
                    'selector' => '{{WRAPPER}} .eel-team-slider .ee--team-img .eel-image-overlay',
                ]
            );
            $this->add_control(
                'up_down_item_style',
                [
                    'label' => esc_html__( 'UP Down Item Show/Hide', 'easy-elements' ),
                    'type' => \Elementor\Controls_Manager::SWITCHER,
                    'label_on' => esc_html__( 'Show', 'easy-elements' ),
                    'label_off' => esc_html__( 'Hide', 'easy-elements' ),
                    'return_value' => 'up_down_item',
                    'default' => 'up_down_item',
                    'separator' => 'before',
                ]
            );
            $this->add_control(
                'items_margin',
                [
                    'label' => esc_html__( 'Items UP Down Margin', 'easy-elements' ),
                    'type' => Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', '%' ],
                    'selectors' => [
                        '{{WRAPPER}} .eel-team-slider.up_down_item .swiper-slide:nth-child(even)' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                    'condition' => [
                        'up_down_item_style' => 'up_down_item',
                    ],
                ]
            );
            // Social Icon Condition 
            $this->add_control(
                'show_social_icon',
                [
                    'label' => esc_html__( 'Show Social Icon', 'easy-elements' ),
                    'type' => \Elementor\Controls_Manager::SWITCHER,
                    'label_on' => esc_html__( 'Show', 'easy-elements' ),
                    'label_off' => esc_html__( 'Hide', 'easy-elements' ),
                    'return_value' => 'yes',
                    'default' => 'yes',
                    'separator' => 'before',
                ]
            );
            $this->add_control(
                'social_icon_position',
                [
                    'label' => esc_html__('Icon Position', 'easy-elements'),
                    'type' => \Elementor\Controls_Manager::SELECT,
                    'default' => 'default',
                    'options' => [
                        'default' => esc_html__('Default', 'easy-elements'),
                        'posi_left' => esc_html__('Top Left', 'easy-elements'),
                        'posi_right' => esc_html__('Top Right', 'easy-elements'),
                    ],
                    'condition' => [ 
                        'show_social_icon' => 'yes',
                    ],
                ]
            );
            $this->add_responsive_control(
                's_icon_posi_top',
                [
                    'label' => esc_html__( 'Top Position', 'easy-elements' ),
                    'type' => \Elementor\Controls_Manager::SLIDER,
                    'size_units' => [ 'px', 'em','%'],
                    'range' => [
                        'px' => [
                            'min' => 0,
                            'max' => 500,
                        ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .eel-team-slider-social.posi_left, {{WRAPPER}} .eel-team-slider-social.posi_right' => 'top: {{SIZE}}{{UNIT}};',
                    ],
                    'condition' => [ 
                        'show_social_icon' => 'yes',
                        'social_icon_position' => ['posi_left','posi_right'],
                    ],
                ]
            );
            $this->add_responsive_control(
                's_icon_posi_left',
                [
                    'label' => esc_html__( 'Left Position', 'easy-elements' ),
                    'type' => \Elementor\Controls_Manager::SLIDER,
                    'size_units' => [ 'px', 'em','%'],
                    'range' => [
                        'px' => [
                            'min' => 0,
                            'max' => 500,
                        ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .eel-team-slider-social.posi_left' => 'left: {{SIZE}}{{UNIT}};',
                    ],
                    'condition' => [ 
                        'show_social_icon' => 'yes',
                        'social_icon_position' => ['posi_left'],
                    ],
                ]
            );
            $this->add_responsive_control(
                's_icon_posi_right',
                [
                    'label' => esc_html__( 'Right Position', 'easy-elements' ),
                    'type' => \Elementor\Controls_Manager::SLIDER,
                    'size_units' => [ 'px', 'em','%'],
                    'range' => [
                        'px' => [
                            'min' => 0,
                            'max' => 500,
                        ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .eel-team-slider-social.posi_right' => 'right: {{SIZE}}{{UNIT}};',
                    ],
                    'condition' => [ 
                        'show_social_icon' => 'yes',
                        'social_icon_position' => ['posi_right'],
                    ],
                ]
            );


            $this->add_responsive_control(
                'social_icon_alignment_flex',
                [
                    'label' => esc_html__( 'Alignment', 'easy-elements' ),
                    'type' => \Elementor\Controls_Manager::CHOOSE,
                    'options' => [
                        'flex-start' => [
                            'title' => esc_html__( 'Left', 'easy-elements' ),
                            'icon' => 'eicon-h-align-left',
                        ],
                        'center' => [
                            'title' => esc_html__( 'Center', 'easy-elements' ),
                            'icon' => 'eicon-h-align-center',
                        ],
                        'flex-end' => [
                            'title' => esc_html__( 'Right', 'easy-elements' ),
                            'icon' => 'eicon-h-align-right',
                        ],
                    ],
                    'default' => '',
                    'selectors' => [
                        '{{WRAPPER}} .eel-team-slider .eel-team-slider-social' => 'justify-content: {{VALUE}} !important;',
                    ],
                    'condition' => [ 
                        'show_social_icon' => 'yes',
                        'social_icon_position' => ['default'],
                    ],
                ]
            );

        $this->end_controls_section();

        // Slider Style 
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

            $this->add_control(
                'number_mode_enable',
                [
                    'label' => esc_html__('Number Mode', 'easy-elements'),
                    'type' => \Elementor\Controls_Manager::SWITCHER,
                    'label_on' => esc_html__('Yes', 'easy-elements'),
                    'label_off' => esc_html__('No', 'easy-elements'),
                    'return_value' => 'yes',
                    'default' => '',
                    'condition' => [
                        'pagination' => ['bullets']
                    ],
                ]
            );

            $this->add_control(
                'number_color',
                [
                    'label' => esc_html__( 'Number Color', 'easy-elements' ),
                    'type' => \Elementor\Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .swiper-pagination .swiper-pagination-bullet' => 'color: {{VALUE}}; opacity: 1;',
                        '{{WRAPPER}} .eel-pagination-number-yes.swiper-pagination span.swiper-pagination-bullet-active::after' => 'background: {{VALUE}};',                    
                    ],
                    'condition' => [
                    'number_mode_enable' => 'yes'
                    ],
                ]
            ); 

            $this->add_control(
                'number_color_active',
                [
                    'label' => esc_html__( 'Number Active Color', 'easy-elements' ),
                    'type' => \Elementor\Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .swiper-pagination .swiper-pagination-bullet.swiper-pagination-bullet-active' => 'color: {{VALUE}}; opacity: 1;',
                    ],
                    'condition' => [
                    'number_mode_enable' => 'yes'
                    ],
                ]
            ); 

            $this->add_group_control(
                \Elementor\Group_Control_Typography::get_type(),
                [
                    'name' => 'number_typography',
                    'selector' => '{{WRAPPER}} .eel-pagination-number-yes.swiper-pagination span',
                    'condition' => [
                        'number_mode_enable' => 'yes'
                    ],
                ]
            );

            $this->add_responsive_control(
                'pagination_alignment',
                [
                    'label' => esc_html__( 'Pagination Alignment', 'easy-elements' ),
                    'type' => \Elementor\Controls_Manager::CHOOSE,
                    'options' => [
                        'flex-start' => [
                            'title' => esc_html__( 'Left', 'easy-elements' ),
                            'icon' => 'eicon-h-align-left',
                        ],
                        'center' => [
                            'title' => esc_html__( 'Center', 'easy-elements' ),
                            'icon' => 'eicon-h-align-center',
                        ],
                        'flex-end' => [
                            'title' => esc_html__( 'Right', 'easy-elements' ),
                            'icon' => 'eicon-h-align-right',
                        ],
                    ],
                    'default' => 'center',
                    'selectors' => [
                        '{{WRAPPER}} .eel-pagination-number-yes.swiper-pagination, {{WRAPPER}} .swiper-pagination' => 'justify-content: {{VALUE}};',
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
                            'min' => -500,
                            'max' => 1000,
                            'step' => 1,
                        ],
                        '%' => [
                            'min' => -200,
                            'max' => 200,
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
            $this->add_responsive_control(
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

            $this->add_responsive_control(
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


            $this->add_responsive_control(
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

            $this->add_responsive_control(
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

            $this->add_responsive_control(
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
                    'separator' => 'before',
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
                                '{{WRAPPER}} .swiper-prev svg, {{WRAPPER}} .swiper-prev svg path' => 'fill: {{VALUE}}',                   
                                '{{WRAPPER}} .swiper-next' => 'color: {{VALUE}}',                   
                                '{{WRAPPER}} .swiper-next svg, {{WRAPPER}} .swiper-next svg path' => 'fill: {{VALUE}}', 
                                '{{WRAPPER}} .swiper-button-next:after, {{WRAPPER}} .swiper-button-prev:after' => 'color: {{VALUE}}',                  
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
                                '{{WRAPPER}} .swiper-prev' => 'background-color: {{VALUE}} !important; border-color: {{VALUE}};',
                                '{{WRAPPER}} .swiper-next' => 'background-color: {{VALUE}} !important; border-color: {{VALUE}};',            
                            ],
                            'condition' => [ 'navigation' => 'yes' ],
                        ]
                    );
                    $this->add_responsive_control(
                        'arrow_size',
                        [
                            'label' => esc_html__('Icon Size', 'easy-elements'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'size_units' => [ 'px', '%' ],
                            'selectors' => [
                                '{{WRAPPER}} .swiper-button-prev, {{WRAPPER}} .swiper-button-next' => 'font-size: {{SIZE}}{{UNIT}};',
                                '{{WRAPPER}} .swiper-button-prev:after, {{WRAPPER}} .swiper-button-next:after' => 'font-size: {{SIZE}}{{UNIT}};',
                            ],
                            'condition' => [
                                'navigation' => 'yes',
                            ],
                        ]
                    );
                    $this->add_responsive_control(
                        'arrow_border_radius',
                        [
                            'label' => esc_html__('Border Radius', 'easy-elements'),
                            'type' => \Elementor\Controls_Manager::DIMENSIONS,
                            'size_units' => [ 'px', '%' ],
                            'selectors' => [
                                '{{WRAPPER}} .swiper-button-prev' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                                '{{WRAPPER}} .swiper-button-next' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                                '{{WRAPPER}} .swiper-button-prev' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
                                '{{WRAPPER}} .swiper-button-next' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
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
                                'px' => [ 'min' => -500, 'max' => 500, 'step' => 1 ],
                                '%' => [ 'min' => -200, 'max' => 200 ],
                            ],
                            'selectors' => [
                                '{{WRAPPER}} .swiper-button-prev' => 'left: {{SIZE}}{{UNIT}};',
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
                                'px' => [ 'min' => -500, 'max' => 500, 'step' => 1 ],
                                '%' => [ 'min' => -200, 'max' => 200 ],
                            ],
                            'selectors' => [
                                '{{WRAPPER}} .swiper-button-next' => 'right: {{SIZE}}{{UNIT}};',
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
                                'px' => [ 'min' => -500, 'max' => 500, 'step' => 1 ],
                                '%' => [ 'min' => -200, 'max' => 200 ],
                            ],
                            'selectors' => [
                                '{{WRAPPER}} .swiper-button-prev, {{WRAPPER}} .swiper-button-next' => 'top: {{SIZE}}{{UNIT}}; transform: translateY({{SIZE}}{{UNIT}});',
                            ],
                            'condition' => [
                                'navigation' => 'yes',
                            ],
                        ]
                    );
                    $this->add_group_control(
                        \Elementor\Group_Control_Border::get_type(),
                        [
                            'name' => 'navigation_border',
                            'selector' => '{{WRAPPER}} .swiper-button-prev, {{WRAPPER}} .swiper-button-next',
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
                                '{{WRAPPER}} .swiper-prev:hover svg, {{WRAPPER}} .swiper-prev:hover svg path' => 'fill: {{VALUE}}',                 
                                '{{WRAPPER}} .swiper-next:hover svg, {{WRAPPER}} .swiper-next:hover svg path' => 'fill: {{VALUE}}',                     
                                '{{WRAPPER}} .swiper-next:hover' => 'color: {{VALUE}}',    
                                '{{WRAPPER}} .swiper-button-next:hover:after, {{WRAPPER}} .swiper-button-prev:hover:after' => 'color: {{VALUE}}',                 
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
                                '{{WRAPPER}} .swiper-prev:hover' => 'background: {{VALUE}} !important; border-color: {{VALUE}};',
                                '{{WRAPPER}} .swiper-next:hover' => 'background: {{VALUE}} !important; border-color: {{VALUE}};',        
                            ],
                            'condition' => [ 'navigation' => 'yes' ],
                        ]
                    );
                    $this->add_control(
                        'navigation_hover_border_color',
                        [
                            'label' => esc_html__( 'Hover Border Color', 'easy-elements' ),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .swiper-button-prev:hover' => 'border-color: {{VALUE}};',
                                '{{WRAPPER}} .swiper-button-next:hover' => 'border-color: {{VALUE}};',        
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
                    'separator' => 'after',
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
        
        // TAB STYLE 
        $this->start_controls_section(
            'section_item_per',
            [
                'label' => esc_html__( 'Team Item', 'easy-elements' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
         );
            $this->add_group_control(
                \Elementor\Group_Control_Background::get_type(),
                [
                    'name'     => 'team_wrap_background',
                    'label'    => __( 'Background', 'easy-elements' ),
                    'types'    => [ 'classic', 'gradient' ],
                    'selector' => '{{WRAPPER}} .eel-team-slider .ee--team-img',
                ]
            );
            $this->add_responsive_control(
                'item_padding',
                [
                    'label' => esc_html__( 'Padding', 'easy-elements' ),
                    'type' => \Elementor\Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', '%' ],
                    'selectors' => [
                        '{{WRAPPER}} .eel-team-slider .ee--team-img' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );
            $this->add_responsive_control(
                'item_bdr_radius',
                [
                    'label' => esc_html__( 'Border Radius', 'easy-elements' ),
                    'type' => \Elementor\Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', '%' ],
                    'selectors' => [
                        '{{WRAPPER}} .eel-team-slider .ee--team-img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );
            $this->add_group_control(
                \Elementor\Group_Control_Border::get_type(),
                [
                    'name'     => 'team_border',
                    'selector' => '{{WRAPPER}} .eel-team-slider .ee--team-img',
                ]
            );
            $this->add_control(
                'team_hover_border_color',
                [
                    'label' => esc_html__( 'Item Hover Border Color', 'easy-elements' ),
                    'type' => \Elementor\Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .eel-team-slider .ee--team-img:hover' => 'border-color: {{VALUE}}',
                    ],
                ]
            );
            $this->add_group_control(
                \Elementor\Group_Control_Border::get_type(),
                [
                    'name' => 'social_icon_border',
                    'label' => esc_html__( 'Border', 'easy-elements' ),
                    'selector' => '{{WRAPPER}} .eel-team-slider .ee--team-img',
                ]
            );

        $this->end_controls_section();

         // Image
        $this->start_controls_section(
            'section_image',
            [
                'label' => esc_html__( 'Image', 'easy-elements' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
         );
            $this->add_responsive_control(
                'image_width',
                [
                    'label' => esc_html__( 'Image Width', 'easy-elements' ),
                    'type' => \Elementor\Controls_Manager::SLIDER,
                    'size_units' => [ 'px', 'em', '%' ],
                    'range' => [
                        'px' => [
                            'max' => 500,
                        ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .eel-team-slider .ee--team-img .eel-team-img-box' => 'max-width: {{SIZE}}{{UNIT}};',
                    ],
                ]
            );
            $this->add_responsive_control(
                'image_height',
                [
                    'label' => esc_html__( 'Image Height', 'easy-elements' ),
                    'type' => \Elementor\Controls_Manager::SLIDER,
                    'size_units' => [ 'px', 'em', '%' ],
                    'range' => [
                        'px' => [
                            'max' => 500,
                        ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .eel-team-slider .ee--team-img .eel-team-img-box img' => 'height: {{SIZE}}{{UNIT}};',
                    ],
                ]
            );
            $this->add_responsive_control(
                'image_padding',
                [
                    'label' => esc_html__( 'Padding', 'easy-elements' ),
                    'type' => \Elementor\Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', 'em', '%' ],
                    'selectors' => [
                        '{{WRAPPER}} .eel-team-slider .ee--team-img .eel-team-img-area' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );
            $this->add_control(
                'item_image_radius',
                [
                    'label' => esc_html__( 'Image Border Radius', 'easy-elements' ),
                    'type' => \Elementor\Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', '%' ],
                    'selectors' => [
                        '{{WRAPPER}} .eel-team-slider .ee--team-img .eel-team-img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );
            $this->add_control(
                'image_below_bg',
                [
                    'label' => esc_html__( 'Below Background Color', 'easy-elements' ),
                    'type' => \Elementor\Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .eel-team-slider .ee--team-img .eel-team-img-area .eel-image-below-bg' => 'background-color: {{VALUE}}',
                    ],
                ]
            );
            $this->add_responsive_control(
                'image_below_height',
                [
                    'label' => esc_html__( 'Image BG Height', 'easy-elements' ),
                    'type' => \Elementor\Controls_Manager::SLIDER,
                    'size_units' => ['%' ],
                    'selectors' => [
                        '{{WRAPPER}} .eel-team-slider .ee--team-img .eel-team-img-area .eel-image-below-bg' => 'height: {{SIZE}}{{UNIT}};',
                    ],
                ]
            );
            $this->add_responsive_control(
                'image_below_border_radius',
                [
                    'label' => esc_html__( 'Below BG Border Radius', 'easy-elements' ),
                    'type' => \Elementor\Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', '%' ],
                    'selectors' => [
                        '{{WRAPPER}} .eel-team-slider .ee--team-img .eel-team-img-area .eel-image-below-bg' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );

        $this->end_controls_section();

        // Name & Designation Area
        $this->start_controls_section(
            'section_item',
            [
                'label' => esc_html__( 'Name & Designation Area', 'easy-elements' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
         );

            $this->add_control(
                '_bg_color',
                [
                    'label' => esc_html__( 'Background Color', 'easy-elements' ),
                    'type' => \Elementor\Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .eel-team-slider .ee--team-img .eel-name-deg-wrap' => 'background-color: {{VALUE}}',
                    ],
                    'condition' => [
                        'team_skin!' => ['skin2']
                    ],
                ]
            );

            $this->add_responsive_control(
                'content_name_padding',
                [
                    'label' => esc_html__('Padding', 'easy-elements'),
                    'type' => Controls_Manager::DIMENSIONS,
                    'size_units' => ['px'],
                    'selectors' => [
                        '{{WRAPPER}} .eel-team-slider .ee--team-img .eel-name-deg-wrap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );
            $this->add_responsive_control(
                'content_name_margin',
                [
                    'label' => esc_html__('Margin', 'easy-elements'),
                    'type' => Controls_Manager::DIMENSIONS,
                    'size_units' => ['px'],
                    'selectors' => [
                        '{{WRAPPER}} .eel-team-slider .ee--team-img .eel-name-deg-wrap' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );
            $this->add_responsive_control(
                '_bdr_radius',
                [
                    'label' => esc_html__( 'Border Radius', 'easy-elements' ),
                    'type' => \Elementor\Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', '%' ],
                    'selectors' => [
                        '{{WRAPPER}} .eel-team-slider .ee--team-img .eel-name-deg-wrap' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                    'condition' => [
                        'team_skin!' => ['skin2']
                    ],
                ]
            );
            $this->add_responsive_control(
                'team_content_alignment',
                [
                    'label' => esc_html__( 'Alignment', 'easy-elements' ),
                    'type' => \Elementor\Controls_Manager::CHOOSE,
                    'options' => [
                        'left' => [
                            'title' => esc_html__( 'Left', 'easy-elements' ),
                            'icon'  => 'eicon-text-align-left',
                        ],
                        'center' => [
                            'title' => esc_html__( 'Center', 'easy-elements' ),
                            'icon'  => 'eicon-text-align-center',
                        ],
                        'right' => [
                            'title' => esc_html__( 'Right', 'easy-elements' ),
                            'icon'  => 'eicon-text-align-right',
                        ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .eel-team-slider .ee--team-img .eel-name-deg-wrap' => 'text-align: {{VALUE}};',
                    ],
                ]
            );

        $this->end_controls_section();

        // Name 
        $this->start_controls_section(
            'section_name',
            [
                'label' => esc_html__( 'Name', 'easy-elements' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
         );

            $this->add_control(
                'name_color',
                [
                    'label' => esc_html__( 'Color', 'easy-elements' ),
                    'type' => Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .eel-name, {{WRAPPER}} .eel-name a' => 'color: {{VALUE}} !important;',
                    ],
                ]
            );

            $this->add_group_control(
                \Elementor\Group_Control_Typography::get_type(),
                [
                    'name' => 'name_typography',
                    'label' => esc_html__( 'Typography', 'easy-elements' ),
                    'selector' => '{{WRAPPER}} .eel-name',
                ]
            );
            $this->add_responsive_control(
                'name_margin',
                [
                    'label' => esc_html__('Margin', 'easy-elements'),
                    'type' => Controls_Manager::DIMENSIONS,
                    'size_units' => ['px'],
                    'selectors' => [
                        '{{WRAPPER}} .eel-team-slider .ee--team-img .eel-name-deg-wrap .eel-name' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );

        $this->end_controls_section();

        // Designation
        $this->start_controls_section(
            'section_designation',
            [
                'label' => esc_html__( 'Designation', 'easy-elements' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
         );

            $this->add_control(
                'designation_color',
                [
                    'label' => esc_html__( 'Color', 'easy-elements' ),
                    'type' => Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .eel-designation' => 'color: {{VALUE}};',
                    ],
                ]
            );

            $this->add_group_control(
                \Elementor\Group_Control_Typography::get_type(),
                [
                    'name' => 'designation_typography',
                    'label' => esc_html__( 'Typography', 'easy-elements' ),
                    'selector' => '{{WRAPPER}} .eel-designation',
                ]
            );

        $this->end_controls_section();

$this->start_controls_section(
    'section_description',
    [
        'label' => esc_html__( 'Description', 'easy-elements' ),
        'tab'   => Controls_Manager::TAB_STYLE,
    ]
);


$this->start_controls_tabs( 'description_colors' );

// Normal Tab
$this->start_controls_tab(
    'description_colors_normal',
    [
        'label' => esc_html__( 'Normal', 'easy-elements' ),
    ]
);

$this->add_control(
    'description_color',
    [
        'label' => esc_html__( 'Color', 'easy-elements' ),
        'type' => Controls_Manager::COLOR,
        'selectors' => [
            '{{WRAPPER}} .eel-image-content .eel-description' => 'color: {{VALUE}};',
        ],
    ]
);

$this->add_group_control(
    \Elementor\Group_Control_Background::get_type(),
    [
        'name' => 'description_background',
        'label' => esc_html__( 'Background Color', 'easy-elements' ),
        'types' => [ 'classic', 'gradient' ],
        'selector' => '{{WRAPPER}} .eel-image-content',
    ]
);

$this->end_controls_tab();

// Hover Tab
$this->start_controls_tab(
    'description_colors_hover',
    [
        'label' => esc_html__( 'Hover', 'easy-elements' ),
    ]
);

$this->add_control(
    'description_color_hover',
    [
        'label' => esc_html__( 'Color', 'easy-elements' ),
        'type' => Controls_Manager::COLOR,
        'selectors' => [
            '{{WRAPPER}} .eel-image-content:hover .eel-description' => 'color: {{VALUE}};',
        ],
    ]
);

$this->add_group_control(
    \Elementor\Group_Control_Background::get_type(),
    [
        'name' => 'description_background_hover',
        'label' => esc_html__( 'Background Color', 'easy-elements' ),
        'types' => [ 'classic', 'gradient' ],
        'selector' => '{{WRAPPER}} .eel-image-content:hover:before',
    ]
);

$this->add_control(
    'description_background_hover_opacity',
    [
        'label' => esc_html__( 'Opacity', 'easy-elements' ),
        'type' => \Elementor\Controls_Manager::SLIDER,
        'range' => [
            '' => [
                'min' => 0,
                'max' => 1,
                'step' => 0.1,
            ],
        ],
        'default' => [
            'size' => 0.5,
        ],
        'selectors' => [
            '{{WRAPPER}} .eel-image-content:hover::before' => 'opacity: {{SIZE}};',
        ],
    ]
);


$this->end_controls_tab();

$this->end_controls_tabs();

// Typography control (applies to both normal and hover states)
$this->add_group_control(
    \Elementor\Group_Control_Typography::get_type(),
    [
        'name' => 'description_typography',
        'label' => esc_html__( 'Typography', 'easy-elements' ),
        'selector' => '{{WRAPPER}} .eel-image-content .eel-description',
    ]
);

$this->add_control(
    'description_hover_transition',
    [
        'label' => esc_html__( 'Transition Duration', 'easy-elements' ),
        'type' => Controls_Manager::SLIDER,
        'size_units' => [ 's', 'ms' ],
        'range' => [
            's' => [
                'min' => 0,
                'max' => 3,
                'step' => 0.1,
            ],
            'ms' => [
                'min' => 0,
                'max' => 3000,
                'step' => 100,
            ],
        ],
        'default' => [
            'unit' => 's',
            'size' => 0.3,
        ],
        'selectors' => [
            '{{WRAPPER}} .eel-image-content' => 'transition-duration: {{SIZE}}{{UNIT}};',
        ],
    ]
);
$this->add_control(
    'image_descripiton_overlay_note',
    [
        'type' => \Elementor\Controls_Manager::RAW_HTML,
        'raw' => '<div class="eel-popup-note">' . esc_html__('Note: This style only workable when description added for style 4.', 'easy-elements') . '</div>',
        'separator' => 'before',
    ]
);

$this->end_controls_section();



        
        // Social Share
        $this->start_controls_section(
            'section_socials',
            [
                'label' => esc_html__( 'Social Share', 'easy-elements' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
         );
            $this->add_group_control(
                \Elementor\Group_Control_Typography::get_type(),
                [
                    'name' => 'social_share_icon_typography',
                    'label' => esc_html__( 'Typography', 'easy-elements' ),
                    'selector' => '{{WRAPPER}} .eel-team-social-link',
                ]
            );
            $this->add_control(
                'social_share_color',
                [
                    'label' => esc_html__( 'Color', 'easy-elements' ),
                    'type' => Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .eel-team-social-link' => 'color: {{VALUE}};',
                    ],
                ]
            );

            $this->add_control(
                'social_share_bgcolor',
                [
                    'label' => esc_html__( 'Background Color', 'easy-elements' ),
                    'type' => Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .eel-team-social-link' => 'background-color: {{VALUE}};',                    
                    ],
                ]
            );
            $this->add_control(
                'social_share_hover_color',
                [
                    'label' => esc_html__( 'Hover Color', 'easy-elements' ),
                    'type' => Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .eel-team-social-link' => 'color: {{VALUE}};',
                    ],
                ]
            );
            $this->add_control(
                'social_share_hover_bg',
                [
                    'label' => esc_html__( 'Hover Background', 'easy-elements' ),
                    'type' => Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .eel-team-social-link:hover' => 'background: {{VALUE}};',
                    ],
                ]
            );
            $this->add_responsive_control(
                'social_share_icon_gap',
                [
                    'label' => esc_html__( 'Icon Gap', 'easy-elements' ),
                    'type' => \Elementor\Controls_Manager::SLIDER,
                    'size_units' => [ 'px', 'em'],
                    'selectors' => [
                        '{{WRAPPER}} .eel-team-slider-social' => 'gap: {{SIZE}}{{UNIT}};',
                    ],
                ]
            );
            $this->add_responsive_control(
                'social_share_icon_width',
                [
                    'label' => esc_html__( 'Button Size', 'easy-elements' ),
                    'type' => \Elementor\Controls_Manager::SLIDER,
                    'size_units' => [ 'px', 'em'],
                    'selectors' => [
                        '{{WRAPPER}} .eel-team-slider-social .eel-team-social-link' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
                    ],
                ]
            );
            $this->add_responsive_control(
                'social_share_border_radius',
                [
                    'label' => esc_html__( 'Border Radius', 'easy-elements' ),
                    'type' => Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', '%' ],
                    'selectors' => [
                        '{{WRAPPER}} .eel-team-social-link' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );
            $this->add_responsive_control(
                'social_share_item_padding',
                [
                    'label' => esc_html__( 'Area Padding', 'easy-elements' ),
                    'type' => Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', '%' ],
                    'selectors' => [
                        '{{WRAPPER}} .eel-team-slider-social' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );
            $this->add_group_control(
                \Elementor\Group_Control_Border::get_type(),
                [
                    'name' => 'social_item_border',
                    'selector' => '{{WRAPPER}} .eel-team-slider .eel-team-slider-social.default',
                    'description' => 'When social icon position is default then working it',
                    'condition' => [
                        'social_icon_position' => 'default',
                    ]
                ]
            );
            $this->add_control(
                'social_item_border_note',
                [
                    'type' => \Elementor\Controls_Manager::RAW_HTML,
                    'raw' => '<strong>Note:</strong>Social Area Border',
                    'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
                    'condition' => [
                        'social_icon_position' => 'default',
                    ]
                ]
            );
             $this->add_responsive_control(
                'team_social_icon_alignment',
                [
                    'label' => esc_html__( 'Alignment', 'easy-elements' ),
                    'type' => \Elementor\Controls_Manager::CHOOSE,
                    'options' => [
                        'flex-start' => [
                            'title' => esc_html__( 'Left', 'easy-elements' ),
                            'icon'  => 'eicon-justify-start-h',
                        ],
                        'center' => [
                            'title' => esc_html__( 'Center', 'easy-elements' ),
                            'icon'  => 'eicon-justify-center-h',
                        ],
                        'right' => [
                            'title' => esc_html__( 'Right', 'easy-elements' ),
                            'icon'  => 'eicon-justify-end-h',
                        ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .eel-team-slider .ee--team-img .eel-team-slider-social' => 'justify-content: {{VALUE}};',
                    ],
                ]
            );
        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $team_skin = $settings['team_skin'];

        if ( empty( $settings['easy_team_list'] ) ) {
            return;
        }
        include plugin_dir_path( __FILE__ ) . 'slider.php';
        
        ?>
        
        <div class="eel-team-slider-area">
            <div id="<?php echo esc_attr($unique_id); ?>" class="eel-team-wraps eel-team-slider swiper eel-all-slider <?php echo esc_attr( $team_skin ); ?> <?php echo esc_attr( $settings['team_content_part_position'].' '.$settings['up_down_item_style'] ); ?>" <?php echo $slider_data_attributes; ?>>
                <div class="swiper-wrapper">
                    <?php foreach ( $settings['easy_team_list'] as $item ) :
                        $image_id = $item['image']['id'] ?? '';
                        $image_size = $settings['image_size'] ?? 'full';
                        if ( $image_id ) {
                            $image_data = wp_get_attachment_image_src( $image_id, $image_size );
                            $alt = get_post_meta( $image_id, '_wp_attachment_image_alt', true );
                            $title = get_the_title( $image_id );
                        } else {
                            $fallback_url = Utils::get_placeholder_image_src();
                            $image_data = [ $fallback_url, 600, 400 ];
                            $alt = esc_attr__( 'Sample Image', 'easy-elements' );
                            $title = esc_attr__( 'Sample Image', 'easy-elements' );
                        }

                        $link     = ! empty( $item['link']['url'] ) ? $item['link']['url'] : '';
                        $target   = ! empty( $item['link']['is_external'] ) ? ' target="_blank"' : '';
                        $nofollow = ! empty( $item['link']['nofollow'] ) ? ' rel="nofollow"' : '';
                        $title_tag = isset( $settings['title_tag'] ) ? $settings['title_tag'] : 'h4';
                        $description = $item['description'] ?? '';
                        $fetchpriority = $settings['fetchpriority'] ?? '';
                        ?>
                        <div class="swiper-slide">
                            <?php 
                            if($team_skin):
                                include plugin_dir_path(__FILE__) . 'skins/' . $team_skin . '.php';
                            endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>  
           </div>
            <?php
                $settings = $this->get_settings_for_display();
                $arrow_custom_icon = (!empty($settings['arrow_prev_icon']['value'])) ? 'easy--custom-navigation-icon' : '' ;
                echo '<div class="swiper-navigation ' . esc_attr( $arrow_custom_icon ) . '">';
                    if ( 'yes' === $settings['ee_customicon_'] ) {
                        if ( ! empty( $settings['arrow_prev_icon']['value'] ) ) {
                            echo '<div class="swiper-button-prev swiper-prev">';
                            \Elementor\Icons_Manager::render_icon( $settings['arrow_prev_icon'], [ 'aria-hidden' => 'true' ] );
                            echo '</div>';
                        }

                        if ( ! empty( $settings['arrow_next_icon']['value'] ) ) {
                            echo '<div class="swiper-button-next swiper-next">';
                            \Elementor\Icons_Manager::render_icon( $settings['arrow_next_icon'], [ 'aria-hidden' => 'true' ] );
                            echo '</div>';
                        }
                    } else {
                        if ( $data_navigation === 'true' ) :
                            echo '<div class="swiper-button-prev swiper-prev"></div>';
                            echo '<div class="swiper-button-next swiper-next"></div>';
                        endif;
                    }
                echo '</div>';
            ?>
            <?php if ( $settings['pagination'] !== 'none' ) : ?>
                <div class="swiper-pagination eel-pagination-number-<?php echo esc_attr( $settings['number_mode_enable'] ); ?>"></div>
            <?php endif; ?>
        </div>
        <?php
    }
} 