define(['Magento_Checkout/js/view/payment/default', 'require'], function (Component, require) {
    'use strict';

    return Component.extend({
        defaults: {
            template: 'GlowLab_Beauty/payment/ewallet'
        },

        /** The store's MoMo / VietQR code; the amount and note are shown on the success page. */
        getQrUrl: function () {
            return require.toUrl('GlowLab_Beauty/images/momo-qr.jpg');
        }
    });
});
