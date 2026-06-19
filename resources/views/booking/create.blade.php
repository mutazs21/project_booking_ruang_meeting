@extends('layouts.app')
@section('title', 'Form Booking - ' . $ruang->nama_ruang)

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <a href="{{ route('ruangan.show', $ruang->id_ruang) }}" class="text-blue-600 hover:underline text-sm mb-4 inline-block">
        <i class="fas fa-arrow-left mr-1"></i> Kembali
    </a>

    <div class="bg-white rounded-xl shadow p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-1">Form Booking Ruangan</h1>
        <p class="text-gray-500 mb-6">
            <span class="font-medium text-blue-600">{{ $ruang->nama_ruang }}</span>
            — Kapasitas {{ $ruang->kapasitas }} orang | {{ $ruang->lokasi }}
        </p>

        @if($errors->any())
        <div class="bg-red-50 border border-red-300 text-red-700 rounded p-3 mb-4 text-sm">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('booking.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="id_ruang" value="{{ $ruang->id_ruang }}">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Booking <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal" value="{{ old('tanggal') }}" min="{{ date('Y-m-d') }}" required
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300 @error('tanggal') border-red-400 @enderror">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jam Mulai <span class="text-red-500">*</span></label>
                    <input type="time" name="jam_mulai" value="{{ old('jam_mulai') }}" required
                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jam Selesai <span class="text-red-500">*</span></label>
                    <input type="time" name="jam_selesai" value="{{ old('jam_selesai') }}" required
                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Peserta <span class="text-red-500">*</span></label>
                <input type="number" name="jumlah_peserta" value="{{ old('jumlah_peserta', 1) }}" min="1" max="{{ $ruang->kapasitas }}" required
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
                <p class="text-xs text-gray-400 mt-1">Maksimal {{ $ruang->kapasitas }} orang</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Keperluan / Agenda <span class="text-red-500">*</span></label>
                <textarea name="keperluan" rows="3" required maxlength="255" placeholder="Contoh: Rapat tim marketing Q3..."
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">{{ old('keperluan') }}</textarea>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="flex-1 bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                    <i class="fas fa-calendar-check mr-2"></i> Ajukan Booking
                </button>
                <a href="{{ route('ruangan.show', $ruang->id_ruang) }}" class="px-6 py-3 border rounded-lg text-gray-600 hover:bg-gray-50">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
