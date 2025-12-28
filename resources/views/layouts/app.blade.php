<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Management - @yield('title')</title>
</head>
<body>
    <nav>
        <ul>
            <li><a href="{{ route('dashboard') }}">Stock Management</a></li>
            <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li><a href="{{ route('categories.index') }}">Categories</a></li>
            <li><a href="{{ route('items.index') }}">Items</a></li>
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </li>
        </ul>
    </nav>

    <main>
        @if(session('success'))
            <div>
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
