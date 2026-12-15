define([], function () {
    'use strict';

    var KEY = 'glowlab-voucher-day',
        DELAY = 2500;

    return function (config, dialog) {
        var today = new Date().toDateString(),
            code = dialog.querySelector('[data-code]').textContent.trim(),
            copy = dialog.querySelector('[data-copy]'),
            seen;

        // Older browsers without <dialog> simply do not get the popup.
        if (!dialog.showModal) {
            return;
        }
        try {
            seen = window.localStorage.getItem(KEY);
        } catch (e) {
            return;
        }
        if (seen === today) {
            return;
        }

        dialog.addEventListener('click', function (event) {
            // A click on the backdrop targets the dialog itself.
            if (event.target === dialog || event.target.closest('[data-close]')) {
                dialog.close();
            }
        });
        copy.addEventListener('click', function () {
            navigator.clipboard.writeText(code).then(function () {
                copy.textContent = copy.getAttribute('data-copied');
            });
        });

        window.setTimeout(function () {
            dialog.showModal();
            window.localStorage.setItem(KEY, today);
        }, DELAY);
    };
});
