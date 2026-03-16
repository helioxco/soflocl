<?php
namespace EasyElements_Elementor\Pro\Extension\MegaMenu;
use EasyElements_Elementor\Pro\TraitSingleton\Singleton;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class MegaMenu {

	
    use Singleton;

	public function __construct() {

        add_filter('admin_enqueue_scripts', [$this, 'admin_scripts']);
        add_filter('wp_enqueue_scripts', [$this, 'public_scripts']);
        add_filter('admin_footer', [$this, 'easyel_mega_menu_pop_up_content']);
        add_filter('admin_footer', [$this, 'easyel_mega_menu_template_iframe_wrap']);

       require_once EASYELEMENTS_PRO_PATH . 'includes/Extension/MegaMenu/nav-walker.php';

	}


    public function admin_scripts () {

        $screen = get_current_screen();
        $current_screen = $screen->id;

        wp_enqueue_media();
        wp_enqueue_style( 'wp-color-picker');
        wp_enqueue_script( 'wp-color-picker');
                
            wp_enqueue_style(
            'easyel-icons-font-awesome-css',
            site_url() . '/wp-content/plugins/elementor/assets/lib/font-awesome/css/all.min.css',
            [],
            EASYELEMENTS_PRO_VER
            );
        
        wp_enqueue_style(
            'mega-menu-css-admin',
            EASYELEMENTS_PRO_URL . 'includes/Extension/MegaMenu/assets/css/mega-menu.min.css',
            [],
            EASYELEMENTS_PRO_VER
        );

        
        wp_enqueue_script(
            'easyel-mega-menu-qucik-search-script',
            EASYELEMENTS_PRO_URL . 'includes/Extension/MegaMenu/assets/js/jquery.quicksearch.min.js',
            [ 'jquery' ],
            time(),
            true
        );

        wp_enqueue_script(
            'easyel-mega-menu-script',
            EASYELEMENTS_PRO_URL . 'includes/Extension/MegaMenu/assets/js/mega-menu.js',
            [ 'jquery' ],
            time(),
            true
        );

        wp_localize_script(
            'easyel-mega-menu-script',
            'easyMegaMenu',
            [
                'nonce' => wp_create_nonce('easyel_mega_menu_opts'),
                'ajax_url' => admin_url('admin-ajax.php'),
                'adminURL'         => admin_url(),
                'current_screen' => $current_screen,
            ]
        );
    }

    public function public_scripts (){

        wp_enqueue_style(
            'easyel-icons-font-awesome',
            site_url() . '/wp-content/plugins/elementor/assets/lib/font-awesome/css/all.min.css',
            [],
            EASYELEMENTS_PRO_VER
        );

        wp_enqueue_style(
            'easyel-mega-menu-css',
            EASYELEMENTS_PRO_URL . 'includes/Extension/MegaMenu/public/assets/css/mega-menu.min.css',
            [],
            EASYELEMENTS_PRO_VER
        );

    }

    public function easyel_mega_menu_pop_up_content(){
        ?>
            <div id="easyel-mega-menu-setting-modal" class="easyel-mega-menu-modal" style="display: none;">
                <div class="easyel-mega-menu-overlay"></div>
                <div class="easyel-mega-menu-modal-body">
                    <div class="ajax-loader">
                        <img src="<?php echo esc_url(EASYELEMENTS_PRO_URL.'includes/Extension/MegaMenu/assets/img/ajax-loader.gif'); ?>" alt="Ajax Loader">
                    </div>
                    <button type="button" class="easyel-mega-menu-modal-closer"><span class="dashicons dashicons-no"></span></button>
                    <div class="easyel-mega-menu-modal-content">
                        
                            <div class="tabs">
                                <ul id="tabs-nav">
                                    <li><a href="#tab1"><?php echo esc_html__( 'Mega Menu Template', 'easy-elements-pro' ); ?></a></li>
                                    <li><a href="#tab2"><?php echo esc_html__( 'Menu Badge', 'easy-elements-pro' ); ?></a></li>
                                    <li><a href="#tab3"><?php echo esc_html__( 'Menu Icon', 'easy-elements-pro' ); ?></a></li>
                                    <li><a href="#tab4"><?php echo esc_html__( 'Mega Menu Style', 'easy-elements-pro' ); ?></a></li>
                                </ul> <!-- END tabs-nav -->
                                <div class="tab-contents-wrapper">

                                </div>
                                <p class="form-status"></p>
                                <div class="tab-footer">
                                    <button type="button" data-action="save" class="button easyel-save-mega-menu-item-options"><?php echo esc_html__( 'Save', 'easy-elements-pro' ); ?></button>
                                    <button type="button" data-action="save-close" class="button easyel-save-mega-menu-item-options"><?php echo esc_html__( 'Save & Close', 'easy-elements-pro' ); ?></button>                                   
                                </div>
                            </div> <!-- END tabs -->
                        
                    </div>
                </div>
            </div>
        <?php
    }
    
    public function easyel_mega_menu_template_iframe_wrap(){
        ?>
            <div id="easyel-mega-menu-editor-modal" class="easyel-mega-menu-modal" style="display: none;">
                <div class="easyel-mega-menu-overlay"></div>
                <div class="easyel-mega-menu-modal-body">
                    <div class="ajax-loader">
                        <img src="<?php echo esc_url( EASYELEMENTS_PRO_URL.'includes/Extension/MegaMenu/assets/img/ajax-loader.gif'); ?>" alt="Ajax Loader">
                    </div>
                    <button type="button" class="easyel-mega-menu-modal-closer"><span class="dashicons dashicons-no"></span></button>
                    <div class="easyel-mega-menu-modal-content">
                        <div id="easyel-mega-menu-template-iframe-wrap"></div>
                    </div>
                </div>
            </div>
        <?php
    }
}