<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header style="padding:12px; background:#f1f1f1; margin-bottom:16px;">
        <strong>Admin</strong>
        <a href="{{ route('admin.dashboard') }}" style="margin-left:10px;">Dashboard</a>
        <a href="{{ route('admin.virtual-tours.index') }}" style="margin-left:10px;">Virtual Tours</a>
    </header>

    <main class="container" style="padding: 0 16px;">
        @yield('content')
    </main>
</body>
</html>
