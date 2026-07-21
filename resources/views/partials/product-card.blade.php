{{-- Reusable product/service card — image on top, name+price, meta pills, action buttons --}}
<div class="sh-product-card">
    <div class="sh-product-media">
        @php
            $displayImage = $product->image_url;
        @endphp
        <img src="{{ $displayImage }}" alt="{{ $product->name }}" loading="lazy">

        <span class="sh-product-tag">{{ $product->category->name ?? 'Uncategorized' }}</span>

        @if($product->stock <= 0)
            <span class="sh-product-badge is-low">Out of stock</span>
        @elseif($product->stock <= 3)
            <span class="sh-product-badge is-low">{{ $product->stock }} left</span>
        @endif
    </div>

    <div class="sh-product-body">
        <div class="sh-product-top-row">
            <h3 class="sh-product-name">{{ $product->name }}</h3>
            <span class="sh-product-price">&#8369;{{ number_format($product->price, 2) }}</span>
        </div>

        <p class="sh-product-sub">
            {{ $product->category->name ?? 'Uncategorized' }} &middot;
            {{ $product->stock > 0 ? $product->stock . ' in stock' : 'Currently unavailable' }}
        </p>

        <div class="sh-product-meta-row">
            <span class="sh-product-meta-pill">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 8L12 3 3 8l9 5 9-5z"/><path d="M3 8v8l9 5 9-5V8"/></svg>
                {{ $product->stock }} {{ Str::plural('unit', $product->stock) }}
            </span>
            <span class="sh-product-meta-pill">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20.6 12.6L12.6 4.6a2 2 0 00-1.4-.6H5a1 1 0 00-1 1v6.2a2 2 0 00.6 1.4l8 8a2 2 0 002.8 0l5.2-5.2a2 2 0 000-2.8z"/><circle cx="8" cy="8" r="1.3"/></svg>
                {{ $product->category->name ?? '—' }}
            </span>
            <span class="sh-product-meta-pill">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M8.5 12.3l2.3 2.3 4.7-4.7"/></svg>
                {{ $product->is_active ? 'Available' : 'Unavailable' }}
            </span>
        </div>

        <div class="sh-product-actions">
            <a href="{{ route('products.show', $product) }}" class="sh-btn sh-btn-outline-gold sh-btn-sm">Details</a>
            <a href="{{ route('sales.start') }}" class="sh-btn sh-btn-confirm sh-btn-sm">Book a Stay</a>
        </div>

        @auth
            @if(auth()->user()->role === 'admin')
                <div class="sh-product-admin-row">
                    <a href="{{ route('products.edit', $product) }}" class="sh-link-btn">Edit</a>
                    <form method="POST" action="{{ route('products.destroy', $product) }}" class="sh-inline-form" onsubmit="return confirm('Delete this product?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="sh-link-btn">Delete</button>
                    </form>
                </div>
            @endif
        @endauth
    </div>
</div>
