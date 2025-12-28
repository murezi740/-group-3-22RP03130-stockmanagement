@extends('layouts.app')

@section('title', 'Create Category')

@section('content')
<div>
    <div>
        <h2>Create Category</h2>
    </div>
    <div>
        <form action="{{ route('categories.store') }}" method="POST">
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
                <label>
                    <input type="checkbox" id="status" name="status" value="1" {{ old('status', true) ? 'checked' : '' }}>
                    <span>Active</span>
                </label>
                @error('status')
                    <div>{{ $message }}</div>
                @enderror
            </div>

            <div>
                <a href="{{ route('categories.index') }}">Back</a>
                <button type="submit">Create Category</button>
            </div>
        </form>
    </div>
</div>
@endsection
