@extends('layouts.app')
@section('title', $ruang->nama_ruang)

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">
    <a href="{{ route('ruangan.index') }}" class="text-blue-600 hover:underline text-sm mb-4 inline-block">
        <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar Ruangan
    </a>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        @if($ruang->gambar)
            <img src="{{ Storage::url($ruang->gambar) }}" alt="{{ $ruang->nama_ruang }}" class="w-full h-64 object-cover">
        @else
            <div class="w-full h-64 bg-gradient-to-br from-blue-100 to-blue-300 flex items-center justify-center">
                <i class="fas fa-door-open text-7xl text-blue-400"></i>
            </div>
        @endif

        <div class="p-6 md:flex gap-8">
            <div class="flex-1">
                <div class="flex items-center gap-3 mb-2">
                    <span class="text-sm bg-blue-100 text-blue-700 px-2 py-0.5 rounded font-mono">{{ $ruang->kode_ruang }}</span>
                    <span class="text-sm {{ $ruang->status === 'aktif' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }} px-2 py-0.5 rounded">{{ $ruang->status_label }}</span>
                </div>
                <h1 class="text-3xl font-bold text-gray-800">{{ $ruang->nama_ruang }}</h1>
                <p class="text-gray-500 mt-1"><i class="fas fa-map-marker-alt mr-2 text-red-400"></i>{{ $ruang->lokasi }}</p>
                <p class="text-gray-500 mt-1"><i class="fas fa-users mr-2 text-blue-400"></i>Kapasitas {{ $ruang->kapasitas }} orang</p>

                @if($ruang->deskripsi)
                <p class="mt-4 text-gray-600">{{ $ruang->deskripsi }}</p>
                @endif

                @if($ruang->fasilitas->count())
                <div class="mt-5">
                    <h3 class="font-semibold text-gray-700 mb-2">Fasilitas:</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($ruang->fasilitas as $f)
                            <span class="bg-blue-50 text-blue-700 border border-blue-200 px-3 py-1 rounded-full text-sm">
                                <i class="fas fa-check mr-1"></i>{{ $f->nama_fasilitas }}
                            </span>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <div class="mt-6 md:mt-0 md:w-64">
                @if($ruang->status === 'aktif')
                    @auth
                        <a href="{{ route('booking.create', $ruang->id_ruang) }}" class="block text-center bg-blue-600 text-white py-3 rounded-xl font-semibold hover:bg-blue-700 transition text-lg">
                            <i class="fas fa-calendar-plus mr-2"></i> Booking Sekarang
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="block text-center bg-blue-600 text-white py-3 rounded-xl font-semibold hover:bg-blue-700 transition">
                            Login untuk Booking
                        </a>
                    @endauth
                @else
                    <div class="text-center bg-gray-100 py-3 rounded-xl text-gray-500">Ruangan tidak tersedia saat ini</div>
                @endif

                @if($ruang->booking->count())
                <div class="mt-6">
                    <h3 class="font-semibold text-gray-700 mb-2 text-sm">Jadwal Mendatang:</h3>
                    @foreach($ruang->booking->take(5) as $b)
                    <div class="text-xs bg-yellow-50 border border-yellow-200 rounded p-2 mb-1">
                        <div class="font-medium">{{ \Carbon\Carbon::parse($b->tanggal)->format('d M Y') }}</div>
                        <div class="text-gray-500">{{ substr($b->jam_mulai, 0, 5) }} - {{ substr($b->jam_selesai, 0, 5) }}</div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
