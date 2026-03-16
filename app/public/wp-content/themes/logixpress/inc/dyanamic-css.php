<?php
/*
dynamic css file. please don't edit it. it's update automatically when settins changed
*/
add_action('wp_head', 'logixpress_custom_style', 160);
function logixpress_custom_style() {
    // Retrieve color settings with defaults
    $logo_width = get_theme_mod('logo_width', '');
    $sticky_logo_width = get_theme_mod('sticky_logo_width', '');
    ?>
    <style>
        <?php 
        if (!empty($logo_width)) : ?>
            .eel-site-logo.eel-site-logo-added {
                width: <?php echo esc_attr($logo_width); ?>px !important;
                height: auto !important;
            }
            <?php 
        endif; 
        if (!empty($sticky_logo_width)) : ?>
            .eel-site-logo.eel-site-logo-added.sticky {
                width: <?php echo esc_attr($sticky_logo_width); ?>px !important;
                height: auto !important;
            }
            <?php 
        endif; ?>
    </style>
    <?php
}
