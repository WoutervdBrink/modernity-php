<?php

namespace App\Services\Modernity\Vectorizers;

use App\Contracts\Modernity\TurboDocumentVectorizer;
use App\Data\Analysis\ModernityVector;
use App\Data\Analysis\Turbo\TurboDocument;
use App\Data\Analysis\Turbo\TurboNode;
use App\Data\Analysis\VersionAxis;
use Ds\Set;

final class DistributedSupportedVersionCountingVectorizer implements TurboDocumentVectorizer
{
    public function vectorize(TurboDocument $document): ModernityVector
    {
        $axis = new VersionAxis($document->versions);

        $vector = new ModernityVector($axis);

        self::vectorizeNodes($vector, $axis, $document->roots);

        return $vector;
    }

    /**
     * @param  TurboNode[]  $nodes
     */
    private static function vectorizeNodes(ModernityVector $vector, VersionAxis $axis, array $nodes): void
    {
        foreach ($nodes as $node) {
            /** @var Set<int> $versions */
            $versions = new Set;

            foreach ($node->ranges as $range) {
                $min = $range->min ?? 0;
                $max = $range->max ?? $axis->count() - 1;

                $versions->add(...range($min, $max));
            }

            if ($versions->count() > 0) {
                $weight = 1 / $versions->count();

                foreach ($versions as $version) {
                    $vector->addAt($version, $weight);
                }
            }

            self::vectorizeNodes($vector, $axis, $node->children);
        }
    }
}
