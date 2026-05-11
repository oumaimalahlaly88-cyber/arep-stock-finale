<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DivisionsTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('divisions')->insert([
            ['nom' => 'Cabinet', 'created_at' => now()],
            ['nom' => 'SP/SG', 'created_at' => now()],
            ['nom' => 'DAE', 'created_at' => now()],
            ['nom' => 'DSIC', 'created_at' => now()],
            ['nom' => 'DRHMG', 'created_at' => now()],
            ['nom' => 'Direction Technique', 'created_at' => now()],
        ]);
    }
}