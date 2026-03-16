<?php
namespace EasyElements_Elementor\Pro\Utils;
use EasyElements_Elementor\Pro\TraitSingleton\Singleton;
if ( ! defined( 'ABSPATH' ) ) exit;


class Enqueue {

    use Singleton;

    public function init() {

        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_easyel_assets'], 99 );
        add_action( 'elementor/editor/after_enqueue_scripts', [ $this, 'enqueue_easyel_assets'], 99 );

        add_action( 'wp_enqueue_scripts', [ $this, 'easyel_register_all_widget_assets'] );
        add_action( 'elementor/editor/before_enqueue_scripts', [ $this, 'easyel_register_all_widget_assets'] );

        add_filter( 'script_loader_tag', [ $this, 'easyel_add_defer_attribute_pro'], 10, 2 );

	}

    public function easyel_get_scripts_config( $suffix, $flags = [] ) {

        $enable_smooth_scroller   = ! empty( $flags['smooth_scroller'] );
        $enable_live_copy_paste   = ! empty( $flags['live_copy_paste'] );

        return [

            /**
             * --------------------
             * GSAP Core
             * --------------------
             */
            'gsap' => [
                'src'     => "assets/js/gsap/gsap{$suffix}.js",
                'deps'    => [],
                'footer'  => true,
                'enable'  => true,
            ],

            'scrolltrigger' => [
                'src'     => "assets/js/gsap/ScrollTrigger{$suffix}.js",
                'deps'    => [ 'gsap' ],
                'footer'  => true,
                'enable'  => true,
            ],

            'splittext' => [
                'src'     => "assets/js/gsap/SplitText{$suffix}.js",
                'deps'    => [ 'gsap' ],
                'footer'  => true,
                'enable'  => true,
            ],

            'splittype' => [
                'src'     => "assets/js/gsap/splittype{$suffix}.js",
                'deps'    => [ 'gsap' ],
                'footer'  => true,
                'enable'  => true,
            ],

            'eel-easyel-animation' => [
                'src'     => 'assets/js/gsap/easyel-animation.js',
                'deps'    => [ 'gsap', 'scrolltrigger', 'splittext', 'splittype' ],
                'footer'  => true,
                'enable'  => true,
                'localize'=> 'SmoothScrollSettings',
            ],

            /**
             * --------------------
             * Optional Scripts
             * --------------------
             */
            'smooth-scroll' => [
                'src'     => 'assets/js/smooth-scroll.js',
                'deps'    => [],
                'footer'  => true,
                'enable'  => $enable_smooth_scroller,
            ],

            'eel-elements-pro-js' => [
                'src'     => 'assets/js/eel-popup.js',
                'deps'    => [ 'jquery' ],
                'footer'  => true,
                'enable'  => true,
            ],

            'easy-live-copy-paste-js' => [
                'src'     => 'includes/Extension/CopyPaste/assets/js/easy-live-copy.js',
                'deps'    => [ 'jquery' ],
                'footer'  => true,
                'enable'  => $enable_live_copy_paste,
                'localize'=> 'easy_live_copypaste',
            ],
        ];
    }

    public function enqueue_easyel_assets() {

        if ( ! did_action( 'elementor/loaded' ) ) {
            return;
        }

        $suffix = ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) ? '' : '.min';

        $flags = [
            'smooth_scroller'  => get_option( 'easy_element_extensions', [] )['enable_smooth_scroller'] ?? 0,
            'live_copy_paste'  => get_option( 'easy_element_extensions', [] )['enable_live_copy_paste'] ?? 0,
        ];

        if(  isset( $flags['live_copy_paste'] ) && $flags['live_copy_paste'] == '1' ) {
            wp_enqueue_style(
                'easy-live-copy-paste-css',
                EASYELEMENTS_PRO_URL . 'includes/Extension/CopyPaste/assets/css/live-copy-paste.css',array(),
                EASYELEMENTS_PRO_VER
            );
        }

        $scripts = $this->easyel_get_scripts_config( $suffix, $flags );

        foreach ( $scripts as $handle => $config ) {

            if ( empty( $config['enable'] ) ) {
                continue;
            }

            wp_enqueue_script(
                $handle,
                EASYELEMENTS_PRO_URL . $config['src'],
                $config['deps'] ?? [],
                EASYELEMENTS_PRO_VER,
                $config['footer'] ?? true
            );

            /**
             * Localize per script
             */
            if ( ! empty( $config['localize'] ) ) {
                $this->easyel_localize_script( $handle, $config['localize'] );
            }
        }
    }

    public function easyel_localize_script( $handle, $object_name ) {

      
        switch ( $object_name ) {

            case 'SmoothScrollSettings':
                $options = get_option( 'easyel_scroll_smoother_settings', [] );

                $settings = get_option( 'easy_element_extensions', [] );
                $enable_smooth_scroller = isset( $settings[ 'enable_smooth_scroller' ] ) ? (int) $settings[ 'enable_smooth_scroller' ] : 0;

                wp_localize_script(
                    $handle,
                    $object_name,
                    [
                        'enable_smooth_scroller' =>  $enable_smooth_scroller,
                        'smooth'            => (float) ( $options['smooth_scroll_speed'] ?? '' ),
                        'normalize'         => (bool)  ( $options['smooth_scroll_normalize'] ?? true ),
                        'disableMobile'     => isset($options['smooth_scroll_enable_mobile']) ? !(bool) $options['smooth_scroll_enable_mobile'] : false,
                        'disableEditorMode' => isset($options['smooth_scroll_disable_editor_mode']) ? (bool) $options['smooth_scroll_disable_editor_mode'] : false,
                        'ajax_url'          => admin_url( 'admin-ajax.php' ),
                    ]
                );
                break;

            case 'easy_live_copypaste':
                wp_localize_script(
                    $handle,
                    $object_name,
                    [
                        'nonce'    => wp_create_nonce( 'easy_live_copy_nonce' ),
                        'ajax_url' => admin_url( 'admin-ajax.php' ),
                        'user'     => get_option( 'easy_live_copy_btn_logged_in_user' ),
                    ]
                );
                break;
        }
    }


    public function easyel_register_all_widget_assets() {

        $widgets_assets = $this->easyel_get_widgets_assets_map();

        foreach ( $widgets_assets as $widget => $assets ) {

            /**
             * CSS register
             */
            if ( ! empty( $assets['css'] ) ) {
                foreach ( $assets['css'] as $css ) {

                    $handle = $widget;
                    $path   = EASYELEMENTS_PRO_PATH . $css;

                    if ( file_exists( $path ) ) {
                        wp_register_style(
                            $handle,
                            EASYELEMENTS_PRO_URL . $css,
                            [],
                            filemtime( $path )
                        );
                    }
                }
            }

            /**
             * JS register
             */
            if ( ! empty( $assets['js'] ) ) {
                foreach ( $assets['js'] as $js ) {

                    $handle = $widget;
                    $path   = EASYELEMENTS_PRO_PATH . $js;

                    if ( file_exists( $path ) ) {
                        wp_register_script(
                            $handle,
                            EASYELEMENTS_PRO_URL . $js,
                            [ 'jquery' ],
                            filemtime( $path ),
                            true
                        );
                    }
                }
            }
        }
    }

    function easyel_get_widgets_assets_map() {

        return [
            'eel-advace-button' => [
                'css' => ['widgets/advance-button/css/advance-button.min.css'],
                'js'  => ['widgets/advance-button/js/advance-button.js'],
            ],
            'eel-advance-image' => [
                'css' => ['widgets/advance-image/css/advance-image.min.css'],
            ],
            'eel-advance-service' => [
                'css' => ['widgets/advance-service/css/advance-service.min.css'],
                'js'  => ['widgets/advance-service/js/advance-service.js'],
            ],        
            'eel-animated-text' => [
                'css' => ['widgets/animated-text/css/animated-text.min.css'],
            ],
            'eel-animated-title' => [
                'css' => ['widgets/animated-title/css/animated-title.min.css'],
            ],

            'eel-blog-slider' => [
                'css' => ['widgets/blog-slider/css/blog-slider.min.css'],
            ],
            'eel-bmicalculator' => [
                'css' => ['widgets/bmicalculator/css/bmicalculator.min.css'],
                'js'  => ['widgets/bmicalculator/js/bmicalculator.js'],
            ],
            'eel-clients-logo-slider' => [
                'css' => ['widgets/clients-logo-slider/css/clients-logo.min.css'],
            ],
            'eel-content-scroll' => [
                'css' => ['widgets/title-scrolltrigger/css/title-scroll.min.css'],
            ],
            'eel-easy-slider' => [
                'css' => ['widgets/easy-slider/css/easy-slider.min.css'],
            ],
            'ee-facebook-feed' => [
                'css' => ['widgets/facebook-feed/css/facebook-feed.min.css'],
            ],
            'eel-feature' => [
                'css' => ['widgets/hover-image-box/css/hover-image-box.min.css'],
            ],
            'feature-project' => [
                'css' => ['widgets/feature-project/css/featured-project.min.css'],
            ],
            'eel-filterable-gallery' => [
                'css' => ['widgets/gallery-filter/css/gallery-filter.min.css'],
            ],

            'eel-flipbox' => [
                'css' => ['widgets/flip-box/css/flipbox.min.css'],
            ],
            'eel-hr-image-scroll' => [
                'css' => ['widgets/horizontal-image-scroll/css/hr-image.min.css'],
            ],
            'eel-icon-box-slider' => [
                'css' => ['widgets/icon-box-slider/css/icon-box-slider.min.css'],
            ],
            'eel-image-accordion' => [
                'css' => ['widgets/image-accordion/css/image-accordion.min.css'],
                'js'  => ['widgets/image-accordion/js/image-accordion.js'],
            ],
            'eel-image-carousel' => [
                'css' => ['widgets/image-carousel/css/image-carousel.min.css'],
                'js'  => ['widgets/image-carousel/js/popup-carousel.js'],
            ],
            'eel-image-hover-effect' => [
                'css' => ['widgets/image-hover-effect/css/image-hover-effect.min.css'],
            ],
            'easyel-image-hotspot' => [
                'css' => ['widgets/image-hotspot/css/image-hotspot.min.css'],
                'js'  => ['widgets/image-hotspot/js/image-hotspot.min.js'],
            ],
            'eel-image-reveal' => [
                'css' => ['widgets/reveal/css/reveal.min.css'],
            ],
            'ee-instagram-feed' => [
                'css' => ['widgets/instagram-feed/css/instagram-feed.min.css'],
            ],
            'eel-marquee' => [
                'css' => ['widgets/marquee-logo/css/marquee.min.css'],
            ],
            'eel-portfolio-pro' => [
                'css' => ['widgets/portfolio/css/portfolio.min.css'],
                'js'  => ['widgets/portfolio/js/portfolio.js'],
            ],
            'eel-portfolio-pro-filter' => [
                'css' => ['widgets/portfolio-filter/css/portfolio-filter.min.css'],
            ],
            'eel-pricing-list' => [
                'css' => ['widgets/pricing-list/css/pricing-list.min.css'],
            ],
            'eel-pricing-tab' => [
                'css' => ['widgets/pricing-tab/css/pricing.min.css'],
                'js'  => ['widgets/pricing-tab/js/pricing-tab.js'],
            ],
            'eel-process-slider' => [
                'css' => ['widgets/process-slider/css/process-slider.min.css'],
            ],
            'eel-product-grid' => [
                'css' => ['widgets/product-grid/css/product-grid.min.css'],
            ],
            'eel-product-list' => [
                'css' => ['widgets/product-list/css/product-list.css'],
            ],
            'eel-product-slider' => [
                'css' => ['widgets/product-slider/css/product-slider.min.css'],
            ],
            'eel-product-categories' => [
                'css' => ['widgets/product-categories/css/product-categories.min.css'],
            ],
            'eel-product-categories-slider' => [
                'css' => ['widgets/product-categories-slider/css/product-categories-slider.min.css'],
            ],
            'eel-product-collection' => [
                'css' => ['widgets/product-collections/css/product-collections.min.css'],
            ],
            'eel-product-collections-slider' => [
                'css' => ['widgets/product-collections-slider/css/product-collections-slider.min.css'],
            ],
            'rt-rotate-text' => [
                'css' => ['widgets/rotate-text/css/rotate-text.min.css'],
            ],
            'easy-protected-content' => [
                'css' => ['widgets/protected-content/assets/css/easy-protected-content.min.css'],
                'js'  => ['widgets/protected-content/assets/js/easy-protected-content.js'],
            ],
            'easy-elements-toc' => [
                'css' => ['widgets/table-of-content/assets/css/easyel-toc.css'],
                'js'  => ['widgets/table-of-content/assets/js/easy-elements-toc.js'],
            ],
            'eel-related-post' => [
                'css' => ['widgets/related-post/css/related.min.css'],
            ],
            'eel-tab-advance' => [
                'css' => ['widgets/tab-advance/css/tab.min.css'],
                'js'  => ['widgets/tab-advance/js/tab.js'],
            ],
            'eel-team-slider' => [
                'css' => ['widgets/team-slider/css/team-slider.min.css'],
            ],
            'eel-testimonials-slider' => [
                'css' => ['widgets/testimonials-slider/css/testimonials-slider.min.css'],
            ],
            'eel-timeline-slider' => [
                'css' => ['widgets/timeline-slider/css/timeline.min.css'],
            ],
            'eel-title-scroll' => [
                'css' => ['widgets/title-scrolltrigger/css/title-scroll.min.css'],
            ],
            'eel-typewriter' => [
                'css' => ['widgets/typewriter/css/typewriter.min.css'],
            ],
            'eel-mega-navigation' => [
                'css' => ['widgets/mega-menu/css/mega-menu.min.css'],
            ],
        ];
    }

    /**
     * ------------------------------------------------------------
     * Add defer attribute
     * ------------------------------------------------------------
     */
    function easyel_add_defer_attribute_pro( $tag, $handle ) {

        $defer_handles = [
            // GSAP Scripts
            'gsap',
            'scrolltrigger',
            'splittext',
            'splittype',
            'eel-easyel-animation',
            'smooth-scroll',
            'eel-advace-button-script',
            'eel-advance-service-script',
            'eel-bmicalculator-script',
            'eel-filterable-gallery-script',
            'eel-simple-gallery-filter-script',
            'eel-isotope-pkgd-script',
            'eel-image-accordion-script',
            'eel-image-carousel-script',
            'eel-image-hotspot-script',
            'eel-portfolio-pro-script',
            'eel-portfolio-pro-filter-script',
            'eel-pricing-tab-script',
            'eel-product-categories-script',
            'eel-protected-content-script',
            'eel-tab-advance-script',
        ];

        if ( in_array( $handle, $defer_handles, true ) ) {
            return str_replace( ' src', ' defer src', $tag );
        }

        return $tag;
    }
}