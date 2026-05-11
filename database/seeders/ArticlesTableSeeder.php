<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ArticlesTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('articles')->insert([
            ['nom' => 'Agenda', 'quantite' => 20, 'stock_min' => 5, 'unite' => 'Pièce', 'categorie_id' => 1, 'created_at' => now()],
            ['nom' => 'Cartouche', 'quantite' => 599, 'stock_min' => 50, 'unite' => 'Pièce', 'categorie_id' => 2, 'created_at' => now()],
            ['nom' => 'Imprimante', 'quantite' => 0, 'stock_min' => 1, 'unite' => 'Pièce', 'categorie_id' => 4, 'created_at' => now()],
            ['nom' => 'Attaches', 'quantite' => 0, 'stock_min' => 10, 'unite' => 'Lot', 'categorie_id' => 1, 'created_at' => now()],
            ['nom' => 'Stylo Bic', 'quantite' => 0, 'stock_min' => 20, 'unite' => 'Lot', 'categorie_id' => 1, 'created_at' => now()],
            ['nom' => 'Fauteuil', 'quantite' => 0, 'stock_min' => 2, 'unite' => 'Pièce', 'categorie_id' => 3, 'created_at' => now()],
            ['nom' => 'Rame A4', 'quantite' => 150, 'stock_min' => 30, 'unite' => 'Pièce', 'categorie_id' => 1, 'created_at' => now()],
            ['nom' => 'Clé USB', 'quantite' => 12, 'stock_min' => 5, 'unite' => 'Pièce', 'categorie_id' => 2, 'created_at' => now()],
        ]);
    }
}