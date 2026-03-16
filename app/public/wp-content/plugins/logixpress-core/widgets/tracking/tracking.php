<?php
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

if(!defined('ABSPATH')) exit; 

class Easyel_Tracking_Widget extends \Elementor\Widget_Base {

  public function get_style_depends() {
      $handle = 'eel-tracking-style';
      $css_relative_path = 'css/tracking.css';
      $css_path = plugin_dir_path( __FILE__ ) . $css_relative_path;
      $css_url  = plugins_url( $css_relative_path, __FILE__ );	
      if ( ! wp_style_is( $handle, 'registered' ) && file_exists( $css_path ) ) {
        $version = defined( 'WP_DEBUG' ) && WP_DEBUG ? filemtime( $css_path ) : '1.0.0';	
        wp_register_style(
          $handle,
          $css_url,
          [],
          $version
        );
      }	
      return [ $handle ];
    }

    public function get_name() {
        return 'eel-tracking'; 
    }

    public function get_title() {
        return esc_html__( 'Easy Tracking', 'easy-elements' );
    }

    public function get_icon() {
        return 'easy-elements-icon';
    }

    public function get_categories() {
        return [ 'easyelements_category' ];
    }

    public function get_keywords() {
        return [ 'Tracking', 'repair' ];
    }

    protected function _register_controls() {
        $this->start_controls_section(
            'label_section',
            [
                'label' => esc_html__( 'Form Options', 'easy-elements' ),
                'tab' => Controls_Manager::TAB_CONTENT
            ]
        );
        $this->add_control(
          'enable_example_id',
          [
            'label' => esc_html__('Example ID Show / Hide', 'easy-elements'),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'label_on' => esc_html__('Yes', 'easy-elements'),
            'label_off' => esc_html__('No', 'easy-elements'),
            'return_value' => 'yes',
            'default' => 'yes',
          ]
        );
     
        $this->add_control(
          'tracking_placeholder',
          [
            'label' => esc_html__( 'Placeholder', 'easy-elements' ),
            'type' => Controls_Manager::TEXT,
            'default' => esc_html__( 'Enter your tracking code', 'easy-elements' ),
          ]  
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                 'name' => 'placeholder_typography',
                 'label' => esc_html__('Typography', 'easy-elements'),
                 'selector' => '{{WRAPPER}} .rt-tracking-form input',
            ]
        );
        $this->add_control(
          'tracking_input',
          [
            'label' => esc_html__( 'Input Color', 'easy-elements' ),
            'type' => Controls_Manager::COLOR,
            'default' => '#fff',
            'selectors' => [
              '{{WRAPPER}} .rt-tracking-form input' => 'color: {{VALUE}};',
            ],
          ]
        );
        $this->add_control(
            'example_id_color',
            [
              'label' => esc_html__( 'Example ID Color', 'easy-elements' ),
              'type' => Controls_Manager::COLOR,
              'default' => '#fff',
              'selectors' => [
                '{{WRAPPER}} .tracking-ex-text' => 'color: {{VALUE}};',
              ],
              'condition' => [
                'enable_example_id' => 'yes',
              ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
              'name' => 'example_id_typography',
              'label' => esc_html__( 'Typography', 'easy-elements' ),
              'selector' => '{{WRAPPER}} .tracking-ex-text',
              'condition' => [
                'enable_example_id' => 'yes',
              ],
            ]
        );

        $this->end_controls_section();


        $this->start_controls_section(
            'button_section',
            [
                'label' => esc_html__( 'Button Options', 'easy-elements' ),
                'tab' => Controls_Manager::TAB_CONTENT
            ]
        );
        $this->add_control(
          'button_text',
          [
            'label' => esc_html__( 'Button Text', 'easy-elements' ),
            'type' => Controls_Manager::TEXT,
            'default' => esc_html__( 'Tracking', 'easy-elements' ),
          ]  
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                 'name' => 'btn_typography',
                 'label' => esc_html__('Typography', 'easy-elements'),
                 'selector' => '{{WRAPPER}} .btn-main',
            ]
        );

        $this->add_responsive_control(
          'button_width',[
            'label' => esc_html__('Button Width', 'easy-elements'),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => ['px'],
            'range' => [
              'px' => [
                'min' => 0,
                'max' => 1000,
                'step' => 1,
              ],
            ],
            'default' => [
              'unit' => 'px',
              'size' => 100,
            ],
            'selectors' => [
              '{{WRAPPER}} .btn-main' => 'width: {{SIZE}}{{UNIT}};',
            ],
          ]
        );

       $this->add_responsive_control(
         'button_padding',[
           'label' => esc_html__('Button Padding', 'easy-elements'),
           'type' => \Elementor\Controls_Manager::DIMENSIONS,
           'size_units' => ['px'],
           'range' => [
             'px' => [
               'min' => 0,
               'max' => 1000,
               'step' => 1,
             ],
           ],
           'default' => [
             'unit' => 'px',
             'size' => 10,
           ],
           'selectors' => [
             '{{WRAPPER}} .btn-main' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
           ],
         ]
        );

        $this->end_controls_section();

       

        $this->start_controls_section(
            'style_section',
            [
                'label' => esc_html__( 'Form Style', 'easy-elements' ),
                'tab' => Controls_Manager::TAB_STYLE
            ]
        );
        $this->add_control(
          'place_holder_color',
          [
            'label' => esc_html__( 'Placeholder Color', 'easy-elements' ),
            'type' => Controls_Manager::COLOR,
            'default' => '#fff',
            'selectors' => [
              '{{WRAPPER}} .rt-tracking-form input::placeholder' => 'color: {{VALUE}};',
            ],
          ]  
        );
        $this->add_control(
          'text_color',
          [
            'label' => esc_html__( 'Button Text Color', 'easy-elements' ),
            'type' => Controls_Manager::COLOR,
            'default' => '#fff',
            'selectors' => [
              '{{WRAPPER}} .btn-main' => 'color: {{VALUE}};',
            ],
          ]  
        );
        $this->add_control(
            'button_bg',
            [
                'label' => esc_html('Button Background Color', 'easy-elements'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ddd',
                'selectors' => [
                    '{{WRAPPER}} .btn-main' => 'background: {{VALUE}}'
                ],
            ]
        );
        

        $this->add_responsive_control(
            'btn_padding',
            [
                 'label' => esc_html__('Button Padding', 'easy-elements'),
                 'type' => Controls_Manager::DIMENSIONS,
                 'size_units' => ['px', '%', 'em'],
                 'selectors' => [
                      '{{WRAPPER}} .btn-main' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                 ],
            ]   
       );
       $this->add_responsive_control(
         'btn_border_radius',
         [
             'label' => esc_html__('Border Radius', 'easy-elements'),
             'type' => Controls_Manager::DIMENSIONS,
             'size_units' => ['px', '%', 'em'],
             'selectors' => [
                  '{{WRAPPER}} .btn-main' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
             ]
         ]   
       );
       $this->add_group_control(
        \Elementor\Group_Control_Border::get_type(),
        [
            'name' => 'input_border',
            'label' => esc_html__('Input Border', 'easy-elements'),
            'selector' => '{{WRAPPER}} .rt-tracking-form .hover-underline',
        ]
        );
        $this->add_control(
          'border_hover_color',
          [
            'label' => esc_html__( 'Border Hover Color', 'easy-elements' ),
            'type' => Controls_Manager::COLOR,
            'default' => '#fff',
            'selectors' => [
              '{{WRAPPER}} .rt-tracking-form .hover-underline:before' => 'background-color: {{VALUE}};',
            ],
          ]
        );
        $this->add_control(
          'border_opacity',
          [
            'label' => esc_html__( 'Border Opacity', 'easy-elements' ),
            'type' => Controls_Manager::NUMBER,
            'default' => 1,
            'min' => 0,
            'max' => 1,
            'step' => 0.1,
            'selectors' => [
              '{{WRAPPER}} .rt-tracking-form .hover-underline' => 'opacity: {{VALUE}};',
            ],
          ]
        );

        $this->end_controls_section();
    }

    protected function render() {
          $settings = $this->get_settings_for_display();
          $placeholder = $settings['tracking_placeholder'];
          $button_text = $settings['button_text'];
          
          if( function_exists('get_tracking_page_action_url') ):
        ?>
        <form action="<?php echo get_tracking_page_action_url(); ?>" method="POST" class="rt-tracking-form">
            <div class="hover-underline">
                <input type="text" placeholder="<?php echo $placeholder; ?>" name="track_post_id" id="track_post_id" required>
            </div>
            <div>
                <button type="submit" class="btn-main fx-slide"><?php echo $button_text; ?></button>
            </div>
        </form>
        <?php 
          if($settings['enable_example_id'] == 'yes'):?>
            <p class="mt-1 mb-0 tracking-ex-text"><?php echo esc_html('Ex:GRF_1234567890');?></p>
          <?php endif;
            else: ?>
              <p class="tracking-error-msg text-danger"><?php echo esc_html('⚠️ Something is wrong.')?></p>
        <?php endif;
    }
    
}

