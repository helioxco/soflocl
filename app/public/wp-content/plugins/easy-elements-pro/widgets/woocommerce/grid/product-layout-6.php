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
            <?php if($easyel_enable_group_btn === 'yes'):
                $easyel_class = $easyel_group_btn_style.' '.$easyel_group_btn_position;
                ?>
                <div class="easyel-product-group-btn <?php echo esc_attr($easyel_class)?>">
                    <div class="easyel-pg-btn easyel-quickview-item">
                        <a href="#" class="easyel-quickview-btn">
                            <span class="easyel-btn-tooltip"><?php esc_html_e( 'Quick View', 'easy-elements-pro' )?></span>
                             <?php if($quick_view_icon['value']){
                                \Elementor\Icons_Manager::render_icon($quick_view_icon ,[ 'aria-hidden' => 'true' ] );
                            }else{ ?>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"  viewBox="0 0 16 16"><path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7 7 0 0 0-2.79.588l.77.771A6 6 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755q-.247.248-.517.486z"/> <path d="M11.297 9.176a3.5 3.5 0 0 0-4.474-4.474l.823.823a2.5 2.5 0 0 1 2.829 2.829zm-2.943 1.299.822.822a3.5 3.5 0 0 1-4.474-4.474l.823.823a2.5 2.5 0 0 0 2.829 2.829"/><path d="M3.35 5.47q-.27.24-.518.487A13 13 0 0 0 1.172 8l.195.288c.335.48.83 1.12 1.465 1.755C4.121 11.332 5.881 12.5 8 12.5c.716 0 1.39-.133 2.02-.36l.77.772A7 7 0 0 1 8 13.5C3 13.5 0 8 0 8s.939-1.721 2.641-3.238l.708.709zm10.296 8.884-12-12 .708-.708 12 12z"/></svg>
                            <?php }?>
                        </a>
                    </div>
                    <div class="easyel-pg-btn easyel-compare-item">
                        <a href="#" class="easyel-compare-btn">
                            <span class="easyel-btn-tooltip"><?php esc_html_e( 'Compare', 'easy-elements-pro' )?></span>
                            <?php if($quick_compare_icon['value']){
                                \Elementor\Icons_Manager::render_icon($quick_compare_icon ,[ 'aria-hidden' => 'true' ] );
                            }else{ ?>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"> <path fill-rule="evenodd" d="M0 3.5A.5.5 0 0 1 .5 3H1c2.202 0 3.827 1.24 4.874 2.418.49.552.865 1.102 1.126 1.532.26-.43.636-.98 1.126-1.532C9.173 4.24 10.798 3 13 3v1c-1.798 0-3.173 1.01-4.126 2.082A9.6 9.6 0 0 0 7.556 8a9.6 9.6 0 0 0 1.317 1.918C9.828 10.99 11.204 12 13 12v1c-2.202 0-3.827-1.24-4.874-2.418A10.6 10.6 0 0 1 7 9.05c-.26.43-.636.98-1.126 1.532C4.827 11.76 3.202 13 1 13H.5a.5.5 0 0 1 0-1H1c1.798 0 3.173-1.01 4.126-2.082A9.6 9.6 0 0 0 6.444 8a9.6 9.6 0 0 0-1.317-1.918C4.172 5.01 2.796 4 1 4H.5a.5.5 0 0 1-.5-.5"/> <path d="M13 5.466V1.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384l-2.36 1.966a.25.25 0 0 1-.41-.192m0 9v-3.932a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384l-2.36 1.966a.25.25 0 0 1-.41-.192"/></svg>
                             <?php }?>
                        </a>
                    </div>
                    <div class="easyel-pg-btn easyel-cart-item">
                        <?php woocommerce_template_loop_add_to_cart(); ?>
                    </div>                
                </div>  
            <?php endif;?>           
        </div>
        <div class="easyel-body-content">
            <?php
                echo '<div class="easyel-body-content-items">';
                if ( ! empty( $product_ordering_items ) && $enable_custom_ordering === 'yes' ) {
                    foreach ( $product_ordering_items as $segment ) {
                        switch ( $segment['item_key'] ) {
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
                } ?>
                <?php if ( $product_quantity_on_off === 'yes' ):?>
                    <div class="easyel-cart-counter-action">
                        <?php if ( $product->is_type( 'simple' ) && $product->is_purchasable() ) : ?>
                            <div class="easyel-quantity-edit">
                                <input type="text" class="input easyel-qty-input" value="1">
                                <div class="easyel-button-wrapper-action">
                                    <button class="button minus"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M0 256c0-17.7 14.3-32 32-32l384 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 288c-17.7 0-32-14.3-32-32z"/></svg></button>
                                    <button class="button plus"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M256 64c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 160-160 0c-17.7 0-32 14.3-32 32s14.3 32 32 32l160 0 0 160c0 17.7 14.3 32 32 32s32-14.3 32-32l0-160 160 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-160 0 0-160z"/></svg></button>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php 
                echo '</div>'; 
            ?>
            <div class="easyel-body-content-wishlist">
                <a href="#" class="easyel-wishlist-icon">
                    <?php if($quick_wishlist_icon['value']){
                        \Elementor\Icons_Manager::render_icon($quick_wishlist_icon ,[ 'aria-hidden' => 'true' ] );
                    }else{ ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053c-.523 1.023-.641 2.5.314 4.385.92 1.815 2.834 3.989 6.286 6.357 3.452-2.368 5.365-4.542 6.286-6.357.955-1.886.838-3.362.314-4.385C13.486.878 10.4.28 8.717 2.01zM8 15C-7.333 4.868 3.279-3.04 7.824 1.143q.09.083.176.171a3 3 0 0 1 .176-.17C12.72-3.042 23.333 4.867 8 15"/></svg>
                    <?php }?>
                </a>
            </div>
        </div>
	</div>
</li>