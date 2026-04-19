<?php

namespace Database\Seeders;

use App\Models\Person;
use Illuminate\Database\Seeder;

class PersonSeeder extends Seeder
{
    public function run(): void
    {
        Person::factory()->createMany([
            ['name' => 'Alice', 'birth_date' => '1990-03-15', 'emoji' => '🦄'],
            ['name' => 'Bob', 'birth_date' => '1985-07-22', 'emoji' => '🎈'],
            ['name' => 'Charlie', 'birth_date' => '2000-12-01', 'emoji' => '🐸'],
            ['name' => 'Diana', 'birth_date' => '1995-01-10', 'emoji' => '🌟'],
            ['name' => 'Eve', 'birth_date' => '1978-06-30', 'emoji' => '🎵'],
            ['name' => 'Frank', 'birth_date' => '2010-09-05', 'emoji' => '🦊'],
        ]);
    }
}
