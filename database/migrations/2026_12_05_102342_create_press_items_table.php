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
        Schema::create('press_items', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('source')->nullable();       // e.g. "BBC Africa"
                $table->text('summary')->nullable();
                $table->string('image')->nullable();
                $table->string('external_url');
                $table->date('published_on')->nullable();
                $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('press_items');
    }
};
