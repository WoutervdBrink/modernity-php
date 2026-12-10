<?php

namespace App\Data\Http\SourceFile;

use App\Models\Enums\VectorizationStrategy;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

final class VectorizeSourceFileRequestData extends Data
{
    public function __construct(
        public Optional|VectorizationStrategy|null $vectorizationStrategy = null,
    ) {}
}
