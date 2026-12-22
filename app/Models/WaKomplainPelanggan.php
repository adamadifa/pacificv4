<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WaKomplainPelanggan extends Model
{
    protected $table = 'wa_komplain_pelanggans';

    protected $fillable = [
        'no_komplain',
        'wa_number',
        'nama_pelanggan',
        'kode_pelanggan',
        'kode_cabang',
        'isi_komplain',
        'ringkasan_ai',
        'kategori_ai',
        'status',
        'chat_history',
        'ditangani_oleh',
        'catatan_cs',
        'foto',
        'tanggal_komplain'
    ];

    protected $casts = [
        'chat_history' => 'array',
        'tanggal_komplain' => 'date',
    ];

    protected $appends = ['foto_url'];

    /**
     * Dapatkan URL foto bukti pengaduan jika ada
     */
    public function getFotoUrlAttribute()
    {
        if (!empty($this->attributes['foto'] ?? null)) {
            $foto = $this->attributes['foto'];
            if (str_starts_with($foto, 'http://') || str_starts_with($foto, 'https://')) {
                return $foto;
            }
            if (str_starts_with($foto, 'komplain/')) {
                return asset('storage/' . $foto);
            }
            return asset('storage/komplain/' . $foto);
        }

        // Cari URL gambar dari teks komplain
        $searchIn = ($this->isi_komplain ?? '') . ' ' . ($this->ringkasan_ai ?? '');
        if (preg_match('/(https?:\/\/[^\s\n\r\t\<\>"]+?\.(?:png|jpg|jpeg|webp|gif))/i', $searchIn, $matches)) {
            return $matches[1];
        }

        return null;
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'kode_pelanggan', 'kode_pelanggan');
    }

    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'kode_cabang', 'kode_cabang');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'ditangani_oleh', 'id');
    }
}
