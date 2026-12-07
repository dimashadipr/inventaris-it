<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perangkat extends Model
{
    use HasFactory;

    public const KATEGORI = [
        'komputer' => 'Komputer / PC',
        'laptop' => 'Laptop',
        'printer' => 'Printer / Scanner',
        'jaringan' => 'Perangkat Jaringan',
        'server' => 'Server',
        'lainnya' => 'Lainnya',
    ];

    public const KONDISI = [
        'baik' => 'Baik',
        'rusak_ringan' => 'Rusak Ringan',
        'rusak_berat' => 'Rusak Berat',
    ];

    protected $fillable = [
        'kode',
        'nama',
        'kategori',
        'merek',
        'nomor_seri',
        'lokasi',
        'penanggung_jawab',
        'kondisi',
        'tanggal_perolehan',
        'harga',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_perolehan' => 'date',
            'harga' => 'decimal:2',
        ];
    }

    public function scopeCari(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('nama', 'like', "%{$term}%")
                ->orWhere('kode', 'like', "%{$term}%")
                ->orWhere('merek', 'like', "%{$term}%")
                ->orWhere('nomor_seri', 'like', "%{$term}%")
                ->orWhere('lokasi', 'like', "%{$term}%");
        });
    }

    public function labelKategori(): string
    {
        return self::KATEGORI[$this->kategori] ?? ucfirst($this->kategori);
    }

    public function labelKondisi(): string
    {
        return self::KONDISI[$this->kondisi] ?? ucfirst($this->kondisi);
    }
}
