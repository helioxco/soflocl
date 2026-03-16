<div class="easy__feature__box__wrapper easy__feature__box <?php echo esc_attr($style.' '.$settings['content_position'])?>"> 
    <?php do_action( 'easy_elements_before_hover_image_box', $settings ); ?>
    <div class="easy__feature__image_area">
        <img src="<?php echo esc_url($feature_image); ?>" alt="Feature Image" class="easy__feature__image">
        <div class="feature_gradient_overly"></div>
        <?php if($settings['content_position'] == 'inside_image') : ?>
            <div class="easy__feature__meta <?php echo esc_attr($content_show)?>">
                <<?php echo esc_attr($title_tag); ?> class="easy__feature__meta__title"><?php echo esc_html($title); ?></<?php echo esc_attr($title_tag); ?>>
                <?php if($description) : ?>
                <div class="easy__feature__meta__description">
                    <?php echo esc_html($description); ?>
                </div>
                <?php endif; ?>
                <?php if ( $has_link && (! empty( $readmore) || !empty( $settings['easy_readmore_icon']['value'] ) )) : ?>
                    <a href="<?php echo $link_url; ?>" <?php echo $target . $nofollow; ?> class="easy__feature__meta__readmore">
                        <?php if ( ! empty( $readmore ) ) { ?>
                            <?php echo esc_html($readmore); ?>
                    <?php } if ( ! empty( $settings['easy_readmore_icon']['value'] ) ) {
                            echo '<span class="easy__feature__meta__readmore__icon">';
                                \Elementor\Icons_Manager::render_icon( $settings['easy_readmore_icon'], [ 'aria-hidden' => 'true' ] );
                            echo '</span>';
                        }?>
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <!-- View Icon  -->
        <?php if ( $has_link && (!empty($settings['view_text']) || ! empty( $settings['view_icon']['value'] ) ) ) : ?>
            <a href="<?php echo $link_url; ?>" <?php echo $target . $nofollow; ?> class="easy_view_icon_area <?php echo esc_attr( $settings['view_icon_only_hover'])?>">
                <?php if ( $settings['view_option'] == 'text' && ! empty( $settings['view_text'] ) ) { ?>
                    <span class="easy_view_text"><?php echo esc_html($settings['view_text'] )?></span>
            <?php } if (  $settings['view_option'] == 'icon' && ! empty( $settings['view_icon']['value'] ) ) {
                    echo '<span class="easy_feature_view_icon">';
                        \Elementor\Icons_Manager::render_icon( $settings['view_icon'], [ 'aria-hidden' => 'true' ] );
                    echo '</span>';
                }?>
            </a>
        <?php endif; ?>
    </div>
    <?php if($settings['content_position'] == 'outside_image') : ?>
        <div class="easy__feature__meta">
            <<?php echo esc_attr($title_tag); ?> class="easy__feature__meta__title"><?php echo esc_html($title); ?></<?php echo esc_attr($title_tag); ?>>
            <?php if($description) : ?>
            <div class="easy__feature__meta__description">
                <?php echo esc_html($description); ?>
            </div>
            <?php endif; ?>
            <?php if ( $has_link && (! empty( $readmore) || ! empty( $settings['easy_readmore_icon']['value'] ) )) : ?>
                <a href="<?php echo $link_url; ?>" <?php echo $target . $nofollow; ?> class="easy__feature__meta__readmore">
                    <?php if ( ! empty( $readmore ) ) { ?>
                        <?php echo esc_html($readmore); ?>
                <?php } if ( ! empty( $settings['easy_readmore_icon']['value'] ) ) {
                        echo '<span class="easy__feature__meta__readmore__icon">';
                            \Elementor\Icons_Manager::render_icon( $settings['easy_readmore_icon'], [ 'aria-hidden' => 'true' ] );
                        echo '</span>';
                    }?>
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    <?php
        do_action( 'easy_elements_after_hover_image_box', $settings );
    ?>
</div>        
