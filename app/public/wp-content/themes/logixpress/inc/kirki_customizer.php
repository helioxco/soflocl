<?php
/**
 * logixpress customizer
 *
 * @package logixpress
 */

// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Added Panels & Sections
 */


if ( ! function_exists( 'logixpress_customizer_panels_sections' ) ) {
    function logixpress_customizer_panels_sections( $wp_customize ) {
        //Add panel
        $wp_customize->add_panel( 'logixpress_customizer', [
            'priority' => 1,
            'title'    => esc_html__( 'Logixpress Theme Options', 'logixpress' ),
        ] );

        /**
         * Customizer Section
         */
        $wp_customize->add_section( 'header_top_setting', [
            'title'       => esc_html__( 'General Settings', 'logixpress' ),
            'description' => '',
            'priority'    => 5,
            'capability'  => 'edit_theme_options',
            'panel'       => 'logixpress_customizer',
        ] );

        $wp_customize->add_section( '404_page', [
            'title'       => esc_html__( '404 Page Settings', 'logixpress' ),
            'description' => '',
            'priority'    => 18,
            'capability'  => 'edit_theme_options',
            'panel'       => 'logixpress_customizer',
        ] );

        $wp_customize->add_section( 'logixpress_blog_option', [
            'title'       => esc_html__( 'Blog Settings', 'logixpress' ),
            'description' => 'If you want to change your blog & single blog option, change here!',
            'priority'    => 12,
            'capability'  => 'edit_theme_options',
            'panel'       => 'logixpress_customizer',
        ] );


        $wp_customize->add_section('logixpress_blog_single', [
            'title' => __('Blog Single Settings', 'logixpress'),
            'description' => 'If you want to change your single blog options, change from here',
            'priority' => 14,
            'capability' => 'edit_theme_options',
            'panel' => 'logixpress_customizer',
        ]);

        $wp_customize->add_section ( 'logixpress_on_off_post_type', [
            'title'       => esc_html__( 'Post Type Settings', 'logixpress' ),
            'description' => 'If you want to change your all post type slug, change here!',
            'priority'    => 15,
            'capability'  => 'edit_theme_options',
            'panel'       => 'logixpress_customizer',
        ] );

        // Add Site Identity Section to Logixpress Theme Options
        $wp_customize->add_section( 'site_identity', [
            'title'       => esc_html__( 'Logo Settings', 'logixpress' ),
            'priority'    => 5,
            'capability'  => 'edit_theme_options',
            'panel'       => 'logixpress_customizer',
        ] );

        // Header Settings
        $wp_customize->add_section( 'logixpress_header_settings', [
            'title'       => esc_html__( 'Header Settings', 'logixpress' ),
            'description' => esc_html__( 'Customize your header layout, style, and behavior', 'logixpress' ),
            'priority'    => 16,
            'capability'  => 'edit_theme_options',
            'panel'       => 'logixpress_customizer',
        ] );

        // Footer Settings
        $wp_customize->add_section( 'logixpress_footer_settings', [
            'title'       => esc_html__( 'Footer Settings', 'logixpress' ),
            'description' => esc_html__( 'Customize your footer layout and content', 'logixpress' ),
            'priority'    => 17,
            'capability'  => 'edit_theme_options',
            'panel'       => 'logixpress_customizer',
        ] );

        // Color Settings
        $wp_customize->add_section( 'logixpress_color_settings', [
            'title'       => esc_html__( 'Color Settings', 'logixpress' ),
            'description' => esc_html__( 'Customize your theme colors and color scheme', 'logixpress' ),
            'priority'    => 8,
            'capability'  => 'edit_theme_options',
            'panel'       => 'logixpress_customizer',
        ] );

        // Typography Settings
        $wp_customize->add_section( 'typo_setting', [
            'title'       => esc_html__( 'Typography Settings', 'logixpress' ),
            'description' => esc_html__( 'Customize fonts for your entire website', 'logixpress' ),
            'priority'    => 9,
            'capability'  => 'edit_theme_options',
            'panel'       => 'logixpress_customizer',
        ] );


        // Performance Settings
        $wp_customize->add_section( 'logixpress_performance_settings', [
            'title'       => esc_html__( 'Performance Settings', 'logixpress' ),
            'description' => esc_html__( 'Optimize your website performance', 'logixpress' ),
            'priority'    => 19,
            'capability'  => 'edit_theme_options',
            'panel'       => 'logixpress_customizer',
        ] );

        // Advanced Settings
        $wp_customize->add_section( 'logixpress_advanced_settings', [
            'title'       => esc_html__( 'Advanced Settings', 'logixpress' ),
            'description' => esc_html__( 'Advanced customization options', 'logixpress' ),
            'priority'    => 20,
            'capability'  => 'edit_theme_options',
            'panel'       => 'logixpress_customizer',
        ] );
    }
}

add_action( 'customize_register', 'logixpress_customizer_panels_sections' );


if ( ! function_exists( '_header_top_fields' ) ) {
    function _header_top_fields( $fields ) {

        $fields[] = [
            'type'     => 'switch',
            'settings' => 'logixpress_preloader',
            'label'    => esc_html__( 'Preloader On/Off', 'logixpress' ),
            'section'  => 'header_top_setting',
            'default'  => '0',
            'priority' => 10,
            'choices'  => [
                'on'  => esc_html__( 'Enable', 'logixpress' ),
                'off' => esc_html__( 'Disable', 'logixpress' ),
            ],
        ];
        $fields[] = [
            'type'     => 'color',
            'settings' => 'logixpress_preloader_color',
            'label'    => esc_html__( 'Preloader Background Color', 'logixpress' ),
            'section'  => 'header_top_setting',
            'default'  => 'transparent',
            'priority' => 10,
            'choices'  => [
                'alpha' => true,
            ],
            'output'   => [
                [
                    'element'  => '#de-loader',
                    'property' => 'background',
                ],
            ],
            'active_callback' => [
                [
                    'setting'  => 'logixpress_preloader',
                    'operator' => '===',
                    'value'    => true,
                ],
            ],
        ];
        
        $fields[] = [
            'type'     => 'color',
            'settings' => 'logixpress_preloader_dot_color',
            'label'    => esc_html__( 'Preloader Dot Color', 'logixpress' ),
            'section'  => 'header_top_setting',
            'default'  => '',
            'priority' => 10,
            'choices'  => [
                'alpha' => true,
            ],
            'output' =>
            [
                [
                'element' => '.lds-roller div:after',
                'property' => 'background',
                ],
            ],
            'active_callback' => [
                [
                    'setting' => 'logixpress_preloader',
                    'operator' => '===',
                    'value' => true,
                ]
            ],

        ];


        $fields[] = [
            'type'     => 'switch',
            'settings' => 'logixpress_backtotop',
            'label'    => esc_html__( 'Back To Top On/Off', 'logixpress' ),
            'section'  => 'header_top_setting',
            'default'  => '0',
            'priority' => 10,
            'choices'  => [
                'on'  => esc_html__( 'Enable', 'logixpress' ),
                'off' => esc_html__( 'Disable', 'logixpress' ),
            ],
        ];

        $fields[] = [
            'type'     => 'color',
            'settings' => 'logixpress_backtotop_color',
            'label'    => esc_html__( 'Background Color', 'logixpress' ),
            'section'  => 'header_top_setting',
            'default'  => '',
            'priority' => 11,
            'choices'  => [
                'alpha' => true,
            ],
            'output'   => [
                [
                    'element'  => '#top-to-bottom',
                    'property' => 'background-color',
                ],
            ],
            'active_callback' => [
                [
                    'setting'  => 'logixpress_backtotop',
                    'operator' => '===',
                    'value'    => true,
                ],
            ],
        ];

        $fields[] = [
            'type'     => 'color',
            'settings' => 'logixpress_backtotop_icon_color',
            'label'    => esc_html__( 'Icon Color', 'logixpress' ),
            'section'  => 'header_top_setting',
            'default'  => '',
            'priority' => 12,
            'choices'  => [
                'alpha' => true,
            ],
            'output'   => [
                [
                    'element'  => '#top-to-bottom i',
                    'property' => 'color',
                ],
            ],
            'active_callback' => [
                [
                    'setting'  => 'logixpress_backtotop',
                    'operator' => '===',
                    'value'    => true,
                ],
            ],
        ];

        return $fields;
    }
}
add_filter( 'kirki/fields', '_header_top_fields' );


// 404

if ( ! function_exists( 'logixpress_404_fields' ) ) {
function logixpress_404_fields( $fields ) {
    // 404 settings
    $fields[] = [
        'type'        => 'image',
        'settings'    => 'logixpress_404_bg',
        'label'       => esc_html__( '404 Image.', 'logixpress' ),
        'description' => esc_html__( '404 Image.', 'logixpress' ),
        'section'     => '404_page',
    ];
    $fields[] = [
        'type'     => 'text',
        'settings' => 'logixpress_error_title',
        'label'    => esc_html__( 'Not Found Title', 'logixpress' ),
        'section'  => '404_page',
        'default'  => esc_html__( '404', 'logixpress' ),
        'priority' => 10,
    ];
    $fields[] = [
        'type'     => 'textarea',
        'settings' => 'logixpress_error_desc',
        'label'    => esc_html__( '404 Description Text', 'logixpress' ),
        'section'  => '404_page',
        'default'  => esc_html__( 'Oops! The page you are looking for does not exist. It might have been moved or deleted', 'logixpress' ),
        'priority' => 10,
    ];
    $fields[] = [
        'type'     => 'text',
        'settings' => 'logixpress_error_link_text',
        'label'    => esc_html__( '404 Link Text', 'logixpress' ),
        'section'  => '404_page',
        'default'  => esc_html__( 'Back To Home', 'logixpress' ),
        'priority' => 10,
    ];
    $fields[] = [
        'type'        => 'custom',
        'settings'    => 'custom_css_help',
        'label'       => esc_html__( 'Need Help?', 'logixpress' ),
        'description' => wp_kses_post( __( 'Learn more about CSS by visiting <a href="#" target="_blank">this guide</a>.', 'logixpress' ) ),
        'section'     => '404_page',
        'default'     => '',
        'priority'    => 10,
    ];
    return $fields;
}
}
add_filter( 'kirki/fields', 'logixpress_404_fields' );


// blog fields
if ( ! function_exists( 'logixpress_blog_page_fields' ) ) {
function logixpress_blog_page_fields( $fields ) {
    $fields[] = [
        'type'        => 'select',
        'settings'    => 'blog_layout',
        'label'       => esc_html__( 'Blog Layout.', 'logixpress' ),
        'section'     => 'logixpress_blog_option',
        'placeholder' => esc_html__( 'Choose an option', 'logixpress' ),
        'default'     => 'full',
		'choices'     => [
			'full' => esc_html__( 'Full Layout', 'logixpress' ),
			'2left' => esc_html__( 'Left Sidebar', 'logixpress' ),
			'2right' => esc_html__( 'Right Sidebar', 'logixpress' ),
		],
    ];

    
    $fields[] = [
        'type'        => 'select',
        'settings'    => 'blog_grid',
        'label'       => esc_html__( 'Blog Grid Column.', 'logixpress' ),
        'section'     => 'logixpress_blog_option',
        'placeholder' => esc_html__( 'Choose an option', 'logixpress' ),
        'default'     => '12',
		'choices'     => [
			'12' => esc_html__( '1 Column', 'logixpress' ),
			'6' => esc_html__( '2 Column', 'logixpress' ),
			'4' => esc_html__( '3 Column', 'logixpress' ),
			'3' => esc_html__( '4 Column', 'logixpress' ),
			'2' => esc_html__( '6 Column', 'logixpress' ),
		],
    ];
    $fields[] = [
        'type'        => 'switch',
        'settings'    => 'blog_author_post',
        'label'       => esc_html__( 'Author Name Show /Hide.', 'logixpress' ),
        'section'     => 'logixpress_blog_option',
        'placeholder' => esc_html__( 'Choose an option', 'logixpress' ),
        'default'     => 'show',
		'choices'     => [
			'show' => esc_html__( 'Show', 'logixpress' ),
			'hide' => esc_html__( 'Hide', 'logixpress' ),
		],
    ];
    $fields[] = [
        'type'        => 'switch',
        'settings'    => 'blog_date',
        'label'       => esc_html__( 'Date Show /Hide.', 'logixpress' ),
        'section'     => 'logixpress_blog_option',
        'placeholder' => esc_html__( 'Choose an option', 'logixpress' ),
        'default'     => 'show',
		'choices'     => [
			'show' => esc_html__( 'Show', 'logixpress' ),
			'hide' => esc_html__( 'Hide', 'logixpress' ),
		],
    ];
    $fields[] = [
        'type'        => 'switch',
        'settings'    => 'blog_category',
        'label'       => esc_html__( 'Category Show /Hide.', 'logixpress' ),
        'section'     => 'logixpress_blog_option',
        'placeholder' => esc_html__( 'Choose an option', 'logixpress' ),
        'default'     => 'show',
		'choices'     => [
			'show' => esc_html__( 'Show', 'logixpress' ),
			'hide' => esc_html__( 'Hide', 'logixpress' ),
		],
    ];
    $fields[] = [
        'type'        => 'text',
        'settings'    => 'read_more_text',
        'label'       => esc_html__( 'Read More Text', 'logixpress' ),
        'section'     => 'logixpress_blog_option',
        'default'  => esc_html__( 'Read More', 'logixpress' ),
    ];
    return $fields;
}
}
add_filter( 'kirki/fields', 'logixpress_blog_page_fields' );

// single options

if ( ! function_exists( 'logixpress_single_options' ) ) {
function logixpress_single_options($fields){
    $fields[] = [
        'type' => 'select',
        'settings' => 'single_layout',
        'label' => __('Single Layout', 'logixpress'),
        'section' => 'logixpress_blog_single',
        'placeholder' => __('Choose Option', 'logixpress'),
        'default' => 'full',
        'choices' => [
            'full' => esc_html__( 'Full Layout', 'logixpress' ),
            '2left' => esc_html__( 'Left Sidebar', 'logixpress' ),
            '2right' => esc_html__( 'Right Sidebar', 'logixpress' ),
        ],
    ];
     $fields[] = [
        'type'        => 'switch',
        'settings'    => 'single_blog_author_meta',
        'label'       => esc_html__( 'Single Blog Author Meta Show /Hide.', 'logixpress' ),
        'section'     => 'logixpress_blog_single',
        'placeholder' => esc_html__( 'Choose an option', 'logixpress' ),
        'default'     => 'show',
		'choices'     => [
			'show' => esc_html__( 'Show', 'logixpress' ),
			'hide' => esc_html__( 'Hide', 'logixpress' ),
		],
    ];
    $fields[] = [
        'type'        => 'switch',
        'settings'    => 'single_blog_comment',
        'label'       => esc_html__( 'Single Blog Comment Data Show /Hide.', 'logixpress' ),
        'section'     => 'logixpress_blog_single',
        'placeholder' => esc_html__( 'Choose an option', 'logixpress' ),
        'default'     => 'show',
		'choices'     => [
			'show' => esc_html__( 'Show', 'logixpress' ),
			'hide' => esc_html__( 'Hide', 'logixpress' ),
		],
    ];

    $fields[] = [
        'type'        => 'switch',
        'settings'    => 'single_blog_meta',
        'label'       => esc_html__( 'Single Blog Breadcrumb Meta', 'logixpress' ),
        'section'     => 'logixpress_blog_single',
        'placeholder' => esc_html__( 'Choose an option', 'logixpress' ),
        'default'     => 'show',
		'choices'     => [
			'show' => esc_html__( 'Show', 'logixpress' ),
			'hide' => esc_html__( 'Hide', 'logixpress' ),
		],  
    ];

    return $fields;
}
}
add_filter('kirki/fields', 'logixpress_single_options');



/**
 * Added Fields
 */
if ( ! function_exists( 'logixpress_typo_fields' ) ) {
    function logixpress_typo_fields( $fields ) {
        // Elementor Default Kit Button
        $fields[] = [
            'type'        => 'custom',
            'settings'    => 'typography_default_kit_button',
            'label'       => esc_html__( 'Manage Typography with Elementor Default Kit', 'logixpress' ),
            'section'     => 'typo_setting',
            'priority'    => 10,
            'default'     => '',
            'description' => wp_kses_post(
                '<a href="' . esc_url( logixpress_get_elementor_default_kit_edit_url() ) . '" class="button button-primary" target="_blank">Go to Default Kit</a><br><br>You can manage all typography settings using the Elementor Default Kit. Click the button above to edit your typography globally.'
            ),
        ];

        return $fields;
    }
}
add_filter( 'kirki/fields', 'logixpress_typo_fields' );

    

// Kirki fields for Site Identity
if ( ! function_exists( 'site_identity_fields' ) ) {
    function site_identity_fields( $fields ) {
        $fields[] = [
            'type'        => 'image',
            'settings'    => 'site_logo',
            'label'       => esc_html__( 'Logo', 'logixpress' ),
            'section'     => 'site_identity',
            'default'     => '',
            'priority'    => 10,
        ];
        $fields[] = [
            'type'        => 'number',
            'settings'    => 'logo_width',
            'label'       => esc_html__( 'Logo Width (px)', 'logixpress' ),
            'section'     => 'site_identity',
            'default'     => '',
            'priority'    => 10.1,
            'description' => esc_html__( 'Set the width of the logo in pixels', 'logixpress' ),
        ];

        $fields[] = [
            'type'        => 'image',
            'settings'    => 'sticky_logo',
            'label'       => esc_html__( 'Sticky Logo', 'logixpress' ),
            'section'     => 'site_identity',
            'default'     => '',
            'priority'    => 20,
        ];
        
        $fields[] = [
            'type'        => 'number',
            'settings'    => 'sticky_logo_width',
            'label'       => esc_html__( 'Sticky Logo Width (px)', 'logixpress' ),
            'section'     => 'site_identity',
            'default'     => '',
            'priority'    => 20.1,
            'description' => esc_html__( 'Set the width of the sticky logo in pixels', 'logixpress' ),
        ];
        $fields[] = [
            'type'        => 'text',
            'settings'    => 'site_title',
            'label'       => esc_html__( 'Site Title', 'logixpress' ),
            'section'     => 'site_identity',
            'default'     => get_bloginfo( 'name' ),
            'priority'    => 25,
            'description' => esc_html__( 'Enter your website title', 'logixpress' ),
        ];
        $fields[] = [
            'type'        => 'textarea',
            'settings'    => 'site_tagline',
            'label'       => esc_html__( 'Tagline', 'logixpress' ),
            'section'     => 'site_identity',
            'default'     => get_bloginfo( 'description' ),
            'priority'    => 26,
            'description' => esc_html__( 'Enter your website tagline or description', 'logixpress' ),
        ];
        $fields[] = [
            'type'        => 'image',
            'settings'    => 'site_favicon',
            'label'       => esc_html__( 'Favicon', 'logixpress' ),
            'section'     => 'site_identity',
            'default'     => '',
            'priority'    => 30,
            'description' => esc_html__( 'Recommended size: 32x32px', 'logixpress' ),
        ];
        return $fields;
    }
}
add_filter( 'kirki/fields', 'site_identity_fields' );

/**
 * This is a short hand function for getting setting value from customizer
 *
 * @param string $name
 *
 * @return bool|string
 */
function logixpress_THEME_option( $name ) {
    $value = '';
    if ( class_exists( 'logixpress' ) ) {
        $value = Kirki::get_option( logixpress_get_theme(), $name );
    }
    return apply_filters( 'logixpress_THEME_option', $value, $name );
}

/**
 * Get config ID
 *
 * @return string
 */
function logixpress_get_theme() {
    return 'logixpress';
}

// Header Settings Fields
if ( ! function_exists( 'logixpress_header_fields' ) ) {
    function logixpress_header_fields( $fields ) {
        $fields[] = [
            'type'        => 'custom',
            'settings'    => 'header_layout_custom_button',
            'label'       => esc_html__( 'Manage Header with Elementor', 'logixpress' ),
            'section'     => 'logixpress_header_settings',
            'priority'    => 10,
            'default'     => '',
            'description' => wp_kses_post( sprintf(
                '<a href="%s" class="button button-primary" target="_blank">Go to Header Builder</a><br><br>You can manage and customize your header using Elementor Header & Footer Builder. Click the button above to edit your header.',
                esc_url( admin_url( 'edit.php?post_type=ee-elementor-hf' ) )
            ) ),
        ]; 
        return $fields;
    }
}
add_filter( 'kirki/fields', 'logixpress_header_fields' );

// Footer Settings Fields
if ( ! function_exists( 'logixpress_footer_fields' ) ) {
    function logixpress_footer_fields( $fields ) {
        $fields[] = [
            'type'        => 'custom',
            'settings'    => 'footer_layout_custom_button',
            'label'       => esc_html__( 'Manage Footer with Elementor', 'logixpress' ),
            'section'     => 'logixpress_footer_settings',
            'priority'    => 10,
            'default'     => '',
            'description' => wp_kses_post( sprintf(
                '<a href="%s" class="button button-primary" target="_blank">Go to Footer Builder</a><br><br>You can manage and customize your footer using Elementor Header & Footer Builder. Click the button above to edit your footer.',
                esc_url( admin_url( 'edit.php?post_type=ee-elementor-hf' ) )
            ) ),
        ];

        return $fields;
    }
}
add_filter( 'kirki/fields', 'logixpress_footer_fields' );

// Color Settings Fields
if ( ! function_exists( 'logixpress_color_fields' ) ) {
    function logixpress_color_fields( $fields ) {
        $fields[] = [
            'type'        => 'custom',
            'settings'    => 'color_default_kit_button',
            'label'       => esc_html__( 'Manage Color with Elementor Default Kit', 'logixpress' ),
            'section'     => 'logixpress_color_settings',
            'priority'    => 10,
            'default'     => '',
            'description' => wp_kses_post(
                '<a href="' . esc_url( logixpress_get_elementor_default_kit_edit_url() ) . '" class="button button-primary" target="_blank">Go to Default Kit</a><br><br>You can manage all color settings using the Elementor Default Kit. Click the button above to edit your color globally.'
            ),
        ];
        return $fields;
    }    
}
add_filter( 'kirki/fields', 'logixpress_color_fields' );



// ================================
// Lazy Loading Control Function
// ================================
function logixpress_lazy_loading_control( $value, $image, $context ) {
    $lazy_loading = get_theme_mod( 'lazy_loading', false );
    if ( $lazy_loading ) {
        return $value; 
    }

    return false;
}
add_filter( 'wp_lazy_loading_enabled', 'logixpress_lazy_loading_control', 10, 3 );



// Performance Settings Fields
if ( ! function_exists( 'logixpress_performance_fields' ) ) {
    function logixpress_performance_fields( $fields ) {
        $fields[] = [
            'type'        => 'switch',
            'settings'    => 'lazy_loading',
            'label'       => esc_html__( 'Lazy Loading', 'logixpress' ),
            'section'     => 'logixpress_performance_settings',
            'default'     => false,
            'choices'     => [
                'on'  => esc_html__( 'Enable', 'logixpress' ),
                'off' => esc_html__( 'Disable', 'logixpress' ),
            ],
        ];

        $fields[] = [
            'type'        => 'switch',
            'settings'    => 'minify_css',
            'label'       => esc_html__( 'Minify CSS', 'logixpress' ),
            'section'     => 'logixpress_performance_settings',
            'default'     => false,
            'choices'     => [
                'on'  => esc_html__( 'Enable', 'logixpress' ),
                'off' => esc_html__( 'Disable', 'logixpress' ),
            ],
        ];

        $fields[] = [
            'type'        => 'switch',
            'settings'    => 'minify_js',
            'label'       => esc_html__( 'Minify JavaScript', 'logixpress' ),
            'section'     => 'logixpress_performance_settings',
            'default'     => false,
            'choices'     => [
                'on'  => esc_html__( 'Enable', 'logixpress' ),
                'off' => esc_html__( 'Disable', 'logixpress' ),
            ],
        ];

        $fields[] = [
            'type'        => 'switch',
            'settings'    => 'gzip_compression',
            'label'       => esc_html__( 'Gzip Compression', 'logixpress' ),
            'section'     => 'logixpress_performance_settings',
            'default'     => false,
            'choices'     => [
                'on'  => esc_html__( 'Enable', 'logixpress' ),
                'off' => esc_html__( 'Disable', 'logixpress' ),
            ],
        ];

        return $fields;
    }
}
add_filter( 'kirki/fields', 'logixpress_performance_fields' );

// Advanced Settings Fields
if ( ! function_exists( 'logixpress_advanced_fields' ) ) {
    function logixpress_advanced_fields( $fields ) {
        $fields[] = [
            'type'        => 'textarea',
            'settings'    => 'custom_css',
            'label'       => esc_html__( 'Custom CSS', 'logixpress' ),
            'section'     => 'logixpress_advanced_settings',
            'default'     => '',
            'description' => esc_html__( 'Add your custom CSS code here. Example: body { background-color: #000; color: #fff; } .site-header { display: none; }', 'logixpress' ),
        ];


        $fields[] = [
            'type'        => 'textarea',
            'settings'    => 'custom_js',
            'label'       => esc_html__( 'Custom JavaScript', 'logixpress' ),
            'section'     => 'logixpress_advanced_settings',
            'default'     => '',
            'description' => esc_html__( 'Add your custom JavaScript code here. Example: jQuery("body").addClass("my-class"); or alert("Hello World!");', 'logixpress' ),
        ];


        $fields[] = [
            'type'        => 'text',
            'settings'    => 'google_analytics',
            'label'       => esc_html__( 'Google Analytics ID', 'logixpress' ),
            'section'     => 'logixpress_advanced_settings',
            'default'     => '',
            'description' => esc_html__( 'Enter your Google Analytics tracking ID (example: G-XXXXXXXXXX). This will automatically add the Google Analytics tracking code to your site.', 'logixpress' ),
        ];

        $fields[] = [
            'type'        => 'switch',
            'settings'    => 'debug_mode',
            'label'       => esc_html__( 'Debug Mode', 'logixpress' ),
            'section'     => 'logixpress_advanced_settings',
            'default'     => false,
            'choices'     => [
                'on'  => esc_html__( 'Enable', 'logixpress' ),
                'off' => esc_html__( 'Disable', 'logixpress' ),
            ],
            'description' => esc_html__( 'Turn this on to enable WordPress debugging. Errors will be logged in wp-content/debug.log and shown on the site.', 'logixpress' ),
        ];


        return $fields;
    }
}
add_filter( 'kirki/fields', 'logixpress_advanced_fields' );

// Add this helper function near the top, after other function_exists checks
if ( ! function_exists( 'logixpress_get_elementor_default_kit_edit_url' ) ) {
    function logixpress_get_elementor_default_kit_edit_url() {
        $default_kit = get_posts([
            'post_type'      => 'elementor_library',
            'posts_per_page' => 1,
            'meta_key'       => '_elementor_template_type',
            'meta_value'     => 'kit',
        ]);
        if ( ! empty( $default_kit ) && isset( $default_kit[0]->ID ) ) {
            return admin_url( 'post.php?post=' . $default_kit[0]->ID . '&action=elementor' );
        }
        // Fallback: open Elementor templates list
        return admin_url( 'edit.php?post_type=elementor_library' );
    }
}


/**
 * Inject custom CSS in head
 */
function logixpress_custom_css_output() {
    $css = get_theme_mod('custom_css', '');
    if ( ! empty( $css ) ) {
        echo "<style id='logixpress-custom-css'>\n" . $css . "\n</style>";
    }
}
add_action( 'wp_head', 'logixpress_custom_css_output', 999 );

/**
 * Inject custom JS in footer safely
 */
function logixpress_custom_js_output() {
    $js = get_theme_mod('custom_js', '');
    if ( ! empty( $js ) ) {
        echo "<script id='logixpress-custom-js'>
        jQuery(document).ready(function($){
            {$js}
        });
        </script>";
    }
}
add_action( 'wp_footer', 'logixpress_custom_js_output', 999 );


/**
 * Add Google Analytics tracking code from Customizer
 */
function logixpress_google_analytics_code() {
    $ga_id = get_theme_mod('google_analytics', '');
    if ( $ga_id ) {
        ?>
        <!-- Google Analytics -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( $ga_id ); ?>"></script>
        <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '<?php echo esc_js( $ga_id ); ?>');
        </script>
        <!-- End Google Analytics -->
        <?php
    }
}
add_action( 'wp_head', 'logixpress_google_analytics_code', 20 );