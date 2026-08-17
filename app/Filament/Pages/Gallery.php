<?php
namespace App\Filament\Pages;

use Filament\Pages\Page;

class Gallery extends Page
{
    protected static bool $shouldRegisterNavigation = false;
    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static string $view = 'filament.pages.dummy';
    protected static ?int $navigationSort = 12;
}