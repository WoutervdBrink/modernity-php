<script lang="ts" setup>
import type { SourceFileData } from '@/generated/types/App/Data/SourceFile';
import type { ContentEncoding, NormalizationStrategy, VectorizationStrategy } from '@/generated/types/App/Models/Enums';
import type { TurboDocument } from '@/generated/types/App/Data/Analysis/Turbo';
import type { Column, RowActions } from '@/components/Datatable';
import type { SnapshotFileData } from '@/generated/types/App/Data/SnapshotFile';
import SnapshotFileController from '@/actions/App/Http/Controllers/SnapshotFileController.ts';
import type { LengthAwarePaginator } from '@/generated/types/Illuminate';
import PlaygroundController from '@/actions/App/Http/Controllers/PlaygroundController.ts';
import { Link, router } from '@inertiajs/vue3';
import type { StrategyOptions } from '@/global';
import { computed, ref } from 'vue';
import SourceFileController from '@/actions/App/Http/Controllers/SourceFileController.ts';
import type {
    NormalizeSourceFileVectorRequestData,
    VectorizeSourceFileRequestData,
} from '@/generated/types/App/Data/Http/SourceFile';
import type { SourceFileVectorData } from '@/generated/types/App/Data/SourceFileVector';

type PageProps = {
    sourceFile: SourceFileData;
    contents: {
        encoding: ContentEncoding;
        contents: string;
    };
    analysis: TurboDocument | null;
    files: LengthAwarePaginator<number, SnapshotFileData>;
    vectors: SourceFileVectorData[];
    strategies: {
        vectorization: StrategyOptions<VectorizationStrategy>;
        normalization: StrategyOptions<NormalizationStrategy>;
    };
};

const props = defineProps<PageProps>();

defineOptions({
    layout: (props: PageProps) => ({
        title: `Source file ${props.sourceFile.sha256}`,
    }),
});

const columns = [
    {
        key: 'path',
        label: 'Path',
        sortable: true,
    },
    {
        key: 'sha256',
        label: 'SHA256',
        sortable: true,
    },
    {
        key: 'repository',
        label: 'Repository',
        accessor: (file) => file.snapshot!.repository!.name,
    },
    {
        key: 'snapshot',
        label: 'Snapshot',
        accessor: (file) => file.snapshot!.tag,
    },
] satisfies Column<SnapshotFileData>[];

const actions: RowActions<SnapshotFileData> = {
    view: (snapshotFile) => SnapshotFileController.show(snapshotFile),
};

const vectorizationStrategy = ref<VectorizationStrategy | null>(null);
const vectorizationStrategyOptions = computed<{ value: string | null; text: string }[]>(() => [
    {
        value: null,
        text: 'All',
    },
    ...props.strategies.vectorization,
]);

const normalizationStrategy = ref<VectorizationStrategy | null>(null);
const normalizationStrategyOptions = computed<{ value: string | null; text: string }[]>(() => [
    {
        value: null,
        text: 'All',
    },
    ...props.strategies.normalization,
]);

function vectorize(): void {
    router.post(SourceFileController.vectorize(props.sourceFile), {
        vectorizationStrategy: vectorizationStrategy.value,
    } as VectorizeSourceFileRequestData);
}

function normalizeAll(): void {
    router.post(SourceFileController.normalizeVectors(props.sourceFile), {
        normalizationStrategy: normalizationStrategy.value,
    } as NormalizeSourceFileVectorRequestData);
}
</script>

<template>
    <Toolbar :title="`Source file ${sourceFile.sha256.substring(0, 10)}...`">
        <div>
            <BInputGroup size="sm">
                <BFormSelect v-model="vectorizationStrategy" :options="vectorizationStrategyOptions" />
                <BButton :disabled="!sourceFile.is_analyzed" variant="primary" @click="vectorize">Vectorize</BButton>
            </BInputGroup>
        </div>

        <Link :href="PlaygroundController.index({ query: { file: sourceFile.sha256 } })" class="btn btn-primary btn-sm">
            Open in playground
        </Link>
    </Toolbar>

    <FileDetails :analysis :contents :sourceFile="sourceFile">
        <template v-if="sourceFile.is_analyzed">
            <Toolbar title="Vectorized vectors" titleElement="h2">
                <div>
                    <BInputGroup size="sm">
                        <BFormSelect v-model="normalizationStrategy" :options="normalizationStrategyOptions" />
                        <BButton :disabled="vectors.length === 0" variant="primary" @click="normalizeAll"
                            >Normalize all</BButton
                        >
                    </BInputGroup>
                </div>
            </Toolbar>

            <p v-if="vectors.length === 0">This source file's analysis has not been vectorized yet.</p>
            <BAccordion v-else class="mb-3" free>
                <BAccordionItem v-for="vector in vectors" :key="vector.id" :title="vector.vectorization_strategy">
                    <DetailList :label-size="3">
                        <Detail label="Un-normalized">
                            <ModernityVector :vector="vector.modernity_vector" />
                        </Detail>
                        <Detail v-for="v in vector.normalized_vectors" :key="v.id" :label="v.normalization_strategy">
                            <ModernityVector :vector="v.modernity_vector" />
                        </Detail>
                    </DetailList>
                </BAccordionItem>
            </BAccordion>
        </template>
    </FileDetails>

    <Datatable :actions :columns :data="files" title="Files"> </Datatable>
</template>
