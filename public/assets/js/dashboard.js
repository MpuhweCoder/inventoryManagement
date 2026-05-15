// Dashboard JavaScript for InvenTrack
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Lucide icons
    lucide.createIcons();

    // Stock update modal functionality
    const stockModal = new bootstrap.Modal(document.getElementById('stockModal'));
    const stockModalTitle = document.getElementById('stockModalTitle');
    const stockModalProduct = document.getElementById('stockModalProduct');
    const stockQty = document.getElementById('stockQty');
    const stockProductId = document.getElementById('stockProductId');
    const stockAction = document.getElementById('stockAction');
    const confirmStock = document.getElementById('confirmStock');

    // Quantity controls
    const qtyMinus = document.getElementById('qtyMinus');
    const qtyPlus = document.getElementById('qtyPlus');

    // Stock update buttons
    document.querySelectorAll('.stock-up, .stock-down').forEach(btn => {
        btn.addEventListener('click', function() {
            const productId = this.dataset.id;
            const productName = this.dataset.name || this.closest('.product-item').querySelector('strong').textContent;
            const action = this.classList.contains('stock-up') ? 'increase' : 'decrease';

            stockProductId.value = productId;
            stockAction.value = action;
            stockModalTitle.textContent = action === 'increase' ? 'Increase Stock' : 'Decrease Stock';
            stockModalProduct.innerHTML = `
                <strong>${productName}</strong>
                <span>Current stock: <span id="currentStock">${this.closest('tr, .product-item').querySelector('.stock-num, .stock-count').textContent}</span> units</span>
            `;
            stockQty.value = 1;

            stockModal.show();
        });
    });

    // Quantity controls
    qtyMinus.addEventListener('click', () => {
        const current = parseInt(stockQty.value);
        if (current > 1) stockQty.value = current - 1;
    });

    qtyPlus.addEventListener('click', () => {
        const current = parseInt(stockQty.value);
        if (current < 9999) stockQty.value = current + 1;
    });

    // Confirm stock update
    confirmStock.addEventListener('click', function() {
        const productId = stockProductId.value;
        const action = stockAction.value;
        const quantity = parseInt(stockQty.value);

        if (!productId || !quantity) return;

        // Disable button
        this.disabled = true;
        this.innerHTML = '<span>Updating...</span>';

        // Send AJAX request
        fetch(`/products/${productId}/stock`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                action: action,
                quantity: quantity
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update UI
                updateStockDisplay(productId, data.new_quantity, data.old_quantity);

                // Update stats if on dashboard
                if (typeof updateDashboardStats === 'function') {
                    updateDashboardStats();
                }

                // Show success message
                showToast('Stock updated successfully!', 'success');

                stockModal.hide();
            } else {
                showToast(data.message || 'Failed to update stock', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('An error occurred while updating stock', 'error');
        })
        .finally(() => {
            this.disabled = false;
            this.innerHTML = '<span>Confirm Update</span><i data-lucide="check"></i>';
            lucide.createIcons();
        });
    });

    // Update stock display function
    function updateStockDisplay(productId, newQuantity, oldQuantity) {
        const stockElement = document.getElementById(`stock-${productId}`);
        const statusElement = document.getElementById(`status-${productId}`);
        const barElement = document.getElementById(`stock-bar-${productId}`);

        if (stockElement) {
            stockElement.textContent = newQuantity;
            stockElement.classList.toggle('low', newQuantity <= 10);
        }

        if (statusElement) {
            if (newQuantity == 0) {
                statusElement.className = 'status-badge out';
                statusElement.textContent = 'Out of Stock';
            } else if (newQuantity <= 10) {
                statusElement.className = 'status-badge low';
                statusElement.textContent = 'Low Stock';
            } else {
                statusElement.className = 'status-badge in';
                statusElement.textContent = 'In Stock';
            }
        }

        if (barElement) {
            const percentage = Math.min((newQuantity / 200) * 100, 100);
            barElement.style.width = percentage + '%';
            barElement.className = 'stock-fill';
            if (newQuantity <= 10) {
                barElement.classList.add('low');
            } else if (newQuantity <= 50) {
                barElement.classList.add('mid');
            }
        }

        // Update alert list if exists
        const alertItem = document.getElementById(`alert-${productId}`);
        if (alertItem) {
            const stockCount = alertItem.querySelector('.stock-count');
            if (stockCount) {
                stockCount.textContent = newQuantity;
                stockCount.classList.toggle('zero', newQuantity == 0);
                stockCount.classList.toggle('low', newQuantity > 0 && newQuantity <= 10);
            }
        }
    }

    // Toast notification function
    function showToast(message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = `alert-toast ${type}`;
        toast.innerHTML = `
            <i data-lucide="${type === 'success' ? 'check-circle' : 'x-circle'}"></i>
            <span>${message}</span>
        `;

        document.body.appendChild(toast);
        lucide.createIcons();

        setTimeout(() => {
            toast.remove();
        }, 3000);
    }

    // Update dashboard stats (called from AJAX responses)
    window.updateDashboardStats = function() {
        fetch('/dashboard/stats', {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('totalProducts').textContent = data.stats.total_products;
                document.getElementById('totalStock').textContent = new Intl.NumberFormat().format(data.stats.total_stock);
                document.getElementById('lowStockCount').textContent = data.stats.low_stock;

                // Update low stock alerts
                if (document.getElementById('lowStockList')) {
                    updateLowStockAlerts(data.low_stock_products);
                }
            }
        })
        .catch(error => {
            console.error('Error updating stats:', error);
        });
    };

    // Update low stock alerts
    function updateLowStockAlerts(products) {
        const list = document.getElementById('lowStockList');
        if (!list) return;

        list.innerHTML = '';

        if (products.length === 0) {
            list.innerHTML = `
                <div class="empty-state">
                    <i data-lucide="check-circle"></i>
                    <span>All products are well-stocked!</span>
                </div>
            `;
        } else {
            products.forEach(product => {
                const item = document.createElement('div');
                item.className = 'alert-item';
                item.id = `alert-${product.id}`;
                item.innerHTML = `
                    <div class="alert-product">
                        <div class="alert-thumb" style="background: ${product.quantity == 0 ? '#ef444420' : '#f9731620'}; color: ${product.quantity == 0 ? '#ef4444' : '#f97316'}">
                            ${product.name.substring(0, 2).toUpperCase()}
                        </div>
                        <div>
                            <strong>${product.name}</strong>
                            <span>SKU: ${product.sku}</span>
                        </div>
                    </div>
                    <div class="alert-stock">
                        <span class="stock-count ${product.quantity == 0 ? 'zero' : 'low'}">${product.quantity}</span>
                        <span>units left</span>
                        <button class="btn-stock-up" data-id="${product.id}">
                            <i data-lucide="plus"></i>
                        </button>
                    </div>
                `;
                list.appendChild(item);
            });
        }

        lucide.createIcons();
    }

    // Initialize icons
    lucide.createIcons();
});