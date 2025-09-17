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
        Schema::create('costum', function (Blueprint $table) {
            $table->id();
            $table->string('nama_costum', 255);

            //
            $table->foreignId('character_id')->constrained('character')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('series_id')->constrained('series')->onUpdate('cascade')->onDelete('restrict');

            //
            $table->string('brand', 150)->nullable();
            $table->json('size')->nullable();
            $table->json('include')->nullable();
            $table->decimal('harga', 12, 2)->nullable();
            $table->string('day')->nullable();
            $table->string('link')->nullable();
            $table->string('foto')->nullable();
            $table->enum('status', [
                'ready',
                'notready'
            ]);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('costum');
    }
};
