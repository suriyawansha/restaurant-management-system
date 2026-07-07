let cart = {};
let selectedTableId = null;
let selectedTableNumber = '';

const cartItemsEl = document.getElementById('cartItems');
const cartTotalEl = document.getElementById('cartTotal');
const emptyCartEl = document.getElementById('emptyCart');
const confirmBtn = document.getElementById('confirmOrderBtn');
const previewCard = document.getElementById('previewCard');
const orderPreview = document.getElementById('orderPreview');
const selectedTableLabel = document.getElementById('selectedTableLabel');
const errorToastEl = document.getElementById('kioskErrorToast');

function formatMoney(n) {
    return 'Rs. ' + parseFloat(n).toFixed(2);
}

function cartTotal() {
    return Object.values(cart).reduce((s, i) => s + i.price * i.quantity, 0);
}

function showError(message) {
    if (errorToastEl) {
        errorToastEl.querySelector('.toast-body').textContent = message;
        bootstrap.Toast.getOrCreateInstance(errorToastEl).show();
        return;
    }
    alert(message);
}

function renderCart() {
    const keys = Object.keys(cart);
    if (!keys.length) {
        emptyCartEl.style.display = 'block';
        cartItemsEl.innerHTML = '';
        cartTotalEl.textContent = formatMoney(0);
        previewCard.style.display = 'none';
        updateConfirmBtn();
        return;
    }
    emptyCartEl.style.display = 'none';
    cartItemsEl.innerHTML = keys.map((id) => {
        const item = cart[id];
        return `<div class="d-flex align-items-center justify-content-between mb-2 kiosk-cart-row">
            <div class="flex-grow-1">
                <strong>${item.name}</strong>
                <div class="text-muted small">${formatMoney(item.price)} each</div>
            </div>
            <div class="btn-group btn-group-sm me-2">
                <button type="button" class="btn btn-outline-secondary qty-minus" data-id="${id}">−</button>
                <span class="btn btn-light disabled">${item.quantity}</span>
                <button type="button" class="btn btn-outline-secondary qty-plus" data-id="${id}">+</button>
            </div>
            <button type="button" class="btn btn-sm btn-outline-danger remove-item" data-id="${id}">×</button>
        </div>`;
    }).join('');
    cartTotalEl.textContent = formatMoney(cartTotal());
    renderPreview();
    updateConfirmBtn();
}

function renderPreview() {
    if (!Object.keys(cart).length || !selectedTableId) {
        previewCard.style.display = 'none';
        return;
    }
    previewCard.style.display = 'block';
    let html = `<p><strong>Table:</strong> ${selectedTableNumber}</p><ul class="list-unstyled mb-2">`;
    Object.values(cart).forEach((i) => {
        html += `<li>${i.name} × ${i.quantity} — ${formatMoney(i.price * i.quantity)}</li>`;
    });
    html += `</ul><p class="mb-0"><strong>Total:</strong> ${formatMoney(cartTotal())}</p>`;
    orderPreview.innerHTML = html;
}

function updateConfirmBtn() {
    confirmBtn.disabled = !(Object.keys(cart).length && selectedTableId);
}

function addItem(id, name, price) {
    id = String(id);
    if (cart[id]) cart[id].quantity++;
    else cart[id] = { item_id: parseInt(id, 10), name, price: parseFloat(price), quantity: 1 };
    renderCart();
}

document.querySelectorAll('.btn-kiosk-add').forEach((btn) => {
    btn.addEventListener('click', () => addItem(btn.dataset.id, btn.dataset.name, btn.dataset.price));
});

cartItemsEl?.addEventListener('click', (e) => {
    const id = e.target.dataset.id;
    if (!id) return;
    if (e.target.classList.contains('qty-plus')) { cart[id].quantity++; renderCart(); }
    if (e.target.classList.contains('qty-minus')) {
        cart[id].quantity--;
        if (cart[id].quantity <= 0) delete cart[id];
        renderCart();
    }
    if (e.target.classList.contains('remove-item')) { delete cart[id]; renderCart(); }
});

document.querySelectorAll('.kiosk-table-btn:not(.disabled)').forEach((btn) => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.kiosk-table-btn').forEach((b) => b.classList.remove('active-table'));
        btn.classList.add('active-table');
        selectedTableId = parseInt(btn.dataset.tableId, 10);
        selectedTableNumber = btn.dataset.tableNumber;
        selectedTableLabel.textContent = `Selected: ${selectedTableNumber} (${btn.dataset.capacity} seats)`;
        renderPreview();
        updateConfirmBtn();
    });
});

let searchTimer;
document.getElementById('foodSearch')?.addEventListener('input', (e) => {
    clearTimeout(searchTimer);
    const q = e.target.value.trim();
    if (q.length < 2) {
        document.querySelectorAll('.menu-card').forEach((el) => el.style.display = '');
        return;
    }
    searchTimer = setTimeout(async () => {
        try {
            const res = await fetch(`${BASE_URL}/api/display/search.php?q=${encodeURIComponent(q)}`);
            const data = await res.json();
            const ids = new Set((data.results || []).map((r) => String(r.item_id)));
            document.querySelectorAll('.menu-card').forEach((el) => {
                const card = el.querySelector('.btn-kiosk-add');
                el.style.display = ids.has(card?.dataset.id) ? '' : 'none';
            });
        } catch (err) { console.error(err); }
    }, 300);
});

confirmBtn?.addEventListener('click', async () => {
    if (!selectedTableId || !Object.keys(cart).length) return;
    confirmBtn.disabled = true;
    confirmBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sending...';
    try {
        const items = Object.values(cart).map((i) => ({ item_id: i.item_id, quantity: i.quantity }));
        const res = await fetch(`${BASE_URL}/api/display/submit-order.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ table_id: selectedTableId, items }),
        });
        const data = await res.json();
        if (data.error) throw new Error(data.error);
        new bootstrap.Modal(document.getElementById('successModal')).show();
    } catch (err) {
        showError(err.message || 'Could not submit order');
        confirmBtn.disabled = false;
        confirmBtn.innerHTML = '<i class="bi bi-check-circle-fill"></i> Confirm Order';
    }
});

document.getElementById('newOrderBtn')?.addEventListener('click', () => {
    cart = {};
    selectedTableId = null;
    selectedTableNumber = '';
    selectedTableLabel.textContent = 'No table selected';
    document.querySelectorAll('.kiosk-table-btn').forEach((b) => b.classList.remove('active-table'));
    renderCart();
    refreshTables();
    confirmBtn.disabled = true;
    confirmBtn.innerHTML = '<i class="bi bi-check-circle-fill"></i> Confirm Order';
});

async function refreshTables() {
    try {
        const res = await fetch(`${BASE_URL}/api/display/tables.php`);
        const data = await res.json();
        const grid = document.getElementById('tableGrid');
        if (!grid) return;
        grid.innerHTML = data.tables.map((t) => {
            const disabled = t.status !== 'Available';
            const cls = t.status === 'Available' ? 'table-select-available' : (t.status === 'Occupied' ? 'table-select-occupied' : 'table-select-reserved');
            return `<div class="col-6"><button type="button" class="btn w-100 kiosk-table-btn ${cls} ${disabled ? 'disabled' : ''}"
                data-table-id="${t.table_id}" data-table-number="${t.table_number}" data-capacity="${t.capacity}" ${disabled ? 'disabled' : ''}>
                <strong>${t.table_number}</strong><br><small>${t.capacity} seats · ${t.status}</small></button></div>`;
        }).join('');
        grid.querySelectorAll('.kiosk-table-btn:not(.disabled)').forEach((btn) => {
            btn.addEventListener('click', () => {
                grid.querySelectorAll('.kiosk-table-btn').forEach((b) => b.classList.remove('active-table'));
                btn.classList.add('active-table');
                selectedTableId = parseInt(btn.dataset.tableId, 10);
                selectedTableNumber = btn.dataset.tableNumber;
                selectedTableLabel.textContent = `Selected: ${selectedTableNumber} (${btn.dataset.capacity} seats)`;
                renderPreview();
                updateConfirmBtn();
            });
        });
    } catch (e) { console.error(e); }
}

renderCart();
setInterval(refreshTables, 10000);
