<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Users & Posts CRUD')</title>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <a class="navbar-brand" href="{{ url('/dashboard') }}">Laravel Technical Test</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item {{ request()->is('dashboard*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ url('/dashboard') }}">Dasboard</a>
                </li>
                <li class="nav-item {{ request()->is('products*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ url('/products') }}">Products</a>
                </li>
                <li class="nav-item {{ request()->is('posts*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ url('/posts') }}">Posts</a>
                </li>
            </ul>

            {{-- @auth
                <span class="navbar-text mr-3">
                    Hello, {{ auth()->user()->name }}
                </span>
                <form method="POST" action="{{ url('/logout') }}" class="form-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            @else
                <a href="{{ url('/login') }}" class="btn btn-outline-light btn-sm">Login</a>
            @endauth --}}
        </div>
    </nav>


    <div class="container mt-4">
        @yield('content')
    </div>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>

</html>
