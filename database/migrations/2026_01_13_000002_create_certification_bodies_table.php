<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('certification_bodies', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('country', 2); // ISO 3166-1 alpha-2
            $table->string('website_url')->nullable();
            $table->string('contact_email')->nullable();

            // Whether this body is allowed to issue certifications
            $table->boolean('is_recognised')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certification_bodies');
    }
};