<?php
namespace EasyElements_Elementor\Pro\Widgets;
use Elementor\Controls_Manager;
defined( 'ABSPATH' ) || die();
if(  class_exists("Easyel_Image_Reveal__Widget") ) {
    return;
}

class Easyel_Image_Reveal__Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'eel-image-reveal';
    }

    public function get_icon() {
		return 'easyicon easyelIcon-process-slider';
	}

    public function get_title() {
        return esc_html__( 'Image Reveal', 'easy-elements' );
    }

    public function get_categories() {
        return [ 'easyelements_category' ];
    }

    public function get_keywords() {
        return [ 'reveal', 'image', 'icon', 'icon-box', 'text', 'image-reveal' ];
    }

    public function get_style_depends() {
        return [
            'eel-image-reveal',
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
                'label' => esc_html__( 'Choose Image', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        ); 

        
        $this->add_group_control(
			\Elementor\Group_Control_Image_Size::get_type(),
			[
				'name' => 'thumbnail', 
                // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
				'exclude' => [ 'custom' ],
				'include' => [],
				'default' => 'large',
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
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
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
					'{{WRAPPER}} .eel-reveal-img-main img' => 'width: {{SIZE}}{{UNIT}};',                     
				],                  
            ]
        ); 

        $this->add_responsive_control(
            'image_max_width',
            [
                'label' => esc_html__( 'Max Width', 'easy-elements' ),
                'type'  => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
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
                    '{{WRAPPER}} .eel-reveal-img-main img' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_height',
            [
                'label' => esc_html__( 'Height', 'easy-elements' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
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
					'{{WRAPPER}} .eel-reveal-img-main img' => 'height: {{SIZE}}{{UNIT}};',                      
				],                  
            ]
        );  
       
        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name'     => 'image_border',
                'label'    => esc_html__( 'Border', 'easy-elements' ),
                'selector' => '{{WRAPPER}} .eel-reveal-img-main img',
            ]
        );

        $this->add_responsive_control(
            'border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'easy-elements' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ], 
                'selectors' => [
					'{{WRAPPER}} .eel-reveal-img-main img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],               
            ]
        ); 

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'image_box_shadow',
                'label'    => esc_html__( 'Box Shadow', 'easy-elements' ),
                'selector' => '{{WRAPPER}} .eel-reveal-img-main img',
            ]
        );
        $this->end_controls_section();
    }

    protected function render() {
        $settings   = $this->get_settings_for_display(); 
        $image_id   = ! empty( $settings['image']['id'] ) ? $settings['image']['id'] : '';
        $custom_url = ! empty( $settings['custom_url']['url'] ) ? $settings['custom_url']['url'] : '';
        $position   = ! empty( $settings['alignment'] ) ? $settings['alignment'] : '';
        $direction  = ! empty( $settings['reveal_direction'] ) ? $settings['reveal_direction'] : 'left';

        // If no image selected, use placeholder
        if ( ! $image_id ) {
            $placeholder_url = \Elementor\Utils::get_placeholder_image_src();
            $image_html = '<img src="' . esc_url($placeholder_url) . '" alt="Placeholder" loading="lazy">';
        } else {
            $image_html = \Elementor\Group_Control_Image_Size::get_attachment_image_html(
                $settings,
                'thumbnail',
                'image'
            );
            $image_html = str_replace('<img ', '<img loading="lazy" ', $image_html );
        }

        ?>
        <div class="eel-img-reveal-wrap" data-reveal>
            <div class="eel-reveal-img-main eel-reveal-direction-<?php echo esc_attr($direction); ?> eel-reveal-<?php echo esc_attr($position); ?>">
                <?php if ( $custom_url ) : ?>
                    <a href="<?php echo esc_url( $custom_url ); ?>">
                        <?php echo wp_kses_post( $image_html ); ?>
                    </a>
                <?php else : ?>
                    <?php echo wp_kses_post( $image_html ); ?>
                <?php endif; ?>
            </div>
        </div>        
        <?php
    }
}
?>