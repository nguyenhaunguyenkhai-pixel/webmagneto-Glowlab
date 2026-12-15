/**
 * Scores products against a visitor's answers and viewed products. No DOM, no storage.
 */
define([], function () {
    'use strict';

    var LIMIT = 4;

    function shared(a, b) {
        return a.filter(function (x) {
            return b.indexOf(x) !== -1;
        }).length;
    }

    return function (products, prefs, viewed) {
        var seen = (viewed || []).map(function (sku) {
                return products.filter(function (p) {
                    return p.sku === sku;
                })[0];
            }).filter(Boolean),
            results = [];

        products.forEach(function (product, order) {
            var score = 0, concern = 0, skin = false, wanted = false, self = false;

            if (prefs) {
                if (prefs.skin && product.skin.length) {
                    if (product.skin.indexOf(prefs.skin) === -1) {
                        return;
                    }
                    skin = true;
                    score += 3;
                }
                concern = shared(product.concerns, prefs.concerns);
                score += 2 * concern;
                wanted = prefs.cats.indexOf(product.cat) !== -1;
            }

            seen.forEach(function (other) {
                if (other.sku === product.sku) {
                    self = true;
                    score += 1;
                    return;
                }
                score += (other.cat === product.cat ? 1 : 0) + shared(other.concerns, product.concerns);
            });

            if (score > 0 || wanted) {
                results.push({
                    product: product,
                    score: score,
                    wanted: wanted,
                    order: order,
                    reason: concern ? 'concern' : skin ? 'skin' : wanted ? 'category' : self ? 'viewed' : 'similar'
                });
            }
        });

        return results.sort(function (a, b) {
            return (b.wanted - a.wanted) || (b.score - a.score) || (a.order - b.order);
        }).slice(0, LIMIT);
    };
});
