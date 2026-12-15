/* Tet mode: shows the bar, remembers that it was closed, drops petals on the home hero, and
   switches the mode off in the browser once the end date has passed (cached pages cannot do that). */
define([], function () {
    'use strict';

    var KEY = 'glowlab-tet-bar-closed';

    function petals() {
        var hero = document.querySelector('.gl-hero'),
            quiet = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches,
            small = window.matchMedia && window.matchMedia('(max-width: 767px)').matches,
            box, i, petal;

        if (!hero || quiet || small) {
            return;
        }
        box = document.createElement('div');
        box.className = 'gl-petals';
        box.setAttribute('aria-hidden', 'true');
        for (i = 0; i < 14; i++) {
            petal = document.createElement('i');
            petal.style.left = (3 + i * 7) + '%';
            petal.style.animationDelay = (i * 0.9 % 7) + 's';
            petal.style.animationDuration = (8 + i % 5 * 1.5) + 's';
            petal.style.setProperty('--gl-sway', (i % 2 ? 1 : -1) * (20 + i * 3) + 'px');
            box.appendChild(petal);
        }
        hero.appendChild(box);
    }

    return function (config, bar) {
        var closed = false;

        if (Date.now() / 1000 > config.end) {
            document.body.classList.remove('gl-tet');
            return;
        }
        try {
            closed = window.sessionStorage.getItem(KEY) === '1';
        } catch (e) {
            closed = false;
        }
        bar.hidden = closed;
        bar.querySelector('.gl-tetbar__close').addEventListener('click', function () {
            bar.hidden = true;
            try {
                window.sessionStorage.setItem(KEY, '1');
            } catch (e) {
                /* private mode: the bar simply comes back on the next page */
            }
        });
        petals();
    };
});
