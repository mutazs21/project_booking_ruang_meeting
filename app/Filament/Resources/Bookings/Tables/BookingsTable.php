<?php

namespace App\Filament\Resources\Bookings\Tables;

use App\Models\Booking;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BookingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_booking')
                    ->sortable(),

                TextColumn::make('pegawai.nama_pegawai')
                    ->label('Pemohon')
                    ->searchable(),

                TextColumn::make('ruangMeeting.nama_ruang')
                    ->label('Ruangan')
                    ->searchable(),

                TextColumn::make('tanggal')
                    ->date('d M Y'),

                TextColumn::make('jumlah_peserta')
                    ->suffix(' org'),

                TextColumn::make('status_booking')
                    ->badge(),
            ])
            ->filters([
                SelectFilter::make('status_booking')
                    ->options([
                        'pending' => 'Pending',
                        'disetujui' => 'Disetujui',
                        'ditolak' => 'Ditolak',
                        'dibatalkan' => 'Dibatalkan',
                    ]),
            ])
            ->recordActions([
                Action::make('setujui')
                    ->color('success')
                    ->action(fn (Booking $record) =>
                        $record->update([
                            'status_booking' => 'disetujui',
                        ])
                    ),

                Action::make('tolak')
                    ->color('danger')
                    ->form([
                        Textarea::make('catatan')
                            ->required(),
                    ])
                    ->action(fn (Booking $record, array $data) =>
                        $record->update([
                            'status_booking' => 'ditolak',
                            'catatan' => $data['catatan'],
                        ])
                    ),

                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
