<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FournisseursTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('fournisseurs')->insert([
            ['nom' => 'Fournisseur XX', 'telephone' => '0500000000', 'adresse' => 'Bv Etwalae', 'email' => 'XX@gmail.com', 'created_at' => now()],
            ['nom' => 'Fournisseur YY', 'telephone' => '0600000000', 'adresse' => 'Bv Bahnini', 'email' => 'YY@gmail.com', 'created_at' => now()],
            ['nom' => 'Fournisseur ZZ', 'telephone' => '0800000000', 'adresse' => 'Av Hassan 2', 'email' => 'ZZ@gmail.com', 'created_at' => now()],
        ]);
    }
}