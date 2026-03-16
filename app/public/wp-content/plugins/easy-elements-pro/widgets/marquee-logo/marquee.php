<?php
namespace EasyElements_Elementor\Pro\Widgets;
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

defined( 'ABSPATH' ) || die();
class Easyel_Marquee_Logo__Widget extends \Elementor\Widget_Base {


    public function get_name() {
        return 'eel-marquee';
    }

    public function get_title() {
        return esc_html__( 'Marquee Logo', 'easy-elements-pro' );
    }

    public function get_icon() {
        return 'easyicon easyelIcon-marquee-logo';
    }

    public function get_categories() {
        return [ 'easyelements_category_pro' ];
    }

    public function get_keywords() {
        return [ 'marquee', 'logo', 'brand', 'partner', 'image' ];
    }

    public function get_style_depends() {
        return [
            'eel-marquee',
        ];
    }

    protected function register_controls() {
        $logo_repeater = new \Elementor\Repeater();           
        
        $logo_repeater->add_control(
            'content_type',
            [
                'label' => esc_html__('Image Type', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'image' => [
                        'title' => esc_html__('Logo', 'easy-elements-pro'),
                        'icon' => 'eicon-image-bold',
                    ],
                    'icon' => [
                        'title' => esc_html__('Icon', 'easy-elements-pro'),
                        'icon' => 'eicon-icon-box',
                    ],
                ],
                'default' => 'image',
                'toggle' => true,
            ]
        );

        $logo_repeater->add_control(
            'image',
            [
                'label' => esc_html__('Image', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'content_type' => 'image',
                ],
            ]
        );

        $logo_repeater->add_control(
            'title_icon',
            [
                'label' => esc_html__('Icon', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value' => '',
                    'library' => 'solid',
                ],
                'condition' => [
                    'content_type' => 'icon',
                ],
            ]
        ); 

        $logo_repeater->add_control(
            'title_text',
            [
                'label' => esc_html__('Title', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'placeholder' => esc_html__('Enter title...', 'easy-elements-pro'),
            ]
        );           
        
        $logo_repeater->add_control(
            'link',
            [
                'label' => esc_html__('Link', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => 'https://example.com',
                'description' => esc_html__('You can add a page link here, such as the logo page.', 'easy-elements-pro'),
            ]
        );

        $row_repeater = new \Elementor\Repeater();
        $row_repeater->add_control(
            'logos',
            [
                'label' => esc_html__('Images', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $logo_repeater->get_controls(),
                'title_field' => '{{{ title_text }}}',
                'default' => array_fill(0, 4, [
                    'image' => ['url' => \Elementor\Utils::get_placeholder_image_src()],
                    'link' => [],
                ]),
            ]
        );

        $this->start_controls_section(
            '_section_marquee',
            [
                'label' => esc_html__( 'Marquee Settings', 'easy-elements-pro' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'rows',
            [
                'label' => esc_html__('Rows', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $row_repeater->get_controls(),
                'title_field' => esc_html__('Row', 'easy-elements-pro'),
                'default' => array_fill(0, 2, [
                    'logos' => array_fill(0, 2, [
                        'image' => ['url' => \Elementor\Utils::get_placeholder_image_src()],
                        'link' => [],
                    ]),
                ]),
            ]
        );

        $this->add_responsive_control(
            'marquee_align',
            [
                'label' => esc_html__( 'Alignment', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'row' => [
                        'title' => esc_html__( 'Left', 'easy-elements-pro' ),
                        'icon'  => 'eicon-h-align-left',
                    ],
                    'row-reverse' => [
                        'title' => esc_html__( 'Right', 'easy-elements-pro' ),
                        'icon'  => 'eicon-h-align-right',
                    ],
                    'column' => [
                        'title' => esc_html__( 'Top', 'easy-elements-pro' ),
                        'icon'  => 'eicon-v-align-top',
                    ],
                    'column-reverse' => [
                        'title' => esc_html__( 'Bottom', 'easy-elements-pro' ),
                        'icon'  => 'eicon-v-align-bottom',
                    ],
                ],
                'default' => 'row',
                'toggle' => true,
                'selectors' => [
                    '{{WRAPPER}} .eel-marquee-title' => 'flex-direction: {{VALUE}};',
                ],
            ]
        );


        $this->add_group_control(
            \Elementor\Group_Control_Image_Size::get_type(),
            [
                'name' => 'image',
                'exclude' => ['custom'],
                'default' => 'full',
            ]
        );

        $this->add_control(
            'pause_on_hover',
            [
                'label' => esc_html__( 'Pause on Hover', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'easy-elements-pro' ),
                'label_off' => esc_html__( 'No', 'easy-elements-pro' ),
                'return_value' => 'yes',
                'default' => 'no',
                'description' => esc_html__( 'Add class to pause marquee animation on hover.', 'easy-elements-pro' ),
            ]
        );

        $this->add_control(
            'marquee_duration',
            [
                'label' => esc_html__('Animation Duration (seconds)', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => -100,
                'max' => 100,
                'step' => 1,
                'description' => esc_html__('How many seconds for one full marquee loop.', 'easy-elements-pro'),
            ]
        );

        $this->add_control(
            'marquee_direction',
            [
                'label' => esc_html__('Animation Direction', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'normal' => esc_html__('Normal (Right to Left)', 'easy-elements-pro'),
                    'reverse' => esc_html__('Reverse (Left to Right)', 'easy-elements-pro'),
                    'vertical' => esc_html__('Vertical (Bottom to Top)', 'easy-elements-pro'),
                    'vertical_reverse' => esc_html__('Vertical (Top to Bottom)', 'easy-elements-pro'),
                ],
                'default' => 'normal',
            ]
        );      

        $this->add_responsive_control(
            'control_height',
            [
                'label' => esc_html__( 'Height Control', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1000,
                    ],
                    '%' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .eel-marquee-container.vertical, {{WRAPPER}} .eel-marquee-container.vertical_reverse' => 'height: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'marquee_direction' => ['vertical', 'vertical_reverse'],
                ],
            ]
        ); 

        $this->add_control(
          'enable_marquee_opacity',[
            'label' => esc_html__('Enable Opacity', 'easy-elements-pro'),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'no',
            'return_value' => 'marquee_opacity',
            'separator' => 'before',
            'description' => esc_html__('Enable opacity animation.', 'easy-elements-pro'),
          ]  
        );
        $this->add_control(
            'marquee_opacity',
            [
                'label' => esc_html__('Opacity', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 0,
                'max' => 1,
                'step' => 0.1,
                'default' => 1,
                'condition' => [
                    'enable_marquee_opacity' => 'marquee_opacity',
                ],
                'selectors' => [
                    '{{WRAPPER}} .marquee_opacity' => 'opacity: {{VALUE}};',
                ],
            ]
        );


        $this->end_controls_section();

        // Logo Style Section
        $this->start_controls_section(
            'section_logo_style',
            [
                'label' => esc_html__('Box', 'easy-elements-pro'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        // Background: classic or gradient
        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'logo_bg',
                'label' => esc_html__('Background', 'easy-elements-pro'),
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .eel-marquee-logo',
                'fields_options' => [
                    'background' => [
                        'default' => 'classic',
                    ],
                    'color' => [
                        'default' => '#f3f8f6',
                    ],
                ],
            ]
        );

        $this->add_responsive_control(
            'logo_border_radius',
            [
                'label' => esc_html__('Border Radius', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .eel-marquee-logo' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'logo_margin',
            [
                'label' => esc_html__('Margin', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .eel-marquee-logo' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'logo_padding',
            [
                'label' => esc_html__('Padding', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .eel-marquee-logo' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Border control
        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'logo_border',
                'label' => esc_html__('Border', 'easy-elements-pro'),
                'selector' => '{{WRAPPER}} .eel-marquee-logo',
            ]
        );

        // Box Shadow control
        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'logo_box_shadow',
                'label' => esc_html__('Box Shadow', 'easy-elements-pro'),
                'selector' => '{{WRAPPER}} .eel-marquee-logo',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Css_Filter::get_type(),
            [
                'name'     => 'css_filters',
                'selector' => '{{WRAPPER}} .eel-marquee-logo img',
            ]
        );

        $this->add_responsive_control(
            'logo_box_width',
            [
                'label' => esc_html__( 'Box Size Width/Height', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 50,
                        'max' => 1000,
                    ],
                    '%' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .eel-marquee-logo' => 'min-width: {{SIZE}}{{UNIT}}; min-height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );  
        
        $this->add_responsive_control(
            '_box__width',
            [
                'label' => esc_html__( 'Box Width Only', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 50,
                        'max' => 1000,
                    ],
                    '%' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .eel-marquee-logo' => 'width: {{SIZE}}{{UNIT}}; min-width: auto;',
                ],
            ]
        ); 
        
        $this->add_responsive_control(
            '_box__height',
            [
                'label' => esc_html__( 'Box Height Only', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 50,
                        'max' => 1000,
                    ],
                    '%' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .eel-marquee-logo' => 'height: {{SIZE}}{{UNIT}}; min-height: auto;',
                ],
            ]
        );    

        $this->end_controls_section(); 

        $this->start_controls_section(
            'section_img_style',
            [
                'label' => esc_html__('Image / Icon', 'easy-elements-pro'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'logo_min_height',
            [
                'label' => esc_html__( 'Image Height', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 40,
                        'max' => 1000,
                    ],
                    '%' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .eel-marquee-logo img' => 'height: {{SIZE}}{{UNIT}}; max-height: 100%;',
                ],
            ]
        ); 

        $this->add_responsive_control(
            'img_border_radius',
            [
                'label' => esc_html__('Border Radius', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .eel-marquee-logo img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'icon_title',
            [
                'label' => esc_html__( 'Icon Style', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'after',
            ]
        );

        $this->add_control(
            'title_icon_color',
            [
                'label' => esc_html__('Icon Color', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .eel-marquee-title .eel-m-title-icon' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .eel-marquee-title .eel-m-title-icon svg' => 'fill: {{VALUE}};',
                    '{{WRAPPER}} .eel-marquee-title .eel-m-title-icon svg path' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'title_icon_bg_color',
            [
                'label' => esc_html__('Icon Bg Color', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .eel-marquee-title .eel-m-title-icon' => 'background: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'title_icon_size',
            [
                'label' => esc_html__('Icon Size', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .eel-marquee-title .eel-m-title-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .eel-marquee-title .eel-m-title-icon svg path' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icons_margin',
            [
                'label' => esc_html__('Margin', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .eel-m-title-icon, {{WRAPPER}} .eel-title-image' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section(); 

        $this->start_controls_section(
            'section_title_marquee',
            [
                'label' => esc_html__('Title', 'easy-elements-pro'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => esc_html__('Color', 'easy-elements-pro'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .eel-marquee-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'selector' => '{{WRAPPER}} .eel-marquee-title',
			]
		);
        
        $this->add_group_control(
            \Elementor\Group_Control_Text_Stroke::get_type(),
            [
                'name' => 'text_stroke',
                'selector' => '{{WRAPPER}} .eel-marquee-title',
            ]
        );               

        $this->end_controls_section(); 
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $marquee_opacity = $settings['enable_marquee_opacity'] ?? 'marquee-opacity';
        if (empty($settings['rows'])) {
            return;
        }
        $duration = !empty($settings['marquee_duration']) ? floatval($settings['marquee_duration']) : 40;
        $marquee_direction = ($settings['marquee_direction'] == 'reverse') ? 'reverse-item' : '';
        $pause_class = ( $settings['pause_on_hover'] === 'yes' ) ? ' pause-on-hover' : '';
        $direction_class = ( $settings['marquee_direction'] === 'vertical' ) ? ' vertical' : '';
        $direction = $settings['marquee_direction'];
        $direction_class = '';
        if ( $direction === 'reverse' ) {
            $direction_class = ' reverse-item';
        } 
        elseif ( $direction === 'vertical' ) {
            $direction_class = ' vertical';
        } 
        elseif ( $direction === 'vertical_reverse' ) {
            $direction_class = ' vertical_reverse';
        }

        ?>
        <div class="eel-marquee-container <?php echo esc_attr($direction_class ); ?> <?php echo esc_attr($marquee_direction)?> <?php echo esc_attr($marquee_opacity)?> <?php echo esc_attr( $pause_class ); ?>">
            <?php foreach ($settings['rows'] as $i => $row) :
                $direction_class = ($i % 2 === 1) ? ' reverse' : '';
            ?>
                <div class="eel-marquee-track<?php echo esc_attr($direction_class); ?>" style="animation-duration: <?php echo esc_attr($duration); ?>s;">
                    <?php if (!empty($row['logos'])) :
                        $repeat_count = 4; 
                        for ($r = 0; $r < $repeat_count; $r++) :
                            foreach ($row['logos'] as $item) :
                            $image_url = $item['image']['url'] ?? \Elementor\Utils::get_placeholder_image_src();
                            $link = $item['link']['url'] ?? '';
                            $target = !empty($item['link']['is_external']) ? ' target="_blank"' : '';
                            $nofollow = !empty($item['link']['nofollow']) ? ' rel="nofollow"' : '';
                            $title_text = $item['title_text'] ?? '';                              
                            $image_id  = $item['image']['id'] ?? '';
                            $image_url = $item['image']['url'] ?? \Elementor\Utils::get_placeholder_image_src();
                            $image_alt = '';
                            if ( $image_id ) {
                                $image_alt = get_post_meta( $image_id, '_wp_attachment_image_alt', true );
                                if ( empty($image_alt) ) {
                                    $image_alt = get_the_title( $image_id );
                                }
                            }
                            $content_type = $item['content_type'] ?? 'image';
                        ?>
                        <div class="eel-marquee-logo">
                            <?php if ($link) : ?>
                                <a href="<?php echo esc_url($link); ?>"<?php echo $target . $nofollow; ?>>
                            <?php endif; ?>

                            <?php if ( ! empty( $title_text ) ) : ?>
                                <h4 class="eel-marquee-title">
                                    <?php if ( $content_type === 'icon' && ! empty( $item['title_icon']['value'] ) ) : ?>
                                        <span class="eel-m-title-icon">
                                            <?php \Elementor\Icons_Manager::render_icon( $item['title_icon'], [ 'aria-hidden' => 'true' ] ); ?>
                                        </span>

                                    <?php elseif ( $content_type === 'image' && ! empty( $image_url ) ) : ?>
                                        <img class="eel-title-image" 
                                            src="<?php echo esc_url( $image_url ); ?>" 
                                            alt="<?php echo esc_attr( $image_alt ); ?>" 
                                            loading="lazy" />
                                    <?php endif; ?>

                                    <span class="eel-title-text"><?php echo esc_html( $title_text ); ?></span>
                                </h4>

                            <?php else : ?>
                                <?php if ( $content_type === 'icon' && ! empty( $item['title_icon']['value'] ) ) : ?>
                                    <span class="eel-m-title-icon">
                                        <?php \Elementor\Icons_Manager::render_icon( $item['title_icon'], [ 'aria-hidden' => 'true' ] ); ?>
                                    </span>
                                <?php elseif ( ! empty( $image_url ) ) : ?>
                                    <img src="<?php echo esc_url( $image_url ); ?>" 
                                        alt="<?php echo esc_attr( $image_alt ); ?>" 
                                        loading="lazy" />
                                <?php endif; ?>
                            <?php endif; ?>

                            <?php if ($link) : ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; endfor; endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        <?php
    }
}