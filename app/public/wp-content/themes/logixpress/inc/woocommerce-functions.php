<?php
    /* All Functions for woocommerce
    -----------------------------------------*/
    /*-------------------------------------
    #. Theme supports for WooCommerce
    ---------------------------------------*/

    function logixpress_add_woocommerce_support() {
        add_theme_support('woocommerce');
        add_theme_support('wc-product-gallery-slider');
        add_theme_support('wc-product-gallery-zoom');
        add_theme_support('wc-product-gallery-lightbox');
    }
    add_action('after_setup_theme', 'logixpress_add_woocommerce_support');


    /* Shop hide default page title */
    function logixpress_wc_hide_page_title() {
        return false;
    }
    add_filter('woocommerce_show_page_title', 'logixpress_wc_hide_page_title');

    /**
     * Change number of related products output
     */ 
 
    add_filter( 'woocommerce_output_related_products_args', 'logixpress_related_products_args', 20 );
        function logixpress_related_products_args( $args ) {
        $args['posts_per_page'] = 3; // 4 related products
        $args['columns'] = 3; // arranged in 2 columns
        return $args;
    }
    function after_shop_loop_item_title() {
        return false;
    }

    /* Breadcrumb Remove Action*/
    remove_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', 20, 0);
    
    /* woocommerce sidebar remove */
    remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

    /* Product ID Name*/
    function logixpress_get_all_products_id_name() {
        $args = array(
            'posts_per_page' => -1,
            'post_type'      => array('product', 'product_variation'),
        );
        $products   = [];
        $Q_products = new WP_Query($args);
        $QP_product = $Q_products->posts;
        if (is_array($QP_product)) {
            foreach ($QP_product as $prod) {
                $products[$prod->ID] = get_the_title($prod->ID);
            }
        }
        return $products;
    }


    // Woocommerce checkout page

    add_filter('woocommerce_checkout_fields', 'logixpress_override_checkout_fields');
    function logixpress_override_checkout_fields($fields) {
        $fields['shipping']['shipping_first_name']['placeholder'] = esc_html__('First Name', 'logixpress');
        $fields['shipping']['shipping_last_name']['placeholder']  = esc_html__('Last Name', 'logixpress');
        $fields['billing']['billing_first_name']['placeholder']   = esc_html__('First Name', 'logixpress');
        $fields['billing']['billing_last_name']['placeholder']    = esc_html__('Last Name', 'logixpress');
        $fields['billing']['billing_company']['placeholder']      = esc_html__('Business Name', 'logixpress');
        $fields['billing']['billing_company']['label']            = esc_html__('Business Name', 'logixpress');
        $fields['shipping']['shipping_company']['placeholder']    = esc_html__('Company Name', 'logixpress');
        $fields['billing']['billing_email']['placeholder']        = esc_html__('Email Address', 'logixpress');
        $fields['billing']['billing_phone']['placeholder']        = esc_html__('Phone', 'logixpress');
        $fields['billing']['billing_state']['placeholder']        = esc_html__('State', 'logixpress');
        $fields['billing']['billing_city']['placeholder']         = esc_html__('City', 'logixpress');
        $fields['billing']['billing_postcode']['placeholder']     = esc_html__('Post Code', 'logixpress');
        return $fields;
    }


    