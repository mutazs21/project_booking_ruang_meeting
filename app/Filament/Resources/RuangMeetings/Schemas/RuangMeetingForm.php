<?php

namespace App\Filament\Resources\RuangMeetings\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use App\Models\Fasilitas;

class RuangMeetingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Ruangan')
                    ->schema([
                        TextInput::make('kode_ruang')
                            ->required()
                            ->maxLength(20)
                            ->unique(ignoreRecord: true),

                        TextInput::make('nama_ruang')
                            ->required()
                            ->maxLength(100),

                        TextInput::make('lokasi')
                            ->required()
                            ->maxLength(150),

                        TextInput::make('kapasitas')
                            ->numeric()
                            ->required(),

                        Select::make('status')
                            ->options([
                                'aktif' => 'Aktif',
                                'nonaktif' => 'Non-Aktif',
                                'maintenance' => 'Maintenance',
                            ])
                            ->default('aktif')
                            ->required(),

                        Textarea::make('deskripsi')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Gambar & Fasilitas')
    ->schema([
        FileUpload::make('gambar')
            ->image()
            ->disk('public')
            ->directory('ruang-meeting')
            ->columnSpanFull(),

        CheckboxList::make('fasilitas')
            ->relationship('fasilitas', 'nama_fasilitas')
            ->columns(3)
            ->columnSpanFull(),
                    ]),
            ]);
    }
}
