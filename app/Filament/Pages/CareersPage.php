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

class CareersPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static ?string $title = 'Careers Page';
    protected static ?string $navigationLabel = 'Careers';
    protected static string $view = 'filament.pages.settings';
    protected static ?int $navigationSort = 10;

    public ?array $data = [];

    public function mount(): void
    {
        $keys = ['careers_hero_title', 'careers_hero_subtitle', 'careers_hero_image', 'careers_intro_title', 'careers_intro_text', 'careers_jobs'];
        $settings = Setting::whereIn('key', $keys)->pluck('value', 'key')->toArray();

        $this->form->fill([
            'careers_hero_title' => $settings['careers_hero_title'] ?? 'Careers at Heritage',
            'careers_hero_subtitle' => $settings['careers_hero_subtitle'] ?? 'Join our legacy of craftsmanship, passion, and luxury design excellence.',
            'careers_hero_image' => $settings['careers_hero_image'] ?? null,
            'careers_intro_title' => $settings['careers_intro_title'] ?? 'Why Build Your Career With Us?',
            'careers_intro_text' => $settings['careers_intro_text'] ?? '',
            'careers_jobs' => json_decode($settings['careers_jobs'] ?? '[]', true) ?: [],
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Hero Header')
                    ->schema([
                        TextInput::make('careers_hero_title')->label('Hero Title')->required(),
                        TextInput::make('careers_hero_subtitle')->label('Hero Subtitle')->required(),
                        FileUpload::make('careers_hero_image')->label('Hero Background Image')->image()->disk('public')->directory('pages'),
                    ]),
                Section::make('Intro Section & Job Listings')
                    ->schema([
                        TextInput::make('careers_intro_title')->label('Intro Section Title')->required(),
                        Textarea::make('careers_intro_text')->label('Intro Description')->rows(3),
                        Repeater::make('careers_jobs')
                            ->label('Open Job Positions')
                            ->schema([
                                TextInput::make('title')->label('Job Title')->required(),
                                TextInput::make('department')->label('Department')->required(),
                                TextInput::make('location')->label('Location')->required(),
                                TextInput::make('type')->label('Employment Type (e.g. Full-Time)')->required(),
                                Textarea::make('description')->label('Job Description')->rows(3),
                            ])
                            ->columns(2)
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Job Position'),
                    ]),
            ])->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach (['careers_hero_title', 'careers_hero_subtitle', 'careers_hero_image', 'careers_intro_title', 'careers_intro_text'] as $key) {
            if (array_key_exists($key, $data)) {
                Setting::updateOrCreate(['key' => $key], ['value' => $data[$key]]);
            }
        }

        if (array_key_exists('careers_jobs', $data)) {
            Setting::updateOrCreate(['key' => 'careers_jobs'], ['value' => json_encode($data['careers_jobs'])]);
        }

        Notification::make()
            ->title('Careers page settings updated successfully!')
            ->success()
            ->send();
    }
}
