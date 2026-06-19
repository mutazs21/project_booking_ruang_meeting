@extends('layouts.app')
@section('title', 'Daftar Ruangan')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Daftar Ruang Meeting</h1>

    {{-- Filter --}}
    <form method="GET" class="bg-white rounded-xl shadow p-4 mb-6 flex flex-wrap gap-4 items-end">
        <div class="flex-1 min-w-48">
            <label class="block text-sm font-medium text-gray-700 mb-1">Cari Ruangan</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama atau lokasi..." class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Min. Kapasitas</label>
            <input type="number" name="kapasitas" value="{{ request('kapasitas') }}" placeholder="0" min="1" class="w-32 border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300">
        </div>
        <div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">
                <i class="fas fa-search mr-1"></i> Cari
            </button>
            <a href="{{ route('ruangan.index') }}" class="ml-2 text-gray-500 text-sm hover:underline">Reset</a>
        </div>
    </form>

    {{-- Grid Ruangan --}}
    @if($ruangan->count())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($ruangan as $r)
            <div class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden">
                @if($r->gambar)
                    <img src="{{ Storage::url($r->gambar) }}" alt="{{ $r->nama_ruang }}" class="w-full h-44 object-cover">
                @else
                    <div class="w-full h-44 bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center">
                        <i class="fas fa-door-open text-5xl text-blue-400"></i>
                    </div>
                @endif
                <div class="p-5">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-xs bg-blue-100 text-blue-700 px-2 py-0.5 rounded font-mono">{{ $r->kode_ruang }}</span>
                        <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded">Tersedia</span>
                    </div>
                    <h3 class="font-bold text-lg text-gray-800">{{ $r->nama_ruang }}</h3>
                    <p class="text-sm text-gray-500 mt-1"><i class="fas fa-map-marker-alt mr-1 text-red-400"></i>{{ $r->lokasi }}</p>
                    <p class="text-sm text-gray-500"><i class="fas fa-users mr-1 text-blue-400"></i>Kapasitas {{ $r->kapasitas }} orang</p>

                    @if($r->fasilitas->count())
<div class="mt-3 flex flex-wrap gap-1">
    @foreach($r->fasilitas->take(3) as $f)
        <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded">
            {{ $f->nama_fasilitas }}
        </span>
    @endforeach
</div>
@endif

                    <div class="mt-4 flex gap-2">
                        <a href="{{ route('ruangan.show', $r->id_ruang) }}" class="flex-1 text-center border border-blue-600 text-blue-600 py-2 rounded text-sm hover:bg-blue-50 transition">
                            Detail
                        </a>
                        @auth
                        <a href="{{ route('booking.create', $r->id_ruang) }}" class="flex-1 text-center bg-blue-600 text-white py-2 rounded text-sm hover:bg-blue-700 transition">
                            Booking
                        </a>
                        @else
                        <a href="{{ route('login') }}" class="flex-1 text-center bg-blue-600 text-white py-2 rounded text-sm hover:bg-blue-700 transition">
                            Login untuk Booking
                        </a>
                        @endauth
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-6">{{ $ruangan->links() }}</div>
    @else
        <div class="text-center py-20 text-gray-400">
            <i class="fas fa-search text-5xl mb-3"></i>
            <p class="text-lg">Tidak ada ruangan yang ditemukan.</p>
        </div>
    @endif
</div>
@endsection
