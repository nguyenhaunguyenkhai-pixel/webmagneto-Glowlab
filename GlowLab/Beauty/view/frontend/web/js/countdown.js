/* Đếm ngược đến lúc ưu đãi đầu tiên hết hạn; hết giờ thì ẩn cả khối. */
define([], function () {
    'use strict';

    return function (config, element) {
        var cells = {
                h: element.querySelector('[data-unit="h"]'),
                m: element.querySelector('[data-unit="m"]'),
                s: element.querySelector('[data-unit="s"]'),
                d: element.querySelector('[data-unit="d"]')
            },
            timer;

        function pad(number) {
            return (number < 10 ? '0' : '') + number;
        }

        function tick() {
            var left = Math.floor(config.end - Date.now() / 1000);

            if (left <= 0) {
                element.hidden = true;
                clearInterval(timer);
                return;
            }
            cells.d.textContent = pad(Math.floor(left / 86400));
            cells.h.textContent = pad(Math.floor(left % 86400 / 3600));
            cells.m.textContent = pad(Math.floor(left % 3600 / 60));
            cells.s.textContent = pad(left % 60);
        }

        timer = setInterval(tick, 1000);
        tick();
    };
});
