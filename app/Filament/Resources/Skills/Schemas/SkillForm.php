<?php

namespace App\Filament\Resources\Skills\Schemas;

use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class SkillForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('user_id')
                    ->default(fn () => auth()->user()->id ?? null),
                TextInput::make('skill_name')
                    ->required(),
                Select::make('proficiency_level')
                    ->options([
                        'Beginner'     => 'Beginner',
                        'Elementary'   => 'Elementary',
                        'Intermediate' => 'Intermediate',
                        'Advanced'     => 'Advanced',
                        'Expert'       => 'Expert',
                    ])
                    ->required(),
                TextInput::make('category'),
            ]);
    }
}