<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
        ->columns(2)
        ->components([
            Hidden::make('user_id')
                ->default(fn () => auth()->user()->id ?? null),

            TextInput::make('project_title')  
                ->label('Nama Project')
                ->required()
                ->maxLength(255),

            TextInput::make('project_url')
                ->label('Link Project')
                ->url()
                ->prefix('https://'),

            Textarea::make('description')
                ->label('Deskripsi')
                ->required()
                ->rows(3)
                ->columnSpanFull(),

           FileUpload::make('thumbnail')     
                ->label('Gambar Project')
                ->image()
                ->directory('projects')
                ->imageResizeMode('cover')
                ->imageCropAspectRatio('4:3')
                ->disk('public')
                ->maxSize(2048)
                ->columnSpanFull(),
        ]);
    }
}