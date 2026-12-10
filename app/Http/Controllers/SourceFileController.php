<?php

namespace App\Http\Controllers;

use App\Actions\Modernity\NormalizeSourceFileVector;
use App\Actions\Modernity\VectorizeSourceFile;
use App\Data\Http\SourceFile\NormalizeSourceFileVectorRequestData;
use App\Data\Http\SourceFile\VectorizeSourceFileRequestData;
use App\Data\SnapshotFile\SnapshotFileData;
use App\Data\SourceFile\SourceFileData;
use App\Data\SourceFileVector\SourceFileVectorData;
use App\Models\Enums\ContentEncoding;
use App\Models\Enums\NormalizationStrategy;
use App\Models\Enums\VectorizationStrategy;
use App\Models\SourceFile;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\LaravelData\PaginatedDataCollection;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

final class SourceFileController extends Controller
{
    public function index(Request $request): Response
    {
        $search = trim($request->string('search')->toString());

        $repositories = QueryBuilder::for(SourceFile::query())
            ->allowedFilters(
                AllowedFilter::scope('exception_thrown'),
                AllowedFilter::scope('analyzed')
            )
            ->allowedSorts(
                'sha256',
                'size',
                'created_at',
            )
            ->defaultSort('sha256')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('sha256', 'like', '%'.$search.'%')
                        ->orWhere('exception', 'like', '%'.$search.'%');
                });
            })
            ->paginate()
            ->withQueryString();

        return Inertia::render('SourceFile/Index', [

            'sourceFiles' => SourceFileData::collect($repositories, PaginatedDataCollection::class),
            'filters' => [
                [
                    'key' => 'filter[exception_thrown]',
                    'label' => 'Exception thrown',
                    'options' => [
                        ['value' => 1, 'text' => 'Yes'],
                        ['value' => 0, 'text' => 'No'],
                    ],
                ],
                [
                    'key' => 'filter[analyzed]',
                    'label' => 'Analyzed',
                    'options' => [
                        ['value' => '1', 'text' => 'Yes'],
                        ['value' => '0', 'text' => 'No'],
                    ],
                ],
            ],
        ]);
    }

    public function show(SourceFile $sourceFile, Request $request): Response
    {
        $search = trim($request->string('search')->toString());

        $snapshotFiles = QueryBuilder::for($sourceFile->snapshotFiles()->getQuery())
            ->allowedFilters()
            ->allowedSorts(
                'sha256',
                'path',
                'created_at',
            )
            ->defaultSort('sha256')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('sha256', 'like', '%'.$search.'%')
                        ->orWhere('path', 'like', '%'.$search.'%');
                });
            })
            ->with(['snapshot', 'snapshot.repository'])
            ->paginate()
            ->withQueryString();

        $vectors = $sourceFile->vectors()->orderBy('vectorization_strategy')->with('normalizedVectors')->get();

        return Inertia::render('SourceFile/Show', [
            'files' => SnapshotFileData::collect($snapshotFiles, PaginatedDataCollection::class),
            'sourceFile' => SourceFileData::from($sourceFile),
            'contents' => [
                'encoding' => $sourceFile->content_encoding ?? ContentEncoding::PLAIN,
                'contents' => $sourceFile->contents ?? '',
            ],
            'analysis' => $sourceFile->analysis,
            'vectors' => SourceFileVectorData::collect($vectors),
            'strategies' => [
                'vectorization' => VectorizationStrategy::options(),
                'normalization' => NormalizationStrategy::options(),
            ],
        ]);
    }

    public function vectorize(SourceFile $sourceFile, VectorizeSourceFileRequestData $request, VectorizeSourceFile $vectorizeSourceFile): RedirectResponse
    {
        if ($request->vectorizationStrategy instanceof VectorizationStrategy) {
            $vectorizeSourceFile($sourceFile, $request->vectorizationStrategy);
        } else {
            foreach (VectorizationStrategy::cases() as $vectorizationStrategy) {
                $vectorizeSourceFile($sourceFile, $vectorizationStrategy);
            }
        }

        return redirect()
            ->route('sourceFiles.show', $sourceFile);
    }

    public function normalizeVectors(SourceFile $sourceFile, NormalizeSourceFileVectorRequestData $request, NormalizeSourceFileVector $normalizeSourceFileVector): RedirectResponse
    {
        if ($request->normalizationStrategy instanceof NormalizationStrategy) {
            $strategies = $request->normalizationStrategy;
        } else {
            $strategies = NormalizationStrategy::cases();
        }

        foreach ($sourceFile->vectors as $vector) {
            foreach ($strategies as $strategy) {
                $normalizeSourceFileVector($vector, $strategy);
            }
        }

        return redirect()
            ->route('sourceFiles.show', $sourceFile);
    }
}
