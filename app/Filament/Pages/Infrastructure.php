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
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TagsInput;
use Filament\Notifications\Notification;
use App\Models\Setting;

class Infrastructure extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';
    protected static string $view = 'filament.pages.infrastructure';
    protected static ?int $navigationSort = 5;

    public ?array $data = [];

    protected function getSettingsKeys(): array
    {
        return [
            'infrastructure_hero_title', 
            'infrastructure_hero_subtitle', 
            'infrastructure_hero_image',
            'infrastructure_production_subtitle',
            'infrastructure_production_title',
            'infrastructure_production_desc',
            'infrastructure_stat_1_val', 'infrastructure_stat_1_lbl',
            'infrastructure_stat_2_val', 'infrastructure_stat_2_lbl',
            'infrastructure_stat_3_val', 'infrastructure_stat_3_lbl',
            'infrastructure_stat_4_val', 'infrastructure_stat_4_lbl',
            'infrastructure_stat_5_val', 'infrastructure_stat_5_lbl',
            'infrastructure_factory_img_1', 'infrastructure_factory_img_2',
            'infrastructure_seasoning_subtitle',
            'infrastructure_seasoning_title',
            'infrastructure_seasoning_point_1',
            'infrastructure_seasoning_point_2',
            'infrastructure_seasoning_point_3',
            'infrastructure_seasoning_img_left',
            'infrastructure_seasoning_img_right_1',
            'infrastructure_seasoning_img_right_2',

            // Timber Processing & Seasoning Timeline
            'infrastructure_timeline_subtitle',
            'infrastructure_timeline_title',
            'infrastructure_timeline_start_title',
            'infrastructure_timeline_start_desc',
            'infrastructure_timeline_step1_title', 'infrastructure_timeline_step1_desc', 'infrastructure_timeline_step1_img',
            'infrastructure_timeline_step2_title', 'infrastructure_timeline_step2_desc', 'infrastructure_timeline_step2_img',
            'infrastructure_timeline_step3_title', 'infrastructure_timeline_step3_desc', 'infrastructure_timeline_step3_img',
            'infrastructure_timeline_step4_title', 'infrastructure_timeline_step4_desc', 'infrastructure_timeline_step4_img',
            'infrastructure_timeline_end_title',
            'infrastructure_timeline_end_desc',
            'infrastructure_machinery_subtitle',
            'infrastructure_machinery_title',
            'infrastructure_machinery_desc_1',
            'infrastructure_machinery_desc_2',
            'infrastructure_machinery_img_1',
            'infrastructure_machinery_img_2',
            'infrastructure_machinery_img_3',
            'infrastructure_machinery_img_4',
            'infrastructure_machinery_img_5',
            'infrastructure_machinery_img_6',
            'infrastructure_machinery_img_7',
            'infrastructure_machinery_img_8',
            'infrastructure_monthly_subtitle',
            'infrastructure_monthly_stat_val',
            'infrastructure_monthly_stat_lbl',
            'infrastructure_monthly_desc',
            'infrastructure_monthly_img_main',
            'infrastructure_monthly_img_top_right',
            'infrastructure_monthly_img_bottom_right',

            // Manufacturing Machinery & Production Line Section
            'infrastructure_prodline_title',
            'infrastructure_prodline_subtitle',
            'infrastructure_prodline_m1_title', 'infrastructure_prodline_m1_desc', 'infrastructure_prodline_m1_img',
            'infrastructure_prodline_m2_title', 'infrastructure_prodline_m2_desc', 'infrastructure_prodline_m2_img',
            'infrastructure_prodline_m3_title', 'infrastructure_prodline_m3_desc', 'infrastructure_prodline_m3_img',
            'infrastructure_prodline_m4_title', 'infrastructure_prodline_m4_desc', 'infrastructure_prodline_m4_img',
            'infrastructure_prodline_m5_title', 'infrastructure_prodline_m5_desc', 'infrastructure_prodline_m5_img',
            'infrastructure_prodline_m6_title', 'infrastructure_prodline_m6_desc', 'infrastructure_prodline_m6_img',
            'infrastructure_prodline_m7_title', 'infrastructure_prodline_m7_desc', 'infrastructure_prodline_m7_img',
            'infrastructure_prodline_m8_title', 'infrastructure_prodline_m8_desc', 'infrastructure_prodline_m8_img',
            'infrastructure_prodline_feat_1',
            'infrastructure_prodline_feat_2',
            'infrastructure_prodline_feat_3',
            'infrastructure_prodline_feat_4',
            'infrastructure_prodline_feat_5',

            // Colour Development Lab Section
            'infrastructure_lab_kicker',
            'infrastructure_lab_title',
            'infrastructure_lab_desc1',
            'infrastructure_lab_desc2',
            'infrastructure_lab_img',
            'infrastructure_lab_img_1',
            'infrastructure_lab_img_2',
            'infrastructure_lab_img_3',
            'infrastructure_lab_h1_title', 'infrastructure_lab_h1_desc',
            'infrastructure_lab_h2_title', 'infrastructure_lab_h2_desc',
            'infrastructure_lab_h3_title', 'infrastructure_lab_h3_desc',
            'infrastructure_lab_btn_text', 'infrastructure_lab_btn_url',

            // Why Choose Our Manufacturing Facility Section
            'infrastructure_whychoose_subtitle',
            'infrastructure_whychoose_title',
            'infrastructure_whychoose_c1_title', 'infrastructure_whychoose_c1_desc', 'infrastructure_whychoose_c1_icon',
            'infrastructure_whychoose_c2_title', 'infrastructure_whychoose_c2_desc', 'infrastructure_whychoose_c2_icon',
            'infrastructure_whychoose_c3_title', 'infrastructure_whychoose_c3_desc', 'infrastructure_whychoose_c3_icon',
            'infrastructure_whychoose_c4_title', 'infrastructure_whychoose_c4_desc', 'infrastructure_whychoose_c4_icon',

            // Material Storage Area Section
            'infrastructure_storage_title',
            'infrastructure_storage_text',
            'infrastructure_storage_image',
            'infrastructure_storage_benefits_title',
            'infrastructure_storage_area_1_title', 'infrastructure_storage_area_1_icon',
            'infrastructure_storage_area_2_title', 'infrastructure_storage_area_2_icon',
            'infrastructure_storage_area_3_title', 'infrastructure_storage_area_3_icon',
            'infrastructure_storage_area_4_title', 'infrastructure_storage_area_4_icon',
            'infrastructure_storage_area_5_title', 'infrastructure_storage_area_5_icon',
            'infrastructure_storage_b1_title', 'infrastructure_storage_b1_desc',
            'infrastructure_storage_b2_title', 'infrastructure_storage_b2_desc',
            'infrastructure_storage_b3_title', 'infrastructure_storage_b3_desc',

            // Quality Control Department Section
            'infrastructure_qc_title',
            'infrastructure_qc_subtitle',
            'infrastructure_qc_image',
            'infrastructure_qc_badge_1',
            'infrastructure_qc_badge_2',
            'infrastructure_qc_badge_3',
            'infrastructure_qc_badge_4',
            'infrastructure_qc_c1_title', 'infrastructure_qc_c1_desc', 'infrastructure_qc_c1_icon',
            'infrastructure_qc_c2_title', 'infrastructure_qc_c2_desc', 'infrastructure_qc_c2_icon',
            'infrastructure_qc_c3_title', 'infrastructure_qc_c3_desc', 'infrastructure_qc_c3_icon',
            'infrastructure_qc_c4_title', 'infrastructure_qc_c4_desc', 'infrastructure_qc_c4_icon',

            // Solar Power for Sustainable Manufacturing Section
            'infrastructure_solar_kicker',
            'infrastructure_solar_title',
            'infrastructure_solar_desc',
            'infrastructure_solar_stat_val',
            'infrastructure_solar_stat_lbl',
            'infrastructure_solar_features',
            'infrastructure_solar_image',
        ];
    }

    public function mount(): void
    {
        $defaults = [
            'infrastructure_lab_kicker' => 'PRODUCTION & FINISHING CAPABILITIES',
            'infrastructure_lab_title' => 'Colour Development Lab',
            'infrastructure_lab_desc1' => 'Our in-house colour lab develops and tests stains, sealers, lacquers, and surface finishes to ensure accurate shade matching, consistent quality, and reliable results across every production batch.',
            'infrastructure_lab_desc2' => 'Equipped with state-of-the-art testing equipment, our expert finish specialists formulate custom stains and coatings tailored precisely to client specifications and international quality standards.',
            'infrastructure_lab_h1_title' => 'Custom Colour Matching',
            'infrastructure_lab_h1_desc' => 'Finishes developed according to buyer samples and design requirements.',
            'infrastructure_lab_h2_title' => 'Controlled Testing',
            'infrastructure_lab_h2_desc' => 'Stains, sealers, and coatings evaluated before production approval.',
            'infrastructure_lab_h3_title' => 'Batch Consistency',
            'infrastructure_lab_h3_desc' => 'Approved standards help maintain uniform colour across repeat orders.',
            'infrastructure_lab_btn_text' => 'Request Colour Samples',
            'infrastructure_lab_btn_url' => '/contact',

            'infrastructure_whychoose_subtitle' => 'OUR MANUFACTURING STRENGTHS',
            'infrastructure_whychoose_title' => 'Why Choose Our Manufacturing Facility',
            'infrastructure_whychoose_c1_title' => 'Advanced Machinery',
            'infrastructure_whychoose_c1_desc' => 'Modern equipment for precision manufacturing.',
            'infrastructure_whychoose_c1_icon' => 'ph ph-nut',
            'infrastructure_whychoose_c2_title' => 'Skilled Workforce',
            'infrastructure_whychoose_c2_desc' => 'Experienced craftsmen and production specialists.',
            'infrastructure_whychoose_c2_icon' => 'ph ph-users-three',
            'infrastructure_whychoose_c3_title' => 'ERP Integrated Operations',
            'infrastructure_whychoose_c3_desc' => 'Complete digital control of production and inventory.',
            'infrastructure_whychoose_c3_icon' => 'ph ph-desktop',
            'infrastructure_whychoose_c4_title' => 'Global Export Standards',
            'infrastructure_whychoose_c4_desc' => 'Furniture manufactured according to international quality requirements.',
            'infrastructure_whychoose_c4_icon' => 'ph ph-globe-hemisphere-west',

            'infrastructure_storage_title' => 'Material Storage Area',
            'infrastructure_storage_text' => 'Climate-controlled and ERP-integrated warehousing for raw materials and finished goods.',
            'infrastructure_storage_benefits_title' => 'Key Benefits',
            'infrastructure_storage_area_1_title' => 'Solid Wood Storage',
            'infrastructure_storage_area_1_icon' => 'ph ph-tree',
            'infrastructure_storage_area_2_title' => 'MDF Storage',
            'infrastructure_storage_area_2_icon' => 'ph ph-squares-four',
            'infrastructure_storage_area_3_title' => 'Plywood Storage',
            'infrastructure_storage_area_3_icon' => 'ph ph-stack',
            'infrastructure_storage_area_4_title' => 'Hardware Store',
            'infrastructure_storage_area_4_icon' => 'ph ph-nut',
            'infrastructure_storage_area_5_title' => 'Finished Goods',
            'infrastructure_storage_area_5_icon' => 'ph ph-armchair',
            'infrastructure_storage_b1_title' => 'Organized Inventory',
            'infrastructure_storage_b1_desc' => 'Systematic arrangement for easy retrieval and safe storage.',
            'infrastructure_storage_b2_title' => 'ERP Tracking',
            'infrastructure_storage_b2_desc' => 'Real-time digital monitoring of all stock levels.',
            'infrastructure_storage_b3_title' => 'Fast Production Planning',
            'infrastructure_storage_b3_desc' => 'Seamless supply chain management for uninterrupted workflow.',

            'infrastructure_qc_title' => 'Quality Control Department',
            'infrastructure_qc_subtitle' => 'Uncompromising standards at every stage of manufacturing.',
            'infrastructure_qc_badge_1' => 'Moisture Check',
            'infrastructure_qc_badge_2' => 'Dimension Check',
            'infrastructure_qc_badge_3' => 'Finish Inspection',
            'infrastructure_qc_badge_4' => 'Packaging Inspection',

            'infrastructure_qc_c1_title' => 'Incoming Material Inspection',
            'infrastructure_qc_c1_desc' => 'Checking wood, plywood, hardware.',
            'infrastructure_qc_c1_icon' => 'ph ph-magnifying-glass',

            'infrastructure_qc_c2_title' => 'In-Process Inspection',
            'infrastructure_qc_c2_desc' => 'Inspection during production.',
            'infrastructure_qc_c2_icon' => 'ph ph-wrench',

            'infrastructure_qc_c3_title' => 'Final Inspection',
            'infrastructure_qc_c3_desc' => '100% inspection before packing.',
            'infrastructure_qc_c3_icon' => 'ph ph-check-square-offset',

            'infrastructure_qc_c4_title' => 'Pre-Shipment Inspection',
            'infrastructure_qc_c4_desc' => 'Final export quality verification.',
            'infrastructure_qc_c4_icon' => 'ph ph-airplane-tilt',

            // Solar Power for Sustainable Manufacturing Section
            'infrastructure_solar_kicker' => 'GREEN ENERGY & SUSTAINABILITY',
            'infrastructure_solar_title' => 'Solar Power for Sustainable Manufacturing',
            'infrastructure_solar_desc' => 'As part of our eco-friendly commitment, our facility harnesses clean solar power to drive sustainable manufacturing operations. By integrating high-efficiency solar photovoltaic arrays across our factory rooftops, we significantly reduce carbon emissions, generate clean renewable energy, and power our advanced wood seasoning, kiln drying, and CNC machining infrastructure cleanly.',
            'infrastructure_solar_stat_val' => '100%',
            'infrastructure_solar_stat_lbl' => 'Clean Solar Powered Energy Generation',
            'infrastructure_solar_features' => [
                'High-efficiency rooftop solar PV installations powering daily factory operations.',
                'Reduced carbon footprint and net-zero clean energy initiative.',
                'Energy-efficient power distribution for kiln drying & machinery.',
                'Continuous monitoring of solar power generation and grid offset.'
            ],
            'infrastructure_solar_image' => null,
        ];

        $settings = Setting::whereIn('key', $this->getSettingsKeys())->pluck('value', 'key')->toArray();

        foreach ($defaults as $key => $defaultVal) {
            if (empty($settings[$key])) {
                $settings[$key] = $defaultVal;
            }
        }

        $this->form->fill($settings);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Hero Section')
                    ->description('Manage the dynamic content for the infrastructure hero section.')
                    ->schema([
                        TextInput::make('infrastructure_hero_title')
                            ->label('Hero Title')
                            ->placeholder('Our Infrastructure'),
                            
                        Textarea::make('infrastructure_hero_subtitle')
                            ->label('Hero Subtitle')
                            ->placeholder('Where traditional artisanship meets...'),

                        FileUpload::make('infrastructure_hero_image')
                            ->label('Hero Background Image')
                            ->image()
                            ->disk('public')
                            ->directory('infrastructure')
                            ->maxSize(5120),
                    ])->columns(1),

                Section::make('Production Facilities Section')
                    ->description('Manage the text and stats for the vertically integrated section.')
                    ->schema([
                        TextInput::make('infrastructure_production_subtitle')
                            ->label('Subtitle')
                            ->default('Production Facilities'),
                        TextInput::make('infrastructure_production_title')
                            ->label('Title')
                            ->default('Vertically integrated, end to end'),
                        Textarea::make('infrastructure_production_desc')
                            ->label('Description')
                            ->default('A company with end-to-end in-house facilities — Seasoning, White Goods Production, and Finishing / Packing / Shipping Units.'),
                        
                        Grid::make(2)->schema([
                            Section::make('Stat 1')->schema([
                                TextInput::make('infrastructure_stat_1_val')->label('Value')->default('6,00,000+'),
                                TextInput::make('infrastructure_stat_1_lbl')->label('Label')->default('Sq. ft. spread'),
                            ]),
                            Section::make('Stat 2')->schema([
                                TextInput::make('infrastructure_stat_2_val')->label('Value')->default('900+'),
                                TextInput::make('infrastructure_stat_2_lbl')->label('Label')->default('Directly employed workers'),
                            ]),
                            Section::make('Stat 3')->schema([
                                TextInput::make('infrastructure_stat_3_val')->label('Value')->default('20,000+'),
                                TextInput::make('infrastructure_stat_3_lbl')->label('Label')->default('Pieces produced / month'),
                            ]),
                            Section::make('Stat 4')->schema([
                                TextInput::make('infrastructure_stat_4_val')->label('Value')->default('60,000+'),
                                TextInput::make('infrastructure_stat_4_lbl')->label('Label')->default('Cubic ft. wood / month'),
                            ]),
                            Section::make('Stat 5')->schema([
                                TextInput::make('infrastructure_stat_5_val')->label('Value')->default('1,000+'),
                                TextInput::make('infrastructure_stat_5_lbl')->label('Label')->default('Containers / annum worldwide'),
                            ]),
                        ]),

                        Grid::make(2)->schema([
                            FileUpload::make('infrastructure_factory_img_1')
                                ->label('Factory Image 1')
                                ->image()
                                ->disk('public')
                                ->directory('infrastructure'),
                            FileUpload::make('infrastructure_factory_img_2')
                                ->label('Factory Image 2')
                                ->image()
                                ->disk('public')
                                ->directory('infrastructure'),
                        ]),
                    ])->columns(1),

                Section::make('World-Class Seasoning Facility Section')
                    ->description('Manage text, bullet points, images, and the timber processing timeline for the Seasoning Facility section.')
                    ->schema([
                        TextInput::make('infrastructure_seasoning_subtitle')
                            ->label('Subtitle / Category')
                            ->default('Production Facilities'),
                        TextInput::make('infrastructure_seasoning_title')
                            ->label('Section Title')
                            ->default('World-Class Seasoning Facility'),
                        Textarea::make('infrastructure_seasoning_point_1')
                            ->label('Point 1')
                            ->default('Italian Drying technology provided by pioneers in this field since more than 25 years.'),
                        Textarea::make('infrastructure_seasoning_point_2')
                            ->label('Point 2')
                            ->default('15 wood drying kilns with a total capacity to process around 1800 cubic meters of wood per month.'),
                        Textarea::make('infrastructure_seasoning_point_3')
                            ->label('Point 3')
                            ->default('Digitally monitored on-site and remotely to ensure precise control of the drying process.'),
                        
                        Grid::make(3)->schema([
                            FileUpload::make('infrastructure_seasoning_img_left')
                                ->label('Left Image (Below Text)')
                                ->image()
                                ->disk('public')
                                ->directory('infrastructure'),
                            FileUpload::make('infrastructure_seasoning_img_right_1')
                                ->label('Top-Right Image')
                                ->image()
                                ->disk('public')
                                ->directory('infrastructure'),
                            FileUpload::make('infrastructure_seasoning_img_right_2')
                                ->label('Bottom-Right Image')
                                ->image()
                                ->disk('public')
                                ->directory('infrastructure'),
                        ]),

                        Section::make('Processing Freshly Sawn Timber (Timber Timeline)')
                            ->description('Manage the timeline title, start/end nodes, and the 4 steps of timber processing.')
                            ->schema([
                                TextInput::make('infrastructure_timeline_subtitle')
                                    ->label('Timeline Subtitle')
                                    ->default('Production Facilities'),
                                TextInput::make('infrastructure_timeline_title')
                                    ->label('Timeline Heading')
                                    ->default('Processing Freshly Sawn Timber'),

                                Grid::make(2)->schema([
                                    TextInput::make('infrastructure_timeline_start_title')->label('Start Node Title')->default('Freshly Sawn Timber'),
                                    TextInput::make('infrastructure_timeline_start_desc')->label('Start Node Subtitle')->default('Carefully sourced from all parts of India'),
                                ]),

                                Section::make('Timeline Step 1')->schema([
                                    Grid::make(3)->schema([
                                        TextInput::make('infrastructure_timeline_step1_title')->label('Step 1 Title')->default('Unloading'),
                                        Textarea::make('infrastructure_timeline_step1_desc')->label('Step 1 Description')->default('The freshly sawn timber is carefully unloaded, with each plank being inspected for defects. The planks are sorted by thickness and directly stacked onto pallets.'),
                                        FileUpload::make('infrastructure_timeline_step1_img')->label('Step 1 Image')->image()->disk('public')->directory('infrastructure'),
                                    ]),
                                ]),

                                Section::make('Timeline Step 2')->schema([
                                    Grid::make(3)->schema([
                                        TextInput::make('infrastructure_timeline_step2_title')->label('Step 2 Title')->default('Chemical Treatment'),
                                        Textarea::make('infrastructure_timeline_step2_desc')->label('Step 2 Description')->default('The pallets are then moved into the chemical treatment chamber. Here we use vacuum pressure impregnation to eliminate bugs and fungal growth in the timber.'),
                                        FileUpload::make('infrastructure_timeline_step2_img')->label('Step 2 Image')->image()->disk('public')->directory('infrastructure'),
                                    ]),
                                ]),

                                Section::make('Timeline Step 3')->schema([
                                    Grid::make(3)->schema([
                                        TextInput::make('infrastructure_timeline_step3_title')->label('Step 3 Title')->default('Air Drying'),
                                        Textarea::make('infrastructure_timeline_step3_desc')->label('Step 3 Description')->default('The chemically treated wood is then sorted by length and stacked onto pallets with crossers. We then allow the stacks to release excess moisture and they are closely monitored to plan kiln loading.'),
                                        FileUpload::make('infrastructure_timeline_step3_img')->label('Step 3 Image')->image()->disk('public')->directory('infrastructure'),
                                    ]),
                                ]),

                                Section::make('Timeline Step 4')->schema([
                                    Grid::make(3)->schema([
                                        TextInput::make('infrastructure_timeline_step4_title')->label('Step 4 Title')->default('Seasoning'),
                                        Textarea::make('infrastructure_timeline_step4_desc')->label('Step 4 Description')->default('When the stacks reach a viable moisture level they are loaded into the kilns. Drying programs are carefully tuned to avoid seasoning defects. Upon unloading, a detailed QC report is made for each cycle.'),
                                        FileUpload::make('infrastructure_timeline_step4_img')->label('Step 4 Image')->image()->disk('public')->directory('infrastructure'),
                                    ]),
                                ]),

                                Grid::make(2)->schema([
                                    TextInput::make('infrastructure_timeline_end_title')->label('End Node Title')->default('Seasoned Timber'),
                                    TextInput::make('infrastructure_timeline_end_desc')->label('End Node Subtitle')->default('Dispatched to our production units'),
                                ]),
                            ]),
                    ])->columns(1),

                Section::make('World-Class Machinery Section')
                    ->description('Manage text and gallery images for the World-class machinery section.')
                    ->schema([
                        TextInput::make('infrastructure_machinery_subtitle')
                            ->label('Subtitle / Category')
                            ->default('Production Facilities'),
                        TextInput::make('infrastructure_machinery_title')
                            ->label('Section Title')
                            ->default('World-class machinery'),
                        Textarea::make('infrastructure_machinery_desc_1')
                            ->label('Description Paragraph 1')
                            ->default('Production machines from leading global manufacturers — including Holytek, Weinig, Altendorf, Homag, Balestrini, Felder, Kaeser, Grecon, Pade, Festo Tool, CNC, DET, Spectra and CNHF.'),
                        Textarea::make('infrastructure_machinery_desc_2')
                            ->label('Description Paragraph 2')
                            ->default('Optimum working conditions with modern machines ensure quality as well as craftsmanship.'),
                        
                        Grid::make(4)->schema([
                            FileUpload::make('infrastructure_machinery_img_1')
                                ->label('Machine Image 1 (Top Left)')
                                ->image()->disk('public')->directory('infrastructure'),
                            FileUpload::make('infrastructure_machinery_img_2')
                                ->label('Machine Image 2 (Top Mid)')
                                ->image()->disk('public')->directory('infrastructure'),
                            FileUpload::make('infrastructure_machinery_img_3')
                                ->label('Machine Image 3 (Top Right)')
                                ->image()->disk('public')->directory('infrastructure'),
                            FileUpload::make('infrastructure_machinery_img_4')
                                ->label('Machine Image 4 (Main Tall Image)')
                                ->image()->disk('public')->directory('infrastructure'),
                            FileUpload::make('infrastructure_machinery_img_5')
                                ->label('Machine Image 5 (Mid Center)')
                                ->image()->disk('public')->directory('infrastructure'),
                            FileUpload::make('infrastructure_machinery_img_6')
                                ->label('Machine Image 6 (Mid Right)')
                                ->image()->disk('public')->directory('infrastructure'),
                            FileUpload::make('infrastructure_machinery_img_7')
                                ->label('Machine Image 7 (Bottom Center)')
                                ->image()->disk('public')->directory('infrastructure'),
                            FileUpload::make('infrastructure_machinery_img_8')
                                ->label('Machine Image 8 (Bottom Right)')
                                ->image()->disk('public')->directory('infrastructure'),
                        ]),
                    ])->columns(1),

                Section::make('Monthly Output Section')
                    ->description('Manage text, numbers, and images for the Monthly Output section.')
                    ->schema([
                        TextInput::make('infrastructure_monthly_subtitle')
                            ->label('Subtitle / Category')
                            ->default('Monthly Output'),
                        TextInput::make('infrastructure_monthly_stat_val')
                            ->label('Stat Value (Number)')
                            ->default('20,000+'),
                        TextInput::make('infrastructure_monthly_stat_lbl')
                            ->label('Stat Label / Subheading')
                            ->default('pieces per month'),
                        Textarea::make('infrastructure_monthly_desc')
                            ->label('Description')
                            ->default('Consistent, high-volume production backed by a 900-strong workforce and integrated lines.'),
                        
                        Grid::make(3)->schema([
                            FileUpload::make('infrastructure_monthly_img_main')
                                ->label('Main Left Image (Tall)')
                                ->image()
                                ->disk('public')
                                ->directory('infrastructure'),
                            FileUpload::make('infrastructure_monthly_img_top_right')
                                ->label('Top Right Image')
                                ->image()
                                ->disk('public')
                                ->directory('infrastructure'),
                            FileUpload::make('infrastructure_monthly_img_bottom_right')
                                ->label('Bottom Right Image')
                                ->image()
                                ->disk('public')
                                ->directory('infrastructure'),
                        ]),
                    ])->columns(1),

                Section::make('Manufacturing Machinery & Production Line Section')
                    ->description('Manage individual machine cards, titles, descriptions, images, and section feature highlights.')
                    ->schema([
                        TextInput::make('infrastructure_prodline_title')
                            ->label('Section Title')
                            ->default('Manufacturing Machinery & Production Line'),
                        TextInput::make('infrastructure_prodline_subtitle')
                            ->label('Section Subtitle')
                            ->default('Equipped with state-of-the-art machinery for precision and scale.'),

                        Section::make('Machine Line Cards')->schema([
                            Grid::make(3)->schema([
                                TextInput::make('infrastructure_prodline_m1_title')->label('Machine 1 Title')->default('Panel Saw Machine'),
                                Textarea::make('infrastructure_prodline_m1_desc')->label('Machine 1 Description')->default('Used for accurate cutting of MDF, plywood, particle boards, and other sheet materials with high precision.'),
                                FileUpload::make('infrastructure_prodline_m1_img')->label('Machine 1 Image')->image()->disk('public')->directory('infrastructure'),
                            ]),
                            Grid::make(3)->schema([
                                TextInput::make('infrastructure_prodline_m2_title')->label('Machine 2 Title')->default('CNC Router Machine'),
                                Textarea::make('infrastructure_prodline_m2_desc')->label('Machine 2 Description')->default('Automated cutting, carving, grooving, and drilling operations for custom furniture manufacturing.'),
                                FileUpload::make('infrastructure_prodline_m2_img')->label('Machine 2 Image')->image()->disk('public')->directory('infrastructure'),
                            ]),
                            Grid::make(3)->schema([
                                TextInput::make('infrastructure_prodline_m3_title')->label('Machine 3 Title')->default('Edge Banding Machine'),
                                Textarea::make('infrastructure_prodline_m3_desc')->label('Machine 3 Description')->default('Applies PVC edge banding to panels for durability, aesthetics, and professional finishing.'),
                                FileUpload::make('infrastructure_prodline_m3_img')->label('Machine 3 Image')->image()->disk('public')->directory('infrastructure'),
                            ]),
                            Grid::make(3)->schema([
                                TextInput::make('infrastructure_prodline_m4_title')->label('Machine 4 Title')->default('Multi Boring / Drilling Machine'),
                                Textarea::make('infrastructure_prodline_m4_desc')->label('Machine 4 Description')->default('Used for precise drilling of hinges, fittings, connectors, and assembly components.'),
                                FileUpload::make('infrastructure_prodline_m4_img')->label('Machine 4 Image')->image()->disk('public')->directory('infrastructure'),
                            ]),
                            Grid::make(3)->schema([
                                TextInput::make('infrastructure_prodline_m5_title')->label('Machine 5 Title')->default('Thickness Planer'),
                                Textarea::make('infrastructure_prodline_m5_desc')->label('Machine 5 Description')->default('Ensures uniform wood thickness and smooth surface preparation before machining.'),
                                FileUpload::make('infrastructure_prodline_m5_img')->label('Machine 5 Image')->image()->disk('public')->directory('infrastructure'),
                            ]),
                            Grid::make(3)->schema([
                                TextInput::make('infrastructure_prodline_m6_title')->label('Machine 6 Title')->default('Spindle Moulder'),
                                Textarea::make('infrastructure_prodline_m6_desc')->label('Machine 6 Description')->default('Creates decorative profiles, mouldings, grooves, and custom edge designs.'),
                                FileUpload::make('infrastructure_prodline_m6_img')->label('Machine 6 Image')->image()->disk('public')->directory('infrastructure'),
                            ]),
                            Grid::make(3)->schema([
                                TextInput::make('infrastructure_prodline_m7_title')->label('Machine 7 Title')->default('Wide Belt Sander'),
                                Textarea::make('infrastructure_prodline_m7_desc')->label('Machine 7 Description')->default('Provides superior surface finishing and sanding for flawless furniture production.'),
                                FileUpload::make('infrastructure_prodline_m7_img')->label('Machine 7 Image')->image()->disk('public')->directory('infrastructure'),
                            ]),
                            Grid::make(3)->schema([
                                TextInput::make('infrastructure_prodline_m8_title')->label('Machine 8 Title')->default('Spray Paint Booth'),
                                Textarea::make('infrastructure_prodline_m8_desc')->label('Machine 8 Description')->default('Dedicated finishing area for PU, Melamine, Lacquer, and premium furniture coatings.'),
                                FileUpload::make('infrastructure_prodline_m8_img')->label('Machine 8 Image')->image()->disk('public')->directory('infrastructure'),
                            ]),
                        ]),

                        Section::make('Section Features List')->schema([
                            TextInput::make('infrastructure_prodline_feat_1')->label('Feature 1')->default('High Precision Manufacturing'),
                            TextInput::make('infrastructure_prodline_feat_2')->label('Feature 2')->default('Consistent Quality Standards'),
                            TextInput::make('infrastructure_prodline_feat_3')->label('Feature 3')->default('Custom Furniture Production'),
                            TextInput::make('infrastructure_prodline_feat_4')->label('Feature 4')->default('Bulk Production Capability'),
                            TextInput::make('infrastructure_prodline_feat_5')->label('Feature 5')->default('Export Quality Finishing'),
                        ])->columns(2),
                    ])->columns(1),

                Section::make('Colour Development Lab Section')
                    ->description('Manage content and highlights for the Colour Development Lab.')
                    ->schema([
                        TextInput::make('infrastructure_lab_kicker')->label('Section Tagline')->default('PRODUCTION & FINISHING CAPABILITIES'),
                        TextInput::make('infrastructure_lab_title')->label('Main Heading')->default('Colour Development Lab'),
                        Textarea::make('infrastructure_lab_desc1')->label('Primary Description')->default('Our in-house colour lab develops and tests stains, sealers, lacquers, and surface finishes to ensure accurate shade matching, consistent quality, and reliable results across every production batch.'),
                        Textarea::make('infrastructure_lab_desc2')->label('Secondary Description')->default('Equipped with state-of-the-art testing equipment, our expert finish specialists formulate custom stains and coatings tailored precisely to client specifications and international quality standards.'),

                        Grid::make(3)->schema([
                            FileUpload::make('infrastructure_lab_img_1')->label('Main Lab Image (Top)')->image()->disk('public')->directory('infrastructure'),
                            FileUpload::make('infrastructure_lab_img_2')->label('Swatches Image (Bottom Left)')->image()->disk('public')->directory('infrastructure'),
                            FileUpload::make('infrastructure_lab_img_3')->label('Testing Image (Bottom Right)')->image()->disk('public')->directory('infrastructure'),
                        ]),

                        Section::make('Highlights')->schema([
                            Grid::make(2)->schema([
                                TextInput::make('infrastructure_lab_h1_title')->label('Highlight 1 Title')->default('Custom Colour Matching'),
                                Textarea::make('infrastructure_lab_h1_desc')->label('Highlight 1 Description')->default('Finishes developed according to buyer samples and design requirements.'),
                            ]),
                            Grid::make(2)->schema([
                                TextInput::make('infrastructure_lab_h2_title')->label('Highlight 2 Title')->default('Controlled Testing'),
                                Textarea::make('infrastructure_lab_h2_desc')->label('Highlight 2 Description')->default('Stains, sealers, and coatings evaluated before production approval.'),
                            ]),
                            Grid::make(2)->schema([
                                TextInput::make('infrastructure_lab_h3_title')->label('Highlight 3 Title')->default('Batch Consistency'),
                                Textarea::make('infrastructure_lab_h3_desc')->label('Highlight 3 Description')->default('Approved standards help maintain uniform colour across repeat orders.'),
                            ]),
                        ]),

                        Grid::make(2)->schema([
                            TextInput::make('infrastructure_lab_btn_text')->label('Button Text')->default('Request Colour Samples'),
                            TextInput::make('infrastructure_lab_btn_url')->label('Button Link URL')->default('/contact'),
                        ]),
                    ])->columns(1),

                Section::make('Why Choose Our Manufacturing Facility Section')
                    ->description('Manage title and feature cards for the Why Choose section.')
                    ->schema([
                        TextInput::make('infrastructure_whychoose_subtitle')->label('Section Tagline')->default('OUR MANUFACTURING STRENGTHS'),
                        TextInput::make('infrastructure_whychoose_title')->label('Main Heading')->default('Why Choose Our Manufacturing Facility'),

                        Section::make('Feature Cards')->schema([
                            Grid::make(3)->schema([
                                TextInput::make('infrastructure_whychoose_c1_title')->label('Card 1 Title')->default('Advanced Machinery'),
                                Textarea::make('infrastructure_whychoose_c1_desc')->label('Card 1 Description')->default('Modern equipment for precision manufacturing.'),
                                TextInput::make('infrastructure_whychoose_c1_icon')->label('Card 1 Icon Class')->default('ph ph-nut'),
                            ]),
                            Grid::make(3)->schema([
                                TextInput::make('infrastructure_whychoose_c2_title')->label('Card 2 Title')->default('Skilled Workforce'),
                                Textarea::make('infrastructure_whychoose_c2_desc')->label('Card 2 Description')->default('Experienced craftsmen and production specialists.'),
                                TextInput::make('infrastructure_whychoose_c2_icon')->label('Card 2 Icon Class')->default('ph ph-users-three'),
                            ]),
                            Grid::make(3)->schema([
                                TextInput::make('infrastructure_whychoose_c3_title')->label('Card 3 Title')->default('ERP Integrated Operations'),
                                Textarea::make('infrastructure_whychoose_c3_desc')->label('Card 3 Description')->default('Complete digital control of production and inventory.'),
                                TextInput::make('infrastructure_whychoose_c3_icon')->label('Card 3 Icon Class')->default('ph ph-desktop'),
                            ]),
                            Grid::make(3)->schema([
                                TextInput::make('infrastructure_whychoose_c4_title')->label('Card 4 Title')->default('Global Export Standards'),
                                Textarea::make('infrastructure_whychoose_c4_desc')->label('Card 4 Description')->default('Furniture manufactured according to international quality requirements.'),
                                TextInput::make('infrastructure_whychoose_c4_icon')->label('Card 4 Icon Class')->default('ph ph-globe-hemisphere-west'),
                            ]),
                        ]),
                    ])->columns(1),

                Section::make('Material Storage Area Section')
                    ->description('Manage title, storage area badges, inventory image, and key benefits.')
                    ->schema([
                        TextInput::make('infrastructure_storage_title')->label('Main Heading')->default('Material Storage Area'),
                        Textarea::make('infrastructure_storage_text')->label('Section Description')->default('Climate-controlled and ERP-integrated warehousing for raw materials and finished goods.'),
                        FileUpload::make('infrastructure_storage_image')->label('Inventory Panel Image')->image()->disk('public')->directory('infrastructure'),

                        Section::make('Storage Category Badges')->schema([
                            Grid::make(2)->schema([
                                TextInput::make('infrastructure_storage_area_1_title')->label('Area 1 Title')->default('Solid Wood Storage'),
                                TextInput::make('infrastructure_storage_area_1_icon')->label('Area 1 Icon Class')->default('ph ph-tree'),
                            ]),
                            Grid::make(2)->schema([
                                TextInput::make('infrastructure_storage_area_2_title')->label('Area 2 Title')->default('MDF Storage'),
                                TextInput::make('infrastructure_storage_area_2_icon')->label('Area 2 Icon Class')->default('ph ph-squares-four'),
                            ]),
                            Grid::make(2)->schema([
                                TextInput::make('infrastructure_storage_area_3_title')->label('Area 3 Title')->default('Plywood Storage'),
                                TextInput::make('infrastructure_storage_area_3_icon')->label('Area 3 Icon Class')->default('ph ph-stack'),
                            ]),
                            Grid::make(2)->schema([
                                TextInput::make('infrastructure_storage_area_4_title')->label('Area 4 Title')->default('Hardware Store'),
                                TextInput::make('infrastructure_storage_area_4_icon')->label('Area 4 Icon Class')->default('ph ph-nut'),
                            ]),
                            Grid::make(2)->schema([
                                TextInput::make('infrastructure_storage_area_5_title')->label('Area 5 Title')->default('Finished Goods'),
                                TextInput::make('infrastructure_storage_area_5_icon')->label('Area 5 Icon Class')->default('ph ph-armchair'),
                            ]),
                        ]),

                        Section::make('Key Benefits')->schema([
                            TextInput::make('infrastructure_storage_benefits_title')->label('Benefits Heading')->default('Key Benefits'),
                            Grid::make(2)->schema([
                                TextInput::make('infrastructure_storage_b1_title')->label('Benefit 1 Title')->default('Organized Inventory'),
                                Textarea::make('infrastructure_storage_b1_desc')->label('Benefit 1 Description')->default('Systematic arrangement for easy retrieval and safe storage.'),
                            ]),
                            Grid::make(2)->schema([
                                TextInput::make('infrastructure_storage_b2_title')->label('Benefit 2 Title')->default('ERP Tracking'),
                                Textarea::make('infrastructure_storage_b2_desc')->label('Benefit 2 Description')->default('Real-time digital monitoring of all stock levels.'),
                            ]),
                            Grid::make(2)->schema([
                                TextInput::make('infrastructure_storage_b3_title')->label('Benefit 3 Title')->default('Fast Production Planning'),
                                Textarea::make('infrastructure_storage_b3_desc')->label('Benefit 3 Description')->default('Seamless supply chain management for uninterrupted workflow.'),
                            ]),
                        ]),
                    ])->columns(1),

                Section::make('Quality Control Department Section')
                    ->description('Manage title, subtitle, inspection badges, image, and QC cards.')
                    ->schema([
                        TextInput::make('infrastructure_qc_title')->label('Main Heading')->default('Quality Control Department'),
                        Textarea::make('infrastructure_qc_subtitle')->label('Section Subtitle')->default('Uncompromising standards at every stage of manufacturing.'),
                        FileUpload::make('infrastructure_qc_image')->label('QC Section Image')->image()->disk('public')->directory('infrastructure'),

                        Section::make('Quality Badges')->schema([
                            Grid::make(2)->schema([
                                TextInput::make('infrastructure_qc_badge_1')->label('Badge 1')->default('Moisture Check'),
                                TextInput::make('infrastructure_qc_badge_2')->label('Badge 2')->default('Dimension Check'),
                                TextInput::make('infrastructure_qc_badge_3')->label('Badge 3')->default('Finish Inspection'),
                                TextInput::make('infrastructure_qc_badge_4')->label('Badge 4')->default('Packaging Inspection'),
                            ]),
                        ]),

                        Section::make('Inspection Cards')->schema([
                            Grid::make(3)->schema([
                                TextInput::make('infrastructure_qc_c1_title')->label('Card 1 Title')->default('Incoming Material Inspection'),
                                Textarea::make('infrastructure_qc_c1_desc')->label('Card 1 Description')->default('Checking wood, plywood, hardware.'),
                                TextInput::make('infrastructure_qc_c1_icon')->label('Card 1 Icon Class')->default('ph ph-magnifying-glass'),
                            ]),
                            Grid::make(3)->schema([
                                TextInput::make('infrastructure_qc_c2_title')->label('Card 2 Title')->default('In-Process Inspection'),
                                Textarea::make('infrastructure_qc_c2_desc')->label('Card 2 Description')->default('Inspection during production.'),
                                TextInput::make('infrastructure_qc_c2_icon')->label('Card 2 Icon Class')->default('ph ph-wrench'),
                            ]),
                            Grid::make(3)->schema([
                                TextInput::make('infrastructure_qc_c3_title')->label('Card 3 Title')->default('Final Inspection'),
                                Textarea::make('infrastructure_qc_c3_desc')->label('Card 3 Description')->default('100% inspection before packing.'),
                                TextInput::make('infrastructure_qc_c3_icon')->label('Card 3 Icon Class')->default('ph ph-check-square-offset'),
                            ]),
                            Grid::make(3)->schema([
                                TextInput::make('infrastructure_qc_c4_title')->label('Card 4 Title')->default('Pre-Shipment Inspection'),
                                Textarea::make('infrastructure_qc_c4_desc')->label('Card 4 Description')->default('Final export quality verification.'),
                                TextInput::make('infrastructure_qc_c4_icon')->label('Card 4 Icon Class')->default('ph ph-airplane-tilt'),
                            ]),
                        ]),
                    ])->columns(1),

                Section::make('Solar Power for Sustainable Manufacturing')
                    ->description('Manage Solar Power & Sustainability section on Infrastructure page.')
                    ->schema([
                        TextInput::make('infrastructure_solar_kicker')
                            ->label('Section Kicker / Subtitle')
                            ->required(),
                        TextInput::make('infrastructure_solar_title')
                            ->label('Section Title')
                            ->required(),
                        Textarea::make('infrastructure_solar_desc')
                            ->label('Description')
                            ->rows(4)
                            ->required(),
                        Grid::make(2)->schema([
                            TextInput::make('infrastructure_solar_stat_val')
                                ->label('Stat Value (e.g. 100% or 500+ kW)'),
                            TextInput::make('infrastructure_solar_stat_lbl')
                                ->label('Stat Label'),
                        ]),
                        TagsInput::make('infrastructure_solar_features')
                            ->label('Key Features / Bullet Points'),
                        FileUpload::make('infrastructure_solar_image')
                            ->label('Section Image')
                            ->image()
                            ->disk('public')
                            ->directory('infrastructure')
                            ->maxSize(5120),
                    ]),
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        $state = $this->form->getState();

        foreach ($this->getSettingsKeys() as $key) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $state[$key] ?? null]
            );
        }

        Notification::make()
            ->title('Infrastructure settings saved successfully')
            ->success()
            ->send();
    }
}