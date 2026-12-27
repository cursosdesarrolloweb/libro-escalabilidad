@extends('layout')

@section('title', $event->name)

@section('content')
    <p>{{ $event->description }}</p>
    <p>{{ $event->city }}, {{ $event->starts_at->format('d/m/Y H:i') }}</p>
    <p>{{ number_format($event->price / 100, 2, ',', '.') }}&nbsp;€. Plazas libres: {{ $event->seats_available }}</p>
    <p>Previsión del tiempo: {{ $forecast }}</p>
    <form method="post" action="{{ route('bookings.store', $event) }}">
        @csrf
        <button>Reservar</button>
    </form>
@endsection
