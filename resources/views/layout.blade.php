<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Eventos</title>
    <style>
        body { max-width: 960px; margin: 0 auto; padding: 24px; font: 16px/1.5 system-ui, sans-serif; color: #121212; }
        nav, .pages { display: flex; flex-wrap: wrap; gap: 16px; margin-bottom: 24px; }
        a { color: inherit; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px; border-bottom: 1px solid #ddd; text-align: left; }
        input, textarea, button { padding: 6px 12px; font: inherit; } label { display: block; margin-bottom: 12px; } textarea { display: block; width: 100%; height: 120px; }
        .status, .error { padding: 12px; background: #dcfce7; } .error { background: #fee2e2; }
        footer { margin-top: 24px; padding: 12px; background: #f3f4f6; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('events.index') }}">Eventos</a>
        <a href="{{ route('events.popular') }}">Los más reservados</a>
        <a href="{{ route('bookings.index') }}">Mis reservas</a>
        <a href="{{ route('organizer.events.index') }}">Mis eventos</a>
        <a href="{{ route('admin.dashboard') }}">Panel</a>
    </nav>
    @if (request()->is('admin*'))
        <nav>
            <a href="{{ route('admin.bookings.index') }}">Reservas pendientes</a>
            <a href="{{ route('admin.bookings.history') }}">Historial</a>
            <a href="{{ route('admin.bookings.yesterday') }}">Reservas de ayer</a>
            <a href="{{ route('admin.bookings.notes') }}">Notas</a>
            <a href="{{ route('admin.users.index') }}">Usuarios</a>
        </nav>
    @endif
    <h1>@yield('title')</h1>
    @if (session('status'))
        <p class="status">{{ session('status') }}</p>
    @endif
    @foreach ($errors->all() as $error)
        <p class="error">{{ $error }}</p>
    @endforeach
    @yield('content')
    <footer><!-- stats --></footer>
</body>
</html>
