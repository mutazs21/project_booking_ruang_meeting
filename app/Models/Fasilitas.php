<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Fasilitas extends Model
{
    protected $table = 'fasilitas';
    protected $primaryKey = 'id_fasilitas';

    protected $fillable = [
        'nama_fasilitas',
        'ikon',
        'deskripsi',
    ];

    public function ruangMeeting(): BelongsToMany
    {
        return $this->belongsToMany(
            RuangMeeting::class,
            'ruang_fasilitas',
            'id_fasilitas',
            'id_ruang'
        );
    }
}
