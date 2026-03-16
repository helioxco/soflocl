<?php
namespace EasyElements_Elementor\Pro\Extension\GlobalBadge;
use EasyElements_Elementor\Pro\TraitSingleton\Singleton;
use Elementor\Controls_Manager;
use Elementor\Control_Media;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;

defined( 'ABSPATH' ) || die();

class GlobalBadge {

	
    use Singleton;

    const VERSION = EASYELEMENTS_PRO_VER;

	public function __construct() {

        add_action( 'init', [$this, 'easyel_global_badge_init'] );
			
	}

    public function easyel_global_badge_init() {

        if ( function_exists( 'easy_element_is_enabled' ) && ! easy_element_is_enabled( 'enable_global_badge' ) ) {
			return;
		}

        add_action( 'elementor/frontend/before_register_scripts', [ $this, 'easyel_enqueue_scripts' ] );
		add_action( 'elementor/frontend/before_register_styles', [ $this, 'easyel_enqueue_styles' ] );
		add_action( 'elementor/preview/enqueue_scripts', [ $this, 'enqueue_preview_scripts' ] );

		add_action( 'elementor/element/section/section_layout/after_section_end', [ $this, 'register_controls' ], 10 );
		add_action( 'elementor/element/column/section_advanced/after_section_end', [ $this, 'register_controls' ], 10 );
		add_action( 'elementor/element/common/_section_style/after_section_end', [ $this, 'register_controls' ], 10 );

        add_action( 'elementor/frontend/section/before_render', array( $this, 'easy_before_render' ) );
		add_action( 'elementor/frontend/column/before_render', array( $this, 'easy_before_render' ) );
		add_action( 'elementor/widget/before_render_content', array( $this, 'easy_before_render' ), 10, 1 );

        add_action( 'elementor/section/print_template', [ $this, 'easy_print_template' ], 10, 2 );
		add_action( 'elementor/column/print_template', [ $this, 'easy_print_template' ], 10, 2 );
		add_action( 'elementor/widget/print_template', [ $this, 'easy_print_template' ], 10, 2 );


		add_action( 'elementor/element/container/section_layout/after_section_end', array( $this, 'register_controls' ), 10 );
        add_action( 'elementor/container/print_template', array( $this, 'easy_print_template' ), 10, 2 );
        add_action( 'elementor/frontend/container/before_render', array( $this, 'easy_before_render' ) );
    }

    public function easyel_enqueue_scripts() {
        $dir = EASYELEMENTS_PRO_URL;
        wp_enqueue_script(
			'lottie-js',
			$dir . 'assets/js/vendor/lottie/lottie.min.js',
			null,
			self::VERSION,
			true
		);

        wp_enqueue_script(
			'anime',
			$dir . 'includes/Extension/GlobalBadge/assets/js/anime.min.js',
			null,
			self::VERSION,
			true
		);

		wp_enqueue_script(
			'easy-global-badge',
			$dir . 'includes/Extension/GlobalBadge/assets/js/global-badge.js',
			['jquery'],
			self::VERSION,
			true
		);
    }

    public function easyel_enqueue_styles() {
        $dir = EASYELEMENTS_PRO_URL;
        wp_enqueue_style(
			'easy-global-badge-css',
			$dir . 'includes/Extension/GlobalBadge/assets/css/easy-badge.min.css',
			[],
			self::VERSION,
		);
    }

    public function enqueue_preview_scripts() {
        wp_enqueue_script( 'lottie-js' );
		wp_enqueue_script( 'anime' );
		wp_enqueue_script( 'easy-global-badge' );
    }

    public function register_controls( $element ) {
        $tab = Controls_Manager::TAB_LAYOUT;

        if ( in_array( $element->get_name(), [ 'common', 'common-optimized' ] ) ) {
            $tab = Controls_Manager::TAB_CONTENT;
        }

        $element->start_controls_section(
			'easyea_badge_global',
			array(
				'label' =>  EASY_EXTENSION_BADGE . __( 'Global Badge', 'easy-elements'  ),
				'tab'   => $tab,
			)
		);

        $element->add_control(
			'easy_global_badge_switcher',
			[
				'label' => esc_html__( 'Enable Global Badge', 'easy-elements' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'easy-elements' ),
				'label_off' => esc_html__( 'Hide', 'easy-elements' ),
				'return_value' => 'yes',
				'default' => 'no',
                'prefix_class' => 'easy-gbadge-',
				'render_type'  => 'template',
			]
		);

        $element->add_control(
			'badge_text',
			[
				'label' => esc_html__( 'Badge Text', 'easy-elements' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'New', 'easy-elements' ),
                'dynamic'     => [ 'active' => true ],
				'label_block' => true,
                'condition' => ['easy_global_badge_switcher' => 'yes']
			]
		);

        $element->add_control(
			'easy_global_badge_style',
			[
				'label' => esc_html__( 'Badge Style', 'easy-elements' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'stripe',
				'options' => [
					'stripe' => esc_html__( 'Stripe', 'easy-elements' ),
					'flag'  => esc_html__( 'Flag', 'easy-elements' ),
					'triangle' => esc_html__( 'Triangle', 'easy-elements' ),
					'circle' => esc_html__( 'Circle', 'easy-elements' ),
					'bookmark' => esc_html__( 'Bookmark', 'easy-elements' ),
					'custom' => esc_html__( 'Custom Layout', 'easy-elements' ),
                ],
                'condition' => ['easy_global_badge_switcher' => 'yes'],
                'prefix_class'   => 'easy-gb-style-',
                'style_transfer' => true,
				'render_type'  => 'template',
			]
		);

        $element->add_control(
			'easy_icon_type',
			[
				'label' => esc_html__( 'Icon Type', 'easy-elements' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'none',
				'options' => [
					'none' => esc_html__( 'None', 'easy-elements' ),
					'icon'  => esc_html__( 'Icon', 'easy-elements' ),
					'image' => esc_html__( 'Image', 'easy-elements' ),
					'lottie' => esc_html__( 'Lottie', 'easy-elements' ),
                ],
                'condition' => [
                    'easy_global_badge_switcher' => 'yes',
                ],
                'render_type' => 'template',
				'frontend_available' => true,
			]
		);

        $element->add_control(
			'easy_global_badge_icon',
			[
				'label'     => __( 'Choose Icon', 'easy-elements' ),
				'type'      => Controls_Manager::ICONS,
				'default'   => [
					'value'   => 'fas fa-rocket',
					'library' => 'fa-solid',
				],
				'condition' => [
					'easy_global_badge_switcher'  => 'yes',
					'easy_icon_type' => 'icon',
				],
			]
		);

		$element->add_control(
			'easy_global_badge_image',
			[
				'label'     => __( 'Choose Image', 'easy-elements' ),
				'type'      => Controls_Manager::MEDIA,
				'condition' => [
					'easy_global_badge_switcher'  => 'yes',
					'easy_icon_type' => 'image',
				],
			]
		);

		$element->add_control(
			'easy_global_badge_lottie_url',
			[
				'label'       => __( 'Animation JSON URL', 'easy-elements' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [ 'active' => true ],
				'description' => 'Use a JSON link from <a href="https://lottiefiles.com/" target="_blank">this site</a>.',
				'label_block' => true,
				'condition'   => [
					'easy_global_badge_switcher'  => 'yes',
					'easy_icon_type' => 'lottie',

				],
			]
		);

        $element->add_control(
			'easy_enable_clip_path',
			[
				'label'       => __( 'Enable Clip Path', 'easy-elements' ),
				'type'        => Controls_Manager::SWITCHER,
				'render_type' => 'template',
				'condition'   => [
					'easy_global_badge_switcher' => 'yes',
					'easy_global_badge_style'     => 'custom',
				],
			]
		);

        $element->add_control(
			'easy_dynamic_clip_path',
			[
				'label'          => __( 'Clip Path Value', 'easy-elements' ),
				'type'           => Controls_Manager::TEXTAREA,
				'description'    => 'Enter a CSS clip-path value. You can use any online clip-path generator for help.',
				'placeholder'    => __( 'Paste your Path code here. EX: polygon(50% 0%, 0% 10%, 100% 100%)', 'easy-elements' ),
				'label_block'    => true,
				'condition'      => [
					'easy_global_badge_switcher'     => 'yes',
					'easy_global_badge_style'         => 'custom',
					'easy_enable_clip_path' => 'yes',
				],
				'selectors'      => [
					'{{WRAPPER}}.easy-gb-style-custom .easy-global-badge-wrap-{{ID}}' => 'filter:blur(.25px); clip-path: {{VALUE}}; -webkit-clip-path: {{VALUE}}; -ms-clip-path: {{VALUE}};',
				],
				'style_transfer' => true,
			]
		); 


        $element->add_control(
			'easy_floting_effect_switcher',
			[
				'label' => esc_html__( 'Floating Effect', 'easy-elements' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'easy-elements' ),
				'label_off' => esc_html__( 'Hide', 'easy-elements' ),
				'return_value' => 'yes',
				'default' => 'no',
                'condition' => ['easy_global_badge_switcher' => 'yes']
			]
		);

       // === Opacity ===
        $element->add_control(
            'easyel_opacity_toggle',
            [
                'label'              => __( 'Opacity', 'easy-elements' ),
                'type'               => \Elementor\Controls_Manager::POPOVER_TOGGLE,
                'return_value'       => 'yes',
                'frontend_available' => true,
                'condition' => [
                    'easy_global_badge_switcher' => 'yes',
                    'easy_floting_effect_switcher' => 'yes'
                ]
            ]
        );

        $element->start_popover();

        $element->add_control(
            'easyel_opacity_value',
            [
                'label'     => __( 'Value', 'easy-elements' ),
                'type'           => Controls_Manager::SLIDER,
				'default'        => [
					'sizes' => [
						'start' => 0,
						'end'   => 50,
					],
					'unit'  => '%',
				],
				'labels'         => [
					__( 'From', 'easy-elements' ),
					__( 'To', 'easy-elements' ),
				],
				'scales'         => 1,
				'handles'        => 'range',
                'condition' => [
                    'easyel_opacity_toggle' => 'yes',
                ],
                'style_transfer' => true,
                'condition' => [
                    'easy_global_badge_switcher' => 'yes',
                    'easy_floting_effect_switcher' => 'yes'
                ]
            ]
        );

        $element->add_control(
            'easyel_opacity_speed',
            [
                'label'     => __( 'Speed', 'easy-elements' ),
               'type'           => Controls_Manager::SLIDER,
				'range'          => [
					'px' => [
						'min'  => 0,
						'max'  => 10,
						'step' => 0.1,
					],
				],
				'default'        => [
					'size' => 1,
				],
                'style_transfer' => true,
                'condition' => [
                    'easy_global_badge_switcher' => 'yes',
                    'easyel_opacity_toggle' => 'yes',
                    'easy_floting_effect_switcher' => 'yes'
                ],
            ]
        );

        $element->end_popover();


        // === Blur ===
        $element->add_control(
            'easyel_blur_toggle',
            [
                'label'              => __( 'Blur', 'easy-elements' ),
                'type'               => \Elementor\Controls_Manager::POPOVER_TOGGLE,
                'return_value'       => 'yes',
                'frontend_available' => true,
                'condition' => [
                    'easy_global_badge_switcher' => 'yes',
                    'easy_floting_effect_switcher' => 'yes'
                ]
            ]
        );

        $element->start_popover();

        $element->add_control(
            'easyel_blur_value',
            [
                'label'     => __( 'Value', 'easy-elements' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'default'   => [
					'sizes' => [
						'start' => 0,
						'end'   => 1,
					],
					'unit'  => 'px',
				],
				'range'     => [
					'px' => [
						'min'  => 0,
						'max'  => 3,
						'step' => 0.1,
					],
				],
				'labels'    => [
					__( 'From', 'easy-elements' ),
					__( 'To', 'easy-elements' ),
				],
				'scales'    => 1,
				'handles'   => 'range',
                'condition' => [
                    'easy_global_badge_switcher' => 'yes',
                    'easyel_blur_toggle' => 'yes',
                ],
            ]
        );

        $element->add_control(
            'easyel_blur_speed',
            [
                'label'     => __( 'Speed', 'easy-elements' ),
                'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min'  => 0,
						'max'  => 10,
						'step' => 0.1,
					],
				],
				'default'   => [
					'size' => 1,
				],
                'condition' => [
                    'easy_global_badge_switcher' => 'yes',
                    'easyel_blur_toggle' => 'yes',
                ],
            ]
        );

        $element->end_popover();

        // === Grayscale ===
        $element->add_control(
            'easyel_grayscale_toggle',
            [
                'label'              => __( 'Grayscale', 'easy-elements' ),
                'type'               => \Elementor\Controls_Manager::POPOVER_TOGGLE,
                'return_value'       => 'yes',
                'frontend_available' => true,
                'condition' => [
                    'easy_global_badge_switcher' => 'yes',
                    'easy_floting_effect_switcher' => 'yes'
                ]
            ],
           
        );

        $element->start_popover();

        $element->add_control(
            'easyel_grayscale_value',
            [
                'label'     => __( 'Value', 'easy-elements' ),
                'type'      => Controls_Manager::SLIDER,
                    'default'   => [
                        'sizes' => [
                            'start' => 0,
                            'end'   => 50,
                        ],
                        'unit'  => '%',
                    ],
                    'labels'    => [
                        __( 'From', 'easy-elements' ),
                        __( 'To', 'easy-elements' ),
                    ],
                    'scales'    => 1,
                    'handles'   => 'range',
                'condition' => [
                    'easy_global_badge_switcher' => 'yes',
                    'easyel_grayscale_toggle' => 'yes',
                ],
            ]
        );

        $element->add_control(
            'easyel_grayscale_speed',
            [
                'label'     => __( 'Speed', 'easy-elements' ),
                'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min'  => 0,
						'max'  => 10,
						'step' => 0.1,
					],
				],
				'default'   => [
					'size' => 1,
				],
                'condition' => [
                    'easy_global_badge_switcher' => 'yes',
                    'easyel_grayscale_toggle' => 'yes',
                ],
            ]
        );

        $element->end_popover();

        // scale effect 

        // === Scale Effect ===
        $element->add_control(
            'easyel_scale_toggle',
            [
                'label'              => __( 'Scale', 'easy-elements' ),
                'type'               => \Elementor\Controls_Manager::POPOVER_TOGGLE,
                'return_value'       => 'yes',
                'frontend_available' => true,
                'style_transfer'     => true,
                'condition' => [
                    'easy_global_badge_style!'           => 'stripe',
                    'easy_floting_effect_switcher' => 'yes'
                ],
                
            ]
        );

        $element->start_popover();

        $element->add_control(
            'easyel_scale_x',
            [
                'label'          => __( 'Scale X', 'easy-elements' ),
                'type'           => \Elementor\Controls_Manager::SLIDER,
                'default'        => [
                    'sizes' => [
                        'from' => 1,
                        'to'   => 1.2,
                    ],
                    'unit'  => '',
                ],
                'range'          => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 5,
                        'step' => 0.1,
                    ],
                ],
                'labels'         => [
                    __( 'From', 'easy-elements' ),
                    __( 'To', 'easy-elements' ),
                ],
                'scales'         => 1,
                'handles'        => 'range',
                'condition'      => [
                    'easyel_scale_toggle' => 'yes',
                ],
                'style_transfer' => true,
            ]
        );

        $element->add_control(
            'easyel_scale_y',
            [
                'label'          => __( 'Scale Y', 'easy-elements' ),
                'type'           => \Elementor\Controls_Manager::SLIDER,
                'default'        => [
                    'sizes' => [
                        'from' => 1,
                        'to'   => 1.2,
                    ],
                    'unit'  => '',
                ],
                'range'          => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 5,
                        'step' => 0.1,
                    ],
                ],
                'labels'         => [
                    __( 'From', 'easy-elements' ),
                    __( 'To', 'easy-elements' ),
                ],
                'scales'         => 1,
                'handles'        => 'range',
                'condition'      => [
                    'easyel_scale_toggle' => 'yes',
                ],
                'style_transfer' => true,
            ]
        );

        $element->add_control(
            'easyel_scale_speed',
            [
                'label'          => __( 'Speed', 'easy-elements' ),
                'type'           => \Elementor\Controls_Manager::SLIDER,
                'range'          => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 10,
                        'step' => 0.1,
                    ],
                ],
                'default'        => [
                    'size' => 1,
                ],
                'condition'      => [
                    'easyel_scale_toggle' => 'yes',
                ],
                'style_transfer' => true,
            ]
        );

        $element->end_popover();

        // rotate

        $element->add_control(
            'easyel_badge_rotate_toggle',
            [
                'label'              => __( 'Rotate', 'easy-elements' ),
                'type'               => \Elementor\Controls_Manager::POPOVER_TOGGLE,
                'return_value'       => 'yes',
                'frontend_available' => true,
                'condition'          =>[ 'easy_global_badge_style!' => 'stripe','easy_floting_effect_switcher' => 'yes' ],
                'style_transfer'     => true,
            ]
        );

        $element->start_popover();

        $element->add_control(
            'easyel_badge_rotatex',
            [
                'label'          => __( 'Rotate X', 'easy-elements' ),
                'type'           => \Elementor\Controls_Manager::SLIDER,
                'default'        => [
                    'sizes' => [
                        'start' => 0,
                        'end'   => 45,
                    ],
                    'unit'  => 'deg',
                ],
                'range'          => [
                    'deg' => [
                        'min' => -180,
                        'max' => 180,
                    ],
                ],
                'labels'         => [
                    __( 'From', 'easy-elements' ),
                    __( 'To', 'easy-elements' ),
                ],
                'scales'         => 1,
                'handles'        => 'range',
                'condition'      => 
                    [
                        'easyel_badge_rotate_toggle' => 'yes',
                        'easy_global_badge_style!'           => 'stripe',
                    ],
                'style_transfer' => true,
            ]
        );

        $element->add_control(
            'easyel_badge_rotatey',
            [
                'label'          => __( 'Rotate Y', 'easy-elements' ),
                'type'           => \Elementor\Controls_Manager::SLIDER,
                'default'        => [
                    'sizes' => [
                        'start' => 0,
                        'end'   => 45,
                    ],
                    'unit'  => 'deg',
                ],
                'range'          => [
                    'deg' => [
                        'min' => -180,
                        'max' => 180,
                    ],
                ],
                'labels'         => [
                    __( 'From', 'easy-elements' ),
                    __( 'To', 'easy-elements' ),
                ],
                'scales'         => 1,
                'handles'        => 'range',
                'condition'      => 
                [
                    'easyel_badge_rotate_toggle' => 'yes',
                    'easy_global_badge_style!'  => 'stripe',
                ],
                'style_transfer' => true,
            ]
        );

        $element->add_control(
            'easyel_badge_rotatez',
            [
                'label'          => __( 'Rotate Z', 'easy-elements' ),
                'type'           => \Elementor\Controls_Manager::SLIDER,
                'default'        => [
                    'sizes' => [
                        'start' => 0,
                        'end'   => 45,
                    ],
                    'unit'  => 'deg',
                ],
                'range'          => [
                    'deg' => [
                        'min' => -180,
                        'max' => 180,
                    ],
                ],
                'labels'         => [
                    __( 'From', 'easy-elements' ),
                    __( 'To', 'easy-elements' ),
                ],
                'scales'         => 1,
                'handles'        => 'range',
                'condition'      => 
                [
                    'easyel_badge_rotate_toggle' => 'yes',
                    'easy_global_badge_style!' => 'stripe',
                ],
                'style_transfer' => true,
            ]
        );

        $element->add_control(
            'easyel_badge_rotate_speed',
            [
                'label'          => __( 'Speed', 'easy-elements' ),
                'type'           => \Elementor\Controls_Manager::SLIDER,
                'range'          => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 10,
                        'step' => 0.1,
                    ],
                ],
                'default'        => [
                    'size' => 1,
                ],
                'condition'      => 
                [
                    'easyel_badge_rotate_toggle' => 'yes',
                    'easy_global_badge_style!'  => 'stripe',
                ],
                'style_transfer' => true,
            ]
        );

        $element->end_popover();

        // translate

        $element->add_control(
            'easyel_global_translate_toggle',
            [
                'label'              => __( 'Translate', 'easy-elements' ),
                'type'               => \Elementor\Controls_Manager::POPOVER_TOGGLE,
                'return_value'       => 'yes',
                'frontend_available' => true,
                'condition'          => 
                [
                    'easy_global_badge_style!' => 'stripe',
                    'easy_floting_effect_switcher' => 'yes'
                ],
            ]
        );

        $element->start_popover();

        $element->add_control(
            'easyel_badge_translatex',
            [
                'label'          => __( 'Translate X', 'easy-elements' ),
                'type'           => \Elementor\Controls_Manager::SLIDER,
                'default'        => [
                    'sizes' => [
                        'start' => -5,
                        'end'   => 5,
                    ],
                    'unit'  => 'px',
                ],
                'range'          => [
                    'px' => [
                        'min' => -100,
                        'max' => 100,
                    ],
                ],
                'labels'         => [
                    __( 'From', 'easy-elements' ),
                    __( 'To', 'easy-elements' ),
                ],
                'scales'         => 1,
                'handles'        => 'range',
                'condition'      => 
                [
                    'easyel_global_translate_toggle' => 'yes',
                    'easy_global_badge_style!' => 'stripe',
                ],
                'style_transfer' => true,
            ]
        );

        $element->add_control(
            'easyel_badge_translatey',
            [
                'label'          => __( 'Translate Y', 'easy-elements' ),
                'type'           => \Elementor\Controls_Manager::SLIDER,
                'default'        => [
                    'sizes' => [
                        'start' => -5,
                        'end'   => 5,
                    ],
                    'unit'  => 'px',
                ],
                'range'          => [
                    'px' => [
                        'min' => -100,
                        'max' => 100,
                    ],
                ],
                'labels'         => [
                    __( 'From', 'easy-elements' ),
                    __( 'To', 'easy-elements' ),
                ],
                'scales'         => 1,
                'handles'        => 'range',
                'condition'      => 
                [
                    'easyel_global_translate_toggle' => 'yes',
                    'easy_global_badge_style!'              => 'stripe',
                ],
                'style_transfer' => true,
            ]
        );

        $element->add_control(
            'easyel_badge_translate_speed',
            [
                'label'          => __( 'Speed', 'easy-elements' ),
                'type'           => \Elementor\Controls_Manager::SLIDER,
                'range'          => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 10,
                        'step' => 0.1,
                    ],
                ],
                'default'        => [
                    'size' => 1,
                ],
                'condition'      => 
                [
                    'easyel_global_translate_toggle' => 'yes',
                    'easy_global_badge_style!'  => 'stripe',
                ],
                'style_transfer' => true,
            ]
        );

        $element->end_popover();

        $element->add_control(
			'easy_disable_effect_switcher',
			[
				'label' => esc_html__( 'Disable Effects On Safari', 'easy-elements' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'easy-elements' ),
				'label_off' => esc_html__( 'Hide', 'easy-elements' ),
				'return_value' => 'yes',
				'default' => 'no',
                'condition'      => 
                [
                    'easy_global_badge_switcher' => 'yes',
                ],
			]
		);

        $element->add_control(
			'easy_global_badge_zindex',
			[
				'label'          => __( 'Z-Index', 'easy-elements-pro' ),
				'type'           => Controls_Manager::NUMBER,
				'step'           => 1,
				'description'    => __( 'Default is 6', 'easy-elements-pro' ),
				'selectors'      => [
					'{{WRAPPER}} .easy-global-badge-wrap-{{ID}}' => 'z-index: {{VALUE}}',
				],
				'condition'      => [
					'easy_global_badge_switcher' => 'yes',
				],
				'style_transfer' => true,
			]
		);

        $element->start_controls_tabs( 'badge_tabs' );

        /** ---------- Layout Tab ---------- **/
        $element->start_controls_tab(
            'badge_layout_tab',
            [
                'label' => __( 'Badge Position', 'easy-elements-pro' ),
                'condition' => [
                    'easy_global_badge_switcher' => 'yes',
                ],
            ]
        );

        // Badge position
        $element->add_control(
            'horizontal_badge_position',
            [
                'label' => __( 'Horizontal Position', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'prefix_class'   => 'easy-global-pos-',
                'options' => [
                    'left' => [
                        'title' => __( 'Top Left', 'easy-elements-pro' ),
                        'icon'  => 'eicon-h-align-left',
                    ],
                    'right' => [
                        'title' => __( 'Top Right', 'easy-elements-pro' ),
                        'icon'  => 'eicon-h-align-right',
                    ],
                ],
                'default' => 'right',
                'toggle' => true,
                'condition'      => [
					'easy_global_badge_switcher' => 'yes',
				],
                'selectors'      => [
					
				],
				'style_transfer' => true,
				'render_type'  => 'template',
            ]
        );

        $element->add_control(
            'vertical_badge_position',
            [
                'label' => __( 'Vertical Position', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'prefix_class'   => 'easy-global-pos-',
                'options'        => [
					'top'    => [
						'title' => __( 'Top', 'easy-elements-pro' ),
						'icon'  => 'eicon-v-align-top',
					],
					'bottom' => [
						'title' => __( 'Bottom', 'easy-elements-pro' ),
						'icon'  => 'eicon-v-align-bottom',
					],
				],
				'default'        => 'top',
                'default' => 'right',
                'toggle' => true,
                'condition'      => [
					'easy_global_badge_switcher' => 'yes',
                    'easy_global_badge_style' => ['custom', 'circle'],
				],
                'selectors'      => [
					
				],
				'style_transfer' => true,
				'render_type'  => 'template',
            ]
        );

        $element->add_responsive_control(
			'easy_horizontal_offset',
			[
				'label'          => __( 'Horizontal Offset', 'easy-elements-pro' ),
				'type'           => Controls_Manager::SLIDER,
				'size_units'     => [ 'px', '%' ],
				'range'          => [
					'px' => [
						'min' => 0,
						'max' => 200,
					],
				],
				'condition'      => [
					'easy_global_badge_switcher' => 'yes',
					'easy_global_badge_style!'    => [ 'triangle' ],
				],
				'selectors'      => [
					'{{WRAPPER}}.easy-gbadge-yes .easy-global-badge-wrap-{{ID}}'             => 'left: {{SIZE}}{{UNIT}}; right: auto;',
					'{{WRAPPER}}.easy-gbadge-yes .easy-global-badge-wrap-{{ID}} .easy-badge-inner-area' => 'left: {{SIZE}}{{UNIT}}; right: auto;',
				],
				'style_transfer' => true,
			]
		);

		$element->add_responsive_control(
			'easy_vertical_offset',
			[
				'label'          => __( 'Vertical Offset', 'easy-elements-pro' ),
				'type'           => Controls_Manager::SLIDER,
				'size_units'     => [ 'px', '%' ],
				'range'          => [
					'px' => [
						'min' => 0,
						'max' => 200,
					],
				],
                'condition'      => [
					'easy_global_badge_switcher' => 'yes',
					'easy_global_badge_style!'    => [ 'triangle' ],
				],
				'selectors'      => [
					'{{WRAPPER}}.easy-gbadge-yes .easy-global-badge-wrap-{{ID}}'  => 'top: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}}.easy-gbadge-yes .easy-global-badge-wrap-{{ID}} .easy-badge-inner-area' => 'top: {{SIZE}}{{UNIT}};',
				],
				'style_transfer' => true,
			]
		);

        $element->add_responsive_control(
			'easy_strip_width',
			[
				'label'          => __( 'width', 'easy-elements-pro' ),
				'type'           => Controls_Manager::SLIDER,
				'size_units'     => [ 'px', '%' ],
				'range'          => [
					'px' => [
						'min' => 0,
						'max' => 900,
					],
				],
                'condition'      => [
					'easy_global_badge_switcher' => 'yes',
					'easy_global_badge_style'    => [ 'stripe' ],
				],
				'selectors'      => [
					'{{WRAPPER}}.easy-gbadge-yes .easy-global-badge-wrap-{{ID}}'  => 'width: {{SIZE}}{{UNIT}};',
				],
				'style_transfer' => true,
			]
		);

        $element->add_responsive_control(
			'easy_triangle_width',
			[
				'label'          => __( 'Size', 'easy-elements-pro' ),
				'type'           => Controls_Manager::SLIDER,
				'size_units'     => [ 'px', '%' ],
				'range'          => [
					'px' => [
						'min' => 0,
						'max' => 900,
					],
				],
                'condition'      => [
					'easy_global_badge_switcher' => 'yes',
					'easy_global_badge_style'    => [ 'triangle' ],
				],
				'selectors'      => [
					'{{WRAPPER}}.easy-gbadge-yes .easy-global-badge-wrap-{{ID}}'  => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
				'style_transfer' => true,
			]
		);

        $element->add_responsive_control(
			'easy_circle_size',
			[
				'label'          => __( 'Circle Size (Use Only Circle)', 'easy-elements-pro' ),
				'type'           => Controls_Manager::SLIDER,
				'size_units'     => [ 'px', '%' ],
				'range'          => [
					'px' => [
						'min' => 0,
						'max' => 800,
					],
				],
                'condition'      => [
					'easy_global_badge_switcher' => 'yes',
					'easy_global_badge_style'    => [ 'circle' ],
				],
				'selectors'      => [
					'{{WRAPPER}}.easy-gbadge-yes .easy-global-badge-wrap-{{ID}}'  => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',				
				],
				'style_transfer' => true,
			]
		);

        $element->end_controls_tab();

        /** ---------- Style Tab ---------- **/
        $element->start_controls_tab(
            'badge_style_tab',
            [
                'label' => __( 'Badge Style', 'easy-elements-pro' ),
                'condition' => [
                    'easy_global_badge_switcher' => 'yes',
                ],
            ]
        ); 
        
        $element->add_control(
            'badge_text_color',
            [
                'label' => __( 'Text Color', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .easy-global-badge-text, {{WRAPPER}} .easy-gbadge-yes.easy-gb-style-triangle .easy-global-badge-wrap span, {{WRAPPER}} .easy-gbadge-yes.easy-gb-style-triangle.easy-global-pos-right .easy-global-badge-wrap span' => 'color: {{VALUE}};',
                ],
                'condition'      => [
					'easy_global_badge_switcher' => 'yes',
				],
            ]
        );
        
        $element->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'badge_background_color',
				'types' => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .easy-global-badge-wrap',
                'condition'      => [
					'easy_global_badge_switcher' => 'yes',
				],
			]
		);

        $element->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'badge_typography',
                'selector' => '{{WRAPPER}} .easy-global-badge-text, {{WRAPPER}} .easy-gbadge-yes.easy-gb-style-triangle.easy-global-pos-right .easy-global-badge-wrap span',
            ]
        );

        $element->add_responsive_control(
			'easy_global_badge_radius',
			[
				'label'          => __( 'Border Radius', 'easy-elements-pro' ),
				'type'           => Controls_Manager::DIMENSIONS,
				'size_units'     => [ 'px', 'em' ],
				'condition'      => [
					'easy_global_badge_switcher' => 'yes',
					'easy_global_badge_style'         => [ 'flag', 'circle' ],
				],
				'selectors'      => [
                    '{{WRAPPER}}.easy-gbadge-yes .easy-global-badge-wrap-{{ID}}' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}}.easy-gbadge-yes .easy-global-badge-wrap-{{ID}} .easy-badge-inner-area' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'style_transfer' => true,
			]
		);

        

        $element->add_responsive_control(
			'easy_custom_layout_badge_radius',
			[
				'label'          => __( 'Border Radius', 'easy-elements-pro' ),
				'type'           => Controls_Manager::DIMENSIONS,
				'size_units'     => [ 'px', 'em' ],
				'condition'      => [
					'easy_global_badge_switcher' => 'yes',
					'easy_enable_clip_path!' => 'yes',
					'easy_global_badge_style'         => [ 'custom' ],
				],
				'selectors'      => [
					'{{WRAPPER}} .easy-global-badge-wrap-{{ID}}' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'style_transfer' => true,
			]
		);        

        $element->add_control(
			'easy_bookmark_notice',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => __( 'Use <b>Line Height</b> to control height.', 'easy-elements-pro' ),
				'content_classes' => 'papro-upgrade-notice',
				'condition'       => [
					'easy_global_badge_switcher' => 'yes',
					'easy_global_badge_style'     => 'bookmark',
				],
			]
		);

        $element->add_responsive_control(
			'easy_bookmark_pading',
			[
				'label'              => __( 'Padding', 'easy-elements-pro' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ 'px', 'em' ],
				'condition'          => [
					'easy_global_badge_switcher' => 'yes',
					'easy_global_badge_style'     => 'bookmark',
				],
				'selectors'          => [
					'{{WRAPPER}}.easy-gb-style-bookmark .easy-global-badge-wrap-{{ID}}' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'style_transfer'     => true,
			]
		);

        $element->add_responsive_control(
            'badge_padding',
            [
                'label' => __( 'Padding', 'easy-elements-pro' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px','%','em'],
                'selectors' => [
                    '{{WRAPPER}} .easy-global-badge-wrap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition'      => [
					'easy_global_badge_switcher' => 'yes',
					'easy_global_badge_style!'    => [ 'bookmark', 'triangle' ],
				],
            ]
        );

        // Box Shadow
        $element->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'badge_box_shadow',
                'selector' => '{{WRAPPER}} .easy-global-badge-wrap',
            ]
        );

		$element->add_responsive_control(
			'easy_icon_size',
			[
				'label'          => __( 'Icon Size', 'easy-elements-pro' ),
				'type'           => Controls_Manager::SLIDER,
				'size_units'     => [ 'px', 'em' ],
				'range'          => [
					'px' => [
						'min' => 0,
						'max' => 500,
					],
				],
				'condition'      => [
					'easy_global_badge_switcher'   => 'yes',
					'easy_icon_type!' => 'none',
				],
				'selectors'      => [
					'{{WRAPPER}}:not(.easy-gb-style-bookmark) > .easy-global-badge-wrap-{{ID}} .easy-gb-icon' => 'font-size: {{SIZE}}{{UNIT}}; line-height:{{SIZE}}{{UNIT}}',
					'{{WRAPPER}}.easy-gb-style-bookmark > .easy-global-badge-wrap-{{ID}} .easy-gb-icon' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} > .easy-global-badge-wrap-{{ID}} .easy-gb-icon, {{WRAPPER}} > .easy-global-badge-wrap-{{ID}} .easy-gb-lottie-animation, {{WRAPPER}}:not(.easy-gb-style-bookmark) > .easy-global-badge-wrap-{{ID}} .easy-gb-img ' => 'width:{{SIZE}}{{UNIT}}; height:{{SIZE}}{{UNIT}};',
				],
				'style_transfer' => true,
			]
		);

        $element->add_control(
			'easy_icon_color',
			[
				'label'          => __( 'Icon Color', 'easy-elements-pro' ),
				'type'           => Controls_Manager::COLOR,
				'condition'      => [
					'easy_global_badge_switcher'  => 'yes',
					'easy_icon_type' => 'icon',
				],
				'selectors'      => [
					'{{WRAPPER}} .easy-global-badge-wrap-{{ID}} .easy-gb-icon' => 'color: {{VALUE}}; fill: {{VALUE}};',
				],
				'style_transfer' => true,
			]
		);

        $element->end_controls_tab();

        /** ---------- End Tabs ---------- **/
        $element->end_controls_tabs();

        $element->end_controls_section();

    }

    public function easy_print_template( $template, $element ) {

        if ( ! $template && 'widget' === $element->get_type() ) {
            return;
        }

        $before_template = $template;
        ob_start();
        ?>
    <#
        var isEnabled = ( 'yes' === settings.easy_global_badge_switcher ) ? true : false;

        if ( isEnabled ) {

            var text = settings.badge_text,
                iconEnabled = ( 'none' !== settings.easy_icon_type ),
                floatingEnabled = ( 'yes' === settings.easy_floting_effect_switcher ),
                badgeSettings = {
                    text: text,
                    style: settings.easy_global_badge_style || 'stripe'
                };

            // Handle icon/image/lottie
            if ( iconEnabled ) {
                var type = settings.easy_icon_type,
                    icon = {};

                badgeSettings.iconType = type;

                switch ( type ) {
                    case 'icon':
                        icon = settings.easy_global_badge_icon;
                        break;

                    case 'image':
                        icon.url = settings.easy_global_badge_image.url;
                        break;

                    case 'lottie':
                        icon.url = settings.easy_global_badge_lottie_url;
                        icon.loop = true;
                        break;

                    default:
                        icon = false;
                }
            } else {
                icon = false;
            }

            badgeSettings.icon = icon;

            // Floating Effects
            if ( floatingEnabled ) {
                var floatingSettings = {};

                // Opacity
                if ( 'yes' === settings.easyel_opacity_toggle ) {
                    floatingSettings.opacity = {
                        from: ( settings.easyel_opacity_value.sizes.start || 0 ) / 100,
                        to: ( settings.easyel_opacity_value.sizes.end || 100 ) / 100,
                        speed: ( settings.easyel_opacity_speed.size || 1 ) * 1000
                    };
                }

                // Blur
                if ( 'yes' === settings.easyel_blur_toggle ) {
                    floatingSettings.blur = {
                        from: 'blur(' + ( settings.easyel_blur_value.sizes.start || 0 ) + 'px)',
                        to: 'blur(' + ( settings.easyel_blur_value.sizes.end || 0 ) + 'px)',
                        speed: ( settings.easyel_blur_speed.size || 1 ) * 1000
                    };
                }

                // Grayscale
                if ( 'yes' === settings.easyel_grayscale_toggle ) {
                    floatingSettings.grayscale = {
                        from: ( settings.easyel_grayscale_value.sizes.start || 0 ) + '%',
                        to: ( settings.easyel_grayscale_value.sizes.end || 100 ) + '%',
                        speed: ( settings.easyel_grayscale_speed.size || 1 ) * 1000
                    };
                }

                // Scale
                if ( 'yes' === settings.easyel_scale_toggle ) {
                    floatingSettings.scale = {
                        x_from: settings.easyel_scale_x.sizes.from || 1,
                        x_to: settings.easyel_scale_x.sizes.to || 1.2,
                        y_from: settings.easyel_scale_y.sizes.from || 1,
                        y_to: settings.easyel_scale_y.sizes.to || 1.2,
                        speed: ( settings.easyel_scale_speed.size || 1 ) * 1000
                    };
                }

                // Rotate
                if ( 'yes' === settings.easyel_badge_rotate_toggle ) {
                    floatingSettings.rotate = {
                        x_from: settings.easyel_badge_rotatex.sizes.start || 0,
                        x_to: settings.easyel_badge_rotatex.sizes.end || 0,
                        y_from: settings.easyel_badge_rotatey.sizes.start || 0,
                        y_to: settings.easyel_badge_rotatey.sizes.end || 0,
                        z_from: settings.easyel_badge_rotatez.sizes.start || 0,
                        z_to: settings.easyel_badge_rotatez.sizes.end || 0,
                        speed: ( settings.easyel_badge_rotate_speed.size || 1 ) * 1000
                    };
                }

                // Translate
                if ( 'yes' === settings.easyel_global_translate_toggle ) {
                    floatingSettings.translate = {
                        x_from: settings.easyel_badge_translatex.sizes.start || 0,
                        x_to: settings.easyel_badge_translatex.sizes.end || 0,
                        y_from: settings.easyel_badge_translatey.sizes.start || 0,
                        y_to: settings.easyel_badge_translatey.sizes.end || 0,
                        speed: ( settings.easyel_badge_translate_speed.size || 1 ) * 1000
                    };
                }

                badgeSettings.floating = floatingSettings;
            }

            // Attach badge data to wrapper
            view.addRenderAttribute( 'badge_data', {
                'id': 'easy-easygbadge-data-wrap-' + view.getID(),
                'class': 'easy-gb-wrap-wrapper ' + view.container.type,
                'data-easygbadge': JSON.stringify( badgeSettings )
            } );
    #>
        <div {{{ view.getRenderAttributeString( 'badge_data' ) }}} style="position: absolute;"></div>
    <#
        }
    #>
        <?php

        $slider_content = ob_get_clean();
        $template = $slider_content . $before_template;

        return $template;
    }


    public function easy_before_render( $element ) {

        $id         = $element->get_id();
        $settings   = $element->get_settings_for_display();
        $element_type = $element->get_type();

        // Enable switch
        if ( empty( $settings['easy_global_badge_switcher'] ) || 'yes' !== $settings['easy_global_badge_switcher'] ) {
            return;
        }

        // Basic badge data
        $badge_settings = [
            'text' => esc_html( $settings['badge_text'] ?? '' ),
            'style' => $settings['easy_global_badge_style'] ?? 'stripe',
        ];

        // Handle icon/image/lottie
        $icon_type = $settings['easy_icon_type'] ?? 'none';
        $icon_data = false;

        switch ( $icon_type ) {
            case 'icon':
                if ( ! empty( $settings['easy_global_badge_icon']['value'] ) ) {
                    $icon_data = $settings['easy_global_badge_icon'];
                }
                break;

            case 'image':
                if ( ! empty( $settings['easy_global_badge_image']['url'] ) ) {
                    $icon_data = [
                        'url' => esc_url( $settings['easy_global_badge_image']['url'] ),
                        'alt' => Control_Media::get_image_alt( $settings['easy_global_badge_image'] ),
                    ];
                }
                break;

            case 'lottie':
                if ( ! empty( $settings['easy_global_badge_lottie_url'] ) ) {
                    $icon_data = [
                        'url'  => esc_url( $settings['easy_global_badge_lottie_url'] ),
                        'loop' => true, 
                    ];
                }
                break;
        }

        $badge_settings['iconType'] = $icon_type;
        $badge_settings['icon']     = $icon_data;

        // Floating effect
        if ( isset( $settings['easy_floting_effect_switcher'] ) && 'yes' === $settings['easy_floting_effect_switcher'] ) {

            $floating_settings = [];

            // Opacity animation
            if ( ! empty( $settings['easyel_opacity_toggle'] ) && 'yes' === $settings['easyel_opacity_toggle'] ) {
                $floating_settings['opacity'] = [
                    'from'  => ( $settings['easyel_opacity_value']['sizes']['start'] ?? 0 ) / 100,
                    'to'    => ( $settings['easyel_opacity_value']['sizes']['end'] ?? 100 ) / 100,
                    'speed' => ( $settings['easyel_opacity_speed']['size'] ?? 1 ) * 1000,
                ];
            }

            // Blur effect
            if ( ! empty( $settings['easyel_blur_toggle'] ) && 'yes' === $settings['easyel_blur_toggle'] ) {
                $floating_settings['blur'] = [
                    'from'  => 'blur(' . ( $settings['easyel_blur_value']['sizes']['start'] ?? 0 ) . 'px)',
                    'to'    => 'blur(' . ( $settings['easyel_blur_value']['sizes']['end'] ?? 0 ) . 'px)',
                    'speed' => ( $settings['easyel_blur_speed']['size'] ?? 1 ) * 1000,
                ];
            }

            // Grayscale effect
            if ( ! empty( $settings['easyel_grayscale_toggle'] ) && 'yes' === $settings['easyel_grayscale_toggle'] ) {
                $floating_settings['grayscale'] = [
                    'from'  => ( $settings['easyel_grayscale_value']['sizes']['start'] ?? 0 ) . '%',
                    'to'    => ( $settings['easyel_grayscale_value']['sizes']['end'] ?? 100 ) . '%',
                    'speed' => ( $settings['easyel_grayscale_speed']['size'] ?? 1 ) * 1000,
                ];
            }

            // Scale animation
            if ( ! empty( $settings['easyel_scale_toggle'] ) && 'yes' === $settings['easyel_scale_toggle'] ) {
                $floating_settings['scale'] = [
                    'x_from' => $settings['easyel_scale_x']['sizes']['from'] ?? 1,
                    'x_to'   => $settings['easyel_scale_x']['sizes']['to'] ?? 1.2,
                    'y_from' => $settings['easyel_scale_y']['sizes']['from'] ?? 1,
                    'y_to'   => $settings['easyel_scale_y']['sizes']['to'] ?? 1.2,
                    'speed'  => ( $settings['easyel_scale_speed']['size'] ?? 1 ) * 1000,
                ];
            }

            // Rotate animation
            if ( ! empty( $settings['easyel_badge_rotate_toggle'] ) && 'yes' === $settings['easyel_badge_rotate_toggle'] ) {
                $floating_settings['rotate'] = [
                    'x_from' => $settings['easyel_badge_rotatex']['sizes']['start'] ?? 0,
                    'x_to'   => $settings['easyel_badge_rotatex']['sizes']['end'] ?? 0,
                    'y_from' => $settings['easyel_badge_rotatey']['sizes']['start'] ?? 0,
                    'y_to'   => $settings['easyel_badge_rotatey']['sizes']['end'] ?? 0,
                    'z_from' => $settings['easyel_badge_rotatez']['sizes']['start'] ?? 0,
                    'z_to'   => $settings['easyel_badge_rotatez']['sizes']['end'] ?? 0,
                    'speed'  => ( $settings['easyel_badge_rotate_speed']['size'] ?? 1 ) * 1000,
                ];
            }

            // Translate animation
            if ( ! empty( $settings['easyel_global_translate_toggle'] ) && 'yes' === $settings['easyel_global_translate_toggle'] ) {
                $floating_settings['translate'] = [
                    'x_from' => $settings['easyel_badge_translatex']['sizes']['start'] ?? 0,
                    'x_to'   => $settings['easyel_badge_translatex']['sizes']['end'] ?? 0,
                    'y_from' => $settings['easyel_badge_translatey']['sizes']['start'] ?? 0,
                    'y_to'   => $settings['easyel_badge_translatey']['sizes']['end'] ?? 0,
                    'speed'  => ( $settings['easyel_badge_translate_speed']['size'] ?? 1 ) * 1000,
                ];
            }

            $badge_settings['floating'] = $floating_settings;
        }

        $element->add_render_attribute( '_wrapper', 'data-easygbadge', wp_json_encode( $badge_settings ) );

        if ( 'widget' === $element_type && \Elementor\Plugin::instance()->editor->is_edit_mode() ) {
            echo '<div id="easy-easygbadge-data-wrap-' . esc_attr( $id ) . '" data-easygbadge="' . esc_attr( wp_json_encode( $badge_settings ) ) . '"></div>';
        }
    }


}