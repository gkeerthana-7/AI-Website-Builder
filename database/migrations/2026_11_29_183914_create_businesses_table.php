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
    Schema::create('businesses', function (Blueprint $table) {
        $table->id();
        $table->string('business_name');
        $table->string('city');
        $table->text('description')->nullable();
        $table->text('website_url')->nullable();
        $table->text('social_links')->nullable();
        $table->text('google_business_url')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('businesses');
    }
};
