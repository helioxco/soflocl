<div class="swiper-slide">
    <div class="easyel-collection-item easyel-image-<?php echo esc_attr($cat_image_hover_effect)?>">
        <?php if ( $wrapper_link ) : ?>
            <a href="<?php echo esc_url( $item_data['link'] ); ?>" class="easyel-collection-wrapper-link">
        <?php endif; ?>
        <?php if(!empty($item_data['image'])): ?>
            <div class="easyel-collection-image">
                <img src="<?php echo esc_url($item_data['image']); ?>" alt="<?php echo esc_attr($item_data['title']); ?>">
                <div class="easyel-overly-bg"></div>
                <?php if(!empty($discount)): ?>
                    <span class="easyel-collection-discount"><?php echo esc_html($discount); ?></span>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <div class="easyel-collection-content">
            <?php if(!empty($item_data['title'])): ?>
                <<?php echo esc_attr( $title_tag ); ?> class="easyel-collection-title"><?php echo esc_html($item_data['title']); ?></<?php echo esc_attr( $title_tag ); ?>>
            <?php endif; ?>
            <?php if(!empty($desc_text)): ?>
                <p class="easyel-collection-desc"><?php echo esc_html($desc_text); ?></p>
            <?php endif; ?>   
            <?php if(!empty($button_text)): ?>
                <a href="<?php echo esc_url($item_data['link']); ?>" class="easyel-collection-btn">
                    <?php if ( $icon_position === 'before' ) echo $button_icon; ?>
                        <?php echo esc_html($button_text); ?>
                    <?php if ( $icon_position === 'after' ) echo $button_icon; ?>
                </a>
            <?php endif; ?>
        </div>
        <?php if ( $settings['easyel_enable_wrapper_link'] === 'yes' ): ?>
            <a href="<?php echo esc_url($item_data['link']); ?>" class="easyel-collection-wrapper-link"></a>
        <?php endif; ?>
        <?php if ( $wrapper_link ) : ?>
            </a>
        <?php endif; ?>
    </div>
</div>