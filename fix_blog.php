<?php
$file = __DIR__ . '/resources/views/blog-details.blade.php';
$content = file_get_contents($file);

// Find the start of <!-- Header -->
$pos = strpos($content, '<!-- Header -->');
$headerOnwards = substr($content, $pos);

$newHead = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->meta_title ?? $post->title }} | Heritage Furniture Blog</title>
    <meta name="description" content="{{ $post->meta_description ?? $post->excerpt }}">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="article">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $post->meta_title ?? $post->title }}">
    <meta property="og:description" content="{{ $post->meta_description ?? $post->excerpt }}">
    <meta property="og:image" content="{{ $post->featured_image ? Storage::url($post->featured_image) : asset(\'assets/images/heritagelogo.png\') }}">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="{{ $post->meta_title ?? $post->title }}">
    <meta property="twitter:description" content="{{ $post->meta_description ?? $post->excerpt }}">
    <meta property="twitter:image" content="{{ $post->featured_image ? Storage::url($post->featured_image) : asset(\'assets/images/heritagelogo.png\') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">
    
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset(\'css/style.css\') }}">
    <link rel="stylesheet" href="{{ asset(\'css/responsive.css\') }}">

    <!-- JSON-LD Breadcrumb Schema -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "BreadcrumbList",
      "itemListElement": [{
        "@type": "ListItem",
        "position": 1,
        "name": "Home",
        "item": "{{ url(\'/\') }}"
      },{
        "@type": "ListItem",
        "position": 2,
        "name": "Blog",
        "item": "{{ url(\'/\') }}#journal"
      },{
        "@type": "ListItem",
        "position": 3,
        "name": "{{ $post->title }}"
      }]
    }
    </script>

    <!-- JSON-LD Article Schema -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "BlogPosting",
      "mainEntityOfPage": {
        "@type": "WebPage",
        "@id": "{{ url()->current() }}"
      },
      "headline": "{{ $post->title }}",
      "description": "{{ $post->meta_description ?? $post->excerpt }}",
      "image": "{{ $post->featured_image ? Storage::url($post->featured_image) : asset(\'assets/images/heritagelogo.png\') }}",  
      "author": {
        "@type": "Person",
        "name": "Heritage Author",
        "url": "{{ url(\'/\') }}"
      },  
      "publisher": {
        "@type": "Organization",
        "name": "Heritage Furniture",
        "logo": {
          "@type": "ImageObject",
          "url": "{{ \App\Models\Setting::where(\'key\', \'website_logo\')->first()?->value ? Storage::url(\App\Models\Setting::where(\'key\', \'website_logo\')->first()->value) : asset(\'assets/images/heritagelogo.png\') }}"
        }
      },
      "datePublished": "{{ $post->published_at ? $post->published_at->toIso8601String() : $post->created_at->toIso8601String() }}",
      "dateModified": "{{ $post->updated_at->toIso8601String() }}"
    }
    </script>
</head>
<body>
    <!-- Reading Progress Bar -->
    <div id="reading-progress"></div>

    ';

file_put_contents($file, $newHead . $headerOnwards);
echo "Fixed!";
