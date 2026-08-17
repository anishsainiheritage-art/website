<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Form;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use App\Models\NavigationMenu;
use App\Models\Setting;

class Settings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-8-tooth';
    protected static string $view = 'filament.pages.settings';
    protected static ?int $navigationSort = 14;

    public ?array $data = [];

    public function mount(): void
    {
        $websiteLogo = Setting::where('key', 'website_logo')->first();

        $menus = NavigationMenu::orderBy('order')->get()->map(function ($menu) {
            return [
                'name' => $menu->name,
                'url' => $menu->url,
                'is_active' => $menu->is_active,
            ];
        })->toArray();

        $this->form->fill([
            'website_logo' => $websiteLogo ? $websiteLogo->value : null,
            'navigation_menus' => $menus,
            'contact_title' => Setting::where('key', 'contact_title')->first()?->value,
            'contact_desc' => Setting::where('key', 'contact_desc')->first()?->value,
            'contact_email' => Setting::where('key', 'contact_email')->first()?->value,
            'contact_phone' => Setting::where('key', 'contact_phone')->first()?->value,
            'contact_fax' => Setting::where('key', 'contact_fax')->first()?->value,
            'contact_atelier' => Setting::where('key', 'contact_atelier')->first()?->value,
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Site Identity')
                    ->description('Manage your website logo and branding.')
                    ->schema([
                        FileUpload::make('website_logo')
                            ->label('Frontend Website Logo')
                            ->image()
                            ->disk('public')
                            ->directory('logos')
                            ->maxSize(2048)
                            ->helperText('Upload a logo to appear in the header and footer of your public website. Maximum size 2MB.'),
                    ]),

                Section::make('Header Menu')
                    ->description('Manage the navigation links that appear on the public website.')
                    ->schema([
                        Repeater::make('navigation_menus')
                            ->label('Menu Items')
                            ->schema([
                                TextInput::make('name')
                                    ->required(),
                                TextInput::make('url')
                                    ->required(),
                                Toggle::make('is_active')
                                    ->label('Active')
                                    ->default(true),
                            ])
                            ->columns(3)
                            ->reorderableWithDragAndDrop(true)
                            ->itemLabel(fn (array $state): ?string => $state['name'] ?? null)
                    ]),

                Section::make('Contact Details')
                    ->description('Manage your contact information used on the website.')
                    ->schema([
                        TextInput::make('contact_title')
                            ->label('Section Title')
                            ->placeholder('e.g., Request a Consultation'),
                        TextInput::make('contact_desc')
                            ->label('Description')
                            ->placeholder('e.g., Our design consultants are ready...'),
                        TextInput::make('contact_email')
                            ->label('Email Address')
                            ->email(),
                        TextInput::make('contact_phone')
                            ->label('Telephone Number (Tel)'),
                        TextInput::make('contact_fax')
                            ->label('Fax Number'),
                        TextInput::make('contact_atelier')
                            ->label('Atelier / Address'),
                    ]),
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        $state = $this->form->getState();

        // Save Website Logo
        Setting::updateOrCreate(
            ['key' => 'website_logo'],
            ['value' => $state['website_logo'] ?? null]
        );

        // Save Navigation Menus
        NavigationMenu::truncate(); // Clear existing
        
        $menusToInsert = [];
        if (isset($state['navigation_menus']) && is_array($state['navigation_menus'])) {
            $order = 1;
            foreach ($state['navigation_menus'] as $menuItem) {
                $menusToInsert[] = [
                    'name' => $menuItem['name'],
                    'url' => $menuItem['url'],
                    'order' => $order++,
                    'is_active' => $menuItem['is_active'],
                ];
            }
        }
        
        NavigationMenu::insert($menusToInsert);

        // Save Contact Settings
        $contactKeys = ['contact_title', 'contact_desc', 'contact_email', 'contact_phone', 'contact_fax', 'contact_atelier'];
        foreach ($contactKeys as $key) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $state[$key] ?? null]
            );
        }

        Notification::make()
            ->title('Settings saved successfully')
            ->success()
            ->send();
    }
}