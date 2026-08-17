<?php
namespace App\Filament\Pages;

use Filament\Pages\Page;

class Projects extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static string $view = 'filament.pages.dummy';
    protected static ?int $navigationSort = 8;
}