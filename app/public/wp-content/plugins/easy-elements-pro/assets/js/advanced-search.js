(function ($) {
    'use strict';

    function triggerSearch($wrap, paged = 1, replace = true) {
        let s = $wrap.find('.easyel-ee-asw-input').val().trim();
        let selectedId = $wrap.find('.easyel-asw-select').val() || '';
        let source = $wrap.data('source') || 'post';
        let resultsWrap = $wrap.find('.easyel-asw-results');
        let resultsList = $wrap.find('.easyel-asw-results-list');
        let container = resultsList.find('.easyel-search-result-list');
        let count = $wrap.find('.easyel-asw-results-count');
        let loadMoreBtn = $wrap.find('.easyel-asw-load-more');
        let loadingBar = $wrap.find('.easy-advanced-search-loadmore');
        let closeIcon = $wrap.find('.easyel-search-close');

        let enableContent = $wrap.data('enablecontent') || '';
        let enableThumb = $wrap.data('enablethumb') || '';
        let contentLimit = parseInt($wrap.data('contentlimit')) || 20;

        if ((s === '' || s.length < 3) && selectedId === '') {
            loadingBar.hide().removeClass('active');
            closeIcon.hide();
            resultsWrap.hide();
            container.empty();
            count.hide();
            loadMoreBtn.hide();
            return;
        }

        loadingBar.show().addClass('active');
        closeIcon.hide();

        $.ajax({
            url: easyel_ee_asw_ajax.ajax_url,
            method: 'POST',
            dataType: 'json',
            data: {
                action: 'easyel_ee_asw_search',
                nonce: easyel_ee_asw_ajax.nonce,
                s: s,
                source: source,
                post_type: $wrap.data('post-type') || 'post',
                taxonomy: $wrap.data('taxonomy') || '',
                selected_id: selectedId,
                paged: paged,
                per_page: $wrap.data('perpage') || '4'
            },
            beforeSend: function () {
                if (!replace) {
                    if (loadMoreBtn.length) {
                        loadMoreBtn.prop('disabled', true).addClass('loading').text('Loading...');
                    }
                } else {
                    loadMoreBtn.hide();
                }
            },
            success: function (res) {
                resultsWrap.show();

                if (res.success && res.data.results.length) {
                    let htmlAll = '';

                    $.each(res.data.results, function (i, item) {
                        htmlAll += '<div class="ee-asw-item">';
                        if (enableThumb === 'yes' && item.thumb) {
                            htmlAll += '<div class="ee-asw-thumb"><img src="' + item.thumb + '" alt=""></div>';
                        }

                        htmlAll += '<div class="ee-asw-meta">';
                        htmlAll += '<a class="ee-asw-title" href="' + item.link + '">' + item.title + '</a>';

                        if (enableContent === 'yes' && item.excerpt) {
                            let excerptText = item.excerpt.replace(/(<([^>]+)>)/gi, "");
                            if (excerptText.length > contentLimit) {
                                excerptText = excerptText.substring(0, contentLimit) + '...';
                            }
                            htmlAll += '<div class="ee-asw-excerpt">' + excerptText + '</div>';
                        }

                        htmlAll += '</div></div>';
                    });

                    if (replace) container.html(htmlAll);
                    else container.append(htmlAll);

                    if (count.length) count.text(res.data.total + ' results found').show();

                    let total = parseInt(res.data.total);
                    let paged = parseInt(res.data.paged);
                    let perPage = parseInt(res.data.per_page);

                    if (total > paged * perPage) {
                        loadMoreBtn.show().data('paged', paged);
                        loadMoreBtn.prop('disabled', false).removeClass('loading').text('Load More');
                    } else {
                        loadMoreBtn.hide();
                    }

                } else {
                    container.html('<div class="ee-asw-no-results">No results found.</div>');
                    loadMoreBtn.hide();
                }

            },
            error: function () {
                resultsWrap.show();
                container.html('<div class="ee-asw-no-results">AJAX Error</div>');
            },
            complete: function () {
                loadingBar.hide().removeClass('active');
                closeIcon.show();
            }
        });
    }

    $(document).on('keyup', '.easyel-ee-asw-input', function () {
        let $wrap = $(this).closest('.easyel-advanced-search-wrapper');
        let val = $(this).val().trim();
        let $loadingBar = $wrap.find('.easy-advanced-search-loadmore');
        let $closeIcon = $wrap.find('.easyel-search-close');
        let $resultsWrap = $wrap.find('.easyel-asw-results');

        if (val.length >= 3) {
            triggerSearch($wrap, 1, true);
        } else if (val === '') {
            $loadingBar.hide().removeClass('active');
            $closeIcon.show();
            $resultsWrap.show();
        }
    });

    $(document).on('change', '.easyel-asw-select', function () {
        let $wrap = $(this).closest('.easyel-advanced-search-wrapper');
        triggerSearch($wrap, 1, true);
        initCustomSelect(); 
    });

    $(document).on('click', '.easyel-search-close', function () {
        let $wrap = $(this).closest('.easyel-advanced-search-wrapper');

        $wrap.find('.easyel-ee-asw-input').val('');

        let $select = $wrap.find('.easyel-asw-select');
        $select.prop('selectedIndex', 0).trigger('change');

        let $customSelect = $wrap.find('.easy-custom-select');
        $customSelect.each(function () {
            let selElmnt = $(this).find('select')[0];
            let selectedDiv = $(this).find('.easy-select-selected');
            let itemsDiv = $(this).find('.easy-select-items div');

            if (selectedDiv.length) {
                selectedDiv.text(selElmnt.options[0].innerHTML);
            }

            itemsDiv.removeClass('easy-search-as-selected');
            itemsDiv.first().addClass('easy-search-as-selected'); 
        });

        // Hide results and loading
        $wrap.find('.easyel-asw-results').hide();
        $wrap.find('.easy-advanced-search-loadmore').hide().removeClass('active');
        $(this).hide();
    });


    $(document).on('click', '.easyel-asw-load-more', function (e) {
        e.preventDefault();
        let $wrap = $(this).closest('.easyel-advanced-search-wrapper');
        let currentPaged = $(this).data('paged') || 1;
        triggerSearch($wrap, currentPaged + 1, false);
    });

    $(document).on('click', '.easyel-asw-search-submit', function(e) {
        e.preventDefault();

        let $wrap = $(this).closest('.easyel-advanced-search-wrapper');
        let s = $wrap.find('.easyel-ee-asw-input').val().trim();
        let postType = $wrap.data('post-type') || 'post';
        let selectedValue = $wrap.find('.easyel-asw-select').val(); 
        let taxonomySlug = $wrap.data('taxonomy'); 

        var linkEnabled = $wrap.data('resultslinkenable'); 
        var linkTarget = $wrap.data('linktarget'); 

        if(linkEnabled !== 'yes'){
            triggerSearch($wrap, 1, true);
            return; 
        }

        // Determine base URL
        let redirectBase = '/';
        if (postType === 'product' && typeof easyel_ee_asw_ajax.shop_url !== 'undefined') {
            redirectBase = easyel_ee_asw_ajax.shop_url;
        }

        let url = new URL( redirectBase, window.location.origin );

        if (s) {
            url.searchParams.set('s', s);
        }

        if (postType !== 'post') {
            url.searchParams.set( 'post_type', postType );
        }

        if ( selectedValue ) {
            if ( $wrap.find('.easyel-asw-taxonomy-select').length && taxonomySlug ) {
                let selectedSlug = $wrap.find('.easyel-asw-select option:selected').data('slug');
                if (!selectedSlug) selectedSlug = selectedValue;
                url.searchParams.set(taxonomySlug, selectedSlug);
            } else if ( $wrap.find('.easyel-asw-posttype-select').length ) {
                url.searchParams.set('p', selectedValue);
            }
        }

        if( linkTarget === 'blank' ){
            window.open(url.href, '_blank');
        } else {
            window.location.href = url.href;
        }
    });


    function initCustomSelect() {
        $('.easy-custom-select').each(function(){
            var x = $(this)[0];
            var selElmnt = x.getElementsByTagName("select")[0];
            if ($(x).find('.easy-select-selected').length) return;

            // Selected div
            var a = document.createElement("DIV");
            a.setAttribute("class", "easy-select-selected");
            a.innerHTML = selElmnt.options[selElmnt.selectedIndex].innerHTML;
            x.appendChild(a);

            var b = document.createElement("DIV");
            b.setAttribute("class", "easy-select-items easy-search-select-hide");
           
            for (var j = 0; j < selElmnt.length; j++) { 
                var c = document.createElement("DIV");
                c.innerHTML = selElmnt.options[j].innerHTML;

                c.addEventListener("click", function(e){
                    var s = this.parentNode.parentNode.getElementsByTagName("select")[0];
                    var h = this.parentNode.previousSibling;
                    for (var i=0; i < s.length; i++){
                        if (s.options[i].innerHTML == this.innerHTML){
                            s.selectedIndex = i;
                            h.innerHTML = this.innerHTML;

                            var y = this.parentNode.getElementsByClassName("easy-search-as-selected");
                            for (var k=0; k < y.length; k++) y[k].removeAttribute("class");
                            this.setAttribute("class","easy-search-as-selected");

                            // trigger change for AJAX
                            $(s).trigger('change'); 
                            break;
                        }
                    }
                    h.click();
                });

                b.appendChild(c);
            }

            x.appendChild(b);

            a.addEventListener("click", function(e){
                e.stopPropagation();
                closeAllSelect(this);
                b.classList.toggle("easy-search-select-hide");
                this.classList.toggle("easy-select-arrow-active");
            });
        });
    }

    function closeAllSelect(elmnt) {
        var x = document.getElementsByClassName("easy-select-items");
        var y = document.getElementsByClassName("easy-select-selected");
        for (var i = 0; i < y.length; i++) {
            if (elmnt != y[i]) y[i].classList.remove("easy-select-arrow-active");
        }
        for (var i = 0; i < x.length; i++) {
            if (elmnt != x[i].previousSibling) x[i].classList.add("easy-search-select-hide");
        }
    }

    document.addEventListener("click", closeAllSelect);

    $(window).on('elementor/frontend/init', function() {
        elementorFrontend.hooks.addAction('frontend/element_ready/global', function($scope) {
            initCustomSelect();
        });
    });

    // Initialize on ready
    $(document).ready(function(){
        initCustomSelect();
    });

})(jQuery);
