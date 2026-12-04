<?php

namespace App\Services\Modernity\Vectorizers;

use App\Contracts\Modernity\TurboDocumentVectorizer;
use App\Data\Analysis\ModernityVector;
use App\Data\Analysis\Turbo\TurboDocument;
use App\Data\Analysis\Turbo\TurboNode;
use App\Data\Analysis\VersionAxis;

final class DistributedSupportedVersionCountingVectorizer implements TurboDocumentVectorizer
{
    public function vectorize(TurboDocument $document): ModernityVector
    {
        $axis = new VersionAxis($document->versions);

        return self::vectorizeNodes($axis, $document->roots);
    }

    /**
     * @param  TurboNode[]  $nodes
     */
    private static function vectorizeNodes(VersionAxis $axis, array $nodes): ModernityVector
    {
        $vector = new ModernityVector($axis);

        foreach ($nodes as $node) {
            foreach ($node->ranges as $range) {
                $min = $range->min ?? 0;
                $max = $range->max ?? $axis->count() - 1;

                $supportedVersions = ($max - $min) + 1;

                for (
                    $version = $min;
                    $version <= $max;
                    $version++
                ) {
                    $vector->addAt($version, 1 / $supportedVersions);
                }
            }

            $vector = $vector->add(self::vectorizeNodes($axis, $node->children));
        }

        return $vector;
    }
}
