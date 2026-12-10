<?php

namespace App\Data\Http\SourceFile;

use App\Models\Enums\NormalizationStrategy;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

final class NormalizeSourceFileVectorRequestData extends Data
{
    public function __construct(
        public Optional|NormalizationStrategy|null $normalizationStrategy = null,
    ) {}
}
