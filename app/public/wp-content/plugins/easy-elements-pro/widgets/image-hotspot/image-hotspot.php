<?php
namespace EasyElements_Elementor\Pro\Widgets;
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class EasyEl_Advanced_Image_Hotspot_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'easyel-image-hotspot';
    }

    public function get_title() {
        return __( 'Image Hotspot', 'easy-elements-pro' );
    }

    public function get_icon() {
        return 'easyicon easyelIcon-marquee-logo';
    }

    public function get_categories() {
        return array( 'easyelements_category_pro' );
    }

    public function get_keywords() {
        return [ 'image', 'hotspot', 'marker', 'tooltip', 'image hotspot', 'image marker', 'image tooltip', 'map marker' ];
    }

    public function get_style_depends() {
        return [
            'easyel-image-hotspot',
        ];
    }

    public function get_script_depends() {
        return [
            'easyel-image-hotspot',
        ];
    }


    protected function _register_controls() {

        // Base image
        $this->start_controls_section(
            'section_image',
            array(
                'label' => __( 'Map Image', 'easy-elements-pro' ),
            )
        );

        $this->add_control(
            'base_image',
            array(
                'label'   => __( 'Image', 'easy-elements-pro' ),
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => array(
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Image_Size::get_type(),
            array(
                'name'    => 'base_image',
                'default' => 'full',
            )
        );

        $this->end_controls_section();

        // Hotspots
        $this->start_controls_section(
            'section_hotspots',
            array(
                'label' => __( 'Hotspots', 'easy-elements-pro' ),
            )
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'hotspot_label',
            array(
                'label'   => __( 'Label (for admin only)', 'easy-elements-pro' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Hotspot #1', 'easy-elements-pro' ),
            )
        );

        $repeater->add_control(
            'position_x',
            array(
                'label'      => __( 'Position X (%)', 'easy-elements-pro' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( '%' ),
                'range'      => array(
                    '%' => array(
                        'min' => 0,
                        'max' => 100,
                    ),
                ),
                'default'    => array(
                    'unit' => '%',
                    'size' => 50,
                ),
            )
        );

        $repeater->add_control(
            'position_y',
            array(
                'label'      => __( 'Position Y (%)', 'easy-elements-pro' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( '%' ),
                'range'      => array(
                    '%' => array(
                        'min' => 0,
                        'max' => 100,
                    ),
                ),
                'default'    => array(
                    'unit' => '%',
                    'size' => 50,
                ),
            )
        );

        $repeater->add_control(
            'trigger',
            array(
                'label'   => __( 'Trigger', 'easy-elements-pro' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => array(
                    'hover' => __( 'Hover', 'easy-elements-pro' ),
                    'click' => __( 'Click', 'easy-elements-pro' ),
                ),
                'default' => 'hover',
            )
        );

        $repeater->add_control(
            'tooltip_position',
            array(
                'label'   => __( 'Tooltip Position', 'easy-elements-pro' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => array(
                    'top'    => __( 'Top', 'easy-elements-pro' ),
                    'right'  => __( 'Right', 'easy-elements-pro' ),
                    'bottom' => __( 'Bottom', 'easy-elements-pro' ),
                    'left'   => __( 'Left', 'easy-elements-pro' ),
                ),
                'default' => 'top',
            )
        );

        $repeater->add_control(
            'tooltip_animation',
            array(
                'label'   => __( 'Tooltip Animation', 'easy-elements-pro' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => array(
                    'fade'  => __( 'Fade', 'easy-elements-pro' ),
                    'zoom'  => __( 'Zoom', 'easy-elements-pro' ),
                    'slide' => __( 'Slide', 'easy-elements-pro' ),
                    'bounce'=> __( 'Bounce', 'easy-elements-pro' ),
                ),
                'default' => 'zoom',
            )
        );

        $repeater->add_control(
            'hotspot_animation',
            array(
                'label'   => __( 'Hotspot Animation', 'easy-elements-pro' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => array(
                    'none'   => __( 'None', 'easy-elements-pro' ),
                    'pulse'  => __( 'Pulse', 'easy-elements-pro' ),
                    'beat'   => __( 'Beat', 'easy-elements-pro' ),
                    'glow'   => __( 'Glow', 'easy-elements-pro' ),
                ),
                'default' => 'pulse',
            )
        );

        $repeater->add_control(
            'marker_type',
            array(
                'label'   => __( 'Hotspot Icon Type', 'easy-elements-pro' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => array(
                    'dot'   => __( 'Default Dot', 'easy-elements-pro' ),
                    'icon'  => __( 'Icon', 'easy-elements-pro' ),
                    'image' => __( 'Custom Image', 'easy-elements-pro' ),
                ),
                'default' => 'dot',
            )
        );

        $repeater->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'hotspot_color_repeater',
				'types' => [ 'classic', 'gradient', 'video' ],
				'selector' => '{{WRAPPER}} {{CURRENT_ITEM}} .easyel-aih-marker',
			]
		);

        $repeater->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name' => 'border_repeater',
				'selector' => '{{WRAPPER}} {{CURRENT_ITEM}} .easyel-aih-marker',
			]
		);

        $repeater->add_responsive_control(
            'dot__size_repeater',
            [
                'label' => esc_html__( 'Dot Size', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ '%', 'px', 'vw' ],
                'range' => [
                    '%' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                    'px' => [
                        'min' => 20,
                        'max' => 1200,
                    ],
                    'vw' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}} .easyel-aih-marker' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $repeater->add_control(
            'hotspot_icon',
            array(
                'label'     => __( 'Icon', 'easy-elements-pro' ),
                'type'      => \Elementor\Controls_Manager::ICONS,
                'condition' => array(
                    'marker_type' => 'icon',
                ),
            )
        );

        $repeater->add_control(
            'hotspot_icon_color_repeater',
            array(
                'label'     => __( 'Icon Color', 'easy-elements-pro' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} {{CURRENT_ITEM}} .easyel-aih-marker-icon i'     => 'color: {{VALUE}};',
                    '{{WRAPPER}} {{CURRENT_ITEM}} .easyel-aih-marker-icon svg'   => 'fill: {{VALUE}};',
                    '{{WRAPPER}} {{CURRENT_ITEM}} .easyel-aih-marker-icon svg path'   => 'fill: {{VALUE}};',
                ),
                'condition' => array(
                    'marker_type' => 'icon',
                ),
            )
        );

        $repeater->add_responsive_control(
            'dot_icon_size_repeater',
            [
                'label' => esc_html__( 'Icon Size', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ '%', 'px', 'vw' ],
                'range' => [
                    '%' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                    'px' => [
                        'min' => 0,
                        'max' => 1200,
                    ],
                    'vw' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}} .easyel-aih-marker-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
                'condition' => array(
                    'marker_type' => 'icon',
                ),
            ]
        );

        $repeater->add_control(
            'hotspot_image',
            array(
                'label'     => __( 'Custom Image', 'easy-elements-pro' ),
                'type'      => \Elementor\Controls_Manager::MEDIA,
                'condition' => array(
                    'marker_type' => 'image',
                ),
            )
        );

        $repeater->add_control(
            'content_type',
            array(
                'label'   => __( 'Content Type', 'easy-elements-pro' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => array(
                    'text'  => __( 'Text', 'easy-elements-pro' ),
                    'image' => __( 'Image', 'easy-elements-pro' ),
                    'video' => __( 'Video (oEmbed / URL)', 'easy-elements-pro' ),
                ),
                'default' => 'text',
            )
        );

        $repeater->add_responsive_control(
            'tooltip_width_repeater',
            [
                'label' => esc_html__( 'Width', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ '%', 'px', 'vw' ],
                'range' => [
                    '%' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                    'px' => [
                        'min' => 100,
                        'max' => 1200,
                    ],
                    'vw' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}} .easyel-aih-tooltip' => 'max-width: {{SIZE}}{{UNIT}}; min-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $repeater->add_responsive_control(
            'tooltip_padding_repeater',
            array(
                'label'      => __( 'Padding', 'easy-elements-pro' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} {{CURRENT_ITEM}} .easyel-aih-tooltip' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ),
            )
        );

        // Text content
        $repeater->add_control(
            'text_content',
            array(
                'label'     => __( 'Text Content', 'easy-elements-pro' ),
                'type'      => \Elementor\Controls_Manager::WYSIWYG,
                'default'   => __( 'Your tooltip text goes here.', 'easy-elements-pro' ),
                'condition' => array(
                    'content_type' => 'text',
                ),
            )
        );

        // Image content
        $repeater->add_control(
            'image_content',
            array(
                'label'     => __( 'Tooltip Image', 'easy-elements-pro' ),
                'type'      => \Elementor\Controls_Manager::MEDIA,
                'condition' => array(
                    'content_type' => 'image',
                ),
            )
        );

        // Video content
        $repeater->add_control(
            'video_url',
            array(
                'label'       => __( 'Video URL (YouTube/Vimeo/MP4)', 'easy-elements-pro' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'label_block' => true,
                'placeholder' => 'https://www.youtube.com/watch?v=xxxx',
                'condition'   => array(
                    'content_type' => 'video',
                ),
            )
        );

        $this->add_control(
            'hotspots',
            array(
                'label'       => __( 'Hotspots', 'easy-elements-pro' ),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'title_field' => '{{{ hotspot_label }}}',
                'default'     => array(
                    array( 'hotspot_label' => 'Hotspot Add Here' ),
                ),
            )
        );
        $this->end_controls_section();

        // Style: Base image
        $this->start_controls_section(
            'section_style_base_image',
            array(
                'label' => __( 'Base Image', 'easy-elements-pro' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_responsive_control(
            'base_image_width',
            array(
                'label'      => __( 'Width', 'easy-elements-pro' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( '%', 'px', 'vw' ),
                'range'      => array(
                    '%' => array(
                        'min' => 10,
                        'max' => 100,
                    ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .easyel-aih-base-image' => 'width: {{SIZE}}{{UNIT}};',
                ),
            )
        );

        $this->add_responsive_control(
            'base_image_border_radius',
            array(
                'label'      => __( 'Border Radius', 'easy-elements-pro' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .easyel-aih-base-image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            array(
                'name'     => 'base_image_box_shadow',
                'selector' => '{{WRAPPER}} .easyel-aih-base-image',
            )
        );

        $this->end_controls_section();

        // Style: Hotspots
        $this->start_controls_section(
            'section_style_hotspots',
            array(
                'label' => __( 'Hotspots', 'easy-elements-pro' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_responsive_control(
            'hotspot_size',
            array(
                'label'      => __( 'Size', 'easy-elements-pro' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px' ),
                'range'      => array(
                    'px' => array(
                        'min' => 8,
                        'max' => 80,
                    ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .easyel-aih-marker'       => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .easyel-aih-marker-icon'  => 'font-size: calc({{SIZE}}{{UNIT}} * 0.6);',
                    '{{WRAPPER}} .easyel-aih-marker-image' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ),
            )
        );

        $this->add_control(
            'hotspot_color',
            array(
                'label'     => __( 'Color', 'easy-elements-pro' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .easyel-aih-marker' => 'background-color: {{VALUE}};',
                ),
            )
        );

        $this->add_control(
            'hotspot_border_color',
            array(
                'label'     => __( 'Border Color', 'easy-elements-pro' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .easyel-aih-marker'      => 'border-color: {{VALUE}};',
                    '{{WRAPPER}} .easyel-aih-marker-image img' => 'border-color: {{VALUE}};',
                ),
            )
        );

        $this->add_responsive_control(
            'hotspot_border_width',
            array(
                'label'      => __( 'Border Width', 'easy-elements-pro' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px' ),
                'range'      => array(
                    'px' => array(
                        'min' => 0,
                        'max' => 10,
                    ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .easyel-aih-marker'      => 'border-width: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .easyel-aih-marker-image img' => 'border-width: {{SIZE}}{{UNIT}};',
                ),
            )
        );
        
        $this->add_control(
            'marker_color',
            [
                'label' => __( 'Animation Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'dots_box_shadow',
                'selector' => '{{WRAPPER}} .easyel-aih-marker',
            ]
        );


        $this->add_control(
            'heading_icon',
            [
                'label' => esc_html__( 'Icon Style Here', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::HEADING,                
            ]
        );

        $this->add_control(
            'hotspot_icon_color',
            array(
                'label'     => __( 'Icon Color', 'easy-elements-pro' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .easyel-aih-marker-icon i'     => 'color: {{VALUE}};',
                    '{{WRAPPER}} .easyel-aih-marker-icon svg'   => 'fill: {{VALUE}};',
                    '{{WRAPPER}} .easyel-aih-marker-icon svg path'   => 'fill: {{VALUE}};',
                ),
                'separator' => 'before',
            )
        );

        $this->add_responsive_control(
            'hotspot_icon_size',
            array(
                'label'      => __( 'Icon Size', 'easy-elements-pro' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px' ),
                'range'      => array(
                    'px' => array(
                        'min' => 0,
                        'max' => 100,
                    ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .easyel-aih-marker-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ),
            )
        );

        $this->end_controls_section();

        // Style: Tooltip
        $this->start_controls_section(
            'section_style_tooltip',
            array(
                'label' => __( 'Tooltip', 'easy-elements-pro' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'tooltip_color',
            array(
                'label'     => __( 'Text Color', 'easy-elements-pro' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .easyel-aih-tooltip' => 'color: {{VALUE}};',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'tooltip_background',
                'types' => [ 'classic', 'gradient', 'video' ],
                'selector' => '{{WRAPPER}} .easyel-aih-tooltip, {{WRAPPER}} .easyel-aih-tooltip-arrow',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'tooltip_typography',
                'selector' => '{{WRAPPER}} .easyel-aih-tooltip',
            )
        );

        $this->add_responsive_control(
            'tooltip_padding',
            array(
                'label'      => __( 'Padding', 'easy-elements-pro' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .easyel-aih-tooltip' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ),
            )
        );

        $this->add_responsive_control(
            'tooltip_radius',
            array(
                'label'      => __( 'Border Radius', 'easy-elements-pro' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .easyel-aih-tooltip' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ),
            )
        );

        $this->add_responsive_control(
            'tooltip_width',
            array(
                'label'      => __( 'Width', 'easy-elements-pro' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', '%' ),
                'range'      => array(
                    'px' => array(
                        'min' => 120,
                        'max' => 800,
                    ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .easyel-aih-tooltip' => 'width: {{SIZE}}{{UNIT}}; max-width: {{SIZE}}{{UNIT}};',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            array(
                'name'     => 'tooltip_box_shadow',
                'selector' => '{{WRAPPER}} .easyel-aih-tooltip',
            )
        );

        $this->add_responsive_control(
            'tooltip_text_alignment',
            [
                'label'     => __( 'Text Alignment', 'easy-elements-pro' ),
                'type'      => \Elementor\Controls_Manager::CHOOSE,
                'options'   => [
                    'left'   => [
                        'title' => __( 'Left', 'easy-elements-pro' ),
                        'icon'  => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => __( 'Center', 'easy-elements-pro' ),
                        'icon'  => 'eicon-text-align-center',
                    ],
                    'right'  => [
                        'title' => __( 'Right', 'easy-elements-pro' ),
                        'icon'  => 'eicon-text-align-right',
                    ],
                ],
                'default'   => 'left',
                'selectors' => [
                    '{{WRAPPER}} .easyel-aih-tooltip-inner' => 'text-align: {{VALUE}};',
                ],
            ]
        );


        $this->end_controls_section();
    }
    

    protected function render() {
    $settings  = $this->get_settings_for_display();

    // Color fallback fix
    $color = ! empty( $settings['marker_color'] )
        ? sanitize_hex_color( $settings['marker_color'] )
        : '#ff0000'; // fallback color (server-safe)

    // Convert hex to RGB
    $rgb = hex2rgb( $color );

    // Output CSS safely
    echo '<style>
    @keyframes easyelAihPulse {
        0% { box-shadow: 0 0 0 0 rgba('. $rgb .', 0.45); }
        70% { box-shadow: 0 0 0 12px rgba('. $rgb .', 0); }
        100% { box-shadow: 0 0 0 0 rgba('. $rgb .', 0); }
    }
    @keyframes easyelAihGlow {
        0% { box-shadow: 0 0 0 4px rgba('. $rgb .', 0.4), 0 0 0 0 rgba('. $rgb .', 0.3); }
        50% { box-shadow: 0 0 0 4px rgba('. $rgb .', 0.4), 0 0 12px 4px rgba('. $rgb .', 0.35); }
        100% { box-shadow: 0 0 0 4px rgba('. $rgb .', 0.4), 0 0 0 0 rgba('. $rgb .', 0.3); }
    }
    </style>';




        
        $image_url = ! empty( $settings['base_image']['url'] ) ? $settings['base_image']['url'] : '';

        $image_html = \Elementor\Group_Control_Image_Size::get_attachment_image_html( $settings, 'base_image' );
        if ( $image_html ) {
            $image_html = preg_replace(
                '/<img([^>]+)class="([^"]*)"/',
                '<img$1class="$2 easyel-aih-base-image"',
                $image_html,
                1,
                $replaced
            );

            if ( empty( $replaced ) ) {
                $image_html = preg_replace( '/<img/', '<img class="easyel-aih-base-image"', $image_html, 1 );
            }
        }
        if ( ! $image_html && $image_url ) {
            $image_alt = '';
            if ( ! empty( $settings['base_image']['id'] ) ) {
                $image_alt = get_post_meta( $settings['base_image']['id'], '_wp_attachment_image_alt', true );
            }
            $image_html = sprintf(
                '<img src="%1$s" alt="%2$s" class="easyel-aih-base-image" />',
                esc_url( $image_url ),
                esc_attr( $image_alt )
            );
        }

        if ( ! $image_html ) {
            return;
        }
        ?>
        <div class="easyel-aih-wrapper">
            <div class="easyel-aih-inner">
                <?php echo $image_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

                <?php if ( ! empty( $settings['hotspots'] ) ) : ?>
                    <?php foreach ( $settings['hotspots'] as $index => $hotspot ) :
                        $x = isset( $hotspot['position_x']['size'] ) ? $hotspot['position_x']['size'] : 50;
                        $y = isset( $hotspot['position_y']['size'] ) ? $hotspot['position_y']['size'] : 50;
                        $content_type = isset( $hotspot['content_type'] ) ? $hotspot['content_type'] : 'text';
                        $trigger      = isset( $hotspot['trigger'] ) ? $hotspot['trigger'] : 'click';
                        $position     = isset( $hotspot['tooltip_position'] ) && $hotspot['tooltip_position'] ? $hotspot['tooltip_position'] : 'top';
                        $animation    = isset( $hotspot['tooltip_animation'] ) && $hotspot['tooltip_animation'] ? $hotspot['tooltip_animation'] : 'zoom';
                        $hotspot_id   = 'easyel-aih-hotspot-' . $this->get_id() . '-' . $index;
                        $marker_type  = isset( $hotspot['marker_type'] ) ? $hotspot['marker_type'] : 'dot';
                        $marker_anim  = isset( $hotspot['hotspot_animation'] ) ? $hotspot['hotspot_animation'] : 'pulse';
                        $marker_anim_class = 'none' === $marker_anim ? '' : ' easyel-aih-marker--' . $marker_anim;
                        ?>
                        <div
                            class="easyel-aih-hotspot elementor-repeater-item-<?php echo esc_attr($hotspot['_id']); ?>"
                            data-trigger="<?php echo esc_attr( $trigger ); ?>"
                            data-hotspot-id="<?php echo esc_attr( $hotspot_id ); ?>"
                            style="left: <?php echo esc_attr( $x ); ?>%; top: <?php echo esc_attr( $y ); ?>%;"
                        >
                            <?php
                            if ( 'icon' === $marker_type && ! empty( $hotspot['hotspot_icon']['value'] ) ) {
                                echo '<span class="easyel-aih-marker-icon easyel-aih-marker' . esc_attr( $marker_anim_class ) . '">';
                                \Elementor\Icons_Manager::render_icon(
                                    $hotspot['hotspot_icon'],
                                    array(
                                        'aria-hidden' => 'true',
                                    )
                                );
                                echo '</span>';
                            } elseif ( 'image' === $marker_type && ! empty( $hotspot['hotspot_image']['url'] ) ) {
                                ?>
                                <span class="easyel-aih-marker-image easyel-aih-marker<?php echo esc_attr( $marker_anim_class ); ?>">
                                    <img src="<?php echo esc_url( $hotspot['hotspot_image']['url'] ); ?>" alt="" />
                                </span>
                                <?php
                            } else {
                                ?>
                                <span class="easyel-aih-dot easyel-aih-marker<?php echo esc_attr( $marker_anim_class ); ?>"></span>
                                <?php
                            }
                            ?>

                            <div class="easyel-aih-tooltip easyel-aih-tooltip--<?php echo esc_attr( $position ); ?>" id="<?php echo esc_attr( $hotspot_id ); ?>" data-position="<?php echo esc_attr( $position ); ?>" data-animation="<?php echo esc_attr( $animation ); ?>">
                                <div class="easyel-aih-tooltip-inner">
                                    <?php
                                    if ( 'text' === $content_type && ! empty( $hotspot['text_content'] ) ) {
                                        echo wp_kses_post( $hotspot['text_content'] );
                                    } elseif ( 'image' === $content_type && ! empty( $hotspot['image_content']['url'] ) ) {
                                        ?>
                                        <img src="<?php echo esc_url( $hotspot['image_content']['url'] ); ?>" alt="" />
                                        <?php
                                    } elseif ( 'video' === $content_type && ! empty( $hotspot['video_url'] ) ) {
                                        $embed = wp_oembed_get( esc_url( $hotspot['video_url'] ) );
                                        if ( $embed ) {
                                            echo $embed; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                        } else {
                                            ?>
                                            <video src="<?php echo esc_url( $hotspot['video_url'] ); ?>" controls></video>
                                            <?php
                                        }
                                    }
                                    ?>
                                </div>
                                <span class="easyel-aih-tooltip-arrow"></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }
}

if ( ! function_exists( 'hex2rgb' ) ) {
    function hex2rgb( $hex ) {
        if ( empty( $hex ) ) return '255,0,0';

        $hex = str_replace('#', '', $hex);

        if ( strlen($hex) === 3 ) {
            $hex = $hex[0].$hex[0] . $hex[1].$hex[1] . $hex[2].$hex[2];
        }

        if ( strlen($hex) !== 6 ) {
            return '255,0,0';
        }

        return hexdec(substr($hex, 0, 2)) . ',' .
        hexdec(substr($hex, 2, 2)) . ',' .
        hexdec(substr($hex, 4, 2));
    }
}