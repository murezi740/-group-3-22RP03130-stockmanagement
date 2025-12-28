@extends('layouts.app')

@section('title', 'Items')

@section('content')
<div>
    <h1>Items</h1>
    <a href="{{ route('items.create') }}">Add Item</a>
</div>

<div>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Category</th>
                <th>Quantity</th>
                <th>Unit Price</th>
                <th>Total Value</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
            <tr>
                <td>{{ $item->name }}</td>
                <td>{{ $item->category->name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ number_format($item->unit_price, 2) }} Rwf</td>
                <td>{{ number_format($item->total_stock_value, 2) }} Rwf</td>
                <td>
                    <span>
                        {{ str_replace('_', ' ', ucfirst($item->status)) }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('items.edit', $item) }}">Edit</a>
                    <form action="{{ route('items.destroy', $item) }}" method="POST">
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
