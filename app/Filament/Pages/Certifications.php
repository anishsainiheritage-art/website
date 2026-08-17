<?php
namespace App\Filament\Pages;

use Filament\Pages\Page;

class Certifications extends Page
{
    protected static bool $shouldRegisterNavigation = false;
    protected static ?string $navigationIcon = 'heroicon-o-check-badge';
    protected static string $view = 'filament.pages.dummy';
    protected static ?int $navigationSort = 9;
}