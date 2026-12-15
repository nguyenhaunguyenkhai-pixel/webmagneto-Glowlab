define([
    'uiComponent',
    'Magento_Checkout/js/model/payment/renderer-list'
], function (Component, rendererList) {
    'use strict';

    rendererList.push({
        type: 'glowlab_ewallet',
        component: 'GlowLab_Beauty/js/view/payment/method-renderer/ewallet-method'
    });

    return Component.extend({});
});
