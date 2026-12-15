/**
 * Skin assistant panel. The conversation lives in this tab only (sessionStorage), so that it
 * survives opening a recommended product. All text is written with textContent.
 */
define(['jquery', 'mage/cookies'], function ($) {
    'use strict';

    var STORE = 'glAssistant';

    return function (config, root) {
        var find = function (role) {
                return root.querySelector('[data-role="' + role + '"]');
            },
            launch = find('launch'),
            panel = root.querySelector('.gl-assistant__panel'),
            log = find('log'),
            form = find('form'),
            consent = find('consent'),
            textarea = root.querySelector('textarea'),
            video = root.querySelector('video'),
            preview = find('preview'),
            camera = find('camera'),
            capture = find('capture'),
            file = find('file'),
            send = find('send'),
            status = find('status'),
            stream = null,
            busy = false,
            // turns: what is sent to the server; image goes with the first turn; pending waits for "Send".
            state = {open: false, agreed: false, turns: [], image: null, pending: null};

        function save() {
            try {
                window.sessionStorage.setItem(STORE, JSON.stringify(state));
            } catch (e) {
                // A full or blocked storage only means the conversation ends with the page.
            }
        }

        function element(tag, className, text) {
            var node = document.createElement(tag);

            if (className) {
                node.className = className;
            }
            if (text) {
                node.textContent = text;
            }
            return node;
        }

        function bubble(turn) {
            var item = element('div', 'gl-assistant__msg gl-assistant__msg--' + turn.role);

            item.appendChild(element('strong', '', config.text[turn.role === 'user' ? 'you' : 'assistant']));
            item.appendChild(element('p', '', turn.text || config.text.photoSent));
            (turn.products || []).forEach(function (product) {
                var link = element('a', 'gl-assistant__product'),
                    image = element('img'),
                    words = element('span');

                link.href = product.url;
                image.src = product.image;
                image.alt = '';
                words.appendChild(element('b', '', product.name));
                words.appendChild(element('small', '', product.price));
                link.appendChild(image);
                link.appendChild(words);
                item.appendChild(link);
            });
            if (turn.routine) {
                var routine = element('a', 'gl-assistant__routine', config.text.routine);

                routine.href = turn.routine;
                item.appendChild(routine);
            }
            return item;
        }

        function render() {
            log.textContent = '';
            log.appendChild(bubble({role: 'assistant', text: config.text.greeting}));
            state.turns.forEach(function (turn) {
                log.appendChild(bubble(turn));
            });
            log.scrollTop = log.scrollHeight;
            preview.hidden = !state.pending;
            if (state.pending) {
                preview.querySelector('img').src = state.pending;
            }
            consent.checked = state.agreed;
            textarea.disabled = send.disabled = camera.disabled = file.disabled = !state.agreed || busy;
        }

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
            camera.hidden = false;
        }

        function open(value) {
            state.open = value;
            panel.hidden = !value;
            launch.hidden = value;
            launch.setAttribute('aria-expanded', String(value));
            if (!value) {
                stopCamera();
            }
            save();
            if (value) {
                log.scrollTop = log.scrollHeight;
            }
        }

        // Shrinks the source to 1024 px at most and keeps it as the picture to send.
        function keep(source, width, height) {
            var scale = Math.min(1, 1024 / Math.max(width, height)),
                canvas = document.createElement('canvas');

            canvas.width = Math.round(width * scale);
            canvas.height = Math.round(height * scale);
            canvas.getContext('2d').drawImage(source, 0, 0, canvas.width, canvas.height);
            state.pending = canvas.toDataURL('image/jpeg', 0.85);
            status.textContent = '';
            render();
            save();
        }

        function fail(code) {
            status.textContent = config.text[code] || config.text.failed;
        }

        function submit() {
            var text = textarea.value.trim(),
                image = state.pending || state.image,
                fresh = Boolean(state.pending),
                turns, turn;

            if (busy || !state.agreed || !text && !fresh) {
                return;
            }
            // A new picture starts over: the server only accepts one, attached to the first message.
            turns = fresh ? [] : state.turns;
            if (turns.length >= config.maxTurns) {
                fail('too_long');
                return;
            }
            turn = {role: 'user', text: text};
            busy = true;
            status.textContent = config.text.wait;
            log.appendChild(bubble(turn));
            log.scrollTop = log.scrollHeight;
            textarea.disabled = send.disabled = camera.disabled = file.disabled = true;

            $.ajax({
                url: config.url,
                method: 'POST',
                dataType: 'json',
                data: {
                    'form_key': $.mage.cookies.get('form_key'),
                    payload: JSON.stringify({
                        consent: true,
                        image: image,
                        turns: turns.concat(turn).map(function (item) {
                            return {role: item.role, text: item.text};
                        })
                    })
                }
            }).done(function (answer) {
                if (!answer || !answer.ok) {
                    fail(answer && answer.error);
                    return;
                }
                state.turns = turns.concat(turn, {
                    role: 'assistant', text: answer.reply, products: answer.products, routine: answer.routine_url
                });
                state.image = image;
                state.pending = null;
                textarea.value = '';
                status.textContent = '';
            }).fail(function () {
                fail('failed');
            }).always(function () {
                busy = false;
                render();
                save();
            });
        }

        launch.addEventListener('click', function () {
            open(true);
            find('close').focus();
        });
        find('close').addEventListener('click', function () {
            open(false);
            launch.focus();
        });
        find('new').addEventListener('click', function () {
            if (!busy) {
                state.turns = [];
                state.image = state.pending = null;
                status.textContent = '';
                render();
                save();
            }
        });
        document.addEventListener('click', function (event) {
            if (event.target.closest('[data-gl-assistant-open]')) {
                event.preventDefault();
                open(true);
            }
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && state.open) {
                open(false);
            }
        });
        consent.addEventListener('change', function () {
            state.agreed = consent.checked;
            if (!state.agreed) {
                stopCamera();
                state.pending = state.image = null;
            }
            render();
            save();
        });
        camera.addEventListener('click', function () {
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                fail('camera');
                return;
            }
            navigator.mediaDevices.getUserMedia({video: {facingMode: 'user'}, audio: false}).then(function (media) {
                stream = media;
                video.srcObject = media;
                video.hidden = false;
                capture.hidden = false;
                camera.hidden = true;
                return video.play();
            }).catch(function () {
                stopCamera();
                fail('camera');
            });
        });
        capture.addEventListener('click', function () {
            if (video.videoWidth) {
                keep(video, video.videoWidth, video.videoHeight);
                stopCamera();
            }
        });
        file.addEventListener('change', function () {
            var chosen = file.files[0];

            if (!chosen) {
                return;
            }
            stopCamera();
            window.createImageBitmap(chosen).then(function (bitmap) {
                keep(bitmap, bitmap.width, bitmap.height);
                bitmap.close();
            }).catch(function () {
                fail('bad_image');
            });
            file.value = '';
        });
        find('remove').addEventListener('click', function () {
            state.pending = null;
            render();
            save();
        });
        textarea.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) {
                event.preventDefault();
                submit();
            }
        });
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            submit();
        });
        window.addEventListener('pagehide', stopCamera);

        try {
            $.extend(state, JSON.parse(window.sessionStorage.getItem(STORE)) || {});
        } catch (e) {
            // Start fresh.
        }
        render();
        open(state.open);
    };
});
