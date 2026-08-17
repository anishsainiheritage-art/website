<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Form;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Notifications\Notification;
use App\Models\Setting;

class FaqPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';
    protected static ?string $title = 'Frequently Asked Questions';
    protected static ?string $navigationLabel = 'FAQ';
    protected static string $view = 'filament.pages.settings';
    protected static ?int $navigationSort = 14;

    public ?array $data = [];

    public function mount(): void
    {
        $keys = ['faq_title', 'faq_subtitle', 'faq_hero_image', 'faq_items'];
        $settings = Setting::whereIn('key', $keys)->pluck('value', 'key')->toArray();

        $this->form->fill([
            'faq_title' => $settings['faq_title'] ?? 'Frequently Asked Questions',
            'faq_subtitle' => $settings['faq_subtitle'] ?? 'Find answers to common questions about Heritage Furniture orders.',
            'faq_hero_image' => $settings['faq_hero_image'] ?? null,
            'faq_items' => json_decode($settings['faq_items'] ?? '[]', true) ?: [],
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Page Settings & FAQ Accordions')
                    ->schema([
                        TextInput::make('faq_title')->label('Page Title')->required(),
                        TextInput::make('faq_subtitle')->label('Page Subtitle')->required(),
                        FileUpload::make('faq_hero_image')->label('Hero Background Image')->image()->disk('public')->directory('pages'),
                        Repeater::make('faq_items')
                            ->label('Frequently Asked Questions')
                            ->schema([
                                TextInput::make('category')->label('Category (e.g. Bespoke Orders, Shipping)')->required(),
                                TextInput::make('question')->label('Question')->required(),
                                Textarea::make('answer')->label('Answer')->rows(3)->required(),
                            ])
                            ->columns(2)
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['question'] ?? 'FAQ Item'),
                    ]),
            ])->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach (['faq_title', 'faq_subtitle', 'faq_hero_image'] as $key) {
            if (array_key_exists($key, $data)) {
                Setting::updateOrCreate(['key' => $key], ['value' => $data[$key]]);
            }
        }

        if (array_key_exists('faq_items', $data)) {
            Setting::updateOrCreate(['key' => 'faq_items'], ['value' => json_encode($data['faq_items'])]);
        }

        Notification::make()
            ->title('FAQ page updated successfully!')
            ->success()
            ->send();
    }
}
