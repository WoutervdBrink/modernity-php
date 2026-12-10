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
        Schema::ensureVectorExtensionExists();

        Schema::create('normalized_vectors', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('source_file_vector_id')
                ->constrained();
            $table->string('normalization_strategy');
            $table->jsonb('versions');
            $table->vector('values');
            $table->timestamps();

            $table->unique(['source_file_vector_id', 'normalization_strategy']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('normalized_vectors');
    }
};
