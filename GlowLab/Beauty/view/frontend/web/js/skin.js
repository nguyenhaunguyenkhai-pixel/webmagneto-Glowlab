/**
 * Estimates from the colour and brightness of a face picture, and a skin type suggestion. No DOM, no storage.
 * These are fixed rules, not a trained model and not a medical check.
 */
define([], function () {
    'use strict';

    // x, y, width, height as parts of the picture; they sit inside the oval the visitor lines up with.
    var ZONES = {
            forehead: [0.35, 0.20, 0.30, 0.10],
            nose: [0.44, 0.42, 0.12, 0.16],
            leftCheek: [0.25, 0.50, 0.14, 0.14],
            rightCheek: [0.61, 0.50, 0.14, 0.14]
        },
        SHINY = 60;

    function pixels(data, width, height, zone) {
        var list = [], x, y, i,
            right = Math.floor((zone[0] + zone[2]) * width),
            bottom = Math.floor((zone[1] + zone[3]) * height);

        for (y = Math.floor(zone[1] * height); y < bottom; y++) {
            for (x = Math.floor(zone[0] * width); x < right; x++) {
                i = (y * width + x) * 4;
                list.push([data[i], data[i + 1], data[i + 2]]);
            }
        }
        return list;
    }

    function light(p) {
        return 0.299 * p[0] + 0.587 * p[1] + 0.114 * p[2];
    }

    // A wide chroma range, so that darker and lighter tones both pass.
    function looksLikeSkin(p) {
        var y = light(p),
            cb = 128 - 0.169 * p[0] - 0.331 * p[1] + 0.5 * p[2],
            cr = 128 + 0.5 * p[0] - 0.419 * p[1] - 0.081 * p[2];

        return y > 40 && cr >= 133 && cr <= 183 && cb >= 75 && cb <= 130;
    }

    function mean(list, value) {
        return list.reduce(function (sum, p) {
            return sum + value(p);
        }, 0) / list.length;
    }

    function spread(list) {
        var average = mean(list, light);

        return Math.sqrt(mean(list, function (p) {
            return Math.pow(light(p) - average, 2);
        }));
    }

    function percent(value) {
        return Math.round(Math.max(0, Math.min(100, value)));
    }

    return {
        analyze: function (data, width, height) {
            var left = pixels(data, width, height, ZONES.leftCheek),
                right = pixels(data, width, height, ZONES.rightCheek),
                cheeks = left.concat(right),
                center = pixels(data, width, height, ZONES.forehead)
                    .concat(pixels(data, width, height, ZONES.nose)),
                all = cheeks.concat(center),
                brightness = mean(all, light),
                cheekLight = mean(cheeks, light),
                problem = null;

            if (brightness < 55) {
                problem = 'dark';
            } else if (brightness > 225) {
                problem = 'bright';
            } else if (all.filter(looksLikeSkin).length < all.length * 0.45) {
                problem = 'noskin';
            }

            return {
                problem: problem,
                // Forehead and nose spots clearly brighter than the cheeks.
                shine: percent(center.filter(function (p) {
                    return light(p) > cheekLight + 35;
                }).length / center.length * 200),
                // How much red leads green on the cheeks, relative to total brightness.
                redness: percent((mean(cheeks, function (p) {
                    return (p[0] - p[1]) / (p[0] + p[1] + p[2] + 1);
                }) - 0.07) * 800),
                // Each cheek on its own, so light from one side does not count as unevenness.
                evenness: percent(100 - (spread(left) + spread(right)) / 2 * 3)
            };
        },

        /**
         * @param {Number|null} shine null when no picture was used
         * @param {{after: String|null, sensitive: Boolean}} answers
         * @returns {{type: String, reason: String}|null}
         */
        suggest: function (shine, answers) {
            var shiny = shine !== null && shine >= SHINY;

            if (!answers.after) {
                return null;
            }
            if (answers.sensitive) {
                return {type: 'Sensitive', reason: 'sensitive'};
            }
            if (answers.after === 'oily') {
                return {type: 'Oily', reason: 'answer'};
            }
            if (answers.after === 'tzone') {
                return {type: 'Combination', reason: 'answer'};
            }
            if (shiny) {
                return {type: 'Combination', reason: 'shine'};
            }
            return {type: answers.after === 'tight' ? 'Dry' : 'Normal', reason: 'answer'};
        }
    };
});
