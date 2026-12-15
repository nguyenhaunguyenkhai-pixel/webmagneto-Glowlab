/**
 * Routine Finder: preselect the skin type the visitor already told us, without submitting.
 */
define(['GlowLab_Beauty/js/storage'], function (storage) {
    'use strict';

    return function () {
        var select = document.getElementById('skin_type'),
            prefs = storage.getPrefs();

        if (!select || !prefs || /[?&]skin_type=/.test(window.location.search)) {
            return;
        }
        if (select.querySelector('option[value="' + Number(prefs.skin) + '"]')) {
            select.value = String(prefs.skin);
        }
    };
});
