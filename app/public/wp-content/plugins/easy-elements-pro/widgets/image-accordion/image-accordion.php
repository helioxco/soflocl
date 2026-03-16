<?php
namespace EasyElements_Elementor\Pro\Widgets;
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Group_Control_Typography;
use Elementor\Controls_Manager;
use Elementor\Responsive_Control;
use Elementor\Group_Control_Image_Size;

defined( 'ABSPATH' ) || die();
class Easyel_Image_Accordion_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'eel-image-accordion';
    }

    public function get_title() {
        return esc_html__( 'Image Accordion', 'easy-elements' );
    }

    public function get_icon() {
        return 'easyicon easyelIcon-image-carousel';
    }

    public function get_categories() {
        return [ 'easyelements_category_pro' ];
    }

    public function get_keywords() {
        return [ 'image', 'accordion', 'image-accordion' ];
    }

    public function get_style_depends() {
        return [
            'eel-image-accordion',
        ];
    }

    public function get_script_depends() {
        return [
            'eel-image-accordion',
        ];
    }

    protected function register_controls() {
      $this->start_controls_section(
          'accordion_images',
          [
               'label' => esc_html__( 'Images', 'easy-elements' ),
               'tab' => Controls_Manager::TAB_CONTENT
          ]
      );

      $repeater = new Repeater();

      $repeater->add_control(
        'is_active',
        [
            'label' => esc_html__( 'Active', 'easy-elements' ),
            'type' => Controls_Manager::SWITCHER,
            'label_on' => esc_html__( 'Yes', 'easy-elements' ),
            'label_off' => esc_html__( 'No', 'easy-elements' ),
            'return_value' => 'yes',
            'default' => '',
        ]
      );

      $repeater->add_control(
          'image',
          [
              'label' => esc_html__( 'Image', 'easy-elements' ),
              'type' => Controls_Manager::MEDIA,
              'default' => [
                  'url' => Utils::get_placeholder_image_src(),
              ],
          ]
      );

      $repeater->add_responsive_control(
          'image_width',
          [
               'label' => esc_html__( 'Default Width (%)', 'easy-elements' ),
               'type' => \Elementor\Controls_Manager::NUMBER,
               'min' => 5,
               'max' => 100,
               'default' => 25,
          ]
     );

     $repeater->add_responsive_control(
          'image_border_radius',
          [
               'label' => esc_html__( 'Border Radius', 'easy-elements' ),
               'type' => \Elementor\Controls_Manager::DIMENSIONS,
               'size_units' => [ 'px', '%', 'em' ],
               'selectors' => [
                   '{{WRAPPER}} .easyel-image-item img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
               ],

          ]
     );

     $repeater->add_control(
          'title_on_off',[
              'label' => esc_html__( 'Show Content?', 'easy-elements' ),
              'type' => \Elementor\Controls_Manager::SWITCHER,
              'label_on' => esc_html__( 'Show', 'easy-elements' ),
              'label_off' => esc_html__( 'Hide', 'easy-elements' ),
              'return_value' => 'yes',
              'default' => '',
          ]
     );

     $repeater->add_control(
          'image_title',
          [
              'label' => esc_html__( 'Title', 'easy-elements' ),
              'type' => Controls_Manager::TEXT,
              'default' => esc_html__( 'Image', 'easy-elements' ),
              'label_block' => true,
              'condition' => [
                  'title_on_off' => 'yes'
              ],
          ]
     );

     $repeater->add_control(
          'description',
          [
              'label' => esc_html__( 'Description', 'easy-elements' ),
              'type' => Controls_Manager::TEXTAREA,
              'default' => esc_html__( 'Description', 'easy-elements' ),
              'label_block' => true,
              'condition' => [
                  'title_on_off' => 'yes'
              ],
          ]
     );

     $repeater->add_control(
        'image_link',
        [
            'label' => esc_html__( 'Link', 'easy-elements' ),
            'type' => Controls_Manager::URL,
            'label_block' => true,
            'condition' => [
                'title_on_off' => 'yes'
            ],
        ]
    ); 
    
    $this->add_control(
        'images',
        [
            'label' => esc_html__( 'Images', 'easy-elements' ),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => array_fill(0, 4, [ 
                'image' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]),
            'title_field' => '{{{ image_title }}}',
        ]
    );

    $this->add_control(
        'accordion_orientation',
        [
            'label' => esc_html__( 'Orientation', 'easy-elements' ),
            'type' => \Elementor\Controls_Manager::CHOOSE,
            'options' => [
                'eel-image-accordion-horizontal' => [
                    'title' => esc_html__( 'Horizontal', 'easy-elements' ),
                    'icon' => 'eicon-ellipsis-h',
                ],
                'eel-image-accordion-vertical' => [
                    'title' => esc_html__( 'Vertical', 'easy-elements' ),
                    'icon' => 'eicon-ellipsis-v',
                ],
            ],
            'default' => 'eel-image-accordion-horizontal',
            'toggle' => false,
        ]
    );

    $this->add_control(
        'object_type_cover',
        [
            'label' => esc_html__( 'Image Object Fit', 'easy-elements' ),
            'type' => Controls_Manager::SWITCHER,
            'label_on' => esc_html__( 'Cover', 'easy-elements' ),
            'label_off' => esc_html__( 'None', 'easy-elements' ),
            'return_value' => 'cover',
            'default' => '',
            'selectors' => [
                '{{WRAPPER}} .easyel-image-accordion .easyel-image-item img' => 'object-fit: {{VALUE}};',
            ],
        ]
    );

    $this->end_controls_section();

    $this->start_controls_section(
        'accordion_settings',
        [
            'label' => esc_html__( 'Items', 'easy-elements' ),
            'tab' => Controls_Manager::TAB_STYLE,
        ]
    );

    $this->add_responsive_control(
       'item_gap',
       [
          'label' => esc_html__( 'Gap Per Items', 'easy-elements' ),
          'type' => Controls_Manager::SLIDER,
          'size_units' => [ 'px' ],
          'range' => [
              'px' => [
                  'min' => 0,
                  'max' => 50,
              ],
          ],
          'default' => [
              'unit' => 'px',
              'size' => 10,
          ],
          'selectors' => [
              '{{WRAPPER}} .easyel-image-accordion' => 'gap: {{SIZE}}{{UNIT}};',
          ],
       ]
    );

    $this->add_responsive_control(
        'image_height',
        [
            'label' => esc_html__( 'Image Height', 'easy-elements' ),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range' => [
                'px' => [
                    'min' => 0,
                    'max' => 1000,
                ],
            ],
            'default' => [
                'unit' => 'px',
                'size' => 300,
            ],
            'selectors' => [
                '{{WRAPPER}} .easyel-image-item img, {{WRAPPER}} .easyel-image-accordion.eel-image-accordion-vertical' => 'height: {{SIZE}}{{UNIT}};',
            ],
        ]
    );

    $this->add_control(
          'item_border_radius',[
               'label' => esc_html__( 'Border Radius', 'easy-elements' ),
               'type' => \Elementor\Controls_Manager::DIMENSIONS,
               'size_units' => [ 'px', '%', 'em' ],
               'selectors' => [
                   '{{WRAPPER}} .easyel-image-accordion .easyel-image-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
               ],
          ]
     );

    $this->end_controls_section();

    $this->start_controls_section(
          'accordion_content_settings',
          [
               'label' => esc_html__( 'Content Part', 'easy-elements' ),
               'tab' => Controls_Manager::TAB_STYLE,
          ]
    );

     $this->add_control(
          'meta_bg',[
               'label' => esc_html__( 'Background', 'easy-elements' ),
               'type' => \Elementor\Controls_Manager::COLOR,
               'default' => '',
               'selectors' => [
                   '{{WRAPPER}} .easyel_image_meta' => 'background: {{VALUE}};',
               ],
          ]
     );

     $this->add_group_control(
          \Elementor\Group_Control_Border::get_type(),
          [
               'name' => 'image_border',
               'label' => esc_html__( 'Image Border', 'easy-elements' ),
               'selector' => '{{WRAPPER}} .easyel-image-item .easyel_image_meta',
          ]
     );

     $this->add_control(
          'content_border_radius',[
               'label' => esc_html__( 'Border Radius', 'easy-elements' ),
               'type' => \Elementor\Controls_Manager::DIMENSIONS,
               'size_units' => [ 'px', '%', 'em' ],
               'selectors' => [
                   '{{WRAPPER}} .easyel-image-item .easyel_image_meta' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
               ],
          ]
     );

    $this->add_responsive_control(
        'content_padding',
        [
            'label' => esc_html__( 'Padding', 'easy-elements' ),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%', 'em' ],
            'selectors' => [
                '{{WRAPPER}} .easyel_image_meta' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );

    $this->add_control(
        'text_alignment',
        [
            'label' => __( 'Alignment', 'easy-elements' ),
            'type' => \Elementor\Controls_Manager::CHOOSE,
            'options' => [
                'left' => [
                    'title' => __( 'Left', 'easy-elements' ),
                    'icon' => 'eicon-text-align-left',
                ],
                'center' => [
                    'title' => __( 'Center', 'easy-elements' ),
                    'icon' => 'eicon-text-align-center',
                ],
                'right' => [
                    'title' => __( 'Right', 'easy-elements' ),
                    'icon' => 'eicon-text-align-right',
                ],
            ],
            'default' => 'center',
            'toggle' => true,
            'selectors' => [
                '{{WRAPPER}} .easyel_image_meta' => 'text-align: {{VALUE}};',
            ],
        ]
    );

    $this->end_controls_section();

    $this->start_controls_section(
          'accordion_title_settings',
          [
               'label' => esc_html__( 'Title', 'easy-elements' ),
               'tab' => Controls_Manager::TAB_STYLE,
          ]
    );

    $this->add_control(
          'title_color',
          [
               'label' => esc_html__( 'Color', 'easy-elements' ),
               'type' => \Elementor\Controls_Manager::COLOR,
               'default' => '',
               'selectors' => [
                   '{{WRAPPER}} .easyel-image-title' => 'color: {{VALUE}};',
               ],
          ]
     );
     $this->add_group_control(
          Group_Control_Typography::get_type(),
          [
               'name' => 'title_typography',
               'label' => esc_html__( 'Typography', 'easy-elements' ),
               'selector' => '{{WRAPPER}} .easyel-image-title',
          ]
     );

     $this->add_responsive_control(
          'title_padding',
          [
               'label' => esc_html__( 'Padding', 'easy-elements' ),
               'type' => \Elementor\Controls_Manager::DIMENSIONS,
               'size_units' => [ 'px', '%', 'em' ],
               'selectors' => [
                   '{{WRAPPER}} .easyel-image-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
               ],
          ]
     );

    $this->end_controls_section();

    $this->start_controls_section(
        'accordion_desc_settings',
        [
            'label' => esc_html__( 'Description', 'easy-elements' ),
            'tab' => Controls_Manager::TAB_STYLE,
        ]
    );
    $this->add_control(
          'desc_color',
          [
               'label' => esc_html__( 'Color', 'easy-elements' ),
               'type' => \Elementor\Controls_Manager::COLOR,
               'default' => '',
               'selectors' => [
                   '{{WRAPPER}} .easyel-image-description' => 'color: {{VALUE}};',
               ],
          ]
     );
     $this->add_group_control(
          Group_Control_Typography::get_type(),
          [
               'name' => 'desc_typography',
               'label' => esc_html__( 'Typography', 'easy-elements' ),
               'selector' => '{{WRAPPER}} .easyel-image-description',
          ]
     );
     $this->end_controls_section();

    $this->start_controls_section(
        'video_txt_style',
        [
            'label' => esc_html__( 'Video Text', 'easy-elements' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ]
    );

    $this->add_control(
        'video_text_color',
        [
            'label' => esc_html__( 'Text Color', 'easy-elements' ),
            'type'  => \Elementor\Controls_Manager::COLOR,
            'separator' => 'before',
            'selectors' => [
                '{{WRAPPER}} .eel-img-acrdn-v-text text' => 'fill: {{VALUE}};',
            ],
        ]
    );

    $this->add_group_control(
        \Elementor\Group_Control_Typography::get_type(),
        [
            'name' => 'video_text_typography',
            'selector' => '{{WRAPPER}} .eel-img-acrdn-v-text text',
        ]
    );
    $this->end_controls_section();

    $this->start_controls_section(
        'video_icon_style',
        [
            'label' => esc_html__( 'Video Icon', 'easy-elements' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ]
    );

    $this->add_control(
        'video_icon_color',
        [
            'label' => esc_html__( 'Color', 'easy-elements' ),
            'type'  => \Elementor\Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .eel-img-acrdn-v-icon svg' => 'fill: {{VALUE}};',
                '{{WRAPPER}} .eel-img-acrdn-v-icon svg path' => 'fill: {{VALUE}};',
            ],
        ]
    );

    $this->add_responsive_control(
        'video_icon_width',
        [
            'label' => esc_html__( 'Size', 'easy-elements' ),
            'type'  => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ '%', 'px' ],
            'range' => [
                'px' => [
                    'min' => 0,
                    'max' => 100,
                    'step' => 1,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .eel-img-acrdn-v-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
            ],
        ]
    );
    $this->end_controls_section();

    $this->start_controls_section(
        'video_wrap_style',
        [
            'label' => esc_html__( 'Video Wrapper', 'easy-elements' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ]
    );

    $this->add_control(
        'video_wrap_bg',
        [
            'label'     => esc_html__( 'Background Color', 'easy-elements' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'separator' => 'before',
            'selectors' => [
                '{{WRAPPER}} .eel-img-acrdn-v-text' => 'background: {{VALUE}};',
            ],
        ]
    );

    $this->add_responsive_control(
        'video_wrap_size',
        [
            'label' => esc_html__( 'Size', 'easy-elements' ),
            'type'  => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ '%', 'px' ],
            'range' => [
                'px' => [
                    'min' => 0,
                    'max' => 1000,
                    'step' => 1,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .eel-img-acrdn-v-text' => 'width: {{SIZE}}{{UNIT}};height: {{SIZE}}{{UNIT}};',
            ],
        ]
    );

    $this->add_responsive_control(
        'video_wrap_border_radius',
        [
            'label' => esc_html__( 'Border Radius', 'easy-elements' ),
            'type'  => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%' ],
            'selectors' => [
                '{{WRAPPER}} .eel-img-acrdn-v-text' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );

    $this->add_responsive_control(
        'video_wrap_padding',
        [
            'label' => esc_html__( 'Padding', 'easy-elements' ),
            'type'  => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%' ],
            'selectors' => [
                '{{WRAPPER}} .eel-img-acrdn-v-text' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );

    $this->add_group_control(
        \Elementor\Group_Control_Border::get_type(),
        [
            'name' => 'video_wrap_border',
            'selector' => '{{WRAPPER}} .eel-img-acrdn-v-text',
        ]	
    );
    $this->end_controls_section();
     
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        if ( empty( $settings['images'] ) ) {
            return;
        }
        $orientation = ! empty( $settings['accordion_orientation'] ) ? $settings['accordion_orientation'] : 'eel-image-accordion-horizontal';
        ?>
        <div class="easyel-image-accordion <?php echo esc_attr( $orientation ); ?>" data-count="<?php echo count($settings['images']); ?>">
            <?php foreach ( $settings['images'] as $index => $item ) : 
                $title       = ! empty( $item['image_title'] ) ? $item['image_title'] : '';
                $description = ! empty( $item['description'] ) ? $item['description'] : '';
                $link        = ! empty( $item['image_link']['url'] ) ? $item['image_link']['url'] : '';
                $image_url   = ! empty( $item['image']['url'] ) ? $item['image']['url'] : '';
                $is_active   = ! empty( $item['is_active'] ) && $item['is_active'] === 'yes';                
                $active_class = $is_active ? ' active' : '';                
            ?>
            <?php if(!empty($link )): ?>
            <a href="<?php echo esc_url( $link ); ?>">
            <?php endif; ?>
                <div class="easyel-image-item<?php echo esc_attr( $active_class ); ?>">
                    <?php if ( $image_url ) : ?>
                        <img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $title ); ?>">
                    <?php endif; ?>
                    <?php if ( ! empty( $item['title_on_off'] ) && $item['title_on_off'] === 'yes' ) : ?>
                        <div class="easyel_image_meta">
                            <?php if ( $title ) : ?>                            
                                <div class="easyel-image-title"><?php echo esc_html( $title ); ?></div>                            
                            <?php endif; ?>
                            <?php if ( $description ) : ?>
                                <div class="easyel-image-description"><?php echo esc_html( $description ); ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>                    
                </div>
            <?php if(!empty($link )): ?>
            </a>
            <?php endif; ?>
            <?php endforeach; ?>
        </div>
        <?php
    }

} 