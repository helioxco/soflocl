<?php
namespace EasyElements_Elementor\Pro\Widgets;
if ( ! defined( 'ABSPATH' ) ) exit;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class Easy_Protected_Content_Widget extends Widget_Base {

    public function get_name() {
        return 'easy-protected-content';
    }

    /**
     * Enqueue styles and scripts specific to this widget
     */

    public function get_title() {
        return __( 'Protected Content', 'easy-elements-pro' );
    }

    public function get_icon() {
        return 'easyicon easyelIcon-protected-content';
    }

    public function get_categories() {
        return [ 'general' ];
    }

    public function get_keywords() {
        return [ 'protected', 'restricted', 'members', 'login', 'password' ];
    }

    public function get_style_depends() {
        return [
            'easy-protected-content',
        ];
    }

    public function get_script_depends() {
        return [
            'easy-protected-content',
        ];
    }

    protected function register_controls() {

        /**
         * ==============================
         * Content Type Section
         * ==============================
         */
        $this->start_controls_section(
            'section_content_type',
            [
                'label' => __( 'Content Type', 'easy-elements-pro' ),
            ]
        );

        $this->add_control(
            'content_type',
            [
                'label' => __( 'Select Type', 'easy-elements-pro' ),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'content'  => __( 'Select Content', 'easy-elements-pro' ),
                    'template' => __( 'Select Template', 'easy-elements-pro' ),
                ],
                'default' => 'content',
            ]
        );

        $this->add_control(
            'protected_text',
            [
                'label' => __( 'Protected Content', 'easy-elements-pro' ),
                'type' => Controls_Manager::WYSIWYG,
                'default' => __( 'This content is protected. You can either set a password or restrict access based on user roles to view it.', 'easy-elements-pro' ),
                'condition' => [ 'content_type' => 'content' ],
            ]
        );

        $this->add_control(
            'template_id',
            [
                'label' => __( 'Select Template', 'easy-elements-pro' ),
                'type' => Controls_Manager::SELECT,
                'options' => $this->get_elementor_templates(),
                'condition' => [ 'content_type' => 'template' ],
            ]
        );

        $this->end_controls_section();

        /**
         * ==============================
         * Protection Type Section
         * ==============================
         */
        $this->start_controls_section(
            'section_protection',
            [
                'label' => __( 'Protection Type', 'easy-elements-pro' ),
            ]
        );

        $this->add_control(
            'protection_type',
            [
                'label' => __( 'Protection Type', 'easy-elements-pro' ),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'user'      => __( 'User Role Based', 'easy-elements-pro' ),
                    'password'  => __( 'Password Protected', 'easy-elements-pro' ),
                ],
                'default' => 'user',
            ]
        );

        $this->add_control(
            'visible_roles',
            [
                'label' => __( 'Visible To Roles', 'easy-elements-pro' ),
                'type' => Controls_Manager::SELECT2,
                'multiple' => true,
                'options' => $this->get_user_roles(),
                'default' => [ 'administrator' ],
                'condition' => [ 'protection_type' => 'user' ],
            ]
        );

        $this->add_control(
            'password_key',
            [
                'label' => __( 'Protection Password', 'easy-elements-pro' ),
                'type' => Controls_Manager::TEXT,
                'input_type' => 'password',
                'default' => '',
                'condition' => [ 'protection_type' => 'password' ],
            ]
        );

        $this->end_controls_section();

        /**
         * ==============================
         * Cookie Settings Section 
         * ==============================
         */
        $this->start_controls_section(
            'section_cookie_settings',
            [
                'label' => __( 'Cookie Settings', 'easy-elements-pro' ),
                'condition' => [ 'protection_type' => 'password' ],
            ]
        );

        $this->add_control(
            'enable_cookie',
            [
                'label' => __( 'Enable Cookie', 'easy-elements-pro' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __( 'Yes', 'easy-elements-pro' ),
                'label_off' => __( 'No', 'easy-elements-pro' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'cookie_duration',
            [
                'label' => __( 'Cookie Duration (minutes)', 'easy-elements-pro' ),
                'type' => Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 1440,
                'step' => 1,
                'default' => 60,
                'condition' => [ 'enable_cookie' => 'yes' ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'form_label',
            [
                'label' => __( 'Form Label', 'easy-elements-pro' ),
                'condition' => [ 'protection_type' => 'password' ],
            ]
        );

        $this->add_control(
            'form_button_text',
            [
                'label' => __( 'Submit Button Text', 'easy-elements-pro' ),
                'type' => Controls_Manager::TEXT,
                'default' => 'Submit',
                'label_block' => true,
            ]
        );

        $this->add_control(
            'input_placeholder_text',
            [
                'label' => __( 'Input Placeholder Text', 'easy-elements-pro' ),
                'type' => Controls_Manager::TEXT,
                'default' => 'Enter Password',
                'label_block' => true,
            ]
        );

        $this->end_controls_section();

        /**
         * ==============================
         * Warning Message Section
         * ==============================
         */
        $this->start_controls_section(
            'section_warning',
            [
                'label' => __( 'Warning Message', 'easy-elements-pro' ),
            ]
        );

        $this->add_control(
            'easy_warning_message',
            [
                'label' => __( 'Unauthorized Message', 'easy-elements-pro' ),
                'type' => Controls_Manager::TEXTAREA,
                'default' => __( 'You do not permission to view this content.', 'easy-elements-pro' ),
            ]
        );

        $this->add_control(
            'wrong_password_message',
            [
                'label' => __( 'Wrong Password Message', 'easy-elements-pro' ),
                'type' => Controls_Manager::TEXTAREA,
                'default' => __( 'Incorrect password. Please try again.', 'easy-elements-pro' ),
                'condition' => [ 'protection_type' => 'password' ],
            ]
        );

        $this->end_controls_section();


         $this->start_controls_section(
            'section_wrapper_style',
            [
                'label' => __( 'Wrapper Style', 'easy-elements-pro' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'background_color',
            [
                'label' => __( 'Background Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easy-password-protected-form-main-wrapper' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'padding',
            [
                'label' => __( 'Padding', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .easy-password-protected-form-main-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'border_radius',
            [
                'label' => __( 'Border Radius', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .easy-password-protected-form-main-wrapper' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'box_shadow',
                'selector' => '{{WRAPPER}} .easy-password-protected-form-main-wrapper',
            ]
        );

        $this->add_responsive_control(
            'max_width',
            [
                'label' => __( 'Max Width', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1200,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .easy-password-protected-form-main-wrapper' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Section: Style
        $this->start_controls_section(
            'section_style',
            [
                'label' => __( 'Warning Text', 'easy-elements-pro' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'warning_text_typography',
                'label' => __( 'Warning Text Typography', 'easy-elements-pro' ),
                'selector' => '{{WRAPPER}} .easy-password-warning-text',
            ]
        );


        $this->add_control(
            'warning_font_color',
            [
                'label' => __( 'Text Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easy-password-warning-text' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'warning_background_color',
            [
                'label' => __( 'Background Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easy-password-warning-text' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        // Border
        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'warning_border',
                'label' => __( 'Border', 'easy-elements-pro' ),
                'selector' => '{{WRAPPER}} .easy-password-warning-text',
            ]
        );

        // Border Radius
        $this->add_control(
            'warning_border_radius',
            [
                'label' => __( 'Border Radius', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px','%'],
                'selectors' => [
                    '{{WRAPPER}} .easy-password-warning-text' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // Padding
        $this->add_responsive_control(
            'warning_padding',
            [
                'label' => __( 'Padding', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px','%','em'],
                'selectors' => [
                    '{{WRAPPER}} .easy-password-warning-text' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Margin
        $this->add_responsive_control(
            'margin',
            [
                'label' => __( 'Margin Bottom', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px','%','em'],
                'selectors' => [
                    '{{WRAPPER}} .easy-password-warning-text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Text Alignment
        $this->add_control(
            'warning_text_align',
            [
                'label' => __( 'Text Alignment', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => __( 'Left', 'easy-elements-pro' ),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => __( 'Center', 'easy-elements-pro' ),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => __( 'Right', 'easy-elements-pro' ),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .easy-password-warning-text' => 'text-align: {{VALUE}};',
                    '{{WRAPPER}} .easy-password-warning-text p' => 'text-align: {{VALUE}};',
                ],
                'default' => 'center',
            ]
        );

        $this->end_controls_section();

        // Button Style Section
        $this->start_controls_section(
            'protected_form_button_style',
            [
                'label' => __( 'Button Style', 'easy-elements-pro' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'button_bg_color',
            [
                'label' => __( 'Background Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easy-password-protected-form button' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_text_color',
            [
                'label' => __( 'Text Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easy-password-protected-form button' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'button_typography',
                'label' => __( 'Typography', 'easy-elements-pro' ),
                'selector' => '{{WRAPPER}} .easy-password-protected-form button',
            ]
        );

        $this->add_responsive_control(
            'button_padding',
            [
                'label' => __( 'Padding', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .easy-password-protected-form button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'button_border_radius',
            [
                'label' => __( 'Border Radius', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'selectors' => [
                    '{{WRAPPER}} .easy-password-protected-form button' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'button_hover_bg_color',
            [
                'label' => __( 'Hover Background Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easy-password-protected-form button:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'protected_form_input_style',
            [
                'label' => __( 'Password Input', 'easy-elements-pro' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'input_bg_color',
            [
                'label' => __( 'Background Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easy-password-protected-form input[type="password"]' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'input_text_color',
            [
                'label' => __( 'Text Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easy-password-protected-form input[type="password"]' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'input_typography',
                'label' => __( 'Typography', 'easy-elements-pro' ),
                'selector' => '{{WRAPPER}} .easy-password-protected-form input[type="password"]',
            ]
        );

        $this->add_responsive_control(
            'input_padding',
            [
                'label' => __( 'Padding', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .easy-password-protected-form input[type="password"]' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'input_border',
                'label' => __( 'Border', 'easy-elements-pro' ),
                'selector' => '{{WRAPPER}} .easy-password-protected-form input[type="password"]',
            ]
        );

        $this->add_responsive_control(
            'input_border_radius',
            [
                'label' => __( 'Border Radius', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'selectors' => [
                    '{{WRAPPER}} .easy-password-protected-form input[type="password"]' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'input_focus_border_color',
            [
                'label' => __( 'Focus Border Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easy-password-protected-form input[type="password"]:focus' => 'border-color: {{VALUE}}; box-shadow: 0 0 0 3px rgba(108, 99, 255, 0.2);',
                ],
            ]
        );

        $this->end_controls_section();

    }

    protected function get_user_roles() {

        global $wp_roles;
        $roles = [];
        foreach ( $wp_roles->roles as $key => $data ) {
            $roles[$key] = $data['name'];
        }
        return $roles;
    }

    protected function get_elementor_templates() {
        $options = [];
        $templates = get_posts([
            'post_type' => 'elementor_library',
            'posts_per_page' => -1,
        ]);
        foreach ( $templates as $template ) {
            $options[$template->ID] = $template->post_title;
        }
        return $options;
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $protection_type = $settings['protection_type'];
        $content_type = $settings['content_type'];
        $form_button_text = $settings['form_button_text'];
        $input_text = $settings['input_placeholder_text'];

        $has_access = false;

        if ( $protection_type === 'user' ) {
            $user = wp_get_current_user();
            if ( is_user_logged_in() && !empty($settings['visible_roles']) ) {
                foreach ( $settings['visible_roles'] as $role ) {
                    if ( in_array( $role, (array) $user->roles ) ) {
                        $has_access = true;
                        break;
                    }
                }
            }
        } elseif ( $protection_type === 'password' ) {
            $cookie_name = 'easy_protected_access_' . $this->get_id();
            $cookie_enabled = ( isset( $settings['enable_cookie'] ) && $settings['enable_cookie'] === 'yes' );
            $cookie_duration = !empty( $settings['cookie_duration'] ) ? intval( $settings['cookie_duration'] ) : 60;

           
            if ( isset($_POST['easy_protected_password']) ) {
               
                if ( $_POST['easy_protected_password'] === $settings['password_key'] ) {
                    $has_access = true;

                    if ( $cookie_enabled ) {
                        setcookie( $cookie_name, '1', time() + ( $cookie_duration * 60 ), COOKIEPATH, COOKIE_DOMAIN );
                    }

                } 
            }

            elseif ( isset($_COOKIE[$cookie_name]) && $settings['enable_cookie'] === 'yes'  ) {
                $has_access = true;
            }

            if ( ! $has_access ) { ?> 
                <div class="easy-password-protected-form-main-wrapper">
                    <?php if ( isset( $_POST['easy_protected_password'] ) && $_POST['easy_protected_password'] !== $settings['password_key'] ) { ?>
                    <div class="easy-protected-warning"><?php echo esc_html( $settings['wrong_password_message'] ); ?></div>
                    <?php } ?>
                    <div class="easy-password-warning-text">
                        <?php echo esc_html( $settings['easy_warning_message'] ); ?>
                    </div>
                    <div class="easy-password-protected-form">
                        <form method="post" class="easy-content-protected-form">
                            <input type="password" name="easy_protected_password" placeholder="<?php echo esc_attr( $input_text ); ?>" />
                            <button type="submit"><?php echo esc_html( $form_button_text ); ?></button>
                        </form>
                    </div>
                </div>
                <?php 
                return;
            }
        }

        ?>
        <div class="easy-elements-password-protected-content">
            <div class="easy-password-proteced-content-wrap">
        <?php 
        if ( $has_access ) {
            if ( $content_type === 'template' && ! empty( $settings['template_id'] ) ) {
                echo \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $settings['template_id'] );
            } else {
                echo wp_kses_post( $settings['protected_text'] );
            }
        } else { ?>
            <div class="easy-protected-warning">
                <?php echo esc_html( $settings['easy_warning_message'] ); ?>
            </div>
        <?php }
        ?>
            </div>
        </div>
        <?php
    }
}
