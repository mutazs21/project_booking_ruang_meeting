<?php

namespace Database\Seeders;

use App\Models\Fasilitas;
use Illuminate\Database\Seeder;

class FasilitasSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_fasilitas' => 'Proyektor',     'ikon' => 'heroicon-o-film',          'deskripsi' => 'Proyektor HD untuk presentasi'],
            ['nama_fasilitas' => 'AC',             'ikon' => 'heroicon-o-sparkles',      'deskripsi' => 'Air Conditioner'],
            ['nama_fasilitas' => 'Whiteboard',     'ikon' => 'heroicon-o-pencil-square', 'deskripsi' => 'Papan tulis putih'],
            ['nama_fasilitas' => 'WiFi',           'ikon' => 'heroicon-o-wifi',          'deskripsi' => 'Koneksi internet WiFi'],
            ['nama_fasilitas' => 'Sound System',   'ikon' => 'heroicon-o-speaker-wave',  'deskripsi' => 'Sistem audio profesional'],
            ['nama_fasilitas' => 'TV 65"',         'ikon' => 'heroicon-o-tv',            'deskripsi' => 'Layar TV 65 inci'],
            ['nama_fasilitas' => 'Video Conference','ikon' => 'heroicon-o-video-camera',  'deskripsi' => 'Perangkat video conference'],
            ['nama_fasilitas' => 'Papan Tulis',    'ikon' => 'heroicon-o-pencil',        'deskripsi' => 'Papan tulis hitam'],
        ];

        foreach ($data as $item) {
            Fasilitas::firstOrCreate(['nama_fasilitas' => $item['nama_fasilitas']], $item);
        }
    }
}
