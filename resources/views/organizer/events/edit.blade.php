@extends('layout')

@section('title', 'Editar el evento')

@section('content')
    <form method="post" action="{{ route('organizer.events.update', $event) }}">
        @csrf
        @method('put')
        <input type="hidden" name="version" value="{{
            $errors->has('version')
                ? $event->version : old('version', $event->version)
        }}">
        <label>Nombre <input name="name" size="50" value="{{ old('name', $event->name) }}"></label>
        <label>Ciudad <input name="city" value="{{ old('city', $event->city) }}"></label>
        <label>Descripción <textarea name="description">{{ old('description', $event->description) }}</textarea></label>
        <button>Guardar</button>
    </form>
@endsection
