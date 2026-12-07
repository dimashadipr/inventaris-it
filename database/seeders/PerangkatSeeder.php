<?php

namespace Database\Seeders;

use App\Models\Perangkat;
use Illuminate\Database\Seeder;

class PerangkatSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kode' => 'IT-PC-001', 'nama' => 'PC Kerja Bagian Umum', 'kategori' => 'komputer', 'merek' => 'Lenovo ThinkCentre M70q', 'nomor_seri' => 'LN-M70Q-8841', 'lokasi' => 'Ruang Umum', 'penanggung_jawab' => 'M Dimas Hadi Pratama', 'kondisi' => 'baik', 'tanggal_perolehan' => '2024-03-12', 'harga' => 9800000, 'catatan' => 'Unit utama untuk pengolahan surat.'],
            ['kode' => 'IT-PC-002', 'nama' => 'PC Kerja Bagian Pidsus', 'kategori' => 'komputer', 'merek' => 'HP ProDesk 400 G7', 'nomor_seri' => 'HP-400G7-2210', 'lokasi' => 'Ruang Pidsus', 'penanggung_jawab' => 'Operator Pidsus', 'kondisi' => 'baik', 'tanggal_perolehan' => '2023-08-01', 'harga' => 8700000, 'catatan' => null],
            ['kode' => 'IT-LP-001', 'nama' => 'Laptop Dinas Kepala Satuan Kerja', 'kategori' => 'laptop', 'merek' => 'ASUS ExpertBook B9', 'nomor_seri' => 'AS-B9-5567', 'lokasi' => 'Ruang Kepala', 'penanggung_jawab' => 'Kepala Satuan Kerja', 'kondisi' => 'baik', 'tanggal_perolehan' => '2024-11-20', 'harga' => 21500000, 'catatan' => 'Dipakai untuk rapat daring.'],
            ['kode' => 'IT-LP-002', 'nama' => 'Laptop Lapangan Intelijen', 'kategori' => 'laptop', 'merek' => 'Lenovo ThinkPad E14', 'nomor_seri' => 'LN-E14-7781', 'lokasi' => 'Ruang Intel', 'penanggung_jawab' => 'Tim Intel', 'kondisi' => 'rusak_ringan', 'tanggal_perolehan' => '2022-06-15', 'harga' => 12400000, 'catatan' => 'Baterai perlu diganti.'],
            ['kode' => 'IT-PR-001', 'nama' => 'Printer Laser Bagian Umum', 'kategori' => 'printer', 'merek' => 'HP LaserJet Pro M404dn', 'nomor_seri' => 'HP-M404-3390', 'lokasi' => 'Ruang Umum', 'penanggung_jawab' => 'Bagian Umum', 'kondisi' => 'baik', 'tanggal_perolehan' => '2023-02-09', 'harga' => 5400000, 'catatan' => null],
            ['kode' => 'IT-PR-002', 'nama' => 'Scanner Dokumen Pidsus', 'kategori' => 'printer', 'merek' => 'Epson DS-530 II', 'nomor_seri' => 'EP-DS530-1188', 'lokasi' => 'Ruang Pidsus', 'penanggung_jawab' => 'Operator Pidsus', 'kondisi' => 'baik', 'tanggal_perolehan' => '2023-09-27', 'harga' => 6300000, 'catatan' => 'Untuk digitalisasi berkas perkara.'],
            ['kode' => 'IT-NW-001', 'nama' => 'Router Utama Kantor', 'kategori' => 'jaringan', 'merek' => 'MikroTik RB4011', 'nomor_seri' => 'MT-4011-0021', 'lokasi' => 'Ruang Server', 'penanggung_jawab' => 'Pranata Komputer', 'kondisi' => 'baik', 'tanggal_perolehan' => '2022-01-18', 'harga' => 4200000, 'catatan' => 'Manajemen bandwidth kantor.'],
            ['kode' => 'IT-NW-002', 'nama' => 'Switch 24 Port', 'kategori' => 'jaringan', 'merek' => 'TP-Link TL-SG1024', 'nomor_seri' => 'TP-SG1024-4412', 'lokasi' => 'Ruang Server', 'penanggung_jawab' => 'Pranata Komputer', 'kondisi' => 'baik', 'tanggal_perolehan' => '2022-01-18', 'harga' => 1850000, 'catatan' => null],
            ['kode' => 'IT-NW-003', 'nama' => 'Access Point Lantai 2', 'kategori' => 'jaringan', 'merek' => 'Ubiquiti UniFi U6-Lite', 'nomor_seri' => 'UB-U6L-9087', 'lokasi' => 'Lantai 2', 'penanggung_jawab' => 'Pranata Komputer', 'kondisi' => 'rusak_berat', 'tanggal_perolehan' => '2021-05-30', 'harga' => 2100000, 'catatan' => 'Sinyal intermiten, menunggu penggantian.'],
            ['kode' => 'IT-SV-001', 'nama' => 'Server Aplikasi Internal', 'kategori' => 'server', 'merek' => 'Dell PowerEdge T340', 'nomor_seri' => 'DL-T340-6631', 'lokasi' => 'Ruang Server', 'penanggung_jawab' => 'Pranata Komputer', 'kondisi' => 'baik', 'tanggal_perolehan' => '2021-10-05', 'harga' => 46500000, 'catatan' => 'Menjalankan aplikasi kedinasan.'],
            ['kode' => 'IT-SV-002', 'nama' => 'NAS Penyimpanan Berkas', 'kategori' => 'server', 'merek' => 'Synology DS920+', 'nomor_seri' => 'SY-920-2244', 'lokasi' => 'Ruang Server', 'penanggung_jawab' => 'Pranata Komputer', 'kondisi' => 'baik', 'tanggal_perolehan' => '2022-04-11', 'harga' => 13800000, 'catatan' => 'Backup harian berkas satuan kerja.'],
            ['kode' => 'IT-LN-001', 'nama' => 'Proyektor Ruang Rapat', 'kategori' => 'lainnya', 'merek' => 'Epson EB-X51', 'nomor_seri' => 'EP-X51-7710', 'lokasi' => 'Ruang Rapat', 'penanggung_jawab' => 'Bagian Umum', 'kondisi' => 'baik', 'tanggal_perolehan' => '2023-06-22', 'harga' => 7900000, 'catatan' => null],
        ];

        foreach ($data as $row) {
            Perangkat::updateOrCreate(['kode' => $row['kode']], $row);
        }
    }
}
