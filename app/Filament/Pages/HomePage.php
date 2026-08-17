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

class HomePage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static string $view = 'filament.pages.home-page';
    protected static ?int $navigationSort = 1;

    public ?array $data = [];

    public function mount(): void
    {
        $keys = [
            'hero_title', 'hero_subtitle', 'hero_image', 'hero_btn_text', 'hero_btn_link', 
            'collections_title', 'collections_subtitle',
            'story_image', 'story_subtitle', 'story_title', 'story_paragraph1', 'story_paragraph2', 'story_btn_text', 'story_btn_link',
            'materials_title', 'materials_subtitle',
            'timeline_title', 'timeline_subtitle',
            'journal_subtitle', 'journal_title', 'journal_text', 'journal_btn_text', 'journal_btn_link',
            'contact_title', 'contact_desc', 'contact_email', 'contact_phone', 'contact_fax', 'contact_atelier'
        ];
        $settings = Setting::whereIn('key', $keys)->pluck('value', 'key')->toArray();

        $collectionsData = Setting::where('key', 'home_collections')->first();
        if ($collectionsData && !empty($collectionsData->value)) {
            $settings['home_collections'] = json_decode($collectionsData->value, true);
        } else {
            $settings['home_collections'] = [];
        }

        $featuredData = Setting::where('key', 'featured_collections')->first();
        if ($featuredData && !empty($featuredData->value)) {
            $settings['featured_collections'] = json_decode($featuredData->value, true);
        } else {
            $settings['featured_collections'] = [];
        }

        $materialsData = Setting::where('key', 'home_materials')->first();
        if ($materialsData && !empty($materialsData->value)) {
            $settings['home_materials'] = json_decode($materialsData->value, true);
        } else {
            $settings['home_materials'] = [];
        }

        $timelineData = Setting::where('key', 'home_timeline')->first();
        if ($timelineData && !empty($timelineData->value)) {
            $settings['home_timeline'] = json_decode($timelineData->value, true);
        } else {
            $settings['home_timeline'] = [];
        }

        $this->form->fill($settings);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Hero Section')
                    ->description('Manage the dynamic content for the homepage hero section.')
                    ->schema([
                        TextInput::make('hero_title')
                            ->label('Hero Title')
                            ->helperText('You can use <br> for line breaks.')
                            ->placeholder('Crafting Timeless <br>Heritage'),
                            
                        Textarea::make('hero_subtitle')
                            ->label('Hero Subtitle')
                            ->placeholder('Luxury furniture inspired by tradition...'),

                        FileUpload::make('hero_image')
                            ->label('Hero Background Image')
                            ->image()
                            ->disk('public')
                            ->directory('hero')
                            ->maxSize(5120),
                            
                        TextInput::make('hero_btn_text')
                            ->label('Button Text')
                            ->placeholder('Request Catalogue'),
                            
                        TextInput::make('hero_btn_link')
                            ->label('Button Link')
                            ->placeholder('contact'),
                    ])->columns(1),

                Section::make('Our Collections Section')
                    ->description('Manage the dynamic content for the collections section.')
                    ->schema([
                        TextInput::make('collections_title')
                            ->label('Section Title')
                            ->placeholder('Our Collections'),
                            
                        Textarea::make('collections_subtitle')
                            ->label('Section Subtitle')
                            ->placeholder('Discover our carefully curated collections...'),

                        Repeater::make('home_collections')
                            ->label('Collections')
                            ->schema([
                                TextInput::make('title')
                                    ->required()
                                    ->label('Collection Title'),
                                FileUpload::make('image')
                                    ->required()
                                    ->image()
                                    ->disk('public')
                                    ->directory('collections')
                                    ->maxSize(5120)
                                    ->label('Collection Image'),
                            ])
                            ->columns(2)
                            ->reorderableWithDragAndDrop(true)
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? null),
                    ]),

                Section::make('Heritage Story Section')
                    ->description('Manage the dynamic content for the Heritage Story section.')
                    ->schema([
                        FileUpload::make('story_image')
                            ->label('Story Image')
                            ->image()
                            ->disk('public')
                            ->directory('story')
                            ->maxSize(5120),
                        TextInput::make('story_subtitle')
                            ->label('Story Subtitle')
                            ->placeholder('Our Legacy'),
                        TextInput::make('story_title')
                            ->label('Story Title')
                            ->placeholder('135 Years of Craftsmanship'),
                        Textarea::make('story_paragraph1')
                            ->label('First Paragraph')
                            ->placeholder('Since 1890, Heritage has been...'),
                        Textarea::make('story_paragraph2')
                            ->label('Second Paragraph')
                            ->placeholder('Every piece is a testament...'),
                        TextInput::make('story_btn_text')
                            ->label('Button Text')
                            ->placeholder('Discover Our Story'),
                        TextInput::make('story_btn_link')
                            ->label('Button Link')
                            ->placeholder('#'),
                    ])->columns(1),

                Section::make('Featured Collections Section')
                    ->description('Manage the dynamic content for the Featured Collections section.')
                    ->schema([
                        Repeater::make('featured_collections')
                            ->label('Featured Collections')
                            ->schema([
                                TextInput::make('subtitle')
                                    ->label('Subtitle')
                                    ->placeholder('Signature'),
                                TextInput::make('title')
                                    ->required()
                                    ->label('Title')
                                    ->placeholder('Heritage Living'),
                                Textarea::make('description')
                                    ->label('Description'),
                                TextInput::make('btn_text')
                                    ->label('Button Text')
                                    ->placeholder('View Collection'),
                                TextInput::make('btn_link')
                                    ->label('Button Link')
                                    ->placeholder('#'),
                                FileUpload::make('image')
                                    ->required()
                                    ->image()
                                    ->disk('public')
                                    ->directory('featured')
                                    ->maxSize(5120)
                                    ->label('Image'),
                            ])
                            ->columns(2)
                            ->reorderableWithDragAndDrop(true)
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? null),
                    ]),

                Section::make('Noble Materials Section')
                    ->description('Manage the dynamic content for the Noble Materials section.')
                    ->schema([
                        TextInput::make('materials_title')
                            ->label('Section Title')
                            ->placeholder('Noble Materials'),
                        Textarea::make('materials_subtitle')
                            ->label('Section Subtitle')
                            ->placeholder('We source only the most exceptional materials globally...'),
                        Repeater::make('home_materials')
                            ->label('Materials')
                            ->schema([
                                TextInput::make('title')
                                    ->required()
                                    ->label('Title'),
                                Textarea::make('description')
                                    ->label('Description'),
                                FileUpload::make('image')
                                    ->image()
                                    ->disk('public')
                                    ->directory('materials')
                                    ->maxSize(5120)
                                    ->label('Background Image (Optional)'),
                            ])
                            ->columns(2)
                            ->reorderableWithDragAndDrop(true)
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? null),
                    ]),

                Section::make('Craftsmanship Timeline Section')
                    ->description('Manage the dynamic content for the Craftsmanship Timeline section.')
                    ->schema([
                        TextInput::make('timeline_title')
                            ->label('Section Title')
                            ->placeholder('The Art of Creation'),
                        Textarea::make('timeline_subtitle')
                            ->label('Section Subtitle')
                            ->placeholder('A meticulous journey from raw material to finished masterpiece.'),
                        Repeater::make('home_timeline')
                            ->label('Timeline Steps')
                            ->schema([
                                TextInput::make('title')
                                    ->required()
                                    ->label('Title'),
                                Textarea::make('description')
                                    ->label('Description'),
                            ])
                            ->columns(2)
                            ->reorderableWithDragAndDrop(true)
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? null),
                    ]),

                Section::make('Journal / Blog Section')
                    ->description('Manage the dynamic content for the Journal section.')
                    ->schema([
                        TextInput::make('journal_subtitle')
                            ->label('Section Subtitle')
                            ->placeholder('Heritage Journal'),
                        TextInput::make('journal_title')
                            ->label('Section Title')
                            ->placeholder('Insights & Inspiration'),
                        Textarea::make('journal_text')
                            ->label('Section Text')
                            ->placeholder('Explore our latest thoughts...'),
                        TextInput::make('journal_btn_text')
                            ->label('Button Text')
                            ->placeholder('View All Articles'),
                        TextInput::make('journal_btn_link')
                            ->label('Button Link')
                            ->placeholder('#'),
                    ]),

                Section::make('Contact Section')
                    ->description('Manage the dynamic text for the Request a Consultation section.')
                    ->schema([
                        TextInput::make('contact_title')
                            ->label('Section Title')
                            ->placeholder('Request a Consultation'),
                        Textarea::make('contact_desc')
                            ->label('Description')
                            ->placeholder('Our design consultants are ready...'),
                        TextInput::make('contact_email')
                            ->label('Email Address')
                            ->email()
                            ->placeholder('concierge@heritagefurniture.com'),
                        TextInput::make('contact_phone')
                            ->label('Telephone Number (Tel)')
                            ->placeholder('+1 (800) 123-4567'),
                        TextInput::make('contact_fax')
                            ->label('Fax Number')
                            ->placeholder('+1 (800) 123-4568'),
                        TextInput::make('contact_atelier')
                            ->label('Atelier Address')
                            ->placeholder('123 Artisan Way, Florence, Italy'),
                    ]),
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        $state = $this->form->getState();

        $keys = [
            'hero_title', 'hero_subtitle', 'hero_image', 'hero_btn_text', 'hero_btn_link', 
            'collections_title', 'collections_subtitle',
            'story_image', 'story_subtitle', 'story_title', 'story_paragraph1', 'story_paragraph2', 'story_btn_text', 'story_btn_link',
            'materials_title', 'materials_subtitle',
            'timeline_title', 'timeline_subtitle',
            'journal_subtitle', 'journal_title', 'journal_text', 'journal_btn_text', 'journal_btn_link',
            'contact_title', 'contact_desc', 'contact_email', 'contact_phone', 'contact_fax', 'contact_atelier'
        ];
        
        foreach ($keys as $key) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $state[$key] ?? null]
            );
        }

        Setting::updateOrCreate(
            ['key' => 'home_collections'],
            ['value' => isset($state['home_collections']) ? json_encode($state['home_collections']) : json_encode([])]
        );

        Setting::updateOrCreate(
            ['key' => 'featured_collections'],
            ['value' => isset($state['featured_collections']) ? json_encode($state['featured_collections']) : json_encode([])]
        );

        Setting::updateOrCreate(
            ['key' => 'home_materials'],
            ['value' => isset($state['home_materials']) ? json_encode($state['home_materials']) : json_encode([])]
        );

        Setting::updateOrCreate(
            ['key' => 'home_timeline'],
            ['value' => isset($state['home_timeline']) ? json_encode($state['home_timeline']) : json_encode([])]
        );

        Notification::make()
            ->title('Home page settings saved successfully')
            ->success()
            ->send();
    }
}