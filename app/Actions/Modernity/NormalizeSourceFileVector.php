<?php

namespace App\Actions\Modernity;

use App\Models\Enums\NormalizationStrategy;
use App\Models\SourceFileVector;

final class NormalizeSourceFileVector
{
    public function __invoke(SourceFileVector $sourceFileVector, NormalizationStrategy $normalizationStrategy): void
    {
        $sourceFileVector->normalize($normalizationStrategy);
    }
}
