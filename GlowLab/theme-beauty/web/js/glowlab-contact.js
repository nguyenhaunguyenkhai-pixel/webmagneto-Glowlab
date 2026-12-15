define([], function () {
    'use strict';

    return function (config, root) {
        var toggle = root.querySelector('.gl-contact__toggle');

        function show(name) {
            root.querySelectorAll('.gl-contact__panel').forEach(function (panel) {
                panel.hidden = panel.getAttribute('data-name') !== name;
            });
            root.querySelectorAll('[data-panel]').forEach(function (button) {
                button.setAttribute('aria-expanded', String(button.getAttribute('data-panel') === name));
            });
        }

        function close() {
            show(null);
            root.classList.remove('is-open');
            toggle.setAttribute('aria-expanded', 'false');
        }

        root.addEventListener('click', function (event) {
            var button = event.target.closest('[data-panel]');

            if (button) {
                show(button.getAttribute('aria-expanded') === 'true' ? null : button.getAttribute('data-panel'));
            } else if (event.target.closest('.gl-contact__toggle')) {
                if (root.classList.contains('is-open')) {
                    close();
                } else {
                    root.classList.add('is-open');
                    toggle.setAttribute('aria-expanded', 'true');
                }
            }
        });
        document.addEventListener('click', function (event) {
            if (!root.contains(event.target)) {
                close();
            }
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                close();
            }
        });
    };
});
