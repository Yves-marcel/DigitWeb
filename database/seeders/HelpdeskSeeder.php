<?php

namespace Database\Seeders;

use App\Models\HelpdeskCategory;
use App\Models\HelpdeskQuestion;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HelpdeskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        HelpdeskCategory::create([
            'name' => 'Getting started',
            'description' => "Start with us",
            'status' => 1,
        ]);

        HelpdeskQuestion::create([
            'category_id' => HelpdeskCategory::first()->id,
            'title' => 'Lorem ipsum dolor sit ?',
            'answer' => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aliquam euismod maximus mauris sit amet sagittis. Vivamus iaculis non massa a interdum. Morbi sed metus congue, faucibus nisl id, porttitor augue. Phasellus in porttitor urna. Donec et massa ac mauris ullamcorper dapibus. Donec blandit imperdiet massa quis congue. Ut eu nunc cursus, fermentum ex eget, pulvinar lorem. Etiam urna dui, convallis suscipit tempor vitae, imperdiet eget dolor. Morbi nec malesuada quam. Nullam porttitor pulvinar est sit amet molestie. In congue nibh orci, sit amet consectetur est malesuada eget. Proin elementum malesuada magna vel blandit. Praesent consectetur est id odio gravida pharetra. Suspendisse tempor leo vel nulla bibendum, ut hendrerit libero luctus. Suspendisse potenti. Nullam non commodo neque.",
            'status' => 1,
        ]);
    }
}
