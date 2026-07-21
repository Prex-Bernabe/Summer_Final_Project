@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <h1 class="sh-step-title">{{ $product->name }}</h1>
    <p class="sh-muted">Category: <a href="{{ route('categories.show', $product->category) }}">{{ $product->category->name }}</a></p>

    <p class="sh-step-subtitle">{{ $product->description ?? 'No description provided.' }}</p>

    <table class="sh-cost-table">
        <tr>
            <td>Price</td>
            <td>&#8369;{{ number_format($product->price, 2) }}</td>
        </tr>
        <tr>
            <td>Stock</td>
            <td>{{ $product->stock > 0 ? $product->stock . ' available' : 'Out of stock' }}</td>
        </tr>
        <tr>
            <td>Status</td>
            <td>{{ $product->is_active ? 'Active' : 'Inactive' }}</td>
        </tr>
    </table>

    @auth
        @if(auth()->user()->role === 'admin')
            <div class="sh-actions" style="margin-top:20px;">
                <a href="{{ route('products.edit', $product) }}" class="sh-btn sh-btn-secondary">Edit</a>
                <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Delete this product?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="sh-btn sh-btn-secondary">Delete</button>
                </form>
            </div>
        @endif
    @endauth

    <div class="sh-actions" style="margin-top:16px;">
        <a href="{{ route('products.index') }}" class="sh-btn sh-btn-secondary">&larr; Back to Rooms &amp; Services</a>
    </div>
@endsection
