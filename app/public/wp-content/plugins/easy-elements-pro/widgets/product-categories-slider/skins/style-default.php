<div class="swiper-slide">
    <div class="easyel-category-item">
        <?php if ( $settings['title_position'] === 'side' ) : ?>
            <div class="easyel-side-wrapper">
                <?php if ( $settings['show_image'] === 'yes' ): ?>
                    <div class="easyel-cat-image easyel-image-<?php echo esc_attr($cat_image_hover_effect)?>">
                        <?php if ( $settings['easyel_enable_image_link'] === 'yes' ): ?>
                            <a href="<?php echo esc_url($link); ?>" <?php echo $open_new_tab; ?>>
                                <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($term->name); ?>">
                            </a>
                        <?php else: ?>
                            <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($term->name); ?>"/>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <div class="easyel-cat-content">
                    <<?php echo esc_attr( $tag ); ?> class="easyel-title">
                        <a href="<?php echo esc_url($link); ?>" <?php echo $open_new_tab; ?>>
                            <?php echo esc_html($term->name); ?>
                        </a>
                    </<?php echo esc_attr( $tag ); ?>>
                    <?php if ( $settings['show_description'] === 'yes' && !empty($term->description) ): ?>
                        <p class="easyel-desc"><?php echo esc_html($term->description); ?></p>
                    <?php endif; ?>
                    <?php if ( $settings['show_product_count'] === 'yes' ): ?>
                        <span class="easyel-product-count">
                            <?php echo sprintf( '%d %s',  $term->count, $term->count > 1 ? $product_count_text . 's' : $product_count_text);?>
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="easyel-cat-content">
                <?php if ( $settings['title_position'] === 'above' ): ?>
                    <<?php echo esc_attr( $tag ); ?> class="easyel-title">
                        <a href="<?php echo esc_url($link); ?>" <?php echo $open_new_tab; ?>>
                            <?php echo esc_html($term->name); ?>
                        </a>
                    </<?php echo esc_attr( $tag ); ?>>
                <?php endif; ?>

                <?php if ( $settings['show_image'] === 'yes' ): ?>
                    <div class="easyel-cat-image">
                        <?php if ( $settings['easyel_enable_image_link'] === 'yes' ): ?>
                            <a href="<?php echo esc_url($link); ?>" <?php echo $open_new_tab; ?>>
                                <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($term->name); ?>">
                            </a>
                        <?php else: ?>
                            <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($term->name); ?>"/>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if ( $settings['title_position'] === 'below' ): ?>
                    <<?php echo esc_attr( $tag ); ?> class="easyel-title">
                        <a href="<?php echo esc_url($link); ?>" <?php echo $open_new_tab; ?>>
                            <?php echo esc_html($term->name); ?>
                        </a>
                    </<?php echo esc_attr( $tag ); ?>>
                <?php endif; ?>

                <?php if ( $settings['show_description'] === 'yes' && !empty($term->description) ): ?>
                    <p class="easyel-desc"><?php echo esc_html($term->description); ?></p>
                <?php endif; ?>

                <?php if ( $settings['show_product_count'] === 'yes' ): ?>
                    <span class="easyel-product-count">
                        <?php echo sprintf( '%d %s',  $term->count, $term->count > 1 ? $product_count_text . 's' : $product_count_text); ?>
                    </span>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>