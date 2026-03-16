<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly.
/**
 * RTMEGA Nav Walker
 *
 * @access      public
 * @since       1.0 
 * @return      void
*/

use Elementor\Plugin as Elementor;

class Easyel_Mega_Menu_Nav_Walker extends \Walker_Nav_Menu {



    // Helper function to convert CSS array to inline style string
    private function easyel_mega_menu_convert_css($css_array) {
        $style_string = '';
        foreach ($css_array as $property => $value) {
            if (!empty($value)) {
                $style_string .= $property . ': ' . $value . '; ';
            }
        }
        return trim($style_string);
    }

    // Item Builder Content
    private function getItembuilder_content( $template_id ){
        static $elementor = null;
        if( did_action( 'elementor/loaded' ) ){
            $elementor = Elementor::instance();
            return $elementor->frontend->get_builder_content_for_display( $template_id );
        }
    }

    // Filter Menu Item Output
    public function start_el(&$output, $item, $depth = 0, $args = array(), $id = 0) {

        $styles = '';
        $easyel_mega_menu_item_settings = get_post_meta( $item->ID, 'easyel_mega_menu_settings', true );
        $easyel_mega_menu_item_content_settings = !empty($easyel_mega_menu_item_settings['content']) ? $easyel_mega_menu_item_settings['content'] : array();
        
        if (isset($easyel_mega_menu_item_settings['css']) && $item->ID) {

            $css = $easyel_mega_menu_item_settings['css'];
        
            // Format styles and class attributes
            $styles = '';
            $styles .= !empty($css['left']) ? 'left:' . $css['left'] . ';' : '';
            $styles .= !empty($css['right']) ? 'right:' . $css['right'] . ';' : '';
            $styles .= !empty($css['top']) ? 'top:' . $css['top'] . ';' : '';
            $styles .= !empty($css['width']) ? 'width:' . $css['width'] . ';' : '';

            // position class
            $easyel_mega_menu_position = (!empty($css['position']) && in_array($css['position'], ['absolute', 'relative'])) ? 'eel-position-'.$css['position'] : '';
        
           
        }
        
        
        global $wp_query;
        $indent = ( $depth > 0 ? str_repeat( "\t", $depth ) : '' );
        // Depth-dependent classes.
        $depth_classes = array(
        ( $depth == 0 ? 'main-menu-item' : 'sub-menu-item' ),
        ( $depth >=2 ? 'sub-sub-menu-item' : '' ),
        ( $depth % 2 ? 'menu-item-odd' : 'menu-item-even' ),
        'menu-item-depth-' . $depth
        );
        $depth_class_names = esc_attr( implode( ' ', $depth_classes ) );

        // Passed classes.
        $classes = empty( $item->classes ) ? array() : (array) $item->classes;


        // Add position class
        if( !empty( $easyel_mega_menu_position ) ){
            $classes[] = $easyel_mega_menu_position;
        }

        // If Enable MegaMenu
        $elementor_template_id = get_post_meta($item->ID, 'easyel__menu_item_elementor_template', true);
        if($elementor_template_id ){
            $classes[] = 'menu-item-has-children easyel_mega_menu';
        }

        $class_names = esc_attr( implode( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item ) ) );

        // Build HTML.
        $output .= $indent . '<li id="nav-menu-item-'. $item->ID . '" class="' . $depth_class_names . ' ' . $class_names . '">';

        // Link attributes.
        $attributes  = ! empty( $item->attr_title ) ? ' title="'  . esc_attr( $item->attr_title ) .'"' : '';
        $attributes .= ! empty( $item->target )     ? ' target="' . esc_attr( $item->target     ) .'"' : '';
        $attributes .= ! empty( $item->xfn )        ? ' rel="'    . esc_attr( $item->xfn        ) .'"' : '';
        $attributes .= ! empty( $item->url )        ? ' href="'   . esc_attr( $item->url        ) .'"' : '';
        $attributes .= ' class="menu-link ' . ( $depth > 0 ? 'sub-menu-link' : 'main-menu-link' ) . '"';


        $dropdown_icon = '';

        if( !empty( $item->classes ) && 
            is_array( $item->classes ) && 
            in_array( 'menu-item-has-children', $item->classes ) ){
            if($depth > 0 ){
                $dropdown_icon = '<span class="submenu-parent-icon">'. $args->submenu_parent_icon .'</span>';
            }else{
                $dropdown_icon = '<span class="submenu-parent-icon">'. $args->submenu_parent_icon .'</span>';
            }

        }

        $vertical_icon = '';

        if(isset($args->menu_layout) && $args->menu_layout == 'vertical'){
            if( !empty( $item->classes ) && 
                is_array( $item->classes ) && 
                in_array( 'current-menu-item', $item->classes ) ){
                $vertical_icon = "<span class='vertical_menu_active_icon'>{$args->vertical_menu_active_icon}</span>";
            }
        }

        $icons = substr( $item->ficon,0,3);
        $icons = str_replace($icons, $icons." ", $item->ficon);

        // Custom Data
        $icon = $builder_content = '';
        $item_settings = get_post_meta( $item->ID, 'easyel_mega_menu_settings', true );

        if( isset( $item->ficon ) && !empty( $item->ficon ) ){
            $icon_style = '';
            if( !empty( $item->ficoncolor ) ){
                $icon_style .= 'color:#'.$item->ficoncolor.';';
            }
            $icon = '<span class="icon-before"><i class="'.$icons.'" style="'.$icon_style.'"></i></span>';
        }


        
        
        if($elementor_template_id){
            $builder_content = $this->getItembuilder_content( $elementor_template_id );
            $dropdown_icon = '<span class="submenu-parent-icon">' . $args->submenu_parent_icon . '</span>';
        }

        $menu_description = '';
        if(!empty($item->description)){
            $menu_description = '<span class="eel-menu-desc">' . $item->description . '</span>';
        }

        // Build HTML output and pass through the proper filter.

        //$pointer_hover_effect = '<span class="pointer-'.$args->pointer_hover_effect.'"></span>';
        $vertical_menu_custom_icon = isset( $args->menu_arrow_vertical_custom ) ? $args->menu_arrow_vertical_custom : '';

        
        // menu icons & badges
        $badge_styles = '';
        $icon_styles = '';
        $easyel_mega_menu_item_settings = get_post_meta( $item->ID, 'easyel_mega_menu_settings', true );


        if (isset($easyel_mega_menu_item_settings['css'])) {

            $easyel_mega_menu_item_css = $easyel_mega_menu_item_settings['css'];
        
            $base_css = array(
                'color' => isset($easyel_mega_menu_item_css['badge_color']) ? $easyel_mega_menu_item_css['badge_color'] : '',
                'background-color' => isset($easyel_mega_menu_item_css['badge_bg_color']) ? $easyel_mega_menu_item_css['badge_bg_color'] : '',
                'font-size' => isset($easyel_mega_menu_item_css['badge_font_size']) ? $easyel_mega_menu_item_css['badge_font_size'] : '',
                'padding-left' => isset($easyel_mega_menu_item_css['badge_padding_left']) ? $easyel_mega_menu_item_css['badge_padding_left'] : '',
                'padding-right' => isset($easyel_mega_menu_item_css['badge_padding_right']) ? $easyel_mega_menu_item_css['badge_padding_right'] : '',
                'padding-top' => isset($easyel_mega_menu_item_css['badge_padding_top']) ? $easyel_mega_menu_item_css['badge_padding_top'] : '',
                'padding-bottom' => isset($easyel_mega_menu_item_css['badge_padding_bottom']) ? $easyel_mega_menu_item_css['badge_padding_bottom'] : '',
                'left' => isset($easyel_mega_menu_item_css['badge_position_left']) ? $easyel_mega_menu_item_css['badge_position_left'] : '',
                'top' => isset($easyel_mega_menu_item_css['badge_position_top']) ? $easyel_mega_menu_item_css['badge_position_top'] : '',
            );
            
            $icon_css = array(
                'color' => isset($easyel_mega_menu_item_css['icon_color']) ? $easyel_mega_menu_item_css['icon_color'] : '',
                'font-size' => isset($easyel_mega_menu_item_css['icon_font_size']) ? $easyel_mega_menu_item_css['icon_font_size'] : '',
                'margin-left' => isset($easyel_mega_menu_item_css['icon_margin_left']) ? $easyel_mega_menu_item_css['icon_margin_left'] : '',
                'margin-right' => isset($easyel_mega_menu_item_css['icon_margin_right']) ? $easyel_mega_menu_item_css['icon_margin_right'] : '',
                'margin-top' => isset($easyel_mega_menu_item_css['icon_margin_top']) ? $easyel_mega_menu_item_css['icon_margin_top'] : '',
                'margin-bottom' => isset($easyel_mega_menu_item_css['icon_margin_bottom']) ? $easyel_mega_menu_item_css['icon_margin_bottom'] : '',
            );
            
        }
        
        
        // Convert arrays to inline styles
        $badge_styles = isset($base_css) ? $this->easyel_mega_menu_convert_css($base_css) : '';
        $icon_styles = isset($icon_css) ? $this->easyel_mega_menu_convert_css($icon_css) : '';
        
        // Badge HTML
        $menu_item_badge = '';
        if (isset($easyel_mega_menu_item_settings['content']['badge']) && !empty($easyel_mega_menu_item_settings['content']['badge'])) {
            $menu_item_badge = '<span class="eel-menu-badge" style="' . $badge_styles . '">' . $easyel_mega_menu_item_settings['content']['badge'] . '</span>';
        }
        
        // Icon HTML
        $menu_item_icon = '';
        if (isset($easyel_mega_menu_item_settings['content']['menu_icon']) && !empty($easyel_mega_menu_item_settings['content']['menu_icon'])) {
            $menu_item_icon = '<i class="menu-icon ' . $easyel_mega_menu_item_settings['content']['menu_icon'] . '" style="' . $icon_styles . '"></i>';
        }


        $extras = array(
            'dropdown_icon' => $dropdown_icon, 
            'vertical_icon' => $vertical_icon, 
            'menu_description'=> $menu_description,
            'builder_content'=> $builder_content,
            'styles_builder_content' => $styles,
            'classes_builder_content' => '',
        );
        
        $dropdown_icon = $extras['dropdown_icon'];
        $vertical_active_icon = $extras['vertical_icon'];
        $menu_description = $extras['menu_description'];
        $builder_content = !empty($extras['builder_content']) ? $extras['builder_content'] : '';
        $styles_builder_content = $extras['styles_builder_content'];
        $classes_builder_content = $extras['classes_builder_content'];
        $vertical_menu_custom_icon = isset( $args->menu_arrow_vertical_custom ) ? $args->menu_arrow_vertical_custom : '';

        
        $item_output = sprintf( '%1$s<a%2$s>%3$s%4$s%5$s%6$s</a>',
        $args->before,
        $attributes,
        $args->link_before,        
        apply_filters( 'the_title', $menu_item_badge .'<div class="eel-menu-text"><div class="eel-menu-text-inner">'.$vertical_menu_custom_icon.$menu_item_icon.'<span>'.$item->title . '</span> '. $menu_description .' </div>' . $dropdown_icon.$vertical_active_icon.'</div>', $item->ID ),
        $args->link_after,
        $args->after
        );

        // Append builder_content if not empty
        if (!empty($builder_content)) {
            $item_output .= sprintf(
                '<ul class="eel-mega-menu-content-part sub-menu submenu %1$s" style="%2$s">%3$s</ul>',
                $classes_builder_content, // Ensure this variable is accessible
                $styles_builder_content,                  // Ensure this variable is accessible
                $builder_content
            );
        }

        $item_output = apply_filters( 'easyel_mega_menu_walker_output', $item_output, $item, $args, $attributes, $extras );
        $output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
    }
}