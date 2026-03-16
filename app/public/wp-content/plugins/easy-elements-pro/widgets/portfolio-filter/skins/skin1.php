<div class="eel-prt-filter-wrap-pro pro-skin1">	
	<?php 
	foreach ( $portfolio_items as $index => $item ) :
		
			$term_slug_classes = '';

		if( $portfolio_source == 'dynamic') {
			if ( isset($item['post_id']) ) {
				$terms = get_the_terms( $item['post_id'], $dynamic_taxonomy ); // dynamic taxonomy
				if ( $terms && ! is_wp_error( $terms ) ) {
						foreach ( $terms as $term ) {
							$term_slug_classes .= ' ' . $term->slug;
						}
				}
			}
		} else {
			// Custom source
			if ( ! empty( $item['category'] ) ) {
				$term_slug_classes .= ' ' . sanitize_title( $item['category'] );
			}
		}

		$image_url = \Elementor\Group_Control_Image_Size::get_attachment_image_src( $item['image']['id'], 'thumbnail', $settings );
		if ( ! $image_url ) {
			$image_url = $item['image']['url'];
		}
	?>
	<div class="eel-prt-filter-item-pro <?php echo esc_attr( $term_slug_classes ); ?>">		
		<?php				
			// Hover uses main image
			$hover_image_url = $image_url;
			
			// Resolve link: prefer custom link on item, otherwise dynamic permalink
			$link_url = '';
			$link_is_external = false;
			$link_nofollow = false;
			if ( ! empty( $item['custom_link']['url'] ) ) {
				$link_url = $item['custom_link']['url'];
				$link_is_external = ! empty( $item['custom_link']['is_external'] );
				$link_nofollow = ! empty( $item['custom_link']['nofollow'] );
			} elseif ( isset( $item['permalink'] ) && ! empty( $item['permalink'] ) ) {
				$link_url = $item['permalink'];
			}
			$has_link = ! empty( $link_url );
		?>
		<?php if ( $has_link ) : ?>
			<a href="<?php echo esc_url( $link_url ); ?>" class="eel-prt-filter-link"<?php echo $link_is_external ? ' target="_blank"' : ''; ?><?php echo $link_nofollow ? ' rel="nofollow"' : ''; ?>>
		<?php endif; ?>
			<div class="eel-prt-filter-thumb">
				<img 
					src="<?php echo esc_url( $image_url ); ?>" 
					alt="<?php echo esc_attr( $item['title'] ); ?>"
					data-hover-src="<?php echo esc_url( $hover_image_url ); ?>"
					data-index="<?php echo esc_attr( $index ); ?>"
					class="eel-prt-filter-img <?php echo $index === 0 ? 'active' : ''; ?>"
				>
			</div>
		<?php if ( $has_link ) : ?>
			</a>
		<?php endif; ?>
		<div class="eel-prt-filter-content-pro">
			<?php 					
				// Resolve link: prefer custom link on item, otherwise dynamic permalink
				$link_url = '';
				$link_is_external = false;
				$link_nofollow = false;
				if ( ! empty( $item['custom_link']['url'] ) ) {
					$link_url = $item['custom_link']['url'];
					$link_is_external = ! empty( $item['custom_link']['is_external'] );
					$link_nofollow = ! empty( $item['custom_link']['nofollow'] );
				} elseif ( isset( $item['permalink'] ) && ! empty( $item['permalink'] ) ) {
					$link_url = $item['permalink'];
				}
				$has_link = ! empty( $link_url );
			?>
			<div class="eel-prt-filter-info-pro" data-index="<?php echo esc_attr( $index ); ?>">
				<?php if ( $has_link ) : ?>
					<a href="<?php echo esc_url( $link_url ); ?>" class="eel-prt-filter-title-link"<?php echo $link_is_external ? ' target="_blank"' : ''; ?><?php echo $link_nofollow ? ' rel="nofollow"' : ''; ?>>
				<?php endif; ?>
					<<?php echo esc_attr( $settings['title_tag'] ); ?> class="eel-prt-filter-title-pro">
						<?php 						
							echo wp_kses_post( $item['title'] ); 

							if ( 'yes' === $settings['icon_show'] ) { ?>
								<span class="eel-prt-filter-title-icon">
									<?php
									if ( ! empty( $item['selected_icon']['value'] ) ) {
										\Elementor\Icons_Manager::render_icon(
											$item['selected_icon'],
											[
												'aria-hidden' => 'true',
											]
										);
									} else{
										echo '<i class="unicon-arrow-up-right"></i></span>';
									} ?>
								</span>
								<?php
							}
						?>
					</<?php echo esc_attr( $settings['title_tag'] ); ?>>					
				<?php if ( $has_link ) : ?>
					</a>
				<?php endif; ?>

				<?php if ( ! empty( $item['category'] ) ) : ?>
					<span class="eel-prt-filter-category-pro">
						<?php echo wp_kses_post( $item['category'] ); ?>
					</span>
				<?php endif; ?>

				<?php if ( $des_disable !== 'yes' && ! empty( $item['description'] ) ) : ?>
					<p class="eel-prt-filter-desc-pro"><?php echo wp_kses_post( $item['description'] ); ?></p>
				<?php endif; ?>				
			</div>
		</div>			
	</div>
	<?php endforeach; ?>
</div>