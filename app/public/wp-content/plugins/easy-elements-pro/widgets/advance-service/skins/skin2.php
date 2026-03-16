<?php
$items = $settings['adv_srv_repeat_items'] ?? [];
if ( empty( $items ) ) return;
?>
<?php
    $items = $settings['adv_srv_repeat_items'] ?? [];
    if (empty($items)) return;
?>

<div class="eel-adv-srv-<?php echo esc_attr($skin); ?>">
    <!-- LEFT IMAGES -->
    <div class="eel-adv-srv-image">
        <?php foreach($items as $index => $item):
            $img = !empty($item['adv_srv_repeat_img']['id'])
                ? wp_get_attachment_image_url($item['adv_srv_repeat_img']['id'], 'full')
                : ($item['adv_srv_repeat_img']['url'] ?? '');
            $img_alt = !empty($item['adv_srv_repeat_img']['alt']) ? $item['adv_srv_repeat_img']['alt'] : '';
            if (!$img) continue;
        ?>
            <img src="<?php echo esc_url($img); ?>" 
            data-index="<?php echo esc_attr($index); ?>" 
            class="eel-adv-srv-img <?php echo $index === 0 ? 'active' : ''; ?>" 
            alt="<?php echo esc_attr($img_alt); ?>">
        <?php endforeach; ?>
    </div>

    <!-- RIGHT CONTENT -->
    <div class="eel-adv-srv-content">
        <?php foreach( $items as $index => $item ):
            $link = !empty($item['adv_srv_repeat_link']['url']) ? $item['adv_srv_repeat_link']['url'] : ''; ?>
            <div class="eel-adv-srv-info eel-adv-srv-ecs <?php echo $index === 0 ? 'active' : ''; ?>" data-index="<?php echo esc_attr($index); ?>">
                <?php
                if (!empty($item['adv_srv_repeat_title'])): ?>
                    <<?php echo esc_attr($title_tag); ?> class="eel-adv-srv-title"><a class="eel-adv-srv-title" href="<?php echo esc_url( $link ); ?>"><?php echo wp_kses_post($item['adv_srv_repeat_title']); ?></a></<?php echo esc_attr($title_tag); ?>>
                    <?php 
                endif;
                if (!empty($item['adv_srv_repeat_desc'])): ?>
                    <p class="eel-adv-srv-des"><?php echo wp_kses_post($item['adv_srv_repeat_desc']); ?></p>
                    <?php 
                endif;
                if (!empty($item['adv_srv_repeat_year'])): ?>
                    <p class="eel-adv-srv-year"><?php echo wp_kses_post($item['adv_srv_repeat_year']); ?></p>
                <?php endif; ?>
                
                <a class="eel-adv-srv-button" href="<?php echo esc_url( $link ); ?>">
                    <?php 
                    if ( ! empty( $item['adv_srv_repeat_icon']['value'] ) ) {
                        \Elementor\Icons_Manager::render_icon(
                            $item['adv_srv_repeat_icon'],
                            [
                                'aria-hidden' => 'true',
                                'class'       => 'eel-adv-srv-icon',
                            ]
                        );
                    } else{
                        echo '<i class="unicon-arrow-up-right"></i>';
                    } ?>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>
