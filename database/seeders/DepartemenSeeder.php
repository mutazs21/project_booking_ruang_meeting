<?php

namespace Database\Seeders;

use App\Models\Departemen;
use Illuminate\Database\Seeder;

class DepartemenSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_departemen' => 'Teknologi Informasi', 'kode_dept' => 'IT'],
            ['nama_departemen' => 'Sumber Daya Manusia', 'kode_dept' => 'HRD'],
            ['nama_departemen' => 'Keuangan',            'kode_dept' => 'FIN'],
            ['nama_departemen' => 'Pemasaran',           'kode_dept' => 'MKT'],
            ['nama_departemen' => 'Operasional',         'kode_dept' => 'OPS'],
        ];

        foreach ($data as $item) {
            Departemen::firstOrCreate(['kode_dept' => $item['kode_dept']], $item);
        }
    }
}
