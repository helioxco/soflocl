<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
global $product;
if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}

$product_id = $product->get_id();
$class      = array();
$classes    = array();
$classes[]  = 'post-' . $product_id;

$terms = get_the_terms( get_the_ID(), 'product_cat' );
$term_slug_classes = '';

if ( $terms && ! is_wp_error( $terms ) ) {
    foreach ( $terms as $term ) {
        $term_slug_classes .= ' ' . $term->slug;
    }
}
$out_of_stock    = 'outofstock' === get_post_meta( $product_id, '_stock_status', true ) && 'yes' === $out_of_stock_enable;
$woo_classes     = implode( ' ', wc_product_post_class( $classes, $class, $product_id ) );
?>
<li class="<?php echo esc_attr( $woo_classes ." " . $term_slug_classes ); ?>">
	<div class="easyel-single-shopping-card">
        <?php if ( $out_of_stock ) {
			echo '<span class="easyel-out-of-stock">' . esc_html( $add_to_cart_text_outofstock ) . '</span>';
		} elseif ( $product->is_on_sale() && $show_sale_badge == 'yes') {  ?>
            <div class="easyel-onsale-offer <?php echo esc_attr( $position ); ?>">
                <?php 
                    if( !empty( $easyel_sale_text ) ) { ?>
                <span>
                    <?php 
                    echo esc_html( $easyel_sale_text );
                    ?>
                </span>
                <?php 
                }  else {
                    woocommerce_show_product_loop_sale_flash();
                } ?>
            </div>
        <?php } ?>
        <div class="easyel-image-and-action-area-wrapper">
            <?php
                if( $enable_image_link == 'yes') {
                    woocommerce_template_loop_product_link_open(); 
                }
                $thumb_id = get_post_thumbnail_id( $product_id );
                $alt      = get_post_meta( $thumb_id, '_wp_attachment_image_alt', true );
                $product_thumb = get_the_post_thumbnail_url( $product_id, $image_size );
                if ( has_post_thumbnail( $product_id ) && !empty($product_thumb)) {
                    $product_thumb = $product_thumb;
                } else {
                    $product_thumb = wc_placeholder_img_src(); 
                    $alt = 'Placeholder Image';
                }
                echo '<img src="' . esc_url( $product_thumb ) . '" alt="' . esc_attr( $alt ) . '">';
            ?>
            <?php 
            if( $enable_image_link == 'yes') {
                woocommerce_template_loop_product_link_close();
            }
            ?>
        </div>
       <?php
            echo '<div class="easyel-body-content">';
            if ( ! empty( $product_ordering_items ) && $enable_custom_ordering === 'yes' ) {
                foreach ( $product_ordering_items as $segment ) {
                    switch ( $segment['item_key'] ) {
                        case 'title':
                            $title = sprintf( '<%1$s class="easyel-title">%2$s</%1$s>', esc_attr( $grid_title_tag ),esc_html( get_the_title() ));
                            if ( $easyel_enable_title_link === 'yes' ) {
                                echo '<a href="' . esc_url( get_permalink() ) . '">' . $title . '</a>';
                            } else {
                                echo $title;
                            }
                        break;
                        case 'price':
                            if ( $product_price_on_off === 'yes' ) {
                                echo '<div class="easyel-price-area">';
                                woocommerce_template_loop_price();
                                echo '</div>';
                            }
                        break;
                        case 'ratings':
                            if ( $product_rating_on_off === 'yes' ) {
                                global $product;

                                $average = $product->get_average_rating(); 
                                $count   = $product->get_rating_count(); 

                                echo '<div class="easyel-product-grid-rating">';
                                echo '<div class="star-rating" role="img" aria-label="' . esc_attr( sprintf( 'Rated %s out of 5', $average ) ) . '">';
                                echo '<span style="width:' . ( ( $average / 5 ) * 100 ) . '%">';
                                echo 'Rated <strong class="rating">' . esc_html( $average ) . '</strong> out of 5';
                                echo '</span>';
                                echo '</div>';
                                echo '</div>';
                            }
                        break;                           
                        case 'description':
                            if ( $product_desc_on_off === 'yes' ) {
                                $length = !empty( $easyel_excerpt_length ) ? intval( $easyel_excerpt_length ) : 15;
                                echo '<div class="easyel-product-desc">';
                                echo wp_trim_words( $product->get_short_description(), $length );
                                echo '</div>';
                            }
                        break;
                        case 'category':
                            if ( $product_category_on_off === 'yes' ) {
                                $product_cats = wp_get_post_terms( get_the_ID(), 'product_cat' );
                                $cat_name = '';
                                if ( ! empty( $product_cats ) && ! is_wp_error( $product_cats ) ) {
                                    foreach ( $product_cats as $cat ) {
                                        if ( strtolower( $cat->slug ) !== 'uncategorized' ) {
                                            $cat_name = $cat->name;
                                            break;
                                        }
                                    }
                                    if ( empty( $cat_name ) ) {
                                        $cat_name = $product_cats[0]->name;
                                    }
                                }
                                if ( $cat_name ) {
                                    echo '<div class="easyel-product-category">' . esc_html( $cat_name ) . '</div>';
                                }
                            }
                            break;
                    }
                }
            }
            ?>
            <div class="easyel-cart-counter-action easyel-add-btn-area">
                <?php if ( $product_quantity_on_off === 'yes' ):?>
                    <?php if ( $product->is_type( 'simple' ) && $product->is_purchasable() ) : ?>
                        <div class="easyel-quantity-edit">
                            <input type="text" class="input easyel-qty-input" value="1">
                            <div class="easyel-button-wrapper-action">
                                <button class="button minus"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M0 256c0-17.7 14.3-32 32-32l384 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 288c-17.7 0-32-14.3-32-32z"/></svg></button>
                                <button class="button plus"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M256 64c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 160-160 0c-17.7 0-32 14.3-32 32s14.3 32 32 32l160 0 0 160c0 17.7 14.3 32 32 32s32-14.3 32-32l0-160 160 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-160 0 0-160z"/></svg></button>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
                <?php woocommerce_template_loop_add_to_cart(); ?>
            </div>
            <?php
            echo '</div>';
            ?>
	</div>
</li>