@extends('layouts.app')

@section('title', $perangkat->nama)

@section('content')
    <div class="page-head">
        <div>
            <h1>Detail Perangkat</h1>
            <p><a href="{{ route('perangkat.index') }}" style="text-decoration:none;color:var(--accent)">&larr; Kembali ke daftar</a></p>
        </div>
    </div>

    <div class="detail">
        <div class="head">
            <div>
                <h2>{{ $perangkat->nama }}</h2>
                <div class="kode">{{ $perangkat->kode }} · {{ $perangkat->labelKategori() }}</div>
            </div>
            <div class="spacer"></div>
            <span class="badge {{ $perangkat->kondisi }}">{{ $perangkat->labelKondisi() }}</span>
        </div>

        <dl>
            <dt>Merek / tipe</dt>
            <dd>{{ $perangkat->merek ?: '—' }}</dd>

            <dt>Nomor seri</dt>
            <dd>{{ $perangkat->nomor_seri ?: '—' }}</dd>

            <dt>Lokasi</dt>
            <dd>{{ $perangkat->lokasi ?: '—' }}</dd>

            <dt>Penanggung jawab</dt>
            <dd>{{ $perangkat->penanggung_jawab ?: '—' }}</dd>

            <dt>Tanggal perolehan</dt>
            <dd>{{ $perangkat->tanggal_perolehan?->translatedFormat('d F Y') ?? '—' }}</dd>

            <dt>Harga perolehan</dt>
            <dd class="money">{{ $perangkat->harga !== null ? 'Rp '.number_format((float) $perangkat->harga, 0, ',', '.') : '—' }}</dd>

            <dt>Catatan</dt>
            <dd>{{ $perangkat->catatan ?: '—' }}</dd>

            <dt>Dicatat</dt>
            <dd>{{ $perangkat->created_at->translatedFormat('d F Y, H:i') }} · diperbarui {{ $perangkat->updated_at->diffForHumans() }}</dd>
        </dl>
    </div>

    <div class="form-actions" style="max-width:820px">
        <a class="btn" href="{{ route('perangkat.edit', $perangkat) }}">Ubah data</a>
        <a class="btn ghost" href="{{ route('perangkat.index') }}">Daftar perangkat</a>
        <form method="POST" action="{{ route('perangkat.destroy', $perangkat) }}" onsubmit="return confirm('Hapus {{ $perangkat->kode }}? Tindakan ini tidak bisa dibatalkan.')" style="margin-left:auto">
            @csrf
            @method('DELETE')
            <button class="btn danger" type="submit">Hapus perangkat</button>
        </form>
    </div>
@endsection
