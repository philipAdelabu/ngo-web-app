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
       Schema::create('applications', function (Blueprint $table) {
                $table->id();
                $table->enum('type', ['mentee','mentor','corporate_partner','youth_partner','commitment']);
                $table->string('first_name');
                $table->string('last_name');
                $table->string('email');
                $table->string('phone')->nullable();
                $table->string('country')->nullable();
                $table->string('company')->nullable();     // mentors / corporate
                $table->string('job_title')->nullable();
                $table->string('institution')->nullable(); // students
                $table->string('field_of_study')->nullable();
                $table->text('motivation')->nullable();
                $table->string('linkedin_url')->nullable();
                $table->string('resume_path')->nullable();
                $table->boolean('is_reviewed')->default(false);
                $table->enum('status', ['new','reviewing','accepted','rejected'])->default('new');
                $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
