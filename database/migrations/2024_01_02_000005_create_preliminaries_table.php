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
        Schema::create('preliminaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('volume_id')->constrained()->onDelete('cascade');
            $table->json('cover_page')->nullable();
            $table->json('issn')->nullable();
            $table->json('editorial_board')->nullable();
            $table->json('editorial')->nullable();
            $table->json('table_of_contents')->nullable();
            $table->json('info_page')->nullable();
            $table->timestamps();

            $table->unique('volume_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('preliminaries');
    }
};
