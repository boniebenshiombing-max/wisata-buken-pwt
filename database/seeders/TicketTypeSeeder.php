<?php

namespace Database\Seeders;

use App\Models\TicketType;
use Illuminate\Database\Seeder;

class TicketTypeSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Normal',  'price' => 20000, 'description' => 'Tiket normal kolam renang',  'is_active' => true],
            ['name' => 'Promo 1', 'price' => 15000, 'description' => 'Tiket promo 1 kolam renang', 'is_active' => true],
            ['name' => 'Promo 2', 'price' => 10000, 'description' => 'Tiket promo 2 kolam renang', 'is_active' => true],
            ['name' => 'Promo 3', 'price' => 5000,  'description' => 'Tiket promo 3 kolam renang', 'is_active' => true],
        ];

        foreach ($items as $item) {
            TicketType::updateOrCreate(
                ['name' => $item['name']],
                $item
            );
        }
    }
}