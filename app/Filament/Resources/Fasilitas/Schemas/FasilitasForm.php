<?php

namespace App\Filament\Resources\Fasilitas\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FasilitasForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_fasilitas')
                    ->label('Nama Fasilitas')
                    ->required()
                    ->maxLength(100),

                TextInput::make('ikon')
                    ->label('Nama Ikon (Heroicon)')
                    ->placeholder('heroicon-o-wifi')
                    ->maxLength(50)
                    ->helperText('Contoh: heroicon-o-wifi, heroicon-o-tv'),

                Textarea::make('deskripsi')
                    ->label('Deskripsi')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
