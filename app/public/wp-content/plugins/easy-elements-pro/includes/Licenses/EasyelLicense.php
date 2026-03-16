<?php
namespace EasyElements_Elementor\Pro\Licenses;
use EasyElements_Elementor\Pro\TraitSingleton\Singleton;
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly.

class EasyelLicense {

    use Singleton;

    private $option_key   = 'easyel_license_key';
    private $status_key   = 'easyel_license_status';
    private $store_url    = 'https://themewant.com/'; 
    private $item_id    = '10845';
    private $page_slug    = 'easy-elements-license';

    public function __construct() {

        add_action('admin_init', [ $this, 'register_license_option'] );

        add_action('wp_ajax_easyel_license_activate', [ $this, 'ajax_activate_license'] );
        add_action('wp_ajax_easyel_license_deactivate', [ $this, 'ajax_deactivate_license'] );
        add_action('admin_notices', [ $this, 'admin_notices'] );
        add_action('admin_enqueue_scripts', [ $this, 'easy_admin_enqueue_scripts'] );
    }

    public function easy_admin_enqueue_scripts (){
    
        wp_enqueue_style( 'easyel-license-css', EASYELEMENTS_PRO_URL . 'includes/Licenses/assets/css/license.css', [], EASYELEMENTS_PRO_VER );
        wp_enqueue_script( 'easy-license-activation', EASYELEMENTS_PRO_URL . 'includes/Licenses/assets/js/license.js', array('jquery'), EASYELEMENTS_PRO_VER, true );

        wp_localize_script( 'easy-license-activation', 'easy_license_obj', array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce' => wp_create_nonce( 'easyel_license_nonce' ),
            'site_url' => site_url(),
        ) );
        
    }

    public function get_live_version() {

        $cache_key = 'easyel_live_version_cache';
        $cached    = get_transient( $cache_key );

        if ( $cached ) {
            return $cached;
        }

        $response = wp_remote_post( $this->store_url, [
            'timeout' => 15,
            'body' => [
                'edd_action' => 'get_version',
                'item_id'    => $this->item_id,
                'url'        => home_url(),
            ],
        ]);

        if ( is_wp_error( $response ) ) {
            return false;
        }

        $data = json_decode( wp_remote_retrieve_body( $response ) );

        if ( empty( $data->new_version ) ) {
            return false;
        }

        set_transient( $cache_key, $data->new_version, 12 * HOUR_IN_SECONDS );

        return $data->new_version;
    }

    public function is_update_available_for_unlicensed_user() {

        $installed_version = EASYELEMENTS_PRO_VER;
        $live_version      = $this->get_live_version();
        $license_status    = get_option( $this->status_key );

        if ( $license_status === 'valid' ) {
            return false;
        }

        if ( ! $live_version ) {
            return false;
        }

        return version_compare( $installed_version, $live_version, '<' );
    }

    public function register_license_option() {
        register_setting('easyel_license_group', $this->option_key, [$this, 'sanitize_license']);
    }

    public function sanitize_license( $new ) {
        $old = get_option($this->option_key);
        if ($old && $old !== $new) {
            delete_option($this->status_key); 
        }
        return $new;
    }

    private function mask_license($license) {
        $length = strlen($license);
        if ($length <= 4) {
            return str_repeat('*', $length); 
        }
        return substr($license, 0, 4) . str_repeat('*', $length - 4);
    }

    public function license_page_html() {
        $license = get_option($this->option_key);
        $status  = get_option($this->status_key);
        ?>
        <div class="easyel-license-wrapper">
            <h1><?php esc_html_e('License Settings', 'easy-elements-pro'); ?></h1>
            <div class="easyel-license-box">
                <div class="easyel-license-header">
                    <span class="easyel-license-title"><?php esc_html_e('Activate License', 'easy-elements-pro'); ?></span>
                    <p><?php echo wp_kses_post('Activate <strong>Easy Elements Pro</strong> by your license key to get professional support and automatic update from your WordPress dashboard.', 'easy-elements-pro'); ?></p>
                </div>

                <div class="easyel-license-input-wrapper">
                    <div class="easy-license-input-key">
                        <svg enable-background="new 0 0 512 512" version="1.1" viewBox="0 0 512 512" xml:space="preserve" xmlns="http://www.w3.org/2000/svg">
                            <path d="m463.75 48.251c-64.336-64.336-169.01-64.335-233.35 1e-3 -43.945 43.945-59.209 108.71-40.181 167.46l-185.82 185.82c-2.813 2.813-4.395 6.621-4.395 10.606v84.858c0 8.291 6.709 15 15 15h84.858c3.984 0 7.793-1.582 10.605-4.395l21.211-21.226c3.237-3.237 4.819-7.778 4.292-12.334l-2.637-22.793 31.582-2.974c7.178-0.674 12.847-6.343 13.521-13.521l2.974-31.582 22.793 2.651c4.233 0.571 8.496-0.85 11.704-3.691 3.193-2.856 5.024-6.929 5.024-11.206v-27.929h27.422c3.984 0 7.793-1.582 10.605-4.395l38.467-37.958c58.74 19.043 122.38 4.929 166.33-39.046 64.336-64.335 64.336-169.01 0-233.35zm-42.435 106.07c-17.549 17.549-46.084 17.549-63.633 0s-17.549-46.084 0-63.633 46.084-17.549 63.633 0 17.548 46.084 0 63.633z"></path>
                        </svg>
                        <input 
                            type="text" 
                            id="easyel_license_key" 
                            value="<?php echo esc_attr($this->mask_license($license)); ?>" 
                            placeholder="<?php esc_attr_e('Enter your license key', 'easy-elements-pro'); ?>"
                            class="easyel-license-input"
                        >
                    </div>
                    
                    <?php if ($status === 'valid') : ?>
                        <button class="button button-secondary" id="easyel_deactivate"><?php esc_html_e('Deactivate License', 'easy-elements-pro'); ?></button>
                        <span class="easyel-badge active"><?php esc_html_e('Active', 'easy-elements-pro'); ?></span>
                    <?php else : ?>
                        <button class="button button-primary" id="easyel_activate"><?php esc_html_e('Activate License', 'easy-elements-pro'); ?></button>
                        <span class="easyel-badge inactive"><?php esc_html_e('Inactive', 'easy-elements-pro'); ?></span>
                        <!-- Add Get Pro Version link -->
                        <p style="margin-top:10px;">
                            <a href="https://wpeasyelements.com/pricing/" target="_blank" class="easyel-get-pro">
                                <?php esc_html_e('Get Pro Version', 'easy-elements-pro'); ?>
                            </a>
                        </p>
                    <?php endif; ?>
                </div>

                <div id="easyel_license_message" style="margin-top:15px;"></div>
            </div>
        </div>
        <?php
    }

    public function ajax_activate_license() {
        check_ajax_referer('easyel_license_nonce', '_ajax_nonce');

        if ( ! current_user_can('manage_options') ) {
            wp_send_json_error(['message' => __('Unauthorized', 'easy-elements-pro')] );
        }

        if ( empty($_POST['license_key']) ) {
            wp_send_json_error(['message' => __('Please enter your license key.', 'easy-elements-pro')]);
        }

        $license = sanitize_text_field($_POST['license_key']);
        update_option($this->option_key, $license);

        $api_params = [
            'edd_action' => 'activate_license',
            'license'    => $license,
            'item_id'    => $this->item_id,
            'url'        => home_url()
        ];

        $response = wp_remote_post($this->store_url, [
            'body'      => $api_params,
            'timeout'   => 15,
            'sslverify' => true
        ]);

        error_log( print_r( $response, true ) );

        if ( is_wp_error($response) || 200 !== wp_remote_retrieve_response_code($response) ) {
            $message = ( is_wp_error($response) && ! empty($response->get_error_message()) )
                ? $response->get_error_message()
                : __('An error occurred, please try again.', 'easy-elements-pro');

            wp_send_json_error(['message' => $message]);
        }

        $license_data = json_decode(wp_remote_retrieve_body($response));

        if ( empty($license_data) ) {
            wp_send_json_error(['message' => __('Invalid response from license server.', 'easy-elements-pro')]);
        }

        $message = '';

        if ( empty($license_data->success) || $license_data->success === false ) {
            switch ( $license_data->error ) {

                case 'expired':
                    $message = sprintf(
                        __('Your license key expired on %s.', 'easy-elements-pro'),
                        date_i18n(get_option('date_format'), strtotime($license_data->expires, current_time('timestamp')))
                    );
                    break;

                case 'revoked':
                    $message = __('Your license key has been disabled.', 'easy-elements-pro');
                    break;

                case 'missing':
                case 'invalid':
                    $message = __('Invalid license key.', 'easy-elements-pro');
                    break;

                case 'site_inactive':
                    $message = __('Your license is not active for this website URL.', 'easy-elements-pro');
                    break;

                case 'item_name_mismatch':
                    $message = sprintf(
                        __('This license key does not match %s.', 'easy-elements-pro'),
                        'Easy Elements Pro'
                    );
                    break;

                case 'no_activations_left':
                    $message = __('Your license key has reached its activation limit.', 'easy-elements-pro');
                    break;

                default:
                    $message = __('An error occurred, please try again.', 'easy-elements-pro');
                    break;
            }

            delete_option($this->status_key);
            wp_send_json_error(['message' => $message]);
        }

        if ( isset($license_data->license) && $license_data->license === 'valid' ) {
            update_option($this->status_key, 'valid');
            delete_transient('easyel_license_check_cache');
            wp_send_json_success(['message' => __('License activated successfully.', 'easy-elements-pro')]);
        }

        wp_send_json_error(['message' => __('Invalid license key or unexpected response.', 'easy-elements-pro')]);
    }

    public function ajax_deactivate_license() {
        check_ajax_referer('easyel_license_nonce');

        if(!current_user_can('manage_options')){
            wp_send_json_error(['message'=>__('Unauthorized', 'easy-elements-pro')]);
        }

        $license = get_option($this->option_key);
        $api_params = [
            'edd_action' => 'deactivate_license',
            'license'    => $license,
            'item_id'  => $this->item_id,
            'url'        => home_url()
        ];

        wp_remote_post($this->store_url, [
            'body' => $api_params,
            'timeout' => 15,
            'sslverify' => true
        ]);

        delete_option($this->status_key);
        delete_transient('easyel_license_check_cache');
        wp_send_json_success(['message'=>__('License deactivated successfully.', 'easy-elements-pro')]);
    }

    public function check_license_validity() {
        $transient_key = 'easyel_license_check_cache';

        $theme_license_status = get_option('reacthemes_license_status', '');

        $cached = get_transient($transient_key);

        if ($theme_license_status !== 'activated' && $cached === 'valid') {
            delete_transient($transient_key);
            $cached = false;
        }

        if ($theme_license_status === 'activated') {
            set_transient($transient_key, 'valid', DAY_IN_SECONDS);
            return 'valid';
        }

        if ( false !== $cached ) {
            return $cached;
        }

        $license = get_option($this->option_key);
        if ( empty($license) ) {
            set_transient($transient_key, 'invalid', DAY_IN_SECONDS);
            return 'invalid';
        }

        $api_params = [
            'edd_action'  => 'check_license',
            'license'     => $license,
            'item_id'     => $this->item_id,
            'url'         => home_url(),
            'environment' => function_exists('wp_get_environment_type') ? wp_get_environment_type() : 'production',
        ];

        $response = wp_remote_post($this->store_url, [
            'body'      => $api_params,
            'timeout'   => 15,
            'sslverify' => true,
        ]);

        if ( is_wp_error($response) ) {
            set_transient($transient_key, 'invalid', DAY_IN_SECONDS);
            return 'invalid';
        }

        $license_data = json_decode(wp_remote_retrieve_body($response));
        $status = ( isset($license_data->license) && $license_data->license === 'valid' ) ? 'valid' : 'invalid';

        set_transient($transient_key, $status, DAY_IN_SECONDS);

        return $status;
    }

    public function admin_notices() {

        global $pagenow;

        if ($pagenow === 'admin.php' && isset($_GET['page']) && $_GET['page'] === 'easy-elements-license') {
            remove_all_actions('admin_notices');
            remove_all_actions('all_admin_notices');
        }
        if(isset($_GET['sl_activation']) && !empty($_GET['message'])){
            $message = esc_html(urldecode($_GET['message']));
            ?>
            <div class="notice notice-error is-dismissible">
                <p><?php echo $message; ?></p>
            </div>
            <?php
        }
    }
}