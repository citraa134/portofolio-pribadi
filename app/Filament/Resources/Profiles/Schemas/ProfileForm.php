<?php

namespace App\Filament\Resources\Profiles\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('username')
                    ->label('Username')
                    ->required()
                    ->maxLength(255),

                DatePicker::make('date_of_birth')
                    ->label('Tanggal Lahir')
                    ->native(false)
                    ->displayFormat('d M Y'),

                TextInput::make('location')
                    ->label('Lokasi')
                    ->maxLength(255)
                    ->columnSpanFull(),

                FileUpload::make('photo_profile')
                    ->label('Foto Profil')
                    ->image()
                    ->directory('profiles')
                    ->imageResizeMode('cover')
                    ->imageCropAspectRatio('1:1')
                    ->maxSize(2048)
                    ->columnSpanFull(),

                Textarea::make('short_bio')
                    ->label('Bio Singkat')
                    ->rows(3)
                    ->maxLength(500)
                    ->columnSpanFull(),

                Textarea::make('professional_vision')
                    ->label('Visi Profesional')
                    ->rows(3)
                    ->columnSpanFull(),

                Textarea::make('mission')
                    ->label('Misi')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}