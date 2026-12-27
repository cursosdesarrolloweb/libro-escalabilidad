@extends('layout')

@section('title', 'Historial de reservas')

@section('content')
    <table>
        <tr><th>Reserva</th><th>Evento</th><th>Persona</th><th>Fecha</th></tr>
        @foreach ($bookings as $booking)
            <tr>
                <td>{{ $booking->id }}</td>
                <td>{{ $booking->event->name }}</td>
                <td>{{ $booking->user->email }}</td>
                <td>{{ $booking->created_at->format('d/m/Y H:i') }}</td>
            </tr>
        @endforeach
    </table>
    {{ $bookings->links('pagination') }}
@endsection
