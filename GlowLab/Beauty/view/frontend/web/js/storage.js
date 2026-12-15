/**
 * Visitor preferences, kept in this browser only. Blocked or damaged storage counts as a new visitor.
 */
define([], function () {
    'use strict';

    var PREFS = 'glPrefs', VIEWED = 'glViewed', MAX_VIEWED = 10;

    function read(key) {
        try {
            return JSON.parse(window.localStorage.getItem(key));
        } catch (e) {
            return null;
        }
    }

    function write(key, value) {
        try {
            window.localStorage.setItem(key, JSON.stringify(value));
        } catch (e) {
            // Storage is unavailable: the choice lasts for this page only.
        }
    }

    return {
        getPrefs: function () {
            var p = read(PREFS);

            return p && typeof p.skin === 'number' && Array.isArray(p.concerns) && Array.isArray(p.cats) ? p : null;
        },
        setPrefs: function (prefs) {
            write(PREFS, prefs);
        },
        getViewed: function () {
            var v = read(VIEWED);

            return Array.isArray(v) ? v : [];
        },
        addViewed: function (sku) {
            write(VIEWED, [sku].concat(this.getViewed().filter(function (x) {
                return x !== sku;
            })).slice(0, MAX_VIEWED));
        },
        clear: function () {
            try {
                window.localStorage.removeItem(PREFS);
                window.localStorage.removeItem(VIEWED);
            } catch (e) {
                // Nothing was stored.
            }
        }
    };
});
