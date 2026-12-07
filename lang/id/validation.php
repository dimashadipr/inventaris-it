<?php

return [
    'required' => 'Kolom :attribute wajib diisi.',
    'string' => 'Kolom :attribute harus berupa teks.',
    'numeric' => 'Kolom :attribute harus berupa angka.',
    'date' => 'Kolom :attribute harus berupa tanggal yang valid.',
    'min' => [
        'numeric' => 'Kolom :attribute minimal :min.',
        'string' => 'Kolom :attribute minimal :min karakter.',
    ],
    'max' => [
        'numeric' => 'Kolom :attribute maksimal :max.',
        'string' => 'Kolom :attribute maksimal :max karakter.',
    ],
    'unique' => ':attribute sudah dipakai, gunakan nilai lain.',
    'in' => 'Pilihan :attribute tidak valid.',
    'attributes' => [
        'kode' => 'kode inventaris',
        'nama' => 'nama perangkat',
        'kategori' => 'kategori',
        'merek' => 'merek',
        'nomor_seri' => 'nomor seri',
        'lokasi' => 'lokasi',
        'penanggung_jawab' => 'penanggung jawab',
        'kondisi' => 'kondisi',
        'tanggal_perolehan' => 'tanggal perolehan',
        'harga' => 'harga',
        'catatan' => 'catatan',
    ],
];
