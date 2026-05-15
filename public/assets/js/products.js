/**
 * InvenTrack — products.js
 * Handles: AJAX delete, stock update, search, bulk actions
 * CSRF token is included on every request.
 */

document.addEventListener('DOMContentLoaded', () => {

    // ── CSRF Token helper ──────────────────────────────────────
    function csrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    }

    function ajaxHeaders() {
        return {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken(),
            'X-Requested-With': 'XMLHttpRequest',
        };
    }

    // ── Toast helper ───────────────────────────────────────────
    function showToast(message, type = 'success') {
        document.querySelectorAll('.alert-toast').forEach(t => t.remove());
        const icon = type === 'success' ? 'check-circle' : 'x-circle';
        const toast = document.createElement('div');
        toast.className = `alert-toast ${type}`;
        toast.innerHTML = `<i data-lucide="${icon}"></i><span>${message}</span>`;
        document.body.appendChild(toast);
        if (typeof lucide !== 'undefined') lucide.createIcons();
        setTimeout(() => toast.remove(), 4000);
    }

    // ── Stock Update Modal ─────────────────────────────────────
    const stockModal   = document.getElementById('stockModal');
    const stockModalBS = stockModal ? bootstrap.Modal.getOrCreateInstance(stockModal) : null;

    let currentProductId   = null;
    let currentProductName = null;

    // Open modal on stock-up / stock-down click
    document.addEventListener('click', (e) => {
        const upBtn   = e.target.closest('.stock-up');
        const downBtn = e.target.closest('.stock-down');

        if (upBtn || downBtn) {
            e.preventDefault();
            const btn = upBtn || downBtn;
            currentProductId   = btn.dataset.id;
            currentProductName = btn.dataset.name || 'this product';
            const action = upBtn ? 'increase' : 'decrease';

            document.getElementById('stockProductId').value = currentProductId;
            document.getElementById('stockAction').value    = action;
            document.getElementById('stockQty').value       = 1;

            const titleEl = document.getElementById('stockModalTitle');
            if (titleEl) {
                titleEl.textContent = action === 'increase' ? '📦 Increase Stock' : '📉 Decrease Stock';
            }

            const productEl = document.getElementById('stockModalProduct');
            if (productEl) {
                productEl.innerHTML = `
                    <strong>${currentProductName}</strong>
                    <span style="margin-left:8px;color:var(--text-muted);font-size:0.8rem;">ID: #${currentProductId}</span>
                `;
            }

            stockModalBS?.show();
        }
    });

    // Qty +/-
    document.getElementById('qtyPlus')?.addEventListener('click', () => {
        const input = document.getElementById('stockQty');
        input.value = Math.min(9999, parseInt(input.value || 1) + 1);
    });
    document.getElementById('qtyMinus')?.addEventListener('click', () => {
        const input = document.getElementById('stockQty');
        input.value = Math.max(1, parseInt(input.value || 2) - 1);
    });

    // Confirm stock update
    document.getElementById('confirmStock')?.addEventListener('click', () => {
        const productId = document.getElementById('stockProductId').value;
        const action    = document.getElementById('stockAction').value;
        const qty       = parseInt(document.getElementById('stockQty').value);

        if (!productId || !action || qty < 1) return;

        const btn = document.getElementById('confirmStock');
        btn.disabled = true;
        btn.innerHTML = '<div class="spin" style="width:16px;height:16px;border:2px solid rgba(0,0,0,0.2);border-top-color:#0d0f12;border-radius:50%;animation:spin 0.7s linear infinite;"></div>';

        fetch(`/products/${productId}/stock`, {
            method: 'POST',
            headers: ajaxHeaders(),
            body: JSON.stringify({ action, quantity: qty }),
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                stockModalBS?.hide();
                updateStockUI(productId, data.quantity, data.status, data.label);
                showToast(data.message, 'success');
            } else {
                showToast(data.message || 'Update failed', 'error');
            }
        })
        .catch(() => showToast('Network error. Please try again.', 'error'))
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = '<span>Confirm Update</span><i data-lucide="check"></i>';
            if (typeof lucide !== 'undefined') lucide.createIcons();
        });
    });

    // Update DOM after stock change
    function updateStockUI(productId, quantity, status, label) {
        // Stock number
        const stockEl = document.getElementById(`stock-${productId}`);
        if (stockEl) {
            stockEl.textContent = quantity;
            stockEl.className = 'stock-num' + (quantity <= 10 ? ' low' : '');
        }

        // Stock bar
        const barEl = document.getElementById(`stock-bar-${productId}`);
        if (barEl) {
            const pct = Math.min((quantity / 200) * 100, 100);
            barEl.style.width = `${pct}%`;
            barEl.className = 'stock-fill' + (quantity <= 10 ? ' low' : quantity <= 50 ? ' mid' : '');
        }

        // Status badge
        const statusEl = document.getElementById(`status-${productId}`);
        if (statusEl) {
            statusEl.textContent = label;
            statusEl.className = `status-badge ${status}`;
        }

        // Row highlight
        const row = document.getElementById(`product-row-${productId}`);
        if (row) {
            row.style.transition = 'background 0.3s ease';
            row.style.background = status === 'in'
                ? 'rgba(52,211,153,0.06)'
                : status === 'low'
                    ? 'rgba(251,191,36,0.06)'
                    : 'rgba(248,113,113,0.06)';
            setTimeout(() => { row.style.background = ''; }, 1200);
        }

        // Big stock number (edit page)
        const bigEl = document.getElementById(`stock-${productId}`);
        if (bigEl && bigEl.classList.contains('stock-big')) {
            bigEl.textContent = quantity;
        }
    }

    // ── Delete Product ─────────────────────────────────────────
    const deleteModal   = document.getElementById('deleteModal');
    const deleteModalBS = deleteModal ? bootstrap.Modal.getOrCreateInstance(deleteModal) : null;

    document.addEventListener('click', (e) => {
        const deleteBtn = e.target.closest('.delete');
        if (deleteBtn && deleteBtn.dataset.id) {
            e.preventDefault();
            document.getElementById('deleteProductId').value = deleteBtn.dataset.id;
            deleteModalBS?.show();
        }
    });

    document.getElementById('confirmDelete')?.addEventListener('click', () => {
        const productId = document.getElementById('deleteProductId').value;
        if (!productId) return;

        const btn = document.getElementById('confirmDelete');
        btn.disabled = true;
        btn.innerHTML = 'Deleting...';

        fetch(`/products/${productId}`, {
            method: 'DELETE',
            headers: ajaxHeaders(),
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                deleteModalBS?.hide();

                const row = document.getElementById(`product-row-${productId}`);
                if (row) {
                    row.style.transition = 'all 0.3s ease';
                    row.style.opacity = '0';
                    row.style.transform = 'translateX(-20px)';
                    setTimeout(() => row.remove(), 300);
                }

                // Remove from alert list
                const alertItem = document.getElementById(`alert-${productId}`);
                alertItem?.remove();

                showToast(data.message, 'success');
            } else {
                showToast('Could not delete product.', 'error');
            }
        })
        .catch(() => showToast('Network error.', 'error'))
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = '<i data-lucide="trash-2"></i> Delete';
            if (typeof lucide !== 'undefined') lucide.createIcons();
        });
    });

    // ── Live Search (Product Table) ────────────────────────────
    const productSearch = document.getElementById('productSearch');
    const productsBody  = document.getElementById('productsBody');
    const spinner       = document.getElementById('searchSpinner');
    const categoryFilter= document.getElementById('categoryFilter');
    const stockFilter   = document.getElementById('stockFilter');

    let searchDebounce;

    function doSearch() {
        const q    = productSearch?.value ?? '';
        const cat  = categoryFilter?.value ?? '';
        const stk  = stockFilter?.value ?? '';

        const params = new URLSearchParams();
        if (q)   params.set('search', q);
        if (cat) params.set('category', cat);
        if (stk) params.set('stock', stk);

        spinner && (spinner.style.display = 'flex');

        fetch(`/products?${params}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html',
            }
        })
        .then(r => r.text())
        .then(html => {
            // Parse and extract tbody content
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const newBody = doc.getElementById('productsBody');
            if (productsBody && newBody) {
                productsBody.innerHTML = newBody.innerHTML;
                if (typeof lucide !== 'undefined') lucide.createIcons();
            }
        })
        .catch(() => {})
        .finally(() => {
            spinner && (spinner.style.display = 'none');
        });
    }

    productSearch?.addEventListener('input', () => {
        clearTimeout(searchDebounce);
        searchDebounce = setTimeout(doSearch, 350);
    });

    categoryFilter?.addEventListener('change', doSearch);
    stockFilter?.addEventListener('change', doSearch);

    // ── Bulk Select ────────────────────────────────────────────
    const selectAll = document.getElementById('selectAll');
    const bulkBar   = document.getElementById('bulkBar');
    const selectedCountEl = document.getElementById('selectedCount');

    selectAll?.addEventListener('change', () => {
        document.querySelectorAll('.row-check').forEach(cb => {
            cb.checked = selectAll.checked;
        });
        updateBulkBar();
    });

    document.addEventListener('change', (e) => {
        if (e.target.classList.contains('row-check')) {
            updateBulkBar();
        }
    });

    function updateBulkBar() {
        const checked = document.querySelectorAll('.row-check:checked');
        if (!bulkBar) return;
        if (checked.length > 0) {
            bulkBar.style.display = 'flex';
            if (selectedCountEl) selectedCountEl.textContent = `${checked.length} selected`;
        } else {
            bulkBar.style.display = 'none';
        }
    }

    document.getElementById('bulkDelete')?.addEventListener('click', () => {
        const ids = [...document.querySelectorAll('.row-check:checked')].map(cb => cb.value);
        if (!ids.length) return;

        if (!confirm(`Delete ${ids.length} product(s)? This cannot be undone.`)) return;

        Promise.all(ids.map(id =>
            fetch(`/products/${id}`, {
                method: 'DELETE',
                headers: ajaxHeaders(),
            }).then(r => r.json())
        ))
        .then(results => {
            results.forEach((data, i) => {
                if (data.success) {
                    const row = document.getElementById(`product-row-${ids[i]}`);
                    row?.remove();
                }
            });
            bulkBar.style.display = 'none';
            showToast(`${ids.length} product(s) deleted.`, 'success');
        })
        .catch(() => showToast('Some deletions failed.', 'error'));
    });

});