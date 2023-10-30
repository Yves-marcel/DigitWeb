<?php

namespace Database\Seeders;

use App\Models\Sector;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SectorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            ['name' => 'Sercices publics'],
            ['name' => 'E-Commerce'],
            ['name' => 'Bookmaker'],
        ];
        foreach ($items as $item) {
            Sector::create($item);
        }
    }
}
