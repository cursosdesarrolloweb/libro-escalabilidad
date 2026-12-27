@extends('layout')

@section('title', 'Mis eventos')

@section('content')
    <table>
        <tr><th>Evento</th><th>Fecha</th><th></th></tr>
        @foreach ($events as $event)
            <tr>
                <td>{{ $event->name }}</td>
                <td>{{ $event->starts_at->format('d/m/Y H:i') }}</td>
                <td>
                    <a href="{{ route('organizer.events.edit', $event) }}">Editar</a>
                    <a href="{{ route('organizer.events.attendees', $event) }}">Asistentes</a>
                </td>
            </tr>
        @endforeach
    </table>
@endsection
