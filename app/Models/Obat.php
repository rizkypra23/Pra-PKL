<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Obat extends Model
{
    use SoftDeletes;

    protected $table = 'obat';

    protected $fillable = [
        'nama_obat',
        'kategori',
        'jumlah_stok',
        'satuan',
        'tanggal_kadaluarsa',
        'foto',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kadaluarsa' => 'date',
            'jumlah_stok' => 'integer',
        ];
    }

    /**
     * Satu obat dapat diberikan berkali-kali dalam kunjungan (1 : N).
     */
    public function kunjungan(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'obat_id');
    }
}
