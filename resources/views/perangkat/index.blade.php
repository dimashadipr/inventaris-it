@extends('layouts.app')

@section('title', 'Daftar Perangkat')

@section('content')
    <div class="page-head">
        <div>
            <h1>Daftar Perangkat</h1>
            <p>Inventaris perangkat teknologi informasi satuan kerja.</p>
        </div>
        <div class="spacer"></div>
        <a class="btn ghost" href="{{ route('perangkat.index') }}">Reset filter</a>
    </div>

    <div class="stats">
        <div class="stat">
            <span class="k">Total unit</span>
            <span class="v">{{ number_format($ringkasan['total'], 0, ',', '.') }}</span>
        </div>
        <div class="stat">
            <span class="k">Kondisi baik</span>
            <span class="v">{{ number_format($ringkasan['baik'], 0, ',', '.') }}</span>
        </div>
        <div class="stat">
            <span class="k">Perlu perbaikan</span>
            <span class="v">{{ number_format($ringkasan['rusak'], 0, ',', '.') }}</span>
        </div>
        <div class="stat">
            <span class="k">Nilai inventaris</span>
            <span class="v"><small>Rp</small> {{ number_format($ringkasan['nilai'], 0, ',', '.') }}</span>
        </div>
    </div>

    <form class="filters" method="GET" action="{{ route('perangkat.index') }}">
        <div class="field grow">
            <label for="q">Cari</label>
            <input type="search" id="q" name="q" value="{{ request('q') }}" placeholder="Kode, nama, merek, nomor seri, atau lokasi">
        </div>
        <div class="field">
            <label for="kategori">Kategori</label>
            <select id="kategori" name="kategori">
                <option value="">Semua kategori</option>
                @foreach ($kategori as $key => $label)
                    <option value="{{ $key }}" @selected(request('kategori') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="kondisi">Kondisi</label>
            <select id="kondisi" name="kondisi">
                <option value="">Semua kondisi</option>
                @foreach ($kondisi as $key => $label)
                    <option value="{{ $key }}" @selected(request('kondisi') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label aria-hidden="true">&nbsp;</label>
            <button class="btn" type="submit">Terapkan</button>
        </div>
    </form>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th class="col-kode">Kode</th>
                    <th>Perangkat</th>
                    <th class="hide-sm nowrap">Kategori</th>
                    <th class="hide-sm">Lokasi</th>
                    <th>Kondisi</th>
                    <th class="num hide-sm">Harga</th>
                    <th class="num">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($perangkat as $item)
                    <tr>
                        <td class="kode col-kode">{{ $item->kode }}</td>
                        <td>
                            <span class="name">{{ $item->nama }}</span>
                            <span class="sub">{{ $item->merek ?: '—' }}@if ($item->nomor_seri) · SN {{ $item->nomor_seri }}@endif</span>
                        </td>
                        <td class="hide-sm nowrap">{{ $item->labelKategori() }}</td>
                        <td class="hide-sm">{{ $item->lokasi ?: '—' }}</td>
                        <td><span class="badge {{ $item->kondisi }}">{{ $item->labelKondisi() }}</span></td>
                        <td class="num hide-sm">{{ $item->harga !== null ? 'Rp '.number_format((float) $item->harga, 0, ',', '.') : '—' }}</td>
                        <td class="num">
                            <div class="row-actions">
                                <a class="btn ghost sm" href="{{ route('perangkat.show', $item) }}">Lihat</a>
                                <a class="btn ghost sm" href="{{ route('perangkat.edit', $item) }}">Ubah</a>
                                <form method="POST" action="{{ route('perangkat.destroy', $item) }}" onsubmit="return confirm('Hapus {{ $item->kode }}? Tindakan ini tidak bisa dibatalkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn danger sm" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty">
                            <b>Tidak ada perangkat yang cocok</b>
                            Ubah kata kunci atau reset filter untuk melihat semua data.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pager">
            <span>
                @if ($perangkat->total() > 0)
                    Menampilkan {{ $perangkat->firstItem() }}–{{ $perangkat->lastItem() }} dari {{ $perangkat->total() }} perangkat
                @else
                    Tidak ada data
                @endif
            </span>
            @if ($perangkat->hasPages())
                <div class="links">
                    @if ($perangkat->onFirstPage())
                        <span class="disabled">&larr; Sebelumnya</span>
                    @else
                        <a href="{{ $perangkat->previousPageUrl() }}">&larr; Sebelumnya</a>
                    @endif
                    @if ($perangkat->hasMorePages())
                        <a href="{{ $perangkat->nextPageUrl() }}">Berikutnya &rarr;</a>
                    @else
                        <span class="disabled">Berikutnya &rarr;</span>
                    @endif
                </div>
            @endif
        </div>
    </div>
@endsection
