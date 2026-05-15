@extends('layouts.app')
@section('title', 'Edit Product')
@section('page-title', 'Edit Product')

@section('content')
<div class="form-page">
    <div class="page-header">
        <div>
            <h1>Edit Product</h1>
            <p>Update details for <strong>{{ $product->name }}</strong></p>
        </div>
        <a href="{{ route('products.index') }}" class="btn-secondary">
            <i data-lucide="arrow-left"></i> Back
        </a>
    </div>

    <div class="form-grid">
        <div class="form-main">
            <div class="card-panel">
                <div class="panel-header">
                    <h3>Product Information</h3>
                </div>

                <form action="{{ route('products.update', $product) }}" method="POST" id="productForm">
                    @csrf
                    @method('PUT')

                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Product Name <span class="required">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}"
                                   class="{{ $errors->has('name') ? 'is-invalid' : '' }}" required>
                            @error('name')<span class="field-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="sku">SKU <span class="required">*</span></label>
                            <input type="text" id="sku" name="sku" value="{{ old('sku', $product->sku) }}"
                                   class="{{ $errors->has('sku') ? 'is-invalid' : '' }}" required>
                            @error('sku')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="3">{{ old('description', $product->description) }}</textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="category">Category <span class="required">*</span></label>
                            <select id="category" name="category" required>
                                @foreach(['Electronics', 'Supermarket', 'Services', 'Appliances', 'Accessories', 'Office Supplies', 'Other'] as $cat)
                                    <option value="{{ $cat }}" {{ old('category', $product->category) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="brand">Brand</label>
                            <input type="text" id="brand" name="brand" value="{{ old('brand', $product->brand) }}">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="price">Price (USD) <span class="required">*</span></label>
                            <div class="input-prefix">
                                <span>$</span>
                                <input type="number" id="price" name="price"
                                       value="{{ old('price', $product->price) }}"
                                       step="0.01" min="0" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="low_stock_threshold">Low Stock Threshold</label>
                            <input type="number" id="low_stock_threshold" name="low_stock_threshold"
                                   value="{{ old('low_stock_threshold', $product->low_stock_threshold) }}" min="0">
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('products.index') }}" class="btn-cancel">Cancel</a>
                        <button type="submit" class="btn-primary">
                            <i data-lucide="save"></i>
                            Update Product
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="form-side">
            <div class="card-panel">
                <div class="panel-header">
                    <h3>Current Stock</h3>
                </div>
                <div class="stock-summary-card">
                    <div class="stock-big" id="stock-{{ $product->id }}">{{ $product->quantity }}</div>
                    <span>units in stock</span>
                    <div class="stock-quick-actions">
                        <button class="btn-stock-up stock-up" data-id="{{ $product->id }}" data-name="{{ $product->name }}">
                            <i data-lucide="plus"></i> Add Stock
                        </button>
                        <button class="btn-stock-down stock-down" data-id="{{ $product->id }}" data-name="{{ $product->name }}">
                            <i data-lucide="minus"></i> Remove
                        </button>
                    </div>
                </div>
            </div>

            <div class="card-panel danger-zone">
                <div class="panel-header">
                    <h3>Danger Zone</h3>
                </div>
                <p>Permanently delete this product and all its history.</p>
                <button class="btn-danger-outline delete" data-id="{{ $product->id }}">
                    <i data-lucide="trash-2"></i> Delete Product
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Stock Update Modal --}}
<div class="modal fade" id="stockModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content custom-modal">
            <div class="modal-header">
                <h5 class="modal-title" id="stockModalTitle">Update Stock</h5>
                <button type="button" class="modal-close" data-bs-dismiss="modal">
                    <i data-lucide="x"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="stock-input-area">
                    <label>Quantity</label>
                    <div class="qty-control">
                        <button type="button" id="qtyMinus"><i data-lucide="minus"></i></button>
                        <input type="number" id="stockQty" value="1" min="1">
                        <button type="button" id="qtyPlus"><i data-lucide="plus"></i></button>
                    </div>
                </div>
                <input type="hidden" id="stockProductId">
                <input type="hidden" id="stockAction">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn-confirm" id="confirmStock">Confirm <i data-lucide="check"></i></button>
            </div>
        </div>
    </div>
</div>

{{-- Delete Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content custom-modal">
            <div class="modal-body text-center delete-confirm">
                <div class="delete-icon"><i data-lucide="trash-2"></i></div>
                <h4>Delete Product?</h4>
                <p>This cannot be undone.</p>
                <input type="hidden" id="deleteProductId">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn-danger" id="confirmDelete">
                    <i data-lucide="trash-2"></i> Delete
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/products.js') }}"></script>
<script src="{{ asset('assets/js/product-form.js') }}"></script>
@endpush