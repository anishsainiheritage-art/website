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

class ManufacturingExcellence extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-wrench-screwdriver';
    protected static ?string $title = 'Factory Excellence';
    protected static ?string $navigationLabel = 'Factory Excellence';
    protected static string $view = 'filament.pages.settings';
    protected static ?int $navigationSort = 6;
    
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'factory_hero_title' => Setting::where('key', 'factory_hero_title')->first()?->value ?? 'Factory Excellence',
            'factory_hero_subtitle' => Setting::where('key', 'factory_hero_subtitle')->first()?->value ?? '"Where meticulous quality meets state-of-the-art production."',
            'factory_hero_image' => Setting::where('key', 'factory_hero_image')->first()?->value,

            'factory_qa_subtitle' => Setting::where('key', 'factory_qa_subtitle')->first()?->value ?? 'INFRASTRUCTURE',
            'factory_qa_title' => Setting::where('key', 'factory_qa_title')->first()?->value ?? 'Quality Assurance Process',
            'factory_qa_desc' => Setting::where('key', 'factory_qa_desc')->first()?->value ?? 'Our commitment to excellence is reflected in our rigorous quality assurance process. We employ multi-stage inspections, from raw material sourcing to final packing, ensuring every piece meets our strict international standards.',
            'factory_qa_img' => Setting::where('key', 'factory_qa_img')->first()?->value,

            'factory_ppc_subtitle' => Setting::where('key', 'factory_ppc_subtitle')->first()?->value ?? 'INFRASTRUCTURE',
            'factory_ppc_title' => Setting::where('key', 'factory_ppc_title')->first()?->value ?? 'Production Planning & Control (PPC)',
            'factory_ppc_desc' => Setting::where('key', 'factory_ppc_desc')->first()?->value ?? 'Our dedicated Production Planning & Control team ensures seamless operations from procurement to final delivery. By leveraging advanced data analytics and master production schedules, we optimize resources and guarantee on-time delivery without compromising our commitment to sustainability and quality.',
            'factory_ppc_img' => Setting::where('key', 'factory_ppc_img')->first()?->value,

            'factory_erp_subtitle' => Setting::where('key', 'factory_erp_subtitle')->first()?->value ?? 'INFRASTRUCTURE',
            'factory_erp_title' => Setting::where('key', 'factory_erp_title')->first()?->value ?? 'ERP-Driven Factory Excellence',
            'factory_erp_desc' => Setting::where('key', 'factory_erp_desc')->first()?->value ?? 'By integrating state-of-the-art Enterprise Resource Planning (ERP) systems into our workflow, we ensure complete transparency and efficiency. Our digital dashboards allow real-time monitoring of production metrics, ensuring every piece of furniture meets our rigorous standards while minimizing waste.',
            'factory_erp_img' => Setting::where('key', 'factory_erp_img')->first()?->value,

            'factory_extra_sections' => json_decode(Setting::where('key', 'factory_extra_sections')->first()?->value ?? '[]', true) ?: [],
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Hero Section')
                    ->description('Manage the hero header banner of the Factory Excellence page.')
                    ->schema([
                        TextInput::make('factory_hero_title')
                            ->label('Hero Title')
                            ->required(),
                        TextInput::make('factory_hero_subtitle')
                            ->label('Hero Subtitle')
                            ->required(),
                        FileUpload::make('factory_hero_image')
                            ->label('Hero Background Image')
                            ->image()
                            ->disk('public')
                            ->directory('factory')
                            ->maxSize(5120),
                    ]),

                Section::make('Quality Assurance Section')
                    ->description('Manage the Quality Assurance section.')
                    ->schema([
                        TextInput::make('factory_qa_subtitle')
                            ->label('Subtitle / Tag')
                            ->required(),
                        TextInput::make('factory_qa_title')
                            ->label('Title')
                            ->required(),
                        Textarea::make('factory_qa_desc')
                            ->label('Description')
                            ->rows(4)
                            ->required(),
                        FileUpload::make('factory_qa_img')
                            ->label('Quality Assurance Image')
                            ->image()
                            ->disk('public')
                            ->directory('factory')
                            ->maxSize(5120),
                    ]),

                Section::make('Production Planning & Control (PPC) Section')
                    ->description('Manage the PPC section.')
                    ->schema([
                        TextInput::make('factory_ppc_subtitle')
                            ->label('Subtitle / Tag')
                            ->required(),
                        TextInput::make('factory_ppc_title')
                            ->label('Title')
                            ->required(),
                        Textarea::make('factory_ppc_desc')
                            ->label('Description')
                            ->rows(4)
                            ->required(),
                        FileUpload::make('factory_ppc_img')
                            ->label('PPC Image')
                            ->image()
                            ->disk('public')
                            ->directory('factory')
                            ->maxSize(5120),
                    ]),

                Section::make('ERP-Driven Factory Excellence Section')
                    ->description('Manage the ERP section.')
                    ->schema([
                        TextInput::make('factory_erp_subtitle')
                            ->label('Subtitle / Tag')
                            ->required(),
                        TextInput::make('factory_erp_title')
                            ->label('Title')
                            ->required(),
                        Textarea::make('factory_erp_desc')
                            ->label('Description')
                            ->rows(4)
                            ->required(),
                        FileUpload::make('factory_erp_img')
                            ->label('ERP Image')
                            ->image()
                            ->disk('public')
                            ->directory('factory')
                            ->maxSize(5120),
                    ]),

                Section::make('Additional Dynamic Sections')
                    ->description('Add as many custom factory excellence sections as needed.')
                    ->schema([
                        Repeater::make('factory_extra_sections')
                            ->label('Extra Factory Sections')
                            ->schema([
                                TextInput::make('subtitle')
                                    ->label('Subtitle / Tag (e.g. INFRASTRUCTURE)')
                                    ->default('INFRASTRUCTURE')
                                    ->required(),
                                TextInput::make('title')
                                    ->label('Section Title')
                                    ->required(),
                                Textarea::make('description')
                                    ->label('Section Description')
                                    ->rows(4)
                                    ->required(),
                                FileUpload::make('image')
                                    ->label('Section Image')
                                    ->image()
                                    ->disk('public')
                                    ->directory('factory')
                                    ->maxSize(5120),
                            ])
                            ->columns(1)
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'New Factory Section')
                            ->collapsible()
                            ->cloneable(),
                    ]),
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        $state = $this->form->getState();

        $keys = [
            'factory_hero_title', 'factory_hero_subtitle', 'factory_hero_image',
            'factory_qa_subtitle', 'factory_qa_title', 'factory_qa_desc', 'factory_qa_img',
            'factory_ppc_subtitle', 'factory_ppc_title', 'factory_ppc_desc', 'factory_ppc_img',
            'factory_erp_subtitle', 'factory_erp_title', 'factory_erp_desc', 'factory_erp_img',
            'factory_extra_sections',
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
            ->title('Factory Excellence settings saved successfully')
            ->success()
            ->send();
    }
}