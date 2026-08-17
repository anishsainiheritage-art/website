<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Setting;

Setting::updateOrCreate(['key' => 'contact_title'], ['value' => 'Request a Consultation']);
Setting::updateOrCreate(['key' => 'contact_desc'], ['value' => 'Our design consultants are ready to assist you in selecting the perfect pieces for your space.']);
Setting::updateOrCreate(['key' => 'contact_email'], ['value' => 'concierge@heritagefurniture.com']);
Setting::updateOrCreate(['key' => 'contact_phone'], ['value' => '+1 (800) 123-4567']);
Setting::updateOrCreate(['key' => 'contact_atelier'], ['value' => '123 Artisan Way, Florence, Italy']);

echo "Contact Seeded Successfully!";
