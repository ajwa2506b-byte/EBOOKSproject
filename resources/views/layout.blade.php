<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'E-Book System')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f6f7fb; color: #2b2d42; }
        .navbar { background: linear-gradient(90deg, #2b2d42, #4a4e8f) !important; padding: 0.85rem 0; box-shadow: 0 2px 12px rgba(0,0,0,0.08); }
        .navbar-brand { font-weight: 700; font-size: 1.35rem; color: #fff !important; letter-spacing: 0.3px; }
        .nav-link { color: rgba(255,255,255,0.85) !important; font-weight: 500; padding: 0.4rem 0.9rem !important; border-radius: 8px; transition: background 0.15s ease; }
        .nav-link:hover { background: rgba(255,255,255,0.1); color: #fff !important; }
        .navbar .btn-add { background: #6366f1; color: #fff; border: none; border-radius: 20px; padding: 0.4rem 1rem; font-weight: 500; }
        .navbar .btn-add:hover { background: #4f46e5; }
        .navbar .btn-outline-account { border: 1px solid rgba(255,255,255,0.4); color: #fff; border-radius: 20px; padding: 0.35rem 1rem; font-weight: 500; }
        .navbar .btn-outline-account:hover { background: rgba(255,255,255,0.12); color: #fff; }
        .navbar .btn-register { background: #fff; color: #2b2d42; border-radius: 20px; padding: 0.35rem 1rem; font-weight: 600; }
        .hero { background: linear-gradient(135deg, #6366f1, #8b5cf6); color: #fff; border-radius: 16px; padding: 3rem 2rem; margin-bottom: 2rem; box-shadow: 0 10px 30px rgba(99, 102, 241, 0.25); }
        .hero h1 { font-weight: 700; }
        h2 { font-weight: 600; margin-bottom: 1.2rem; position: relative; display: inline-block; }
        h2::after { content: ''; display: block; width: 40px; height: 4px; background: #6366f1; border-radius: 2px; margin-top: 6px; }
        .card { border: none; border-radius: 14px; box-shadow: 0 4px 16px rgba(0,0,0,0.06); transition: transform 0.2s ease, box-shadow 0.2s ease; }
        .card:hover { transform: translateY(-4px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .card-title { font-weight: 600; }
        .alert-info, .alert-secondary { border-radius: 12px; border: none; }
        .btn-success { background: #6366f1; border: none; }
        .btn-success:hover { background: #4f46e5; }
        table.table { background: #fff; border-radius: 12px; overflow: hidden; }
        footer { text-align: center; padding: 1.5rem 0; color: #888; font-size: 0.9rem; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="/">Online E-Book System</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="/books">Books</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('competitions.index') }}">Competitions</a></li>
                @auth
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item"><a class="nav-link" href="{{ route('orders.admin-index') }}">Admin Orders</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('orders.index') }}">My Orders</a></li>
                    @endif
                @endauth
            </ul>
            <div class="d-flex align-items-center gap-2">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a class="btn-add" href="/books/create">+ Add Book</a>
                    @endif
                    <a class="btn-outline-account" href="/dashboard">Dashboard</a>
                @else
                    <a class="btn-outline-account" href="/login">Login</a>
                    <a class="btn-register" href="/register">Register</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
<div class="container mt-4 mb-5">
    @yield('content')
</div>
<footer>
    &copy; {{ date('Y') }} Online E-Book Publications. All rights reserved.
</footer>
</body>
</html>