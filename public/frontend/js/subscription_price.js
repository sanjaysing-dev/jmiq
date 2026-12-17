function parsePrice(raw) {
    if (raw == null) return NaN;
    const cleaned = String(raw).replace(/[^\d.]/g, '');
    return Number(cleaned);
}

function formatINR(n) {
    if (!isFinite(n)) return '₹ 0 /-';
    return new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR', maximumFractionDigits: 0 }).format(n) + ' /-';
}

function updatePrice(selectEl) {
    try {
        var option = selectEl.options[selectEl.selectedIndex];
        var raw = option ? option.getAttribute('data-price') : null;
        var price = parsePrice(raw ?? option?.value);
        var priceDiv = document.getElementById('subscription-plan-price');
        if (priceDiv) priceDiv.innerText = formatINR(price);
        var valueInput = document.getElementById('subscription_value_input');
        var valuePrice = document.getElementById('subscription_value');
        if (valueInput) valueInput.value = option.value;
        if (valuePrice) valuePrice.value = price;
    } catch (e) {
        console.error('updatePrice error:', e);
    }
}

document.addEventListener('DOMContentLoaded', function () {
    var sel = document.getElementById('subscription-plan-select');
    if (sel) {
        updatePrice(sel);
        sel.addEventListener('change', () => updatePrice(sel));
    }
});
