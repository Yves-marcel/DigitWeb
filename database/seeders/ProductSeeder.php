<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'slug' => 'payin',
                'name' => 'Encaissement en ligne',
                'description' => 'Do ut ex laboris aliqua aliqua ut eu.',
                'logo' => url('images/products/payment.svg')
            ],
            [
                'slug' => 'qr',
                'name' => 'QR Collecte',
                'description' => 'Do ut ex laboris aliqua aliqua ut eu.',
                'logo' => url('images/products/qr.svg')
            ],
            [
                'slug' => 'payout',
                'name' => 'Règlement en ligne',
                'description' => 'Do ut ex laboris aliqua aliqua ut eu.',
                'logo' => url('images/products/payout.svg')
            ],
            [
                'slug' => 'api',
                'name' => 'API Direct',
                'description' => 'Do ut ex laboris aliqua aliqua ut eu.',
                'logo' => url('images/products/api.svg')
            ],
            [
                'slug' => 'service',
                'name' => 'Service Manager',
                'description' => 'Do ut ex laboris aliqua aliqua ut eu.',
                'logo' => url('images/products/service.svg')
            ]
        ];
        foreach ($items as $item) {
            Product::create($item);
        }
    }
}
