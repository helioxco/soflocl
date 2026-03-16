(function ($) {
    "use strict";

    const initEelCarouselPopup = function ($scope) {
        const $galleryLinks = $scope.find('.eel-popup-link-carousel');
        const $lightbox = $scope.find('.eel-lightbox-carousel');
        const $lightboxImg = $lightbox.find('.eel-lightbox-image-carousel');
        let currentIndex = 0;

        if (!$galleryLinks.length) return;

        function updateLightboxImage(index) {
            currentIndex = index;
            const $targetLink = $galleryLinks.eq(currentIndex);
            const imgSrc = $targetLink.attr('href');
            
            $lightboxImg.attr('src', imgSrc);
        }

      
        $galleryLinks.off('click').on('click', function (e) {
            e.preventDefault();
            
            const index = parseInt($(this).attr('data-index')) || 0;
            updateLightboxImage(index);
            $lightbox.fadeIn(300).css('display', 'grid');
        });

        // Next Button
        $lightbox.find('.eel-next').off('click').on('click', function (e) {
            e.stopPropagation();
            let nextIndex = (currentIndex + 1) % $galleryLinks.length;
            updateLightboxImage(nextIndex);
        });

        // Previous Button
        $lightbox.find('.eel-prev').off('click').on('click', function (e) {
            e.stopPropagation();
            let prevIndex = (currentIndex - 1 + $galleryLinks.length) % $galleryLinks.length;
            updateLightboxImage(prevIndex);
        });

        // Close Button
        $lightbox.find('.eel-close').off('click').on('click', function () { 
            $lightbox.fadeOut(200); 
        });

      
        $(document).off('keydown.eelCarousel').on('keydown.eelCarousel', function (e) {
            if ($lightbox.is(':visible')) {
                if (e.key === "ArrowRight") $lightbox.find('.eel-next').click();
                if (e.key === "ArrowLeft") $lightbox.find('.eel-prev').click();
                if (e.key === "Escape") $lightbox.fadeOut(200);
            }
        });
    };

    $(window).on('elementor/frontend/init', function () {
        elementorFrontend.hooks.addAction(
            'frontend/element_ready/eel-image-carousel.default',
            initEelCarouselPopup
        );
    });

})(jQuery);