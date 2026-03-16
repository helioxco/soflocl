(function ($) {
    const EasyElementsTOC = function ($scope) {
        const widget = $scope.find('.easy-elements-toc-widget')[0];
        if (!widget) return;

        const body = widget.querySelector('.easy-elements-toc__body');
        const btnExpand = widget.querySelector('.easy-elements-expend');
        const btnCollapse = widget.querySelector('.easy-elements-collapse');

        const excludeSelector = widget.dataset.excludeSelector;
        const contentSelector = widget.dataset.contentSelector; // Get content selector
        const rawIcon = widget.dataset.bulletIcon;
        const headingNotfound = widget.dataset.headingNotfound;

        if (!body) return;

        if (btnExpand && btnCollapse) {
            const elementorElement = widget.closest('.elementor-element');
            const width = window.innerWidth;
            let shouldCollapse = false;

            if (elementorElement) {
                if (elementorElement.classList.contains('easyelements-toc--minimized-on-desktop') && width > 1024) {
                    shouldCollapse = true;
                } else if (elementorElement.classList.contains('easyelements-toc--minimized-on-tablet') && width >= 768 && width <= 1024) {
                    shouldCollapse = true;
                } else if (elementorElement.classList.contains('easyelements-toc--minimized-on-mobile') && width <= 767) {
                    shouldCollapse = true;
                }
            }

            body.style.transition = 'none'; 

            if (shouldCollapse) {
                widget.classList.add('toc-collapse');
                body.style.display = 'none';
                body.style.maxHeight = '0px';
                body.style.opacity = '0';
                btnCollapse.style.display = 'none';
                btnExpand.style.display = 'block';
            } else {
                widget.classList.remove('toc-collapse');
                body.style.display = 'block';
                body.style.maxHeight = 'none';
                body.style.opacity = '1';
                btnExpand.style.display = 'none';
                btnCollapse.style.display = 'block';
            }

            const expandBody = () => {
                body.style.display = 'block';
                const height = body.scrollHeight;
                body.style.maxHeight = '0px';
                body.style.opacity = '0';
                requestAnimationFrame(() => {
                    body.style.transition = 'max-height 0.5s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.4s ease-in-out';
                    body.style.maxHeight = height + 'px';
                    body.style.opacity = '1';
                });
                widget.classList.remove('toc-collapse');
                btnExpand.style.display = 'none';
                btnCollapse.style.display = 'block';
                setTimeout(() => {
                    if (!widget.classList.contains('toc-collapse')) {
                        body.style.maxHeight = 'none';
                        body.style.transition = 'none';
                    }
                }, 500);
            };

            const collapseBody = () => {
                const height = body.scrollHeight;
                body.style.maxHeight = height + 'px';
                body.style.opacity = '1';
                body.style.transition = 'max-height 0.5s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.4s ease-in-out';
                requestAnimationFrame(() => {
                    body.style.maxHeight = '0px';
                    body.style.opacity = '0';
                });
                widget.classList.add('toc-collapse');
                btnCollapse.style.display = 'none';
                btnExpand.style.display = 'block';
                setTimeout(() => {
                    if (widget.classList.contains('toc-collapse')) {
                        body.style.display = 'none';
                    }
                }, 500);
            };

            btnExpand.onclick = (e) => { e.preventDefault(); expandBody(); };
            btnCollapse.onclick = (e) => { e.preventDefault(); collapseBody(); };
        } else {
            body.style.display = 'block';
            body.style.maxHeight = 'none';
            body.style.opacity = '1';
        }

        //  TOC List Generation
        const includeTags = widget.dataset.includeTags || 'h1,h2,h3,h4,h5,h6';
        const list = widget.querySelector('.easy-elements-toc__list');
        if (!list) return;

        // Content Selector Logic

        let headings = [];
        const tags = includeTags.split(',').map(t => t.trim()).join(',');

        if (contentSelector && contentSelector.trim() !== "") {
            const containers = document.querySelectorAll(contentSelector);
            
            if (containers.length > 0) {
                containers.forEach(container => {
                    const foundHeadings = Array.from(container.querySelectorAll(tags));
                    headings = headings.concat(foundHeadings);
                });
                
                headings.sort((a, b) => {
                    return a.compareDocumentPosition(b) & Node.DOCUMENT_POSITION_FOLLOWING ? -1 : 1;
                });
            } else {
                headings = Array.from(document.body.querySelectorAll(tags));
            }
        } else {
            
            headings = Array.from(document.body.querySelectorAll(tags));
        }

        // Filtering Logic
        headings = headings.filter(h => {
           
            if (h.closest('.easy-elements-toc-widget')) return false; 

            if (h.closest('.easyel--elementor-template-mega-menu, .eel-nav-menu')) return false;

            if (h.offsetParent === null) return false;

            if (excludeSelector && excludeSelector.trim() !== "") {
                try {
                    if (h.matches(excludeSelector) || h.closest(excludeSelector)) {
                        return false;
                    }
                } catch (e) {
                    console.warn('Invalid exclude selector:', excludeSelector);
                }
            }

            const text = h.textContent?.trim();
            if (!text || text.length < 2) return false;

            return true;
        });



        if (headings.length === 0) {
           
            const noHeadingItem = document.createElement('li');
            noHeadingItem.className = 'easy-elements-toc__no-headings';
            noHeadingItem.textContent = headingNotfound;
            
            list.innerHTML = ''; 
            list.appendChild(noHeadingItem); 
            return; 
        }

        list.innerHTML = '';
        const isHierarchical = widget.classList.contains('easyel-hierarchical-enable');
        const parents = [list];
        const levels = [0];

        headings.forEach((heading, index) => {
            const level = parseInt(heading.tagName[1], 10);
            const anchorId = `easyel-toc-anchor-${index}`;

            // Create Menu Anchor
            if (!heading.previousElementSibling?.classList.contains('easyel-menu-anchor')) {
                const anchor = document.createElement('span');
                anchor.id = anchorId;
                anchor.className = 'easyel-menu-anchor';
                heading.parentNode.insertBefore(anchor, heading);
            }

            // Hierarchical Logic
            if (isHierarchical) {
                while (levels.length > 1 && (level === 1 || level <= levels[levels.length - 1])) {
                    parents.pop();
                    levels.pop();
                }
                if (level > levels[levels.length - 1]) {
                    const lastLi = parents[parents.length - 1].lastElementChild;
                    if (lastLi && levels.length > 1) {
                        let sub = lastLi.querySelector(':scope > ol');
                        if (!sub) {
                            sub = document.createElement('ol');
                            sub.className = 'easy-elements-toc__list';
                            lastLi.appendChild(sub);
                        }
                        parents.push(sub);
                        levels.push(level);
                    } else {
                        parents.push(parents[parents.length - 1]);
                        levels.push(level);
                    }
                }
            }

            const li = document.createElement('li');
            li.className = 'easy-elements-toc__item';
            
            const a = document.createElement('a');
            a.href = `#${anchorId}`;
            a.className = 'easy-elements-toc__link';

            //  BULLET ICON LOGIC (Inside Anchor for clickability)
            if (rawIcon) {
                const iconSpan = document.createElement('span');
                iconSpan.className = 'easy-elements-toc__icon-container';
                iconSpan.innerHTML = rawIcon; 
                li.appendChild(iconSpan);
            }

            let headingText = heading.textContent ? heading.textContent.replace(/\s+/g, ' ').trim() : "";

            if (headingText === "") {
                return;
            }

            const textNode = document.createTextNode(headingText);
            a.appendChild(textNode);

            li.appendChild(a);
            parents[parents.length - 1].appendChild(li);
        });

        // =========================
        // TOC ScrollSpy Active Item
        // =========================
        const tocLinks = widget.querySelectorAll('.easy-elements-toc__link');
        if (!tocLinks.length) return;

        const headingMap = [];

        tocLinks.forEach(link => {
            const id = link.getAttribute('href')?.replace('#', '');
            const anchor = document.getElementById(id);
            if (anchor) {
                headingMap.push({
                    link,
                    anchor
                });
            }
        });

        let activeLink = null;

        const setActiveLink = () => {
            let current = null;

            headingMap.forEach(item => {
                const rect = item.anchor.getBoundingClientRect();
                if (rect.top <= 120) {
                    current = item;
                }
            });

            if (current && activeLink !== current.link) {
                tocLinks.forEach(l => l.classList.remove('easyel-toc-is-active'));
                current.link.classList.add('easyel-toc-is-active');
                activeLink = current.link;
            }
        };

        window.addEventListener('scroll', () => {
            window.requestAnimationFrame(setActiveLink);
        });

        $(document).on('click', '.easy-elements-toc__link', function (e) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();

            const targetId = $(this).attr('href');
            const target = document.querySelector(targetId);
            if (!target) return;

            const offset = 100;
            const top = target.getBoundingClientRect().top + window.pageYOffset - offset;

            window.scrollTo({
                top: top,
                behavior: 'smooth'
            });
        });

    };

    $(window).on('elementor/frontend/init', function () {
        elementorFrontend.hooks.addAction('frontend/element_ready/global', EasyElementsTOC);
        if (elementorFrontend.isEditMode()) {
            elementorFrontend.hooks.addAction('panel/open_editor/widget/global', EasyElementsTOC);
        }
    });

})(jQuery);