<?php
namespace EasyElements_Elementor\Pro\Extension\BounceAnimation;
use EasyElements_Elementor\Pro\TraitSingleton\Singleton;
use Elementor\Controls_Manager;
defined( 'ABSPATH' ) || die();

class BounceAnimation {

    use Singleton;

    public function __construct() {

        add_action( 'init', [$this, 'easyel_bounce_init'] );
			
	}

    public function easyel_bounce_init() {
        if ( function_exists( 'easy_element_is_enabled' ) && ! easy_element_is_enabled( 'enable_bounce_animation' ) ) {
			return;
		}

        add_action( 'elementor/element/common/_section_style/after_section_end', [ $this, 'register_controls' ], 10 );

        add_action( 'elementor/widget/before_render_content', [ $this, 'before_render' ] );

        add_action( 'elementor/widget/print_template', [ $this, 'easy_print_template' ], 10, 2 );
    }

    /* -----------------------------
       REGISTER CONTROLS
    ------------------------------*/
    public function register_controls( $element ) {

        $tab = Controls_Manager::TAB_LAYOUT;
        if ( in_array( $element->get_name(), [ 'common', 'common-optimized' ] ) ) {
            $tab = Controls_Manager::TAB_CONTENT;
        }

        $element->start_controls_section(
            'easy_bounce_section',
            [
                'label' => EASY_EXTENSION_BADGE . __( 'Animation Bounce', 'easy-elements-pro' ),
                'tab'   => $tab,
            ]
        );

        $element->add_control(
            'easy_bounce_animaiton_switcher',
            [
                'label' => __( 'Enable Bounce Animation', 'easy-elements-pro' ),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default' => 'no',
                'prefix_class' => 'easy-bounce-',
                'render_type'  => 'template',
            ]
        );

        $element->add_control(
            'easy_bounce_distance',
            [
                'label' => __( 'Distance', 'easy-elements-pro' ),
                'type'  => Controls_Manager::NUMBER,
                'default' => 300,
                'condition' => [
                    'easy_bounce_animaiton_switcher' => 'yes',
                ],
            ]
        );

        $element->add_control(
            'easy_bounce_duration',
            [
                'label' => __( 'Delay', 'easy-elements-pro' ),
                'type'  => Controls_Manager::NUMBER,
                'step'  => 0.1,
                'default' => 1.2,
                'condition' => [
                    'easy_bounce_animaiton_switcher' => 'yes',
                ],
            ]
        );

        $element->end_controls_section();
    }


    /* -----------------------------
       FRONTEND (render phase)
    ------------------------------*/
    public function before_render( $element ) {
        $settings = $element->get_settings_for_display();

        if ( empty( $settings['easy_bounce_animaiton_switcher'] ) || $settings['easy_bounce_animaiton_switcher'] !== 'yes' ) {
            return;
        }

        $distance = isset( $settings['easy_bounce_distance'] ) ? (int) $settings['easy_bounce_distance'] : 300;
        $duration = isset( $settings['easy_bounce_duration'] ) ? (float) $settings['easy_bounce_duration'] : 1.2;

        $element->add_render_attribute(
            '_wrapper',
            [
                'class' => 'easy-bounce-yes',
                'data-distance' => $distance,
                'data-duration' => $duration,
            ]
        );
    }




    /* -----------------------------
       EDITOR TEMPLATE (JS view)
       - FIXED Wrapper Inject
    ------------------------------*/
    public function easy_print_template( $template, $element ) {

        $type = $element->get_type();

        if ( ! $template || $type !== 'widget' ) {
            return $template;
        }

        // Inject bounce wrapper inside widget container
        $pattern = '/(<div[^>]*class="elementor-widget-container"[^>]*>)/';
        $replacement = '$1 
            <# 
                if ( settings.easy_bounce_animaiton_switcher === "yes" ) {

                    var distance = settings.easy_bounce_distance || 300;
                    var duration = settings.easy_bounce_duration || 1.2;

                    view.addRenderAttribute( "bounce_data", {
                        class: "easy-bounce-yes",
                        "data-distance": distance,
                        "data-duration": duration
                    });
            #>
                    <div {{{ view.getRenderAttributeString("bounce_data") }}}></div>
            <# } #>
        ';

        $template = preg_replace( $pattern, $replacement, $template, 1 );

        return $template;
    }

}
