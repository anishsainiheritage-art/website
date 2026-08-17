<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Form;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Notifications\Notification;
use App\Models\Setting;

class ShippingPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-truck';
    protected static ?string $title = 'Shipping & Returns';
    protected static ?string $navigationLabel = 'Shipping & Returns';
    protected static string $view = 'filament.pages.settings';
    protected static ?int $navigationSort = 13;

    public ?array $data = [];

    public function mount(): void
    {
        $keys = ['shipping_title', 'shipping_subtitle', 'shipping_hero_image', 'shipping_content'];
        $settings = Setting::whereIn('key', $keys)->pluck('value', 'key')->toArray();

        $this->form->fill([
            'shipping_title' => $settings['shipping_title'] ?? 'Shipping & Returns',
            'shipping_subtitle' => $settings['shipping_subtitle'] ?? 'White-Glove Global Logistics & Quality Guarantee',
            'shipping_hero_image' => $settings['shipping_hero_image'] ?? null,
            'shipping_content' => $settings['shipping_content'] ?? '',
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Page Settings & Body Content')
                    ->schema([
                        TextInput::make('shipping_title')->label('Page Title')->required(),
                        TextInput::make('shipping_subtitle')->label('Page Subtitle')->required(),
                        FileUpload::make('shipping_hero_image')->label('Hero Background Image')->image()->disk('public')->directory('pages'),
                        RichEditor::make('shipping_content')
                            ->label('Shipping & Returns Body Content')
                            ->toolbarButtons(['bold', 'italic', 'underline', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'bulletList', 'orderedList', 'link', 'blockquote', 'codeBlock', 'undo', 'redo'])
                            ->columnSpanFull(),
                    ]),
            ])->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach (['shipping_title', 'shipping_subtitle', 'shipping_hero_image', 'shipping_content'] as $key) {
            if (array_key_exists($key, $data)) {
                Setting::updateOrCreate(['key' => $key], ['value' => $data[$key]]);
            }
        }

        Notification::make()
            ->title('Shipping & Returns updated successfully!')
            ->success()
            ->send();
    }
}
