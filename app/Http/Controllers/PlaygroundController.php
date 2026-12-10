<?php

namespace App\Http\Controllers;

use App\Contracts\Modernity\ModernityAnalyzer;
use App\Data\Http\Playground\AnalyzePlaygroundSourceRequestData;
use App\Data\Http\Playground\AnalyzePlaygroundSourceResponseData;
use App\Data\SourceFile\SourceFileContentsData;
use App\Models\Enums\NormalizationStrategy;
use App\Models\Enums\VectorizationStrategy;
use App\Models\SourceFile;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Throwable;

final class PlaygroundController extends Controller
{
    public function index(Request $request): Response
    {
        /** @var SourceFile|null $sourceFile */
        $sourceFile = SourceFile::find($request->string('file'));

        return Inertia::render('Playground', [
            'contents' => $sourceFile !== null ? SourceFileContentsData::from($sourceFile) : null,
            'strategies' => [
                'vectorization' => VectorizationStrategy::options(),
                'normalization' => NormalizationStrategy::options(),
            ],
        ]);
    }

    public function analyze(AnalyzePlaygroundSourceRequestData $data, ModernityAnalyzer $analyzer): AnalyzePlaygroundSourceResponseData
    {
        try {
            $analysis = $analyzer->analyze($data->source);
            $vectorizerClass = $data->vectorizationStrategy->implementation();
            $vectorizer = new $vectorizerClass;
            $normalizerClass = $data->normalizationStrategy->implementation();
            $normalizer = new $normalizerClass;

            $vectorized = $vectorizer->vectorize($analysis);
            $normalized = $normalizer->normalize($vectorized);

            return AnalyzePlaygroundSourceResponseData::from([
                'response' => [
                    'analysis' => $analysis,
                    'vectors' => [
                        'vectorized' => $vectorized,
                        'normalized' => $normalized,
                    ],
                ],
            ]);
        } catch (Throwable $e) {
            return AnalyzePlaygroundSourceResponseData::from([
                'error' => $e->__toString(),
            ]);
        }
    }
}
