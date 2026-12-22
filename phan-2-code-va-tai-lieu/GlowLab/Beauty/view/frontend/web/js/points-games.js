/* Reward points page: daily check-in, lucky wheel animation and the invite link. */
define(['jquery'], function ($) {
    'use strict';

    return function (config, root) {
        var text = config.text,
            slice = 360 / config.wheel.length,
            turns = 0;

        function note(role, message, bad) {
            var el = root.querySelector('[data-role="' + role + '"]');

            if (el) {
                el.textContent = message;
                el.classList.toggle('is-bad', !!bad);
            }
        }

        function balance(value) {
            var el = root.querySelector('[data-role="balance"]');

            if (el && typeof value !== 'undefined') {
                el.textContent = value;
            }
        }

        function post(url, form) {
            return $.ajax({url: url, type: 'POST', dataType: 'json', data: {form_key: form.elements.form_key.value}});
        }

        function strip(cycle) {
            root.querySelectorAll('[data-role="streak"] li').forEach(function (item, index) {
                item.classList.toggle('is-done', index < cycle);
            });
        }

        // Paint the wheel: one coloured slice per prize, the prize number inside it.
        var disc = root.querySelector('[data-role="wheel"]');

        if (disc) {
            var colours = ['#F6DCD6', '#FFFFFF'], stops = [];

            config.wheel.forEach(function (_, index) {
                stops.push(colours[index % 2] + ' ' + (index * slice) + 'deg ' + ((index + 1) * slice) + 'deg');
            });
            disc.style.background = 'conic-gradient(' + stops.join(',') + ')';
            disc.querySelectorAll('.gl-wheel__label').forEach(function (label, index) {
                label.style.transform = 'rotate(' + (index * slice + slice / 2) + 'deg)';
            });
        }

        $(root).on('submit', '[data-role="checkin-form"]', function (event) {
            var form = event.currentTarget,
                button = form.querySelector('button');

            event.preventDefault();
            button.disabled = true;
            post(config.checkinUrl, form).done(function (data) {
                note('checkin-note', data.message, !data.ok);
                balance(data.balance);
                strip(data.cycle);
                if (data.checked_in) {
                    button.firstElementChild.textContent = text.checked;
                    $(document).trigger('glowlab:daily-changed');
                } else {
                    button.disabled = false;
                }
            }).fail(function () {
                note('checkin-note', text.error, true);
                button.disabled = false;
            });
        });

        $(root).on('submit', '[data-role="spin-form"]', function (event) {
            var form = event.currentTarget,
                button = form.querySelector('button');

            event.preventDefault();
            button.disabled = true;
            post(config.spinUrl, form).done(function (data) {
                if (!data.ok) {
                    note('spin-note', data.message, true);
                    button.firstElementChild.textContent = text.spun;
                    return;
                }
                // Land the middle of the winning slice under the pointer (at the top).
                turns += 1;
                disc.style.transition = 'transform 4.2s cubic-bezier(.12,.7,.1,1)';
                disc.style.transform = 'rotate(' + (turns * 1800 - (data.slice * slice + slice / 2)) + 'deg)';
                window.setTimeout(function () {
                    note('spin-note', data.message);
                    balance(data.balance);
                    button.firstElementChild.textContent = text.spun;
                    $(document).trigger('glowlab:daily-changed');
                }, 4300);
            }).fail(function () {
                note('spin-note', text.error, true);
                button.disabled = false;
            });
        });

        $(root).on('click', '[data-role="invite-copy"]', function () {
            var input = root.querySelector('[data-role="invite-link"]');

            input.select();
            function done() { note('invite-note', text.copied); }
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(input.value).then(done);
            } else {
                try { document.execCommand('copy'); done(); } catch (e) { /* ignore */ }
            }
        });
    };
});
