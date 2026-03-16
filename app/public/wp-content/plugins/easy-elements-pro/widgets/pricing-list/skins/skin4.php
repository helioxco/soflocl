<div class="eel-pricing-list <?php echo $is_featured ? 'featured ' . esc_attr($settings['ribbon_style']) : ''; ?> eel--<?php echo esc_attr($skin_style); ?>">
	<?php if ($is_featured): ?>
		<div class="eel-ribbon eel-<?php echo esc_attr($settings['ribbon_alignment']); ?> eel-<?php echo esc_attr($settings['three_color_gradient']); ?> eel-<?php echo esc_attr($settings['gradient_position']); ?>">
			<?php echo esc_html($settings['featured_tag_text']); ?>
		</div>
	<?php endif; ?>

	<div class="eel-price-wrap">
		<h3 class="eel-price-title"><?php echo esc_html($settings['title']); ?></h3>
		<div class="eel-price">
			<?php if ( $settings['on_sale'] === 'yes' ) : ?>
				<?php
				$regular_price = $settings['regular_price'];
				$sale_price    = $settings['sale_price'];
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
						<span class="eel-currency"><?php echo esc_html( $currency ); ?></span><?php echo esc_html( $settings['price'] ); ?>
					<?php else : ?>
						<?php echo esc_html( $settings['price'] ); ?><span class="eel-currency"><?php echo esc_html( $currency ); ?></span>
					<?php endif; ?>
				</span>
			<?php endif; ?>

			<span class="eel-period"><?php echo esc_html( $separator . $period ); ?></span>
		</div>
	</div>

	<?php 
		if ( $settings['button_position'] === 'in_features' ) {
			$render_button();
		}
	?>

	<div class="feature_wrapper">
		<ul class="eel-features">
			<?php foreach ( $settings['features_list'] as $feature ) : ?>
				<li>
					<?php
					$icon_style_class = 'icon-only';
					if ( !empty( $settings['feature_icon_style'] ) ) {
						$icon_style_class = $settings['feature_icon_style'];
					}
	
					if ( !empty( $feature['icon']['value'] ) ) {
						Icons_Manager::render_icon( $feature['icon'], [
							'aria-hidden' => 'true',
							'class' => 'feature-icon ' . esc_attr( $icon_style_class ),
						] );
					} else {
						echo '<i class="unicon-checkmark feature-icon ' . esc_attr( $icon_style_class ) . '" aria-hidden="true"></i>';
					}
					?>
					<?php echo esc_html( $feature['text'] ); ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>

	<?php if ( $show_button ) $render_button(); ?>		
</div>