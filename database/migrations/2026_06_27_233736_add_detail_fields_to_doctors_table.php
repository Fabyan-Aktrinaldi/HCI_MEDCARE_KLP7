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
    Schema::table('doctors', function (Blueprint $table) {
        $table->integer('total_patients')->default(0)->after('rating');
        $table->integer('total_reviews')->default(0)->after('total_patients');
        $table->json('education')->nullable()->after('about');
        $table->json('reviews')->nullable()->after('education');
        $table->string('address')->nullable()->after('location');
    });
}

public function down(): void
{
    Schema::table('doctors', function (Blueprint $table) {
        $table->dropColumn(['total_patients', 'total_reviews', 'education', 'reviews', 'address']);
    });
}
};
