<?php

namespace Database\Seeders;

use App\Models\Fasilitas;
use App\Models\RuangMeeting;
use Illuminate\Database\Seeder;

class RuangMeetingSeeder extends Seeder
{
    public function run(): void
    {
        $ruangan = [
            [
                'kode_ruang'  => 'RM-A01',
                'nama_ruang'  => 'Ruang Serbaguna A',
                'lokasi'      => 'Lantai 2, Gedung Utama',
                'kapasitas'   => 20,
                'deskripsi'   => 'Ruang serbaguna untuk berbagai keperluan rapat dan presentasi.',
                'status'      => 'aktif',
                'fasilitas'   => ['Proyektor', 'AC', 'Whiteboard', 'WiFi'],
            ],
            [
                'kode_ruang'  => 'RM-B01',
                'nama_ruang'  => 'Ruang Diskusi B',
                'lokasi'      => 'Lantai 3, Gedung Utama',
                'kapasitas'   => 10,
                'deskripsi'   => 'Ruang diskusi kecil yang nyaman.',
                'status'      => 'aktif',
                'fasilitas'   => ['TV 65"', 'AC', 'WiFi'],
            ],
            [
                'kode_ruang'  => 'RM-C01',
                'nama_ruang'  => 'Aula Konferensi',
                'lokasi'      => 'Lantai 1, Gedung Selatan',
                'kapasitas'   => 50,
                'deskripsi'   => 'Aula besar untuk konferensi dan acara perusahaan.',
                'status'      => 'aktif',
                'fasilitas'   => ['Proyektor', 'Sound System', 'AC', 'WiFi', 'Video Conference'],
            ],
            [
                'kode_ruang'  => 'RM-D01',
                'nama_ruang'  => 'Ruang Kecil D',
                'lokasi'      => 'Lantai 2, Gedung Selatan',
                'kapasitas'   => 6,
                'deskripsi'   => 'Ruang kecil untuk meeting tim terbatas.',
                'status'      => 'aktif',
                'fasilitas'   => ['AC', 'WiFi'],
            ],
        ];

        foreach ($ruangan as $data) {
            $fasilitasNames = $data['fasilitas'];
            unset($data['fasilitas']);

            $ruang = RuangMeeting::firstOrCreate(['kode_ruang' => $data['kode_ruang']], $data);

            $fasilitasIds = Fasilitas::whereIn('nama_fasilitas', $fasilitasNames)->pluck('id_fasilitas');
            $ruang->fasilitas()->sync($fasilitasIds);
        }
    }
}
