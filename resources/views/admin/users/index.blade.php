@extends('layout')

@section('title', 'Usuarios')

@section('content')
    <form>
        <input name="q" value="{{ request('q') }}" placeholder="Buscar un correo" aria-label="Buscar un correo">
        <button>Buscar</button>
    </form>
    <ul>
        @foreach ($users as $user)
            <li>{{ $user->email }}</li>
        @endforeach
    </ul>
@endsection
