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
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->onDetele('cascade');
            $table->string('title', 200);
            $table->string('organizer', 150);
            $table->string('poster')->nullable();
            $table->string('location', 100);
            $table->date('registration_deadline');
            $table->date('start_date');
            $table->date('end_date');
            $table->text('description');
            $table->text('requirements');
            $table->string('registration_url');
            $table->enum('status', ['aktif', 'selesai'])->default('aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
