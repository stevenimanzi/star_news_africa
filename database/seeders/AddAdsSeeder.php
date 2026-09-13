<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Advertisement;

class AddAdsSeeder extends Seeder
{
    public function run(): void
    {
        $ads = [
            [
                'title' => 'MTN Rwanda - 4G Internet (Top Banner)',
                'position' => 'top-banner',
                'ad_type' => 'image',
                'image_path' => 'https://placehold.co/728x90/ffcc00/000000?text=MTN+Rwanda+-+Fast+4G+Internet',
                'link_url' => 'https://mtn.co.rw',
                'is_active' => true,
                'start_date' => now(),
            ],
            [
                'title' => 'BK - Bank of Kigali (Sidebar Top)',
                'position' => 'sidebar-top',
                'ad_type' => 'image',
                'image_path' => 'https://placehold.co/300x250/004d99/ffffff?text=Bank+of+Kigali+-+Financially+Transforming+Lives',
                'link_url' => 'https://bk.rw',
                'is_active' => true,
                'start_date' => now(),
            ],
            [
                'title' => 'RwandAir - Fly the Dream of Africa (Mid Article)',
                'position' => 'mid-article',
                'ad_type' => 'image',
                'image_path' => 'https://placehold.co/728x90/003366/ffffff?text=RwandAir+-+Fly+the+Dream+of+Africa',
                'link_url' => 'https://rwandair.com',
                'is_active' => true,
                'start_date' => now(),
            ],
            [
                'title' => 'Visit Rwanda - Tourism (Footer Banner)',
                'position' => 'footer-banner',
                'ad_type' => 'image',
                'image_path' => 'https://placehold.co/970x90/228b22/ffffff?text=Visit+Rwanda+-+Explore+the+Land+of+a+Thousand+Hills',
                'link_url' => 'https://visitrwanda.com',
                'is_active' => true,
                'start_date' => now(),
            ],
        ];

        foreach ($ads as $ad) {
            Advertisement::create($ad);
        }
    }
}
