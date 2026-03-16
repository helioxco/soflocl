<div class="eel--image-img <?php echo esc_attr( $slider_style ); ?>">
    <?php
    // Image setup with fallback
    $image_id   = $item['image']['id'] ?? '';
    $image_url  = $image_id ? wp_get_attachment_image_src( $image_id, 'full' ) : ($item['image']['url'] ?? \Elementor\Utils::get_placeholder_image_src());
    $image_data = $image_url ?: [];
    $alt        = $image_id ? get_post_meta( $image_id, '_wp_attachment_image_alt', true ) : '';
    $title      = $image_id ? get_the_title( $image_id ) : '';
    $description   = $item['easy_image_ca_description'] ?? '';
    $btn_text      = $item['easy_image_ca_button_text'] ?? '';
    $link          = $item['link']['url'] ?? '';
    $target        = ! empty( $item['link']['is_external'] ) ? ' target="_blank"' : '';
    $nofollow      = ! empty( $item['link']['nofollow'] ) ? ' rel="nofollow"' : '';
    $center_image  = $item['easy_image_center_image']['url'] ?? '';
    ?>

    <?php if ( $image_data ) : ?>
        <img class="e-e-grid-img"
             src="<?php echo esc_url( is_array($image_data) ? $image_data[0] : $image_data ); ?>"
             width="<?php echo esc_attr( is_array($image_data) ? $image_data[1] : '' ); ?>"
             height="<?php echo esc_attr( is_array($image_data) ? $image_data[2] : '' ); ?>"
             alt="<?php echo esc_attr( $alt ); ?>"
             title="<?php echo esc_attr( $title ); ?>"
             loading="lazy"
             decoding="async">
    <?php endif; ?>

    <?php if ( $description || $btn_text ) : ?>
        <div class="eel-image-content">
            <?php if ($description): ?>
                <div class="eel-image-description">
                    <?php echo esc_html($description); ?>
                </div>
            <?php endif; ?>

            <?php if ( $btn_text ) : ?>
                <a href="<?php echo esc_url( $link ); ?>" class="eel-image-button eel-widget-button" data-hover="<?php echo esc_html( $btn_text ); ?>">
                    <span><?php echo esc_html( $btn_text ); ?></span>
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if ( $center_image ) : ?>
        <div class="eel-image-center-item">
            <img src="<?php echo esc_url( $center_image ); ?>" alt="">
        </div>
    <?php endif; ?>

    <div class="eel-image-overlay"></div>
    <div class="eel-slider-overlay"></div>

    <?php if ( ! empty( $item['show_content'] ) && $item['show_content'] === 'yes' ) : ?>
        <div class="easy_slider__meta <?php echo esc_attr( $slider_style ); ?>">
            <?php
            $title_tag = ! empty( $item['easy_title_tag'] ) ? $item['easy_title_tag'] : 'h3';
            ?>
            <<?php echo esc_attr( $title_tag ); ?> class="easy_slider__meta__title">
                <?php echo esc_html( $item['easy_image_ca_title'] ?? '' ); ?>
            </<?php echo esc_attr( $title_tag ); ?>>
        </div>
    <?php endif; ?>
</div>
