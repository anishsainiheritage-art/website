<?php
namespace App\Filament\Pages;

use Filament\Pages\Page;

class Collections extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';
    protected static string $view = 'filament.pages.dummy';
    protected static ?int $navigationSort = 3;
}