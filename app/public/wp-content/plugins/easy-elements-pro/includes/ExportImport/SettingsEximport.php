<?php
namespace EasyElements_Elementor\Pro\ExportImport;
use EasyElements_Elementor\Pro\TraitSingleton\Singleton;
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly.

class SettingsEximport {

    use Singleton;

    private $page_slug = 'easyel-settings-import-export';

    public function __construct() {

        add_action('admin_menu', [ $this, 'easyel_setting_import_export'], 99 );
        add_action('admin_post_easyel_export_settings', [ $this, 'export_settings'] );
        add_action('admin_post_easyel_import_settings', [ $this, 'import_settings'] );
        add_action('admin_enqueue_scripts', [ $this, 'easy_admin_enqueue_scripts'] );
    }


    public function easy_admin_enqueue_scripts (){
        wp_enqueue_style( 'easyel-export-import-css', EASYELEMENTS_PRO_URL . 'includes/ExportImport/css/export-import.css', [], EASYELEMENTS_PRO_VER );	
    }

    public function easyel_setting_import_export() {

       if ( ! class_exists( '\Easyel\EasyElements\Admin\Admin_Settings' ) ) return;

        add_submenu_page(
            'easy-elements-dashboard',
            __('Import / Export Settings', 'easy-elements-pro'),
            __('Import / Export Settings', 'easy-elements-pro'),
            'manage_options',
            $this->page_slug,
            [$this, 'easyel_setting_import_export_page_html']
        );
    }

    public function easyel_setting_import_export_page_html() {
        ?>
        <div class="easyel-settings-import-export-wrapper">
            <h1><?php esc_html_e('Settings Import/Export', 'easy-elements-pro'); ?></h1>

            <?php
            // Display notices
            if ( isset($_GET['success']) && $_GET['success'] === 'imported' ) {
                echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Settings imported successfully.', 'easy-elements-pro') . '</p></div>';
            }

            if ( isset($_GET['error']) ) {
                $error_message = '';
                switch ($_GET['error']) {
                    case 'no_file':
                        $error_message = __('No file selected for import.', 'easy-elements-pro');
                        break;
                    case 'invalid_file':
                        $error_message = __('Invalid file format.', 'easy-elements-pro');
                        break;
                    default:
                        $error_message = __('An unknown error occurred.', 'easy-elements-pro');
                }
                echo '<div class="notice notice-error is-dismissible"><p>' . esc_html($error_message) . '</p></div>';
            }
            ?>

            <div class="easyel-export-import-box" style="margin-top:20px;">
                <!-- Export Form -->
                <form method="post" action="<?php echo admin_url('admin-post.php'); ?>" class="easyel-export-settings">
                    <input type="hidden" name="action" value="easyel_export_settings" class="easyel-export-input">
                    <?php submit_button(__('Export Settings', 'easy-elements-pro')); ?>
                </form>

                <!-- Import Form -->
                <form method="post" action="<?php echo admin_url('admin-post.php'); ?>" enctype="multipart/form-data" style="margin-top:20px;"   class="easyel-import-settings">
                    <input type="file" name="easyel_import_file" required>
                    <input type="hidden" name="action" value="easyel_import_settings">
                    <?php submit_button(__('Import Settings', 'easy-elements-pro')); ?>
                </form>
            </div>
        </div>
        <?php
    }

    // Export settings
    public function export_settings() {
        if ( ! current_user_can('manage_options') ) wp_die('Permission denied');

        global $wpdb;
        $export_data = [];

        $tabs = ['widget', 'extensions'];

        foreach ($tabs as $tab) {
         
            $options = $wpdb->get_results(
                $wpdb->prepare(
                    "SELECT option_name, option_value FROM $wpdb->options WHERE option_name LIKE %s",
                    'easy_element_' . $tab . '%'
                ),
                ARRAY_A
            );

            foreach ($options as $option) {
                $export_data[$option['option_name']] = maybe_unserialize($option['option_value']);
            }
        }

        $filename = 'easyel-settings-' . date('Y-m-d') . '.json';

        header('Content-Type: application/json');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        echo wp_json_encode($export_data);
        exit;
    }

    // Import settings
    public function import_settings() {
        if ( ! current_user_can('manage_options') ) wp_die('Permission denied');

        if ( empty($_FILES['easyel_import_file']['tmp_name']) ) {
            wp_redirect(admin_url('admin.php?page=' . $this->page_slug . '&error=no_file'));
            exit;
        }

        $file = $_FILES['easyel_import_file']['tmp_name'];
        $content = file_get_contents($file);
        $settings = json_decode($content, true);

        if ( ! is_array($settings) ) {
            wp_redirect(admin_url('admin.php?page=' . $this->page_slug . '&error=invalid_file'));
            exit;
        }

        // Save all imported settings
        foreach ($settings as $option_name => $option_value) {
            update_option($option_name, $option_value);
        }

        wp_redirect(admin_url('admin.php?page=' . $this->page_slug . '&success=imported'));
        exit;
    }
}