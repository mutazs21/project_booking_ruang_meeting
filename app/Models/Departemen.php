<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Departemen extends Model
{
    protected $table = 'departemen';
    protected $primaryKey = 'id_departemen';

    protected $fillable = [
        'nama_departemen',
        'kode_dept',
    ];

    public function pegawai(): HasMany
    {
        return $this->hasMany(Pegawai::class, 'id_departemen', 'id_departemen');
    }
}
