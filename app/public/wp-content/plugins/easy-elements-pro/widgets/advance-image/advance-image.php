<?php
namespace EasyElements_Elementor\Pro\Widgets;
use Elementor\Controls_Manager;
defined( 'ABSPATH' ) || die();
class Easyel_Image_advance_image__Widget extends \Elementor\Widget_Base {
   
    public function get_name() {
        return 'eel-advance-image';
    }

    public function get_icon() {
		return 'easyicon easyelIcon-image-carousel';
	}

    public function get_title() {
        return esc_html__( 'Advance Image', 'easy-elements' );
    }

    public function get_categories() {
        return [ 'easyelements_category_pro' ];
    }

    public function get_keywords() {
        return [ 'advance-image', 'image', 'image-box', 'text' ];
    }

    public function get_style_depends() {
        return [
            'eel-advance-image',
        ];
    }
    
	protected function register_controls() {
		$this->start_controls_section(
            'image_section',
            [
                'label' => esc_html__( 'Image', 'easy-elements' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        ); 

        $this->add_control(
            'image',
            [
                'label'   => esc_html__( 'Choose Image', 'easy-elements' ),
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );


        $this->add_group_control(
			\Elementor\Group_Control_Image_Size::get_type(),
			[
				'name' => 'thumbnail', 
				'exclude' => [ 'custom' ],
				'include' => [],
				'default' => 'large',
			]
		);
        
        $this->add_control(
            'animation_type',
            [
                'label'   => esc_html__( 'Animation Type', 'easy-elements' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'default',
                'options' => [
                    'default'  => esc_html__( 'Default', 'easy-elements' ),
                    'eel-flip-img-scroll'   => esc_html__( 'Flip', 'easy-elements' ),
                    'eel-flip-img-scroll-small-to-big' => esc_html__( 'Small → Big Scroll', 'easy-elements' ),
                    'eel-flip-img-scroll-big-to-small' => esc_html__( 'Big → Small Scroll', 'easy-elements' ),
                    'reveal'  => esc_html__( 'reveal', 'easy-elements' ),
                    'eel-vertical-scroll-img'  => esc_html__( 'Vertical Scroll', 'easy-elements' ),                   
                ],
            ]
        );

        $this->add_responsive_control(
            'scrolling_vertical_posi',
            [
                'label' => esc_html__( 'Scrolling Vertical Position', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ '%', 'px' ],
                'range'      => [
                    'px' => [ 'min' => -1000, 'max' => 1000 ],
                    '%'  => [ 'min' => -100, 'max' => 100 ],
                ],
                'default'    => [
                    'unit' => '%',
                    'size' => 20,
                ],
                'selectors'  => [
                    '{{WRAPPER}} .eel-vertical-scroll-img img' => 'transform: translateY({{SIZE}}{{UNIT}});',
                ],
                'condition'  => [
                    'animation_type' => 'eel-vertical-scroll-img',
                ],
                'dynamic' => [ 'active' => true ],
            ]
        );


        $this->add_control(
            'reveal_direction',
            [
                'label'   => esc_html__( 'Reveal Direction', 'easy-elements' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'left',
                'options' => [
                    'left'   => esc_html__( 'Left', 'easy-elements' ),
                    'right'  => esc_html__( 'Right', 'easy-elements' ),
                    'top'    => esc_html__( 'Top', 'easy-elements' ),
                    'bottom' => esc_html__( 'Bottom', 'easy-elements' ),
                ],
                'condition' => [
                    'animation_type' => 'reveal',
                ],
            ]
        );

        $this->add_control(
            'flip_rotate_x',
            [
                'label' => __('Flip Rotate X (deg)', 'easy-elements'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['deg'],
                'range' => [
                    'deg' => [
                        'min' => 0,
                        'max' => 90,
                    ],
                ],
                'default' => [
                    'unit' => 'deg',
                    'size' => 30,
                ],
                'condition' => [
                    'animation_type' => 'eel-flip-img-scroll',
                ],
            ]
        );

        // Small → Big Scroll controls
        $this->add_control(
            'zoom_small_start_width',
            [
                'label' => esc_html__( 'Zoom Start Width (%)', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 100,
                'min' => 10,
                'max' => 100,
                'step' => 1,
                'condition' => [
                    'animation_type' => 'eel-flip-img-scroll-small-to-big',
                ],
            ]
        );

        $this->add_control(
            'zoom_small_final_width',
            [
                'label' => esc_html__( 'Zoom Final Width (%)', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 70,
                'min' => 10,
                'max' => 100,
                'step' => 1,
                'condition' => [
                    'animation_type' => 'eel-flip-img-scroll-small-to-big',
                ],
            ]
        );

        $this->add_control(
            'zoom_small_start',
            [
                'label' => esc_html__( 'Scroll Start', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'top 80%',
                'condition' => [
                    'animation_type' => 'eel-flip-img-scroll-small-to-big',
                ],
            ]
        );

        $this->add_control(
            'zoom_small_end',
            [
                'label' => esc_html__( 'Scroll End', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'top 30%',
                'condition' => [
                    'animation_type' => 'eel-flip-img-scroll-small-to-big',
                ],
            ]
        );

        // Big → Small Scroll controls
        $this->add_control(
            'zoom_big_final_width',
            [
                'label' => esc_html__( 'Zoom Final Width (%)', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 90,
                'min' => 10,
                'max' => 100,
                'step' => 1,
                'condition' => [
                    'animation_type' => 'eel-flip-img-scroll-big-to-small',
                ],
            ]
        );

        $this->add_control(
            'zoom_big_start',
            [
                'label' => esc_html__( 'Scroll Start', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'top 80%',
                'condition' => [
                    'animation_type' => 'eel-flip-img-scroll-big-to-small',
                ],
            ]
        );

        $this->add_control(
            'zoom_big_end',
            [
                'label' => esc_html__( 'Scroll End', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'top 30%',
                'condition' => [
                    'animation_type' => 'eel-flip-img-scroll-big-to-small',
                ],
            ]
        );
        

        $this->add_responsive_control(
            'alignment',
            [
                'label' => esc_html__( 'Alignment', 'easy-elements' ),
                'type' => Controls_Manager::CHOOSE,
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
            ]
        );

        $this->add_control(
            'custom_url',
            [
                'label' => esc_html__( 'Custom Image URL', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => esc_html__( 'Type or paste your URL', 'easy-elements' ),
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'image_style_section',
            [
                'label' => esc_html__( 'Style', 'easy-elements' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );        

        $this->add_responsive_control(
            'image_width',
            [
                'label' => esc_html__( 'Width', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'em', 'rem' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 500,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .eel-advance-img-main img, {{WRAPPER}} .eel-advance-img-main-flip img' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_max_width',
            [
                'label' => esc_html__( 'Max Width', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'em', 'rem' ], 
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 500,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .eel-advance-img-main img, {{WRAPPER}} .eel-advance-img-main-flip img' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_height',
            [
                'label' => esc_html__( 'Height', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'em', 'rem' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1000,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .eel-advance-img-main img, {{WRAPPER}} .eel-advance-img-main-flip img' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

       
        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name'     => 'image_border',
                'label'    => esc_html__( 'Border', 'easy-elements' ),
                'selector' => '{{WRAPPER}} .eel-advance-img-main img, {{WRAPPER}} .eel-advance-img-main-flip img',
            ]
        );

        // Image CSS filter control
        $this->add_group_control(
            \Elementor\Group_Control_Css_Filter::get_type(),
            [
                'name'     => 'image_filter',
                'label'    => esc_html__( 'CSS Filter', 'easy-elements' ),
                'selector' => '{{WRAPPER}} .eel-advance-img-main img, {{WRAPPER}} .eel-advance-img-main-flip img',
            ]
        );

        $this->add_responsive_control(
            'border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'easy-elements' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ], 
                'selectors' => [
					'{{WRAPPER}} .eel-advance-img-main img, {{WRAPPER}} .eel-advance-img-main-flip img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],               
            ]
        ); 

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'image_box_shadow',
                'label'    => esc_html__( 'Box Shadow', 'easy-elements' ),
                'selector' => '{{WRAPPER}} .eel-advance-img-main img, {{WRAPPER}} .eel-advance-img-main-flip img',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        if ( empty( $settings['image']['id'] ) ) {
            $settings['image']['url'] = \Elementor\Utils::get_placeholder_image_src();
        }

        $image_html = \Elementor\Group_Control_Image_Size::get_attachment_image_html(
            $settings,
            'thumbnail',
            'image'
        );

        $animation_type = $settings['animation_type'] ?? 'default';
        $direction      = $settings['reveal_direction'] ?? 'left';
        $position       = $settings['alignment'] ?? '';
        $rotate_size    = $settings['flip_rotate_x']['size'] ?? 30;
        $rotate_unit    = $settings['flip_rotate_x']['unit'] ?? 'deg';
        $rotateX        = $rotate_size . $rotate_unit;
        $custom_url     = ! empty( $settings['custom_url']['url'] ) ? esc_url($settings['custom_url']['url']) : '';

        // Wrapper attributes
        $this->add_render_attribute( '_wrapper', 'class', 'eel-img-advance-wrap' );

        $data_attrs = [];

        switch ( $animation_type ) {

            case 'eel-flip-img-scroll':
                $this->add_render_attribute( '_wrapper', 'class', 'eel-flip-img-scroll' );
                $data_attrs['data-flip-rotate-x'] = $rotateX;
                break;

            case 'reveal':
                $this->add_render_attribute( '_wrapper', 'class', 'eel-reveal-direction-' . esc_attr( $direction ) );
                $this->add_render_attribute( '_wrapper', 'class', 'eel-reveal-' . esc_attr( $position ) );
                $data_attrs['data-reveal'] = '';
                break;
            

            case 'eel-vertical-scroll-img':
                $this->add_render_attribute( '_wrapper', 'class', 'eel-vertical-scroll-img' );
                $vertical_pos = isset( $settings['scrolling_vertical_posi']['size'] ) ? $settings['scrolling_vertical_posi']['size'] : 20;
                $vertical_unit = isset( $settings['scrolling_vertical_posi']['unit'] ) ? $settings['scrolling_vertical_posi']['unit'] : '%';

                $data_attrs['data-vertical-pos'] = esc_attr( $vertical_pos . $vertical_unit );
                break;            

            case 'eel-flip-img-scroll-small-to-big':
                $this->add_render_attribute( '_wrapper', 'class', 'eel-scroll-zoom-type-out' );
                $data_attrs['data-zoom-start-width'] = $settings['zoom_small_start_width'] ?? 70;
                $data_attrs['data-zoom-width']       = $settings['zoom_small_final_width'] ?? 100;
                $data_attrs['data-zoom-start']       = $settings['zoom_small_start'] ?? 'top 80%';
                $data_attrs['data-zoom-end']         = $settings['zoom_small_end'] ?? 'top 30%';
                break;

            case 'eel-flip-img-scroll-big-to-small':
                $this->add_render_attribute( '_wrapper', 'class', 'eel-scroll-zoom-type-in' );
                $data_attrs['data-zoom-width'] = $settings['zoom_big_final_width'] ?? 90;
                $data_attrs['data-zoom-start'] = $settings['zoom_big_start'] ?? 'top 80%';
                $data_attrs['data-zoom-end']   = $settings['zoom_big_end'] ?? 'top 30%';
                break;
        }
        foreach ( $data_attrs as $key => $value ) {
            $this->add_render_attribute( '_wrapper', $key, esc_attr( $value ) );
        }
        // Inner classes
        if ( $animation_type === 'reveal' ) {   
            $inner_classes = [
                'eel-advance-img-main',
                'eel-reveal-direction-' . esc_attr( $direction ),
                'eel-reveal-' . esc_attr( $position )
            ];
        } else {
            $inner_classes = [ 'eel-advance-img-main-flip' ];
        }
        ?>
        <div <?php echo $this->get_render_attribute_string( '_wrapper' ); ?>>
            <div class="<?php echo esc_attr( implode( ' ', $inner_classes ) ); ?>">
                <?php if ( $custom_url ) : ?>
                    <a href="<?php echo $custom_url; ?>">
                        <?php echo str_replace( '<img ', '<img loading="lazy" ', $image_html ); ?>
                    </a>
                <?php else : ?>
                    <?php echo str_replace( '<img ', '<img loading="lazy" ', $image_html ); ?>
                <?php endif; ?>
            </div>
        </div>
    <?php
    }
}