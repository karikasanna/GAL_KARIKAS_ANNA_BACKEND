<?php

use App\Models\Category;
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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->enum('kategoria_nev', ['kreatív/kézműves', 'zene', 'tánc', 'kiránduás', 'mozgás', 'intenzív sport', 'kultúra', 'oktatás']);
            $table->timestamps();
        });

        Category::factory()->create([
            'kategoria_nev' => 'zene',

        ]);
        Category::factory()->create([
            'kategoria_nev' => 'tánc',

        ]);
    }


    
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
