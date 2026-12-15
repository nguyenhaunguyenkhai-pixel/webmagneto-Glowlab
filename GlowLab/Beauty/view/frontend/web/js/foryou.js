define(['GlowLab_Beauty/js/storage', 'GlowLab_Beauty/js/score'], function (storage, recommend) {
    'use strict';

    return function (config, root) {
        var find = function (selector) {
                return root.querySelector(selector);
            },
            form = find('.gl-quiz'),
            intro = find('.gl-foryou__intro'),
            list = find('.gl-grid'),
            empty = find('.gl-foryou__empty'),
            note = find('.gl-foryou__note'),
            edit = find('[data-action="edit"]'),
            clear = find('[data-action="clear"]'),
            // Memory copy, so the section still works when storage is blocked.
            prefs = storage.getPrefs(),
            viewed = storage.getViewed();

        function el(tag, className, text) {
            var node = document.createElement(tag);

            node.className = className;
            if (text) {
                node.textContent = text;
            }
            return node;
        }

        function card(result) {
            var p = result.product,
                link = el('a', 'gl-card gl-card--product'),
                media = el('span', 'gl-card__media'),
                image = el('img', '');

            link.href = p.url;
            image.src = p.image;
            image.alt = '';
            media.appendChild(image);
            link.appendChild(media);
            link.appendChild(el('span', 'gl-card__title', p.name));
            link.appendChild(el('span', 'gl-card__reason', config.reasons[result.reason]));
            link.appendChild(el('span', 'gl-card__price', p.price));
            return link;
        }

        function render() {
            var known = Boolean(prefs) || viewed.length > 0,
                results = recommend(config.products, prefs, viewed);

            form.hidden = true;
            intro.hidden = known;
            list.hidden = !results.length;
            empty.hidden = !known || results.length > 0;
            note.hidden = !known;
            edit.hidden = !known;
            clear.hidden = !known;
            list.textContent = '';
            results.forEach(function (result) {
                list.appendChild(card(result));
            });
        }

        function checked(name) {
            return Array.prototype.map.call(form.querySelectorAll('input[name="' + name + '"]:checked'), function (i) {
                return i.value;
            });
        }

        function openQuiz() {
            form.reset();
            if (prefs) {
                form.querySelectorAll('input').forEach(function (input) {
                    input.checked = input.name === 'skin' ? Number(input.value) === prefs.skin :
                        input.name === 'concerns' ? prefs.concerns.indexOf(Number(input.value)) !== -1 :
                            prefs.cats.indexOf(input.value) !== -1;
                });
            }
            intro.hidden = true;
            form.hidden = false;
            form.querySelector('input').focus();
        }

        root.addEventListener('click', function (event) {
            var button = event.target.closest('[data-action]'),
                action = button && button.getAttribute('data-action');

            if (action === 'start' || action === 'edit') {
                openQuiz();
            } else if (action === 'cancel') {
                render();
            } else if (action === 'clear') {
                storage.clear();
                prefs = null;
                viewed = [];
                render();
            }
        });

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            prefs = {
                skin: Number(checked('skin')[0]),
                concerns: checked('concerns').map(Number),
                cats: checked('cats')
            };
            storage.setPrefs(prefs);
            render();
        });

        render();
        root.hidden = false;
    };
});
