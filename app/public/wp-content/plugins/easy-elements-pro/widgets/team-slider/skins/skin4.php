<div class="ee--team-img"> 
    <?php if ( $image_data ) : ?>
        <?php if ( $link ) : ?>
            <a href="<?php echo esc_url( $link ); ?>"<?php echo $target . $nofollow; ?>>
        <?php endif; ?> 
        <div class="eel-team-img-area">
            <div class="eel-team-img-box">
                <img class="eel-team-img"
                src="<?php echo esc_url( $image_data[0] ); ?>"
                width="<?php echo esc_attr( $image_data[1] ); ?>"
                height="<?php echo esc_attr( $image_data[2] ); ?>"
                alt="<?php echo esc_attr( $alt ); ?>"
                title="<?php echo esc_attr( $title ); ?>"
                loading="lazy"
                decoding="async" fetchpriority="<?php echo esc_attr( $fetchpriority ); ?>">
                <div class="eel-image-below-bg"></div>
                <div class="eel-image-overlay"></div> 
                <div class="eel-image-content <?php echo $item['description'] ? 'has-description' : ''; ?>">

                    <?php if ( $description ) : ?>
                        <div class="eel-description">
                            <?php echo wp_kses_post( $description ); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php if($settings['team_content_part_position'] == 'top'):?>
                <div class="eel-name-deg-wrap">
                    <?php if ( ! empty( $item['_name'] ) ) : ?>
                        <<?php echo esc_attr( $title_tag ); ?> class="eel-name">
                            <?php if ( $link ) : ?>
                                <a href="<?php echo esc_url( $link ); ?>"<?php echo $target . $nofollow; ?>>
                            <?php endif; ?> 
                            <?php echo esc_html( $item['_name'] ); ?>
                            <?php if ( $link ) : ?>
                                </a>
                            <?php endif; ?>
                        </<?php echo esc_attr( $title_tag ); ?>>
                    <?php endif; ?>
                
                    <?php if ( ! empty( $item['designation'] ) ) : ?>
                        <div class="eel-designation"><?php echo esc_html( $item['designation'] ); ?></div>
                    <?php endif; ?>
                    <?php if ( $settings['show_social_icon'] == 'yes' && $settings['social_icon_position'] == 'default') : 
                        if ( ! empty( $item['socials'] ) && is_array( $item['socials'] ) ) : ?>
                        <div class="eel-team-slider-social <?php echo esc_attr( $settings['social_icon_position'] )?>">
                            <?php foreach ( $item['socials'] as $social ) :
                                if ( empty( $social['icon']['value'] ) ) continue;
                                $icon = $social['icon'];
                                $url = $social['url']['url'] ?? '';
                                $target = ! empty( $social['url']['is_external'] ) ? ' target="_blank"' : '';
                                $nofollow = ! empty( $social['url']['nofollow'] ) ? ' rel="nofollow"' : '';
                            ?>
                                <a href="<?php echo esc_url( $url ); ?>"<?php echo $target . $nofollow; ?> class="eel-team-social-link">
                                    <?php \Elementor\Icons_Manager::render_icon( $icon, [ 'aria-hidden' => 'true' ] ); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                <?php endif; endif;?>  
                </div> 
            <?php endif; ?>  
        </div>
        <?php if ( $link ) : ?>
            </a>
        <?php endif; ?>
    <?php endif; ?>   
    <?php if($settings['team_content_part_position'] == 'bottom'):?>
        <div class="eel-name-deg-wrap">
            <div class="eel-author-content">
                <?php if ( ! empty( $item['_name'] ) ) : ?>
                    <<?php echo esc_attr( $title_tag ); ?> class="eel-name">
                        <?php if ( $link ) : ?>
                            <a href="<?php echo esc_url( $link ); ?>"<?php echo $target . $nofollow; ?>>
                        <?php endif; ?> 
                        <?php echo esc_html( $item['_name'] ); ?>
                        <?php if ( $link ) : ?>
                            </a>
                        <?php endif; ?>
                    </<?php echo esc_attr( $title_tag ); ?>>
                <?php endif; ?>
            
                <?php if ( ! empty( $item['designation'] ) ) : ?>
                    <div class="eel-designation"><?php echo esc_html( $item['designation'] ); ?></div>
                <?php endif; ?>
            </div>

            <?php if ( $settings['show_social_icon'] == 'yes' && $settings['social_icon_position'] == 'default') : 
            if ( ! empty( $item['socials'] ) && is_array( $item['socials'] ) ) : ?>
            <div class="eel-team-slider-social <?php echo esc_attr( $settings['social_icon_position'] )?>">
                <?php foreach ( $item['socials'] as $social ) :
                    if ( empty( $social['icon']['value'] ) ) continue;
                    $icon = $social['icon'];
                    $url = $social['url']['url'] ?? '';
                    $target = ! empty( $social['url']['is_external'] ) ? ' target="_blank"' : '';
                    $nofollow = ! empty( $social['url']['nofollow'] ) ? ' rel="nofollow"' : '';
                ?>
                    <a href="<?php echo esc_url( $url ); ?>"<?php echo $target . $nofollow; ?> class="eel-team-social-link">
                        <?php \Elementor\Icons_Manager::render_icon( $icon, [ 'aria-hidden' => 'true' ] ); ?>
                    </a>
                <?php endforeach; ?>
            </div>
            <?php endif; endif;?>  
        </div> 
        <?php endif; ?>       
        <?php 
        if ( $settings['show_social_icon'] == 'yes' && $settings['social_icon_position'] != 'default' ) : 
        if ( ! empty( $item['socials'] ) && is_array( $item['socials'] ) ) : ?>
        <div class="eel-team-slider-social <?php echo esc_attr( $settings['social_icon_position'] )?>">
            <?php foreach ( $item['socials'] as $social ) :
                if ( empty( $social['icon']['value'] ) ) continue;
                $icon = $social['icon'];
                $url = $social['url']['url'] ?? '';
                $target = ! empty( $social['url']['is_external'] ) ? ' target="_blank"' : '';
                $nofollow = ! empty( $social['url']['nofollow'] ) ? ' rel="nofollow"' : '';
            ?>
                <a href="<?php echo esc_url( $url ); ?>"<?php echo $target . $nofollow; ?> class="eel-team-social-link">
                    <?php \Elementor\Icons_Manager::render_icon( $icon, [ 'aria-hidden' => 'true' ] ); ?>
                </a>
            <?php endforeach; ?>
        </div>
     <?php endif; endif;?>  
</div>