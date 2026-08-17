<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Setting;

$settings = [
    // CAREERS PAGE
    'careers_hero_title' => 'Careers at Heritage',
    'careers_hero_subtitle' => 'Join our legacy of craftsmanship, passion, and luxury design excellence.',
    'careers_hero_image' => null,
    'careers_intro_title' => 'Why Build Your Career With Us?',
    'careers_intro_text' => 'At Heritage Furniture, we believe that true luxury is crafted by hand and refined by passion. From master woodworkers to international supply chain strategists, our team of dedicated professionals continues a 130-year legacy of luxury furniture manufacturing.',
    'careers_jobs' => json_encode([
        [
            'title' => 'Master Artisan Woodworker',
            'department' => 'Craftsmanship & Workshop',
            'location' => 'Florence Atelier, Italy',
            'type' => 'Full-Time',
            'description' => 'We are seeking an experienced Woodworking Artisan skilled in traditional hand-carving, mortise-and-tenon joinery, and solid wood assembly.'
        ],
        [
            'title' => 'Senior Interior Furniture Designer',
            'department' => 'Design & Innovation',
            'location' => 'Florence / Remote',
            'type' => 'Full-Time',
            'description' => 'Lead creative furniture collection design from initial sketch concepts to 3D CAD modeling and manufacturing prototypes.'
        ],
        [
            'title' => 'Quality Control & Timber Specialist',
            'department' => 'Quality Assurance',
            'location' => 'Factory Production Hub',
            'type' => 'Full-Time',
            'description' => 'Inspect raw timber moisture content, kiln drying standards, structural integrity, and hand-finished surfaces prior to international white-glove dispatch.'
        ],
        [
            'title' => 'Global Logistics & Supply Chain Manager',
            'department' => 'Logistics & Distribution',
            'location' => 'Florence Hub',
            'type' => 'Full-Time',
            'description' => 'Manage white-glove export logistics, customs compliance, and container dispatch for international retail and hospitality partners across 20+ countries.'
        ]
    ]),

    // PRIVACY POLICY PAGE
    'privacy_title' => 'Privacy Policy',
    'privacy_last_updated' => 'Last Updated: October 2026',
    'privacy_hero_image' => null,
    'privacy_content' => '<h2>1. Information We Collect</h2>
<p>At Heritage Furniture, we are committed to protecting your privacy and ensuring the security of your personal information. We collect information voluntarily provided when you submit an enquiry, request a bespoke catalog, or order custom furniture, including your name, email, phone number, design specifications, and shipping location.</p>

<h2>2. How We Use Your Information</h2>
<p>The information gathered is utilized strictly to communicate with you regarding custom furniture orders, schedule white-glove deliveries, provide technical documentation, and deliver optional design inspiration updates.</p>

<h2>3. Data Protection and Security</h2>
<p>We implement advanced encryption protocols and secure server infrastructure to safeguard your personal data against unauthorized access, modification, or disclosure.</p>

<h2>4. Information Sharing & Third Parties</h2>
<p>Heritage Furniture does not sell, trade, or rent personal information to third parties. Data is shared exclusively with verified logistics partners and secure payment gateways necessary to fulfill your order.</p>

<h2>5. Your Rights & Contacts</h2>
<p>You reserve the right to access, update, or request complete removal of your stored contact data at any time by reaching out to our privacy officer at <strong>privacy@heritagefurniture.com</strong>.</p>',

    // TERMS & CONDITIONS PAGE
    'terms_title' => 'Terms & Conditions',
    'terms_last_updated' => 'Last Updated: October 2026',
    'terms_hero_image' => null,
    'terms_content' => '<h2>1. Acceptance of Terms</h2>
<p>By accessing the Heritage Furniture website or requesting custom furniture manufacturing services, you agree to comply with and be bound by these terms and conditions.</p>

<h2>2. Bespoke Orders & Production Timelines</h2>
<p>All custom furniture pieces are built to order in our specialized atelier. Lead times vary depending on timber seasoning, hand-carving complexity, and finishing requirements. Production estimates are provided upon order confirmation.</p>

<h2>3. Material Authenticity & Handcrafted Characteristics</h2>
<p>Natural wood displays unique grain patterns, knots, and color variations. These intrinsic timber traits reflect authentic craftsmanship and are considered marks of genuine luxury quality rather than defects.</p>

<h2>4. Pricing & International Payments</h2>
<p>Prices are quoted in official commercial invoices. Full payment or agreed deposit terms must be settled prior to timber kiln-drying and factory production dispatch.</p>

<h2>5. Governing Law</h2>
<p>These terms and conditions are governed by and construed in accordance with international commercial trade laws and local judicial jurisdiction.</p>',

    // SHIPPING & RETURNS PAGE
    'shipping_title' => 'Shipping & Returns',
    'shipping_subtitle' => 'White-Glove Global Logistics & Quality Guarantee',
    'shipping_hero_image' => null,
    'shipping_content' => '<h2>1. Global White-Glove Shipping</h2>
<p>We ship luxury handcrafted furniture worldwide to over 20 countries. Our Global Logistics Hub coordinates white-glove transport, ensuring climate-controlled, protective wooden crating and home placement by specialist handlers.</p>

<h2>2. Transit & Delivery Timelines</h2>
<p>Standard ocean freight and air freight lead times depend on your destination country. Typical international transit ranges from 3 to 6 weeks following factory dispatch.</p>

<h2>3. Transit Damage Inspection & Guarantee</h2>
<p>Every shipment is fully insured. Upon arrival, please inspect the external packaging with the delivery team. In the rare event of transit damage, report the issue within 48 hours for immediate repair or replacement arrangements.</p>

<h2>4. Custom Order Returns Policy</h2>
<p>Because our furniture is custom-made to customer specifications, handcrafted orders are non-refundable once production commences. Defective components or transit claims are covered under our comprehensive lifetime warranty.</p>',

    // FAQ PAGE
    'faq_title' => 'Frequently Asked Questions',
    'faq_subtitle' => 'Find answers to common questions about Heritage Furniture orders, bespoke manufacturing, global shipping, and wood care.',
    'faq_hero_image' => null,
    'faq_items' => json_encode([
        [
            'category' => 'Bespoke Orders',
            'question' => 'What custom furniture does Heritage manufacture?',
            'answer' => 'Heritage manufactures custom handcrafted luxury furniture for residential, hospitality, and commercial projects, including living room sets, dining tables, bedroom suites, and architectural wood installations.'
        ],
        [
            'category' => 'Materials & Timber',
            'question' => 'What wood species do you work with?',
            'answer' => 'We specialize in sustainably harvested Teak, rich dark Walnut, Mahogany, and Sheesham wood. All timber is legally sourced and kiln-dried in-house to 8-12% moisture content.'
        ],
        [
            'category' => 'Shipping & Global Export',
            'question' => 'Which countries do you export to?',
            'answer' => 'We ship globally to over 20 countries across North America, Europe, the Middle East, and Asia with full white-glove delivery service.'
        ],
        [
            'category' => 'Manufacturing & OEM',
            'question' => 'Do you offer commercial OEM manufacturing for architects and hotel projects?',
            'answer' => 'Yes, we partner with leading interior design firms, hotel groups, and architects for large-scale custom OEM production backed by our ERP production control system.'
        ]
    ])
];

foreach ($settings as $key => $val) {
    Setting::updateOrCreate(['key' => $key], ['value' => $val]);
}

echo "Company pages settings seeded successfully!\n";
