@extends('layouts.app')

@section('title', 'Impor data lama - SIA ITI')

@section('content')
    <h1>Impor data dari browser lama</h1>
    <p class="muted">Data yang sudah ada di database tidak akan ditimpa.</p>

    @if ($errors->any())
        <p class="error" role="alert">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('legacy.storage-import.store') }}" enctype="multipart/form-data">
        @csrf
        <label for="storageFile">File ekspor JSON</label>
        <input id="storageFile" name="storage_file" type="file" accept=".json,application/json" required>
        <button type="submit">Impor data</button>
    </form>

    <p><a href="{{ route('legacy.home') }}">Kembali ke aplikasi</a></p>
@endsection
