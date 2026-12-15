/*
 * Nút − + cho mọi ô số lượng: trang sản phẩm, sản phẩm nhóm, giỏ hàng và giỏ thu nhỏ.
 * Ở giỏ hàng và giỏ thu nhỏ, bấm nút thì tự cập nhật, không phải bấm thêm.
 */
define(['jquery'], function ($) {
    'use strict';

    var SELECTOR = 'input#qty, input[name^="super_group["], input[data-role="cart-item-qty"], input.cart-item-qty, ' +
            '.fieldset-bundle-options input.qty',
        DELAY = 700,
        timers = {};

    function minimum(input) {
        // Sản phẩm nhóm được để 0 (không mua món đó); nơi khác tối thiểu là 1.
        return input.name.indexOf('super_group[') === 0 ? 0 : 1;
    }

    function value(input) {
        var number = parseFloat(String(input.value).replace(',', '.'));

        return isNaN(number) ? minimum(input) : number;
    }

    function refresh(input) {
        var box = input.parentNode;

        if (box && box.classList.contains('gl-qty')) {
            box.querySelector('[data-step="-1"]').disabled = input.disabled || value(input) <= minimum(input);
            box.querySelector('[data-step="1"]').disabled = input.disabled;
        }
    }

    function button(step, label) {
        var element = document.createElement('button');

        element.type = 'button';
        element.className = 'gl-qty__button';
        element.setAttribute('data-step', step);
        element.setAttribute('aria-label', label);
        element.title = label;
        element.textContent = step > 0 ? '+' : '−';

        return element;
    }

    function submitLater(input) {
        var itemId = input.getAttribute('data-cart-item-id'),
            key = input.id || input.name;

        clearTimeout(timers[key]);

        if (input.classList.contains('cart-item-qty')) {
            // Giỏ thu nhỏ: bấm hộ nút "Cập nhật" của Magento.
            itemId = input.getAttribute('data-cart-item');
            timers[key] = setTimeout(function () {
                $('#update-cart-item-' + itemId).trigger('click');
            }, DELAY);
        } else if (input.getAttribute('data-role') === 'cart-item-qty') {
            // Trang giỏ hàng: gửi biểu mẫu cập nhật.
            timers[key] = setTimeout(function () {
                $(input.form).find('button.action.update').trigger('click');
            }, DELAY);
        }
    }

    function enhance(input, labels) {
        var box;

        if (input.type === 'hidden' || input.parentNode.classList.contains('gl-qty')) {
            return;
        }
        box = document.createElement('span');
        box.className = 'gl-qty';
        input.parentNode.insertBefore(box, input);
        box.appendChild(button(-1, labels.less));
        box.appendChild(input);
        box.appendChild(button(1, labels.more));
        input.setAttribute('inputmode', 'numeric');
        refresh(input);
    }

    return function (config) {
        var scheduled = false;

        function scan() {
            scheduled = false;
            Array.prototype.forEach.call(document.querySelectorAll(SELECTOR), function (input) {
                enhance(input, config);
                refresh(input);
            });
        }

        $(document)
            .on('click', '.gl-qty__button', function (event) {
                var input = this.parentNode.querySelector('input'),
                    next = Math.max(minimum(input), value(input) + Number(this.getAttribute('data-step')));

                // Không để cú bấm đóng giỏ thu nhỏ hay gửi biểu mẫu.
                event.preventDefault();
                input.value = next;
                $(input).trigger('input').trigger('keyup').trigger('change');
                refresh(input);
                submitLater(input);
            })
            .on('input change', '.gl-qty input', function () {
                refresh(this);
            });

        // Giỏ thu nhỏ và một số ô được tạo sau khi trang tải xong.
        new MutationObserver(function () {
            if (!scheduled) {
                scheduled = true;
                window.requestAnimationFrame(scan);
            }
        }).observe(document.body, {childList: true, subtree: true});
        scan();
    };
});
