<?php

namespace App\Filament\Resources\Experiences\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Hidden;
use Filament\Schemas\Schema;

class ExperienceForm
{
  public static function configure(Schema $schema): Schema
    {
     return $schema
        ->columns(2)
        ->components([
            Hidden::make('user_id')
                ->default(fn () => auth()->id()),


            TextInput::make('position_title')
                ->required()
                ->maxLength(255),

            DatePicker::make('start_date')
                ->required()
                ->native(false)
                ->displayFormat('d M Y'),

            DatePicker::make('end_date')
                ->native(false)
                ->displayFormat('d M Y'),

            Textarea::make('description')
                ->required()
                ->rows(4)
                ->columnSpanFull(),
        ]);
    }
}