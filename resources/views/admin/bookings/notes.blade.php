@extends('layout')

@section('title', 'Notas de las reservas')

@section('content')
    <form>
        <input name="q" value="{{ request('q') }}" placeholder="Buscar en las notas" aria-label="Buscar en las notas">
        <button>Buscar</button>
    </form>
    <table>
        <tr><th>Reserva</th><th>Evento</th><th>Nota</th></tr>
        @foreach ($bookings as $booking)
            <tr>
                <td>{{ $booking->id }}</td>
                <td>{{ $booking->event->name }}</td>
                <td>{{ $booking->notes }}</td>
            </tr>
        @endforeach
    </table>
    {{ $bookings->links('pagination') }}
@endsection
