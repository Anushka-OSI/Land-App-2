<?php
namespace Database\Seeders;

use App\Models\Minister;
use Illuminate\Database\Seeder;

class MinisterSeeder extends Seeder
{
    public function run(): void
    {
        Minister::factory()->count(4)->create();
    }
}
