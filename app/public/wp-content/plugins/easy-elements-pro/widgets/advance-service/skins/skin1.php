<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>       

<div class="eel-adv-srv-<?php echo esc_attr($skin); ?> eel-adv-srv-ecs">
    <?php if ( !empty( $settings['service_icon']['value'] ) ) : ?>
        <div class="eel-adv-srv-icon">    
            <?php \Elementor\Icons_Manager::render_icon( $settings['service_icon'], ['aria-hidden' => 'true'] ); ?>        
        </div>
    <?php endif; ?>  
    <div class="eel-adv-srv-mid">
        <?php
        if ( ! empty( $settings['service_image']['url'] ) ) : ?>
            <div class="eel-adv-srv-image">
                <?php 
                if ( ! empty( $settings['service_image']['id'] ) ) : ?>
                    <?php 
                    echo wp_get_attachment_image(
                        $settings['service_image']['id'],
                        'full',
                        false,
                        array(
                            'class' => 'eel-adv-srv-img', // FIXED class name
                            'alt'   => esc_attr( $title ),
                        )
                    );
                else : ?>
                    <img 
                        src="<?php echo esc_url( $settings['service_image']['url'] ); ?>" 
                        alt="<?php echo esc_attr( $title ); ?>" 
                        class="eel-adv-srv-img" />        
                <?php endif; ?>
            </div>
            <?php
        endif; ?>

        <<?php echo esc_attr($title_tag); ?> class="eel-adv-srv-title">
            <a class="eel-adv-srv-title" href="<?php echo esc_url( $link ); ?>">
                <?php echo wp_kses_post($title); ?>
            </a>
        </<?php echo esc_attr($title_tag); ?>>
    </div>
    <div class="eel-adv-srv-text">
        <div class="eel-adv-srv-des">
            <?php echo wp_kses_post($desc); ?>
        </div>
        <?php if ( ! empty( $settings['button_icon']['value'] ) ) : ?>
                <a class="eel-adv-srv-button"
                href="<?php echo esc_url( $link ); ?>"
                <?php echo $is_external ? 'target="_blank"' : ''; ?>
                <?php echo $nofollow ? 'rel="nofollow"' : ''; ?>>
                    <?php 
                        // Render Elementor Icon properly
                        \Elementor\Icons_Manager::render_icon(
                            $settings['button_icon'],
                            [ 'aria-hidden' => 'true', 'class' => 'btn-icon' ]
                        );
                    ?>            
                </a>
            <?php 
        else: ?>
            <a class="eel-adv-srv-button" href="<?php echo esc_url( $link ); ?>"><i class="unicon-arrow-up-right"></i></a>
        <?php endif; ?>
    </div>   
</div>   
