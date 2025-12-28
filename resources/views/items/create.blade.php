@extends('layouts.app')

@section('title', 'Create Item')

@section('content')
<div>
    <div>
        <h2>Create Item</h2>
    </div>
    <div>
        <form action="{{ route('items.store') }}" method="POST">
            @csrf
            <div>
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                @error('name')
                    <div>{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3">{{ old('description') }}</textarea>
                @error('description')
                    <div>{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id" required>
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <div>{{ $message }}</div>
                @enderror
            </div>

            <div>
                <div>
                    <label for="quantity">Quantity</label>
                    <input type="number" id="quantity" name="quantity" value="{{ old('quantity', 0) }}" min="0" required>
                    @error('quantity')
                        <div>{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label for="unit_price">Unit Price (Rwf)</label>
                    <input type="number" step="0.01" id="unit_price" name="unit_price" value="{{ old('unit_price', 0) }}" min="0" required>
                    @error('unit_price')
                        <div>{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div>
                <label for="status">Status</label>
                <select id="status" name="status" required>
                    <option value="in_stock" {{ old('status') == 'in_stock' ? 'selected' : '' }}>In Stock</option>
                    <option value="out_of_stock" {{ old('status') == 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                    <option value="discontinued" {{ old('status') == 'discontinued' ? 'selected' : '' }}>Discontinued</option>
                </select>
                @error('status')
                    <div>{{ $message }}</div>
                @enderror
            </div>

            <div>
                <a href="{{ route('items.index') }}">Back</a>
                <button type="submit">Create Item</button>
            </div>
        </form>
    </div>
</div>
@endsection
