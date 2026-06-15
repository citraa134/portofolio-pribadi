<?php

namespace App\Filament\Resources\Experiences\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ExperiencesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('position_title')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('start_date')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('end_date')
                    ->date('d M Y')
                    ->default('Sekarang')
                    ->sortable(),

                TextColumn::make('description')
                    ->limit(50),
            ])

        ->defaultSort('start_date', 'desc');
    }
}