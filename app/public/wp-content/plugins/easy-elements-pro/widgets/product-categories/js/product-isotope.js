(function ($) {
    "use strict";

    function easyelInitIsotope($scope) {

        if (typeof elementorFrontend !== 'undefined' &&
            elementorFrontend.isEditMode && elementorFrontend.isEditMode()) {
            return;
        }

        var $grid = $scope.find('.easyel-product-categories.easyel-masonry .easyel-category-grid');
        if (!$grid.length) return;

        var gap     = parseInt($grid.data('gap')) || 15;
        var columns = parseInt($grid.data('columns')) || 3;

        var gridWidth = $grid.width();

        
        var colWidth = Math.floor(
            (gridWidth - ((columns - 1) * gap)) / columns
        );

        $grid.find('.easyel-category-item').css({
            marginBottom: gap + 'px',
            width: colWidth + 'px'
        });

        $grid.imagesLoaded(function () {

            $grid.isotope({
                itemSelector: '.easyel-category-item',
                layoutMode: 'masonry',
                masonry: {
                    gutter: gap,
                    columnWidth: colWidth
                }
            });

        });
    }

    // Elementor widget load 
    $(window).on('elementor/frontend/init', function () {
        elementorFrontend.hooks.addAction(
            'frontend/element_ready/eel-product-categories.default',
            easyelInitIsotope
        );
    });

})(jQuery);
