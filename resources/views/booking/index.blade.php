@extends('layouts.app')
@section('title', 'Riwayat Booking Saya')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Riwayat Booking Saya</h1>
        <a href="{{ route('ruangan.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">
            <i class="fas fa-plus mr-1"></i> Booking Baru
        </a>
    </div>

    @if($bookings->count())
    <div class="space-y-4">
        @foreach($bookings as $b)
        <div class="bg-white rounded-xl shadow p-5 flex flex-col md:flex-row md:items-center gap-4">
            <div class="flex-1">
                <div class="flex items-center gap-2 mb-1">
                    <span class="font-bold text-gray-800">{{ $b->ruangMeeting->nama_ruang }}</span>
                    <span class="text-xs bg-blue-100 text-blue-700 px-2 py-0.5 rounded font-mono">{{ $b->ruangMeeting->kode_ruang }}</span>
                </div>
                <p class="text-sm text-gray-500">
                    <i class="fas fa-calendar mr-1"></i> {{ \Carbon\Carbon::parse($b->tanggal)->locale('id')->isoFormat('dddd, D MMMM Y') }}
                    &nbsp;&bull;&nbsp;
                    <i class="fas fa-clock mr-1"></i> {{ substr($b->jam_mulai, 0, 5) }} - {{ substr($b->jam_selesai, 0, 5) }}
                </p>
                <p class="text-sm text-gray-600 mt-1"><i class="fas fa-align-left mr-1"></i>{{ $b->keperluan }}</p>
                <p class="text-sm text-gray-500"><i class="fas fa-users mr-1"></i>{{ $b->jumlah_peserta }} peserta</p>
                @if($b->catatan)
                    <p class="text-sm text-gray-500 mt-1 italic"><i class="fas fa-comment mr-1"></i>"{{ $b->catatan }}"</p>
                @endif
            </div>
            <div class="flex flex-col items-end gap-2 shrink-0">
                @php
                    $statusConfig = [
                        'pending'    => ['label' => 'Menunggu',   'class' => 'bg-yellow-100 text-yellow-700'],
                        'disetujui'  => ['label' => 'Disetujui',  'class' => 'bg-green-100 text-green-700'],
                        'ditolak'    => ['label' => 'Ditolak',    'class' => 'bg-red-100 text-red-700'],
                        'dibatalkan' => ['label' => 'Dibatalkan', 'class' => 'bg-gray-100 text-gray-600'],
                    ];
                    $sc = $statusConfig[$b->status_booking] ?? ['label' => $b->status_booking, 'class' => 'bg-gray-100 text-gray-600'];
                @endphp
                <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $sc['class'] }}">{{ $sc['label'] }}</span>

                @if($b->status_booking === 'pending')
                <form action="{{ route('booking.batal', $b->id_booking) }}" method="POST"
                    onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">
                    @csrf @method('PATCH')
                    <button type="submit" class="text-sm text-red-500 hover:underline">
                        <i class="fas fa-times mr-1"></i> Batalkan
                    </button>
                </form>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    <div class="mt-4">{{ $bookings->links() }}</div>
    @else
    <div class="text-center py-20 text-gray-400">
        <i class="fas fa-calendar-times text-6xl mb-4"></i>
        <p class="text-lg">Belum ada booking.</p>
        <a href="{{ route('ruangan.index') }}" class="mt-4 inline-block text-blue-600 hover:underline">Mulai booking ruangan</a>
    </div>
    @endif
</div>
@endsection
