@extends('layouts.app')

@section('title', 'Edit Category')

@section('content')
<div>
    <div>
        <h2>Edit Category</h2>
    </div>
    <div>
        <form action="{{ route('categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')
            <div>
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required>
                @error('name')
                    <div>{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3">{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <div>{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label>
                    <input type="checkbox" id="status" name="status" value="1" {{ old('status', $category->status) ? 'checked' : '' }}>
                    <span>Active</span>
                </label>
                @error('status')
                    <div>{{ $message }}</div>
                @enderror
            </div>

            <div>
                <a href="{{ route('categories.index') }}">Back</a>
                <button type="submit">Update Category</button>
            </div>
        </form>
    </div>
</div>
@endsection
