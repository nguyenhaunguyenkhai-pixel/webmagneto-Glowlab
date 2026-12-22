/* Built-in chatbot: sends a topic or a question, shows the answer with links, products and topic buttons. */
define(['jquery'], function ($) {
    'use strict';

    return function (config, root) {
        var text = config.text,
            launch = root.querySelector('[data-role="launch"]'),
            panel = root.querySelector('.gl-bot__panel'),
            log = root.querySelector('[data-role="log"]'),
            form = root.querySelector('[data-role="form"]'),
            input = root.querySelector('[data-role="input"]'),
            started = false;

        function el(tag, className, content) {
            var node = document.createElement(tag);

            if (className) { node.className = className; }
            if (content) { node.textContent = content; }
            return node;
        }

        function scroll() {
            log.scrollTop = log.scrollHeight;
        }

        function say(who, message) {
            var box = el('div', 'gl-bot__msg gl-bot__msg--' + who);

            box.appendChild(el('p', '', message));
            log.appendChild(box);
            scroll();
            return box;
        }

        function chips(labels) {
            var row = el('div', 'gl-bot__chips');

            Object.keys(labels).forEach(function (key) {
                var button = el('button', 'gl-bot__chip', labels[key]);

                button.type = 'button';
                button.addEventListener('click', function () {
                    row.remove();
                    ask({topic: key}, labels[key]);
                });
                row.appendChild(button);
            });
            log.appendChild(row);
            scroll();
        }

        function render(data) {
            var box = say('bot', data.text);

            (data.links || []).forEach(function (link) {
                var a = el('a', 'gl-bot__link', link.label);

                a.href = link.url;
                if (/^https?:/.test(link.url) && link.url.indexOf(window.location.origin) !== 0) {
                    a.target = '_blank';
                    a.rel = 'noopener';
                }
                box.appendChild(a);
            });
            (data.products || []).forEach(function (product) {
                var a = el('a', 'gl-bot__product'),
                    img = el('img'),
                    info = el('span');

                a.href = product.url;
                img.src = product.image;
                img.alt = '';
                img.width = 48;
                img.height = 48;
                info.appendChild(el('b', '', product.name));
                info.appendChild(el('small', '', product.price));
                a.appendChild(img);
                a.appendChild(info);
                box.appendChild(a);
            });
            if (data.chips && data.chipLabels) {
                chips(data.chipLabels);
            }
            scroll();
        }

        function ask(params, shown) {
            var waiting;

            if (shown) { say('user', shown); }
            waiting = say('bot', text.wait);
            waiting.classList.add('is-wait');
            $.getJSON(config.url, params).done(function (data) {
                waiting.remove();
                render(data);
            }).fail(function () {
                waiting.remove();
                say('bot', text.failed);
            });
        }

        function open() {
            panel.hidden = false;
            launch.setAttribute('aria-expanded', 'true');
            root.classList.add('is-open');
            if (!started) {
                started = true;
                say('bot', text.greeting);
                chips(config.chips);
            }
            input.focus();
        }

        function close() {
            panel.hidden = true;
            launch.setAttribute('aria-expanded', 'false');
            root.classList.remove('is-open');
        }

        launch.addEventListener('click', function () { if (panel.hidden) { open(); } else { close(); } });
        root.querySelector('[data-role="close"]').addEventListener('click', close);
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !panel.hidden) { close(); launch.focus(); }
        });
        form.addEventListener('submit', function (event) {
            var value = input.value.trim();

            event.preventDefault();
            if (value === '') { return; }
            input.value = '';
            ask({q: value}, value);
        });
    };
});
