<?php
namespace EasyElements_Elementor\Pro\Widgets;
use Elementor\Controls_Manager;
use Elementor\Responsive_Control;
use Elementor\Group_Control_Image_Size;

defined('ABSPATH') || die();
if( ! class_exists( "Easyel_BMI_Calculator__Widget" ) ) {
	
	class Easyel_BMI_Calculator__Widget extends \Elementor\Widget_Base{

		
		public function get_name() {
			return 'eel-bmicalculator';
		}

		public function get_title() {
			return esc_html__( 'BMI Calculator', 'easy-elements-pro' );
		}

		public function get_icon() {
		return 'easyicon easyelIcon-calculator';
	}

		public function get_categories() {
			return [ 'easyelements_category_pro' ];
		}

		public function get_keywords() {
			return [ 'BMI', 'bmi', 'calculator', 'easyelements', 'bmi calculator' ];
		}

		public function get_style_depends() {
			return [
				'eel-bmicalculator',
			];
		}

		public function get_script_depends() {
			return [
				'eel-bmicalculator',
			];
		}

		protected function _register_controls() {
			$this->start_controls_section(
				'section_content_height',
				[
					'label' => esc_html__( 'Height Settings', 'easy-elements-pro' ),
				]
			);

			// Height Label
			$this->add_control(
				'height_label',
				[
					'label' => esc_html__( 'Height Label', 'easy-elements-pro' ),
					'type' => Controls_Manager::TEXT,
					'default' => esc_html__( 'Height (cm)', 'easy-elements-pro' ),
				]
			);

			// Height Placeholder
			$this->add_control(
				'height_placeholder',
				[
					'label' => esc_html__( 'Height Placeholder', 'easy-elements-pro' ),
					'type' => Controls_Manager::TEXT,
					'default' => esc_html__( 'ex: 170', 'easy-elements-pro' ),
				]
			);

			$this->end_controls_section();

			$this->start_controls_section(
				'section_content_weight',
				[
					'label' => esc_html__( 'Weight Settings', 'easy-elements-pro' ),
				]
			);

			// Weight Label
			$this->add_control(
				'weight_label',
				[
					'label' => esc_html__( 'Weight Label', 'easy-elements-pro' ),
					'type' => Controls_Manager::TEXT,
					'default' => esc_html__( 'Weight (kg)', 'easy-elements-pro' ),
				]
			);

			// Weight Placeholder
			$this->add_control(
				'weight_placeholder',
				[
					'label' => esc_html__( 'Weight Placeholder', 'easy-elements-pro' ),
					'type' => Controls_Manager::TEXT,
					'default' => esc_html__( 'ex: 60', 'easy-elements-pro' ),
				]
			);

			$this->end_controls_section();

			$this->start_controls_section(
				'section_content_button',
				[
					'label' => esc_html__( 'Button Settings', 'easy-elements-pro' ),
				]
			);

			// Button Text
			$this->add_control(
				'button_text',
				[
					'label' => esc_html__( 'Button Text', 'easy-elements-pro' ),
					'type' => Controls_Manager::TEXT,
					'default' => esc_html__( 'Calculate', 'easy-elements-pro' ),
				]
			);

			$this->end_controls_section();

			$this->start_controls_section(
				'section_content_result',
				[
					'label' => esc_html__( 'Result Settings', 'easy-elements-pro' ),
				]
			);

			// Result Title
			$this->add_control(
				'result_title',
				[
					'label' => esc_html__( 'Result Title', 'easy-elements-pro' ),
					'type' => Controls_Manager::TEXT,
					'default' => esc_html__( 'BMI Result:', 'easy-elements-pro' ),
				]
			);

			// Scale Title
			$this->add_control(
				'scale_title',
				[
					'label' => esc_html__( 'BMI Scale Title', 'easy-elements-pro' ),
					'type' => Controls_Manager::TEXT,
					'default' => esc_html__( 'BMI Scale', 'easy-elements-pro' ),
				]
			);

			// Scale Labels
			$this->add_control(
				'scale_underweight',
				[
					'label' => esc_html__( 'Underweight Label', 'easy-elements-pro' ),
					'type' => Controls_Manager::TEXT,
					'default' => esc_html__( 'Underweight', 'easy-elements-pro' ),
				]
			);

			$this->add_control(
				'scale_normal',
				[
					'label' => esc_html__( 'Normal Label', 'easy-elements-pro' ),
					'type' => Controls_Manager::TEXT,
					'default' => esc_html__( 'Normal', 'easy-elements-pro' ),
				]
			);

			$this->add_control(
				'scale_overweight',
				[
					'label' => esc_html__( 'Overweight Label', 'easy-elements-pro' ),
					'type' => Controls_Manager::TEXT,
					'default' => esc_html__( 'Overweight', 'easy-elements-pro' ),
				]
			);

			$this->add_control(
				'scale_obese',
				[
					'label' => esc_html__( 'Obese Label', 'easy-elements-pro' ),
					'type' => Controls_Manager::TEXT,
					'default' => esc_html__( 'Obese', 'easy-elements-pro' ),
				]
			);

			$this->end_controls_section();

			$this->start_controls_section(
				'section_style_input',
				[
					'label' => esc_html__( 'Input', 'easy-elements-pro' ),
					'tab'   => Controls_Manager::TAB_STYLE,
				]
			);
			$this->add_control(
				'input_text_color',
				[
					'label'     => esc_html__( 'Color', 'easy-elements-pro' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .eel-bmi-calculator-form-control' => 'color: {{VALUE}};',
					],
				]
			);


			$this->add_group_control(
				\Elementor\Group_Control_Background::get_type(),
				[
					'name' => 'input_bg_color',
					'types' => [ 'classic', 'gradient' ],
					'selector' => '{{WRAPPER}} .eel-bmi-calculator-form-control',
				]
			);

			// Placeholder Color
			$this->add_control(
				'input_placeholder_color',
				[
					'label'     => esc_html__( 'Placeholder Color', 'easy-elements-pro' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .eel-bmi-calculator-form-control::placeholder' => 'color: {{VALUE}};',
					],
				]
			);

			$this->add_control(
				'input_focus_color',
				[
					'label'     => esc_html__( 'Focus Color', 'easy-elements-pro' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .eel-bmi-calculator input:not(.eel-bmi-calculator-btn):focus' => 'border-color: {{VALUE}};',
					],
				]
			);

			$this->add_group_control(
				\Elementor\Group_Control_Typography::get_type(),
				[
					'name'     => 'input_typography',
					'selector' => '{{WRAPPER}} .eel-bmi-calculator-form-control',
				]
			);

			// Border
			$this->add_group_control(
				\Elementor\Group_Control_Border::get_type(),
				[
					'name'     => 'input_border',
					'selector' => '{{WRAPPER}} .eel-bmi-calculator-form-control',
				]
			);

			// Height
			$this->add_control(
				'input_height',
				[
					'label'     => esc_html__( 'Height', 'easy-elements-pro' ),
					'type'      => Controls_Manager::SLIDER,
					'range'     => [
						'px' => [
							'min' => 20,
							'max' => 120,
						],
					],
					'selectors' => [
						'{{WRAPPER}} .eel-bmi-calculator-form-control' => 'height: {{SIZE}}{{UNIT}};',
					],
				]
			);

			// Box Shadow
			$this->add_group_control(
				\Elementor\Group_Control_Box_Shadow::get_type(),
				[
					'name'     => 'input_box_shadow',
					'selector' => '{{WRAPPER}} .eel-bmi-calculator-form-control',
				]
			);

			// Border Radius
			$this->add_control(
				'input_border_radius',
				[
					'label'      => esc_html__( 'Border Radius', 'easy-elements-pro' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'selectors'  => [
						'{{WRAPPER}} .eel-bmi-calculator-form-control' =>
							'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);

			// Padding
			$this->add_responsive_control(
				'input_padding',
				[
					'label'      => esc_html__( 'Padding', 'easy-elements-pro' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', 'em', '%' ],
					'selectors'  => [
						'{{WRAPPER}} .eel-bmi-calculator-form-control' =>
							'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);

			$this->add_responsive_control(
				'input_margin',
				[
					'label'      => esc_html__( 'Margin', 'easy-elements-pro' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', 'em', '%' ],
					'selectors'  => [
						'{{WRAPPER}} .eel-bmi-calculator-weight, {{WRAPPER}} .eel-bmi-calculator-bmi-height' =>
							'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);

			$this->end_controls_section();

			$this->start_controls_section(
				'section_style_label',
				[
					'label' => esc_html__( 'Label', 'easy-elements-pro' ),
					'tab'   => Controls_Manager::TAB_STYLE,
				]
			);

			$this->add_control(
				'label_text_color',
				[
					'label'     => esc_html__( 'Color', 'easy-elements-pro' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .eel-bmi-calculator label' => 'color: {{VALUE}};',
					],
				]
			);

			$this->add_group_control(
				\Elementor\Group_Control_Typography::get_type(),
				[
					'name'     => 'label_typography',
					'selector' => '{{WRAPPER}} .eel-bmi-calculator label',
				]
			);

			$this->add_responsive_control(
				'label_margin',
				[
					'label'      => esc_html__( 'Margin', 'easy-elements-pro' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', 'em', '%' ],
					'selectors'  => [
						'{{WRAPPER}} .eel-bmi-calculator label' =>
							'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);

			$this->end_controls_section();

			$this->start_controls_section(
				'section_style_button',
				[
					'label' => esc_html__( 'Button', 'easy-elements-pro' ),
					'tab'   => Controls_Manager::TAB_STYLE,
				]
			);

			// Normal / Hover Tabs
			$this->start_controls_tabs( 'button_style_tabs' );


			// ================= Normal Tab ==================
			$this->start_controls_tab(
				'button_style_normal',
				[
					'label' => esc_html__( 'Normal', 'easy-elements-pro' ),
				]
			);

			// Button Text Color
			$this->add_control(
				'button_text_color',
				[
					'label'     => esc_html__( 'Text Color', 'easy-elements-pro' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .eel-bmi-calculator .eel-bmi-calculator-btn' => 'color: {{VALUE}};',
					],
				]
			);

			$this->add_group_control(
				\Elementor\Group_Control_Background::get_type(),
				[
					'name' => 'button_bg_color',
					'types' => [ 'classic', 'gradient' ],
					'selector' => '{{WRAPPER}} .eel-bmi-calculator .eel-bmi-calculator-btn',
				]
			);

			$this->end_controls_tab();


			// ================= Hover Tab ==================
			$this->start_controls_tab(
				'button_style_hover',
				[
					'label' => esc_html__( 'Hover', 'easy-elements-pro' ),
				]
			);

			// Hover Text Color
			$this->add_control(
				'button_hover_text_color',
				[
					'label'     => esc_html__( 'Text Color', 'easy-elements-pro' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .eel-bmi-calculator .eel-bmi-calculator-btn:hover' => 'color: {{VALUE}};',
					],
				]
			);

			$this->add_group_control(
				\Elementor\Group_Control_Background::get_type(),
				[
					'name' => 'button_hover_bg_color',
					'types' => [ 'classic', 'gradient' ],
					'selector' => '{{WRAPPER}} .eel-bmi-calculator .eel-bmi-calculator-btn:hover',
				]
			);

			// Hover Border Color
			$this->add_control(
				'button_hover_border_color',
				[
					'label'     => esc_html__( 'Border Color', 'easy-elements-pro' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .eel-bmi-calculator .eel-bmi-calculator-btn:hover' => 'border-color: {{VALUE}};',
					],
					'condition' => [
						'button_border_border!' => '',
					],
				]
			);

			$this->end_controls_tab();

			$this->end_controls_tabs();

			// Typography
			$this->add_group_control(
				\Elementor\Group_Control_Typography::get_type(),
				[
					'name'     => 'button_typography',
					'selector' => '{{WRAPPER}} .eel-bmi-calculator .eel-bmi-calculator-btn',
				]
			);

			// Border
			$this->add_group_control(
				\Elementor\Group_Control_Border::get_type(),
				[
					'name'     => 'button_border',
					'selector' => '{{WRAPPER}} .eel-bmi-calculator .eel-bmi-calculator-btn',
				]
			);

			// Border Radius
			$this->add_control(
				'button_border_radius',
				[
					'label'      => esc_html__( 'Border Radius', 'easy-elements-pro' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', '%', 'em' ],
					'selectors'  => [
						'{{WRAPPER}} .eel-bmi-calculator .eel-bmi-calculator-btn' =>
							'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);

			// Padding
			$this->add_responsive_control(
				'button_padding',
				[
					'label'      => esc_html__( 'Padding', 'easy-elements-pro' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', 'em', '%' ],
					'selectors'  => [
						'{{WRAPPER}} .eel-bmi-calculator .eel-bmi-calculator-btn' =>
							'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);

			// Width (Optional)
			$this->add_responsive_control(
				'button_width',
				[
					'label' => esc_html__( 'Button Width', 'easy-elements-pro' ),
					'type'  => Controls_Manager::SLIDER,
					'range' => [
						'px' => [ 'min' => 50, 'max' => 600 ],
						'%'  => [ 'min' => 5,  'max' => 100 ],
					],
					'size_units' => [ 'px', '%' ],
					'selectors'  => [
						'{{WRAPPER}} .eel-bmi-calculator .eel-bmi-calculator-btn' => 'width: {{SIZE}}{{UNIT}};',
					],
				]
			);

			// Box Shadow
			$this->add_group_control(
				\Elementor\Group_Control_Box_Shadow::get_type(),
				[
					'name'     => 'button_shadow',
					'selector' => '{{WRAPPER}} .eel-bmi-calculator .eel-bmi-calculator-btn',
				]
			);

			$this->end_controls_section();

			$this->start_controls_section(
				'section_style_result_box',
				[
					'label' => esc_html__( 'Result Box', 'easy-elements-pro' ),
					'tab'   => Controls_Manager::TAB_STYLE,
				]
			);

			$this->add_group_control(
				\Elementor\Group_Control_Background::get_type(),
				[
					'name' => 'result_box_bg',
					'types' => [ 'classic', 'gradient' ],
					'selector' => '{{WRAPPER}} #eel_bmi_calculator_resultBox',
				]
			);

			// Border
			$this->add_group_control(
				\Elementor\Group_Control_Border::get_type(),
				[
					'name'     => 'result_box_border',
					'selector' => '{{WRAPPER}} #eel_bmi_calculator_resultBox',
				]
			);

			// Border radius
			$this->add_control(
				'result_box_radius',
				[
					'label'      => esc_html__( 'Border Radius', 'easy-elements-pro' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'selectors'  => [
						'{{WRAPPER}} #eel_bmi_calculator_resultBox' =>
							'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);

			// Padding
			$this->add_responsive_control(
				'result_box_padding',
				[
					'label'      => esc_html__( 'Padding', 'easy-elements-pro' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'selectors'  => [
						'{{WRAPPER}} #eel_bmi_calculator_resultBox' =>
							'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);

			// Spacing from inputs
			$this->add_responsive_control(
				'result_box_margin',
				[
					'label'      => esc_html__( 'Margin', 'easy-elements-pro' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'selectors'  => [
						'{{WRAPPER}} #eel_bmi_calculator_resultBox' =>
							'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);

			$this->add_control(
				'result_label_heading',
				[
					'label' => esc_html__( 'Result Label', 'easy-elements-pro' ),
					'type' => \Elementor\Controls_Manager::HEADING,
				]
			);
			$this->add_control(
				'bmi_label_color',
				[
					'label'     => esc_html__( 'Label Color', 'easy-elements-pro' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} #eel_bmi_calculator_resultBox > div' => 'color: {{VALUE}};',
					],
				]
			);

			// Value Typography
			$this->add_group_control(
				\Elementor\Group_Control_Typography::get_type(),
				[
					'name'     => 'bmi_label_typography',
					'selector' => '{{WRAPPER}} #eel_bmi_calculator_resultBox > div',
				]
			);

			$this->add_control(
				'result_value_heading',
				[
					'label' => esc_html__( 'Result Value', 'easy-elements-pro' ),
					'type' => \Elementor\Controls_Manager::HEADING,
				]
			);

			$this->add_control(
				'bmi_value_color',
				[
					'label'     => esc_html__( 'Value Color', 'easy-elements-pro' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} #eel_bmi_calculator_bmiValue' => 'color: {{VALUE}};',
					],
				]
			);

			// Value Typography
			$this->add_group_control(
				\Elementor\Group_Control_Typography::get_type(),
				[
					'name'     => 'bmi_value_typography',
					'selector' => '{{WRAPPER}} #eel_bmi_calculator_bmiValue',
				]
			);

			$this->add_responsive_control(
				'bmi_value_margin',
				[
					'label'      => esc_html__( 'Margin', 'easy-elements-pro' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'selectors'  => [
						'{{WRAPPER}} #eel_bmi_calculator_bmiValue' =>
							'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);

			$this->add_control(
				'result_status_heading',
				[
					'label' => esc_html__( 'Result Status', 'easy-elements-pro' ),
					'type' => \Elementor\Controls_Manager::HEADING,
				]
			);

			// Status Color
			$this->add_control(
				'bmi_status_color',
				[
					'label'     => esc_html__( 'Status Color', 'easy-elements-pro' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} #eel_bmi_calculator_bmiStatus' => 'color: {{VALUE}};',
					],
				]
			);

			// Status Typography
			$this->add_group_control(
				\Elementor\Group_Control_Typography::get_type(),
				[
					'name'     => 'bmi_status_typography',
					'selector' => '{{WRAPPER}} #eel_bmi_calculator_bmiStatus',
				]
			);

			$this->end_controls_section();

			$this->start_controls_section(
				'section_style_scale',
				[
					'label' => esc_html__( 'BMI Scale', 'easy-elements-pro' ),
					'tab'   => Controls_Manager::TAB_STYLE,
				]
			);

			// Background Bar Color
			$this->add_control(
				'scale_bg_color',
				[
					'label'     => esc_html__( 'Background Color', 'easy-elements-pro' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .eel-bmi-calculator-progress' => 'background-color: {{VALUE}} !important;',
					],
				]
			);

			// Height
			$this->add_control(
				'scale_height',
				[
					'label'     => esc_html__( 'Height', 'easy-elements-pro' ),
					'type'      => Controls_Manager::SLIDER,
					'range'     => [
						'px' => [ 'min' => 4, 'max' => 50 ],
					],
					'selectors' => [
						'{{WRAPPER}} .eel-bmi-calculator-progress' => 'height: {{SIZE}}{{UNIT}};',
					],
				]
			);

			// Radius
			$this->add_control(
				'scale_radius',
				[
					'label'      => esc_html__( 'Border Radius', 'easy-elements-pro' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'selectors'  => [
						'{{WRAPPER}} .eel-bmi-calculator-progress, 
						{{WRAPPER}} .eel-bmi-calculator-progress-bar' =>
							'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);

			$this->end_controls_section();

			$this->start_controls_section(
				'section_style_legend',
				[
					'label' => esc_html__( 'Scale Labels', 'easy-elements-pro' ),
					'tab'   => Controls_Manager::TAB_STYLE,
				]
			);

			// Label Color
			$this->add_control(
				'legend_color',
				[
					'label'     => esc_html__( 'Text Color', 'easy-elements-pro' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .eel-bmi-calculator-legend span' => 'color: {{VALUE}};',
					],
				]
			);

			// Typography
			$this->add_group_control(
				\Elementor\Group_Control_Typography::get_type(),
				[
					'name'     => 'legend_typography',
					'selector' => '{{WRAPPER}} .eel-bmi-calculator-legend span',
				]
			);

			// Space between items
			$this->add_responsive_control(
				'legend_item_gap',
				[
					'label'      => esc_html__( 'Item Spacing', 'easy-elements-pro' ),
					'type'       => Controls_Manager::SLIDER,
					'selectors'  => [
						'{{WRAPPER}} .eel-bmi-calculator-legend span' =>
							'margin-right: {{SIZE}}{{UNIT}};',
					],
				]
			);

			$this->end_controls_section();


		}
		protected function render() {
			$settings = $this->get_settings_for_display();
			?>
			<div class="eel-bmi-calculator">

				<div class="eel-bmi-calculator-bmi-height">
					<label class="eel-bmi-calculator-form-label">
						<?php echo esc_html( $settings['height_label'] ); ?>
					</label>
					<input type="number" class="eel-bmi-calculator-form-control"
						id="eel_bmi_calculator_bmi_height"
						placeholder="<?php echo esc_attr( $settings['height_placeholder'] ); ?>">
				</div>

				<div class="eel-bmi-calculator-weight">
					<label class="eel-bmi-calculator-form-label">
						<?php echo esc_html( $settings['weight_label'] ); ?>
					</label>
					<input type="number" class="eel-bmi-calculator-form-control"
						id="eel_bmi_calculator_weight"
						placeholder="<?php echo esc_attr( $settings['weight_placeholder'] ); ?>">
				</div>

				<input type="submit"
					class="eel-bmi-calculator-btn"
					value="<?php echo esc_html( $settings['button_text'] ); ?>"
					onclick="calculateBMI()">

				<div class="elel-bmi-calculator-result" id="eel_bmi_calculator_resultBox">
					<div><?php echo esc_html( $settings['result_title'] ); ?></div>
					<span id="eel_bmi_calculator_bmiValue" class="eel-fs-32"></span><br>
					<span id="eel_bmi_calculator_bmiStatus" class="eel-fw-bold"></span>
				</div>

				<div class="eel-bmi-calculator-scale">
					<label class="eel-bmi-calculator-form-label">
						<?php echo esc_html( $settings['scale_title'] ); ?>
					</label>

					<div class="eel-bmi-calculator-progress">
						<div id="eel_bmi_calculator_scaleFill" class="eel-bmi-calculator-progress-bar"></div>
					</div>

					<div class="eel-bmi-calculator-legend">
						<span><?php echo esc_html( $settings['scale_underweight'] ); ?></span>
						<span><?php echo esc_html( $settings['scale_normal'] ); ?></span>
						<span><?php echo esc_html( $settings['scale_overweight'] ); ?></span>
						<span><?php echo esc_html( $settings['scale_obese'] ); ?></span>
					</div>
				</div>
			</div>
			<?php
		}

	}
}