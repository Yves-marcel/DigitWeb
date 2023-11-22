<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'key' => 'sales_email',
                'value' => 'contact@paymetrust.net',
                'description' => 'Adresse email du support',
            ],
            [
                'key' => 'sales_phone',
                'value' => '+22507000000',
                'description' => 'Numéro de téléphone du support',
            ],
        ];
        foreach ($items as $item) {
            Setting::create($item);
        }
    }
}
