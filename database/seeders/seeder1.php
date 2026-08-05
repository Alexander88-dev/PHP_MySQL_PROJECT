<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class seeder1 extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Seeder::query()->create([
            "title" => '',
            "description" => '',
            "status" => Seeder::STATUS_COMPLETED,
            "deadline" => now()->addDays(0),
        ]);
    }
}
