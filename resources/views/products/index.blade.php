@extends('layouts.app')
@section('title', 'Products')
@section('page-title', 'Products')

@section('content')
<div class="products-page">
    <div class="page-header">
        <div>
            <h1>Product Inventory</h1>
            <p>Manage your product catalog and stock levels</p>
        </div>
        @if(auth()->user()->role === 'admin')
        <a href="{{ route('products.create') }}" class="btn-primary">
            <i data-lucide="plus"></i> Add New Product
        </a>
        @endif
    </div>

    <div class="filters-section">
        <div class="search-box">
            <i data-lucide="search"></i>
            <input type="text" id="productSearch" placeholder="Search products..." value="{{ request('search') }}">
        </div>

        <div class="filter-group">
            <select id="categoryFilter">
                <option value="">All Categories</option>
                @foreach($products->pluck('category')->unique()->filter() as $category)
                <option value="{{ $category }}" {{ request('category') === $category ? 'selected' : '' }}>{{ $category }}</option>
                @endforeach
            </select>

            <select id="stockFilter">
                <option value="">All Stock Levels</option>
                <option value="in" {{ request('stock') === 'in' ? 'selected' : '' }}>In Stock</option>
                <option value="low" {{ request('stock') === 'low' ? 'selected' : '' }}>Low Stock</option>
                <option value="out" {{ request('stock') === 'out' ? 'selected' : '' }}>Out of Stock</option>
            </select>
        </div>
    </div>

    <div class="products-table">
        <table>
            <thead>
                <tr>
                    @if(auth()->user()->role === 'admin')
                    <th>
                        <div class="custom-check">
                            <input type="checkbox" id="selectAll">
                            <span class="checkmark"></span>
                        </div>
                    </th>
                    @endif
                    <th>Product</th>
                    <th>SKU</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="productsBody">
                @include('products.rows', ['products' => $products])
            </tbody>
        </table>
    </div>

    <div class="pagination-wrapper">
        {{ $products->links() }}
    </div>

    @if(auth()->user()->role === 'admin')
    <div class="bulk-actions" id="bulkActions" style="display: none;">
        <button class="btn-danger" id="bulkDelete">
            <i data-lucide="trash-2"></i> Delete Selected
        </button>
    </div>
    @endif
</div>

{{-- Stock Update Modal --}}
<div class="modal fade" id="stockModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="stockModalTitle">Update Stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="stock-modal-product" id="stockModalProduct"></div>
                <div class="stock-input-area">
                    <label class="form-group">
                        <span class="required">Quantity</span>
                        <div class="quantity-controls">
                            <button type="button" class="qty-btn" id="qtyMinus">
                                <i data-lucide="minus"></i>
                            </button>
                            <input type="number" id="stockQty" value="1" min="1" max="9999">
                            <button type="button" class="qty-btn" id="qtyPlus">
                                <i data-lucide="plus"></i>
                            </button>
                        </div>
                    </label>
                </div>
                <input type="hidden" id="stockProductId">
                <input type="hidden" id="stockAction">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn-confirm" id="confirmStock">
                    <span>Confirm Update</span>
                    <i data-lucide="check"></i>
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Delete Confirmation Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Product?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>This action cannot be undone. This will permanently delete the product and all associated stock history.</p>
                <input type="hidden" id="deleteProductId">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn-danger" id="confirmDelete">
                    <i data-lucide="trash-2"></i> Delete Product
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="{{ asset('assets/js/products.js') }}"></script>
@endpush
@endsection
