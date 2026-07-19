<?php

namespace Database\Seeders;

use App\Models\Drink;
use Illuminate\Database\Seeder;

class DrinkSeeder extends Seeder
{
    public function run(): void
    {
        $alcohol = [
            ['name' => 'Beaufort', 'is_other' => false],
            ['name' => 'Castel', 'is_other' => false],
            ['name' => 'Heineken', 'is_other' => false],
            ['name' => 'Nkoyi', 'is_other' => false],
            ['name' => 'Nkoyi Likofi', 'is_other' => false],
            ['name' => 'Tembo', 'is_other' => false],
            ['name' => 'Autre (précisez ci-dessous)', 'is_other' => true],
        ];
        $no = [
            ['name' => 'Coca cola', 'is_other' => false],
            ['name' => 'Fanta', 'is_other' => false],
            ['name' => 'Maltina', 'is_other' => false],
            ['name' => 'Vitalo', 'is_other' => false],
            ['name' => 'Sprit', 'is_other' => false],
            ['name' => 'Energy malt', 'is_other' => false],
            ['name' => 'XXL', 'is_other' => false],
            ['name' => 'Autre (précisez ci-dessous)', 'is_other' => true],
        ];
        $o = 0;
        foreach ($alcohol as $row) {
            Drink::query()->updateOrCreate(
                ['category' => Drink::ALCOHOL, 'name' => $row['name']],
                ['is_other' => $row['is_other'], 'sort_order' => $o++]
            );
        }
        $o = 0;
        foreach ($no as $row) {
            Drink::query()->updateOrCreate(
                ['category' => Drink::NO_ALCOHOL, 'name' => $row['name']],
                ['is_other' => $row['is_other'], 'sort_order' => $o++]
            );
        }
    }
}
