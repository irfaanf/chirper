<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('certifications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('certification_body_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('certificate_number');

            // pending | active | expired | revoked
            $table->string('status')->default('pending');

            $table->date('issued_at')->nullable();
            $table->date('expires_at')->nullable();

            $table->text('notes')->nullable();

            $table->foreignId('created_by')
                ->constrained('users');

            $table->timestamps();

            $table->unique(
                ['product_id', 'certification_body_id', 'certificate_number'],
                'cert_unique_per_body'
            );

            $table->index(['status', 'expires_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certifications');
    }
};