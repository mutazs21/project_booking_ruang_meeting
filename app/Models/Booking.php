<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    protected $table = 'booking';
    protected $primaryKey = 'id_booking';

    protected $fillable = [
        'id_pegawai',
        'id_ruang',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'keperluan',
        'jumlah_peserta',
        'status_booking',
        'catatan',
    ];

    protected $casts = [
        'tanggal'        => 'date',
        'jumlah_peserta' => 'integer',
    ];

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'id_pegawai', 'id_pegawai');
    }

    public function ruangMeeting(): BelongsTo
    {
        return $this->belongsTo(RuangMeeting::class, 'id_ruang', 'id_ruang');
    }

    public function auditLog(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'id_booking', 'id_booking');
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status_booking) {
            'pending'    => 'Menunggu',
            'disetujui'  => 'Disetujui',
            'ditolak'    => 'Ditolak',
            'dibatalkan' => 'Dibatalkan',
            default      => $this->status_booking,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status_booking) {
            'pending'    => 'warning',
            'disetujui'  => 'success',
            'ditolak'    => 'danger',
            'dibatalkan' => 'gray',
            default      => 'gray',
        };
    }
}
