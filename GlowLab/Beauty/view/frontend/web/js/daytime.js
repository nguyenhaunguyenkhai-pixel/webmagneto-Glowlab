/**
 * Morning / Evening switch of the routine. The step numbers are CSS counters, so they follow by themselves.
 */
define([], function () {
    'use strict';

    return function (config, group) {
        var list = group.parentNode.querySelector('.gl-timeline');

        group.addEventListener('click', function (event) {
            var chosen = event.target.closest('[data-time]');

            if (!chosen) {
                return;
            }
            group.querySelectorAll('[data-time]').forEach(function (button) {
                button.setAttribute('aria-pressed', String(button === chosen));
            });
            list.classList.toggle('gl-timeline--am', chosen.getAttribute('data-time') === 'am');
        });
    };
});
