<div class="eel-hero-slide <?php echo esc_attr($slider_style); ?>">
        <?php if ( $slide_link ) : ?>
            <a href="<?php echo esc_url( $slide_link ); ?>"<?php echo $slide_target . $slide_nofollow; ?> class="slide-link">
        <?php endif; ?>
        
        <div class="hero-slide-background">
            <?php if ( ! empty( $item['slide_image']['url'] ) ) : ?>
                <?php echo \Elementor\Group_Control_Image_Size::get_attachment_image_html( $item, 'slide_image' ); ?>
            <?php endif; ?>
            <?php if($slider_style == 'skin-3') : ?>
                <div class="swiper-gradient-edge-start"></div>
                <div class="swiper-overlay"></div>
            <?php endif; ?> 
        </div>
        
        <div class="hero-slide-content <?php echo esc_html($slider_style); ?>">
            <div class="hero-content-wrapper">
                <div class="hero-content-main">
                    <?php if ( ! empty( $item['sub__title'] ) ) : ?>
                            <div class="hero-slide-sub-title <?php echo esc_attr($settings['show_gradient_border'] == 'yes' ? 'easy_gradiant_border' : ''); ?>"><?php echo wp_kses_post( $item['sub__title'] ); ?></div>
                        <?php endif; ?>
                    <?php if ( ! empty( $item['_title'] ) ) :
                        $title_tag = isset( $settings['title_tag'] ) ? $settings['title_tag'] : 'h2'; ?>
                        <<?php echo esc_attr( $title_tag ); ?> class="hero-slide-title">
                            <?php echo wp_kses_post( $item['_title'] ); ?>
                        </<?php echo esc_attr( $title_tag ); ?>>
                    <?php endif; ?>
                    <div class="des-btn-wrap">      
                        <?php if ( ! empty( $item['_description'] ) ) : ?>
                            <div class="hero-slide-description"><?php echo wp_kses_post( $item['_description'] ); ?></div>
                        <?php endif; ?>

                        <?php if ( ! empty( $item['button_text'] ) && ! empty( $button_link ) ) : ?>
                            <?php if($slider_style == 'skin-3') { ?>
                                <div class="hero-slide-button">
                                    <a href="<?php echo esc_url($button_link); ?>" <?php echo $button_target; ?> class="hero-btn eel-btn-letter-effect-tw" data-text="<?php echo esc_attr($item['button_text']); ?>">
                                        <span>
                                            <?php echo esc_html( $item['button_text'] ); ?>
                                        </span>
                                    </a>
                                </div>
                            <?php } else { ?>
                            <div class="hero-slide-button">
                                <a href="<?php echo esc_url( $button_link ); ?>"<?php echo $button_target . $button_nofollow; ?> class="hero-btn">
                                    <?php echo esc_html( $item['button_text'] ); ?>
                                </a>
                            </div>
                        <?php } endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php if($settings['show_feature_switcher'] == 'yes') : ?>
                <div class="hero_feature" >
                    <?php foreach ( $settings['slider_features'] as $item ) : ?>
                            <div class="hero_feature_title">
                                <?php if ( ! empty( $item['feature_text'] ) ) : ?>
                                    <?php echo esc_html( $item['feature_text'] ); ?>
                                <?php endif; ?>
                            </div>
                    <?php endforeach; ?>
                </div>
        <?php endif; ?>

        <?php if ( $slide_link ) : ?>
            </a>
        <?php endif; ?>
    </div>