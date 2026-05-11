<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('users')->insert([
            [
                'name' => 'Administrateur AREP',
                'email' => 'admin@arep-dod.ma',
                'password' => Hash::make('arep2025'),
                'role' => 'Admin',
                'statut' => 'Actif',
                'created_at' => now(),
            ],
            [
                'name' => 'Amine L.',
                'email' => 'amine@arep-dod.ma',
                'password' => Hash::make('1234'),
                'role' => 'Utilisateur',
                'statut' => 'Actif',
                'created_at' => now(),
            ],
            [
                'name' => 'Fatima B.',
                'email' => 'fatima@arep-dod.ma',
                'password' => Hash::make('1234'),
                'role' => 'Admin',
                'statut' => 'Actif',
                'created_at' => now(),
            ],
        ]);
    }
}