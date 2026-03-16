<?php
use Elementor\Controls_Manager;
use Elementor\Element_Base;

defined('ABSPATH') || die();

class Entro_Widget_Inject {

    public static function init() {
        add_action(
            'elementor/element/container/section_layout/after_section_end',
            [__CLASS__, 'inject_sticky_option'],
            1
        );
    }

    public static function inject_sticky_option(Element_Base $element) {

        // Only show control in editor if post type matches
        if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
            $current_post_type = get_post_type();
            if ( $current_post_type !== 'ee-elementor-hf' ) {
                return; // Exit if not our post type
            }
        }

        // Add the control (prefix_class works automatically on frontend)
        $element->start_controls_section(
            'entro_inject_sticky_option',
            [
                'label' => __('Sticky Topbar Hide Option', 'easy-elements'),
                'tab'   => Controls_Manager::TAB_ADVANCED,
            ]
        );

        $element->add_control(
            'entro__topbar_hide_on_sticky',
            [
                'label'        => esc_html__('Hide Topbar on Sticky Header?', 'easy-elements'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'easy-elements'),
                'label_off'    => esc_html__('No', 'easy-elements'),
                'return_value' => 'yes',
                'default'      => '',
                'prefix_class' => 'entro-topbar-sticky-hide-',
            ]
        );

        $element->end_controls_section();
    }
}

Entro_Widget_Inject::init();
