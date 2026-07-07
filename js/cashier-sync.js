let lastCount = -1;

function statusBadge(status) {
    const labels = {
        awaiting_cashier: 'Awaiting Cashier',
        reviewing: 'Under Review',
    };
    const label = labels[status] || status;
    const cls = status === 'awaiting_cashier' ? 'danger' : 'info';
    return `<span class="badge bg-${cls}">${label}</span>`;
}

async function pollIncomingOrders() {
    try {
        const res = await fetch(`${BASE_URL}/api/cashier/pending-orders.php`);
        const data = await res.json();
        const count = data.count || 0;
        const countEl = document.getElementById('incomingCount');
        const listEl = document.getElementById('incomingOrdersList');

        if (countEl) countEl.textContent = `${count} pending`;

        if (count > lastCount && lastCount >= 0) {
            document.getElementById('incomingOrdersCard')?.classList.add('border-danger', 'shadow');
            setTimeout(() => document.getElementById('incomingOrdersCard')?.classList.remove('border-danger'), 2000);
        }
        lastCount = count;

        if (!listEl) return;

        if (!count) {
            listEl.innerHTML = '<p class="text-muted text-center py-4 mb-0">Waiting for customer orders...</p>';
            return;
        }

        listEl.innerHTML = `<div class="list-group list-group-flush">${data.orders.map((o) => `
            <a href="${BASE_URL}/cashier/review-order.php?id=${o.order_id}" class="list-group-item list-group-item-action incoming-order-item">
                <div class="d-flex justify-content-between align-items-center">
                    <strong>Order #${o.order_id} — ${o.table_number}</strong>
                    ${statusBadge(o.order_status)}
                </div>
                <small class="text-muted">Rs. ${parseFloat(o.total_amount).toFixed(2)} · Est. ${o.estimated_time} min · ${o.item_count || 0} items</small>
            </a>`).join('')}</div>`;
    } catch (e) {
        console.error(e);
    }
}

pollIncomingOrders();
setInterval(pollIncomingOrders, 2500);
