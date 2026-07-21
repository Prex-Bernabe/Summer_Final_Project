@extends('layouts.app')

@section('title', 'Rooms & Services')

@section('content')
    <h1 class="sh-step-title">Rooms &amp; Services</h1>
    <p class="sh-step-subtitle">Add-on services and amenities you can request during your stay.</p>

    <form method="GET" action="{{ route('products.index') }}" class="sh-field-row" style="align-items:flex-end;">
        <div class="sh-field">
            <label for="category">Filter by Category</label>
            <select id="category" name="category" onchange="this.form.submit()">
                <option value="">-- All Categories --</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->slug }}" @selected($activeCategory === $cat->slug)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
    </form>

    @auth
        @if(auth()->user()->role === 'admin')
            <div class="sh-actions" style="margin-bottom:16px;">
                <a href="{{ route('products.create') }}" class="sh-btn sh-btn-primary">+ New Service</a>
            </div>
        @endif
    @endauth

    <div class="sh-product-grid">
        @forelse ($products as $product)
            @include('partials.product-card', ['product' => $product])
        @empty
            <p class="sh-product-empty">No products found.</p>
        @endforelse
    </div>

    <div style="margin-top:20px;">
        {{ $products->links() }}
    </div>

    <div class="sh-actions" style="margin-top:16px;">
        <a href="{{ route('categories.index') }}" class="sh-btn sh-btn-secondary">&larr; View Categories</a>
    </div>
@endsection
