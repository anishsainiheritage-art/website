<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Setting;

$settings = [
    'factory_hero_title' => 'Factory Excellence',
    'factory_hero_subtitle' => '"Where meticulous quality meets state-of-the-art production."',
    'factory_hero_image' => null,

    'factory_qa_subtitle' => 'INFRASTRUCTURE',
    'factory_qa_title' => 'Quality Assurance Process',
    'factory_qa_desc' => 'Our commitment to excellence is reflected in our rigorous quality assurance process. We employ multi-stage inspections, from raw material sourcing to final packing, ensuring every piece meets our strict international standards.',
    'factory_qa_img' => null,

    'factory_ppc_subtitle' => 'INFRASTRUCTURE',
    'factory_ppc_title' => 'Production Planning & Control (PPC)',
    'factory_ppc_desc' => 'Our dedicated Production Planning & Control team ensures seamless operations from procurement to final delivery. By leveraging advanced data analytics and master production schedules, we optimize resources and guarantee on-time delivery without compromising our commitment to sustainability and quality.',
    'factory_ppc_img' => null,

    'factory_erp_subtitle' => 'INFRASTRUCTURE',
    'factory_erp_title' => 'ERP-Driven Factory Excellence',
    'factory_erp_desc' => 'By integrating state-of-the-art Enterprise Resource Planning (ERP) systems into our workflow, we ensure complete transparency and efficiency. Our digital dashboards allow real-time monitoring of production metrics, ensuring every piece of furniture meets our rigorous standards while minimizing waste.',
    'factory_erp_img' => null,
];

foreach ($settings as $key => $value) {
    Setting::firstOrCreate(['key' => $key], ['value' => $value]);
}

echo "Factory Excellence settings seeded successfully.\n";
