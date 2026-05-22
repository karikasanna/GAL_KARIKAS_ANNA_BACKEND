<?php

use App\Models\Event;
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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategoria_id')->constrained('categories');
            $table->string('esemeny_nev', 20);
            $table->text('leiras');
            $table->timestamp('datum');
            $table->integer('resztvevok');
            $table->integer('ar');
            $table->string('kepUrl', 255);
        });

        // Event::factory()->create([
        //     'kategoria_id' => 1,
        //     'esemeny_nev' => 'Ilyen koncert',
        //     'leiras' => 'Szuper koncert remek előadóval',
        //     'date' => '2026-05-26 18:00:00',
        //     'resztvevok' => 100,
        //     'ar' => 12000,
        //     'kepUrl' => 'valami'
        // ]);

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
