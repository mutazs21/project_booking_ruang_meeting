<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\RuangMeeting;
use Illuminate\Http\Request;

class RuangController extends Controller
{
    public function index(Request $request)
    {
        $query = RuangMeeting::where('status', 'aktif')->with('fasilitas');

        if ($request->filled('kapasitas')) {
            $query->where('kapasitas', '>=', (int)$request->kapasitas);
        }

        if ($request->filled('fasilitas')) {
            $query->whereHas('fasilitas', fn ($q) => $q->whereIn('id_fasilitas', $request->fasilitas));
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_ruang', 'like', '%' . $request->search . '%')
                  ->orWhere('lokasi', 'like', '%' . $request->search . '%');
            });
        }

        $ruangan = $query->paginate(9);
        $semuaFasilitas = Fasilitas::all();

        return view('ruangan.index', compact('ruangan', 'semuaFasilitas'));
    }

    public function show(int $id)
    {
        $ruang = RuangMeeting::with(['fasilitas', 'booking' => fn ($q) => $q->where('tanggal', '>=', today())->whereIn('status_booking', ['disetujui', 'pending'])->orderBy('tanggal')->orderBy('jam_mulai')])->findOrFail($id);

        return view('ruangan.show', compact('ruang'));
    }
}
