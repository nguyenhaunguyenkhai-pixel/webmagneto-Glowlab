define(['jquery', 'Magento_Customer/js/customer-data', 'mage/cookies'], function ($, customerData) {
    'use strict';

    return function (config, element) {
        var $root = $(element),
            $login = $root.find('.gl-reply__login'),
            $open = $root.find('.gl-reply__open'),
            $form = $root.find('.gl-reply__form'),
            customer = customerData.get('customer');

        function update(data) {
            var signedIn = Boolean(data && data.firstname);

            $login.prop('hidden', signedIn);
            $open.prop('hidden', !signedIn);

            if (!signedIn) {
                $form.prop('hidden', true);
            }
        }

        customer.subscribe(update);
        update(customer());

        $open.on('click', function () {
            var show = $form.prop('hidden');

            $form.prop('hidden', !show);
            $open.attr('aria-expanded', String(show));

            if (show) {
                $form.find('textarea').trigger('focus');
            }
        });

        // Cached or Ajax-loaded markup cannot carry this visitor's form key, so read it when sending.
        $form.on('submit', function () {
            $form.find('input[name="form_key"]').val($.mage.cookies.get('form_key'));
        });
    };
});
