<?php
namespace EasyElements_Elementor\Pro\Widgets;
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Group_Control_Typography;
use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || die();

class Easyel_title_scrolltrigger_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'eel-content-scroll';
    }

    public function get_title() {
        return esc_html__( 'Content ScrollTrigger', 'easy-elements-pro' );
    }

    public function get_icon() {
        return 'easyicon easyelIcon-title-scrolltrigger';
    }

    public function get_categories() {
        return [ 'easyelements_category_pro' ];
    }

    public function get_style_depends() {
        return [
            'eel-content-scroll',
        ];
    }

    protected function register_controls() {

        // Content Section
        $this->start_controls_section(
            'section_titles',
            [
               'label' => esc_html__( 'Content Settings', 'easy-elements-pro' ),
               'tab' => Controls_Manager::TAB_CONTENT
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'title',
            [
                'label' => esc_html__('Title', 'easy-elements-pro'),
                'type' => Controls_Manager::TEXT,
                'default' => 'Business',
                'placeholder' => esc_html__('Enter your single word', 'easy-elements-pro'),
                'description' => esc_html__('Please enter only a single word. Multi-word titles are not allowed.', 'easy-elements-pro'),
                'dynamic' => ['active' => true],
            ]
        );


        $repeater->add_control(
            'title_tag',
            [
                'label' => esc_html__('Title HTML Tag', 'easy-elements-pro'),
                'type' => Controls_Manager::SELECT,
                'default' => 'h3',
                'options' => [
                    'h1' => 'H1',
                    'h2' => 'H2',
                    'h3' => 'H3',
                    'h4' => 'H4',
                    'h5' => 'H5',
                    'h6' => 'H6',
                ],
            ]
        );

        $repeater->add_control(
            'title_color',
            [
                'label' => esc_html__('Title Color', 'easy-elements-pro'),
                'type' => Controls_Manager::COLOR,
            ]
        );

        $this->add_control(
            'titles',
            [
                'label' => esc_html__('Title Items', 'easy-elements-pro'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'title_field' => '{{{ title }}}',
                'default' => [
                    ['title' => 'Business'],
                    ['title' => 'Consulting'],
                    ['title' => 'Mission'],
                    ['title' => 'Vision'],
                    ['title' => 'Company'],
                    ['title' => 'Values'],
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section
        $this->start_controls_section(
            'section_title_style',
            [
                'label' => esc_html__( 'Title Style', 'easy-elements-pro' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
			'title_color',
			[
				'label' => esc_html__( 'Color', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .eel-trigger-title' => 'color: {{VALUE}}',
				],
			]
		);

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'selector' => '{{WRAPPER}} .eel-trigger-title',
            ]
        );

        $this->add_responsive_control(
            'word_spacing',
            [
                'label' => esc_html__( 'Word Spacing', 'easy-elements-pro' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ '' ],
                'range' => [
                    '' => [
                        'min' => -5,
                        'max' => 5,
                        'step' => 0.01,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .eel-trigger-title' => 'transform: scale({{SIZE}});',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        if ( empty( $settings['titles'] ) ) return;
        ?>
        <div class="eel-gsap-marksc-scrolling-text eel-hr-image-scroll">
            <div class="eel-gsap-marksc-rail">
                <?php foreach ( $settings['titles'] as $item ) : 
                    $tag = $item['title_tag'] ?? 'h3';
                    $color = $item['title_color'] ?? '';
                    $title = $item['title'] ?? '';
                    $style_attr = $color ? ' style="color:' . esc_attr($color) . ';"' : '';
                ?>
                    <div class="eel-gsap-marksc-rails-item">
                        <<?php echo esc_attr($tag); ?> class="eel-trigger-title" <?php echo $style_attr; ?>>
                            <?php echo wp_kses_post($title); ?>
                        </<?php echo esc_attr($tag); ?>>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
    }
}
?>
