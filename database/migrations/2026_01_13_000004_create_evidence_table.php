<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('evidence', function (Blueprint $table) {
            $table->id();

            $table->foreignId('certification_id')
                ->constrained()
                ->cascadeOnDelete();

            // document | image | link
            $table->string('type');

            $table->string('file_path')->nullable();
            $table->string('url')->nullable();

            $table->text('description')->nullable();

            $table->foreignId('uploaded_by')
                ->constrained('users');

            $table->timestamps();

            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evidence');
    }
};