(function($){

    var initHotspots = function($scope) {
        var $wrapper = $scope.find('.easyel-aih-wrapper');
        if (!$wrapper.length) {
            return;
        }

        var getOffsets = function(pos){
            var map = {
                top:    { x: 0, y: 10 },
                bottom: { x: 0, y: -10 },
                left:   { x: 10, y: 0 },
                right:  { x: -10, y: 0 }
            };
            return map[pos] || map.top;
        };

        var getAnim = function(type, offset){
            var conf = {};
            if (type === 'fade') {
                conf.show = { autoAlpha: 0, x: offset.x, y: offset.y, scale: 1 };
                conf.to = { duration: 0.25, autoAlpha: 1, x: 0, y: 0, scale: 1, ease: 'power1.out' };
                conf.hide = { duration: 0.2, autoAlpha: 0, x: offset.x, y: offset.y, scale: 1, ease: 'power1.in' };
            } else if (type === 'slide') {
                conf.show = { autoAlpha: 0, x: offset.x * 1.5, y: offset.y * 1.5, scale: 1 };
                conf.to = { duration: 0.35, autoAlpha: 1, x: 0, y: 0, scale: 1, ease: 'power3.out' };
                conf.hide = { duration: 0.25, autoAlpha: 0, x: offset.x * 1.5, y: offset.y * 1.5, scale: 1, ease: 'power3.in' };
            } else if (type === 'bounce') {
                conf.show = { autoAlpha: 0, x: offset.x, y: offset.y, scale: 0.85 };
                conf.to = { duration: 0.45, autoAlpha: 1, x: 0, y: 0, scale: 1, ease: 'bounce.out' };
                conf.hide = { duration: 0.25, autoAlpha: 0, x: offset.x, y: offset.y, scale: 0.95, ease: 'power2.in' };
            } else { // zoom default
                conf.show = { autoAlpha: 0, x: offset.x, y: offset.y, scale: 0.9 };
                conf.to = { duration: 0.3, autoAlpha: 1, x: 0, y: 0, scale: 1, ease: 'power2.out' };
                conf.hide = { duration: 0.2, autoAlpha: 0, x: offset.x, y: offset.y, scale: 0.95, ease: 'power2.in' };
            }
            return conf;
        };

        $wrapper.find('.easyel-aih-hotspot').each(function(){
            var $hotspot = $(this);
            var $tooltip = $hotspot.find('.easyel-aih-tooltip');
            var trigger  = $hotspot.data('trigger') || 'click';
            var position = $tooltip.data('position') || 'top';
            var animation = $tooltip.data('animation') || 'zoom';

            var offset = getOffsets(position);
            var anim = getAnim(animation, offset);

            var showTooltip = function(){
                if (typeof gsap !== 'undefined') {
                    gsap.killTweensOf($tooltip[0]);
                    $tooltip.addClass('is-visible');
                    gsap.set($tooltip[0], anim.show);
                    gsap.to($tooltip[0], anim.to);
                } else {
                    $tooltip.addClass('is-visible');
                }
            };

            var hideTooltip = function(){
                if (typeof gsap !== 'undefined') {
                    gsap.killTweensOf($tooltip[0]);
                    gsap.to($tooltip[0], {
                        duration: anim.hide.duration,
                        autoAlpha: anim.hide.autoAlpha,
                        scale: anim.hide.scale,
                        x: anim.hide.x,
                        y: anim.hide.y,
                        ease: anim.hide.ease,
                        onComplete: function(){
                            $tooltip.removeClass('is-visible');
                        }
                    });
                } else {
                    $tooltip.removeClass('is-visible');
                }
            };

            if (trigger === 'hover') {
                $hotspot.on('mouseenter', function(){
                    showTooltip();
                }).on('mouseleave', function(){
                    hideTooltip();
                });
            } else {
                $hotspot.on('click', function(e){
                    e.stopPropagation();

                    var isVisible = $tooltip.hasClass('is-visible');

                    // Close other tooltips in this widget
                    $wrapper.find('.easyel-aih-tooltip.is-visible').each(function(){
                        var $t = $(this);
                        var tPosition = $t.data('position') || 'top';
                        var tOffset   = getOffsets(tPosition);
                        var tAnimType = $t.data('animation') || 'zoom';
                        var tAnimConf = getAnim(tAnimType, tOffset);
                        if (this !== $tooltip[0]) {
                            if (typeof gsap !== 'undefined') {
                                gsap.killTweensOf($t[0]);
                                gsap.to($t[0], {
                                    duration: tAnimConf.hide.duration,
                                    autoAlpha: tAnimConf.hide.autoAlpha,
                                    scale: tAnimConf.hide.scale,
                                    x: tAnimConf.hide.x,
                                    y: tAnimConf.hide.y,
                                    ease: tAnimConf.hide.ease,
                                    onComplete: function(){
                                        $t.removeClass('is-visible');
                                    }
                                });
                            } else {
                                $t.removeClass('is-visible');
                            }
                        }
                    });

                    if (!isVisible) {
                        showTooltip();
                    } else {
                        hideTooltip();
                    }
                });
            }
        });

        // Close all tooltips when clicking outside
        $(document).off('click.easyelAih').on('click.easyelAih', function(){
            $('.easyel-aih-tooltip.is-visible').each(function(){
                var $t = $(this);
                var tPosition = $t.data('position') || 'top';
                var tAnim = $t.data('animation') || 'zoom';
                var tOffset   = getOffsets(tPosition);
                var tConf = getAnim(tAnim, tOffset);
                if (typeof gsap !== 'undefined') {
                    gsap.killTweensOf($t[0]);
                    gsap.to($t[0], {
                        duration: tConf.hide.duration,
                        autoAlpha: tConf.hide.autoAlpha,
                        scale: tConf.hide.scale,
                        x: tConf.hide.x,
                        y: tConf.hide.y,
                        ease: tConf.hide.ease,
                        onComplete: function(){
                            $t.removeClass('is-visible');
                        }
                    });
                } else {
                    $t.removeClass('is-visible');
                }
            });
        });

        // Prevent closing when clicking inside tooltip
        $wrapper.find('.easyel-aih-tooltip').on('click', function(e){
            e.stopPropagation();
        });
    };

    $(window).on('elementor/frontend/init', function(){
        elementorFrontend.hooks.addAction(
            'frontend/element_ready/easyel-image-hotspot.default',
            initHotspots
        );
    });

})(jQuery);
