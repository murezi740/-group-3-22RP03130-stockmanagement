@extends('layouts.app')

@section('title', 'Categories')

@section('content')
<div>
    <h1>Categories</h1>
    <a href="{{ route('categories.create') }}">Add Category</a>
</div>

<div>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Description</th>
                <th>Status</th>
                <th>Items Count</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $category)
            <tr>
                <td>{{ $category->name }}</td>
                <td>{{ $category->description }}</td>
                <td>
                    <span>
                        {{ $category->status ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td>{{ $category->items_count }}</td>
                <td>
                    <a href="{{ route('categories.edit', $category) }}">Edit</a>
                    <form action="{{ route('categories.destroy', $category) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
