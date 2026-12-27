@extends('layout')

@section('title', 'Reservas de ayer')

@section('content')
    <p>Ayer se hicieron {{ number_format($total, 0, ',', '.') }} reservas.</p>
@endsection
