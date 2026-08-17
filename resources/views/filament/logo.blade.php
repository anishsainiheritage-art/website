@php
    $websiteLogoSetting = \App\Models\Setting::where('key', 'website_logo')->first();
    $logoUrl = ($websiteLogoSetting && $websiteLogoSetting->value) ? \Illuminate\Support\Facades\Storage::url($websiteLogoSetting->value) : asset('assets/images/heritagelogo.png');
@endphp

<div class="flex items-center">
    <img src="{{ $logoUrl }}" alt="Heritage Logo" style="height: 3rem; width: auto; object-fit: contain;">
</div>
