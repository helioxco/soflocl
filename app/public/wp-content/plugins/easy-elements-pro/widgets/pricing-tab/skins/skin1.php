<!-- Tab Title  -->
<div class="eel-pricing-tab-title <?php echo esc_attr($settings['tab_switcher_style'] )?>">
    <!-- Tab Switcher -->
    <?php if($settings['tab_switcher_style'] == 'tab_switcher'):?>
        <div class="eel-tab-pricing-switcher">
            <span class="eel-switcher-text"><?php echo esc_html($tabs[0]['tab_title']); ?></span>
            <label class="switch">
                <input type="checkbox" class="eelPriceSwitch">
                <span class="slider round"></span>
            </label>
            <span class="eel-switcher-text"><?php echo esc_html($tabs[1]['tab_title']); ?></span>
        </div>
    <?php else:?>
    <!-- Tab Button -->
        <div class="eel-tab-button">
            <?php 
                $i = 0;
                foreach ($tabs as $key => $tab) { $i++?>
                    <button type="button" class="<?php echo $i == 1 ? 'active ':'' ?> eel-tab-btn" data-tab="<?php echo esc_attr($tab['tab_panel_id']); ?>"><?php echo $tab['tab_title']; ?></button>
                <?php }
            ?>
        </div>
    <?php endif;?>
</div>
<!-- Tab Content  -->
<?php 
    $i = 0; 
    foreach ($tabs as $key => $tab):
    $i++;
    $tab_panel_id = $tab['tab_panel_id'];
?>
<div class="eel-tab-content <?php echo $i == 1 ? 'eel-open ':'' ?>" id="<?php echo esc_attr($tab_panel_id);?>">
    <div class="eel-pricing-tab-row">
    <?php 
        foreach ($plans as $key => $plan):
            $tab_id        = $plan['panel_id'];
            $is_active     = $plan['is_active'] === 'yes' ? 'active ' : '' ;
            $is_featured   = $plan['is_featured'] === 'yes' ? 'featured ' : '' ;
            $currency      = $plan['price_currency'];
            $currency_pos  = $plan['currency_placement'];
            $period        = $plan['price_period'];
            $separator     = $plan['period_separator'];
            $show_button   = $plan['show_button'];

            $render_button = function() use ( $settings, $plan, $show_button ) {
                if ($show_button !== 'yes') return;
                $full_width_class = ( !empty($settings['button_full_width']) && $settings['button_full_width'] === 'yes' ) ? 'eel--full-btn' : '';
                $is_external = !empty($plan['button_link']['is_external']) && $plan['button_link']['is_external'] ? ' target="_blank"' : '';
                $nofollow = !empty($plan['button_link']['nofollow']) && $plan['button_link']['nofollow'] ? ' rel="nofollow"' : '';
                ?>
                <div class="eel-btn-part">
                    <a href="<?php echo esc_url($plan['button_link']['url']); ?>" <?php echo $is_external . $nofollow; ?> class="eel-button <?php echo esc_attr($full_width_class); ?>">
                        <?php if ( $settings['button_icon_position'] === 'before' && !empty($plan['button_icon']['value']) ) : ?>
                            <span class="eel-icon eel-icon-before elementor-icon">
                                <?php \Elementor\Icons_Manager::render_icon( $plan['button_icon'], [ 'aria-hidden' => 'true' ] ); ?>
                            </span>
                        <?php endif; ?>

                        <?php echo esc_html( $plan['button_text'] ); ?>

                        <?php if ( $settings['button_icon_position'] === 'after' && !empty($plan['button_icon']['value']) ) : ?>
                            <span class="eel-icon eel-icon-after elementor-icon">
                                <?php \Elementor\Icons_Manager::render_icon( $plan['button_icon'], [ 'aria-hidden' => 'true' ] ); ?>
                            </span>
                        <?php endif; ?>
                    </a>

                    <?php if ( !empty($plan['button_subtext']) ) : ?>
                        <div class="eel-button-subtext"><?php echo esc_html($plan['button_subtext']); ?></div>
                    <?php endif; ?>
                </div>
                <?php
            };

            if($tab_id == $tab_panel_id):            
        ?>
        <div class="eel-pricing-tab <?php echo esc_attr($is_active)?>">
            <?php if ($is_featured): ?>
                <div class="eel-<?php echo esc_attr($is_featured.' '.$settings['ribbon_style'])?>">
                    <div class="eel-ribbon eel-<?php echo esc_attr($settings['ribbon_alignment']); ?>">
                        <?php echo esc_html($plan['featured_tag_text']); ?>
                    </div>
                </div>
            <?php endif; ?>
            <h3 class="eel-price-title"><?php echo wp_kses_post($plan['title']); ?></h3>
            <div class="eel-subtitle-price"> <?php echo wp_kses_post($plan['description']); ?> </div>

            <div class="eel-price">
                <?php if ( $plan['on_sale'] === 'yes' ) : ?>
                    <?php
                        $regular_price = $plan['regular_price'];
                        $sale_price    = $plan['sale_price'];
                    ?>
                    <span class="eel-old-price">
                        <?php if ( $currency_pos === 'left' ) : ?>
                            <span class="eel-currency"><?php echo esc_html( $currency ); ?></span><?php echo esc_html( $regular_price ); ?>
                        <?php else : ?>
                            <?php echo esc_html( $regular_price ); ?><span class="eel-currency"><?php echo esc_html( $currency ); ?></span>
                        <?php endif; ?>
                    </span>

                    <span class="eel-sale-price">
                        <?php if ( $currency_pos === 'left' ) : ?>
                            <span class="eel-currency"><?php echo esc_html( $currency ); ?></span><?php echo esc_html( $sale_price ); ?>
                        <?php else : ?>
                            <?php echo esc_html( $sale_price ); ?><span class="eel-currency"><?php echo esc_html( $currency ); ?></span>
                        <?php endif; ?>
                    </span>
                <?php else : ?>
                    <span class="eel-amount">
                        <?php if ( $currency_pos === 'left' ) : ?>
                            <span class="eel-currency"><?php echo esc_html( $currency ); ?></span><?php echo esc_html( $plan['price'] ); ?>
                        <?php else : ?>
                            <?php echo esc_html( $plan['price'] ); ?><span class="eel-currency"><?php echo esc_html( $currency ); ?></span>
                        <?php endif; ?>
                    </span>
                <?php endif; ?>
                <span class="eel-period"><?php echo esc_html( $separator . $period ); ?></span>
            </div>
            <?php 
                if ( $settings['button_position'] === 'in_features' ) {
                    $render_button();
                }
            ?>
            <?php if (!empty($plan['features_list'])) :?>
                <ul class="eel-features">
                    <?php foreach ( $plan['features_list'] as $feature ) :
                        $icon_style_class = $settings['feature_icon_style']; 
                        ?>
                        <li class="<?php echo esc_attr( $icon_style_class ); ?>">
                            <?php
                            $icon_style_class = 'icon-only';
                            if ( !empty( $settings['feature_icon_style'] ) ) {
                                $icon_style_class = $settings['feature_icon_style'];
                            }

                            if ( !empty( $feature['feature_icon']['value'] ) ) {
                                \Elementor\Icons_Manager::render_icon( $feature['feature_icon'], [
                                    'aria-hidden' => 'true',
                                    'class' => 'feature-icon ' . esc_attr( $icon_style_class ),
                                ] );
                            } else {
                                echo '<i class="unicon-checkmark feature-icon ' . esc_attr( $icon_style_class ) . '" aria-hidden="true"></i>';
                            }
                            ?>
                            <?php echo esc_html( $feature['feature_text'] ); ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif;?>
            <?php
                if ( $settings['button_position'] === 'after_features' ) {
                    $render_button();
                }
            ?>

        </div>
        <?php endif; endforeach;?>
    </div>
</div>
<?php endforeach;?>
