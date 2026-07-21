@extends('layouts.app')

@section('title', 'Edit Category')

@section('content')
    <h1 class="sh-step-title">Edit Category</h1>

    <form method="POST" action="{{ route('categories.update', $category) }}" novalidate>
        @csrf
        @method('PUT')

        <div class="sh-field">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}"
                   class="@error('name') is-invalid @enderror">
            @error('name') <span class="sh-field-error">{{ $message }}</span> @enderror
        </div>

        <div class="sh-field">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="3"
                      class="@error('description') is-invalid @enderror">{{ old('description', $category->description) }}</textarea>
            @error('description') <span class="sh-field-error">{{ $message }}</span> @enderror
        </div>

        <div class="sh-field">
            <label class="sh-checkbox-label">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active))>
                Active
            </label>
        </div>

        <div class="sh-actions">
            <a href="{{ route('categories.show', $category) }}" class="sh-btn sh-btn-secondary">Cancel</a>
            <button type="submit" class="sh-btn sh-btn-primary">Save Changes</button>
        </div>
    </form>
@endsection
