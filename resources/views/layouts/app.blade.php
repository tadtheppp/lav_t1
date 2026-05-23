<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Product Management')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}">
</head>
<body>
<div class="app-wrapper">

    <nav class="navbar">
        <div class="navbar-brand">
            <span class="brand-icon"></span>
            <span class="brand-text">Product</span>
        </div>
    </nav>

    @if(session('success'))
    <div class="alert alert-success" id="flash-alert">
        <span>{{ session('success') }}</span>
        <button onclick="this.parentElement.remove()" class="alert-close">✕</button>
    </div>
    @endif

    <main class="main-content">
        @yield('content')
    </main>

    <footer class="footer">
        <p>© {{ date('Y') }} Product — Laravel</p>
    </footer>

</div>
<script>
    // Auto-hide flash alert after 4 seconds
    const alert = document.getElementById('flash-alert');
    if (alert) setTimeout(() => alert.style.display = 'none', 4000);
</script>
</body>
</html>
