<?php
namespace EasyElements_Elementor\Pro\Extension\CopyPaste;
use EasyElements_Elementor\Pro\TraitSingleton\Singleton;
use EasyElements_Elementor\Pro\Extension\CopyPaste\Controls\SettingsControl;
use EasyElements_Elementor\Pro\Extension\CopyPaste\Controls\AdvancedSettings;
if ( ! defined( 'ABSPATH' ) ) exit;

class LiveCopyPro {

    use Singleton;
    /**
     * Constructor
     */
    private function __construct() {

        $tab_slug = 'extensions';
        $extensions_settings = get_option('easy_element_' . $tab_slug, [] );

        $enable_live_copy_paste = isset( $extensions_settings['enable_live_copy_paste'] ) ? $extensions_settings['enable_live_copy_paste'] : 0;

        if(  (int) $enable_live_copy_paste !== 1 ) {
            return;
        }

        add_action( 'init', [ $this, 'easy_init' ] );
    }

    /**
     * Initialize actions
     */
    public function easy_init() {

        add_action( 'elementor/kit/register_tabs', [ $this, 'easy_live_copy_panel_control' ] );

        add_action( 'wp_ajax_easy_download_section_json', [ $this, 'ajax_download_section_json' ] );
        add_action( 'wp_ajax_nopriv_easy_download_section_json', [ $this, 'ajax_download_section_json' ] );

        add_action( 'wp_ajax_easy_copy_section_json', [ $this, 'ajax_copy_section_json_func' ] );
        add_action( 'wp_ajax_nopriv_easy_copy_section_json', [ $this, 'ajax_copy_section_json_func' ] );

        $this->easy_live_copy_settings();

    }

    public function easy_live_copy_settings() {
        $kit = \Elementor\Plugin::$instance->kits_manager->get_active_kit();

        if ( ! $kit ) {
            return;
        }

        $settings = $kit->get_settings_for_display();

        $easy_enable_live_copy = (
            isset($settings['easy_enable_live_copy']) && $settings['easy_enable_live_copy'] === 'yes'
        );

        $enable_copy_logged_in_user = (
            isset($settings['enable_copy_logged_in_user']) && $settings['enable_copy_logged_in_user'] === 'yes'
        );

        if( $easy_enable_live_copy == 'yes') {
            update_option( "easy_live_copy_btn_enable" , true );

            if( $enable_copy_logged_in_user == 'yes' ) {
                update_option( "easy_live_copy_btn_logged_in_user" , true );
            } else {
                update_option( "easy_live_copy_btn_logged_in_user" , false );
            }

        } else {
            update_option( "easy_live_copy_btn_enable" , false );
            update_option( "easy_live_copy_btn_logged_in_user" , false );
        }
    }


     /**
     * AJAX: Download Section JSON
     */
    public function ajax_download_section_json() {
        check_ajax_referer( 'easy_live_copy_nonce', 'security' );

        if ( empty( $_POST['section_id'] ) ) {
            wp_send_json_error(['message' => 'Missing section ID']);
        }

        $section_id = sanitize_text_field( $_POST['section_id'] );

        $post_id = absint( $_POST['post_id'] ?? get_the_ID() );
        $document = \Elementor\Plugin::$instance->documents->get( $post_id );

        if ( ! $document ) {
            wp_send_json_error(['message' => 'No Elementor document found']);
        }

        $data = $document->get_elements_data();

        // Find the requested section
        $section_data = null;
        foreach ( $data as $element ) {
            if ( isset( $element['id'] ) && $element['id'] === $section_id ) {
                $section_data = $element;
                break;
            }
        }

        if ( ! $section_data ) {
            wp_send_json_error(['message' => 'Section not found']);
        }

        $export_data = [
            'content' => [ $section_data ],
            'type' => $section_data['elType'] ?? 'section',
            'title' => get_the_title( $post_id ),
            'version' => '1.0',
            'page_settings' => [],
        ];

        // Save JSON
        $upload_dir = wp_upload_dir();
        $dir = $upload_dir['basedir'] . '/easy-live-copy';
        if ( ! file_exists( $dir ) ) {
            wp_mkdir_p( $dir );
        }

        $filename  = 'section-' . $section_id . '.json';
        $filepath  = $dir . '/' . $filename;
        $json_data = wp_json_encode( $export_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE );

        file_put_contents( $filepath, $json_data );

        wp_send_json_success([
            'json_url'  => $upload_dir['baseurl'] . '/easy-live-copy/' . $filename,
            'filename'  => $filename,
        ]);
    }

    public function ajax_copy_section_json_func() {
        check_ajax_referer( 'easy_live_copy_nonce', 'security' );

        if ( empty( $_POST['section_id'] ) ) {
            wp_send_json_error(['message' => 'Missing section ID']);
        }

        $section_id = sanitize_text_field( $_POST['section_id'] );

        $post_id = absint( $_POST['post_id'] ?? get_the_ID() );
        $document = \Elementor\Plugin::$instance->documents->get( $post_id );

        if ( ! $document ) {
            wp_send_json_error(['message' => 'No Elementor document found']);
        }

        $data = $document->get_elements_data();

        // Find the requested section
        $section_data = null;
        foreach ( $data as $element ) {
            if ( isset( $element['id'] ) && $element['id'] === $section_id ) {
                $section_data = $element;
                break;
            }
        }

        if ( ! $section_data ) {
            wp_send_json_error(['message' => 'Section not found']);
        }

        $site_url  = site_url( '/wp-json/' );

        $export_data = [
            "type" => 'elementor',
            "siteurl" => $site_url,
            'elements' => [ $section_data ],
        ];

        // Save JSON
        $upload_dir = wp_upload_dir();
        $dir = $upload_dir['basedir'] . '/easy-live-copy';
        if ( ! file_exists( $dir ) ) {
            wp_mkdir_p( $dir );
        }

        $filename  = 'section-' . $section_id . '.json';
        $filepath  = $dir . '/' . $filename;
        $json_data = wp_json_encode( $export_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE );

        file_put_contents( $filepath, $json_data );

        wp_send_json_success([
            'json_url'  => $upload_dir['baseurl'] . '/easy-live-copy/' . $filename,
            'filename'  => $filename,
        ]);
    }


    /**
	 * Register visibility controls in Elementor panel
	 */
	public static function easy_live_copy_register_controls_pro( $element, $args ) {

		SettingsControl::register_controls( $element );
	}

    /**
     * Register Live Copy Paste settings tab in Elementor Site Settings
     */
    public function easy_live_copy_panel_control( $kit ) {

        if ( class_exists( AdvancedSettings::class ) ) {
            $kit->register_tab(
                'easy-settings-live-copy',
                AdvancedSettings::class
            );
        }
    }
}