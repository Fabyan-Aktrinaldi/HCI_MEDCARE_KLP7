<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('specialization');
            $table->string('photo')->nullable();
            $table->integer('experience')->default(0);
            $table->decimal('rating', 3, 1)->default(0);
            $table->decimal('price', 10, 2)->default(0);
            $table->string('location')->nullable();
            $table->json('schedule')->nullable();
            $table->text('about')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};