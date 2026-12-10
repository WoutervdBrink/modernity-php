<?php

namespace App\Data\NormalizedVector;

use App\Data\Analysis\ModernityVector;
use App\Models\Enums\NormalizationStrategy;
use Carbon\CarbonImmutable;
use Spatie\LaravelData\Data;

final class NormalizedVectorData extends Data
{
    public function __construct(
        public int $id,
        public NormalizationStrategy $normalization_strategy,
        public ModernityVector $modernity_vector,
        public ?CarbonImmutable $created_at,
        public ?CarbonImmutable $updated_at,
    ) {}
}
