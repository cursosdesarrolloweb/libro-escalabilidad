@extends('layout')

@section('title', 'Mis reservas')

@section('content')
    <table>
        <tr><th>Reserva</th><th>Evento</th><th>Fecha</th><th>Estado</th></tr>
        @foreach ($bookings as $booking)
            <tr>
                <td>{{ $booking->id }}</td>
                <td>{{ $booking->event->name }}</td>
                <td>{{ $booking->event->starts_at->format('d/m/Y H:i') }}</td>
                <td>
                    @if ($booking->status === App\Enums\BookingStatus::Confirmed)
                        Confirmada
                    @else
                        <a href="{{ route('payments.create', $booking) }}">Pagar</a>
                    @endif
                </td>
            </tr>
        @endforeach
    </table>
@endsection
