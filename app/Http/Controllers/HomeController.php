<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\RuangMeeting;

class HomeController extends Controller
{
    public function index()
    {
        $ruangan = RuangMeeting::where('status', 'aktif')->with('fasilitas')->take(4)->get();
        $totalRuangan = RuangMeeting::where('status', 'aktif')->count();
        $totalBookingHariIni = Booking::where('tanggal', today())->whereIn('status_booking', ['disetujui', 'pending'])->count();

        return view('home', compact('ruangan', 'totalRuangan', 'totalBookingHariIni'));
    }
}
