<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\District;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create a Default Admin User
        User::firstOrCreate(
            ['email' => 'editor@cgnewsexpress.com'],
            [
                'name' => 'संपादक सीजी न्यूज़',
                'password' => bcrypt('password123'),
            ]
        );

        // 2. Seed News Categories (Private Media style)
        $categories = [
            [
                'name' => 'छत्तीसगढ़',
                'slug' => 'chhattisgarh',
                'color' => '#F59E0B'
            ],
            [
                'name' => 'राजनीति',
                'slug' => 'politics',
                'color' => '#E1261C'
            ],
            [
                'name' => 'राज्य',
                'slug' => 'state',
                'color' => '#E29B12'
            ],
            [
                'name' => 'खेल',
                'slug' => 'sports',
                'color' => '#2563EB'
            ],
            [
                'name' => 'मनोरंजन',
                'slug' => 'entertainment',
                'color' => '#EC4899'
            ],
            [
                'name' => 'व्यापार',
                'slug' => 'business',
                'color' => '#10B981'
            ],
            [
                'name' => 'टेक',
                'slug' => 'tech',
                'color' => '#8B5CF6'
            ],
            [
                'name' => 'देश',
                'slug' => 'national',
                'color' => '#3B82F6'
            ],
            [
                'name' => 'दुनिया',
                'slug' => 'world',
                'color' => '#10B981'
            ],
        ];

        $categoryModels = [];
        foreach ($categories as $cat) {
            $categoryModels[$cat['slug']] = Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        // 3. Seed Districts
        $districts = [
            ['name' => 'रायपुर', 'slug' => 'raipur'],
            ['name' => 'बिलासपुर', 'slug' => 'bilaspur'],
            ['name' => 'बस्तर', 'slug' => 'bastar'],
            ['name' => 'दुर्ग', 'slug' => 'durg'],
            ['name' => 'सरगुजा', 'slug' => 'surguja'],
            ['name' => 'राजनांदगांव', 'slug' => 'rajnandgaon'],
            ['name' => 'रायगढ़', 'slug' => 'raigarh'],
        ];

        $districtModels = [];
        foreach ($districts as $dist) {
            $districtModels[$dist['slug']] = District::firstOrCreate(['slug' => $dist['slug']], $dist);
        }

        // 4. Seed Tags
        $tags = [
            ['name' => 'कृषि', 'slug' => 'agriculture'],
            ['name' => 'महिला सशक्तिकरण', 'slug' => 'women-empowerment'],
            ['name' => 'स्वास्थ्य', 'slug' => 'health'],
            ['name' => 'शिक्षा', 'slug' => 'education'],
            ['name' => 'रोजगार', 'slug' => 'employment'],
            ['name' => 'विकास कार्य', 'slug' => 'development'],
            ['name' => 'पर्यटन', 'slug' => 'tourism'],
            ['name' => 'संस्कृति', 'slug' => 'culture'],
        ];

        $tagModels = [];
        foreach ($tags as $tag) {
            $tagModels[$tag['slug']] = Tag::firstOrCreate(['slug' => $tag['slug']], $tag);
        }
    }
}
