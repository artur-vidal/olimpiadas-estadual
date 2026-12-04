<?php

use App\Models\Equipe;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('partidas', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Equipe::class, 'mandante_id')->constrained();
            $table->foreignIdFor(Equipe::class, 'visitante_id')->constrained();
            $table->unsignedTinyInteger('gols_mandante');
            $table->unsignedTinyInteger('gols_visitante');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partidas');
    }
};
