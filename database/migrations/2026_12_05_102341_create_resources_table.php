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
          Schema::create('resources', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('category')->default('Guide'); // Guide | Toolkit | Report
                $table->text('description')->nullable();
                $table->string('cover_image')->nullable();
                $table->string('file_path')->nullable(); // pdf etc
                $table->string('external_url')->nullable();
                $table->integer('order')->default(0);
                $table->boolean('is_published')->default(true);
                $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resources');
    }
};
