<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Form;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Repeater;
use Filament\Notifications\Notification;
use App\Models\Setting;

class CompanyPages extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $title = 'Company Pages';
    protected static ?string $navigationLabel = 'Company Pages';
    protected static string $view = 'filament.pages.settings';
    protected static ?int $navigationSort = 7;

    public ?array $data = [];

    public function mount(): void
    {
        $keys = [
            'careers_hero_title', 'careers_hero_subtitle', 'careers_hero_image',
            'careers_intro_title', 'careers_intro_text', 'careers_jobs',
            'privacy_title', 'privacy_last_updated', 'privacy_hero_image', 'privacy_content',
            'terms_title', 'terms_last_updated', 'terms_hero_image', 'terms_content',
            'shipping_title', 'shipping_subtitle', 'shipping_hero_image', 'shipping_content',
            'faq_title', 'faq_subtitle', 'faq_hero_image', 'faq_items'
        ];

        $settings = Setting::whereIn('key', $keys)->pluck('value', 'key')->toArray();

        $this->form->fill([
            'careers_hero_title' => $settings['careers_hero_title'] ?? 'Careers at Heritage',
            'careers_hero_subtitle' => $settings['careers_hero_subtitle'] ?? 'Join our legacy of craftsmanship, passion, and luxury design excellence.',
            'careers_hero_image' => $settings['careers_hero_image'] ?? null,
            'careers_intro_title' => $settings['careers_intro_title'] ?? 'Why Build Your Career With Us?',
            'careers_intro_text' => $settings['careers_intro_text'] ?? '',
            'careers_jobs' => json_decode($settings['careers_jobs'] ?? '[]', true) ?: [],

            'privacy_title' => $settings['privacy_title'] ?? 'Privacy Policy',
            'privacy_last_updated' => $settings['privacy_last_updated'] ?? 'Last Updated: October 2026',
            'privacy_hero_image' => $settings['privacy_hero_image'] ?? null,
            'privacy_content' => $settings['privacy_content'] ?? '',

            'terms_title' => $settings['terms_title'] ?? 'Terms & Conditions',
            'terms_last_updated' => $settings['terms_last_updated'] ?? 'Last Updated: October 2026',
            'terms_hero_image' => $settings['terms_hero_image'] ?? null,
            'terms_content' => $settings['terms_content'] ?? '',

            'shipping_title' => $settings['shipping_title'] ?? 'Shipping & Returns',
            'shipping_subtitle' => $settings['shipping_subtitle'] ?? 'White-Glove Global Logistics & Quality Guarantee',
            'shipping_hero_image' => $settings['shipping_hero_image'] ?? null,
            'shipping_content' => $settings['shipping_content'] ?? '',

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
                Tabs::make('Company Pages')
                    ->tabs([
                        Tabs\Tab::make('Careers')
                            ->icon('heroicon-o-briefcase')
                            ->schema([
                                TextInput::make('careers_hero_title')->label('Hero Title')->required(),
                                TextInput::make('careers_hero_subtitle')->label('Hero Subtitle')->required(),
                                FileUpload::make('careers_hero_image')->label('Hero Image')->image()->directory('pages'),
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

                        Tabs\Tab::make('Privacy Policy')
                            ->icon('heroicon-o-shield-check')
                            ->schema([
                                TextInput::make('privacy_title')->label('Page Title')->required(),
                                TextInput::make('privacy_last_updated')->label('Last Updated Subtitle')->required(),
                                FileUpload::make('privacy_hero_image')->label('Hero Background Image')->image()->directory('pages'),
                                RichEditor::make('privacy_content')
                                    ->label('Privacy Policy Body Content')
                                    ->toolbarButtons(['bold', 'italic', 'underline', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'bulletList', 'orderedList', 'link', 'blockquote', 'codeBlock', 'undo', 'redo'])
                                    ->columnSpanFull(),
                            ]),

                        Tabs\Tab::make('Terms & Conditions')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                TextInput::make('terms_title')->label('Page Title')->required(),
                                TextInput::make('terms_last_updated')->label('Last Updated Subtitle')->required(),
                                FileUpload::make('terms_hero_image')->label('Hero Background Image')->image()->directory('pages'),
                                RichEditor::make('terms_content')
                                    ->label('Terms & Conditions Body Content')
                                    ->toolbarButtons(['bold', 'italic', 'underline', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'bulletList', 'orderedList', 'link', 'blockquote', 'codeBlock', 'undo', 'redo'])
                                    ->columnSpanFull(),
                            ]),

                        Tabs\Tab::make('Shipping & Returns')
                            ->icon('heroicon-o-truck')
                            ->schema([
                                TextInput::make('shipping_title')->label('Page Title')->required(),
                                TextInput::make('shipping_subtitle')->label('Page Subtitle')->required(),
                                FileUpload::make('shipping_hero_image')->label('Hero Background Image')->image()->directory('pages'),
                                RichEditor::make('shipping_content')
                                    ->label('Shipping & Returns Body Content')
                                    ->toolbarButtons(['bold', 'italic', 'underline', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'bulletList', 'orderedList', 'link', 'blockquote', 'codeBlock', 'undo', 'redo'])
                                    ->columnSpanFull(),
                            ]),

                        Tabs\Tab::make('FAQ')
                            ->icon('heroicon-o-question-mark-circle')
                            ->schema([
                                TextInput::make('faq_title')->label('Page Title')->required(),
                                TextInput::make('faq_subtitle')->label('Page Subtitle')->required(),
                                FileUpload::make('faq_hero_image')->label('Hero Background Image')->image()->directory('pages'),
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
                    ])
                    ->columnSpanFull()
            ])->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $keys = [
            'careers_hero_title', 'careers_hero_subtitle', 'careers_hero_image',
            'careers_intro_title', 'careers_intro_text',
            'privacy_title', 'privacy_last_updated', 'privacy_hero_image', 'privacy_content',
            'terms_title', 'terms_last_updated', 'terms_hero_image', 'terms_content',
            'shipping_title', 'shipping_subtitle', 'shipping_hero_image', 'shipping_content',
            'faq_title', 'faq_subtitle', 'faq_hero_image'
        ];

        foreach ($keys as $key) {
            if (array_key_exists($key, $data)) {
                Setting::updateOrCreate(['key' => $key], ['value' => $data[$key]]);
            }
        }

        if (array_key_exists('careers_jobs', $data)) {
            Setting::updateOrCreate(['key' => 'careers_jobs'], ['value' => json_encode($data['careers_jobs'])]);
        }

        if (array_key_exists('faq_items', $data)) {
            Setting::updateOrCreate(['key' => 'faq_items'], ['value' => json_encode($data['faq_items'])]);
        }

        Notification::make()
            ->title('Company Pages updated successfully!')
            ->success()
            ->send();
    }
}
