(function($){
    "use strict";    

    $(document).on('click', '.eel-prt-filter-tab-link', function () {
        var $this = $(this);

        // Set active tab
        $('.eel-prt-filter-tab-link').removeClass('active');
        $this.addClass('active');

        var filterClass = $this.data('filter2');
        var category = '*';
        if (filterClass && filterClass !== '*') {
            category = filterClass.replace('.', '');
        }

        var wrapper  = $this.closest('.eel-prt-filter-tabs-wrapper');
        var settings = wrapper.data('settings');
        var $content = $('.eel-prt-filter-wrap-pro');

        // ---------- ADD loading state ----------
        $content.addClass('prt-filter-loading');

        $.ajax({
            url: eel_portfolio_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'eel_filter_portfolio_items',
                nonce: eel_portfolio_ajax.nonce,
                category: category,
                options: JSON.stringify(settings)
            },
            success: function (response) {
                if (response.success) {

                    // Fade out old items smoothly
                    $content.find('.eel-prt-filter-item-pro').fadeOut(150, function () {
                        $(this).remove(); // remove old items
                    });

                    // Insert new items
                    $content.html(response.data.html);

                    // Animate newly added items
                    $content.find('.eel-prt-filter-item-pro').css({
                        opacity: 0,
                        transform: 'translateY(12px) scale(0.95)'
                    }).animate({ opacity: 1, transform: 'translateY(0) scale(1)' }, {
                        duration: 400,
                        step: function(now, fx) {
                            if (fx.prop === 'transform') $(this).css('transform', fx.now);
                        },
                        complete: function() {
                            $content.removeClass('prt-filter-loading'); // remove loader
                        }
                    });
                } else {
                    $content.removeClass('prt-filter-loading'); // remove loader on failure
                }
            },
            error: function() {
                $content.removeClass('prt-filter-loading'); // remove loader on error
            }
        });
    });

})(jQuery);
