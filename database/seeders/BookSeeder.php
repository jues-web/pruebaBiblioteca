<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Book::create([
            'title' => 'El Quijote',
            'author' => 'Miguel de Cervantes',
            'year' => 1605,
            'description' => 'La obra cumbre de la literatura en español.',
        ]);
    }
}
