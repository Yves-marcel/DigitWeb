<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'name' => 'John Doe',
                'avatar' => url('img/team/testimonial-2-avater-1.png'),
                'position' => 'CEO & Developer',
                'content' => 'Nulla deserunt ullamco culpa qui elit cupidatat est. Voluptate amet deserunt voluptate id ipsum sit cupidatat consectetur nostrud sit sunt. Nostrud enim reprehenderit culpa ex laboris. Deserunt qui labore veniam ad duis magna et elit cupidatat non qui irure id Lorem.',
                'status' => true
            ],
            [
                'name' => 'Assi Doe',
                'avatar' => url('img/team/testimonial-2-avater-1.png'),
                'position' => 'CEO & Developer',
                'content' => 'Nulla deserunt ullamco culpa qui elit cupidatat est. Voluptate amet deserunt voluptate id ipsum sit cupidatat consectetur nostrud sit sunt. Nostrud enim reprehenderit culpa ex laboris. Deserunt qui labore veniam ad duis magna et elit cupidatat non qui irure id Lorem.',
                'status' => true
            ],
            [
                'name' => 'Toe Doe',
                'avatar' => url('img/team/testimonial-2-avater-1.png'),
                'position' => 'CEO & Developer',
                'content' => 'Nulla deserunt ullamco culpa qui elit cupidatat est. Voluptate amet deserunt voluptate id ipsum sit cupidatat consectetur nostrud sit sunt. Nostrud enim reprehenderit culpa ex laboris. Deserunt qui labore veniam ad duis magna et elit cupidatat non qui irure id Lorem.',
                'status' => true
            ],
            [
                'name' => 'Yan Doe',
                'avatar' => url('img/team/testimonial-2-avater-1.png'),
                'position' => 'CEO & Developer',
                'content' => 'Nulla deserunt ullamco culpa qui elit cupidatat est. Voluptate amet deserunt voluptate id ipsum sit cupidatat consectetur nostrud sit sunt. Nostrud enim reprehenderit culpa ex laboris. Deserunt qui labore veniam ad duis magna et elit cupidatat non qui irure id Lorem.',
                'status' => true
            ],
        ];
        foreach ($items as $item) {
            Testimonial::create($item);
        }
    }
}
