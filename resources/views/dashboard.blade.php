@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div>
    <div>
        <h2>Total Categories</h2>
        <p>{{ $stats['total_categories'] }}</p>
    </div>
    <div>
        <h2>Total Items</h2>
        <p>{{ $stats['total_items'] }}</p>
    </div>
</div>

<div>
    <div>
        <h2>Recent Items</h2>
    </div>
    <div>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Quantity</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($stats['recent_items'] as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->category->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>
                        <span>
                            {{ str_replace('_', ' ', ucfirst($item->status)) }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
