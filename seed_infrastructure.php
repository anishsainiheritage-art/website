<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Setting;

$data = [
    // Hero Section
    'infrastructure_hero_title' => 'Our Infrastructure',
    'infrastructure_hero_subtitle' => 'Where traditional artisanship meets state-of-the-art manufacturing and digital innovation.',

    // Production Facilities Section
    'infrastructure_production_subtitle' => 'Production Facilities',
    'infrastructure_production_title' => 'Vertically integrated, end to end',
    'infrastructure_production_desc' => 'A company with end-to-end in-house facilities — Seasoning, White Goods Production, and Finishing / Packing / Shipping Units.',
    'infrastructure_stat_1_val' => '6,00,000+',
    'infrastructure_stat_1_lbl' => 'Sq. ft. spread',
    'infrastructure_stat_2_val' => '900+',
    'infrastructure_stat_2_lbl' => 'Directly employed workers',
    'infrastructure_stat_3_val' => '20,000+',
    'infrastructure_stat_3_lbl' => 'Pieces produced / month',
    'infrastructure_stat_4_val' => '60,000+',
    'infrastructure_stat_4_lbl' => 'Cubic ft. wood / month',
    'infrastructure_stat_5_val' => '1,000+',
    'infrastructure_stat_5_lbl' => 'Containers / annum worldwide',

    // Seasoning Facility Section
    'infrastructure_seasoning_subtitle' => 'Production Facilities',
    'infrastructure_seasoning_title' => 'World-Class Seasoning Facility',
    'infrastructure_seasoning_point_1' => 'Italian Drying technology provided by pioneers in this field since more than 25 years.',
    'infrastructure_seasoning_point_2' => '15 wood drying kilns with a total capacity to process around 1800 cubic meters of wood per month.',
    'infrastructure_seasoning_point_3' => 'Digitally monitored on-site and remotely to ensure precise control of the drying process.',

    // Timber Processing & Seasoning Timeline Section
    'infrastructure_timeline_subtitle' => 'Production Facilities',
    'infrastructure_timeline_title' => 'Processing Freshly Sawn Timber',
    'infrastructure_timeline_start_title' => "Freshly Sawn\nTimber",
    'infrastructure_timeline_start_desc' => 'Carefully sourced from all parts of India',
    'infrastructure_timeline_step1_title' => 'Unloading',
    'infrastructure_timeline_step1_desc' => 'The freshly sawn timber is carefully unloaded, with each plank being inspected for defects. The planks are sorted by thickness and directly stacked onto pallets.',
    'infrastructure_timeline_step2_title' => 'Chemical Treatment',
    'infrastructure_timeline_step2_desc' => 'The pallets are then moved into the chemical treatment chamber. Here we use vacuum pressure impregnation to eliminate bugs and fungal growth in the timber.',
    'infrastructure_timeline_step3_title' => 'Air Drying',
    'infrastructure_timeline_step3_desc' => 'The chemically treated wood is then sorted by length and stacked onto pallets with crossers. We then allow the stacks to release excess moisture and they are closely monitored to plan kiln loading.',
    'infrastructure_timeline_step4_title' => 'Seasoning',
    'infrastructure_timeline_step4_desc' => 'When the stacks reach a viable moisture level they are loaded into the kilns. Drying programs are carefully tuned to avoid seasoning defects. Upon unloading, a detailed QC report is made for each cycle.',
    'infrastructure_timeline_end_title' => "Seasoned\nTimber",
    'infrastructure_timeline_end_desc' => 'Dispatched to our production units',

    // World-Class Machinery Section
    'infrastructure_machinery_subtitle' => 'Production Facilities',
    'infrastructure_machinery_title' => 'World-class machinery',
    'infrastructure_machinery_desc_1' => 'Production machines from leading global manufacturers — including Holytek, Weinig, Altendorf, Homag, Balestrini, Felder, Kaeser, Grecon, Pade, Festo Tool, CNC, DET, Spectra and CNHF.',
    'infrastructure_machinery_desc_2' => 'Optimum working conditions with modern machines ensure quality as well as craftsmanship.',

    // Monthly Output Section
    'infrastructure_monthly_subtitle' => 'Monthly Output',
    'infrastructure_monthly_stat_val' => '20,000+',
    'infrastructure_monthly_stat_lbl' => 'pieces per month',
    'infrastructure_monthly_desc' => 'Consistent, high-volume production backed by a 900-strong workforce and integrated lines.',

    // Manufacturing Machinery & Production Line Section
    'infrastructure_prodline_title' => 'Manufacturing Machinery & Production Line',
    'infrastructure_prodline_subtitle' => 'Equipped with state-of-the-art machinery for precision and scale.',

    'infrastructure_prodline_m1_title' => 'Panel Saw Machine',
    'infrastructure_prodline_m1_desc' => 'Used for accurate cutting of MDF, plywood, particle boards, and other sheet materials with high precision.',

    'infrastructure_prodline_m2_title' => 'CNC Router Machine',
    'infrastructure_prodline_m2_desc' => 'Automated cutting, carving, grooving, and drilling operations for custom furniture manufacturing.',

    'infrastructure_prodline_m3_title' => 'Edge Banding Machine',
    'infrastructure_prodline_m3_desc' => 'Applies PVC edge banding to panels for durability, aesthetics, and professional finishing.',

    'infrastructure_prodline_m4_title' => 'Multi Boring / Drilling Machine',
    'infrastructure_prodline_m4_desc' => 'Used for precise drilling of hinges, fittings, connectors, and assembly components.',

    'infrastructure_prodline_m5_title' => 'Thickness Planer',
    'infrastructure_prodline_m5_desc' => 'Ensures uniform wood thickness and smooth surface preparation before machining.',

    'infrastructure_prodline_m6_title' => 'Spindle Moulder',
    'infrastructure_prodline_m6_desc' => 'Creates decorative profiles, mouldings, grooves, and custom edge designs.',

    'infrastructure_prodline_m7_title' => 'Wide Belt Sander',
    'infrastructure_prodline_m7_desc' => 'Provides superior surface finishing and sanding for flawless furniture production.',

    'infrastructure_prodline_m8_title' => 'Spray Paint Booth',
    'infrastructure_prodline_m8_desc' => 'Dedicated finishing area for PU, Melamine, Lacquer, and premium furniture coatings.',

    'infrastructure_prodline_feat_1' => 'High Precision Manufacturing',
    'infrastructure_prodline_feat_2' => 'Consistent Quality Standards',
    'infrastructure_prodline_feat_3' => 'Custom Furniture Production',
    'infrastructure_prodline_feat_4' => 'Bulk Production Capability',
    'infrastructure_prodline_feat_5' => 'Export Quality Finishing',

    // Colour Development Lab Section
    'infrastructure_lab_kicker' => 'PRODUCTION & FINISHING CAPABILITIES',
    'infrastructure_lab_title' => 'Colour Development Lab',
    'infrastructure_lab_desc1' => 'Our in-house colour lab develops and tests stains, sealers, lacquers, and surface finishes to ensure accurate shade matching, consistent quality, and reliable results across every production batch.',
    'infrastructure_lab_desc2' => 'Equipped with state-of-the-art testing equipment, our expert finish specialists formulate custom stains and coatings tailored precisely to client specifications and international quality standards.',
    'infrastructure_lab_img_1' => 'infrastructure/01KZ3F56B79PBWGHFRKRRK8VX9.png',
    'infrastructure_lab_img_2' => 'infrastructure/01KZ3F56BH2A3G4XZD90QEMSFT.png',
    'infrastructure_lab_img_3' => 'infrastructure/01KZ3F5CZH0H6JFBT4X7WF2SC0.png',
    'infrastructure_lab_h1_title' => 'Custom Colour Matching',
    'infrastructure_lab_h1_desc' => 'Finishes developed according to buyer samples and design requirements.',
    'infrastructure_lab_h2_title' => 'Controlled Testing',
    'infrastructure_lab_h2_desc' => 'Stains, sealers, and coatings evaluated before production approval.',
    'infrastructure_lab_h3_title' => 'Batch Consistency',
    'infrastructure_lab_h3_desc' => 'Approved standards help maintain uniform colour across repeat orders.',
    'infrastructure_lab_btn_text' => 'Request Colour Samples',
    'infrastructure_lab_btn_url' => '/contact',

    // Why Choose Our Manufacturing Facility Section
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

    // Material Storage Area Section
    'infrastructure_storage_title' => 'Material Storage Area',
    'infrastructure_storage_text' => 'Climate-controlled and ERP-integrated warehousing for raw materials and finished goods.',
    'infrastructure_storage_image' => null,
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

    // Quality Control Department Section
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
    'infrastructure_solar_features' => json_encode([
        'High-efficiency rooftop solar PV installations powering daily factory operations.',
        'Reduced carbon footprint and net-zero clean energy initiative.',
        'Energy-efficient power distribution for kiln drying & machinery.',
        'Continuous monitoring of solar power generation and grid offset.'
    ]),
    'infrastructure_solar_image' => null,
];

foreach ($data as $key => $val) {
    Setting::firstOrCreate(
        ['key' => $key],
        ['value' => $val]
    );
}

echo "Infrastructure & Seasoning Facility data seeded successfully!\n";
