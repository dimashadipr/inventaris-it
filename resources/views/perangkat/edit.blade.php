@extends('layouts.app')

@section('title', 'Ubah '.$perangkat->nama)

@section('content')
    <div class="page-head">
        <div>
            <h1>Ubah Perangkat</h1>
            <p>{{ $perangkat->kode }} · {{ $perangkat->nama }}</p>
        </div>
    </div>

    <form class="form-card" method="POST" action="{{ route('perangkat.update', $perangkat) }}">
        @csrf
        @method('PUT')
        @include('perangkat._form', ['perangkat' => $perangkat])

        <div class="form-actions">
            <button class="btn" type="submit">Simpan perubahan</button>
            <a class="btn ghost" href="{{ route('perangkat.show', $perangkat) }}">Batal</a>
            <span class="hint">Terakhir diperbarui {{ $perangkat->updated_at->diffForHumans() }}.</span>
        </div>
    </form>
@endsection
