<?php
/**
 * The main plugin class
 */
final class Easyel_Addon_Helper
{

	/**
	 * Constructor
	 *
	 * @since  1.2.0
	 * @access public
	 */
	/**
	 * Widget Options
	 *
	 * @var widget_options
	 */
	private function __construct()
	{
		// Register  deactive Active Hook
		
		add_action( 'plugins_loaded', array( $this, 'easyel_pro_init' ) );

        register_activation_hook( EASYELEMENTS_PRO_BASENAME, [ __CLASS__, 'easyel_pro_activate' ] );

        add_action( 'elementor/widgets/register', array( $this, 'easyel_pro_widget_register' ) );

        add_filter( 'easyel/pro_enabled', '__return_true' );

        add_filter( 'plugin_row_meta', [ $this, 'plugin_row_meta' ], 10, 2 );

        add_action('elementor/controls/register', function( $controls_manager ) {
			$controls_manager->register(
				new \EasyElements_Elementor\Pro\Extension\DynamicContent\DynamicSelect()
			);
		});

        \EasyElements_Elementor\Pro\CustomFont\FontUploader::get_instance();

        require_once EASYELEMENTS_PRO_PATH . 'includes/Hooks/easy-elements-cursor.php';
        require_once EASYELEMENTS_PRO_PATH . 'includes/Hooks/hook.php';
        
	}

    /**
	 * Initializes a singleton instance
	 *
	 * @return \easyel
	 */
	public static function init()
	{
		static $instance = false;

		if ( ! $instance ) {
			$instance = new self();
		}

		return $instance;
	}

    public function plugin_row_meta( $plugin_meta, $plugin_file ) {
		if ( EASYELEMENTS_PRO_BASENAME === $plugin_file ) {
			$row_meta = [
				'changelog' => '<a href="https://wpeasyelements.com/changelog/" title="' . esc_attr( esc_html__( 'View Easy Elements Pro Changelog', 'easy-elements-pro' ) ) . '" target="_blank">' . esc_html__( 'Changelog', 'elementor-pro' ) . '</a>',
			];

			$plugin_meta = array_merge( $plugin_meta, $row_meta );
		}

		return $plugin_meta;
	}
	

	/**
	 * Check if a plugin is installed
	 *
	 * @since v1.0.0
	 */
	public function is_plugin_installed( $basename )
	{
		if ( !function_exists( 'get_plugins' ) ) {
			include_once ABSPATH . '/wp-admin/includes/plugin.php';
		}
		$installed_plugins = get_plugins();

		return isset( $installed_plugins[ $basename ] );
	}

	/**
	 * Initialize the plugin
	 *
	 * @return void
	 */
	public function easyel_pro_init()
	{
        add_action( 'admin_notices', array( $this, "easyel_admin_notice" ) );
        add_action( 'wp_footer', array( $this, 'easy_elements_pro_global_video_popup_markup' ) );

        if( is_admin() ) {
            \EasyElements_Elementor\Pro\ExportImport\SettingsEximport::get_instance();
            
        }

        \EasyElements_Elementor\Pro\Utils\Enqueue::get_instance()->init();
        \EasyElements_Elementor\Pro\Licenses\EasyelLicense::get_instance();
        \EasyElements_Elementor\Pro\ThemeBuilder\ThemeBuilderPro::get_instance();
        \EasyElements_Elementor\Pro\Extension\CopyPaste\LiveCopyPro::get_instance();
        \EasyElements_Elementor\Pro\Extension\CustomCode\CustomCodePro::get_instance();

        \EasyElements_Elementor\Pro\Extension\CustomCss\CustomCssPro::get_instance()->init();
        \EasyElements_Elementor\Pro\Extension\BackgroundParallax\BackgroundParallax::get_instance();

        \EasyElements_Elementor\Pro\Extension\VisibilityControl\VisibilityControlPro::get_instance();
        \EasyElements_Elementor\Pro\Extension\BounceAnimation\BounceAnimation::get_instance();
        \EasyElements_Elementor\Pro\Extension\ScrollTrigger\ScrollTriggerEffect::get_instance();
        \EasyElements_Elementor\Pro\Extension\MouseMove\MouseMoveParallax::get_instance();
        \EasyElements_Elementor\Pro\Extension\CursorHoverEffect\CursorHoverEffect::get_instance();
        \EasyElements_Elementor\Pro\Extension\GlobalBadge\GlobalBadge::get_instance();

        \EasyElements_Elementor\Pro\Extension\DynamicContent\DynamicTags::get_instance();
        \EasyElements_Elementor\Pro\Utils\QueryHelperPro::get_instance();

        if ( did_action( 'plugins_loaded' ) &&  function_exists( 'easy_element_is_enabled' ) &&  easy_element_is_enabled( 'enable_megamenu_builder' ) ) {

            \EasyElements_Elementor\Pro\Extension\MegaMenu\MegaMenu::get_instance();
            \EasyElements_Elementor\Pro\Extension\MegaMenu\MenuTerms::get_instance();
            \EasyElements_Elementor\Pro\Extension\MegaMenu\MegaMenu_Ajax::get_instance();
        }


	}

    public function easyel_admin_notice() {
      
        if ( ! class_exists( 'Easyel_Elements_Elementor_Extension' ) ) {
           
            echo '<div class="notice notice-error"><p>';
            echo esc_html__( 'Easy Elements Pro requires the Easy Elements plugin to be active.', 'easy-elements-pro' );
            echo '</p></div>';
        }

        return;
    }

    function easyel_pro_widget_register() {
        $widgets_manager = \Elementor\Plugin::instance()->widgets_manager;
        $pro_widgets = [
            'clients_logo_slider' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Clients_Logo_Slider__Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/clients-logo-slider/logo.php',
                'tab'   => 'widget'
            ],
            'image_carousel' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Image_Carousel__Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/image-carousel/carousel.php',
                'tab'   => 'widget'
            ],
            'tab_advance' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Advance_Tab_Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/tab-advance/tab.php',
                'tab'   => 'widget'
            ],
            'testimonials_slider' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Testimonials_Slider__Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/testimonials-slider/testimonials.php',
                'tab'   => 'widget'
            ],            
            'process_slider' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Process_Slider_Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/process-slider/process-slider.php',
                'tab'   => 'widget'
            ],
            'team_slider' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Team_Slider__Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/team-slider/team-slider.php',
                'tab'   => 'widget'
            ],
            'icon_box_slider' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Icon_Box_Slider__Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/icon-box-slider/icon-box-slider.php',
                'tab'   => 'widget'
            ],
            'post_slider' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Blog_Slider__Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/blog-slider/blog-slider.php',
                'tab'   => 'widget'
            ],
            'scrolltrigger_title' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_title_scrolltrigger_Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/title-scrolltrigger/title-scrolltrigger.php',
                'tab'   => 'widget'
            ],         
            'marquee_logo' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Marquee_Logo__Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/marquee-logo/marquee.php',
                'tab'   => 'widget'
            ],
            'related_post' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Related_Post_Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/related-post/related.php',
                'tab'   => 'widget'
            ],        
            'easy_slider' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Easy_Slider_Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/easy-slider/easy-slider.php',
                'tab'   => 'widget'
            ],
            'image_accordion' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Image_Accordion_Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/image-accordion/image-accordion.php',
                'tab'   => 'widget'
            ],
            'Flip_Box' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Flip_Box_Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/flip-box/flip-box.php',
                'tab'   => 'widget'
            ],
            'featured_project' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Featured_Project_Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/feature-project/feature-project.php',
                'tab'   => 'widget'
            ],
            'advance_button' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Advance_Button_Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/advance-button/button.php',
                'tab'   => 'widget'
            ],
            'hr_image_scroll' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Hr_Image_Scroll_Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/horizontal-image-scroll/horizontal-image-scroll.php',
                'tab'   => 'widget'
            ],
            'timeline_slider' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Timeline_Slider_Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/timeline-slider/timeline.php',
                'tab'   => 'widget'
            ],
            'enable_image_hover_effect' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_image_hover_effect__Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/image-hover-effect/image-hover-effect.php',
                'tab'   => 'widget'
            ],
            'image_gallery_filter' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel__Gallery_Pro_Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/gallery-filter/gallery-filter.php',
                'tab'   => 'widget'
            ],
            'portfolio_pro' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Portfolio_Pro_Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/portfolio/portfolio.php',
                'tab'   => 'widget'
            ],
            'easy_feature' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Feature_Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/hover-image-box/hover-image-box.php',
                'tab'   => 'widget'
            ],
            'advance_image' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Image_advance_image__Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/advance-image/advance-image.php',
                'tab'   => 'widget'
            ],            
            'protected_content' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easy_Protected_Content_Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/protected-content/protected-content.php',
                'tab'   => 'widget'
            ],            
            'animated_title' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Animated_Title_Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/animated-title/animated-title.php',
                'tab'   => 'widget'
            ],
            'typewriter' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Typewriter_Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/typewriter/typewriter.php',
                'tab'   => 'widget'
            ],
            'easytext_animation' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_animated_text_Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/animated-text/animated-text.php',
                'tab'   => 'widget'
            ],
            'advanced_search' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Advanced_Search_Filter',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/advanced-search/advanced-search.php',
                'tab'   => 'widget'
            ],            
            'pricing_list' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Pricing_Table_List_Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/pricing-list/pricing-list.php',
                'tab'   => 'widget'
            ],
            'pricing_tab' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Pricing_Tab_Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/pricing-tab/pricing-tab.php',
                'tab'   => 'widget'
            ],
            'rotate_text' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Rotate_Text__Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/rotate-text/rotate-text.php',
                'tab'   => 'widget'
            ],
            'image_reveal' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Image_Reveal__Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/reveal/reveal.php',
                'tab'   => 'widget'
            ],
            'facebook_feed' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Facebook_Feed__Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/facebook-feed/facebook-feed.php',
                'tab'   => 'widget'
            ],
            'instagram_feed' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Instagram_Feed__Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/instagram-feed/instagram-feed.php',
                'tab'   => 'widget'
            ],
            'bmi_Calculator' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_BMI_Calculator__Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/bmicalculator/bmicalculator.php',
                'tab'   => 'widget'
            ],
            'mega_menu_widget' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Mega_Menu_Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/mega-menu/easymega-widget.php',
                'tab'   => 'widget'
            ],  
            'product_grid' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Product_Grid_Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/product-grid/product-grid.php',
                'tab'   => 'widget'
            ], 
            'advance_service' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Advance_Service_Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/advance-service/advance-service.php',
                'tab'   => 'widget'
            ], 
            'product-list' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Product_List_Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/product-list/product-list.php',
                'tab'   => 'widget'
            ], 
            'image_hotspot' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\EasyEl_Advanced_Image_Hotspot_Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/image-hotspot/image-hotspot.php',
                'tab'   => 'widget'
            ], 
            'product_slider' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Product_Slider_Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/product-slider/product-slider.php',
                'tab'   => 'widget'
            ], 
            'product_categories' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Product_Categories_Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/product-categories/product-categories.php',
                'tab'   => 'widget'
            ], 
            'product_categories_slider' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Product_Categories_Slider_Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/product-categories-slider/product-categories-slider.php',
                'tab'   => 'widget'
            ], 
            'portfolio_filter' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easyel_Portfolio_Filter_Pro_Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/portfolio-filter/portfolio-filter.php',
                'tab'   => 'widget'
            ], 
            'table_of_content' => [
                'class' => '\EasyElements_Elementor\Pro\Widgets\Easy_Elements_TOC_Widget',
                'file'  => EASYELEMENTS_PRO_PATH . '/widgets/table-of-content/table-of-content.php',
                'tab'   => 'widget'
            ], 

        ];

        $feature_widget_map = [
            'enable_megamenu_builder' => 'mega_menu_widget',
        ];

        //  Condition apply
        if ( function_exists( 'easy_element_is_enabled' ) ) {
            foreach ( $feature_widget_map as $feature => $widget_key ) {
                if ( ! easy_element_is_enabled( $feature ) ) {
                    unset( $pro_widgets[ $widget_key ] );
                }
            }
        }

        $extensions_settings = get_option( 'easy_element_extensions', [] );

        foreach ( $pro_widgets as $key => $widget ) {

            $is_enabled = false;

            if ( $widget['tab'] === 'extensions' ) {
                $is_enabled = isset( $extensions_settings[ $key ] ) && $extensions_settings[ $key ] == 1;
            } else {
                $option_name = 'easy_element_' . $widget['tab'] . '_' . $key;
                $is_enabled  = get_option( $option_name, '1' ) == '1';
            }

            if ( ! $is_enabled ) {
                continue;
            }

            if ( file_exists( $widget['file'] ) ) {
                require_once $widget['file'];

                if ( class_exists( $widget['class'] ) ) {
                    $widgets_manager->register( new $widget['class']() );
                }

            }

        }

    }

    // Global Video Popup Markup in Footer
    public function easy_elements_pro_global_video_popup_markup() {
        ?>
        <div class="entro-all-video-popup-wrap" id="global-video-popup">
            <div class="entro-all-video-popup-inner">
                <button class="entro-all-video-popup-close" aria-label="<?php esc_attr_e( 'Close video popup', 'easy-elements-pro' ); ?>">&times;</button>
                <div class="entro-all-video-popup-iframe-wrapper"></div>
            </div>
        </div>
        <?php
    }
    

    public static function easyel_pro_activate() {

        $option_key_extension = 'easy_element_extensions';
        $settings   = get_option( $option_key_extension, [] );

        if ( class_exists( '\Easyel\EasyElements\Admin\Admin_Settings' ) ) {

            $exclude_extension = array(
                "enable_cursor",
                "enable_live_copy_paste",
                "enable_visibility_control",
                "enable_cursor_hover_effect",
                "enable_cursor_move_effect",
                "enable_scroll_trigger",
                "enable_parallax_image",
                "enable_image_3d_effect",
                "enable_postpage_export",
                "enable_drawsvg",
                "enable_sticky_elements",
                "enable_global_badge",
                "image_hotspot",
            );

            $fields = [];
            if ( function_exists('easyel_get_extension_fields') ) {

                $fields = easyel_get_extension_fields();
            }

            foreach ( $fields as $key => $data ) {

                if ( array_key_exists( $key, $settings ) ) {
                    continue;
                }

                if ( ! empty( $data['is_pro'] ) ) {

                    $settings[$key] = in_array( $key, $exclude_extension, true ) ? 0 : 1;

                }
            }

            update_option( $option_key_extension, $settings );

            $available_elements = \Easyel\EasyElements\Admin\Admin_Settings::get_instance()->easyel_elements_get_available_widgets();
            $is_pro_active = class_exists('Easy_Elements_Pro');
            $tab = 'widget';

            foreach ( $available_elements as $key => $widget ) {

                if ( isset( $widget['tab'] ) && $widget['tab'] === $tab ) {

                    $option_name = 'easy_element_' . $tab . '_' . $key;

                    if ( get_option( $option_name, null ) !== null ) {
                        continue;
                    }

                    if ( $is_pro_active && ! empty( $widget['is_pro'] ) ) {
                        add_option( $option_name, '1' );
                    }
                }
            }
        }
    }
	
	
}
/**
 * Initializes the main plugin
 *
 * @return \easyel_pro_addon
 */
function easyel_pro_addon()
{
	return Easyel_Addon_Helper::init();
}

// kick-off the plugin
easyel_pro_addon();