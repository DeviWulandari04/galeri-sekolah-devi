<?php

namespace Database\Seeders;

use App\Models\SchoolLocation;
use Illuminate\Database\Seeder;

class SchoolLocationSeeder extends Seeder
{
    public function run(): void
    {
        SchoolLocation::firstOrCreate(
            ['name' => SchoolLocation::defaults()['name']],
            SchoolLocation::defaults()
        );
    }
}
