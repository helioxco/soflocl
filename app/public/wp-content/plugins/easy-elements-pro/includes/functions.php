<?php
function easyel_build_product_query_list_args( $product_grid_type,$product_per_page,$product_order,$product_order_by,$easyel_product_cat,$easyel_exclude_product,$easyel_exclude_categories,$easeyel_custom_select_product,$offset, $filter_enable ) {
    $args = [
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => $product_per_page,
        'orderby'        => $product_order_by,
        'order'          => $product_order,
        'offset'         => $offset,
    ];

    if ( ! empty( $easyel_product_cat ) ) {
        $terms = array_filter( $easyel_product_cat, fn($t) => !empty($t) );

        $args['tax_query'][] = [
            'taxonomy'         => 'product_cat',
            'field'            => 'slug',
            'terms'            => $terms,
            'operator'         => 'IN',
           'include_children' => true, 
        ];
    }

    if( $filter_enable != 'yes' ) {

        if ( !empty( $easyel_exclude_categories )  ) {
        
            $terms = array_filter( $easyel_exclude_categories, fn($t) => !empty($t) );
            $args['tax_query'][] = [
                'taxonomy' => 'product_cat',
                'field'    => 'slug',
                'terms'    => $terms,
                'operator' => 'NOT IN',
            ];
        }

        if ( !empty( $easyel_exclude_product )  ) {
            $args['post__not_in'] = $easyel_exclude_product;
        }

        if ( ( $product_grid_type ) === 'custom' && !empty( $easeyel_custom_select_product ) ) {
            $args['post__in'] = $easeyel_custom_select_product;
            $args['orderby']  = 'post__in';
        }
    }

    switch ( $product_grid_type ) {
        case 'featured_products':
            $featured_ids = wc_get_featured_product_ids();
            $args['post__in'] = !empty($featured_ids) ? $featured_ids : [0];
            $args['orderby']  = 'post__in';
            break;

        case 'sale_products':
            $sale_ids = wc_get_product_ids_on_sale();
            $args['post__in'] = !empty($sale_ids) ? $sale_ids : [0];
            $args['orderby']  = 'post__in';
            break;

        case 'best_selling_products':
            $args['meta_key'] = 'total_sales';
            $args['orderby']  = 'meta_value_num';
            break;

        case 'recent_products':
            $args['orderby'] = 'date';
            $args['order']   = $product_order;
            break;

        case 'top_rated_products':
            $args['meta_key'] = '_wc_average_rating';
            $args['orderby']  = 'meta_value_num';
            $args['order']    = $product_order;
            break;
    }

    if ( !empty($args['meta_query']) ) $args['meta_query']['relation'] = 'AND';
    if ( !empty($args['tax_query']) )  $args['tax_query']['relation']  = 'AND';

    return $args;
}

/***
* Product advanced ajax search
***/
add_action( 'wp_ajax_easyel_ee_asw_search', 'easyel_advanced_ajax_search' );
add_action( 'wp_ajax_nopriv_easyel_ee_asw_search', 'easyel_advanced_ajax_search' );

function easyel_advanced_ajax_search() {
    check_ajax_referer( 'easyel_asw_search_nonce', 'nonce' );

    $s           = sanitize_text_field( $_POST['s'] ?? '' );
    $source      = sanitize_text_field( $_POST['source'] ?? 'post' );
    $post_type   = sanitize_text_field( $_POST['post_type'] ?? 'post' );
    $taxonomy    = sanitize_text_field( $_POST['taxonomy'] ?? '' );
    $paged       = intval( $_POST['paged'] ?? 1 );
    $per_page    = intval( $_POST['per_page'] ?? 6 );
    $selected_id = intval( $_POST['selected_id'] ?? 0 );

    $results = [];
    $total_results = 0;

    //  Post Source
    if ( $source === 'post' ) {

       $args = [
        'post_type'           => $post_type,
        'posts_per_page'      => $per_page,
        'paged'               => $paged,
        'post_status'         => 'publish',
        's'                   => $s,
        'ignore_sticky_posts' => true,
    ];

    // Only apply taxonomy filter if not showing all
    if ( !$show_all && intval($selected_id) > 0 && !empty($taxonomy) ) {
        $args['tax_query'] = [
            [
                'taxonomy' => $taxonomy,
                'field'    => 'term_id',
                'terms'    => intval($selected_id),
            ],
        ];
    }

    // If single post id selected
    if ( !$show_all && intval($selected_id) > 0 && empty($s) && empty($taxonomy) ) {
        $args['p'] = intval($selected_id);
    }
    $query = new WP_Query( $args );
        $total_results = $query->found_posts;
        if ( $query->have_posts() ) {
            while ( $query->have_posts() ) {
                $query->the_post();
                $results[ get_the_ID() ] = [
                    'ID'      => get_the_ID(),
                    'title'   => get_the_title(),
                    'link'    => get_permalink(),
                    'excerpt' => wp_trim_words( get_the_excerpt(), 15 ),
                    'thumb'   => get_the_post_thumbnail_url( get_the_ID(), 'thumbnail' ),
                ];
            }
            wp_reset_postdata();
        }
    }

    //  Taxonomy Source
    elseif ( $source === 'taxonomy' && !empty($taxonomy) ) {
        $tax_object = get_taxonomy( $taxonomy );
        if ( $tax_object && ! empty( $tax_object->object_type ) ) {
            $post_type = reset( $tax_object->object_type ); 
        }
        $tax_query = [];
        if ( $selected_id > 0 ) {
            $tax_query[] = [
                'taxonomy' => $taxonomy,
                'field'    => 'term_id',
                'terms'    => $selected_id,
            ];
        }
        $args = [
            'post_type'           => $post_type,
            'posts_per_page'      => $per_page,
            'paged'               => $paged,
            'post_status'         => 'publish',
            's'                   => $s,
            'ignore_sticky_posts' => true,
        ];
        if ( ! empty( $tax_query ) ) {
            $args['tax_query'] = $tax_query;
        }

        $query = new WP_Query( $args );
        $total_results = $query->found_posts;
        if ( $query->have_posts() ) {
            while ( $query->have_posts() ) {
                $query->the_post();
                $results[ get_the_ID() ] = [
                    'ID'      => get_the_ID(),
                    'title'   => get_the_title(),
                    'link'    => get_permalink(),
                    'excerpt' => wp_trim_words( get_the_excerpt(), 15 ),
                    'thumb'   => get_the_post_thumbnail_url( get_the_ID(), 'thumbnail' ),
                ];
            }
            wp_reset_postdata();
        }
    }

    wp_send_json_success([
        'results' => array_values($results),
        'total'   => $total_results,
        'paged'   => $paged,
        'per_page' => $per_page,
    ]);
}
/**
 * custom pagination
**/
function easyel_custom_pagination( $total_pages, $current_page = 1 ) {
    $pagination = paginate_links( array(
        'base'      => add_query_arg( 'paged', '%#%' ),
        'format'    => '?paged=%#%',
        'current'   => max( 1, $current_page ),
        'total'     => $total_pages,
        'type'      => 'array',
        'prev_text' => '←',
        'next_text' => '→',
    ) );

    if ( empty( $pagination ) ) {
        return;
    }

    echo '<ul>';

    foreach ( $pagination as $page_html ) {
        $active = str_contains( $page_html, 'current' ) ? 'active' : '';
        if ( preg_match('/href=["\']([^"\']+)["\']/', $page_html, $link) ) {
            $url = $link[1];
            $page_num = intval( wp_unslash( $_GET['paged'] ?? 1 ) );
            $parts = wp_parse_url( $url );
            if ( ! empty( $parts['query'] ) ) {
                parse_str( $parts['query'], $query_vars );
                if ( ! empty( $query_vars['paged'] ) ) {
                    $page_num = intval( $query_vars['paged'] );
                }
            }

        } else {        
            preg_match('/\d+/', strip_tags($page_html), $m);
            $page_num = $m[0] ?? $current_page;
        }

        echo '<li>';
        echo '<button class="' . esc_attr( $active ) . '" data-page="' . esc_attr( $page_num ) . '">';
        echo wp_kses_post( strip_tags($page_html, '<i>') );
        echo '</button>';
        echo '</li>';
    }
    echo '</ul>';
}

function easyel_detect_term_field( $value ) {
    return is_numeric( $value ) ? 'term_id' : 'slug';
}

/**
 * Cart Button Text Change
 **/
function easyel_custom_add_to_cart_text_list($text, $product, $add_to_cart_text_simple,$add_to_cart_text_variable,$add_to_cart_text_grouped,$add_to_cart_text_external,$add_to_cart_text_readmore,$add_to_cart_text_outofstock ) {

    if (!$product->is_in_stock()) {
        return $add_to_cart_text_outofstock ?? $text;
    }

    if (!$product->is_purchasable()) {
        return $add_to_cart_text_readmore ?? $text;
    }

    switch ($product->get_type()) {
        case 'simple':
            return $add_to_cart_text_simple ?? $text;
        case 'variable':
            return $add_to_cart_text_variable ?? $text;
        case 'grouped':
            return $add_to_cart_text_grouped ?? $text;
        case 'external':
            return $add_to_cart_text_external ?? $text;
        default:
            return $text;
    }
}

/****
* Add to cart button tag, class & icon settings 
****/
function easyel_modify_add_to_cart_button_ajax( $button, $product, $add_to_cart_icon  ) {
    $quantity_edit = '';

    if ( $product->is_type( 'simple' ) && $product->is_purchasable() ) :
        $quantity_edit = 'easyel-add-to-cart-btn';
    endif;
    $classes_to_add = "easyel-add-tocart-btn btn-primary with-icon $quantity_edit";

    // button text inside span
     $button = preg_replace(
        '/>([^<]+)</',
        '><span class="easyel-add-to-cart-btn-text">$1</span> <', 
        $button
    );
    // Inject icon if set
    if ( ! empty( $add_to_cart_icon ['value'] ) ) {
        ob_start();
        \Elementor\Icons_Manager::render_icon(
            $add_to_cart_icon ,
            [ 'aria-hidden' => 'true' ]
        );
        $icon_html = ob_get_clean();
        $button = str_replace(
            '</a>',
            '<span class="arrow-icon">' . $icon_html . '</span></a>',
            $button
        );
    }

    // Add classes always
    if ( preg_match('/class="([^"]+)"/', $button, $matches) ) {
        $old_classes = $matches[1];
        $new_classes = $old_classes . ' ' . $classes_to_add;
        $button = str_replace( 'class="' . $old_classes . '"', 'class="' . $new_classes . '"', $button );
    }
    return $button;
}

/**
 * Apply add-to-cart text & button filters for a given product and settings
 */

function easyel_apply_add_to_cart_filters( $product, $add_to_cart_icon,$add_to_cart_text_simple,$add_to_cart_text_variable,$add_to_cart_text_grouped,$add_to_cart_text_external,$add_to_cart_text_readmore,$add_to_cart_text_outofstock ) {
    if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
        return;
    }

    add_filter('woocommerce_product_add_to_cart_text', function($text, $prod) use ($product, $add_to_cart_text_simple,$add_to_cart_text_variable,$add_to_cart_text_grouped,$add_to_cart_text_external,$add_to_cart_text_readmore,$add_to_cart_text_outofstock ) {
        return easyel_custom_add_to_cart_text_list($text, $product, $add_to_cart_text_simple,$add_to_cart_text_variable,$add_to_cart_text_grouped,$add_to_cart_text_external,$add_to_cart_text_readmore,$add_to_cart_text_outofstock );
    }, 10, 2);

    add_filter('woocommerce_loop_add_to_cart_link', function($button, $prod, $args) use ($product,  $add_to_cart_icon ) {
        return easyel_modify_add_to_cart_button_ajax($button, $product,  $add_to_cart_icon );
    }, 10, 3);
}

/**
 * Remove the filters after use
 */
function easyel_remove_add_to_cart_filters() {
    remove_all_filters('woocommerce_product_add_to_cart_text');
    remove_all_filters('woocommerce_loop_add_to_cart_link');
}
/**
 * Global Product Loop Renderer
 * Pass WP_Query loop + settings → returns full HTML
 */
function easyel_render_products_loop( $loop, $show_sale_badge,$easyel_sale_text,$image_size, $position, $out_of_stock_enable, $enable_image_link, $easyel_enable_title_link, $grid_title_tag, $easyel_enable_group_btn, $easyel_group_btn_style, $easyel_group_btn_position, $quick_view_icon, $quick_compare_icon, $quick_wishlist_icon, $product_ordering_items, $product_rating_on_off, $product_price_on_off, $product_desc_on_off, $product_category_on_off, $product_quantity_on_off, $enable_custom_ordering , $easyel_excerpt_length,$add_to_cart_icon,$add_to_cart_text_simple,$add_to_cart_text_variable,$add_to_cart_text_grouped,$add_to_cart_text_external,$add_to_cart_text_readmore,$add_to_cart_text_outofstock, $display_view, $template_style = 'easyel-style-1' ) {
    $html = '';
    
    if ( $loop->have_posts() ) {

        while ( $loop->have_posts() ) {
            $loop->the_post();

            $product = wc_get_product( get_the_ID() );
            if ( ! $product ) {
                continue;
            }

            easyel_apply_add_to_cart_filters( $product, $add_to_cart_icon,$add_to_cart_text_simple,$add_to_cart_text_variable,$add_to_cart_text_grouped,$add_to_cart_text_external,$add_to_cart_text_readmore,$add_to_cart_text_outofstock );

            ob_start();
            if( $display_view == 'grid_view'  ) {
                if( $template_style == 'easyel-style-1' ) {
                    include EASYELEMENTS_PRO_PATH . 'widgets/woocommerce/grid/product-layout-1.php';
                }elseif( $template_style == 'easyel-style-2' ) {
                    include EASYELEMENTS_PRO_PATH . 'widgets/woocommerce/grid/product-layout-2.php';
                }elseif( $template_style == 'easyel-style-3' ) {
                    include EASYELEMENTS_PRO_PATH . 'widgets/woocommerce/grid/product-layout-3.php';
                }elseif( $template_style == 'easyel-style-4' ) {
                    include EASYELEMENTS_PRO_PATH . 'widgets/woocommerce/grid/product-layout-4.php';
                }elseif( $template_style == 'easyel-style-5' ) {
                    include EASYELEMENTS_PRO_PATH . 'widgets/woocommerce/grid/product-layout-5.php';
                }elseif( $template_style == 'easyel-style-6' ) {
                    include EASYELEMENTS_PRO_PATH . 'widgets/woocommerce/grid/product-layout-6.php';
                }elseif( $template_style == 'easyel-style-7' ) {
                    include EASYELEMENTS_PRO_PATH . 'widgets/woocommerce/grid/product-layout-7.php';
                }elseif( $template_style == 'easyel-style-8' ) {
                    include EASYELEMENTS_PRO_PATH . 'widgets/woocommerce/grid/product-layout-8.php';
                }                
            }
            else {
                include EASYELEMENTS_PRO_PATH . 'widgets/woocommerce/list/product-list-layout-1.php';
            }
            $html .= ob_get_clean();
            easyel_remove_add_to_cart_filters();
        }
        wp_reset_postdata();
    }
    return $html;
}


function easyel_common_extract_settings( $settings ) {

    return [
        'product_grid_type'             => $settings['product_grid_type'] ?? '',
        'product_per_page'              => $settings['product_per_page'] ?? 6,
        'product_order'                 => $settings['product_order'] ?? 'DESC',
        'product_order_by'              => $settings['product_order_by'] ?? 'date',
        'easyel_product_cat'            => $settings['easyel_product_cat'] ?? [],
        'easyel_exclude_product'        => $settings['easyel_exclude_product'] ?? [],
        'easyel_exclude_categories'     => $settings['easyel_exclude_categories'] ?? [],
        'easeyel_custom_select_product' => $settings['easeyel_custom_select_product'] ?? [],
        'offset_product'                => $settings['offset_product'] ?? 0,

        // Render related
        'show_sale_badge'               => $settings['show_sale_badge'] ?? '',
        'easyel_sale_text'              => $settings['easyel_sale_text'] ?? '',
        'image_size'                    => $settings['image_size'] ?? 'medium',
        'position'                      => $settings['position'] ?? '',
        'out_of_stock_enable'           => $settings['out_of_stock_enable'] ?? '',
        'enable_image_link'             => $settings['enable_image_link'] ?? '',
        'easyel_enable_title_link'      => $settings['easyel_enable_title_link'] ?? '',
        'grid_title_tag'                => $settings['grid_title_tag'] ?? '',
        'easyel_enable_group_btn'       => $settings['easyel_enable_group_btn'] ?? '',
        'easyel_group_btn_style'        => $settings['easyel_group_btn_style'] ?? '',
        'easyel_group_btn_position'     => $settings['easyel_group_btn_position'] ?? '',
        'quick_view_icon'               => $settings['quick_view_icon'] ?? '',
        'quick_compare_icon'            => $settings['quick_compare_icon'] ?? '',
        'quick_wishlist_icon'           => $settings['quick_wishlist_icon'] ?? '',
        'product_ordering_items'        => $settings['product_ordering_items'] ?? [],
        'product_rating_on_off'         => $settings['product_rating_on_off'] ?? '',
        'product_price_on_off'          => $settings['product_price_on_off'] ?? '',
        'product_desc_on_off'           => $settings['product_desc_on_off'] ?? '',
        'product_category_on_off'       => $settings['product_category_on_off'] ?? '',
        'product_quantity_on_off'       => $settings['product_quantity_on_off'] ?? '',
        'enable_custom_ordering'        => $settings['enable_custom_ordering'] ?? '',
        'easyel_excerpt_length'         => $settings['easyel_excerpt_length'] ?? '',

        // Add to cart text
        'add_to_cart_icon'              => $settings['add_to_cart_icon'] ?? '',
        'add_to_cart_text_simple'       => $settings['add_to_cart_text_simple'] ?? '',
        'add_to_cart_text_variable'     => $settings['add_to_cart_text_variable'] ?? '',
        'add_to_cart_text_grouped'      => $settings['add_to_cart_text_grouped'] ?? '',
        'add_to_cart_text_external'     => $settings['add_to_cart_text_external'] ?? '',
        'add_to_cart_text_readmore'     => $settings['add_to_cart_text_readmore'] ?? '',
        'add_to_cart_text_outofstock'   => $settings['add_to_cart_text_outofstock'] ?? '',
    ];
}

function easyel_prepare_query_args( $display_view ) {

    $page = isset($_POST['page']) ? intval($_POST['page']) : 1;

    $filterSlug = $_POST['filterSlug'] ?? '';

    // Receive JSON settings
    $settings = isset($_POST['settings']) ? $_POST['settings'] : [];

    // Extract all settings
    $all = easyel_common_extract_settings( $settings ?? [] );
    extract( $all );

    // Offset calculation
    $offset_product = ($page - 1) * intval($product_per_page);

    // Tab filter handle
    $tab_filter_enable = $settings['tab_filter_enable'] ?? 'no';

    if ( $tab_filter_enable === 'yes' && $filterSlug !== '*' && $filterSlug !== '' ) {
        $easyel_product_cat = [$filterSlug];
    }

    // Prepare args
    $args = easyel_build_product_query_list_args(
        $product_grid_type,
        $product_per_page,
        $product_order,
        $product_order_by,
        $easyel_product_cat,
        $easyel_exclude_product,
        $easyel_exclude_categories,
        $easeyel_custom_select_product,
        $offset_product,
        $tab_filter_enable
    );

     // Query
    $loop = new WP_Query($args);
    $products_html = easyel_render_products_loop( $loop,
        $show_sale_badge,
        $easyel_sale_text,
        $image_size,
        $position,
        $out_of_stock_enable,
        $enable_image_link,
        $easyel_enable_title_link,
        $grid_title_tag,
        $easyel_enable_group_btn,
        $easyel_group_btn_style,
        $easyel_group_btn_position,
        $quick_view_icon,
        $quick_compare_icon,
        $quick_wishlist_icon,
        $product_ordering_items,
        $product_rating_on_off,
        $product_price_on_off,
        $product_desc_on_off,
        $product_category_on_off,
        $product_quantity_on_off,
        $enable_custom_ordering,
        $easyel_excerpt_length,
        $add_to_cart_icon,
        $add_to_cart_text_simple,
        $add_to_cart_text_variable,
        $add_to_cart_text_grouped,
        $add_to_cart_text_external,
        $add_to_cart_text_readmore,
        $add_to_cart_text_outofstock,
        $display_view,
        $template_style = 'easyel-style-1',
    );

    // Pagination
    $total_products = $loop->found_posts;
    $total_pages = $loop->max_num_pages;

    ob_start();
    if ($total_pages > 1) {
        easyel_custom_pagination( $total_pages, $page );
    }
    $pagination_html = ob_get_clean();

    wp_send_json([
        'products'    => $products_html,
        'pagination'  => $pagination_html,
        'page'        => $page,
        'total_pages' => $total_pages,
    ]);

}

add_action('wp_ajax_easyel_load_more_products', 'easyel_load_more_products');
add_action('wp_ajax_nopriv_easyel_load_more_products', 'easyel_load_more_products');

function easyel_load_more_products() {
    easyel_prepare_query_args("grid_view");
}

add_action('wp_ajax_easyel_load_pagination_products', 'easyel_load_pagination_products');
add_action('wp_ajax_nopriv_easyel_load_pagination_products', 'easyel_load_pagination_products');

function easyel_load_pagination_products() {
    easyel_prepare_query_args("grid_view");
}


add_action('wp_ajax_easyel_filter_products', 'easyel_filter_products');
add_action('wp_ajax_nopriv_easyel_filter_products', 'easyel_filter_products');

function easyel_filter_products() {

    // Receive page
    $page = isset($_POST['page']) ? intval($_POST['page']) : 1;

    // Receive JSON settings
    $settings = isset($_POST['settings']) ? $_POST['settings'] : [];

    $all_extract_settings = easyel_common_extract_settings( $_POST['settings'] ?? [] );
    extract( $all_extract_settings );
    $offset_product = ($page - 1) * intval($product_per_page);
    $category = sanitize_text_field($_POST['category'] ?? '');
    
    $args = [
        'post_type'      => 'product',
        'posts_per_page' => $product_per_page,
        'paged'          => 1,
        'orderby'        => $product_order_by,
        'order'          => $product_order,
        'post_status'    => 'publish'
    ];

    // If category selected
    if ( !empty($category) && $category !== '*' ) {
        $args['tax_query'][] = [
            'taxonomy' => 'product_cat',
            'field'    => 'slug',
            'terms'    => $category
        ];
    }

    $loop = new WP_Query($args);
    $products_html = easyel_render_products_loop( $loop,
        $show_sale_badge,
        $easyel_sale_text,
        $image_size,
        $position,
        $out_of_stock_enable,
        $enable_image_link,
        $easyel_enable_title_link,
        $grid_title_tag,
        $easyel_enable_group_btn,
        $easyel_group_btn_style,
        $easyel_group_btn_position,
        $quick_view_icon,
        $quick_compare_icon,
        $quick_wishlist_icon,
        $product_ordering_items,
        $product_rating_on_off,
        $product_price_on_off,
        $product_desc_on_off,
        $product_category_on_off,
        $product_quantity_on_off,
        $enable_custom_ordering,
        $easyel_excerpt_length,
        $add_to_cart_icon,
        $add_to_cart_text_simple,
        $add_to_cart_text_variable,
        $add_to_cart_text_grouped,
        $add_to_cart_text_external,
        $add_to_cart_text_readmore,
        $add_to_cart_text_outofstock,
        "grid_view",
        $template_style = 'easyel-style-1',
    );

    $total_pages = $loop->max_num_pages;

    ob_start();
    if ($total_pages > 1) {
        easyel_custom_pagination($total_pages, 1);
    }
    $pagination_html = ob_get_clean();

    wp_send_json([
        'products'   => $products_html,
        'pagination' => $pagination_html,
        'category'   => $category,
        'page' => $total_pages,
    ]);
}

add_action( 'wp_ajax_easyel_filter_count', 'easyel_filter_count' );
add_action( 'wp_ajax_nopriv_easyel_filter_count', 'easyel_filter_count' );

function easyel_filter_count() {

    $category = sanitize_text_field($_POST['category']);

    $args = [
        'post_type' => 'product',
        'posts_per_page' => -1,
        'fields' => 'ids',
        'tax_query' => [
            [
                'taxonomy' => 'product_cat',
                'field'    => 'slug',
                'terms'    => $category,
            ]
        ]
    ];

    $query = new WP_Query($args);
    $total = $query->found_posts;

    wp_send_json([ 'total' => $total ]);
}

/************************************/
    /*list load more product*/
/************************************/
add_action('wp_ajax_easyel_list_load_more_products', 'easyel_list_load_more_products');
add_action('wp_ajax_nopriv_easyel_list_load_more_products', 'easyel_list_load_more_products');

function easyel_list_load_more_products() {
    easyel_prepare_query_args("list_view");
}


/************************************/
    /*Portflio ajax filter action*/
/************************************/
add_action( 'wp_ajax_eel_filter_portfolio_items', 'eel_filter_portfolio_items_callback' );
add_action( 'wp_ajax_nopriv_eel_filter_portfolio_items', 'eel_filter_portfolio_items_callback' );

function eel_filter_portfolio_items_callback() {

    if ( ! isset($_POST['nonce']) || ! wp_verify_nonce($_POST['nonce'], 'easyel_portfolio_filter_nonce') ) {
        wp_send_json_error(['message' => 'Security check failed']);
    }

    $options = $_POST['options'] ?? [];
    if ( is_string($options) ) $options = json_decode(stripslashes($options), true);

    $settings = $options['settings'] ?? [];
    $category = sanitize_text_field($_POST['category'] ?? '*');
    $portfolio_source = $settings['portfolio_source'] ?? 'custom';
    $dynamic_post_type = $settings['dynamic_post_type'] ?? 'post';
    $dynamic_taxonomy = $settings['dynamic_taxonomy'] ?? 'category';
    $posts_per_page = $settings['posts_per_page'] ?? 6;
    $title_tag = $settings['title_tag'] ?? 'h5';

    error_log( "category checking". print_r( $category, true ) );

    ob_start();
    $index = 0;

    if ( $portfolio_source === 'dynamic' ) {
        $args = [
            'post_type' => $dynamic_post_type,
            'posts_per_page' => $posts_per_page,
            'post_status' => 'publish',
        ];
        if ( $category !== '*' ) {
            $args['tax_query'] = [
                [
                    'taxonomy' => $dynamic_taxonomy,
                    'field' => 'slug',
                    'terms' => $category,
                ]
            ];
        }

        $query = new WP_Query($args);
        if ( $query->have_posts() ) :
            while ( $query->have_posts() ) : $query->the_post();

                $post_id = get_the_ID();
                $title = get_the_title();
                $permalink = get_permalink();
                $thumb_url = get_the_post_thumbnail_url($post_id, 'medium');

                $terms = get_the_terms($post_id, $dynamic_taxonomy);
                $term_classes = $term_name = '';
                if ($terms && ! is_wp_error($terms)) {
                    foreach ($terms as $term) $term_classes .= ' ' . sanitize_title($term->slug);
                    $term_name = $terms[0]->name;
                }

                ?>
                <div class="eel-prt-filter-item-pro<?php echo esc_attr($term_classes); ?>">

                    <a href="<?php echo esc_url($permalink); ?>" class="eel-prt-filter-link">
                        <div class="eel-prt-filter-thumb">
                            <?php if ($thumb_url) : ?>
                                <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr($title); ?>" class="eel-prt-filter-img<?php echo $index === 0 ? ' active' : ''; ?>" data-index="<?php echo esc_attr($index); ?>">
                            <?php endif; ?>
                        </div>
                    </a>

                    <div class="eel-prt-filter-content-pro">
                        <div class="eel-prt-filter-info-pro" data-index="<?php echo esc_attr($index); ?>">

                            <a href="<?php echo esc_url($permalink); ?>" class="eel-prt-filter-title-link">
                                <<?php echo esc_attr($title_tag); ?> class="eel-prt-filter-title-pro">
                                    <?php echo esc_html($title); ?>
                                    <?php if ( 'yes' === ($settings['icon_show'] ?? 'no') ) : ?>
                                        <span class="eel-prt-filter-title-icon">
                                            <i class="unicon-arrow-up-right"></i>
                                        </span>
                                    <?php endif; ?>
                                </<?php echo esc_attr($title_tag); ?>>
                            </a>

                            <?php if ($term_name) : ?>
                                <span class="eel-prt-filter-category-pro"><?php echo esc_html($term_name); ?></span>
                            <?php endif; ?>

                        </div>
                    </div>

                </div>
                <?php
                $index++;
            endwhile;
            wp_reset_postdata();
        else :
            echo '<p>No items found.</p>';
        endif;

    } else {

        $portfolio_items = $settings['portfolio_items'] ?? [];
        foreach ($portfolio_items as $item) {
            $item_cat_slug = !empty($item['category']) ? sanitize_title($item['category']) : '';
            if ($category !== '*' && $category !== $item_cat_slug) continue;

            $title = $item['title'] ?? '';
            $image_url = $item['image']['url'] ?? '';
            $link = $item['custom_link']['url'] ?? '';
            $link_target = !empty($item['custom_link']['is_external']) ? '_blank' : '';
            $link_rel = !empty($item['custom_link']['nofollow']) ? 'nofollow' : '';

            ?>
            <div class="eel-prt-filter-item-pro <?php echo esc_attr($item_cat_slug); ?>">

                <?php if ($link) : ?>
                    <a href="<?php echo esc_url($link); ?>" class="eel-prt-filter-link" <?php echo $link_target ? 'target="'.$link_target.'"' : ''; ?> <?php echo $link_rel ? 'rel="'.$link_rel.'"' : ''; ?>>
                <?php endif; ?>

                    <div class="eel-prt-filter-thumb">
                        <?php if ($image_url) : ?>
                            <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($title); ?>" class="eel-prt-filter-img<?php echo $index === 0 ? ' active' : ''; ?>" data-index="<?php echo esc_attr($index); ?>">
                        <?php endif; ?>
                    </div>

                <?php if ($link) : ?>
                    </a>
                <?php endif; ?>

                <div class="eel-prt-filter-content-pro">
                    <div class="eel-prt-filter-info-pro" data-index="<?php echo esc_attr($index); ?>">

                        <<?php echo esc_attr($title_tag); ?> class="eel-prt-filter-title-pro">
                            <?php echo esc_html($title); ?>
                            <?php if ( 'yes' === ($settings['icon_show'] ?? 'no') ) : ?>
                                <span class="eel-prt-filter-title-icon">
                                    <?php
                                    if (!empty($item['selected_icon']['value'])) {
                                        \Elementor\Icons_Manager::render_icon(
                                            $item['selected_icon'],
                                            ['aria-hidden' => 'true']
                                        );
                                    } else {
                                        echo '<i class="unicon-arrow-up-right"></i>';
                                    }
                                    ?>
                                </span>
                            <?php endif; ?>
                        </<?php echo esc_attr($title_tag); ?>>

                        <?php if (!empty($item['category'])) : ?>
                            <span class="eel-prt-filter-category-pro"><?php echo esc_html($item['category']); ?></span>
                        <?php endif; ?>

                    </div>
                </div>

            </div>
            <?php
            $index++;
        }
    }

    $html = ob_get_clean();
    wp_send_json_success(['html' => $html]);
}

/************************************/
    // Ajax Add to Cart 
/************************************/
add_action('wp_ajax_easyel_ajax_add_to_cart', 'easyel_ajax_add_to_cart');
add_action('wp_ajax_nopriv_easyel_ajax_add_to_cart', 'easyel_ajax_add_to_cart');

function easyel_ajax_add_to_cart() {
    $product_id = intval($_POST['product_id']);
    $quantity   = intval($_POST['quantity']);

    if ($quantity < 1) {
        $quantity = 1;
    }

    WC()->cart->add_to_cart($product_id, $quantity);

    WC()->cart->calculate_totals();
    WC()->cart->maybe_set_cart_cookies();

    // Return WooCommerce fragments (mini cart, totals etc)
    WC_AJAX::get_refreshed_fragments();

    wp_die();
}


/*user and userrole global control*/

add_action(
    'easyel/userdata/source/control',
    'easyel_pro_register_user_source_controls'
);

function easyel_pro_register_user_source_controls( $widget ) {

    // Safety check
    if ( ! $widget instanceof \Elementor\Widget_Base ) {
        return;
    }

    $widget->add_control(
        'easyel_users',
        [
            'label'       => esc_html__( 'Include Users', 'easy-elements-pro' ),
            'type'        => 'easyel_autocomplete',
            'search'      => 'easyel_get_posts_by_query',
            'render'      => 'easyel_get_posts_title_by_id',
            'query_type'  => 'user_id',
            'multiple'    => true,
            'label_block' => true,
            'condition' => [
                'source_type' => 'user',
            ],
        ]
    );

    $widget->add_control(
        'easyel_exclude_users',
        [
            'label'       => esc_html__( 'Exclude Users', 'easy-elements-pro' ),
            'type'        => 'easyel_autocomplete',
            'search'      => 'easyel_get_posts_by_query',
            'render'      => 'easyel_get_posts_title_by_id',
            'query_type'  => 'user_id',
            'multiple'    => true,
            'label_block' => true,
            'condition' => [
                'source_type' => 'user',
            ],
        ]
    );

    $widget->add_control(
        'easyel_user_roles',
        [
            'label'       => esc_html__( 'Include User Roles', 'easy-elements-pro' ),
            'type'        => 'easyel_autocomplete',
            'search'      => 'easyel_get_posts_by_query',
            'render'      => 'easyel_get_posts_title_by_id',
            'query_type'  => 'user_role',
            'multiple'    => true,
            'label_block' => true,
            'condition' => [
                'source_type' => 'userrole',
            ],
        ]
    );

    $widget->add_control(
        'easyel_exclude_user_roles',
        [
            'label'       => esc_html__( 'Exclude User Roles', 'easy-elements-pro' ),
            'type'        => 'easyel_autocomplete',
            'search'      => 'easyel_get_posts_by_query',
            'render'      => 'easyel_get_posts_title_by_id',
            'query_type'  => 'user_role',
            'multiple'    => true,
            'label_block' => true,
            'condition' => [
                'source_type' => 'userrole',
            ],
        ]
    );
}


function easyel_get_user_ids_by_roles( $roles = [] ) {

    if ( empty( $roles ) ) {
        return [];
    }

    $users = get_users( [
        'role__in' => $roles,
        'fields'   => 'ID',
    ] );

    return ! empty( $users ) ? array_map( 'intval', $users ) : [];
}


/**
 * Apply user / role based author query args (PRO)
 *
 * @param array $args
 * @param array $settings
 * @return array
 */
function easyel_pro_apply_user_source_query( array $args, array $settings ) {

    // Include users
    if (
        isset( $settings['source_type'], $settings['easyel_users'] ) &&
        $settings['source_type'] === 'user' &&
        ! empty( $settings['easyel_users'] )
    ) {
        $args['author__in'] = array_map( 'intval', $settings['easyel_users'] );
    }

    // Exclude users
    if ( ! empty( $settings['easyel_exclude_users'] ) ) {
        $args['author__not_in'] = array_map( 'intval', $settings['easyel_exclude_users'] );
    }

    // Include roles
    if (
        isset( $settings['source_type'] ) &&
        $settings['source_type'] === 'userrole' &&
        ! empty( $settings['easyel_user_roles'] )
    ) {

        $user_ids = easyel_get_user_ids_by_roles(
            (array) $settings['easyel_user_roles']
        );

        if ( empty( $user_ids ) ) {
            $args['post__in'] = [ 0 ]; // no results
        } else {
            $args['author__in'] = $user_ids;
        }
    }

    // Exclude roles
    if ( ! empty( $settings['easyel_exclude_user_roles'] ) ) {

        $exclude_ids = easyel_get_user_ids_by_roles(
            (array) $settings['easyel_exclude_user_roles']
        );

        if ( ! empty( $exclude_ids ) ) {
            $args['author__not_in'] = $exclude_ids;
        }
    }

    // Prevent conflict
    if ( ! empty( $args['author__in'] ) && ! empty( $args['author__not_in'] ) ) {
        $args['author__in'] = array_diff(
            $args['author__in'],
            $args['author__not_in']
        );
    }

    return $args;
}


add_filter(
    'easyel/apply_user_source_query',
    'easyel_pro_apply_user_source_query',
    10,
    2
);


add_action(
    'after_plugin_row_easy-elements-pro/easy-elements-pro.php',
    function ( $plugin_file, $plugin_data, $status ) {

        if ( ! current_user_can( 'update_plugins' ) ) {
            return;
        }

        if ( ! class_exists( '\EasyElements_Elementor\Pro\Licenses\EasyelLicense' ) ) {
            return;
        }

        $license = \EasyElements_Elementor\Pro\Licenses\EasyelLicense::get_instance();

        if ( ! $license || ! $license->is_update_available_for_unlicensed_user() ) {
            return;
        }

        $live_version = $license->get_live_version();

        if ( ! $live_version ) {
            return;
        }

        $wp_list_table = _get_list_table( 'WP_Plugins_List_Table' );
        ?>
        <tr class="plugin-update-tr active">
            <td colspan="<?php echo esc_attr( $wp_list_table->get_column_count() ); ?>"
                class="plugin-update colspanchange">
                <div class="update-message notice inline notice-warning notice-alt">
                    <p>
                        <?php
                        printf(
                            'There is a new version of <strong>Easy Elements Pro</strong> available. ' .
                            '<a href="%s" class="thickbox">View version %s details</a>. ' .
                            '<em>Please activate your license to update.</em>',
                            esc_url(
                                self_admin_url(
                                    'index.php?edd_sl_action=view_plugin_changelog&plugin=easy-elements-pro&slug=easy-elements-pro&TB_iframe=true&width=772&height=911'
                                )
                            ),
                            esc_html( $live_version )
                        );
                        ?>
                    </p>
                </div>
            </td>
        </tr>
        <?php
    },
    10,
    3
);


add_action('admin_init', function () {

    if (empty($_GET['edd_sl_action']) || $_GET['edd_sl_action'] !== 'view_plugin_changelog') return;
    if (empty($_GET['slug']) || $_GET['slug'] !== 'easy-elements-pro') return;
    if (!current_user_can('update_plugins')) wp_die('No permission');

    $transient_key = 'easyel_remote_changelog';
    $changelog_html = get_transient($transient_key);

    if (false === $changelog_html) {

        $remote_url = 'https://wpeasyelements.com/changelog/';
        $response = wp_remote_get($remote_url, ['timeout' => 30, 'sslverify' => true]);

        if (is_wp_error($response)) {
            $changelog_html = '<p>Error fetching changelog: ' . esc_html($response->get_error_message()) . '</p>';
        } else {
            $body = wp_remote_retrieve_body($response);

            $dom = new DOMDocument();
            libxml_use_internal_errors(true);
            $dom->loadHTML($body);
            libxml_clear_errors();

            $xpath = new DOMXPath($dom);
            $nodes = $xpath->query("//div[contains(@class, 'easyel-changelog-group-pro')]");

            $changelog_html = '';
            foreach ($nodes as $node) {
                $changelog_html .= $dom->saveHTML($node);
            }

            set_transient($transient_key, $changelog_html, 12 * HOUR_IN_SECONDS);
        }
    }

    echo '<div class="wrap">';
    echo '<h2>Easy Elements Pro – Changelog</h2>';
    echo '<hr>';
    echo '<div class="easyel-changelog-wrapper" style="padding:10px; font-size:14px; line-height:1.6;">';
    echo $changelog_html;
    echo '</div>';
    echo '</div>';
    exit;

});


add_action( 'admin_head', function () {
    ?>
    <style>
        .easyel-changelog-wrapper {
            padding: 10px 15px;
            font-size: 14px;
            line-height: 1.6;
        }

        .easyel-changelog-group-item {
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e5e5e5;
        }

        .easyel-changelog-group-item h4 {
            margin: 0 0 8px;
            font-size: 15px;
            color: #23282d;
        }

        .easyel-changelog-group-item ul {
            margin-left: 18px;
        }

        .easyel-changelog-group-item li {
            margin-bottom: 4px;
        }
    </style>
    <?php
});


// reading progress bar pro filter code 
add_filter( 'easyel/reading_progressbar_should_show', 'easyel_pro_reading_progressbar_logic', 10, 3 );

function easyel_pro_reading_progressbar_logic( $should_show, $settings, $display_on ) {
    
    if ( $should_show ) {
        return $should_show;
    }

    $specific_pages = isset( $settings['reading_progressbar_specific_page'] ) ? (array) $settings['reading_progressbar_specific_page'] : [];

    if ( ! empty( $specific_pages ) ) {
        if ( is_page( $specific_pages ) ) {
            $should_show = true;
        }
       
        if ( ! $should_show && is_home() && in_array( get_option('page_for_posts'), $specific_pages ) ) {
            $should_show = true;
        }
      
        if ( ! $should_show && class_exists( 'WooCommerce' ) && is_shop() && in_array( get_option( 'woocommerce_shop_page_id' ), $specific_pages ) ) {
            $should_show = true;
        }
    }

    if ( ! $should_show ) {
        foreach ( $display_on as $condition ) {
            switch ( $condition ) {
                case 'all-posts':
                    if ( is_singular( 'post' ) ) $should_show = true;
                    break;
                case 'all-pages':
                    if ( is_page() && ! is_front_page() ) $should_show = true;
                    break;
                case 'all-pages-post':
                    if ( is_singular( [ 'post', 'page' ] ) ) $should_show = true;
                    break;
                case 'blog-page':
                    if ( is_home() ) $should_show = true;
                    break;
            }
            if ( $should_show ) break;
        }
    }

    return $should_show;
}