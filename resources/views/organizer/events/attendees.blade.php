@extends('layout')

@section('title', 'Asistentes de '.$event->name)

@section('content')
    <form method="post" action="{{ route('organizer.events.export', $event) }}">
        @csrf
        <button>Descargar la lista de asistentes</button>
    </form>
    <table>
        <tr><th>Reserva</th><th>Persona</th><th>Fecha</th></tr>
        @foreach ($bookings as $booking)
            <tr>
                <td>{{ $booking->id }}</td>
                <td>{{ $booking->user->email }}</td>
                <td>{{ $booking->created_at->format('d/m/Y H:i') }}</td>
            </tr>
        @endforeach
    </table>
    {{ $bookings->links('pagination') }}
@endsection
