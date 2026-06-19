<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Pegawai;
use App\Models\RuangMeeting;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $pegawai = auth()->user()->pegawai;

        if (!$pegawai) {
            return redirect()->route('profil.index')->with('error', 'Lengkapi profil Anda terlebih dahulu.');
        }

        $bookings = Booking::where('id_pegawai', $pegawai->id_pegawai)
            ->with('ruangMeeting')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('booking.index', compact('bookings'));
    }

    public function create(int $id_ruang)
    {
        $ruang = RuangMeeting::where('status', 'aktif')->findOrFail($id_ruang);

        if (!auth()->user()->pegawai) {
            return redirect()->route('profil.index')->with('error', 'Lengkapi profil pegawai Anda sebelum booking.');
        }

        return view('booking.create', compact('ruang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_ruang'       => 'required|exists:ruang_meeting,id_ruang',
            'tanggal'        => 'required|date|after_or_equal:today',
            'jam_mulai'      => 'required|date_format:H:i',
            'jam_selesai'    => 'required|date_format:H:i|after:jam_mulai',
            'keperluan'      => 'required|string|max:255',
            'jumlah_peserta' => 'required|integer|min:1',
        ], [
            'tanggal.after_or_equal' => 'Tanggal booking tidak boleh di masa lampau.',
            'jam_selesai.after'      => 'Jam selesai harus lebih besar dari jam mulai.',
        ]);

        $pegawai = auth()->user()->pegawai;

        if (!$pegawai) {
            return back()->with('error', 'Profil pegawai tidak ditemukan.');
        }

        $ruang = RuangMeeting::findOrFail($request->id_ruang);

        // Validasi kapasitas
        if ($request->jumlah_peserta > $ruang->kapasitas) {
            return back()->withInput()->with('error', "Jumlah peserta melebihi kapasitas ruang ({$ruang->kapasitas} orang).");
        }

        // Validasi bentrok jadwal
        if (!$ruang->isTersedia($request->tanggal, $request->jam_mulai . ':00', $request->jam_selesai . ':00')) {
            return back()->withInput()->with('error', 'Ruangan sudah dibooking pada slot waktu tersebut. Silakan pilih waktu lain.');
        }

        Booking::create([
            'id_pegawai'     => $pegawai->id_pegawai,
            'id_ruang'       => $request->id_ruang,
            'tanggal'        => $request->tanggal,
            'jam_mulai'      => $request->jam_mulai . ':00',
            'jam_selesai'    => $request->jam_selesai . ':00',
            'keperluan'      => $request->keperluan,
            'jumlah_peserta' => $request->jumlah_peserta,
            'status_booking' => 'pending',
        ]);

        return redirect()->route('booking.index')->with('success', 'Booking berhasil diajukan! Menunggu persetujuan admin.');
    }

    public function batal(int $id)
    {
        $pegawai = auth()->user()->pegawai;
        $booking = Booking::where('id_booking', $id)->where('id_pegawai', $pegawai->id_pegawai)->firstOrFail();

        if ($booking->status_booking !== 'pending') {
            return back()->with('error', 'Hanya booking dengan status Menunggu yang dapat dibatalkan.');
        }

        $booking->update(['status_booking' => 'dibatalkan']);

        return back()->with('success', 'Booking berhasil dibatalkan.');
    }
}
