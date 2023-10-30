<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'name' => 'Lonaci',
                'logo' => url('images/partners/lonaci.jpeg'),
                'website' => '#',
                'status' => true,
            ],
            [
                'name' => '1xBet',
                'logo' => url('images/partners/1xbet.png'),
                'website' => '#',
                'status' => true,
            ],
            [
                'name' => 'PremierBet',
                'logo' => url('images/partners/premierbet.png'),
                'website' => '#',
                'status' => true,
            ],
            [
                'name' => 'Editec',
                'logo' => url('images/partners/editec.png'),
                'website' => '#',
                'status' => true,
            ]
        ];
        foreach ($items as $item) {
            Client::create($item);
        }
    }
}
