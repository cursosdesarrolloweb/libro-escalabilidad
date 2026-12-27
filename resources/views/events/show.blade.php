@extends('layout')

@section('title', $event->name)

@section('content')
    <p>{{ $event->description }}</p>
    <p>{{ $event->city }}, {{ $event->starts_at->format('d/m/Y H:i') }}</p>
    <p>{{ number_format($event->price / 100, 2, ',', '.') }}&nbsp;€. Plazas libres: {{ $event->seats_available }}</p>
    @if ($forecast !== '')
        <p>Previsión del tiempo: {{ $forecast }}</p>
    @else
        <p>Ahora no podemos mostrar la previsión del tiempo.</p>
    @endif
    <form method="post" action="{{ route('bookings.store', $event) }}">
        @csrf
        <button>Reservar</button>
    </form>
@endsection
