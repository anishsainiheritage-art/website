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
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Repeater;
use Filament\Notifications\Notification;
use App\Models\Setting;

class AboutUs extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-user';
    protected static string $view = 'filament.pages.settings';
    protected static ?int $navigationSort = 2;
    
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'about_hero_title' => Setting::where('key', 'about_hero_title')->first()?->value ?? 'About Heritage',
            'about_hero_subtitle' => Setting::where('key', 'about_hero_subtitle')->first()?->value ?? '"Crafting Timeless Furniture with Precision, Passion, and Excellence."',
            'about_hero_image' => Setting::where('key', 'about_hero_image')->first()?->value,
            'about_story_subtitle' => Setting::where('key', 'about_story_subtitle')->first()?->value ?? 'Our Heritage',
            'about_story_title' => Setting::where('key', 'about_story_title')->first()?->value ?? 'Our Story',
            'about_story_description' => Setting::where('key', 'about_story_description')->first()?->value ?? 'At Heritage, we combine traditional craftsmanship with modern manufacturing to create furniture that stands the test of time. Our journey is built on a commitment to quality, innovation, and attention to detail, serving residential, hospitality, and commercial clients worldwide.',
            'about_story_image' => Setting::where('key', 'about_story_image')->first()?->value,
            'about_who_subtitle' => Setting::where('key', 'about_who_subtitle')->first()?->value ?? 'Who We Are',
            'about_who_title' => Setting::where('key', 'about_who_title')->first()?->value ?? 'Furniture Manufacturing & Export Experts',
            'about_who_text' => Setting::where('key', 'about_who_text')->first()?->value ?? 'We specialize in:',
            'about_who_specializations' => json_decode(Setting::where('key', 'about_who_specializations')->first()?->value ?? '[]', true) ?: ["Solid Wood Furniture", "Custom Furniture Manufacturing", "Hospitality Furniture", "Hotel Furniture", "Restaurant Furniture", "Villa & Residential Furniture", "OEM & Private Label Manufacturing"],
            'about_mv_image' => Setting::where('key', 'about_mv_image')->first()?->value,
            'about_mission_title' => Setting::where('key', 'about_mission_title')->first()?->value ?? 'Our Mission',
            'about_mission_text' => Setting::where('key', 'about_mission_text')->first()?->value ?? 'To deliver world-class furniture solutions through superior craftsmanship, sustainable practices, and customer-focused manufacturing.',
            'about_vision_title' => Setting::where('key', 'about_vision_title')->first()?->value ?? 'Our Vision',
            'about_vision_text' => Setting::where('key', 'about_vision_text')->first()?->value ?? 'To become a globally recognized furniture manufacturing partner known for quality, reliability, and innovation.',
            'about_why_choose_title' => Setting::where('key', 'about_why_choose_title')->first()?->value ?? 'Why Choose Heritage',
            'about_why_choose_features' => json_decode(Setting::where('key', 'about_why_choose_features')->first()?->value ?? '[]', true) ?: [
                ['icon' => '🏭', 'title' => 'Modern Manufacturing Facility'],
                ['icon' => '🪵', 'title' => 'Premium Quality Materials'],
                ['icon' => '🎨', 'title' => 'Custom Design Solutions'],
                ['icon' => '🚢', 'title' => 'Global Export Capability'],
                ['icon' => '🛡️', 'title' => 'Strong Quality Control'],
                ['icon' => '🤝', 'title' => 'Reliable Business Partnership'],
            ],
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Hero Section')
                    ->description('Manage the hero section of the About Us page.')
                    ->schema([
                        TextInput::make('about_hero_title')
                            ->label('Hero Title')
                            ->required(),
                        TextInput::make('about_hero_subtitle')
                            ->label('Hero Subtitle')
                            ->required(),
                        FileUpload::make('about_hero_image')
                            ->label('Hero Background Image')
                            ->image()
                            ->disk('public')
                            ->directory('hero_images')
                            ->maxSize(5120),
                    ]),
                Section::make('Our Story Section')
                    ->description('Manage the Our Story section of the About Us page.')
                    ->schema([
                        TextInput::make('about_story_subtitle')
                            ->label('Subtitle')
                            ->required(),
                        TextInput::make('about_story_title')
                            ->label('Title')
                            ->required(),
                        Textarea::make('about_story_description')
                            ->label('Description')
                            ->rows(4)
                            ->required(),
                        FileUpload::make('about_story_image')
                            ->label('Story Image')
                            ->image()
                            ->disk('public')
                            ->directory('story_images')
                            ->maxSize(5120),
                    ]),
                Section::make('Who We Are Section')
                    ->description('Manage the Who We Are section of the About Us page.')
                    ->schema([
                        TextInput::make('about_who_subtitle')
                            ->label('Subtitle')
                            ->required(),
                        TextInput::make('about_who_title')
                            ->label('Title')
                            ->required(),
                        TextInput::make('about_who_text')
                            ->label('Text')
                            ->required(),
                        TagsInput::make('about_who_specializations')
                            ->label('Specializations')
                            ->placeholder('Type and press enter')
                            ->required(),
                    ]),
                Section::make('Mission & Vision Section')
                    ->description('Manage the Mission & Vision section of the About Us page.')
                    ->schema([
                        FileUpload::make('about_mv_image')
                            ->label('Background Image')
                            ->image()
                            ->disk('public')
                            ->directory('mv_images')
                            ->maxSize(5120),
                        TextInput::make('about_mission_title')
                            ->label('Mission Title')
                            ->required(),
                        Textarea::make('about_mission_text')
                            ->label('Mission Text')
                            ->rows(3)
                            ->required(),
                        TextInput::make('about_vision_title')
                            ->label('Vision Title')
                            ->required(),
                        Textarea::make('about_vision_text')
                            ->label('Vision Text')
                            ->rows(3)
                            ->required(),
                    ]),
                Section::make('Why Choose Heritage Section')
                    ->description('Manage the Why Choose Heritage section of the About Us page.')
                    ->schema([
                        TextInput::make('about_why_choose_title')
                            ->label('Title')
                            ->required(),
                        Repeater::make('about_why_choose_features')
                            ->label('Features')
                            ->schema([
                                TextInput::make('icon')
                                    ->label('Icon (Emoji)')
                                    ->required(),
                                TextInput::make('title')
                                    ->label('Feature Title')
                                    ->required(),
                            ])
                            ->columns(2)
                            ->defaultItems(6),
                    ]),
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        $state = $this->form->getState();

        $keys = [
            'about_hero_title', 'about_hero_subtitle', 'about_hero_image',
            'about_story_subtitle', 'about_story_title', 'about_story_description', 'about_story_image',
            'about_who_subtitle', 'about_who_title', 'about_who_text', 'about_who_specializations',
            'about_mv_image', 'about_mission_title', 'about_mission_text', 'about_vision_title', 'about_vision_text',
            'about_why_choose_title', 'about_why_choose_features'
        ];
        foreach ($keys as $key) {
            if (array_key_exists($key, $state)) {
                $value = is_array($state[$key]) ? json_encode($state[$key]) : $state[$key];
                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value]
                );
            }
        }

        Notification::make()
            ->title('Settings saved successfully')
            ->success()
            ->send();
    }
}