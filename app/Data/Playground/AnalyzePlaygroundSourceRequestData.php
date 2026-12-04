<?php

namespace App\Data\Playground;

use App\Models\Enums\NormalizationStrategy;
use App\Models\Enums\VectorizationStrategy;
use Spatie\LaravelData\Data;

final class AnalyzePlaygroundSourceRequestData extends Data
{
    public function __construct(
        public string $source,
        public VectorizationStrategy $vectorizationStrategy,
        public NormalizationStrategy $normalizationStrategy,
    ) {}
}
