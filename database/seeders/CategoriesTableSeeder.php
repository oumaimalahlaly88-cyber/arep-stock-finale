<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriesTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('categories')->insert([
            ['nom' => 'Fournitures de Bureau', 'created_at' => now()],
            ['nom' => 'Fournitures pour matériels informatiques', 'created_at' => now()],
            ['nom' => 'Matériels de bureau', 'created_at' => now()],
            ['nom' => 'Matériels informatiques', 'created_at' => now()],
        ]);
    }
}