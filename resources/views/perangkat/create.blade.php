@extends('layouts.app')

@section('title', 'Tambah Perangkat')

@section('content')
    <div class="page-head">
        <div>
            <h1>Tambah Perangkat</h1>
            <p>Kode inventaris, kategori, nama, dan kondisi wajib diisi.</p>
        </div>
    </div>

    <form class="form-card" method="POST" action="{{ route('perangkat.store') }}">
        @csrf
        @include('perangkat._form', ['perangkat' => null])

        <div class="form-actions">
            <button class="btn" type="submit">Simpan perangkat</button>
            <a class="btn ghost" href="{{ route('perangkat.index') }}">Batal</a>
            <span class="hint">Kode inventaris harus unik.</span>
        </div>
    </form>
@endsection
