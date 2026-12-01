<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performances', function (Blueprint $table) {
            $table->id();

            $table->foreignId('genre_id')->constrained('genres');

            $table->string('title');
            $table->string('makers');
            $table->text('description');
            $table->unsignedInteger('duration_minutes');
            $table->unsignedInteger('minimum_age')->nullable();
            $table->unsignedInteger('ticket_price_cents');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performances');
    }
};