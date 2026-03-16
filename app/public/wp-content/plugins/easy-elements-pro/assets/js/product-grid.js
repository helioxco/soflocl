(function ($) {
    'use strict';

    $(document).on('click', '.easyel-pagination-area-main-wrappper button', function(e){
        e.preventDefault();

        let button = $(this);
        let page = button.data('page');
        let wrapper = button.closest('.easyel-woocommerce-product-grid');
        let productList = wrapper.find('ul.products');

        let settings = wrapper.data("settings");

        var filterSlug = null;

        if( $('.easyel-product-tab-link.active').length > 0 ) {
            let filter = $('.easyel-product-tab-link.active');
            filterSlug = filter.data("filter2").replace(".", "");
        }

        // if (wrapper.data('current-page') == page) return;


        /* ------------------------------------
        Detect column count dynamically
        ------------------------------------ */
        let firstProduct = productList.find('li.product').first();
        let productWidth = firstProduct.outerWidth(true);
        let wrapperWidth = productList.width();

        
        let productHeight = firstProduct.outerHeight();
        if (!productHeight || productHeight < 100) productHeight = 300; 

        let firstProductImg = productList.find('li.product').first().find('img');
        let imageHeight = firstProductImg.outerHeight() || 180; 

        let columns = Math.floor(wrapperWidth / productWidth);
        if (!columns || columns < 1) columns = 3; 

        /* ------------------------------------
        Generate full skeleton rows
        ------------------------------------ */
        let skeletonHTML = "";
        let columnCount = parseInt(settings.product_per_page) || 3;
        for (var i = 0; i < columnCount; i++) {  
            skeletonHTML += `
                <li class="product easyel-skeleton-item" style="height:${productHeight}px;">
                    <div class="easyel-skel-img" style="height:${imageHeight}px;"></div>
                    <div class="easyel-skel-line" style="width:85%;"></div>
                    <div class="easyel-skel-line" style="width:70%;"></div>
                    <div class="easyel-skel-line" style="width:60%;"></div>
                    <div class="easyel-skel-line short"></div>
                </li>
            `;
        }

        productList.html(skeletonHTML);

        /* ------------------------------------
        AJAX Request
        ------------------------------------ */
        $.ajax({
            url: easyel_product_grid_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'easyel_load_pagination_products',
                page: page,
                settings: wrapper.data('settings'),
                filterSlug,filterSlug,
                nonce: easyel_product_grid_ajax.nonce
            },

            beforeSend: function(){
                wrapper.addClass('easyel-loading');
            },

            success: function(response){

                wrapper.removeClass('easyel-loading');

                productList.html(response.products);
                wrapper.find('.easyel-pagination-area-main-wrappper')
                    .html(response.pagination);

                wrapper.data('current-page', response.page);
            }
        });

    });

    $(document).on('click', '.easyel-product-load-more-button button', function(e){
        e.preventDefault();

        var filterSlug = null;

        if( $('.easyel-product-tab-link.active').length > 0 ) {
            let filter = $('.easyel-product-tab-link.active');
            filterSlug = filter.data("filter2").replace(".", "");
        }

        var $button = $(this);
        var $wrapper = $button.closest('.easyel-woocommerce-product-grid');
        var $productList = $wrapper.find('ul.products');
        var page = parseInt($button.data('page') || 1);

        var settings = {};
        try {
            settings = JSON.parse($wrapper.attr('data-settings'));
        } catch (e) {
            console.error("Invalid JSON in data-settings", e);
        }

        /* ------------------------------------
        Detect columns (Correct Way)
        Count how many items in first row
        ------------------------------------ */
        var columns = 1;

        var $products = $productList.find('li.product');
        if ($products.length > 1) {

            var firstTop = $products.first().position().top;

            columns = $products.filter(function(){
                return $(this).position().top === firstTop;
            }).length;

            if (!columns || columns < 1) columns = 3;
        }

        /* ------------------------------------
        Create skeleton LI items (columns count)
        ------------------------------------ */
        var $skeletonWrapper = $('<div class="easyel-skeleton-temp"></div>');

        let columnCount = parseInt(settings.product_per_page) || 3;

        for (var i = 0; i < columnCount; i++) {
            $skeletonWrapper.append(`
                <li class="product easyel-skeleton-item">
                    <div class="easyel-skel-img"></div>
                    <div class="easyel-skel-line" style="width:85%;"></div>
                    <div class="easyel-skel-line" style="width:70%;"></div>
                    <div class="easyel-skel-line" style="width:60%;"></div>
                    <div class="easyel-skel-line short"></div>
                </li>
            `);
        }

        $productList.append($skeletonWrapper.html());

        /* ------------------------------------
        AJAX Request
        ------------------------------------ */
        $.ajax({
            url: easyel_product_grid_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'easyel_load_more_products',
                page: page + 1,
                settings: settings,
                filterSlug: filterSlug,
                nonce: easyel_product_grid_ajax.nonce
            },
            success: function(response){

                $productList.find('.easyel-skeleton-item').remove();

                if(response.products) {
                    $productList.append(response.products);
                }

                $wrapper.data('current-page', response.page);

                $button.data('page', response.page);

                if(response.page >= response.total_pages) {
                    $button.hide();
                }
            }
        });

    });


    $(document).on("click", ".easyel-product-tab-link", function (e) {
        e.preventDefault();

        let tab = $(this);
        let filterSlug = tab.data("filter2").replace(".", "");
        let wrapper = tab.closest(".easyel-woocommerce-product-grid");
        let productList = wrapper.find("ul.products");
        let settings = wrapper.data("settings");

        $(".easyel-product-tab-link").removeClass("active");
        tab.addClass("active");


        /* ------------------------------------
        Detect column count and product box height
        ------------------------------------ */
        let columnCount = parseInt(settings.product_per_page) || 3;

        let firstProduct = productList.find("li.product").first();
        let productHeight = firstProduct.outerHeight();
        if (!productHeight || productHeight < 100) productHeight = 300;

        let imageHeight = firstProduct.find("img").outerHeight() || 180;

        /* ------------------------------------
        STEP 1: Get Category total product Count
        ------------------------------------ */
        $.ajax({
            url: easyel_product_grid_ajax.ajax_url,
            type: "POST",
            data: {
                action: "easyel_filter_count",
                category: filterSlug,
                settings: settings,
                nonce: easyel_product_grid_ajax.nonce
            },

            success: function (countResponse) {

                let totalItems = parseInt(countResponse.total) || 1;

                if( filterSlug == '*') {
                    var skeletonCount = columnCount;
                } else {
                    var skeletonCount = totalItems >= columnCount ? columnCount : totalItems;
                }

                /* ------------------------------------
                Generate Skeleton HTML
                ------------------------------------ */
                let skeletonHTML = "";
                for (let i = 0; i < skeletonCount; i++) {
                    skeletonHTML += `
                        <li class="product easyel-skeleton-item" style="height:${productHeight}px;">
                            <div class="easyel-skel-img" style="height:${imageHeight}px;"></div>
                            <div class="easyel-skel-line" style="width:85%;"></div>
                            <div class="easyel-skel-line" style="width:70%;"></div>
                            <div class="easyel-skel-line" style="width:60%;"></div>
                            <div class="easyel-skel-line short"></div>
                        </li>
                    `;
                }

                productList.html(skeletonHTML);

                /* ------------------------------------
                STEP 4: Actual product load
                ------------------------------------ */
                $.ajax({
                    url: easyel_product_grid_ajax.ajax_url,
                    type: "POST",
                    data: {
                        action: "easyel_filter_products",
                        category: filterSlug,
                        settings: settings,
                        nonce: easyel_product_grid_ajax.nonce,
                    },

                    beforeSend: function () {
                        wrapper.addClass("easyel-loading");
                    },

                    success: function (response) {

                        wrapper.removeClass("easyel-loading");
                        productList.html(response.products);
                        wrapper.find(".easyel-pagination-area-main-wrappper").html(response.pagination);

                        wrapper.data('current-page', 1);
                        wrapper.find(".easyel-product-load-more-button button").data('page', 1);

                        if(totalItems <= parseInt(settings.product_per_page)) {
                            wrapper.find(".easyel-product-load-more-button button").hide();
                        } else {
                            wrapper.find(".easyel-product-load-more-button button").show();
                        }

                    }
                });

            }
        });
    });


    /*list view load more*/

    $(document).on('click', '.easyel-product-load-more-button-list button', function(e){-
        e.preventDefault();

        var $button = $(this);
        var $wrapper = $button.closest('.easyel-woocommerce-product-list');
        var $productList = $wrapper.find('ul.products');
        var page = parseInt($button.data('page') || 1);

        var settings = {};
        try {
            settings = JSON.parse($wrapper.attr('data-settings'));
        } catch (e) {
            console.error("Invalid JSON in data-settings", e);
        }

        /* ---- Detect columns ---- */
        var columns = 1;
        var $products = $productList.find('li.product');

        if ($products.length > 1) {
            var firstTop = $products.first().position().top;
            columns = $products.filter(function(){
                return $(this).position().top === firstTop;
            }).length;

            if (!columns || columns < 1) columns = 3;
        }

        /* ---- Skeleton Loader ---- */
        var $skeletonWrapper = $('<div class="easyel-skeleton-temp"></div>');

        let columnCount = parseInt(settings.product_per_page) || 3;

        for (var i = 0; i < columnCount; i++) {
            $skeletonWrapper.append(`
                <li class="product easyel-skeleton-item">
                    <div class="easyel-skel-img"></div>
                    <div class="easyel-skel-line" style="width:85%;"></div>
                    <div class="easyel-skel-line" style="width:70%;"></div>
                    <div class="easyel-skel-line" style="width:60%;"></div>
                    <div class="easyel-skel-line short"></div>
                </li>
            `);
        }

        $productList.append($skeletonWrapper.html());

        /* ---- AJAX Request ---- */
        $.ajax({
            url: easyel_product_grid_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'easyel_list_load_more_products',
                page: page + 1,
                nonce: easyel_product_grid_ajax.nonce,

                settings: settings
            },
            success: function(response){

                $productList.find('.easyel-skeleton-item').remove();

                if(response.products) {
                    $productList.append(response.products);
                }

                $wrapper.data('current-page', response.page);
                $button.data('page', response.page);

                if(response.page >= response.total_pages) {
                    $button.hide();
                }
            }
        });

    });


    /*quantity update*/
    
    jQuery(function($){

        // Quantity +
        $(document).on("click", ".easyel-button-wrapper-action .plus", function(){
            let input = $(this).closest(".easyel-quantity-edit").find(".easyel-qty-input");
            let val = parseInt(input.val()) || 1;
            input.val(val + 1).trigger("change");
        });

        // Quantity -
        $(document).on("click", ".easyel-button-wrapper-action .minus", function(){
            let input = $(this).closest(".easyel-quantity-edit").find(".easyel-qty-input");
            let val = parseInt(input.val()) || 1;
            if(val > 1){
                input.val(val - 1).trigger("change");
            }
        });

        // AJAX ADD TO CART
        $(document).on("click", ".easyel-add-to-cart-btn", function(e){
            e.preventDefault();

            let button = $(this);
            let product_id = button.data("product_id");
            let qty = button.closest(".easyel-cart-counter-action")
                            .find(".easyel-qty-input").val();

            $.ajax({
                type: "POST",
                url: wc_add_to_cart_params.ajax_url,
                data: {
                    action: "easyel_ajax_add_to_cart",
                    product_id: product_id,
                    quantity: qty,
                },
                beforeSend: function(){
                    button.addClass("loading");
                },
                success: function(response){

                    // Refresh Cart + Mini Cart
                    if (response.fragments) {
                        $.each(response.fragments, function (key, value) {
                            $(key).replaceWith(value);
                        });
                    }

                    $(document.body).trigger("added_to_cart");

                    button.removeClass("loading");
                }
            });
        });

    });



})(jQuery);
