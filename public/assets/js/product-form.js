document.addEventListener('DOMContentLoaded', () => {
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    const previewName = document.getElementById('previewName');
    const previewSku = document.getElementById('previewSku');
    const previewCat = document.getElementById('previewCat');
    const previewPrice = document.getElementById('previewPrice');
    const previewQty = document.getElementById('previewQty');
    const previewThumb = document.getElementById('previewThumb');

    const nameInput = document.getElementById('name');
    const skuInput = document.getElementById('sku');
    const categoryInput = document.getElementById('category');
    const priceInput = document.getElementById('price');
    const quantityInput = document.getElementById('quantity');
    const generateSku = document.getElementById('generateSku');

    function updatePreview() {
        if (previewName) previewName.textContent = nameInput?.value || 'Product Name';
        if (previewSku) previewSku.textContent = skuInput?.value || 'SKU-000';
        if (previewCat) previewCat.textContent = categoryInput?.value || 'Category';
        if (previewPrice) previewPrice.textContent = priceInput?.value ? `$${parseFloat(priceInput.value).toFixed(2)}` : '$0.00';
        if (previewQty) previewQty.textContent = quantityInput?.value || 0;
        if (previewThumb) {
            const initials = (nameInput?.value || 'PR').trim().slice(0, 2).toUpperCase() || 'PR';
            previewThumb.textContent = initials;
        }
    }

    [nameInput, skuInput, categoryInput, priceInput, quantityInput].forEach((input) => {
        input?.addEventListener('input', updatePreview);
    });

    generateSku?.addEventListener('click', () => {
        if (!nameInput || !skuInput) return;
        const text = nameInput.value.trim() || 'ITEM';
        const slug = text
            .replace(/[^a-zA-Z0-9 ]/g, '')
            .trim()
            .split(' ')
            .map(word => word.substring(0, 3).toUpperCase())
            .filter(Boolean)
            .join('-');
        const random = Math.floor(Math.random() * 900 + 100);
        skuInput.value = `${slug || 'ITEM'}-${random}`;
        updatePreview();
    });

    updatePreview();
});