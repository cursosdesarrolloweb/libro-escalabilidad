@extends('layout')

@section('title', 'Panel')

@section('content')
    <p>Reservas de los últimos 30 días: {{ number_format($bookings, 0, ',', '.') }}</p>
    <p>Ingresos de los últimos 30 días: {{ number_format($revenue / 100, 2, ',', '.') }}&nbsp;€</p>
    <h2>Ingresos por ciudad</h2>
    <ul>
        @foreach ($cities as $city => $total)
            <li>{{ $city }}: {{ number_format($total / 100, 2, ',', '.') }}&nbsp;€</li>
        @endforeach
    </ul>
@endsection
