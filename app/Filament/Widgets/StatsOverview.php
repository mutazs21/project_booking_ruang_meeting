<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use App\Models\RuangMeeting;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Total Ruangan', RuangMeeting::count())
                ->description('Ruangan terdaftar')
                ->descriptionIcon('heroicon-m-building-office-2')
                ->color('info'),

            Stat::make('Total Booking', Booking::count())
                ->description('Semua booking')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('primary'),

            Stat::make('Booking Pending', Booking::where('status_booking', 'pending')->count())
                ->description('Menunggu persetujuan')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('Booking Disetujui', Booking::where('status_booking', 'disetujui')->count())
                ->description('Booking dikonfirmasi')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('Booking Ditolak', Booking::where('status_booking', 'ditolak')->count())
                ->description('Booking ditolak')
                ->descriptionIcon('heroicon-m-x-circle')
                ->color('danger'),

            Stat::make('Total User', User::count())
                ->description('Pengguna terdaftar')
                ->descriptionIcon('heroicon-m-users')
                ->color('gray'),
        ];
    }
}
