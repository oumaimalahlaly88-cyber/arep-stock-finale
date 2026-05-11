<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('sorties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('article_id')->constrained('articles')->onDelete('restrict');
            $table->foreignId('division_id')->constrained('divisions')->onDelete('restrict');
            $table->integer('quantite');
            $table->text('motif')->nullable();
            $table->date('date_sortie');
            $table->string('reference', 50)->unique()->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('sorties');
    }
};