<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Sector;
use App\Models\StudyCase;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudyCaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i=0; $i < 10; $i++) {
            $items = [
                [
                    'product_id' => Product::inRandomOrder()->first()->id,
                    'sector_id' => Sector::inRandomOrder()->first()->id,
                    'name' => 'Simplifier la facturation de son service de diffusion de musique par abonnement',
                    'cover' => url('images/discover.png'),
                    'content' => "<div class='portfolio-details-challenge mb-50'>
                    <div class='row'>
                       <div class='col-lg-3 col-md-3'>
                          <div class='challenge-title'>
                             Le challenge
                          </div>
                       </div>
                       <div class='col-lg-9 col-md-9'>
                          <div class='portfolio-details-challenge-text pl-50 mb-35'>
                             <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit lobortis arcu enim urna adipiscing praesent  If you see whence all this born error is the pleasure of those who accuse and those who praise pain.</p>
                             <ul class='list'>
                                <li>
                                  Aute cillum sunt nulla nostrud ut ex consequat excepteur et dolore reprehenderit pariatur exercitation dolore. Duis id non laboris tempor enim excepteur adipisicing. Ea nostrud anim officia aliquip sit.
                                </li>
                                <li>
                                  Aute cillum sunt nulla nostrud ut ex consequat excepteur et dolore reprehenderit pariatur exercitation dolore. Duis id non laboris tempor enim excepteur adipisicing. Ea nostrud anim officia aliquip sit.
                                </li>
                                <li>
                                  Commodo sunt nisi eiusmod cupidatat nostrud eiusmod et ipsum nulla eu. Tempor ad enim pariatur nisi qui mollit. Eiusmod non aute Lorem cillum amet enim.
                              </li>
                             </ul>
                          </div>
                       </div>
                    </div>
                    <p>Sunt ad enim labore consectetur. Consectetur cupidatat culpa qui irure do. Labore amet aliquip eu ullamco incididunt cillum elit eu. Occaecat amet Lorem nisi pariatur irure in reprehenderit sint ut velit sunt mollit tempor. Nulla cillum cupidatat pariatur qui ex do. Mollit laboris sint duis aliquip minim proident magna.</p>
                 </div>",
                    'status' => 'published'
                ],
            ];
            foreach ($items as $item) {
                StudyCase::create($item);
            }
        }
    }
}
