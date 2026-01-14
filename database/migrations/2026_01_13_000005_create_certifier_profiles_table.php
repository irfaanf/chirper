<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('certifier_profiles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('certification_body_id')
                ->constrained()
                ->cascadeOnDelete();

            // Approved by admin
            $table->timestamp('approved_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['user_id', 'certification_body_id'],
                'unique_certifier_body'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certifier_profiles');
    }
};