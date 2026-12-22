define(['Magento_Customer/js/customer-data'], function (customerData) {
    'use strict';

    return function (config, root) {
        var toggle = root.querySelector('.gl-contact__toggle');

        /* Small compare and wish list icons show how many items are waiting. */
        function count(role, number) {
            var badge = root.querySelector('[data-role="' + role + '"]');

            if (badge) {
                badge.textContent = number > 99 ? '99+' : String(number);
                badge.hidden = !(number > 0);
            }
        }

        customerData.get('compare-products').subscribe(function (data) {
            count('compare-count', parseInt(data && data.count, 10) || 0);
        });
        customerData.get('wishlist').subscribe(function (data) {
            count('wishlist-count', parseInt(data && data.counter, 10) || ((data && data.items) || []).length);
        });
        count('compare-count', parseInt((customerData.get('compare-products')() || {}).count, 10) || 0);
        count('wishlist-count', parseInt((customerData.get('wishlist')() || {}).counter, 10)
            || ((customerData.get('wishlist')() || {}).items || []).length);

        /* A red dot on the gift icon while today's check-in or wheel is waiting (or the visitor is not signed in). */
        function daily(data) {
            var dot = root.querySelector('[data-role="daily-dot"]');

            if (dot) {
                dot.hidden = !(data && (data.logged_in === false || data.pending > 0));
            }
        }

        customerData.get('glowlab_daily').subscribe(daily);
        daily(customerData.get('glowlab_daily')());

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
