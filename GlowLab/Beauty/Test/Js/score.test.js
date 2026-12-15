// node Test/Js/score.test.js
const assert = require('assert');
let recommend;
global.define = (deps, factory) => { recommend = factory(); };
require('../../view/frontend/web/js/score.js');

// skin: 1 oily, 2 dry. concerns: 10 acne, 11 pores, 12 dehydration, 13 aging.
const p = (sku, cat, skin = [], concerns = []) => ({sku, cat, skin, concerns});
const products = [
    p('REMOVER', 'skincare', [1, 2], [12]), p('CLEANSER', 'skincare', [1, 2], [11]),
    p('TONER', 'skincare', [1, 2], [12]), p('SERUM', 'skincare', [1], [10, 11]),
    p('HA', 'skincare', [2], [12, 13]), p('CREAM', 'skincare', [1, 2], [12, 13]),
    p('MASCARA', 'makeup'), p('LOTION', 'bodycare', [1, 2], [12]),
    p('PERFUME', 'perfume'), p('LIPSTICK', 'makeup')
];
const skus = (prefs, viewed = []) => recommend(products, prefs, viewed).map(r => r.product.sku);

assert.deepStrictEqual(skus(null), [], 'new visitor gets nothing');
let r = skus({skin: 1, concerns: [11], cats: []});
assert(r.includes('SERUM') && !r.includes('HA') && r.length === 4, 'oily + pores: ' + r);
r = skus({skin: 2, concerns: [13], cats: []});
assert(r.includes('HA') && r.includes('CREAM') && !r.includes('SERUM'), 'dry + aging: ' + r);
assert.strictEqual(skus({skin: 1, concerns: [], cats: ['perfume']})[0], 'PERFUME', 'chosen group first');
r = skus(null, ['LIPSTICK']);
assert.deepStrictEqual(r, ['MASCARA', 'LIPSTICK'], 'viewed lipstick: ' + r);
assert(!skus({skin: 2, concerns: [], cats: []}, ['SERUM']).includes('SERUM'), 'excluded even when viewed');
assert.deepStrictEqual(skus(null, ['GONE']), [], 'unknown sku ignored');

const reason = (prefs, viewed, sku) => recommend(products, prefs, viewed).find(x => x.product.sku === sku).reason;
assert.strictEqual(reason({skin: 1, concerns: [11], cats: []}, [], 'SERUM'), 'concern');
assert.strictEqual(reason({skin: 1, concerns: [], cats: []}, [], 'SERUM'), 'skin');
assert.strictEqual(reason({skin: 1, concerns: [], cats: ['perfume']}, [], 'PERFUME'), 'category');
assert.strictEqual(reason(null, ['LIPSTICK'], 'LIPSTICK'), 'viewed');
assert.strictEqual(reason(null, ['LIPSTICK'], 'MASCARA'), 'similar');
console.log('score: all passed');
