<?php

namespace App\Data\SourceFileVector;

use App\Data\Analysis\ModernityVector;
use App\Data\NormalizedVector\NormalizedVectorData;
use App\Models\Enums\VectorizationStrategy;
use Carbon\CarbonImmutable;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

final class SourceFileVectorData extends Data
{
    /**
     * @param  Optional|array<NormalizedVectorData>  $normalized_vectors
     */
    public function __construct(
        public int $id,
        public string $sha256,
        public VectorizationStrategy $vectorization_strategy,
        public ModernityVector $modernity_vector,
        public ?CarbonImmutable $created_at,
        public ?CarbonImmutable $updated_at,
        public Optional|array $normalized_vectors,
    ) {}
}
