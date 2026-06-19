<?php

namespace App\Filament\Resources\Bookings\Schemas;

use App\Models\Pegawai;
use App\Models\RuangMeeting;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;

class BookingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Booking')
                    ->schema([
                        Select::make('id_pegawai')
                            ->label('Pegawai')
                            ->options(
                                Pegawai::where('is_active', true)
                                    ->pluck('nama_pegawai', 'id_pegawai')
                            )
                            ->searchable()
                            ->required(),

                        Select::make('id_ruang')
                            ->label('Ruang Meeting')
                            ->options(
                                RuangMeeting::where('status', 'aktif')
                                    ->pluck('nama_ruang', 'id_ruang')
                            )
                            ->searchable()
                            ->required(),

                        DatePicker::make('tanggal')
                            ->required(),

                        TextInput::make('jumlah_peserta')
                            ->numeric()
                            ->required()
                            ->minValue(1),

                        TimePicker::make('jam_mulai')
                            ->label('Jam Mulai')
                            ->seconds(false)
                            ->native(false)
                            ->required(),

                        TimePicker::make('jam_selesai')
                            ->label('Jam Selesai')
                            ->seconds(false)
                            ->native(false)
                            ->required()
                            ->rule('after:jam_mulai')
                            ->validationMessages([
                                'after' => 'Jam selesai harus lebih besar dari jam mulai.',
                            ]),

                        Textarea::make('keperluan')
                            ->required()
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Status')
                    ->schema([
                        Select::make('status_booking')
                            ->options([
                                'pending' => 'Pending',
                                'disetujui' => 'Disetujui',
                                'ditolak' => 'Ditolak',
                                'dibatalkan' => 'Dibatalkan',
                            ])
                            ->default('pending'),

                        Textarea::make('catatan')
                            ->rows(3),
                    ]),
            ]);
    }
}
