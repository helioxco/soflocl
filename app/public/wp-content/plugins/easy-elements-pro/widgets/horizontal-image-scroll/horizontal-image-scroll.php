<?php
namespace EasyElements_Elementor\Pro\Widgets;
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Group_Control_Typography;
use Elementor\Controls_Manager;
use Elementor\Responsive_Control;
use Elementor\Group_Control_Image_Size;

defined( 'ABSPATH' ) || die();
class Easyel_Hr_Image_Scroll_Widget extends \Elementor\Widget_Base {


    public function get_name() {
        return 'eel-hr-image-scroll';
    }

    public function get_title() {
        return esc_html__( 'Horizontal ScrollTrigger', 'easy-elements-pro' );
    }

    public function get_icon() {
        return 'easyicon easyelIcon-image-horizontal-scroll';
    }

    public function get_categories() {
        return [ 'easyelements_category_pro' ];
    }

    public function get_keywords() {
        return [ 'image', 'scroll', 'horizontal', 'scrolltrigger' ];
    }

    public function get_style_depends() {
        return [
            'eel-hr-image-scroll',
        ];
    }

    protected function register_controls() {
        $this->start_controls_section(
            'section_images',
            [
               'label' => esc_html__( 'Choose Settings', 'easy-elements-pro' ),
               'tab' => Controls_Manager::TAB_CONTENT
            ]
        );

        $this->add_control(
            'strigger_type',
            [
                'label' => esc_html__( 'ScrollTrigger Type', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'type_one',
                'options' => [
                    'type_one' => esc_html__( 'Layout 01', 'easy-elements' ),
                    'type_two' => esc_html__( 'Layout 02', 'easy-elements' ),                   
                ],
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'content_type',
            [
                'label' => esc_html__( 'Select Type', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'image',
                'options' => [
                    'image' => esc_html__( 'Image', 'easy-elements' ),
                    'template' => esc_html__( 'Template', 'easy-elements' ),
                ],
            ]
        );
        
        $repeater->add_control(
            'image',
            [
                'label' => esc_html__('Image', 'easy-elements'),
                'type' => Controls_Manager::MEDIA,                
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'content_type' => 'image',
                ],
            ]
        );

        $repeater->add_control(
            'title',
            [
                'label' => esc_html__('Title', 'easy-elements'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => '',
                'placeholder' => esc_html__('Enter title here', 'easy-elements'),
                'condition' => [
                    'content_type' => 'image',
                ],
                'dynamic' => ['active' => true],
            ]
        );

        $repeater->add_control(
            'title_tag',
            [
                'label' => esc_html__('Title HTML Tag', 'easy-elements'),
                'type' => Controls_Manager::SELECT,
                'default' => 'h3',
                'options' => [
                    'h1' => esc_html__('H1', 'easy-elements'),
                    'h2' => esc_html__('H2', 'easy-elements'),
                    'h3' => esc_html__('H3', 'easy-elements'),
                    'h4' => esc_html__('H4', 'easy-elements'),
                    'h5' => esc_html__('H5', 'easy-elements'),
                    'h6' => esc_html__('H6', 'easy-elements'),
                ],
                'condition' => [
                    'content_type' => 'image',
                ],
            ]
        );

        $repeater->add_control(
            'link',
            [
                'label' => esc_html__('Link', 'easy-elements'),
                'type' => Controls_Manager::URL,
                'placeholder' => 'https://example.com',
                'condition' => [
                    'content_type' => 'image',
                ],
                'dynamic' => [ 'active' => true ],
            ]
        );

        $repeater->add_control(
            'template_id',
            [
                'label' => esc_html__('Select Template', 'easy-elements'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => $this->get_elementor_templates(),
                'default' => '',
                'condition' => [
                    'content_type' => 'template',
                ],
            ]
        );

        $this->add_control(
            'easy_image',
            [
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'title_field' => '{{{ image.url }}}',
                'default' => array_fill(0, 4, [
                    'image' => ['url' => Utils::get_placeholder_image_src()],
                ]),
            ]
        );

        $repeater2 = new Repeater();

        $repeater2->add_control(
            'content_type_2',
            [
                'label' => esc_html__( 'Select Type', 'easy-elements' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'image',
                'options' => [
                    'image' => esc_html__( 'Image', 'easy-elements' ),
                    'template' => esc_html__( 'Template', 'easy-elements' ),
                ],
            ]
        );

        $repeater2->add_control(
            'image_2',
            [
                'label' => esc_html__('Image', 'easy-elements'),
                'type' => Controls_Manager::MEDIA,                
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'content_type_2' => 'image',
                ],
            ]
        );

        $repeater->add_control(
            'title2',
            [
                'label' => esc_html__('Title', 'easy-elements'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => '',
                'placeholder' => esc_html__('Enter title here', 'easy-elements'),
                'condition' => [
                    'content_type_2' => 'image',
                ],
                'dynamic' => ['active' => true],
            ]
        );

        $repeater->add_control(
            'title_tag2',
            [
                'label' => esc_html__('Title HTML Tag', 'easy-elements'),
                'type' => Controls_Manager::SELECT,
                'default' => 'h3',
                'options' => [
                    'h1' => esc_html__('H1', 'easy-elements'),
                    'h2' => esc_html__('H2', 'easy-elements'),
                    'h3' => esc_html__('H3', 'easy-elements'),
                    'h4' => esc_html__('H4', 'easy-elements'),
                    'h5' => esc_html__('H5', 'easy-elements'),
                    'h6' => esc_html__('H6', 'easy-elements'),
                ],
                'condition' => [
                    'content_type' => 'image',
                ],
            ]
        );

        $repeater2->add_control(
            'link_2',
            [
                'label' => esc_html__('Link', 'easy-elements'),
                'type' => Controls_Manager::URL,
                'placeholder' => 'https://example.com',
                'condition' => [
                    'content_type_2' => 'image',
                ],
                'dynamic' => [ 'active' => true ],
            ]
        );

        $this->add_control(
            'easy_image_2',
            [
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater2->get_controls(),
                'title_field' => '{{{ image_2.url }}}',
                'default' => array_fill(0, 4, [
                    'image_2' => ['url' => Utils::get_placeholder_image_src()],
                ]),
                'condition' => [
                    'strigger_type' => 'type_two',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'image', 
                'default' => 'full',
            ]
        );
        
        $this->end_controls_section();

        $this->start_controls_section(
            'section_type_image',
            [
                'label' => esc_html__( 'Select Type: Image', 'easy-elements' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'image_size_width',
            [
                'label' => esc_html__('Width', 'easy-elements'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', '%'],
                'range' => [
                    'px' => [ 'min' => 0, 'max' => 1400 ],
                    'em' => [ 'min' => 0, 'max' => 30 ],
                    '%'  => [ 'min' => 0, 'max' => 100 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .per-item' => 'flex:0 0 {{SIZE}}{{UNIT}}; max-width: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'strigger_type' => ['type_one'],
                ],
            ]
        );

        $this->add_responsive_control(
            'image_size_width_two',
            [
                'label' => esc_html__('Width', 'easy-elements'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', '%'],
                'range' => [
                    'px' => [ 'min' => 0, 'max' => 1400 ],
                    'em' => [ 'min' => 0, 'max' => 30 ],
                    '%'  => [ 'min' => 0, 'max' => 100 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .per-item-gsap' => 'flex: 0 0 {{SIZE}}{{UNIT}}; max-width: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'strigger_type' => 'type_two',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_size_height',
            [
                'label' => esc_html__('Height', 'easy-elements'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', '%'],
                'range' => [
                    'px' => [ 'min' => 0, 'max' => 1400 ],
                    'em' => [ 'min' => 0, 'max' => 30 ],
                    '%'  => [ 'min' => 0, 'max' => 100 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .eel-per-img, {{WRAPPER}} .eel-per-img-gsap' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'fetchpriority',
            [
                'label' => __('Fetch Priority', 'easy-elements'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    ''      => __('Default', 'easy-elements'),
                    'high'  => __('High', 'easy-elements'),
                    'low'   => __('Low', 'easy-elements'),
                ],
                'default' => 'low',
            ]
        );

        $this->add_responsive_control(
            'image_margin',
            [
                'label' => esc_html__( 'Margin', 'easy-elements' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .per-item, {{WRAPPER}} .eel-gsap-marq-inner span' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'easy-elements' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .per-item, {{WRAPPER}} .eel-image-scroller, {{WRAPPER}} .eel-gsap-marq-inner span .eel-per-img-gsap' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_type_template',
            [
                'label' => esc_html__( 'Select Type: Template', 'easy-elements' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'background_per_item',
				'types' => [ 'classic', 'gradient', 'video' ],
				'selector' => '{{WRAPPER}} .per-item',
			]
		);

        $this->add_responsive_control(
            'image_margin_template',
            [
                'label' => esc_html__( 'Margin', 'easy-elements' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .per-item, .eel-gsap-marq-inner span' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_border_radius_template',
            [
                'label' => esc_html__( 'Border Radius', 'easy-elements' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .per-item, .eel-gsap-marq-inner span' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_size_width_template',
            [
                'label' => esc_html__('Width', 'easy-elements'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', '%'],
                'range' => [
                    'px' => [ 'min' => 0, 'max' => 1400 ],
                    'em' => [ 'min' => 0, 'max' => 30 ],
                    '%'  => [ 'min' => 0, 'max' => 100 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .per-item, .eel-gsap-marq-inner span' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_title_style',
            [
                'label' => esc_html__( 'Title Style', 'easy-elements' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
			'text_color',
			[
				'label' => esc_html__( 'Color', 'easy-elements' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .eel-image-trigger-title' => 'color: {{VALUE}}',
				],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'title_stroke',
				'selector' => '{{WRAPPER}} .eel-image-trigger-title',
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'selector' => '{{WRAPPER}} .eel-image-trigger-title',
			]
		);

        $this->add_responsive_control(
            'title_margin',
            [
                'label' => esc_html__( 'Margin', 'easy-elements' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .eel-image-trigger-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );        
        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        if ( empty( $settings['easy_image'] ) ) {
            return;
        }
        ?>
        <?php if ( $settings['strigger_type'] === 'type_one' ) { ?>
        <div class="eel-image-scroller">
            <div class="eel-scroll-image">
                <?php foreach ( $settings['easy_image'] as $item ) : ?>
                    <?php
                    $type = $item['content_type'] ?? 'image';
                    $fetchpriority = $settings['fetchpriority'] ?? 'auto';
                    ?>

                    <?php if ( $type === 'image' && ! empty( $item['image']['id'] || ! empty( $item['title'] )) ) :
                        $image_id = $item['image']['id'];
                        $image_size = $settings['image_size'] ?? 'full';
                        $image_data = wp_get_attachment_image_src($image_id, $image_size);
                        $alt   = get_post_meta($image_id, '_wp_attachment_image_alt', true);
                        $title = get_the_title($image_id);
                        $link  = $item['link']['url'] ?? '';
                        $target   = ! empty( $item['link']['is_external'] ) ? '_blank' : '';
                        $nofollow = ! empty( $item['link']['nofollow'] ) ? 'nofollow' : '';
                    ?>
                        <?php if ( $image_data || ! empty( $item['title'] )) : ?>
                            <div class="per-item <?php echo esc_attr($type); ?>">
                                <?php if ( $link ) : ?>
                                    <a href="<?php echo esc_url($link); ?>"
                                    target="<?php echo esc_attr($target); ?>"
                                    rel="<?php echo esc_attr($nofollow); ?>">
                                <?php endif; ?>
                                <?php if ( $image_data) : ?>
                                <img class="eel-per-img"
                                    src="<?php echo esc_url($image_data[0]); ?>"
                                    width="<?php echo esc_attr($image_data[1]); ?>"
                                    height="<?php echo esc_attr($image_data[2]); ?>"
                                    alt="<?php echo esc_attr($alt); ?>"
                                    title="<?php echo esc_attr($title); ?>"
                                    loading="lazy"
                                    decoding="async"
                                    fetchpriority="<?php echo esc_attr($fetchpriority); ?>">
                                <?php endif; ?>
                                    <?php if ( ! empty( $item['title'] ) ) :
                                        $tag = $item['title_tag'] ?? 'h3';
                                    ?>
                                        <<?php echo esc_attr($tag); ?> class="eel-image-trigger-title">
                                            <?php echo wp_kses_post($item['title']); ?>
                                        </<?php echo esc_attr($tag); ?>>
                                    <?php endif; ?>

                                <?php if ( $link ) : ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                    <?php elseif ( $type === 'template' && ! empty( $item['template_id'] ) ) : ?>
                        <div class="per-item eel-template-item">
                            <?php
                            echo \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $item['template_id'] );
                            ?>
                        </div>
                    <?php endif; ?>

                <?php endforeach; ?>
            </div>
        </div>
        <?php } elseif ( $settings['strigger_type'] === 'type_two' ) { ?>
            <div class="eel-gsap-marq-container">
                <div class="eel-gsap-marq-wrapper">
                    <div class="eel-gsap-marq-inner eel-gsap-marq-first">
                    <?php foreach ( $settings['easy_image'] as $item ) : ?>
                    <?php
                    $type = $item['content_type'] ?? 'image';
                    $fetchpriority = $settings['fetchpriority'] ?? 'auto';
                    ?>

                    <?php if ( $type === 'image' && ! empty( $item['image']['id'] || ! empty( $item['title'] )) ) :
                        $image_id = $item['image']['id'];
                        $image_size = $settings['image_size'] ?? 'full';
                        $image_data = wp_get_attachment_image_src($image_id, $image_size);
                        $alt   = get_post_meta($image_id, '_wp_attachment_image_alt', true);
                        $title = get_the_title($image_id);
                        $link  = $item['link']['url'] ?? '';
                        $target   = ! empty( $item['link']['is_external'] ) ? '_blank' : '';
                        $nofollow = ! empty( $item['link']['nofollow'] ) ? 'nofollow' : '';
                    ?>
                        <?php if ( $image_data || ! empty( $item['title'] )) : ?>
                            <span class="per-item-gsap <?php echo esc_attr($type); ?>">
                                <?php if ( $link ) : ?>
                                    <a href="<?php echo esc_url($link); ?>"
                                    target="<?php echo esc_attr($target); ?>"
                                    rel="<?php echo esc_attr($nofollow); ?>">
                                <?php endif; ?>
                                
                                <?php if ( $image_data) : ?>
                                    <img class="eel-per-img-gsap"
                                        src="<?php echo esc_url($image_data[0]); ?>"
                                        width="<?php echo esc_attr($image_data[1]); ?>"
                                        height="<?php echo esc_attr($image_data[2]); ?>"
                                        alt="<?php echo esc_attr($alt); ?>"
                                        title="<?php echo esc_attr($title); ?>"
                                        loading="lazy"
                                        decoding="async"
                                        fetchpriority="<?php echo esc_attr($fetchpriority); ?>">
                                <?php endif; ?>
                                    <?php if ( ! empty( $item['title'] ) ) :
                                        $tag = $item['title_tag'] ?? 'h3';
                                    ?>
                                        <<?php echo esc_attr($tag); ?> class="eel-image-trigger-title">
                                            <?php echo wp_kses_post($item['title']); ?>
                                        </<?php echo esc_attr($tag); ?>>
                                    <?php endif; ?>
                                <?php if ( $link ) : ?>
                                    </a>
                                <?php endif; ?>
                            </span>
                        <?php endif; ?>

                    <?php elseif ( $type === 'template' && ! empty( $item['template_id'] ) ) : ?>
                        <div class="per-item eel-template-item">
                            <?php
                            echo \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $item['template_id'] );
                            ?>
                        </div>
                    <?php endif; ?>
                    <?php endforeach; ?>
                    </div>
                    <div class="eel-gsap-marq-inner eel-gsap-marq-second">
                        <?php if ( ! empty( $settings['easy_image_2'] ) && $settings['strigger_type'] === 'type_two' ) : ?>
                            <?php foreach ( $settings['easy_image_2'] as $item ) : ?>
                                <?php
                                $type = $item['content_type_2'] ?? 'image';
                                $fetchpriority = $settings['fetchpriority'] ?? 'auto';
                                ?>

                                <?php if ( $type === 'image' && ! empty( $item['image_2']['id'] || ! empty( $item['title'] )) ) : 
                                    $image_id = $item['image_2']['id'];
                                    $image_size = $settings['image_size'] ?? 'full';
                                    $image_data = wp_get_attachment_image_src( $image_id, $image_size );
                                    $alt   = get_post_meta( $image_id, '_wp_attachment_image_alt', true );
                                    $title = get_the_title( $image_id );
                                    $link  = $item['link_2']['url'] ?? '';
                                    $target   = ! empty( $item['link_2']['is_external'] ) ? '_blank' : '';
                                    $nofollow = ! empty( $item['link_2']['nofollow'] ) ? 'nofollow' : '';
                                ?>
                                    <?php if ( $image_data ) : ?>
                                        <span class="per-item-gsap <?php echo esc_attr( $type ); ?>">
                                            <?php if ( $link ) : ?>
                                                <a href="<?php echo esc_url( $link ); ?>"
                                                target="<?php echo esc_attr( $target ); ?>"
                                                rel="<?php echo esc_attr( $nofollow ); ?>">
                                            <?php endif; ?>
                                            
                                            <?php if ( $image_data || ! empty( $item['title2'] ) ) : ?>
                                                <img class="eel-per-img-gsap"
                                                    src="<?php echo esc_url( $image_data[0] ); ?>"
                                                    width="<?php echo esc_attr( $image_data[1] ); ?>"
                                                    height="<?php echo esc_attr( $image_data[2] ); ?>"
                                                    alt="<?php echo esc_attr( $alt ); ?>"
                                                    title="<?php echo esc_attr( $title ); ?>"
                                                    loading="lazy"
                                                    decoding="async"
                                                    fetchpriority="<?php echo esc_attr( $fetchpriority ); ?>">
                                                <?php endif; ?>
                                                <?php if ( ! empty( $item['title2'] ) ) :
                                                    $tag = $item['title_tag2'] ?? 'h3';
                                                ?>
                                                    <<?php echo esc_attr($tag); ?> class="eel-image-trigger-title">
                                                        <?php echo wp_kses_post($item['title2']); ?>
                                                    </<?php echo esc_attr($tag); ?>>
                                                <?php endif; ?>
                                            <?php if ( $link ) : ?>
                                                </a>
                                            <?php endif; ?>
                                        </span>
                                    <?php endif; ?>

                                <?php elseif ( $type === 'template' && ! empty( $item['template_id_2'] ) ) : ?>
                                    <div class="per-item eel-template-item">
                                        <?php
                                        echo \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $item['template_id_2'] );
                                        ?>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php endif; ?>

                    </div>
                </div>
            </div>  
           <?php } ?>
        <?php
    }

    protected function get_elementor_templates() {
        $templates = [];

        $template_query = get_posts([
            'post_type'      => 'elementor_library',
            'numberposts'    => -1,
            'post_status'    => 'publish',
        ]);

        if ( ! empty( $template_query ) ) {
            foreach ( $template_query as $template ) {
                $templates[$template->ID] = $template->post_title;
            }
        }
        return $templates;
    }
} 
?>