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

class PrivacyPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-shield-check';
    protected static ?string $title = 'Privacy Policy';
    protected static ?string $navigationLabel = 'Privacy Policy';
    protected static string $view = 'filament.pages.settings';
    protected static ?int $navigationSort = 11;

    public ?array $data = [];

    public function mount(): void
    {
        $keys = ['privacy_title', 'privacy_last_updated', 'privacy_hero_image', 'privacy_content'];
        $settings = Setting::whereIn('key', $keys)->pluck('value', 'key')->toArray();

        $this->form->fill([
            'privacy_title' => $settings['privacy_title'] ?? 'Privacy Policy',
            'privacy_last_updated' => $settings['privacy_last_updated'] ?? 'Last Updated: October 2026',
            'privacy_hero_image' => $settings['privacy_hero_image'] ?? null,
            'privacy_content' => $settings['privacy_content'] ?? '',
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Page Settings & Body Content')
                    ->schema([
                        TextInput::make('privacy_title')->label('Page Title')->required(),
                        TextInput::make('privacy_last_updated')->label('Last Updated Subtitle')->required(),
                        FileUpload::make('privacy_hero_image')->label('Hero Background Image')->image()->disk('public')->directory('pages'),
                        RichEditor::make('privacy_content')
                            ->label('Privacy Policy Body Content')
                            ->toolbarButtons(['bold', 'italic', 'underline', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'bulletList', 'orderedList', 'link', 'blockquote', 'codeBlock', 'undo', 'redo'])
                            ->columnSpanFull(),
                    ]),
            ])->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach (['privacy_title', 'privacy_last_updated', 'privacy_hero_image', 'privacy_content'] as $key) {
            if (array_key_exists($key, $data)) {
                Setting::updateOrCreate(['key' => $key], ['value' => $data[$key]]);
            }
        }

        Notification::make()
            ->title('Privacy Policy updated successfully!')
            ->success()
            ->send();
    }
}
