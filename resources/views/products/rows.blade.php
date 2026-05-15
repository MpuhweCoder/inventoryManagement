@forelse($products as $product)
<tr id="product-row-{{ $product->id }}">
    @if(auth()->user()->role === 'admin')
    <td>
        <div class="custom-check">
            <input type="checkbox" class="row-check" value="{{ $product->id }}">
            <span class="checkmark"></span>
        </div>
    </td>
    @endif
    <td>
        <div class="product-cell">
            <div class="product-thumb" style="background: hsl({{ crc32($product->name) % 360 }}, 70%, 90%); color: hsl({{ crc32($product->name) % 360 }}, 60%, 40%)">
                {{ strtoupper(substr($product->name, 0, 2)) }}
            </div>
            <div>
                <strong>{{ $product->name }}</strong>
                <span>{{ $product->brand ?? '—' }}</span>
            </div>
        </div>
    </td>
    <td><code>{{ $product->sku }}</code></td>
    <td><span class="category-tag">{{ $product->category }}</span></td>
    <td>${{ number_format($product->price, 2) }}</td>
    <td>
        <div class="stock-cell">
            <span class="stock-num {{ $product->quantity <= 10 ? 'low' : '' }}" id="stock-{{ $product->id }}">{{ $product->quantity }}</span>
            <div class="stock-bar">
                <div class="stock-fill {{ $product->quantity <= 10 ? 'low' : ($product->quantity <= 50 ? 'mid' : '') }}"
                     id="stock-bar-{{ $product->id }}"
                     style="width: {{ min(($product->quantity / 200) * 100, 100) }}%">
                </div>
            </div>
        </div>
    </td>
    <td>
        @if($product->quantity == 0)
            <span class="status-badge out" id="status-{{ $product->id }}">Out of Stock</span>
        @elseif($product->quantity <= 10)
            <span class="status-badge low" id="status-{{ $product->id }}">Low Stock</span>
        @else
            <span class="status-badge in" id="status-{{ $product->id }}">In Stock</span>
        @endif
    </td>
    <td>
        <div class="action-btns">
            <a href="{{ route('products.show', $product) }}" class="action-btn view" title="View">
                <i data-lucide="eye"></i>
            </a>
            @if(auth()->user()->role === 'admin')
            <a href="{{ route('products.edit', $product) }}" class="action-btn edit" title="Edit">
                <i data-lucide="pencil"></i>
            </a>
            @endif
            <button class="action-btn stock-up" data-id="{{ $product->id }}" data-name="{{ $product->name }}" title="Increase">
                <i data-lucide="plus"></i>
            </button>
            <button class="action-btn stock-down" data-id="{{ $product->id }}" data-name="{{ $product->name }}" title="Decrease">
                <i data-lucide="minus"></i>
            </button>
            @if(auth()->user()->role === 'admin')
            <button class="action-btn delete" data-id="{{ $product->id }}" title="Delete">
                <i data-lucide="trash-2"></i>
            </button>
            @endif
        </div>
    </td>
</tr>
@empty
<tr>
    <td colspan="{{ auth()->user()->role === 'admin' ? 7 : 6 }}" class="text-center">
        <div class="empty-state">
            <i data-lucide="inbox"></i>
            <span>No products found</span>
        </div>
    </td>
</tr>
@endforelse