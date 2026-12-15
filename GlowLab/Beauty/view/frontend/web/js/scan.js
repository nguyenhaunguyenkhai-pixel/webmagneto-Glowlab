/**
 * Skin Scan page. The picture is drawn on a canvas, read once and never leaves the browser.
 */
define(['GlowLab_Beauty/js/skin'], function (skin) {
    'use strict';

    return function (config, root) {
        var find = function (role) {
                return root.querySelector('[data-role="' + role + '"]');
            },
            video = root.querySelector('video'),
            canvas = root.querySelector('canvas'),
            context = canvas.getContext('2d', {willReadFrequently: true}),
            start = find('start'),
            capture = find('capture'),
            status = find('status'),
            questions = find('questions'),
            result = find('result'),
            select = root.querySelector('select'),
            stream = null,
            shine = null;

        function stopCamera() {
            if (stream) {
                stream.getTracks().forEach(function (track) {
                    track.stop();
                });
                stream = null;
            }
            video.srcObject = null;
            video.hidden = true;
            capture.hidden = true;
            start.hidden = false;
        }

        function updateLink() {
            var url = new URL(config.routineUrl, window.location.href);

            url.searchParams.set('skin_type', select.value);
            find('go').href = url.toString();
        }

        function updateSuggestion() {
            var checked = questions.querySelector('[name="after"]:checked'),
                suggestion = skin.suggest(shine, {
                    after: checked ? checked.value : null,
                    sensitive: questions.querySelector('[name="sensitive"]:checked').value === '1'
                }),
                type = suggestion && config.types[suggestion.type];

            result.hidden = !type;

            if (type) {
                select.value = String(type.id);
                find('reason').textContent = config.text[suggestion.reason];
                updateLink();
            }
        }

        // Fill the 3:4 canvas with the middle of the source, as the preview shows it.
        function draw(source, width, height, mirror) {
            var scale = Math.max(canvas.width / width, canvas.height / height),
                w = width * scale,
                h = height * scale;

            context.save();
            if (mirror) {
                context.translate(canvas.width, 0);
                context.scale(-1, 1);
            }
            context.drawImage(source, (canvas.width - w) / 2, (canvas.height - h) / 2, w, h);
            context.restore();
            canvas.hidden = false;
        }

        function measure() {
            var data = context.getImageData(0, 0, canvas.width, canvas.height).data,
                estimate = skin.analyze(data, canvas.width, canvas.height),
                meters = find('meters');

            meters.hidden = Boolean(estimate.problem);
            shine = estimate.problem ? null : estimate.shine;
            status.textContent = config.text[estimate.problem || 'done'];

            meters.querySelectorAll('meter').forEach(function (meter) {
                var value = estimate[meter.getAttribute('data-meter')];

                meter.value = value;
                meter.nextElementSibling.textContent = value + '/100';
            });
            updateSuggestion();
        }

        start.addEventListener('click', function () {
            status.textContent = '';

            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                status.textContent = config.text.denied;
                return;
            }
            start.disabled = true;
            navigator.mediaDevices.getUserMedia({video: {facingMode: 'user'}, audio: false}).then(function (media) {
                stream = media;
                video.srcObject = media;
                video.hidden = false;
                canvas.hidden = true;
                capture.hidden = false;
                start.hidden = true;
                return video.play();
            }).catch(function () {
                stopCamera();
                status.textContent = config.text.denied;
            }).finally(function () {
                start.disabled = false;
            });
        });

        capture.addEventListener('click', function () {
            if (!video.videoWidth) {
                return;
            }
            draw(video, video.videoWidth, video.videoHeight, true);
            stopCamera();
            measure();
        });

        find('file').addEventListener('change', function (event) {
            var file = event.target.files[0];

            if (!file) {
                return;
            }
            stopCamera();
            window.createImageBitmap(file).then(function (bitmap) {
                draw(bitmap, bitmap.width, bitmap.height, false);
                bitmap.close();
                measure();
            }).catch(function () {
                status.textContent = config.text.badFile;
            });
            event.target.value = '';
        });

        questions.addEventListener('change', updateSuggestion);
        select.addEventListener('change', function () {
            find('reason').textContent = '';
            updateLink();
        });
        window.addEventListener('pagehide', stopCamera);
    };
});
