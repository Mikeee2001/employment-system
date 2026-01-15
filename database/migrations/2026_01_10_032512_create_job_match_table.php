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
        Schema::create('job_match', function (Blueprint $table) {
            $table->id();
            $table->integer('job_location');
            $table->integer('location_matches');
            $table->integer('salary_matches');
            $table->integer('employment_type_matches');
            $table->integer('total_matches');
            $table->timestamps();

            $table->foreignId('jobseeker_id')->constrained('jobseekers')->onDelete('cascade');
            $table->foreignId('job_post_id')->constrained('job_posts')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_match');
    }
};
