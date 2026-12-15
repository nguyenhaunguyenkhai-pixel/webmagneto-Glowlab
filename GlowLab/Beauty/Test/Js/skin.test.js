// node Test/Js/skin.test.js
const assert = require('assert');
let skin;
global.define = (deps, factory) => { skin = factory(); };
require('../../view/frontend/web/js/skin.js');

const W = 300, H = 400;
// A painted picture: one background colour, optionally changed per pixel.
const picture = (rgb, change = () => null) => {
    const data = new Uint8ClampedArray(W * H * 4);
    for (let y = 0; y < H; y++) {
        for (let x = 0; x < W; x++) {
            data.set([...(change(x / W, y / H, x, y) || rgb), 255], (y * W + x) * 4);
        }
    }
    return skin.analyze(data, W, H);
};
const SKIN = [200, 150, 125];

const plain = picture(SKIN);
assert.strictEqual(plain.problem, null, 'plain skin colour is accepted');
assert.strictEqual(plain.shine, 0);
assert.strictEqual(plain.evenness, 100);

assert.strictEqual(picture([20, 15, 12]).problem, 'dark');
assert.strictEqual(picture([250, 245, 240]).problem, 'bright');
assert.strictEqual(picture([60, 120, 220]).problem, 'noskin', 'a blue wall is not skin');
assert.strictEqual(picture([120, 85, 65]).problem, null, 'a darker skin tone is accepted');

const glossy = picture(SKIN, (x, y) => (y < 0.35 ? [250, 225, 210] : null));
assert(glossy.shine > 60, 'bright forehead reads as shine: ' + glossy.shine);

const red = picture([210, 120, 115]);
assert(red.redness > plain.redness + 20, 'redder cheeks score higher: ' + red.redness + ' vs ' + plain.redness);

const patchy = picture(SKIN, (x, y, px, py) => ((Math.floor(px / 6) + Math.floor(py / 6)) % 2 ? [170, 122, 100] : null));
assert(patchy.evenness < 70, 'patches lower evenness: ' + patchy.evenness);

const type = (shine, after, sensitive = false) => skin.suggest(shine, {after, sensitive}).type;
assert.strictEqual(type(0, 'oily', true), 'Sensitive', 'stinging wins');
assert.strictEqual(type(0, 'oily'), 'Oily');
assert.strictEqual(type(0, 'tzone'), 'Combination');
assert.strictEqual(type(10, 'tight'), 'Dry');
assert.strictEqual(type(80, 'tight'), 'Combination');
assert.strictEqual(type(10, 'normal'), 'Normal');
assert.strictEqual(type(80, 'normal'), 'Combination');
assert.strictEqual(type(null, 'tight'), 'Dry', 'works without a photo');
assert.strictEqual(skin.suggest(null, {after: null, sensitive: false}), null, 'no answer, no suggestion');
console.log('skin: all passed');
