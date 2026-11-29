<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {

        $slides = [
            [
                'eyebrow' => 'Ocean Logistics',
                'title' => 'Global Container Cargo &',
                'title_highlight' => 'Ocean Freight Direct',
                'description' => 'Direct bulk and container shipping operating through Santos and Paranaguá deepwater terminals.',
                'primary_cta_text' => 'Explore Products',
                'primary_cta_url' => '#products',
                'secondary_cta_text' => 'Request RFQ',
                'secondary_cta_url' => '#rfq-desk',
                'image' => 'img/banner-container-cargo.jpg',
                'image_webp' => 'img/banner-container-cargo.webp',
                'sort_order' => 1,
                'is_active' => true,
                'stats' => [
                    ['value' => '40ft & 20ft', 'label' => 'Container Fleet'],
                    ['value' => '100% SGS', 'label' => 'Quality Tested'],
                    ['value' => 'Santos & Paranaguá', 'label' => 'Exit Terminals'],
                ],
            ],
            [
                'eyebrow' => 'Origin Sourcing',
                'title' => 'From Brazilian Farms to',
                'title_highlight' => 'Global Tables',
                'description' => 'Direct institutional supply of Brazilian non-GMO grains, sugar, and proteins worldwide.',
                'primary_cta_text' => 'Explore Products',
                'primary_cta_url' => '#products',
                'secondary_cta_text' => 'Request RFQ',
                'secondary_cta_url' => '#rfq-desk',
                'image' => 'img/banner-shipping.jpg',
                'image_webp' => 'img/banner-shipping.webp',
                'sort_order' => 2,
                'is_active' => true,
                'stats' => [
                    ['value' => '{total_stock}+ MT', 'label' => 'Active Volume'],
                    ['value' => '100% SGS', 'label' => 'Assayed Lots'],
                    ['value' => 'CIF & FOB', 'label' => 'Incoterms 2020'],
                ],
            ],
            [
                'eyebrow' => 'Farm Cooperatives',
                'title' => 'Source Certified Grains,',
                'title_highlight' => 'Sugar & Specialty',
                'description' => 'Direct farm cooperative contracts with full origin traceability across Brazil.',
                'primary_cta_text' => 'Explore Products',
                'primary_cta_url' => '#products',
                'secondary_cta_text' => 'Request RFQ',
                'secondary_cta_url' => '#rfq-desk',
                'image' => 'img/banner-harvest.jpg',
                'image_webp' => 'img/banner-harvest.webp',
                'sort_order' => 3,
                'is_active' => true,
                'stats' => [
                    ['value' => '10 Sectors', 'label' => 'Commodity Lines'],
                    ['value' => 'FOB & CIF', 'label' => 'Global Terms'],
                    ['value' => '< 4 Hours', 'label' => 'RFQ Response'],
                ],
            ],
            [
                'eyebrow' => 'Global Distribution',
                'title' => 'Supplying Worldwide Across',
                'title_highlight' => '5 Continents',
                'description' => 'Flexible bulk packaging and cold-chain logistics dispatched to international ports.',
                'primary_cta_text' => 'Explore Products',
                'primary_cta_url' => '#products',
                'secondary_cta_text' => 'Request RFQ',
                'secondary_cta_url' => '#rfq-desk',
                'image' => 'img/banner-warehouse.jpg',
                'image_webp' => 'img/banner-warehouse.webp',
                'sort_order' => 4,
                'is_active' => true,
                'stats' => [
                    ['value' => '5 Continents', 'label' => 'Global Reach'],
                    ['value' => '25kg - Bulk', 'label' => 'Packaging Range'],
                    ['value' => '-18°C Reefer', 'label' => 'Cold Chain'],
                ],
            ],
            [
                'eyebrow' => 'Fast-Track Commodities',
                'title' => 'Top-Selling Sugar, Edible Oils &',
                'title_highlight' => 'Brazilian Long Grain Rice',
                'description' => 'High-demand export lines with verified SGS assays and priority vessel dispatch.',
                'primary_cta_text' => 'Explore Products',
                'primary_cta_url' => '#products',
                'secondary_cta_text' => 'Request RFQ',
                'secondary_cta_url' => '#rfq-desk',
                'image' => 'img/sunflower-bg.jpg',
                'image_webp' => 'img/sunflower-bg.webp',
                'sort_order' => 5,
                'is_active' => true,
                'stats' => [
                    ['value' => '6 Top Lines', 'label' => 'High Demand'],
                    ['value' => '100% SGS', 'label' => 'Quality Tested'],
                    ['value' => 'CIF & FOB', 'label' => 'Port Delivery'],
                ],
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::updateOrCreate(['image' => $slide['image']], $slide);
        }
    }
}
