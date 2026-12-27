@extends('layout')

@section('title', 'Los eventos más reservados')

@section('content')
    <table>
        <tr><th>Evento</th><th>Ciudad</th><th>Reservas del último mes</th></tr>
        @foreach ($events as $event)
            <tr>
                <td><a href="{{ route('events.show', $event['id']) }}">{{ $event['name'] }}</a></td>
                <td>{{ $event['city'] }}</td>
                <td>{{ $event['bookings_count'] }}</td>
            </tr>
        @endforeach
    </table>
@endsection
