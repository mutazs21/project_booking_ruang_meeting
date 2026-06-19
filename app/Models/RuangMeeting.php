<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;

class RuangMeeting extends Model
{
    protected $table = 'ruang_meeting';
    protected $primaryKey = 'id_ruang';

    protected $fillable = [
        'kode_ruang',
        'nama_ruang',
        'lokasi',
        'kapasitas',
        'deskripsi',
        'gambar',
        'status',
    ];

    protected $casts = [
        'kapasitas' => 'integer',
    ];

    // Accessor untuk URL gambar
    public function getGambarUrlAttribute(): ?string
    {
        if ($this->gambar) {
            return Storage::url($this->gambar);
        }
        return null;
    }

    public function booking(): HasMany
    {
        return $this->hasMany(Booking::class, 'id_ruang', 'id_ruang');
    }

    public function fasilitas(): BelongsToMany
    {
        return $this->belongsToMany(
            Fasilitas::class,
            'ruang_fasilitas',
            'id_ruang',
            'id_fasilitas'
        );
    }

    // Cek apakah ruangan tersedia pada waktu tertentu
    public function isTersedia(string $tanggal, string $jamMulai, string $jamSelesai, ?int $excludeBookingId = null): bool
    {
        $query = $this->booking()
            ->where('tanggal', $tanggal)
            ->whereIn('status_booking', ['pending', 'disetujui'])
            ->where(function ($q) use ($jamMulai, $jamSelesai) {
                $q->where(function ($q2) use ($jamMulai, $jamSelesai) {
                    $q2->where('jam_mulai', '<', $jamSelesai)
                    ->where('jam_selesai', '>', $jamMulai);
                });
            });

        if ($excludeBookingId) {
            $query->where('id_booking', '!=', $excludeBookingId);
        }

        return $query->count() === 0;
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'aktif'       => 'Aktif',
            'nonaktif'    => 'Non-Aktif',
            'maintenance' => 'Maintenance',
            default       => $this->status,
        };
    }
}
