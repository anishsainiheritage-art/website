<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Setting;

$settings = [
    'csr_hero_title' => 'Corporate Social Responsibility',
    'csr_hero_subtitle' => 'Empowering People, Elevating Communities',
    'csr_hero_image' => null,

    'csr_intro_tag' => 'Our Responsibility',
    'csr_intro_title' => 'Commitment to People and Society',
    'csr_intro_desc' => 'At Heritage, we recognize that our success is built on the strength of our people and the communities we operate in. We are dedicated to maintaining the highest ethical standards, prioritizing employee welfare, and actively contributing to local development.',
    'csr_intro_image' => null,

    'csr_safety_tag' => 'Safety First',
    'csr_safety_title' => 'Safety Mock Drill',
    'csr_safety_desc' => 'Ensuring a safe working environment is our top priority. We regularly conduct comprehensive safety mock drills to prepare our team for any emergency, emphasizing awareness, readiness, and teamwork.',
    'csr_safety_image' => null,

    'csr_welfare_tag' => 'Social Responsibility',
    'csr_welfare_title' => 'Employee Welfare',
    'csr_welfare_items' => json_encode([
        'Scholarships to the wards of labour & staff for pursuing middle and higher education.',
        'Weekly doctor visits with free check-ups and medicines.',
        'RO purified drinking water with a total capacity of 3000 litres / hour.',
        'Performance incentives plus medical and accidental insurance for all employees.'
    ]),
    'csr_welfare_quote' => 'Heritage is a socially responsible company, committed to the welfare and safety of its workforce as well as sustainable development.',

    'csr_env_tag' => 'Workplace Environment',
    'csr_env_title' => 'Employee Safety',
    'csr_env_card1_title' => 'Health & Fire Safety',
    'csr_env_card1_items' => json_encode([
        'First-aid facilities, staffed by Red Cross-trained personnel.',
        'Fagus Grecon Spark Detection System for advanced fire safety.',
        'Fire hydrant system with over 450,000 litres capacity.',
        'Adequate fire-fighting equipment installed at all units.'
    ]),
    'csr_env_card2_title' => 'Environment & Protection',
    'csr_env_card2_items' => json_encode([
        'Dust exhaust system installed across production facilities.',
        'Personal protective equipment (PPE) distributed to all workers at no cost.',
        'Proper segregation and storage of hazardous and electronic waste.'
    ]),

    'csr_sustain_tag' => 'Eco-Friendly Practices',
    'csr_sustain_title' => 'Sustainable Development',
    'csr_sustain_items' => json_encode([
        'Rain water harvesting across the campus.',
        'Wood used in production comes exclusively from legal and sustainable sources.',
        '100% recycling of production-generated waste materials.',
        'Regular tree-plantation activity, including distribution of plants to Heritage team members.'
    ]),

    'csr_tree_tag' => 'Community Impact',
    'csr_tree_title' => 'Plantation of trees every year',
    'csr_tree_desc' => 'An annual plantation drive carried out together with the Heritage team and surrounding communities. Giving back to the land that provides us with our most essential materials.',
];

foreach ($settings as $key => $value) {
    Setting::firstOrCreate(['key' => $key], ['value' => $value]);
}

echo "CSR settings seeded successfully.\n";
