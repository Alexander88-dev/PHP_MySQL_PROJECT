<?php

namespace Database\Seeders;

use App\Models\Purchase;
use Illuminate\Database\Seeder;

//Я понял что не так назвал сидел, 
//менять не буду иначе будут ошибки
class seeder1 extends Seeder
{
    public function run(): void
    {
        Purchase::query()->create([
            "name" => 'Добрый Коля',
            "category" => 'Напитки',
            "status" => 'planned',
            "notes" => 'Пересахарен, газированый',
        ]);
        Purchase::query()->create([
            "name" => 'Лейс с луком',
            "category" => 'Снеки',
            "status" => 'purchased',
            "notes" => 'Хрустящие',
        ]);
        Purchase::query()->create([
            "name" => 'Кофе',
            "category" => 'Напитки',
            "status" => 'planned',
            "notes" => 'Растворимый',
        ]);
    }
}
