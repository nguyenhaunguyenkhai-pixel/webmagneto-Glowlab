/*
 * Storefront extras (round 29):
 *  - "-21%" badge next to a struck-through old price
 *  - a copy button next to coupon codes
 *  - a "Buy now" button on the product page
 *  - search box suggestions (popular words and products)
 * Round 30: smaller currency sign, sections that fade in on scroll, the product picture flying to the cart.
 */
define(['jquery'], function ($) {
    'use strict';

    var CODE = /\b(GLOWTET|GLOWNEW|GLP-[A-Z0-9]{6,10})\b/;
    var ICON = '<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" ' +
        'stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="11" height="11" rx="2"/>' +
        '<path d="M5 15V6a2 2 0 0 1 2-2h9"/></svg>';
    var TICK = '<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" ' +
        'stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>';

    return function (config) {
        var text = config.text;

        /* ---- sale badge ---- */
        function badges(root) {
            root.querySelectorAll('.price-box').forEach(function (box) {
                var oldEl = box.querySelector('.old-price [data-price-amount]'),
                    newEl = null,
                    before = oldEl ? parseFloat(oldEl.getAttribute('data-price-amount')) : 0,
                    now = 0,
                    badge = box.querySelector('.gl-off'),
                    percent;

                box.querySelectorAll('[data-price-amount]').forEach(function (el) {
                    if (!newEl && !el.closest('.old-price')) { newEl = el; }
                });
                now = newEl ? parseFloat(newEl.getAttribute('data-price-amount')) : 0;
                percent = before > 0 && now > 0 && now < before ? Math.round((1 - now / before) * 100) : 0;

                if (!percent) {
                    if (badge) { badge.remove(); }
                    return;
                }
                if (!badge) {
                    badge = document.createElement('span');
                    badge.className = 'gl-off';
                    box.appendChild(badge);
                }
                if (badge.textContent !== '-' + percent + '%') {
                    badge.textContent = '-' + percent + '%';
                }
            });
        }

        /* ---- copy buttons ---- */
        function copyText(value, done) {
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(value).then(done, function () { fallback(value, done); });
            } else {
                fallback(value, done);
            }
        }

        function fallback(value, done) {
            var area = document.createElement('textarea');

            area.value = value;
            area.setAttribute('readonly', '');
            area.style.cssText = 'position:fixed;top:-100px;opacity:0';
            document.body.appendChild(area);
            area.select();
            try { document.execCommand('copy'); done(); } catch (e) { /* ignore */ }
            area.remove();
        }

        function decorate(root) {
            var walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, {
                    acceptNode: function (node) {
                        var parent = node.parentElement;

                        if (!parent || !CODE.test(node.nodeValue) ||
                            parent.closest('script, style, textarea, input, button, .gl-copywrap, [data-no-copy], .nav-sections')) {
                            return NodeFilter.FILTER_REJECT;
                        }
                        return NodeFilter.FILTER_ACCEPT;
                    }
                }),
                nodes = [];

            while (walker.nextNode()) { nodes.push(walker.currentNode); }
            nodes.forEach(function (node) {
                var match = CODE.exec(node.nodeValue),
                    code = match[1],
                    after = node.splitText(match.index + code.length),
                    mid = node.splitText(match.index),
                    wrap = document.createElement('span'),
                    button = document.createElement('button');

                wrap.className = 'gl-copywrap';
                mid.parentNode.insertBefore(wrap, mid);
                wrap.appendChild(mid);
                button.type = 'button';
                button.className = 'gl-copy';
                button.innerHTML = ICON;
                button.setAttribute('aria-label', text.copy + ': ' + code);
                button.title = text.copy;
                button.addEventListener('click', function (event) {
                    event.preventDefault();
                    event.stopPropagation();
                    copyText(code, function () {
                        button.innerHTML = TICK;
                        button.classList.add('is-done');
                        button.title = text.copied;
                        wrap.setAttribute('data-copied', text.copied);
                        window.setTimeout(function () {
                            button.innerHTML = ICON;
                            button.classList.remove('is-done');
                            button.title = text.copy;
                            wrap.removeAttribute('data-copied');
                        }, 1800);
                    });
                });
                wrap.appendChild(button);
                void after;
            });
        }

        /* ---- Buy now on the product page ---- */
        function buyNow() {
            var form = document.getElementById('product_addtocart_form'),
                add = document.getElementById('product-addtocart-button'),
                button;

            if (!form || !add || form.querySelector('.gl-buynow')) {
                return;
            }
            button = document.createElement('button');
            button.type = 'button';
            button.className = 'action gl-buynow gl-buynow--page';
            button.innerHTML = '<span></span>';
            button.firstChild.textContent = text.buyNow;
            add.parentNode.insertBefore(button, add.nextSibling);
            button.addEventListener('click', function () {
                var valid = true,
                    input;

                if ($.fn.validation) {
                    valid = $(form).validation('isValid');
                }
                if (!valid) {
                    return;
                }
                input = form.querySelector('input[name="return_url"]');
                if (!input) {
                    input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'return_url';
                    form.appendChild(input);
                }
                input.value = config.checkoutUrl;
                // A plain submit skips the Ajax handler, so the server can send the visitor on to checkout.
                HTMLFormElement.prototype.submit.call(form);
            });
        }

        /* ---- search suggestions ---- */
        function suggestions() {
            var input = document.getElementById('search'),
                box,
                timer,
                last = null,
                form = document.getElementById('search_mini_form');

            if (!input || !form) {
                return;
            }
            box = document.createElement('div');
            box.className = 'gl-suggest';
            box.hidden = true;
            form.appendChild(box);

            function esc(value) {
                var span = document.createElement('span');

                span.textContent = value;
                return span.innerHTML;
            }

            function tiles(products) {
                return '<ul class="gl-suggest__items">' + products.map(function (p) {
                    return '<li><a href="' + esc(p.url) + '"><img src="' + esc(p.image) + '" alt="" loading="lazy" width="56" height="56">' +
                        '<span class="gl-suggest__name">' + esc(p.name) + '</span>' +
                        '<span class="gl-suggest__price">' + esc(p.price) + '</span></a></li>';
                }).join('') + '</ul>';
            }

            function render(data, query) {
                var html = '';

                if (data.words && data.words.length) {
                    html += '<p class="gl-suggest__title">' + esc(text.popular) + '</p><ul class="gl-suggest__words">' +
                        data.words.map(function (word) {
                            return '<li><a href="' + esc(config.searchUrl + encodeURIComponent(word)) + '">' + esc(word) + '</a></li>';
                        }).join('') + '</ul>';
                }
                html += '<p class="gl-suggest__title">' + esc(query ? text.results : text.forYou) + '</p>';
                html += data.products.length ? tiles(data.products) : '<p class="gl-suggest__none">' + esc(text.none) + '</p>';
                if (query && data.products.length) {
                    html += '<p class="gl-suggest__all"><a href="' + esc(config.searchUrl + encodeURIComponent(query)) + '">' +
                        esc(text.all) + ' &rarr;</a></p>';
                }
                box.innerHTML = html;
                box.hidden = false;
            }

            function load() {
                var query = input.value.trim();

                if (query !== '' && query.length < 2) {
                    box.hidden = true;
                    return;
                }
                if (query === last && !box.hidden) {
                    return;
                }
                last = query;
                $.getJSON(config.suggestUrl, {q: query}).done(function (data) {
                    if (input.value.trim() === query && document.activeElement === input) {
                        render(data, query);
                    }
                });
            }

            config.searchUrl = form.getAttribute('action') + '?q=';
            input.addEventListener('focus', load);
            input.addEventListener('click', load);
            input.addEventListener('input', function () {
                window.clearTimeout(timer);
                timer = window.setTimeout(load, 250);
            });
            document.addEventListener('click', function (event) {
                if (!form.contains(event.target)) {
                    box.hidden = true;
                    last = null;
                }
            });
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    box.hidden = true;
                    last = null;
                }
            });
        }

        /* ---- invite link: ?ref=GLxxxx is kept for 30 days and paid when the visitor creates an account ---- */
        function invite() {
            var match = /[?&]ref=(GL[0-9A-Za-z]{2,8})(?:&|$)/.exec(window.location.search);

            if (match) {
                document.cookie = 'gl_ref=' + match[1].toUpperCase() + '; max-age=' + (30 * 86400) + '; path=/; SameSite=Lax';
            }
        }


        /* ---- round 30: "473.400 ₫" -> "473.400 <small>₫</small>" ---- */
        function currency(root) {
            root.querySelectorAll('.price').forEach(function (el) {
                var text = el.textContent;

                if (el.querySelector('.gl-cur') || el.children.length || !/\s?₫$/.test(text) ||
                    el.closest('[data-bind], .block-minicart, .opc-wrapper, .opc-sidebar, .cart-summary')) {
                    return;
                }
                el.textContent = text.replace(/\s?₫$/, '');
                el.insertAdjacentHTML('beforeend', '<span class="gl-cur">\u00a0₫</span>');
            });
        }

        var still = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        /* ---- round 30: sections and product cards fade in once as they scroll into view ---- */
        function reveal() {
            var items;

            if (still || !('IntersectionObserver' in window)) {
                return;
            }
            items = document.querySelectorAll('.gl-section, .gl-empty-suggest, .products-grid .product-item');
            if (!items.length) {
                return;
            }
            var seen = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-in');
                        seen.unobserve(entry.target);
                    }
                });
            }, {rootMargin: '0px 0px -8% 0px'});

            items.forEach(function (el, i) {
                var box = el.getBoundingClientRect();

                // Whatever is already on screen stays as it is; only what lies below fades in.
                if (box.top < window.innerHeight) {
                    return;
                }
                el.classList.add('gl-reveal');
                el.style.transitionDelay = (el.classList.contains('product-item') ? (i % 4) * 60 : 0) + 'ms';
                seen.observe(el);
            });
        }

        /* ---- round 30: the product picture flies to the cart after "Add to cart" ---- */
        function flyToCart() {
            $(document).on('ajax:addToCart', function (event, data) {
                var form = data && data.form ? $(data.form).get(0) : null,
                    card = form ? form.closest('.product-item, .product-info-main, .column.main') : null,
                    img = null,
                    cart = document.querySelector('.minicart-wrapper .action.showcart'),
                    from, to, ghost;

                if (still || !card || !cart) {
                    return;
                }
                img = card.querySelector('.product-image-photo') ||
                    document.querySelector('.fotorama__stage__frame.fotorama__active img, .gallery-placeholder img');
                if (!img) {
                    return;
                }
                from = img.getBoundingClientRect();
                to = cart.getBoundingClientRect();
                if (!from.width) {
                    return;
                }
                ghost = img.cloneNode();
                ghost.removeAttribute('loading');
                ghost.className = 'gl-fly';
                ghost.style.cssText = 'left:' + from.left + 'px;top:' + from.top + 'px;width:' + from.width + 'px;height:' + from.height + 'px';
                document.body.appendChild(ghost);
                window.requestAnimationFrame(function () {
                    var scale = 28 / from.width;

                    ghost.style.transform = 'translate(' + (to.left + to.width / 2 - from.left - from.width / 2) + 'px,' +
                        (to.top + to.height / 2 - from.top - from.height / 2) + 'px) scale(' + scale + ')';
                    ghost.style.opacity = '.35';
                });
                window.setTimeout(function () {
                    ghost.remove();
                    cart.classList.add('gl-bump');
                    window.setTimeout(function () { cart.classList.remove('gl-bump'); }, 450);
                }, 720);
            });
        }

        invite();
        badges(document);
        currency(document);
        reveal();
        flyToCart();
        decorate(document.body);
        buyNow();
        suggestions();

        // Prices and the popup appear after the first paint (variants change a price, the voucher popup opens late).
        var pending = null;

        new MutationObserver(function () {
            window.clearTimeout(pending);
            pending = window.setTimeout(function () {
                badges(document);
                currency(document);
                decorate(document.body);
                buyNow();
            }, 150);
        }).observe(document.body, {childList: true, subtree: true, characterData: false});
    };
});
