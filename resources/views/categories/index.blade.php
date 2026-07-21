@extends('layouts.app')

@section('title', 'Categories')

@section('content')
    <h1 class="sh-step-title">Rooms &amp; Services &middot; Categories</h1>
    <p class="sh-step-subtitle">Browse the categories of add-on services and amenities available at Subo Hotel.</p>

    @auth
        @if(auth()->user()->role === 'admin')
            <div class="sh-actions" style="margin-bottom:16px;">
                <a href="{{ route('categories.create') }}" class="sh-btn sh-btn-primary">+ New Category</a>
            </div>
        @endif
    @endauth

    <table class="sh-cost-table">
        <thead>
            <tr>
                <td><strong>Name</strong></td>
                <td><strong>Products</strong></td>
                <td><strong>Status</strong></td>
                <td></td>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td>
                        <a href="{{ route('categories.show', $category) }}">{{ $category->name }}</a>
                    </td>
                    <td>{{ $category->products_count }}</td>
                    <td>{{ $category->is_active ? 'Active' : 'Inactive' }}</td>
                    <td>
                        @if(auth()->user()?->role === 'admin')
                            <a href="{{ route('categories.edit', $category) }}" class="sh-link-btn">Edit</a>
                            <form method="POST" action="{{ route('categories.destroy', $category) }}" class="sh-inline-form" onsubmit="return confirm('Delete this category?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="sh-link-btn">Delete</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="sh-muted">No categories yet.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:20px;">
        {{ $categories->links() }}
    </div>

    <div class="sh-actions" style="margin-top:16px;">
        <a href="{{ route('products.index') }}" class="sh-btn sh-btn-secondary">View Rooms &amp; Services &rarr;</a>
    </div>
@endsection
