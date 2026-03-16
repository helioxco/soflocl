<div class="eel--image-img <?php echo esc_attr( $img_hover_effect ); ?>">
    <?php
    $image_id   = $item['image']['id'] ?? '';
    $image_data = $image_id
        ? wp_get_attachment_image_src( $image_id, 'full' )
        : [ \Elementor\Utils::get_placeholder_image_src(), '', '' ];
    
    $image_url  = $image_data[0] ?? \Elementor\Utils::get_placeholder_image_src();
    $alt        = $image_id ? get_post_meta( $image_id, '_wp_attachment_image_alt', true ) : '';
    $title      = $image_id ? get_the_title( $image_id ) : '';

    $link_attributes = [];
    
    if ( $popup_enabled ) {
        $final_link = $image_url;
        $link_attributes[] = 'class="eel-popup-link-carousel"';
        $link_attributes[] = 'data-index="' . esc_attr($index ?? 0) . '"';
    } else {
       
        $final_link = ! empty( $link ) ? $link : ''; 
        $link_attributes[] = 'class="eel-custom-link"';
        if ( ! empty( $item['link']['is_external'] ) ) $link_attributes[] = 'target="_blank"';
        if ( ! empty( $item['link']['nofollow'] ) ) $link_attributes[] = 'rel="nofollow"';
    }
    ?>
    
    <?php if ( ! empty( $final_link ) ) : ?>
        <a href="<?php echo esc_url($final_link); ?>" 
           <?php echo implode( ' ', $link_attributes ); ?> 
           data-elementor-open-lightbox="no">
    <?php endif; ?>
        <img class="e-e-grid-img"
        src="<?php echo esc_url($image_url); ?>"
        width="<?php echo esc_attr($image_data[1] ?? ''); ?>"
        height="<?php echo esc_attr($image_data[2] ?? ''); ?>"
        alt="<?php echo esc_attr($alt); ?>"
        title="<?php echo esc_attr($title); ?>"
        loading="lazy"
        decoding="async">

        <?php
            if ( $settings['hover_style'] === 'text' && ! empty( $settings['hover_text'] ) ) {
                echo '<div class="eel-hover-content eel-hover-text">';
                echo '<span>' . esc_html( $settings['hover_text'] ) . '</span>';
                echo '</div>';
            } elseif ( $settings['hover_style'] === 'icon' && ! empty( $settings['hover_icon']['value'] ) ) {
                echo '<div class="eel-hover-content eel-hover-icon">';
                \Elementor\Icons_Manager::render_icon( $settings['hover_icon'], [ 'aria-hidden' => 'true' ] );
                echo '</div>';
            }
        ?>

    <?php if ( ! empty( $final_link ) ) : ?>
        </a>
    <?php endif; ?>

    <?php
    if (!empty($item['show_content']) && $item['show_content'] === 'yes'): ?>
        <div class="easy_slider__meta">
            <?php $title_tag = $item['easy_title_tag'] ?? 'h3'; ?>
            <<?php echo esc_attr($title_tag); ?> class="easy_slider__meta__title">
                <?php echo esc_html($item['easy_image_ca_title'] ?? ''); ?>
            </<?php echo esc_attr($title_tag); ?>>
            
            <?php if ( ! empty( $link ) ) : ?>
                <a href="<?php echo esc_url($link); ?>" class="easy_slider__meta__button">
                    <?php echo esc_html($item['easy_image_ca_button_text'] ?? ''); ?>
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($settings['image_bottom_gradient']) && $settings['image_bottom_gradient'] === 'yes'): ?>
        <div class="image_bottom_gradient"></div>
    <?php endif; ?>
</div>