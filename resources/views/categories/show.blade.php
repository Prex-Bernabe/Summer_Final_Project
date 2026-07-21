@extends('layouts.app')

@section('title', $category->name)

@section('content')
    <h1 class="sh-step-title">{{ $category->name }}</h1>
    <p class="sh-step-subtitle">{{ $category->description ?? 'No description provided.' }}</p>
    <p class="sh-muted">Status: {{ $category->is_active ? 'Active' : 'Inactive' }}</p>

    @auth
        @if(auth()->user()->role === 'admin')
            <div class="sh-actions" style="margin-bottom:16px;">
                <a href="{{ route('categories.edit', $category) }}" class="sh-btn sh-btn-secondary">Edit</a>
                <form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="sh-btn sh-btn-secondary">Delete</button>
                </form>
            </div>
        @endif
    @endauth

    <h2 class="sh-side-title" style="font-size:20px;">Products in this category</h2>

    <table class="sh-cost-table">
        <thead>
            <tr>
                <td><strong>Name</strong></td>
                <td><strong>Price</strong></td>
                <td><strong>Stock</strong></td>
                <td></td>
            </tr>
        </thead>
        <tbody>
            @forelse ($category->products as $product)
                <tr>
                    <td><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></td>
                    <td>&#8369;{{ number_format($product->price, 2) }}</td>
                    <td>{{ $product->stock }}</td>
                    <td></td>
                </tr>
            @empty
                <tr><td colspan="4" class="sh-muted">No products in this category yet.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="sh-actions" style="margin-top:20px;">
        <a href="{{ route('categories.index') }}" class="sh-btn sh-btn-secondary">&larr; Back to Categories</a>
    </div>
@endsection
