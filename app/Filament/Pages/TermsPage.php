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

class TermsPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $title = 'Terms & Conditions';
    protected static ?string $navigationLabel = 'Terms & Conditions';
    protected static string $view = 'filament.pages.settings';
    protected static ?int $navigationSort = 12;

    public ?array $data = [];

    public function mount(): void
    {
        $keys = ['terms_title', 'terms_last_updated', 'terms_hero_image', 'terms_content'];
        $settings = Setting::whereIn('key', $keys)->pluck('value', 'key')->toArray();

        $this->form->fill([
            'terms_title' => $settings['terms_title'] ?? 'Terms & Conditions',
            'terms_last_updated' => $settings['terms_last_updated'] ?? 'Last Updated: October 2026',
            'terms_hero_image' => $settings['terms_hero_image'] ?? null,
            'terms_content' => $settings['terms_content'] ?? '',
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Page Settings & Body Content')
                    ->schema([
                        TextInput::make('terms_title')->label('Page Title')->required(),
                        TextInput::make('terms_last_updated')->label('Last Updated Subtitle')->required(),
                        FileUpload::make('terms_hero_image')->label('Hero Background Image')->image()->disk('public')->directory('pages'),
                        RichEditor::make('terms_content')
                            ->label('Terms & Conditions Body Content')
                            ->toolbarButtons(['bold', 'italic', 'underline', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'bulletList', 'orderedList', 'link', 'blockquote', 'codeBlock', 'undo', 'redo'])
                            ->columnSpanFull(),
                    ]),
            ])->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach (['terms_title', 'terms_last_updated', 'terms_hero_image', 'terms_content'] as $key) {
            if (array_key_exists($key, $data)) {
                Setting::updateOrCreate(['key' => $key], ['value' => $data[$key]]);
            }
        }

        Notification::make()
            ->title('Terms & Conditions updated successfully!')
            ->success()
            ->send();
    }
}
