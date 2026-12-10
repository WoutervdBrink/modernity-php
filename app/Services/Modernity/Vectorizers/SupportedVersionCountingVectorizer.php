<?php

namespace App\Services\Modernity\Vectorizers;

use App\Contracts\Modernity\TurboDocumentVectorizer;
use App\Data\Analysis\ModernityVector;
use App\Data\Analysis\Turbo\TurboDocument;
use App\Data\Analysis\Turbo\TurboNode;
use App\Data\Analysis\VersionAxis;
use Ds\Set;

final class SupportedVersionCountingVectorizer implements TurboDocumentVectorizer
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
        $vector = new ModernityVector($axis);

        foreach ($nodes as $node) {
            /** @var Set<int> $versions */
            $versions = new Set;

            foreach ($node->ranges as $range) {
                $min = $range->min ?? 0;
                $max = $range->max ?? $axis->count() - 1;

                $versions->add(...range($min, $max));
            }

            foreach ($versions as $version) {
                $vector->addAt($version, 1);
            }

            self::vectorizeNodes($vector, $axis, $node->children);
        }
    }
}
