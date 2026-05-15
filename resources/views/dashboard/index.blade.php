@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="dashboard-page">

    {{-- Stats Grid --}}
    <div class="stats-grid">
        <div class="stat-card" data-color="blue">
            <div class="stat-icon">
                <i data-lucide="box"></i>
            </div>
            <div class="stat-body">
                <span class="stat-label">Total Products</span>
                <span class="stat-value" id="totalProducts">{{ $stats['total_products'] }}</span>
                <span class="stat-change up">
                    <i data-lucide="trending-up"></i> Active inventory
                </span>
            </div>
        </div>

        <div class="stat-card" data-color="green">
            <div class="stat-icon">
                <i data-lucide="layers"></i>
            </div>
            <div class="stat-body">
                <span class="stat-label">Total Stock</span>
                <span class="stat-value" id="totalStock">{{ number_format($stats['total_stock']) }}</span>
                <span class="stat-change up">
                    <i data-lucide="trending-up"></i> Units available
                </span>
            </div>
        </div>

        <div class="stat-card" data-color="amber">
            <div class="stat-icon">
                <i data-lucide="alert-triangle"></i>
            </div>
            <div class="stat-body">
                <span class="stat-label">Low Stock</span>
                <span class="stat-value" id="lowStockCount">{{ $stats['low_stock'] }}</span>
                <span class="stat-change {{ $stats['low_stock'] > 0 ? 'down' : 'up' }}">
                    <i data-lucide="{{ $stats['low_stock'] > 0 ? 'alert-circle' : 'check-circle' }}"></i>
                    {{ $stats['low_stock'] > 0 ? 'Needs attention' : 'All good' }}
                </span>
            </div>
        </div>

        <div class="stat-card" data-color="purple">
            <div class="stat-icon">
                <i data-lucide="tag"></i>
            </div>
            <div class="stat-body">
                <span class="stat-label">Categories</span>
                <span class="stat-value">{{ $stats['categories'] }}</span>
                <span class="stat-change up">
                    <i data-lucide="grid-2x2"></i> Product types
                </span>
            </div>
        </div>
    </div>

    {{-- Main Grid --}}
    <div class="dashboard-grid">

        {{-- Recent Products --}}
        <div class="dashboard-panel">
            <div class="panel-header">
                <h3>Recent Products</h3>
                <a href="{{ route('products.index') }}" class="panel-link">View All</a>
            </div>
            <p class="panel-subtitle">Latest added to inventory</p>

            <div class="products-list">
                @forelse($recentProducts as $product)
                <div class="product-item">
                    <div class="product-thumb" style="background: {{ $product->color ?? '#6366f1' }}20; color: {{ $product->color ?? '#6366f1' }}">
                        {{ strtoupper(substr($product->name, 0, 2)) }}
                    </div>
                    <div class="product-info">
                        <strong>{{ $product->name }}</strong>
                        <span>{{ $product->brand ?? '—' }} • {{ $product->category }}</span>
                    </div>
                    <div class="product-stock">
                        <span class="stock-num {{ $product->quantity <= 10 ? 'low' : '' }}">{{ $product->quantity }}</span>
                        <div class="stock-bar">
                            <div class="stock-fill {{ $product->quantity <= 10 ? 'low' : ($product->quantity <= 50 ? 'mid' : '') }}" style="width: {{ min(($product->quantity / 200) * 100, 100) }}%"></div>
                        </div>
                    </div>
                    <div class="product-actions">
                        <a href="{{ route('products.show', $product) }}" class="action-btn view" title="View">
                            <i data-lucide="eye"></i>
                        </a>
                        @if(auth()->user()->role === 'admin')
                        <a href="{{ route('products.edit', $product) }}" class="action-btn edit" title="Edit">
                            <i data-lucide="pencil"></i>
                        </a>
                        @endif
                        <button class="action-btn stock-up" data-id="{{ $product->id }}" title="Increase Stock">
                            <i data-lucide="plus"></i>
                        </button>
                        <button class="action-btn stock-down" data-id="{{ $product->id }}" title="Decrease Stock">
                            <i data-lucide="minus"></i>
                        </button>
                    </div>
                </div>
                @empty
                <div class="empty-state">
                    <i data-lucide="inbox"></i>
                    <span>No products found</span>
                </div>
                @endforelse
            </div>

            @if(auth()->user()->role === 'admin')
            <div class="text-center mt-4">
                <a href="{{ route('products.create') }}" class="btn-primary">
                    <i data-lucide="plus"></i> Add New Product
                </a>
            </div>
            @endif
        </div>

        {{-- Low Stock Alert Panel --}}
        <div class="dashboard-panel">
            <div class="panel-header">
                <h3>Low Stock Alerts</h3>
                <span class="panel-link">{{ $lowStockProducts->count() }} items</span>
            </div>
            <p class="panel-subtitle">Products that need restocking</p>

            <div class="alert-list" id="lowStockList">
                @forelse($lowStockProducts as $product)
                <div class="alert-item" id="alert-{{ $product->id }}">
                    <div class="alert-product">
                        <div class="alert-thumb" style="background: {{ $product->quantity == 0 ? '#ef444420' : '#f9731620' }}; color: {{ $product->quantity == 0 ? '#ef4444' : '#f97316' }}">
                            {{ strtoupper(substr($product->name, 0, 2)) }}
                        </div>
                        <div>
                            <strong>{{ $product->name }}</strong>
                            <span>SKU: {{ $product->sku }}</span>
                        </div>
                    </div>
                    <div class="alert-stock">
                        <span class="stock-count {{ $product->quantity == 0 ? 'zero' : 'low' }}">{{ $product->quantity }}</span>
                        <span>units left</span>
                        <button class="btn-stock-up" data-id="{{ $product->id }}">
                            <i data-lucide="plus"></i>
                        </button>
                    </div>
                </div>
                @empty
                <div class="empty-state">
                    <i data-lucide="check-circle"></i>
                    <span>All products are well-stocked!</span>
                </div>
                @endforelse
            </div>
        </div>

    </div>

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
                            <input type="number" id="stockQty" value="1" min="1" max="9999" class="form-control">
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
@endsection

@push('scripts')
<script src="{{ asset('assets/js/dashboard.js') }}"></script>
@endpush