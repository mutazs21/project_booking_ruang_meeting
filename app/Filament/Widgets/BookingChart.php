<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class BookingChart extends ChartWidget
{
    protected ?string $heading = 'Booking per Bulan (Tahun Ini)';

    protected static ?int $sort = 2;

    protected ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $data = [];
        $labels = [];

        for ($i = 1; $i <= 12; $i++) {
            $labels[] = Carbon::create(null, $i)->locale('id')->monthName;
            $data['pending'][]   = Booking::whereYear('tanggal', now()->year)->whereMonth('tanggal', $i)->where('status_booking', 'pending')->count();
            $data['disetujui'][] = Booking::whereYear('tanggal', now()->year)->whereMonth('tanggal', $i)->where('status_booking', 'disetujui')->count();
            $data['ditolak'][]   = Booking::whereYear('tanggal', now()->year)->whereMonth('tanggal', $i)->where('status_booking', 'ditolak')->count();
        }

        return [
            'datasets' => [
                [
                    'label'           => 'Disetujui',
                    'data'            => $data['disetujui'],
                    'backgroundColor' => '#22c55e',
                    'borderColor'     => '#22c55e',
                ],
                [
                    'label'           => 'Pending',
                    'data'            => $data['pending'],
                    'backgroundColor' => '#f59e0b',
                    'borderColor'     => '#f59e0b',
                ],
                [
                    'label'           => 'Ditolak',
                    'data'            => $data['ditolak'],
                    'backgroundColor' => '#ef4444',
                    'borderColor'     => '#ef4444',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
