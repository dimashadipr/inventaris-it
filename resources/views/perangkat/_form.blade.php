@php($p = $perangkat ?? null)

<div class="form-grid">
    <div class="field">
        <label for="kode">Kode inventaris</label>
        <input type="text" id="kode" name="kode" value="{{ old('kode', $p?->kode) }}" class="@error('kode') invalid @enderror" placeholder="IT-PC-001" required>
        @error('kode') <span class="err">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="kategori">Kategori</label>
        <select id="kategori" name="kategori" class="@error('kategori') invalid @enderror" required>
            @foreach ($kategori as $key => $label)
                <option value="{{ $key }}" @selected(old('kategori', $p?->kategori) === $key)>{{ $label }}</option>
            @endforeach
        </select>
        @error('kategori') <span class="err">{{ $message }}</span> @enderror
    </div>

    <div class="field full">
        <label for="nama">Nama perangkat</label>
        <input type="text" id="nama" name="nama" value="{{ old('nama', $p?->nama) }}" class="@error('nama') invalid @enderror" placeholder="PC Kerja Bagian Umum" required>
        @error('nama') <span class="err">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="merek">Merek / tipe</label>
        <input type="text" id="merek" name="merek" value="{{ old('merek', $p?->merek) }}" class="@error('merek') invalid @enderror">
        @error('merek') <span class="err">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="nomor_seri">Nomor seri</label>
        <input type="text" id="nomor_seri" name="nomor_seri" value="{{ old('nomor_seri', $p?->nomor_seri) }}" class="@error('nomor_seri') invalid @enderror">
        @error('nomor_seri') <span class="err">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="lokasi">Lokasi</label>
        <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi', $p?->lokasi) }}" class="@error('lokasi') invalid @enderror" placeholder="Ruang Server">
        @error('lokasi') <span class="err">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="penanggung_jawab">Penanggung jawab</label>
        <input type="text" id="penanggung_jawab" name="penanggung_jawab" value="{{ old('penanggung_jawab', $p?->penanggung_jawab) }}" class="@error('penanggung_jawab') invalid @enderror">
        @error('penanggung_jawab') <span class="err">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="kondisi">Kondisi</label>
        <select id="kondisi" name="kondisi" class="@error('kondisi') invalid @enderror" required>
            @foreach ($kondisi as $key => $label)
                <option value="{{ $key }}" @selected(old('kondisi', $p?->kondisi ?? 'baik') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        @error('kondisi') <span class="err">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="tanggal_perolehan">Tanggal perolehan</label>
        <input type="date" id="tanggal_perolehan" name="tanggal_perolehan" value="{{ old('tanggal_perolehan', $p?->tanggal_perolehan?->format('Y-m-d')) }}" class="@error('tanggal_perolehan') invalid @enderror">
        @error('tanggal_perolehan') <span class="err">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="harga">Harga perolehan (Rp)</label>
        <input type="number" id="harga" name="harga" min="0" step="1000" value="{{ old('harga', $p?->harga) }}" class="@error('harga') invalid @enderror" placeholder="9800000">
        @error('harga') <span class="err">{{ $message }}</span> @enderror
    </div>

    <div class="field full">
        <label for="catatan">Catatan</label>
        <textarea id="catatan" name="catatan" class="@error('catatan') invalid @enderror" placeholder="Kondisi khusus, riwayat perbaikan, atau keterangan lain.">{{ old('catatan', $p?->catatan) }}</textarea>
        @error('catatan') <span class="err">{{ $message }}</span> @enderror
    </div>
</div>
