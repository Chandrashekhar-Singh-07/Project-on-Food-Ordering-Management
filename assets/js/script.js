/* Tadka Express — cart interactions (AJAX, no page reload) */

document.addEventListener('DOMContentLoaded', function () {

    // ---- Add to cart button click ----
    document.querySelectorAll('.dish-card').forEach(function (card) {
        const addBtn = card.querySelector('.add-btn');
        if (addBtn) {
            addBtn.addEventListener('click', function () {
                const itemId = card.dataset.id;
                changeQty(itemId, 1, card);
            });
        }
        const plusBtn = card.querySelector('.qty-plus');
        const minusBtn = card.querySelector('.qty-minus');
        if (plusBtn) plusBtn.addEventListener('click', function () {
            changeQty(card.dataset.id, 1, card);
        });
        if (minusBtn) minusBtn.addEventListener('click', function () {
            changeQty(card.dataset.id, -1, card);
        });
    });

    function changeQty(itemId, delta, card) {
        fetch('add_to_cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'item_id=' + encodeURIComponent(itemId) + '&delta=' + encodeURIComponent(delta)
        })
        .then(function (res) { return res.json(); })
        .then(function (data) {
            if (!data.success) return;
            updateCardUI(card, data.qty);
            updateBadge(data.cart_count);
        })
        .catch(function () {
            console.error('Cart update failed. Page reload karke dobara try karein.');
        });
    }

    function updateCardUI(card, qty) {
        const footer = card.querySelector('.dish-foot');
        let existingStepper = footer.querySelector('.qty-stepper');
        let existingBtn = footer.querySelector('.add-btn');

        if (qty > 0) {
            if (existingBtn) existingBtn.remove();
            if (!existingStepper) {
                const stepper = document.createElement('div');
                stepper.className = 'qty-stepper';
                stepper.innerHTML =
                    '<button type="button" class="qty-minus" aria-label="Ghatayein">-</button>' +
                    '<span class="qty-count">' + qty + '</span>' +
                    '<button type="button" class="qty-plus" aria-label="Badhayein">+</button>';
                footer.appendChild(stepper);
                stepper.querySelector('.qty-plus').addEventListener('click', function () {
                    changeQty(card.dataset.id, 1, card);
                });
                stepper.querySelector('.qty-minus').addEventListener('click', function () {
                    changeQty(card.dataset.id, -1, card);
                });
            } else {
                existingStepper.querySelector('.qty-count').textContent = qty;
            }
        } else {
            if (existingStepper) existingStepper.remove();
            if (!footer.querySelector('.add-btn')) {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'add-btn';
                btn.textContent = 'Add';
                footer.appendChild(btn);
                btn.addEventListener('click', function () {
                    changeQty(card.dataset.id, 1, card);
                });
            }
        }
    }

    function updateBadge(count) {
        const badge = document.getElementById('cartBadge');
        if (badge) badge.textContent = count;
    }

    // ---- Cart page: quantity +/- and remove ----
    document.querySelectorAll('.cart-item').forEach(function (row) {
        const plus = row.querySelector('.qty-plus');
        const minus = row.querySelector('.qty-minus');
        if (plus) plus.addEventListener('click', function () { cartPageChange(row, 1); });
        if (minus) minus.addEventListener('click', function () { cartPageChange(row, -1); });
    });

    function cartPageChange(row, delta) {
        const itemId = row.dataset.id;
        fetch('add_to_cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'item_id=' + encodeURIComponent(itemId) + '&delta=' + encodeURIComponent(delta)
        })
        .then(function (res) { return res.json(); })
        .then(function () { window.location.reload(); });
    }

    // ---- Checkout: highlight chosen payment option ----
    document.querySelectorAll('.pay-options input').forEach(function (radio) {
        radio.addEventListener('change', function () {
            document.querySelectorAll('.pay-options label').forEach(function (l) {
                l.style.borderColor = '#DCD1B8';
            });
            radio.closest('label').style.borderColor = 'var(--chili)';
        });
    });
});
