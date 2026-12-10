<?php

namespace App\Actions\Modernity;

use App\Models\Enums\VectorizationStrategy;
use App\Models\SourceFile;

final class VectorizeSourceFile
{
    public function __invoke(SourceFile $sourceFile, VectorizationStrategy $vectorizationStrategy): void
    {
        $sourceFile->vectorize($vectorizationStrategy);
    }
}
