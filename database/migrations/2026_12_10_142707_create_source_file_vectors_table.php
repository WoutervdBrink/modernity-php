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

        Schema::create('source_file_vectors', function (Blueprint $table): void {
            $table->id();
            $table->char('sha256', 64);
            $table->foreign('sha256')
                ->references('sha256')
                ->on('source_files')
                ->cascadeOnDelete();
            $table->string('vectorization_strategy');
            $table->jsonb('versions');
            $table->vector('values');
            $table->timestamps();

            $table->unique(['sha256', 'vectorization_strategy']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('source_file_vectors');
    }
};
