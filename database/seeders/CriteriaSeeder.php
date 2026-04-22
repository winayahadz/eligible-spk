<?php

namespace Database\Seeders;

use App\Models\Criteria;
use Illuminate\Database\Seeder;

class CriteriaSeeder extends Seeder
{
    public function run(): void
    {
        $criterias = [
            ['name' => 'Semester 1', 'weight' => 0.20, 'type' => 'benefit'],
            ['name' => 'Semester 2', 'weight' => 0.20, 'type' => 'benefit'],
            ['name' => 'Semester 3', 'weight' => 0.20, 'type' => 'benefit'],
            ['name' => 'Semester 4', 'weight' => 0.20, 'type' => 'benefit'],
            ['name' => 'Semester 5', 'weight' => 0.20, 'type' => 'benefit'],
        ];

        foreach ($criterias as $criteria) {
            Criteria::updateOrCreate(['name' => $criteria['name']], $criteria);
        }
    }
}
