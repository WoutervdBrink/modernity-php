<?php

namespace App\Data\Http\Playground;

use App\Data\Analysis\ModernityVector;
use App\Data\Analysis\Turbo\TurboDocument;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

final class AnalyzePlaygroundSourceResponseData extends Data
{
    /**
     * @param array{
     *     analysis: TurboDocument,
     *     vectors: array{
     *         vectorized: ModernityVector,
     *         normalized: ModernityVector,
     *     }
     * }|Optional $response
     */
    public function __construct(
        public array|Optional $response,
        public string|Optional $error,
    ) {}
}
