@extends('layouts.app')
@section('title', 'Add Product')
@section('page-title', 'Add Product')

@section('content')
<div class="form-page">
    <div class="page-header">
        <div>
            <h1>Add New Product</h1>
            <p>Fill in the details to add a product to inventory</p>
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

                <form action="{{ route('products.store') }}" method="POST" id="productForm">
                    @csrf

                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Product Name <span class="required">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}"
                                   placeholder="e.g. MacBook Pro 14-inch"
                                   class="{{ $errors->has('name') ? 'is-invalid' : '' }}" required>
                            @error('name')<span class="field-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="sku">SKU <span class="required">*</span></label>
                            <div class="input-with-btn">
                                <input type="text" id="sku" name="sku" value="{{ old('sku') }}"
                                       placeholder="e.g. MBP-14-2024"
                                       class="{{ $errors->has('sku') ? 'is-invalid' : '' }}" required>
                                <button type="button" id="generateSku" class="btn-inline">Generate</button>
                            </div>
                            @error('sku')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="3"
                                  placeholder="Product description...">{{ old('description') }}</textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="category">Category <span class="required">*</span></label>
                            <select id="category" name="category" class="{{ $errors->has('category') ? 'is-invalid' : '' }}" required>
                                <option value="">Select category</option>
                                @foreach(['Electronics', 'Supermarket', 'Services', 'Appliances', 'Accessories', 'Office Supplies', 'Other'] as $cat)
                                    <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                            @error('category')<span class="field-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="brand">Brand</label>
                            <input type="text" id="brand" name="brand" value="{{ old('brand') }}" placeholder="e.g. Apple">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="price">Price (USD) <span class="required">*</span></label>
                            <div class="input-prefix">
                                <span>$</span>
                                <input type="number" id="price" name="price" value="{{ old('price') }}"
                                       placeholder="0.00" step="0.01" min="0"
                                       class="{{ $errors->has('price') ? 'is-invalid' : '' }}" required>
                            </div>
                            @error('price')<span class="field-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="quantity">Initial Stock <span class="required">*</span></label>
                            <input type="number" id="quantity" name="quantity" value="{{ old('quantity', 0) }}"
                                   placeholder="0" min="0"
                                   class="{{ $errors->has('quantity') ? 'is-invalid' : '' }}" required>
                            @error('quantity')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="low_stock_threshold">Low Stock Threshold</label>
                        <input type="number" id="low_stock_threshold" name="low_stock_threshold"
                               value="{{ old('low_stock_threshold', 10) }}" min="0">
                        <span class="field-hint">Alert when stock falls below this number</span>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('products.index') }}" class="btn-cancel">Cancel</a>
                        <button type="submit" class="btn-primary">
                            <i data-lucide="save"></i>
                            Save Product
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="form-side">
            <div class="card-panel">
                <div class="panel-header">
                    <h3>Preview</h3>
                </div>
                <div class="product-preview" id="productPreview">
                    <div class="preview-thumb" id="previewThumb">PR</div>
                    <div class="preview-name" id="previewName">Product Name</div>
                    <div class="preview-sku" id="previewSku">SKU-000</div>
                    <div class="preview-meta">
                        <span id="previewCat">Category</span>
                        <span id="previewPrice">$0.00</span>
                    </div>
                    <div class="preview-stock">
                        <span>Stock:</span>
                        <strong id="previewQty">0</strong>
                    </div>
                </div>
            </div>

            <div class="card-panel">
                <div class="panel-header">
                    <h3>Tips</h3>
                </div>
                <div class="tips-list">
                    <div class="tip-item">
                        <i data-lucide="info"></i>
                        <span>SKU must be unique across all products</span>
                    </div>
                    <div class="tip-item">
                        <i data-lucide="alert-circle"></i>
                        <span>Products with stock ≤ threshold will trigger low-stock alerts</span>
                    </div>
                    <div class="tip-item">
                        <i data-lucide="check-circle"></i>
                        <span>You can adjust stock at any time after creation</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/product-form.js') }}"></script>
@endpush