<?php
namespace EasyElements_Elementor\Pro\Widgets;
use Elementor\Utils;
use Elementor\Icons_Manager;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Core\Kits\Documents\Tabs\Global_Colors;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;
if ( ! defined( 'ABSPATH' ) ) exit;

class Easy_Elements_TOC_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'easy-elements-toc';
	}

	public function get_title() {
		return __( 'Table of Content', 'easy-elements-pro' );
	}

	public function get_icon() {
        return 'easyicon easyelIcon-pricing-list';
    }

    public function get_categories() {
        return [ 'easyelements_category_pro' ];
    }

	public function get_script_depends() {
		return [ 'easy-elements-toc' ];
	}

	public function get_style_depends() {
		return [ 'easy-elements-toc' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'content_section',
			[
				'label' => __( 'Table of Content', 'easy-elements-pro' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

        $this->add_control(
			'heading_title',
			[
				'label' => esc_html__( 'Heading Title', 'easy-elements-pro' ),
				'type' => Controls_Manager::TEXT,
				'dynamic' => [
					'active' => true,
				],
				'label_block' => true,
				'default' => esc_html__( 'Table of Contents', 'easy-elements-pro' ),
			]
		);

        $this->add_control(
			'title_tag',
			[
				'label'   => esc_html__('Heading Tag', 'easy-elements-pro'),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => [
					'h1' => 'H1',
					'h2' => 'H2',
					'h3' => 'H3',
					'h4' => 'H4',
					'h5' => 'H5',
					'h6' => 'H6',
					'div' => 'div',
				],
			]
		);

		$this->add_control(
			'content_selector',
			[
				'label'       => __( 'Content Selector', 'easy-elements-pro' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'ai'          => [
					'active' => false, 
				],
				'description' => __(
					'Only headings (H1–H6) inside this selector will be scanned. Headings outside this container will be ignored. 
		Leave empty to scan the entire page. Example: main, section, aside, #post-content, .entry-content',
					'easy-elements-pro'
				),
			]
		);

		$this->add_control(
			'heading_not_found',
			[
				'label' => esc_html__( 'Heading not found message', 'easy-elements-pro' ),
				'type' => Controls_Manager::TEXT,
				'dynamic' => [
					'active' => true,
				],
				'label_block' => true,
				'default' => esc_html__( 'No headings found in this content.', 'easy-elements-pro' ),
			]
		);


        $this->start_controls_tabs( 'easyel_tag_include', [ 'separator' => 'before' ] );

		$this->start_controls_tab( 'tag_include',
			[
				'label' => esc_html__( 'Include Tags', 'easy-elements-pro' ),
			]
		);

		$this->add_control(
			'easyel_inc_tags',
			[
				'label' => esc_html__( 'Anchors By Tags', 'easy-elements-pro' ),
				'type' => Controls_Manager::SELECT2,
				'multiple' => true,
				'default' => [ 'h2', 'h3', 'h4', 'h5', 'h6' ],
				'options' => [
					'h1' => 'H1',
					'h2' => 'H2',
					'h3' => 'H3',
					'h4' => 'H4',
					'h5' => 'H5',
					'h6' => 'H6',
				],
				'label_block' => true,
				'frontend_available' => true,
			]
		);


		$this->end_controls_tab(); // include

		$this->start_controls_tab( 'tags_exclude',
			[
				'label' => esc_html__( 'Exclude Tags', 'easy-elements-pro' ),
			]
		);

		$this->add_control(
			'easyel_tag_exclude_selector',
			[
				'label' => esc_html__( 'Anchors By Selector', 'easy-elements-pro' ),
				'type' => Controls_Manager::TEXT,
				'description' => sprintf(
					/* translators: %s: list of example selectors */
					esc_html__( 'Headings (H1–H6) inside these selectors will be excluded from the TOC. Example: %s. Use this to skip headings in headers, footers,#side-bar, .custom-section or specific sections.', 'easy-elements-pro' ),
					'<code>header, footer, #sidebar, .related-posts</code>'
				),
				'default' => [],
				'label_block' => true,
				'frontend_available' => true,
				'ai' => [
					'active' => false,
				],
			]
		);

		$this->end_controls_tab(); 

		$this->end_controls_tabs(); 

        $this->add_control(
			'easyel_list_view',
			[
				'label' => esc_html__( 'List View', 'easy-elements-pro' ),
				'type' => Controls_Manager::SELECT,
				'multiple' => false,
				'default' =>  'bullet',
				'options' => [
					'number' => 'Number',
					'bullet' => 'Bullet',
				],
				'frontend_available' => true,
			]
		);

		$this->add_control(
			'icon',
			[
				'label' => esc_html__( 'Icon', 'easy-elements-pro' ),
				'type' => Controls_Manager::ICONS,
				'default' => [
					'value' => 'fas fa-circle',
					'library' => 'fa-solid',
				],
				'recommended' => [
					'fa-solid' => [
						'circle',
						'dot-circle',
						'square-full',
					],
					'fa-regular' => [
						'circle',
						'dot-circle',
						'square-full',
					],
				],
				'condition' => [
					'easyel_list_view' => 'bullet',
				],
				'skin' => 'inline',
				'label_block' => false,
				'exclude_inline_options' => [ 'svg' ],
				'frontend_available' => true,
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'advanced_settings',
			[
				'label' => __( 'Advanced Settings', 'easy-elements-pro' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'hierarchical_on',
			[
				'label' => esc_html__( 'Hierarchical Enable', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'easy-elements-pro' ),
				'label_off' => esc_html__( 'Hide', 'easy-elements-pro' ),
				'return_value' => 'yes',
				'default' => 'yes',
			]
		);

		$this->add_control(
			'toggle_enable',
			[
				'label' => esc_html__( 'Toggle Enable', 'easy-elements-pro' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'easy-elements-pro' ),
				'label_off' => esc_html__( 'Hide', 'easy-elements-pro' ),
				'return_value' => 'yes',
				'default' => 'yes',
				'frontend_available' => true,
			]
		);

		$this->add_control(
			'collapse_enable',
			[
				'label'   => esc_html__('Collapse Device', 'easy-elements-pro'),
				'type'    => Controls_Manager::SELECT,
				'default' => 'tablet',
				'prefix_class' => 'easyelements-toc--minimized-on-',
				'options' => [
					'mobile' => 'Mobile < 767',
					'tablet' => 'Tablet < 1024',
					'desktop' => 'Desktop or smaller',
				],
				'frontend_available' => true,
				'render_type' => 'template',
				'condition' => [
					'toggle_enable' => 'yes',
				],
			]
		);

		$this->add_control(
			'expand_icon',
			[
				'label' => esc_html__( 'Toggle Down Icon', 'easy-elements-pro' ),
				'type' => Controls_Manager::ICONS,
				'default' => [
					'value' => 'fas fa-chevron-down',
					'library' => 'fa-solid',
				],
				'recommended' => [
					'fa-solid' => [
						'chevron-down',
						'angle-down',
						'angle-double-down',
						'caret-down',
						'caret-square-down',
					],
					'fa-regular' => [
						'caret-square-down',
					],
				],
				'skin' => 'inline',
				'label_block' => false,
				'condition' => [
					'toggle_enable' => 'yes',
				],
			]
		);

		$this->add_control(
			'collapse_icon',
			[
				'label' => esc_html__( 'Toggle Up Icon', 'easy-elements-pro' ),
				'type' => Controls_Manager::ICONS,
				'default' => [
					'value' => 'fas fa-chevron-up',
					'library' => 'fa-solid',
				],
				'recommended' => [
					'fa-solid' => [
						'chevron-up',
						'angle-up',
						'angle-double-up',
						'caret-up',
						'caret-square-up',
					],
					'fa-regular' => [
						'caret-square-up',
					],
				],
				'skin' => 'inline',
				'label_block' => false,
				'condition' => [
					'toggle_enable' => 'yes',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
            'box_wrapper',
            [
                'label' => esc_html__( 'Wrapper Box', 'easy-elements-pro' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'box_area_bg_color',
            [
                'label' => esc_html__( 'Background Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easy-elements-toc-widget' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'box_area_border',
                'selector' => '{{WRAPPER}} .easy-elements-toc-widget',
            ]
        );

        $this->add_responsive_control(
            'box_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .easy-elements-toc-widget' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'box_area_padding',
            [
                'label' => esc_html__( 'Padding', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .easy-elements-toc__body-inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'box_shadow',
				'selector' => '{{WRAPPER}} .easy-elements-toc-widget',
			]
		);

        $this->end_controls_section();

		$this->start_controls_section(
            'box_heading_section',
            [
                'label' => esc_html__( 'Heading Area', 'easy-elements-pro' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

		$this->add_responsive_control(
			'heading_alignment',
			[
				'label' => esc_html__( 'Alignment', 'easy-elements-pro' ),
				'type'  => Controls_Manager::CHOOSE,
				'default' => 'left',
				'options' => [
					'left' => [
						'title' => esc_html__( 'Left', 'easy-elements-pro' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'easy-elements-pro' ),
						'icon'  => 'eicon-text-align-center',
					],
					'right' => [
						'title' => esc_html__( 'Right', 'easy-elements-pro' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'toggle' => true,
				'selectors' => [
					'{{WRAPPER}} .easy-elements-toc__header' => 'text-align: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'icon_heading_gap',
			[
				'label' => esc_html__( 'Gap', 'easy-elements-pro' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem', 'vw', 'custom' ],
				'range' => [
					'px' => [
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .easy-elements-toc__header' => 'column-gap: {{SIZE}}{{UNIT}};',
				],
				'condition' => [
					'toggle_enable' => 'yes',
				],
			]
		);

		$this->add_control(
            'box_heading_bg_color',
            [
                'label' => esc_html__( 'Background Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easy-elements-toc__header' => 'background-color: {{VALUE}}',
                ],
            ]
        );

		$this->add_control(
            'box_heading_text_color',
            [
                'label' => esc_html__( 'Text Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easy-elements-toc__title' => 'color: {{VALUE}}',
                ],
            ]
        );

		$this->add_responsive_control(
			'border_bottom_width',
			[
				'label' => esc_html__( 'Border bottom width', 'easy-elements-pro' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem', 'vw', 'custom' ],
				'range' => [
					'px' => [
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .easy-elements-toc__header' => 'border-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
            'border_bottom_color',
            [
                'label' => esc_html__( 'Bottom Border Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easy-elements-toc__header' => 'border-color: {{VALUE}}',
                ],
            ]
        );


		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'selector' => '{{WRAPPER}} .easy-elements-toc__title',
				'global' => [
					'default' => Global_Typography::TYPOGRAPHY_TEXT,
				],
			]
		);

		$start = is_rtl() ? 'right' : 'left';
		$end = is_rtl() ? 'left' : 'right';

		$this->add_responsive_control(
			'toggle_button_position',
			[
				'label' => esc_html__( 'Icon Position', 'easy-elements-pro' ),
				'type' => Controls_Manager::CHOOSE,
				'options' => [
					'row-reverse' => [
						'title' => esc_html__( 'Start', 'easy-elements-pro' ),
						'icon' => "eicon-h-align-$start",
					],
					'row' => [
						'title' => esc_html__( 'End', 'easy-elements-pro' ),
						'icon' => "eicon-h-align-$end",
					],
				],
				'default' => 'row',
				'toggle' => false,
				'selectors' => [
					'{{WRAPPER}} .easy-elements-toc__header' => 'flex-direction: {{VALUE}};',
				],
				'condition' => [
					'toggle_enable' => 'yes',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
            'list_item_section',
            [
                'label' => esc_html__( 'List Item', 'easy-elements-pro' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

		$this->add_responsive_control(
			'body_max_heigit_size',
			[
				'label' => esc_html__( 'Max Height', 'easy-elements-pro' ),
				'type'  => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range' => [
					'px' => [
						'min' => 50,
						'max' => 2000,
					],
					'%' => [
						'min' => 10,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .easy-elements-toc__body' => 'max-height: {{SIZE}}{{UNIT}} !important; overflow-y: auto;',
				],
			]
		);


		$this->add_control(
			'toc_item_color',
			[
				'label' => esc_html__( 'Text Color', 'easy-elements-pro' ),
				'type'  => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easy-elements-toc-widget li.easy-elements-toc__item > a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name'     => 'toc_item_typography',
				'selector' => '{{WRAPPER}} .easy-elements-toc-widget li.easy-elements-toc__item > a',
			]
		);

		$this->add_control(
			'toc_item_text_decoration',
			[
				'label' => esc_html__( 'Text Decoration', 'easy-elements-pro' ),
				'type'  => Controls_Manager::SELECT,
				'default' => 'none',
				'options' => [
					'none'      => esc_html__( 'None', 'easy-elements-pro' ),
					'underline' => esc_html__( 'Underline', 'easy-elements-pro' ),
					'overline'  => esc_html__( 'Overline', 'easy-elements-pro' ),
					'line-through' => esc_html__( 'Line Through', 'easy-elements-pro' ),
				],
				'selectors' => [
					'{{WRAPPER}} .easy-elements-toc-widget li.easy-elements-toc__item > a' => 'text-decoration: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'toc_item_hover_color',
			[
				'label' => esc_html__( 'Hover Color', 'easy-elements-pro' ),
				'type'  => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easy-elements-toc-widget li.easy-elements-toc__item > a:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'toc_item_active_color',
			[
				'label' => esc_html__( 'Active Color', 'easy-elements-pro' ),
				'type'  => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easy-elements-toc-widget.number li.easy-elements-toc__item > .easy-elements-toc__link.easyel-toc-is-active' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'toc_marker_divider',
			[
				'type' => Controls_Manager::DIVIDER,
			]
		);

		$this->add_responsive_control(
			'toc_marker_size',
			[
				'label' => esc_html__( 'Marker Size', 'easy-elements-pro' ),
				'type'  => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range' => [
					'px' => [
						'min' => 4,
						'max' => 30,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .easy-elements-toc__icon-container svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .easy-elements-toc-widget.number li.easy-elements-toc__item > a::before' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'toc_marker_color',
			[
				'label' => esc_html__( 'Marker Color', 'easy-elements-pro' ),
				'type'  => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .easy-elements-toc__icon-container svg' => 'fill: {{VALUE}};',
					'{{WRAPPER}} .easy-elements-toc-widget.number li.easy-elements-toc__item > a::before' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'toc_marker_spacing',
			[
				'label' => esc_html__( 'Marker Spacing', 'easy-elements-pro' ),
				'type'  => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 30,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .easy-elements-toc__icon-container svg' => 'margin-right: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .easy-elements-toc-widget.number li.easy-elements-toc__item > a::before' => 'margin-right: {{SIZE}}{{UNIT}};',
				],
			]
		);


		$this->end_controls_section();
	}

	protected function render() {

		$settings = $this->get_settings_for_display();

        $heading_title = $settings['heading_title'];
        $easyel_list_view = $settings['easyel_list_view'];
        $hierarchical_on = $settings['hierarchical_on'];

		$collapse_enable = $settings['collapse_enable'];
		$heading_not_found = $settings['heading_not_found'];

		$hierarchical_class = ( $hierarchical_on == 'yes') ? 'easyel-hierarchical-enable' : '';
        $title_tag = Utils::validate_html_tag( $settings['title_tag'] );

		$toggle_enable = $settings['toggle_enable'];

		$bullet_icon_html = '';

		if ( $easyel_list_view == 'bullet' && ! empty( $settings['icon']['value'] ) ) {
			ob_start();
			// Elementor built-in Icons_Manager use kora holo
			\Elementor\Icons_Manager::render_icon( $settings['icon'], [ 'aria-hidden' => 'true' ] );
			$bullet_icon_html = ob_get_clean();
		}

		$exclude_selector = $settings['easyel_tag_exclude_selector'] ?? '';

		if ( is_array( $exclude_selector ) ) {
			$exclude_selector = implode( ',', $exclude_selector );
		}
		

		?>

		<div class="easy-elements-toc-widget <?php echo esc_attr( $easyel_list_view . " " . $hierarchical_class  ); ?>"
            data-content-selector="<?php echo esc_attr( $settings['content_selector'] ); ?>"
            data-include-tags="<?php echo esc_attr( implode( ',', $settings['easyel_inc_tags'] ) ); ?>"
            data-exclude-selector="<?php echo esc_attr( $exclude_selector ); ?>" data-collapse-device="<?php echo esc_attr( $collapse_enable ); ?>" data-toggle-enable="<?php echo esc_attr( $toggle_enable ); ?>" data-bullet-icon="<?php echo esc_attr( $bullet_icon_html ); ?>" data-heading-notfound="<?php echo esc_attr( $heading_not_found  ); ?>">
            <?php if ( ! Utils::is_empty( $heading_title )  ) : ?>
			<div class="easy-elements-toc__header">
                <<?php Utils::print_validated_html_tag( $title_tag ); ?> class="easy-elements-toc__title">
                    <?php echo wp_kses_post( $heading_title ); ?>
                </<?php Utils::print_validated_html_tag( $title_tag ); ?>>
				<?php 
					if( $toggle_enable  == 'yes') {
				?>
				<div class="easyel-toggle-button">
					<div class="easyel-toggle-button-table easy-elements-expend">
					<?php
						if ( ! empty( $settings['expand_icon']['value'] ) ) {
							Icons_Manager::render_icon(
								$settings['expand_icon'],
								[ 'aria-hidden' => 'true', 'class' => 'easyel-toggle-icon easyel-icon-expand' ]
							);
						}
						?>
					</div>
					<div class="easyel-toggle-button-table easy-elements-collapse">
					<?php
					if ( ! empty( $settings['collapse_icon']['value'] ) ) {
						Icons_Manager::render_icon(
							$settings['collapse_icon'],
							[ 'aria-hidden' => 'true', 'class' => 'easyel-toggle-icon easyel-icon-collapse' ]
						);
					}
					?>
					</div>
				</div>
				<?php } ?>
				
           <?php endif; ?>
			</div>
			<div class="easy-elements-toc__body">
				<div class="easy-elements-toc__body-inner">
					<ol class="easy-elements-toc__list"></ol>
				</div>
			</div>

		</div>

		<?php
	}
}