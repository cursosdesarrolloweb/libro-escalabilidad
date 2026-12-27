@extends('layout')

@section('title', 'Pago de la reserva '.$booking->id)

@section('content')
    <p>{{ $booking->event->name }}: {{ number_format($booking->event->price / 100, 2, ',', '.') }}&nbsp;€</p>
    @if ($payment?->status === App\Enums\PaymentStatus::Completed)
        <p>Has pagado esta reserva.</p>
    @elseif ($payment?->status === App\Enums\PaymentStatus::Pending)
        <p>Estamos comprobando tu pago. Tu plaza está reservada.
            No pagues otra vez: te enviaremos un correo cuando esté
            confirmado. También puedes volver a esta página.</p>
    @else
        @if ($payment)
            <p>El banco ha rechazado el pago. Puedes intentarlo otra vez.</p>
        @endif
        <form method="post" action="{{ route('payments.store', $booking) }}">
            @csrf
            <input type="hidden" name="idempotency_key"
                value="{{ Str::uuid() }}">
            <button>Pagar</button>
        </form>
    @endif
@endsection
