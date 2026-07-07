const paymentPanel = document.querySelector('[data-order-subtotal]');
const phoneInput = document.getElementById('customerPhone');
const nameInput = document.getElementById('customerName');
const vipPanel = document.getElementById('vipOfferPanel');
const subtotalEl = document.getElementById('paymentSubtotal');
const discountRow = document.getElementById('vipDiscountRow');
const discountEl = document.getElementById('paymentDiscount');
const totalDueEl = document.getElementById('paymentTotalDue');

let lookupTimer;
let isVip = false;
let discountPercent = parseInt(paymentPanel?.dataset.vipDiscount || '20', 10);
const subtotal = parseFloat(paymentPanel?.dataset.orderSubtotal || '0');

function formatMoney(n) {
    return 'Rs. ' + parseFloat(n).toFixed(2);
}

function updatePaymentSummary() {
    const discount = isVip ? Math.round(subtotal * discountPercent) / 100 : 0;
    const total = Math.max(0, subtotal - discount);
    if (subtotalEl) subtotalEl.textContent = formatMoney(subtotal);
    if (discountRow) discountRow.style.display = isVip ? 'flex' : 'none';
    if (discountEl) discountEl.textContent = '-' + formatMoney(discount);
    if (totalDueEl) totalDueEl.textContent = formatMoney(total);
}

async function lookupCustomer() {
    const phone = phoneInput?.value.trim() || '';
    if (phone.length < 9) {
        isVip = false;
        vipPanel?.classList.add('d-none');
        updatePaymentSummary();
        return;
    }
    try {
        const res = await fetch(`${BASE_URL}/api/cashier/lookup-customer.php?phone=${encodeURIComponent(phone)}`);
        const data = await res.json();
        if (!data.found) {
            isVip = false;
            vipPanel?.classList.add('d-none');
            updatePaymentSummary();
            return;
        }
        if (nameInput && !nameInput.value.trim() && data.customer_name) {
            nameInput.value = data.customer_name;
        }
        isVip = !!data.is_vip;
        discountPercent = parseInt(data.discount_percent || discountPercent, 10);
        if (isVip && vipPanel) {
            vipPanel.classList.remove('d-none');
            vipPanel.querySelector('.vip-discount-label').textContent = `${discountPercent}% VIP discount applied`;
        } else {
            vipPanel?.classList.add('d-none');
        }
        updatePaymentSummary();
    } catch (e) {
        console.error(e);
    }
}

phoneInput?.addEventListener('input', () => {
    clearTimeout(lookupTimer);
    lookupTimer = setTimeout(lookupCustomer, 400);
});

updatePaymentSummary();
if (phoneInput?.value.trim()) {
    lookupCustomer();
}
