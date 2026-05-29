<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\About;
use App\Models\Banner;
use App\Models\Counter;
use App\Models\Feature;
use App\Models\Title;

// Insert sample data for About
About::updateOrCreate(
    ['id' => 1],
    [
        'title' => 'About Company',
        'subtitle' => 'A New Startup in Injection-Molded Food Containers',
        'description' => '<p>We deliver reliable solutions that meet the evolving needs of our customers.</p>',
        'owner_name' => 'John Doe',
        'owner_designation' => 'CEO',
        'signature' => 'signature.png',
        'signature_alt_tag' => 'Signature',
        'image' => 'about.png',
        'alt_tag' => 'About',
        'image1' => 'about1.png',
        'alt_tag1' => 'About Alt'
    ]
);

// Insert sample data for Banners
Banner::updateOrCreate(
    ['id' => 1],
    [
        'title' => 'Welcome to Novo Pack',
        'description' => '<p>Explore our premium packaging solutions</p>',
        'banner_image' => 'banner.png'
    ]
);

// Insert sample data for Counter
Counter::updateOrCreate(
    ['id' => 1],
    [
        'title' => 'Happy Clients',
        'number' => '500+',
        'image' => 'counter.png',
        'alt_tag' => 'Counter'
    ]
);

// Insert sample data for Feature
Feature::updateOrCreate(
    ['id' => 1],
    [
        'title' => 'Premium Quality',
        'image' => 'feature.png',
        'desc' => 'We deliver the highest quality packaging solutions'
    ]
);

// Insert sample data for Titles
Title::updateOrCreate(['id' => 1], ['title' => 'Main Title', 'sub_title' => 'Main Subtitle']);
Title::updateOrCreate(['id' => 2], ['title' => 'Secondary Title', 'sub_title' => 'Secondary Subtitle']);
Title::updateOrCreate(['id' => 3], ['title' => 'Products Title', 'sub_title' => 'Our Products']);
Title::updateOrCreate(['id' => 4], ['title' => 'Services Title', 'sub_title' => 'Our Services']);
Title::updateOrCreate(['id' => 5], ['title' => 'Blog Title', 'sub_title' => 'Latest News']);
Title::updateOrCreate(['id' => 6], ['title' => 'Contact Title', 'sub_title' => 'Get in Touch']);

echo "Sample data inserted successfully!\n";
