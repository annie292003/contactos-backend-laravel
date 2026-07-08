<?php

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
    // Cambia disableForeignKeys() por este:
    Schema::disableForeignKeyConstraints(); 

    Schema::create('images', function (Blueprint $table) {
        $table->id();
        $table->string('url'); 
        $table->morphs('imageable'); 
        $table->timestamps();
    });

    // Cambia enableForeignKeys() por este:
    Schema::enableForeignKeyConstraints(); 
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('images');
    }
};
