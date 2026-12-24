<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maritime_courses', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('course_type', 40)->default('pelatihan_bahari')->index();
            $table->string('vessel_name')->nullable();
            $table->string('route_or_location');
            $table->string('instructor_or_captain');
            $table->date('start_date')->index();
            $table->date('end_date');
            $table->unsignedInteger('quota')->default(30);
            $table->unsignedInteger('registered_count')->default(0);
            $table->decimal('fee', 12, 2)->default(0);
            $table->string('status', 30)->default('open')->index();
            $table->text('description');
            $table->text('requirements')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maritime_courses');
    }
};
