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
use Filament\Notifications\Notification;
use App\Models\Setting;

class CSR extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-globe-americas';
    protected static ?string $title = 'CSR Settings';
    protected static ?string $navigationLabel = 'CSR';
    protected static string $view = 'filament.pages.settings';
    protected static ?int $navigationSort = 7;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'csr_hero_title' => Setting::where('key', 'csr_hero_title')->first()?->value ?? 'Corporate Social Responsibility',
            'csr_hero_subtitle' => Setting::where('key', 'csr_hero_subtitle')->first()?->value ?? 'Empowering People, Elevating Communities',
            'csr_hero_image' => Setting::where('key', 'csr_hero_image')->first()?->value,

            'csr_safety_tag' => Setting::where('key', 'csr_safety_tag')->first()?->value ?? 'Safety First',
            'csr_safety_title' => Setting::where('key', 'csr_safety_title')->first()?->value ?? 'Safety Mock Drill',
            'csr_safety_desc' => Setting::where('key', 'csr_safety_desc')->first()?->value ?? 'Ensuring a safe working environment is our top priority. We regularly conduct comprehensive safety mock drills to prepare our team for any emergency, emphasizing awareness, readiness, and teamwork.',
            'csr_safety_image' => Setting::where('key', 'csr_safety_image')->first()?->value,

            'csr_welfare_tag' => Setting::where('key', 'csr_welfare_tag')->first()?->value ?? 'Social Responsibility',
            'csr_welfare_title' => Setting::where('key', 'csr_welfare_title')->first()?->value ?? 'Employee Welfare',
            'csr_welfare_items' => json_decode(Setting::where('key', 'csr_welfare_items')->first()?->value ?? '[]', true) ?: [
                'Scholarships to the wards of labour & staff for pursuing middle and higher education.',
                'Weekly doctor visits with free check-ups and medicines.',
                'RO purified drinking water with a total capacity of 3000 litres / hour.',
                'Performance incentives plus medical and accidental insurance for all employees.'
            ],
            'csr_welfare_quote' => Setting::where('key', 'csr_welfare_quote')->first()?->value ?? 'Heritage is a socially responsible company, committed to the welfare and safety of its workforce as well as sustainable development.',
            'csr_welfare_img1' => Setting::where('key', 'csr_welfare_img1')->first()?->value,
            'csr_welfare_img2' => Setting::where('key', 'csr_welfare_img2')->first()?->value,
            'csr_welfare_img3' => Setting::where('key', 'csr_welfare_img3')->first()?->value,

            'csr_env_tag' => Setting::where('key', 'csr_env_tag')->first()?->value ?? 'Workplace Environment',
            'csr_env_title' => Setting::where('key', 'csr_env_title')->first()?->value ?? 'Employee Safety',
            'csr_env_card1_title' => Setting::where('key', 'csr_env_card1_title')->first()?->value ?? 'Health & Fire Safety',
            'csr_env_card1_items' => json_decode(Setting::where('key', 'csr_env_card1_items')->first()?->value ?? '[]', true) ?: [
                'First-aid facilities, staffed by Red Cross-trained personnel.',
                'Fagus Grecon Spark Detection System for advanced fire safety.',
                'Fire hydrant system with over 450,000 litres capacity.',
                'Adequate fire-fighting equipment installed at all units.'
            ],
            'csr_env_card2_title' => Setting::where('key', 'csr_env_card2_title')->first()?->value ?? 'Environment & Protection',
            'csr_env_card2_items' => json_decode(Setting::where('key', 'csr_env_card2_items')->first()?->value ?? '[]', true) ?: [
                'Dust exhaust system installed across production facilities.',
                'Personal protective equipment (PPE) distributed to all workers at no cost.',
                'Proper segregation and storage of hazardous and electronic waste.'
            ],

            'csr_sustain_tag' => Setting::where('key', 'csr_sustain_tag')->first()?->value ?? 'Eco-Friendly Practices',
            'csr_sustain_title' => Setting::where('key', 'csr_sustain_title')->first()?->value ?? 'Sustainable Development',
            'csr_sustain_items' => json_decode(Setting::where('key', 'csr_sustain_items')->first()?->value ?? '[]', true) ?: [
                'Rain water harvesting across the campus.',
                'Wood used in production comes exclusively from legal and sustainable sources.',
                '100% recycling of production-generated waste materials.',
                'Regular tree-plantation activity, including distribution of plants to Heritage team members.'
            ],
            'csr_sustain_img1' => Setting::where('key', 'csr_sustain_img1')->first()?->value,
            'csr_sustain_img2' => Setting::where('key', 'csr_sustain_img2')->first()?->value,
            'csr_sustain_img3' => Setting::where('key', 'csr_sustain_img3')->first()?->value,

            'csr_tree_tag' => Setting::where('key', 'csr_tree_tag')->first()?->value ?? 'Community Impact',
            'csr_tree_title' => Setting::where('key', 'csr_tree_title')->first()?->value ?? 'Plantation of trees every year',
            'csr_tree_desc' => Setting::where('key', 'csr_tree_desc')->first()?->value ?? 'An annual plantation drive carried out together with the Heritage team and surrounding communities. Giving back to the land that provides us with our most essential materials.',
            'csr_tree_image' => Setting::where('key', 'csr_tree_image')->first()?->value,
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Hero Banner')
                    ->description('Manage the main banner of the CSR page.')
                    ->schema([
                        TextInput::make('csr_hero_title')->label('Hero Title')->required(),
                        TextInput::make('csr_hero_subtitle')->label('Hero Subtitle')->required(),
                        FileUpload::make('csr_hero_image')->label('Hero Image')->image()->disk('public')->directory('csr'),
                    ]),

                Section::make('Safety Mock Drill')
                    ->schema([
                        TextInput::make('csr_safety_tag')->label('Tag')->required(),
                        TextInput::make('csr_safety_title')->label('Title')->required(),
                        Textarea::make('csr_safety_desc')->label('Description')->rows(3)->required(),
                        FileUpload::make('csr_safety_image')->label('Safety Image')->image()->disk('public')->directory('csr'),
                    ]),

                Section::make('Employee Welfare')
                    ->schema([
                        TextInput::make('csr_welfare_tag')->label('Tag')->required(),
                        TextInput::make('csr_welfare_title')->label('Title')->required(),
                        TagsInput::make('csr_welfare_items')->label('Welfare Items (Bullets)')->required(),
                        Textarea::make('csr_welfare_quote')->label('Highlight Quote')->rows(2)->required(),
                        FileUpload::make('csr_welfare_img1')->label('Top Large Image')->image()->disk('public')->directory('csr'),
                        FileUpload::make('csr_welfare_img2')->label('Bottom Left Image')->image()->disk('public')->directory('csr'),
                        FileUpload::make('csr_welfare_img3')->label('Bottom Right Image')->image()->disk('public')->directory('csr'),
                    ]),

                Section::make('Employee Safety & Protection')
                    ->schema([
                        TextInput::make('csr_env_tag')->label('Tag')->required(),
                        TextInput::make('csr_env_title')->label('Section Title')->required(),
                        TextInput::make('csr_env_card1_title')->label('Card 1 Title')->required(),
                        TagsInput::make('csr_env_card1_items')->label('Card 1 Items')->required(),
                        TextInput::make('csr_env_card2_title')->label('Card 2 Title')->required(),
                        TagsInput::make('csr_env_card2_items')->label('Card 2 Items')->required(),
                    ]),

                Section::make('Sustainable Development')
                    ->schema([
                        TextInput::make('csr_sustain_tag')->label('Tag')->required(),
                        TextInput::make('csr_sustain_title')->label('Title')->required(),
                        TagsInput::make('csr_sustain_items')->label('Sustainability Points')->required(),
                        FileUpload::make('csr_sustain_img1')->label('Top Left Image')->image()->disk('public')->directory('csr'),
                        FileUpload::make('csr_sustain_img2')->label('Top Right Image')->image()->disk('public')->directory('csr'),
                        FileUpload::make('csr_sustain_img3')->label('Bottom Large Image')->image()->disk('public')->directory('csr'),
                    ]),

                Section::make('Tree Plantation Drive')
                    ->schema([
                        TextInput::make('csr_tree_tag')->label('Tag')->required(),
                        TextInput::make('csr_tree_title')->label('Title')->required(),
                        Textarea::make('csr_tree_desc')->label('Description')->rows(3)->required(),
                        FileUpload::make('csr_tree_image')->label('Section Image')->image()->disk('public')->directory('csr'),
                    ]),
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        $state = $this->form->getState();

        $keys = [
            'csr_hero_title', 'csr_hero_subtitle', 'csr_hero_image',
            'csr_safety_tag', 'csr_safety_title', 'csr_safety_desc', 'csr_safety_image',
            'csr_welfare_tag', 'csr_welfare_title', 'csr_welfare_items', 'csr_welfare_quote',
            'csr_welfare_img1', 'csr_welfare_img2', 'csr_welfare_img3',
            'csr_env_tag', 'csr_env_title', 'csr_env_card1_title', 'csr_env_card1_items', 'csr_env_card2_title', 'csr_env_card2_items',
            'csr_sustain_tag', 'csr_sustain_title', 'csr_sustain_items',
            'csr_sustain_img1', 'csr_sustain_img2', 'csr_sustain_img3',
            'csr_tree_tag', 'csr_tree_title', 'csr_tree_desc', 'csr_tree_image',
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
            ->title('CSR settings saved successfully')
            ->success()
            ->send();
    }
}