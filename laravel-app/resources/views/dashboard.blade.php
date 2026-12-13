@extends('layouts.app')

@section('title', 'Dashboard - SIA ITI')

@section('content')
    <h1>Selamat datang, {{ auth()->user()->name }}</h1>
    <p>Peran: <strong>{{ ucfirst(auth()->user()->role) }}</strong></p>
    <p class="muted">Modul akademik sedang dipindahkan ke Laravel.</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Keluar</button>
    </form>
@endsection
