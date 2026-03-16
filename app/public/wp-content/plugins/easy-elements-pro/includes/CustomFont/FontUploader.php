<?php
namespace EasyElements_Elementor\Pro\CustomFont;
use EasyElements_Elementor\Pro\TraitSingleton\Singleton;
if ( ! defined( 'ABSPATH' ) ) exit; 

class FontUploader {

    use Singleton;

    public function __construct() {

        add_filter( 'upload_mimes', array( $this, 'easyel_allow_font_uploads' ) );
        add_filter( 'elementor/fonts/groups', array( $this, 'easyel_uploads_fonts' ) );
        add_filter( 'elementor/fonts/additional_fonts', array( $this, 'easyel_additional_fonts' ) );
        add_action( 'wp_head', array( $this, 'easyel_font_wp_head' ) );
    }

    public function easyel_pro_custom_fonts_page() {
        $fonts = get_option( 'easyel_uploaded_fonts', [] );

        // Handle removal
        if ( isset( $_GET['remove_font'] ) && check_admin_referer( 'easyel_remove_font' ) ) {
            $this->easyel_remove_font( sanitize_text_field( $_GET['remove_font'] ) );
            $fonts = get_option( 'easyel_uploaded_fonts', [] );
            echo '<div class="updated"><p>' . esc_html__( 'Font removed successfully.', 'easy-elements-pro' ) . '</p></div>';
        }

        // Handle upload
        if ( isset( $_POST['easyel_font_nonce'] ) && wp_verify_nonce( $_POST['easyel_font_nonce'], 'easyel_upload_font' ) && ! empty( $_FILES['custom_font']['name'] ) ) {
            $uploaded = $this->easyel_save_custom_font( $_FILES['custom_font'] );
            $fonts    = get_option( 'easyel_uploaded_fonts', [] );
            if ( $uploaded ) {
                echo '<div class="updated"><p>' . esc_html__( 'Font uploaded successfully.', 'easy-elements-pro' ) . '</p></div>';
            } else {
                echo '<div class="error"><p>' . esc_html__( 'Font upload failed. Check file type or size.', 'easy-elements-pro' ) . '</p></div>';
            }
        }

        // Upload form
        echo '<div class="wrap"><h1>' . esc_html__( 'Upload Custom Fonts', 'easy-elements-pro' ) . '</h1>';
        echo wp_kses(
            '<p>' .
            esc_html__( 'Upload fonts here and they will be automatically added to the Elementor typography list, so you can select them directly in your designs.', 'easy-elements-pro' ) .
            '</p>',
            [
                'p' => []
            ]
        );
        echo '<form method="post" enctype="multipart/form-data" id="easyel-custom-fonts-upload-form">';
        wp_nonce_field( 'easyel_upload_font', 'easyel_font_nonce' );
        echo '<input type="file" name="custom_font" accept=".woff,.woff2,.ttf,.otf" required>';
        submit_button( __( 'Upload Font', 'easy-elements-pro' ), 'primary', '', false );
        echo '</form>';

        // Uploaded fonts grid
        if ( $fonts ) {
            echo '<h2>' . esc_html__( 'Uploaded Fonts', 'easy-elements-pro' ) . '</h2>';
            echo '<div class="easyel-fonts-grid">';
            foreach ( $fonts as $name => $data ) {
                $remove_url = wp_nonce_url( admin_url( 'admin.php?page=easyel-custom-fonts&remove_font=' . urlencode( $name ) ), 'easyel_remove_font' );
                echo '<div class="easyel-font-box">';
                echo '<p><strong>' . esc_html( $name ) . '</strong></p>';
                echo '<p style="font-family:' . esc_attr( $name ) . '; font-size: 20px;">AaBbCc</p>';
                echo '<a href="' . esc_url( $remove_url ) . '" class="button button-secondary" onclick="return confirm(\'Are you sure?\')">Remove</a>';
                echo '</div>';
            }
            echo '</div>';
        }
        echo '</div>';
    }

    // Allow custom font uploads
    function easyel_allow_font_uploads( $mimes ) {
        $mimes['woff']  = 'font/woff';
        $mimes['woff2'] = 'font/woff2';
        $mimes['ttf']   = 'font/ttf';
        $mimes['otf']   = 'font/otf';
        return $mimes;
    }
    
    // Save uploaded font
    function easyel_save_custom_font( $file ) {

        $upload_dir = wp_upload_dir();
        $font_dir   = $upload_dir['basedir'] . '/custom-fonts/';
        $font_url   = $upload_dir['baseurl'] . '/custom-fonts/';

        if ( ! file_exists( $font_dir ) ) wp_mkdir_p( $font_dir );

        $ext = strtolower( pathinfo( $file['name'], PATHINFO_EXTENSION ) );
        if ( ! in_array( $ext, [ 'woff','woff2','ttf','otf' ] ) ) return false;
        if ( $file['size'] > 10485760 ) return false; // 10MB max

        $safe_name = sanitize_title( pathinfo( $file['name'], PATHINFO_FILENAME ) );
        $new_file_path = $font_dir . $safe_name . '.' . $ext;
        $new_file_url  = $font_url . $safe_name . '.' . $ext;

        if ( move_uploaded_file( $file['tmp_name'], $new_file_path ) ) {
            $fonts = get_option( 'easyel_uploaded_fonts', [] );
            $fonts[ pathinfo( $file['name'], PATHINFO_FILENAME ) ] = [
                'url' => $new_file_url,
                'ext' => $ext
            ];
            update_option( 'easyel_uploaded_fonts', $fonts );
            return true;
        }
        return false;
    }

    // Remove uploaded font
    function easyel_remove_font( $font_name ) {
        $fonts = get_option( 'easyel_uploaded_fonts', [] );
        if ( isset( $fonts[ $font_name ] ) ) {
            $file_path = str_replace( wp_upload_dir()['baseurl'], wp_upload_dir()['basedir'], $fonts[ $font_name ]['url'] );
            if ( file_exists( $file_path ) ) unlink( $file_path );
            unset( $fonts[ $font_name ] );
            update_option( 'easyel_uploaded_fonts', $fonts );
        }
    }

    // Elementor fonts
    public function easyel_uploads_fonts( $groups ) {
        $groups['uploaded_fonts'] = __( 'Uploaded Fonts', 'easy-elements-pro' );
        return $groups;
    }

    public function easyel_additional_fonts( $fonts ) {
        $fonts_opt = get_option( 'easyel_uploaded_fonts', [] );
        foreach ( $fonts_opt as $name => $data ) {
            $fonts[ $name ] = 'uploaded_fonts';
        }
        return $fonts;
    }

    // Load fonts frontend
    public function easyel_font_wp_head() {
        $fonts = get_option( 'easyel_uploaded_fonts', [] );

        if ( ! $fonts ) return;
        $css = '';
        foreach ( $fonts as $name => $data ) {
            switch ( $data['ext'] ) {
                case 'woff2':
                    $format = 'woff2';
                    break;
                case 'woff':
                    $format = 'woff';
                    break;
                case 'ttf':
                    $format = 'truetype';
                    break;
                default:
                    $format = 'opentype';
                    break;
            }
            $css .= "@font-face{font-family:'" . esc_attr($name) . 
                    "';src:url('" . esc_url($data['url']) . 
                    "') format('" . esc_attr($format) . 
                    "');font-weight:normal;font-style:normal;font-display:swap;}\n";
        }
        echo "<style id='easyel-uploaded-fonts'>{$css}</style>";
    }
}
?>