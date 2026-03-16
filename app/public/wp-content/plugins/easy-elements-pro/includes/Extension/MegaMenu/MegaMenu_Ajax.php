<?php
namespace EasyElements_Elementor\Pro\Extension\MegaMenu;
use EasyElements_Elementor\Pro\TraitSingleton\Singleton;
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly.

class MegaMenu_Ajax {

    use Singleton;

    public function __construct(){

        add_action( "wp_ajax_easyel_mega_menu_update_menu_options", array ( $this, 'easyel_mega_menu_update_menu_options' ) );
        add_action( "wp_ajax_easyel_mega_menu_get_menu_options", array ( $this, 'easyel_mega_menu_get_menu_options' ) );
        add_action( "wp_ajax_easyel_mega_menu_delete_menu_options", array ( $this, 'easyel_mega_menu_delete_menu_options' ) );
        add_action( "wp_ajax_easyel_mega_menu_edit_template", array ( $this, 'easyel_mega_menu_edit_template' ) );
        add_action( "wp_ajax_easyel_mega_menu_delete_template", array ( $this, 'easyel_mega_menu_delete_template' ) );
        add_action( "wp_ajax_easyel_check_menu_item_template", array ( $this, 'easyel_check_menu_item_template' ) );
        add_action( "wp_ajax_easyel_mega_menu_create_template", array ( $this, 'easyel_mega_menu_create_template' ) );
    }

    public function easyel_mega_menu_update_menu_options() {

        check_ajax_referer('easyel_mega_menu_opts', 'nonce');

        if (!isset($_POST['menu_id'], $_POST['actualAction'])) {
            wp_send_json_error(['message' => esc_html__('Invalid request.', 'easy-elements')]);
            wp_die();
        }

        $actual_action = sanitize_text_field(wp_unslash($_POST['actualAction']));
        $menu_id = absint($_POST['menu_id']); // No need to sanitize twice

        if ($actual_action === 'saveMenuOptions') {

            $menu = wp_get_nav_menu_object($menu_id);

            if ($menu) {

                $menu_slug = $menu->slug;

                $settings = isset($_POST['settings']) ? array_map('sanitize_text_field', (array)wp_unslash($_POST['settings'])) : [];
                update_option("easyel_mega_menu_settings_$menu_slug", $settings);
            }

        }else {
            if (!isset($_POST['menu_item_id'])) {
                wp_send_json_error(['message' => esc_html__('Menu item ID is missing.', 'easy-elements-pro')]);
                wp_die();
            }

            $menu_item_id = absint($_POST['menu_item_id']); // Ensure it's a valid integer

            $settings = !empty($_POST['settings']) ? array_map('sanitize_text_field', (array) wp_unslash($_POST['settings'])) : [];
            $css = !empty($_POST['css']) ? array_map('sanitize_text_field', (array)  wp_unslash($_POST['css'])) : [];
            $template_id = !empty($settings['easyel__menu_item_elementor_template']) ? $settings['easyel__menu_item_elementor_template'] : '';

            update_post_meta($menu_item_id, 'easyel_mega_menu_settings', ['switch' => 'on', 'content' => $settings, 'css' => $css]);

            // update template
            update_post_meta($menu_item_id, 'easyel__menu_item_elementor_template', $template_id);
        }

        wp_send_json_success(
            [
                'message' => esc_html__('Successfully saved data.', 'easy-elements-pro')
            ]);
        wp_die();
    }
    
    public function easyel_mega_menu_delete_menu_options() {

        check_ajax_referer('easyel_mega_menu_opts', 'nonce');
        if(isset($_POST['menu_item_id'])){

            $menu_item_id = sanitize_text_field(wp_unslash($_POST['menu_item_id']));
            $easyel_mega_menu_item_settings = get_post_meta( $menu_item_id, 'easyel_mega_menu_settings', true );

            if(isset($easyel_mega_menu_item_settings)){
                delete_post_meta( $menu_item_id, 'easyel_mega_menu_settings' );
                wp_send_json_success( $easyel_mega_menu_item_settings, 200 );
            }else{
                wp_send_json_success( $easyel_mega_menu_item_settings, 404 );
            }
        }

        wp_die();

    }

    public function easyel_mega_menu_get_menu_options() {

        if(isset($_POST['menu_item_id'])){

            $menu_item_id = sanitize_text_field(wp_unslash($_POST['menu_item_id']));

            $easyel_mega_menupos_left = $easyel_mega_menupos_left = $easyel_mega_menupos_top = $easyel_mega_menuwidth = $easyel_mega_menu_item_css = '';

            
            $easyel_mega_menu_item_settings = get_post_meta($menu_item_id, 'easyel_mega_menu_settings', true);
           

            if (isset($easyel_mega_menu_item_settings['css'])) {
                $css = $easyel_mega_menu_item_settings['css'];

                $easyel_mega_menupos_left = $css['left'] ?? null;
                $easyel_mega_menupos_right = $css['right'] ?? null;
                $easyel_mega_menupos_top = $css['top'] ?? null;
                $easyel_mega_menuwidth = $css['width'] ?? null;
                $easyel_mega_menu_position = $css['position'] ?? '';
            }

            // badge options
            $easyel_mega_menu_item_badge = isset($easyel_mega_menu_item_settings['content']['badge']) ? $easyel_mega_menu_item_settings['content']['badge'] : '' ;
            $easyel_mega_menu_display_menu_item_icon_btn = isset($easyel_mega_menu_item_settings['content']['menu_icon']) ? $easyel_mega_menu_item_settings['content']['menu_icon'] : '';
            ?>
                <div id="tabs-content">
                    <div id="tab1" class="tab-content">
                        <h3 class="easyel-mega-menu-title-popup"><?php echo esc_html__('Mega Menu Template', 'easy-elements-pro') ?></h3>
                        <p> <?php echo esc_html__('A Mega Menu Template lets you create multi-column menus with icons, images, and content. Fully editable with Elementor for custom layouts and styles.', 'easy-elements-pro') ?></p>
                        <!-- elementor_library -->
                        <?php 

                            $activeKitId = get_option( 'elementor_active_kit' );

                            $elementor_library_query_args = array(
                                'post_type' => 'elementor_library',
                                'posts_per_page' => -1,
                                'orderby' => 'id',
                                'order' => 'DESC'
                            );
                            $elementor_library_query = new \WP_Query($elementor_library_query_args);                          
                            $content_tempalte = get_post_meta($menu_item_id, 'easyel__menu_item_elementor_template', true);
                        ?>
                        
                        <form action="" onsubmit="return false" id='easyel_mega_menu_items_settings' class="easyel_mega_menu_items_settings">    
                            <div class="easyel-mega-menu-option-inputs">
                                <ul class="easyel-mega-menu-option-input-list"> 
                                    <h4><?php echo esc_html__('Please Choose Your Template Or Create a New One', 'easy-elements-pro') ?></h4>
                                    <li>
                                        <?php 
                                            if($elementor_library_query->have_posts()){
                                                $current_id = get_the_ID();

                                                if($activeKitId !== $current_id) {
                                                    ?>
                                                    <select name="easyel__menu_item_elementor_template" id="easyel-mega-template-select">
                                                        <option value=""><?php echo esc_html__( 'Select Template', 'easy-elements-pro' ); ?></option>
                                                        <?php                                                            
                                                            while ($elementor_library_query->have_posts()) {
                                                                $elementor_library_query->the_post();
                                                                $id = get_the_ID();
                                                                $title = get_the_title();
                                                                ?>
                                                                    <option value="<?php echo esc_attr(get_the_ID());?>" <?php echo esc_attr($content_tempalte == get_the_ID() ? 'selected' : ''); ?> ><?php echo esc_attr(!empty($title) ? $title : $id);?></option>
                                                                <?php
                                                            }                                                            
                                                        ?>
                                                    </select>
                                                <?php } 
                                                } else {
                                            ?>
                                            <strong class="rtmega-text-danger "><?php echo esc_html__( 'Ops! Templates not found.', 'easy-elements-pro' ); ?> <a href="<?php echo esc_url(admin_url('edit.php?post_type=elementor_library&tabs_group=library')) ?>" title="Click here to create a template."><?php echo esc_html__( 'Create', 'easy-elements-pro' ); ?></a> <?php echo esc_html__( 'a new template.', 'easy-elements-pro' ); ?></strong>
                                            <?php
                                        } ?>                                          
                                           
                                            
                                        <a href="<?php echo esc_url(admin_url('post.php?post='.$content_tempalte.'&action=elementor')) ?>" id="easyel-mega-menu-edit-template" class="button easyel-mega-menu-edit-template" target="_blank" data-template-id="<?php echo esc_attr($content_tempalte); ?>" style="<?php echo $content_tempalte !== false && !empty($content_tempalte) ? 'display:inline-flex' : 'display:none'?>"><?php echo esc_html__( 'Edit', 'easy-elements-pro' ); ?></a>

                                        <a href="#" id="easyel-mega-menu-delete-template" class="button easyel-mega-menu-delete-template" target="_blank" data-template-id="<?php echo esc_attr($content_tempalte); ?>" data-menu-item-id="<?php echo esc_attr($menu_item_id); ?>" style="<?php echo $content_tempalte !== false && !empty($content_tempalte) ? 'display:inline-flex' : 'display:none'?>"><?php echo esc_html__( 'Delete', 'easy-elements-pro' ); ?></a>
                                    
                                    
                                        <a href="#" id="easyel-mega-menu-add-template" class="button easyel-mega-menu-add-template" target="_blank" data-menu-item-id="<?php echo esc_attr($menu_item_id); ?>" style="<?php echo $content_tempalte == false || empty($content_tempalte) ? 'display:inline-flex' : 'display:none'?>"><?php echo esc_html__( 'Add New', 'easy-elements-pro' ); ?></a>
                                        
                                    </li>
                                   
                                    
                                    <?php $this->easyel_mega_menu_after_content_options() ?>
                                    
                                    <?php do_action( 'easyel_mega_menu_after_content_options' ); ?>
                                </ul>
                            </div>
                        </form>
                        
                    </div>
                    <div id="tab2" class="tab-content" style="display: none;">
                        <h3 class="easyel-mega-menu-title-popup"><?php echo esc_html__('Mega Menu Badge', 'easy-elements-pro') ?></h3>
                        <p> <?php echo esc_html__('A Mega Menu Badge lets you add a badge to your menu item. Fully editable with Elementor for custom layouts and styles.', 'easy-elements-pro') ?></p>
                            
                        <div class="easyel-mega-menu-option-inputs easyel_mega_menu_items_settings">
                            <ul class="easyel-mega-menu-option-input-list"> 
                                <li class="pro-features">
                                    <div class="option-label"><?php echo esc_html__( 'Item Badge ', 'easy-elements-pro' ); ?>: </div>
                                    <div class="option-inputs">
                                        <label>
                                            <input type="text" name="badge" value="<?php echo esc_attr($easyel_mega_menu_item_badge); ?>">
                                        </label>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div id="tab3" class="tab-content" style="display: none;">
                        <h3 class="easyel-mega-menu-title-popup"><?php echo esc_html__('Mega Menu Icon', 'easy-elements-pro') ?></h3>
                        <p> <?php echo esc_html__('A Mega Menu Icon lets you add an icon to your menu item. Fully editable with Elementor for custom layouts and styles.', 'easy-elements-pro') ?></p>
                            
                        <div class="easyel-mega-menu-option-inputs easyel_mega_menu_items_settings">
                            <ul class="easyel-mega-menu-option-input-list"> 
                                 <li class="pro-features">   
                                    <div class="option-label"> <?php echo esc_html__( 'Item Icon', 'easy-elements-pro' ); ?>:  </div>
                                    <div class="option-inputs">
                                        <label>
                                            <strong></strong>
                                            <input type="hidden" name="menu_icon" value="<?php echo esc_attr($easyel_mega_menu_display_menu_item_icon_btn); ?>">
                                            <div class="saved_icon"><i class="<?php echo esc_attr($easyel_mega_menu_display_menu_item_icon_btn); ?>"></i></div>
                                            <div class="saved_icon_actions">
                                                <button id="easyel_mega_menu_set_icon_toggle"><?php echo !empty($easyel_mega_menu_display_menu_item_icon_btn) ? 'Change' : 'Add Icon'; ?></button>
                                                <button id="easyel_mega_menu_remove_icon_toggle"><?php echo esc_html__("Remove",'easy-elements-pro'); ?></button>
                                            </div>
                                        </label>
                                        <div id="easyel_mega_menu_set_icon_dialog">
                                            <button type="button" class="easyel_mega_menu_set_icon_dialog-closer"><span class="dashicons dashicons-no"></span></button>
                                            <div class="tabs">
                                                <div class="tabs-header">
                                                    <input type="search" name="search_rt_icon" class="search_rt_icon" id="search_rt_icon" placeholder="search here">
                                                </div>
                                                <div class="tabs-inner">
                                                    <ul id="icon-tabs-nav">
                                                        <li><a href="#solid_icons"><?php echo esc_html__("Solid",'easy-elements-pro'); ?></a></li>
                                                        <li><a href="#regular_icons"><?php echo esc_html__("Regular",'easy-elements-pro'); ?></a></li>
                                                        <li><a href="#brands_icons"><?php echo esc_html__("Brands",'easy-elements-pro'); ?></a></li>
                                                    </ul> <!-- END tabs-nav -->
                                                    <div class="icon-tab-contents-wrapper">
                                                        <div id="solid_icons" class="icon-tab-content">
                                                            <div class="easyel_mega_menu_icons-selection-wrapper">
                                                                <?php 
                                                                    
                                                                    $easyel_mega_menu_elementor_plugin_diretory = site_url() . '/wp-content/plugins/elementor/assets/lib/font-awesome/json/';

                                                                    $easyel_mega_menu_elementor_font_awesome_solid_json = file_get_contents($easyel_mega_menu_elementor_plugin_diretory . 'solid.json'); 
                                                                    // Solid Icons JSON file 
                                                                    $json_data = json_decode($easyel_mega_menu_elementor_font_awesome_solid_json,true); 
                                                                    $icons = $json_data['icons'];
                                                                
                                                                    foreach ($icons as $key => $icon) {
                                                                        ?>
                                                                            <button class="easyel-mega-menu-icon-button" icon_class="fas fa-<?php echo esc_attr( $key )?>">
                                                                                <i class="fas fa-<?php echo esc_attr( $key )?>"></i>
                                                                                <span class="icon-name"><?php echo esc_attr( $key )?></span>
                                                                            </button>
                                                                        <?php
                                                                    }

                                                                ?>
                                                            </div>
                                                        </div>
                                                        <div id="regular_icons" class="icon-tab-content">
                                                            <div class="easyel_mega_menu_icons-selection-wrapper">
                                                                <?php 
                                                                    $easyel_mega_menu_elementor_font_awesome_solid_json = file_get_contents($easyel_mega_menu_elementor_plugin_diretory . 'regular.json'); 
                                                                    // Solid Icons JSON file 
                                                                    $json_data = json_decode($easyel_mega_menu_elementor_font_awesome_solid_json,true); 
                                                                    $icons = $json_data['icons'];
                                                                
                                                                    foreach ($icons as $key => $icon) {
                                                                        ?>
                                                                            <button class="easyel-mega-menu-icon-button" icon_class="far fa-<?php echo esc_attr( $key )?>">
                                                                                <i class="far fa-<?php echo esc_attr( $key )?>"></i>
                                                                                <span class="icon-name"><?php echo esc_attr( $key )?></span>
                                                                            </button>
                                                                        <?php
                                                                    }
                                                                ?>
                                                            </div>
                                                        </div>
                                                        <div id="brands_icons" class="icon-tab-content">
                                                            <div class="easyel_mega_menu_icons-selection-wrapper">
                                                                <?php 
                                                                    $easyel_mega_menu_elementor_font_awesome_solid_json = file_get_contents($easyel_mega_menu_elementor_plugin_diretory . 'brands.json'); 
                                                                    // Solid Icons JSON file 
                                                                    $json_data = json_decode($easyel_mega_menu_elementor_font_awesome_solid_json,true); 
                                                                    $icons = $json_data['icons'];
                                                                
                                                                    foreach ($icons as $key => $icon) {
                                                                        ?>
                                                                            <button class="easyel-mega-menu-icon-button" icon_class="fab fa-<?php echo esc_attr( $key )?>">
                                                                                <i class="fab fa-<?php echo esc_attr( $key )?>"></i>
                                                                                <span class="icon-name"><?php echo esc_attr( $key )?></span>
                                                                            </button>
                                                                        <?php
                                                                    }
                                                                ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> <!-- END tabs -->
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div id="tab4" class="tab-content" style="display: none;">
                        <form action="" onsubmit="return false" id='easyel_mega_menu_items_css'>          
                            <div class="easyel-mega-menu-option-inputs">
                                
                                <ul class="easyel-mega-menu-option-input-list">
                                    <li>
                                        <div class="option-label"><?php echo esc_html__("Mega Position",'easy-elements-pro'); ?> : </div>
                                        <div class="option-inputs">
                                            <label>
                                                <?php echo esc_html__("Position",'easy-elements-pro'); ?>
                                                <select name="position" id="" style="height: 38px; border-color: #8c8f9445;">
                                                    <option <?php selected('', $easyel_mega_menu_position)  ?>value=""><?php echo esc_html__("Default",'easy-elements-pro'); ?></option>                                                    
                                                    <option <?php selected('relative', $easyel_mega_menu_position) ?> value="relative"><?php echo esc_html__("Relative",'easy-elements-pro'); ?></option>
                                                </select>
                                            </label>
                                            
                                            <label>
                                                <?php echo esc_html__("Left (ex: 100px or 100%)",'easy-elements-pro'); ?>
                                                <input type="text" name="left" value="<?php echo esc_attr($easyel_mega_menupos_left); ?>">
                                            </label>
                                            <label>
                                                <?php echo esc_html__("Right (ex: 100px or 100%)",'easy-elements-pro'); ?>
                                                <input type="text" name="right" value="<?php echo esc_attr($easyel_mega_menupos_right); ?>">
                                            </label>                                   
                                        </div>
                                    </li>
                                    <hr/>
                                    <li>
                                        <div class="option-label"> <?php echo esc_html__("Mega Menu Size",'easy-elements-pro'); ?> : </div>
                                        <div class="option-inputs">
                                            <label>
                                                <?php echo esc_html__("Width (ex: 100px or 100%)",'easy-elements-pro'); ?>
                                                <input type="text" name="width" value="<?php echo esc_attr($easyel_mega_menuwidth); ?>">
                                            </label>                                            
                                        </div>
                                    </li>
                                    <?php $this->easyel_mega_menu_after_style_options(); ?>
                                    <?php do_action( 'easyel_mega_menu_after_style_options' ); ?>
                                </ul>
                            </div>
                        </form>
                    </div>
                </div> <!-- END tabs-content -->

            <?php
        }        
        wp_die();
    }

    public function easyel_mega_menu_after_content_options(){

        $menu_item_id = isset( $_POST['menu_item_id'] ) ? sanitize_text_field(wp_unslash($_POST['menu_item_id']) ) : '';
        $easyel_mega_menu_item_settings = get_post_meta( $menu_item_id, 'easyel_mega_menu_settings', true );
        $easyel_mega_menu_display_menu_item_icon_btn = isset($easyel_mega_menu_item_settings['content']['menu_icon']) ? $easyel_mega_menu_item_settings['content']['menu_icon'] : '';
        $easyel_mega_menu_item_badge = isset($easyel_mega_menu_item_settings['content']['badge']) ? $easyel_mega_menu_item_settings['content']['badge'] : '' ;
        ?>
        <?php
    }
    
    public function easyel_mega_menu_after_style_options(){
        $menu_item_id = isset( $_POST['menu_item_id'] ) ? sanitize_text_field(wp_unslash($_POST['menu_item_id']) ) : '';
        $easyel_mega_menu_item_settings = get_post_meta( $menu_item_id, 'easyel_mega_menu_settings', true );

        if (isset($easyel_mega_menu_item_settings['css'])) {
            $easyel_mega_menu_item_css = $easyel_mega_menu_item_settings['css'];
        
            $easyel_mega_menu_item_badge_color = $easyel_mega_menu_item_css['badge_color'] ?? '';
            $easyel_mega_menu_item_badge_bg_color = $easyel_mega_menu_item_css['badge_bg_color'] ?? '';
            $easyel_mega_menu_item_badge_font_size = $easyel_mega_menu_item_css['badge_font_size'] ?? '';
            $easyel_mega_menu_item_badge_padding_left = $easyel_mega_menu_item_css['badge_padding_left'] ?? '';
            $easyel_mega_menu_item_badge_padding_right = $easyel_mega_menu_item_css['badge_padding_right'] ?? '';
            $easyel_mega_menu_item_badge_padding_top = $easyel_mega_menu_item_css['badge_padding_top'] ?? '';
            $easyel_mega_menu_item_badge_padding_bottom = $easyel_mega_menu_item_css['badge_padding_bottom'] ?? '';
            $easyel_mega_menu_item_badge_position_left = $easyel_mega_menu_item_css['badge_position_left'] ?? '';
            $easyel_mega_menu_item_badge_position_top = $easyel_mega_menu_item_css['badge_position_top'] ?? '';
        
            $easyel_mega_menu_display_menu_item_icon_btn_color = $easyel_mega_menu_item_css['icon_color'] ?? '';
            $easyel_mega_menu_display_menu_item_icon_btn_font_size = $easyel_mega_menu_item_css['icon_font_size'] ?? '';
            $easyel_mega_menu_display_menu_item_icon_btn_margin_left = $easyel_mega_menu_item_css['icon_margin_left'] ?? '';
            $easyel_mega_menu_display_menu_item_icon_btn_margin_right = $easyel_mega_menu_item_css['icon_margin_right'] ?? '';
            $easyel_mega_menu_display_menu_item_icon_btn_margin_top = $easyel_mega_menu_item_css['icon_margin_top'] ?? '';
            $easyel_mega_menu_display_menu_item_icon_btn_margin_bottom = $easyel_mega_menu_item_css['icon_margin_bottom'] ?? '';
        }
        ?> 
        <hr/>         
            <li>
                <div class="option-label"><?php echo esc_html__("Item Badge","easy-elements-pro"); ?>: </div>
                <div class="option-inputs">
                    <label>
                        <?php echo esc_html__("Color","easy-elements-pro"); ?>
                        <div class="color-selector">
                            <input type="wpcolor" name="badge_color" value="<?php echo esc_attr($easyel_mega_menu_item_badge_color); ?>">
                        </div>
                    </label>
                    <label>
                        <?php echo esc_html__("Background","easy-elements-pro"); ?>
                        <div class="color-selector">
                            <input type="wpcolor" name="badge_bg_color" value="<?php echo esc_attr($easyel_mega_menu_item_badge_bg_color); ?>">
                        </div>
                    </label>
                    <label>
                        <?php echo esc_html__("Font-size (ex: 10px)","easy-elements-pro"); ?>
                        <input type="text" name="badge_font_size" value="<?php echo esc_attr($easyel_mega_menu_item_badge_font_size); ?>">
                    </label>
                    <div class="multi-inputs">
                        
                        <label>
                            <?php echo esc_html__("Padding Left (ex: 1px)","easy-elements-pro"); ?>
                            <input type="text" name="badge_padding_left" value="<?php echo esc_attr($easyel_mega_menu_item_badge_padding_left); ?>">
                        </label>
                        <label>
                            <?php echo esc_html__("Padding Right (ex: 1px)","easy-elements-pro"); ?>
                            <input type="text" name="badge_padding_right" value="<?php echo esc_attr($easyel_mega_menu_item_badge_padding_right); ?>">
                        </label>
                        <label>
                           <?php echo esc_html__("Padding Top (ex: 1px)","easy-elements-pro"); ?>
                            <input type="text" name="badge_padding_top" value="<?php echo esc_attr($easyel_mega_menu_item_badge_padding_top); ?>">
                        </label>
                        <label>
                            <?php echo esc_html__("Padding Bottom (ex: 1px)","easy-elements-pro"); ?>
                            <input type="text" name="badge_padding_bottom" value="<?php echo esc_attr($easyel_mega_menu_item_badge_padding_bottom); ?>">
                        </label>                        
                    </div>
                    <div class="multi-inputs wide-inputs">
                        <label>
                            <?php echo esc_html__("Position Left(ex: 10px or 10%)","easy-elements-pro"); ?>
                            <input type="text" name="badge_position_left" value="<?php echo esc_attr($easyel_mega_menu_item_badge_position_left); ?>">
                        </label>
                        <label>
                            <?php echo esc_html__("Position Top(ex: 10px or 10%)","easy-elements-pro"); ?>
                            <input type="text" name="badge_position_top" value="<?php echo esc_attr($easyel_mega_menu_item_badge_position_top); ?>">
                        </label>
                    </div>
                </div>
            </li>
            <hr/>
            <li>
                <div class="option-label"><?php echo esc_html__("Item Icon","easy-elements-pro"); ?> : </div>
                <div class="option-inputs">
                    <label>
                        <?php echo esc_html__("Color","easy-elements-pro"); ?>
                        <div class="color-selector">
                            <input type="wpcolor" name="icon_color" value="<?php echo esc_attr($easyel_mega_menu_display_menu_item_icon_btn_color); ?>">
                        </div>
                    </label>
                    <label>
                        <?php echo esc_html__("Font-size (ex: 10px)","easy-elements-pro"); ?>
                        <input type="text" name="icon_font_size" value="<?php echo esc_attr($easyel_mega_menu_display_menu_item_icon_btn_font_size); ?>">
                    </label>
                    <div class="multi-inputs mid-wide-inputs">
                        <label>
                            <?php echo esc_html__("Margin Left (ex: 1px)","easy-elements-pro"); ?>
                            <input type="text" name="icon_margin_left" value="<?php echo esc_attr($easyel_mega_menu_display_menu_item_icon_btn_margin_left); ?>">
                        </label>
                        <label>
                            <?php echo esc_html__("Margin Right (ex: 1px)","easy-elements-pro"); ?>
                            <input type="text" name="icon_margin_right" value="<?php echo esc_attr($easyel_mega_menu_display_menu_item_icon_btn_margin_right); ?>">
                        </label>
                        <label>
                            <?php echo esc_html__("Margin Top (ex: 1px)","easy-elements-pro"); ?>
                            <input type="text" name="icon_margin_top" value="<?php echo esc_attr($easyel_mega_menu_display_menu_item_icon_btn_margin_top); ?>">
                        </label>
                        <label>
                            <?php echo esc_html__("Margin Bottom (ex: 1px)","easy-elements-pro"); ?>
                            <input type="text" name="icon_margin_bottom" value="<?php echo esc_attr($easyel_mega_menu_display_menu_item_icon_btn_margin_bottom); ?>">
                        </label>
                    </div>
                </div>
            </li>
        <?php
        ?>
            <script>
                (function($){
                    $('input[type="wpcolor"]').wpColorPicker();
                    $('#easyel-mega-menu-setting-modal input[type="checkbox"]').each(function () {
                        $(this).change(function () {
                            if ($(this).prop('checked')) {
                                $(this).val('on');
                            } else {
                                $(this).val('off');
                            }
                        });
                    });

                    $('#easyel_mega_menu_remove_icon_toggle').click(function (e) { 
                        e.preventDefault();
                        $(this).hide();
                        $('.easyel_mega_menu_items_settings input[name="menu_icon"]').val('');
                        $('.easyel_mega_menu_items_settings .saved_icon').html('');
                        $('#easyel_mega_menu_set_icon_toggle').html('Add Icon');
                    });

                    $('#easyel_mega_menu_set_icon_toggle').click(function (e) { 
                        e.preventDefault();
                        $('#easyel_mega_menu_set_icon_dialog').css('display', 'block');
                    });

                    $('.easyel-mega-menu-icon-button').click(function (e) { 
                        e.preventDefault();
                        let menuItemId = $('.easyel-save-mega-menu-item-options').attr('data-menu_item_id');
                        let iconClass = $(this).attr('icon_class');
                        $('.easyel_mega_menu_items_settings input[name="menu_icon"]').val(iconClass);
                        $('.easyel_mega_menu_items_settings .saved_icon').html('<i class="'+iconClass+'"></i>');
                        $('#menu-item-'+menuItemId).find('.easyel_mega_menu_saved_icon').html('<i class="'+iconClass+'"></i>');
                        $('#easyel_mega_menu_set_icon_dialog').css('display', 'none');
                        $('#easyel_mega_menu_remove_icon_toggle').show();
                        $('#easyel_mega_menu_set_icon_toggle').html('Change');
                    });


                    // Icon Tabs
                    // Show the first tab and hide the rest
                    $('div#easyel-mega-menu-setting-modal #icon-tabs-nav li:first-child').addClass('active');
                    $('div#easyel-mega-menu-setting-modal .icon-tab-content').hide();
                    $('div#easyel-mega-menu-setting-modal .icon-tab-content:first').show();
                    $('div#easyel-mega-menu-setting-modal .icon-tab-content:first').addClass('active');

                    // Click function
                    $('button.easyel_mega_menu_set_icon_dialog-closer').click(function (e) { 
                        e.preventDefault();
                        $('#easyel_mega_menu_set_icon_dialog').css('display', 'none');
                    });
                    $('div#easyel-mega-menu-setting-modal #icon-tabs-nav li').click(function(){
                        $('div#easyel-mega-menu-setting-modal #icon-tabs-nav li').removeClass('active');
                        $(this).addClass('active');
                        $('div#easyel-mega-menu-setting-modal .icon-tab-content').hide();
                        
                        let activeTab = $(this).find('a').attr('href');
                        $(activeTab).show();
                        $(activeTab).addClass('active');
                        return false;
                    });

                    $(document).mouseup(function(e) {
                        let container = $("#easyel_mega_menu_set_icon_dialog");
                        if (!container.is(e.target) && container.has(e.target).length === 0){
                            container.css('display', 'none');
                        }
                    });

                    $('input.search_rt_icon').quicksearch('.easyel_mega_menu_icons-selection-wrapper .easyel-mega-menu-icon-button');

                })(jQuery);
            </script>
        <?php
    }

    public function easyel_mega_menu_edit_template(){
        
        $template_id = !empty($_POST['template_id']) ? $_POST['template_id'] : '';
        $menu_item_id = !empty($_POST['menu_item_id']) ? $_POST['menu_item_id'] : '';

        if(empty($template_id) && !empty($menu_item_id)){
            $template_id = wp_insert_post(array(
                'post_title'    => 'Mega Menu Template - '  . rand(1000, 9999),  // 4 digits            
                'post_status'   => 'publish',
                'post_type' => 'elementor_library',
            ));
            if(!is_wp_error($template_id)){
                error_log('created template id: ' . $template_id);
                $content_tempalte = $template_id;
                // Save it back to post meta
                update_post_meta(
                    $menu_item_id,
                    'easyel__menu_item_elementor_template',
                    $template_id
                );
                // Set Elementor template type to "container"
                update_post_meta(
                    $template_id,
                    'elementor_library_type',
                    'container'
                );

                // (Optional: some Elementor installs use this)
                update_post_meta(
                    $template_id,
                    '_elementor_template_type',
                    'container'
                );
            }
        }

        if(empty($template_id)){
            wp_die('No template found');
        }

        $edit_link = site_url() . '/wp-admin/post.php?post='. $template_id .'&action=elementor';
        ?>
        <iframe src="<?php echo esc_url($edit_link) ?>" frameborder="4" width="100%" height="90vh"></iframe>
        <?php
        wp_die();
    }

    public function easyel_mega_menu_delete_template(){
        $template_id = !empty($_POST['template_id']) ? $_POST['template_id'] : '';
        $menu_item_id = !empty($_POST['menu_item_id']) ? $_POST['menu_item_id'] : '';

        if(!empty($template_id)){
            wp_delete_post( $template_id, true );

            // Remove the association from the menu item
            delete_post_meta(
                $menu_item_id,
                'easyel__menu_item_elementor_template'
            );

            // send success
            wp_send_json_success( 'Template deleted successfully.' );
        }

        wp_die();   
    }

    public function easyel_check_menu_item_template(){
        check_ajax_referer('easyel_mega_menu_opts', 'nonce');
        if(isset($_POST['menu_item_ids'])){
            $menu_item_ids = map_deep( $_POST['menu_item_ids'], 'sanitize_text_field' );

            $results = [];

            foreach ($menu_item_ids as $menu_item_id) {
                $template_id = get_post_meta($menu_item_id, 'easyel__menu_item_elementor_template', true);
                $results[$menu_item_id] = $template_id;
            }
            wp_send_json_success($results);
        }
        wp_die();
    }

    public function easyel_mega_menu_create_template () {
        check_ajax_referer('easyel_mega_menu_opts', 'nonce');
        if(isset($_POST['menu_item_id'])){
            $menu_item_id = sanitize_text_field(wp_unslash($_POST['menu_item_id']));
            $template_id = wp_insert_post(array(
                'post_title'    => 'Mega Menu Template - '  . rand(1000, 9999),                
                'post_status'   => 'publish',
                'post_type' => 'elementor_library',
            ));
            if(!is_wp_error($template_id)){
                error_log('created template id: ' . $template_id);
                $content_tempalte = $template_id;
                // Save it back to post meta
                update_post_meta(
                    $menu_item_id,
                    'easyel__menu_item_elementor_template',
                    $template_id
                );
                // Set Elementor template type to "container"
                update_post_meta(
                    $template_id,
                    'elementor_library_type',
                    'container'
                );

                // (Optional: some Elementor installs use this)
                update_post_meta(
                    $template_id,
                    '_elementor_template_type',
                    'container'
                );
            }
        }

        if(empty($template_id)){
            wp_die('No template found');
        }

        $edit_link = site_url() . '/wp-admin/post.php?post='. $emplate_id .'&action=elementor';
        
        $template_data = [
            'id' => $template_id,
            'title' => get_the_title($template_id),
            'edit_link' => $edit_link,
        ];
        
        wp_send_json_success($template_data);
    }

}