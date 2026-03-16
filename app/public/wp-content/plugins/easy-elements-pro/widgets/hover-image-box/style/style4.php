<div class="eel--image-img easy__feature__box__wrapper <?php echo esc_attr( $style ); ?>">
    <?php if ( $feature_image ) : ?>
        <img src="<?php echo esc_url($feature_image); ?>" alt="Feature Image" class="easy__feature__image">
    <?php endif; ?>

    <?php if ( $description || $has_link ) : ?>
        <div class="eel-image-content">
            <?php if ($description): ?>
                <div class="eel-image-description">
                    <?php echo esc_html($description); ?>
                </div>
            <?php endif; ?>

            <?php if ( $has_link ) : ?>
                <a href="<?php echo esc_url( $item_link ); ?>" class="eel-image-button eel-widget-button" data-hover="<?php echo esc_html( $readmore ); ?>">
                    <span><?php echo esc_html( $readmore ); ?></span>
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

    <div class="easy-image-meta-title <?php echo esc_attr( $style ); ?>">
        <<?php echo esc_attr( $title_tag ); ?> class="easy_slider__meta__title">
            <?php echo esc_html( $title ); ?>
        </<?php echo esc_attr( $title_tag ); ?>>
    </div>
</div>
