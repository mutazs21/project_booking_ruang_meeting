<?php

namespace App\Filament\Resources\Pegawais\Schemas;

use App\Models\Departemen;
use App\Models\User;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PegawaiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Pegawai')
                    ->schema([
                        TextInput::make('nama_pegawai')
                            ->label('Nama Pegawai')
                            ->required()
                            ->maxLength(150),

                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->maxLength(150)
                            ->unique(ignoreRecord: true),

                        TextInput::make('no_telepon')
                            ->label('No. Telepon')
                            ->tel()
                            ->maxLength(20),

                        TextInput::make('jabatan')
                            ->label('Jabatan')
                            ->required()
                            ->maxLength(100),

                        Select::make('id_departemen')
                            ->label('Departemen')
                            ->options(
                                Departemen::pluck(
                                    'nama_departemen',
                                    'id_departemen'
                                )
                            )
                            ->searchable()
                            ->required(),

                        Select::make('user_id')
                            ->label('Akun User')
                            ->options(
                                User::pluck('email', 'id')
                            )
                            ->searchable()
                            ->nullable(),

                        Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->default(true),
                    ])
                    ->columns(2),
            ]);
    }
}
