<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 200);
            $table->integer('quantite')->default(0);
            $table->integer('stock_min')->default(5);
            $table->string('unite', 50)->default('Pièce');
            $table->foreignId('categorie_id')->constrained('categories')->onDelete('restrict');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('articles');
    }
};