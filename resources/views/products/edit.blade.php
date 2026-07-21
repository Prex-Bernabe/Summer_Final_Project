@extends('layouts.app')

@section('title', 'Edit Service')

@section('content')
    <h1 class="sh-step-title">Edit Service</h1>

    <form method="POST" action="{{ route('products.update', $product) }}" novalidate>
        @csrf
        @method('PUT')

        <div class="sh-field">
            <label for="category_id">Category</label>
            <select id="category_id" name="category_id" class="@error('category_id') is-invalid @enderror">
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected((int) old('category_id', $product->category_id) === $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
            @error('category_id') <span class="sh-field-error">{{ $message }}</span> @enderror
        </div>

        <div class="sh-field">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}"
                   class="@error('name') is-invalid @enderror">
            @error('name') <span class="sh-field-error">{{ $message }}</span> @enderror
        </div>

        <div class="sh-field">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="3"
                      class="@error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
            @error('description') <span class="sh-field-error">{{ $message }}</span> @enderror
        </div>

        <div class="sh-field-row">
            <div class="sh-field">
                <label for="price">Price (&#8369;)</label>
                <input type="number" step="0.01" min="0" id="price" name="price" value="{{ old('price', $product->price) }}"
                       class="@error('price') is-invalid @enderror">
                @error('price') <span class="sh-field-error">{{ $message }}</span> @enderror
            </div>

            <div class="sh-field">
                <label for="stock">Stock</label>
                <input type="number" min="0" id="stock" name="stock" value="{{ old('stock', $product->stock) }}"
                       class="@error('stock') is-invalid @enderror">
                @error('stock') <span class="sh-field-error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="sh-field">
            <label class="sh-checkbox-label">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))>
                Active
            </label>
        </div>

        <div class="sh-actions">
            <a href="{{ route('products.show', $product) }}" class="sh-btn sh-btn-secondary">Cancel</a>
            <button type="submit" class="sh-btn sh-btn-primary">Save Changes</button>
        </div>
    </form>
@endsection
