@extends('layouts.app')
@section('title', 'Beranda - Booking Ruang Meeting')

@section('content')
{{-- Hero --}}
<div class="bg-gradient-to-r from-blue-700 to-blue-900 text-white py-20 px-4 text-center">
    <h1 class="text-4xl font-bold mb-3">Sistem Booking Ruang Meeting</h1>
    <p class="text-lg text-blue-200 mb-6">Reservasi ruang rapat secara online, mudah dan cepat.</p>
    <a href="{{ route('ruangan.index') }}" class="bg-white text-blue-700 font-semibold px-6 py-3 rounded-full shadow hover:bg-gray-100 transition">
        Lihat Ruangan Tersedia
    </a>
</div>

{{-- Stats --}}
<div class="max-w-5xl mx-auto px-4 -mt-10">
    <div class="grid grid-cols-2 md:grid-cols-2 gap-4">
        <div class="bg-white rounded-xl shadow p-6 text-center">
            <div class="text-4xl font-bold text-blue-600">{{ $totalRuangan }}</div>
            <div class="text-gray-500 mt-1">Ruangan Tersedia</div>
        </div>
        <div class="bg-white rounded-xl shadow p-6 text-center">
            <div class="text-4xl font-bold text-green-600">{{ $totalBookingHariIni }}</div>
            <div class="text-gray-500 mt-1">Booking Hari Ini</div>
        </div>
    </div>
</div>

{{-- Ruangan Unggulan --}}
<div class="max-w-7xl mx-auto px-4 py-12">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Ruangan Tersedia</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($ruangan as $r)
        <div class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden">
            @if($r->gambar)
                <img src="{{ Storage::url($r->gambar) }}" alt="{{ $r->nama_ruang }}" class="w-full h-40 object-cover">
            @else
                <div class="w-full h-40 bg-blue-100 flex items-center justify-center">
                    <i class="fas fa-door-open text-4xl text-blue-400"></i>
                </div>
            @endif
            <div class="p-4">
                <span class="text-xs bg-blue-100 text-blue-700 px-2 py-0.5 rounded font-mono">{{ $r->kode_ruang }}</span>
                <h3 class="font-bold mt-1 text-gray-800">{{ $r->nama_ruang }}</h3>
                <p class="text-sm text-gray-500"><i class="fas fa-map-marker-alt mr-1"></i>{{ $r->lokasi }}</p>
                <p class="text-sm text-gray-500"><i class="fas fa-users mr-1"></i>Kapasitas {{ $r->kapasitas }} orang</p>
                <div class="mt-3 flex flex-wrap gap-1">
                    <div class="mt-3 flex flex-wrap gap-1">
    @foreach($r->fasilitas->take(3) as $f)
        <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded">
            {{ $f->nama_fasilitas }}
        </span>
    @endforeach
</div>
                </div>
                <a href="{{ route('ruangan.show', $r->id_ruang) }}" class="mt-3 block text-center bg-blue-600 text-white py-2 rounded hover:bg-blue-700 text-sm font-medium transition">
                    Lihat Detail
                </a>
            </div>
        </div>
        @endforeach
    </div>
    <div class="text-center mt-8">
        <a href="{{ route('ruangan.index') }}" class="inline-block border border-blue-600 text-blue-600 px-6 py-2 rounded-full hover:bg-blue-600 hover:text-white transition">
            Lihat Semua Ruangan
        </a>
    </div>
</div>
@endsection
