@extends('layout')

@section('title', 'Próximos eventos')

@section('content')
    <table>
        <tr><th>Evento</th><th>Fecha</th><th>Precio</th><th>Plazas libres</th></tr>
        @foreach ($events as $event)
            <tr>
                <td><a href="{{ route('events.show', $event) }}">{{ $event->name }}</a></td>
                <td>{{ $event->starts_at->format('d/m/Y H:i') }}</td>
                <td>{{ number_format($event->price / 100, 2, ',', '.') }}&nbsp;€</td>
                <td>{{ $event->seats_available }}</td>
            </tr>
        @endforeach
    </table>
@endsection
