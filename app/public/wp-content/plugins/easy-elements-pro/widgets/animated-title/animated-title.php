<?php
namespace EasyElements_Elementor\Pro\Widgets;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;
use Elementor\Group_Control_Background;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Easyel_Animated_Title_Widget extends \Elementor\Widget_Base {
	public function get_name() {
		return 'eel-animated-title';
	}

	public function get_title() {
		return __( 'Animated Title', 'easy-elements-pro' );
	}

	public function get_icon() {
		return 'easyicon easyelIcon-animated-title';
	}

	public function get_categories() {
		return [ 'easyelements_category_pro' ];
	}

	public function get_keywords() {
        return [ 'animated-title', 'heading', 'title', 'link', 'click', 'text' ];
    }

	public function get_style_depends() {
        return [
            'eel-animated-title',
        ];
    }


	protected function register_controls() {

		$this->start_controls_section(
			'content_section',
			[
				'label' => esc_html__('Heading Settings', 'easy-elements-pro'),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'title',
			[
				'label'       => esc_html__('Title', 'easy-elements-pro'),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => esc_html__('Heading Here', 'easy-elements-pro'),
				'label_block' => true,
				'description' => esc_html__('You can highlight part of the text using double curly brackets. Example: Heading {{Here}} will highlight "Here".', 'easy-elements-pro'),
			]
		);

		$this->add_control(
			'animation_type',
			[
				'label'   => esc_html__( 'Animation Type', 'easy-elements-pro' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'split-text',
				'options' => [
					'characters'            		=> esc_html__( 'Characters (Slide In)', 'easy-elements-pro' ),
					'split-text'            		=> esc_html__( 'Split Letters', 'easy-elements-pro' ),
					'split-words'           		=> esc_html__( 'Split Words (Up)', 'easy-elements-pro' ),
					'split-lines'           		=> esc_html__( 'Split Lines (Bottom)', 'easy-elements-pro' ),
					'split-lines-bottom-v2' 		=> esc_html__( 'Split Lines (Bottom v2)', 'easy-elements-pro' ),
					'split-lines-left'      		=> esc_html__( 'Split Lines (Left v1)', 'easy-elements-pro' ),
					'split-lines-leftv2'    		=> esc_html__( 'Split Lines (Left v2)', 'easy-elements-pro' ),
					'split-lines-up'        		=> esc_html__( 'Split Lines (Up)', 'easy-elements-pro' ),
					'text-reveal'           		=> esc_html__( 'Text Reveal (Chars Fade In)', 'easy-elements-pro' ),
					'text-word'             		=> esc_html__( 'Text Word (Rotate Up)', 'easy-elements-pro' ),
					'text-bounce'           		=> esc_html__( 'Text Bounce', 'easy-elements-pro' ),
					'typewriter'            		=> esc_html__( 'Typewriter Effect', 'easy-elements-pro' ),
					'words-slide-up'  				=> esc_html__( 'Words Slide Up', 'easy-elements-pro' ),
					'words-rotate-in'       		=> esc_html__( 'Words Rotate In', 'easy-elements-pro' ),					
					'text-reveal-scroll-1'  		=> esc_html__( 'Text Reveal Scroll', 'easy-elements-pro' ),
					'text-reveal-scroll-2'  		=> esc_html__( 'Text Reveal Up', 'easy-elements-pro' ),
					'text-fade-upscroll'          	=> esc_html__( 'Text Fade Up', 'easy-elements-pro' ),
            		'text-zoom-in'          		=> esc_html__( 'Text Zoom In', 'easy-elements-pro' ),
					'text-3d-effect'          => esc_html__( 'Text 3D Effect', 'easy-elements-pro' ), 			
				],
			]
		);

		$this->add_control(
			'text_3d_direction',
			[
				'label' => __( '3D Direction', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'top',
				'options' => [
					'top'    => __( 'Top → Front', 'easy-elements-pro' ),
					'bottom' => __( 'Bottom → Front', 'easy-elements-pro' ),
					'left'   => __( 'Left → Front', 'easy-elements-pro' ),
					'right'  => __( 'Right → Front', 'easy-elements-pro' ),
				],
				'condition' => [
					'animation_type' => 'text-3d-effect',
				],
			]
		);

		$this->add_control(
			'text_3d_duration',
			[
				'label' => __( '3D Animation Duration (seconds)', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::NUMBER,
				'default' => 2,
				'step' => 0.1,
				'condition' => [
					'animation_type' => 'text-3d-effect',
				],
			]
		);

		$this->add_control(
		    'link',
		    [
		        'label' => __( 'Link', 'easy-elements-pro' ),
		        'type' => \Elementor\Controls_Manager::URL,
		        'placeholder' => 'https://your-link.com',
		        'default' => [
		            'url' => '',
		            'is_external' => false,
		            'nofollow' => false,
		        ],
		        'show_external' => true,
		        'description' => esc_html__( 'Set a URL to make the heading clickable. Supports opening in a new tab and nofollow attribute.', 'easy-elements-pro' ),
		    ]
		);

		$this->add_control(
			'title_tag',
			[
				'label'   => esc_html__('Select Tag', 'easy-elements-pro'),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => [
					'h1' => 'H1',
					'h2' => 'H2',
					'h3' => 'H3',
					'h4' => 'H4',
					'h5' => 'H5',
					'h6' => 'H6',
					'span' => 'span',
					'p' => 'p',
					'div' => 'div',
				],
			]
		);

		$this->add_responsive_control(
			'align',
			[
				'label'     => esc_html__('Alignment', 'easy-elements-pro'),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left' => [
						'title' => esc_html__('Left', 'easy-elements-pro'),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__('Center', 'easy-elements-pro'),
						'icon'  => 'eicon-text-align-center',
					],
					'right' => [
						'title' => esc_html__('Right', 'easy-elements-pro'),
						'icon'  => 'eicon-text-align-right',
					],
					'justify' => [
						'title' => esc_html__('Justify', 'easy-elements-pro'),
						'icon'  => 'eicon-text-align-justify',
					],
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .eel-animated-title' => 'text-align: {{VALUE}}',
					'{{WRAPPER}} .image-heading' => 'justify-content: {{VALUE}}',
				],
			]
		);
		$this->end_controls_section();

		
		$this->start_controls_section(
			'section_animation',
			[
				'label' => esc_html__('Animation Settings', 'easy-elements-pro'),
				'tab'   => Controls_Manager::TAB_CONTENT,
				'condition' => [
					'animation_type!' => 'text-3d-effect',
				],
			]
		);

		$this->add_control(
			'fill_ease_characters',
			[
				'label'   => esc_html__( 'Ease', 'easy-elements-pro' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'power4',
				'placeholder' => 'power4',
				'options' => [
					'none'         => esc_html__( 'Linear', 'easy-elements-pro' ),
					'sine.out'     => esc_html__( 'Sine Out', 'easy-elements-pro' ),
					'sine.inOut'   => esc_html__( 'Sine In Out', 'easy-elements-pro' ),
					'power1.out'   => esc_html__( 'Power1 Out', 'easy-elements-pro' ),
					'power2.out'   => esc_html__( 'Power2 Out', 'easy-elements-pro' ),
					'power3.out'   => esc_html__( 'Power3 Out', 'easy-elements-pro' ),
					'power4'       => esc_html__( 'Power4', 'easy-elements-pro' ),
					'back.out(1.7)' => esc_html__( 'Back Out (1.7)', 'easy-elements-pro' ),
					'back.out(2)'   => esc_html__( 'Back Out (2)', 'easy-elements-pro' ),
					'bounce.out'    => esc_html__( 'Bounce Out', 'easy-elements-pro' ),
					'Back.easeOut'  => esc_html__( 'Back easeOut', 'easy-elements-pro' ),
				],
				'condition' => [
					'animation_type!' => ['text-reveal-scroll-1'],
				],
			]
		);


		$this->add_control(
			'fill_ease',
			[
				'label' => esc_html__( 'Ease', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'Power2.out',
				'placeholder' => 'Power2.out',
				'options' => [
					'none'        => esc_html__( 'Linear', 'easy-elements-pro' ),
					'sine.out'    => esc_html__( 'Sine Out', 'easy-elements-pro' ),
					'power1.out'  => esc_html__( 'Power1 Out', 'easy-elements-pro' ),
					'power2.out'  => esc_html__( 'Power2 Out', 'easy-elements-pro' ),
					'Power2.out'  => esc_html__( 'Power2 Out', 'easy-elements-pro' ),
				],
				'condition' => [
					'animation_type' => ['text-reveal-scroll-1'],
				],
			]
		);

		$this->add_control(
			'fill_stagger',
			[
				'label' => __( 'Stagger', 'easy-elements-pro' ),
				'type'  => \Elementor\Controls_Manager::NUMBER,
				'step'  => 0.01,
				'placeholder' => 0.35,
			]
		);

		$this->add_control(
			'fill_scrub',
			[
				'label' => __( 'Duration', 'easy-elements-pro' ),
				'type'  => \Elementor\Controls_Manager::NUMBER,
				'step'  => 0.1,
				'placeholder' => 1.6,
			]
		);

		$this->add_control(
			'scroll_start',
			[
				'label' => __( 'Scroll Start', 'easy-elements-pro' ),
				'type'  => \Elementor\Controls_Manager::TEXT,
				'placeholder' => 'top 70%',
			]
		);

		$this->add_control(
			'scroll_end',
			[
				'label' => __( 'Scroll End', 'easy-elements-pro' ),
				'type'  => \Elementor\Controls_Manager::TEXT,
				'placeholder' => 'top 15%',
			]
		);

		$this->end_controls_section();
		
		// Heading
		$this->start_controls_section(
			'section_heading_style',
			[
				'label' => esc_html__('Style', 'easy-elements-pro'),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'show_gradient_title',
			[
				'label' => esc_html__( 'Gradient', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'easy-elements-pro' ),
				'label_off' => esc_html__( 'Hide', 'easy-elements-pro' ),
				'return_value' => 'yes',
				'default' => '',
			]
		);

		$this->add_control(
			'show_stroke_title',
			[
				'label' => esc_html__( 'Stroke', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'easy-elements-pro' ),
				'label_off' => esc_html__( 'Hide', 'easy-elements-pro' ),
				'return_value' => 'yes',
				'default' => '',
			]
		);

		$this->add_control(
			'title_color',
			[
				'label'     => esc_html__('Color', 'easy-elements-pro'),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .eel-animated-title .e-e-title' => 'color: {{VALUE}};',
				],
				'condition' => [
					'show_gradient_title' => '',
					'show_stroke_title'   => '',
					'animation_type!' => ['text-reveal-scroll-1', 'text-reveal-scroll-2'],
				],
			]
		);

		
		$this->add_control(
			'title_color_dd',
			[
				'label'     => esc_html__('Foreground Color', 'easy-elements-pro'),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffaa00',
				'condition' => [
					'animation_type' => ['text-reveal-scroll-1', 'text-reveal-scroll-2'],
				],
			]
		);

		$this->add_control(
			'title_bg_color',
			[
				'label'     => esc_html__('Background Color', 'easy-elements-pro'),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#121212',
				'condition' => [
					'animation_type' => ['text-reveal-scroll-1', 'text-reveal-scroll-2'],
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'label'    => esc_html__('Title Typography', 'easy-elements-pro'),
				'selector' => '{{WRAPPER}} .eel-animated-title .e-e-title',
			]
		);
		$this->add_control(
			'title_opacity',
			[
				'label'     => esc_html__('Opacity', 'easy-elements-pro'),
				'type'      => Controls_Manager::SLIDER,
				'selectors' => [
					'{{WRAPPER}} .eel-animated-title .e-e-title' => 'opacity: {{SIZE}};',
				],
				'default'     => [
		            'size' => 1,
		            'unit' => 'px',
		        ],
				'condition' => [
					'show_stroke_title' => 'yes',
				],
			]
		);

		$this->add_control(
		    'title_text_stroke',
		    [
		        'label'       => esc_html__('Stroke Width', 'easy-elements-pro'),
		        'type'        => Controls_Manager::SLIDER,
		        'selectors'   => [
		            '{{WRAPPER}} .eel-animated-title .e-e-title' => '-webkit-text-stroke-width: {{SIZE}}{{UNIT}};',
		        ],
		        'default'     => [
		            'size' => 0,
		            'unit' => 'px',
		        ],
				'condition' => [
					'show_stroke_title' => 'yes',
				],
		    ]
		);

		$this->add_control(
		    'title_text_stroke_color',
		    [
		        'label'     => esc_html__('Stroke Color', 'easy-elements-pro'),
		        'type'      => Controls_Manager::COLOR,
		        'selectors' => [
		            '{{WRAPPER}} .eel-animated-title .e-e-title' => '-webkit-text-stroke-color: {{VALUE}};',
		        ],
		        'condition' => [
					'show_stroke_title' => 'yes',
				],
		    ]
		);

		// Text Shadow
		$this->add_group_control(
		    \Elementor\Group_Control_Text_Shadow::get_type(),
		    [
		        'name'     => 'title_text_shadow',
		        'label'    => esc_html__('Text Shadow', 'easy-elements-pro'),
		        'selector' => '{{WRAPPER}} .eel-animated-title .e-e-title',
		    ]
		);
		
		$this->add_responsive_control(
			'title_margin',
			[
				'label'      => __( 'Margin', 'easy-elements-pro' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .eel-animated-title .e-e-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .eel-animated-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
	
		$this->end_controls_section();

		// Heading
		$this->start_controls_section(
			'section_gradient_heading_style',
			[
				'label' => esc_html__('Gradient', 'easy-elements-pro'),
				'tab'   => Controls_Manager::TAB_STYLE,
				'condition' => [
					'show_gradient_title' => 'yes',
				], 
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'title_gradient_color',  
				'label'     => __( 'Title Color', 'easy-elements-pro' ),
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .eel-animated-title .e-e-title.e-e-gradient-title, {{WRAPPER}} .e-e-gradient-title div, {{WRAPPER}} .e-e-title.eel-gradient-title div, {{WRAPPER}} .e-e-title.eel-gradient-title',
				
			]
		);
	
		$this->end_controls_section();


		// Highlight
		$this->start_controls_section(
			'section_highlight_style',
			[
				'label' => esc_html__('Highlight Title', 'easy-elements-pro'),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_control(
			'highlight_color',
			[
				'label'     => esc_html__('Color', 'easy-elements-pro'),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .eel-animated-title .e-e-title span' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'highlight_typography',
				'label'    => esc_html__('Highlight Typography', 'easy-elements-pro'),
				'selector' => '{{WRAPPER}} .eel-animated-title .e-e-title span',
			]
		);	
		$this->end_controls_section();
	}


	protected function render() {
		$settings = $this->get_settings_for_display();
		$stagger = $settings['fill_stagger'] ?? '';
		$scrub   = $settings['fill_scrub'] ?? '';
		$start   = $settings['scroll_start'] ?? '';
		$end     = $settings['scroll_end'] ?? '';
		$fill_ease = $settings['fill_ease'] ?? '';
		$fill_ease_characters = $settings['fill_ease_characters'] ?? '';

		// Tag
		$tag = !empty($settings['title_tag']) ? $settings['title_tag'] : 'h2';
		$allowed_tags = ['h1','h2','h3','h4','h5','h6','div','span','p'];
		$tag = in_array(strtolower($tag), $allowed_tags, true) ? strtolower($tag) : 'div';

		// Wrap dynamic parts of title in <span>
		$title = preg_replace_callback('/\{\{(.*?)\}\}/', function($matches) {
			return '<span>' . esc_html(trim($matches[1])) . '</span>';
		}, $settings['title']);

		// Add link if provided
		if (!empty($settings['link']['url'])) {
			$this->add_link_attributes('title_link', $settings['link']);
			$title = sprintf(
				'<a %s>%s</a>',
				$this->get_render_attribute_string('title_link'),
				$title
			);
		}

		// Animation & colors
		$animation = !empty($settings['animation_type']) ? $settings['animation_type'] : '';
		$bg_color = !empty($settings['title_bg_color']) ? $settings['title_bg_color'] : '#121212';
		$fg_color = !empty($settings['title_color_dd']) ? $settings['title_color_dd'] : '#ffaa00';

		// Gradient & Stroke classes
		$extra_classes = '';
		if (!empty($settings['show_gradient_title'])) {
			$extra_classes .= ' eel-gradient-title';
		}
		if (!empty($settings['show_stroke_title'])) {
			$extra_classes .= ' eel-stroke-title';
		}

		// Unique ID (optional, can be used in JS)
		$unique_id = 'eel-heading-' . $this->get_id();
		$this->add_inline_editing_attributes( 'title' );
		?>

		<div class="eel-animated-title <?php echo esc_attr($animation); ?>" 
			id="<?php echo esc_attr($unique_id); ?>"
			<?php if(!empty($animation)) : ?>
				data-eel-animation="<?php echo esc_attr($animation); ?>" 
				data-bg-color="<?php echo esc_attr($bg_color); ?>" 
				data-fg-color="<?php echo esc_attr($fg_color); ?>"
				data-fill-stagger="<?php echo esc_attr($stagger); ?>"
				data-fill-scrub="<?php echo esc_attr($scrub); ?>"
				data-scroll-start="<?php echo esc_attr($start); ?>"
				data-scroll-end="<?php echo esc_attr($end); ?>"
				data-fill-ease="<?php echo esc_attr( $fill_ease ); ?>"
				data-fill-ease-chars="<?php echo esc_attr( $fill_ease_characters ); ?>"
			<?php endif; ?>
			>
			<?php if (!empty($title)) : ?>
				<<?php echo esc_html($tag); ?> class="e-e-title elementor-inline-editing <?php echo esc_attr($extra_classes); ?>" <?php 
					// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					echo $this->get_render_attribute_string( 'title' ); ?>>
					<?php echo wp_kses_post($title); ?>
				</<?php echo esc_html($tag); ?>>
			<?php endif; ?>
		</div>
		<?php
	}
}
?>