<div class="eel-pricing-list <?php echo $is_featured ? 'featured ' . esc_attr($settings['ribbon_style']) : ''; ?> eel--<?php echo esc_attr($skin_style); ?>">
	<?php 
	if( !empty( $settings['title'] )) : ?>
		<h3 class="eel-price-title"><?php echo esc_html($settings['title']); ?></h3>		
		<?php 
	endif; ?>
	
	<ul class="eel-features">
		<?php foreach ( $settings['features_2_list'] as $feature ) : ?>
			<li>
				<?php 
				if( !empty( $feature['fea_2_text'] )) : ?>
					<span class="lebel"><?php echo esc_html( $feature['fea_2_text'] ); ?></span>
					<?php 
				endif;
				if( !empty( $feature['fea_2_pricing'] )) : ?>			
					<span class="price"><?php echo esc_html( $feature['fea_2_pricing'] ); ?></span>
					<?php 
				endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>			
	
	<?php if ( $show_button ) $render_button(); ?>
</div>