define(['GlowLab_Beauty/js/storage'], function (storage) {
    'use strict';

    return function (config) {
        storage.addViewed(config.sku);
    };
});
