<script lang="ts" setup>
import { onBeforeUnmount, onMounted, ref, shallowRef, watch } from 'vue';
import { Codemirror } from 'vue-codemirror';
import { php } from '@codemirror/lang-php';
import axios from 'axios';
import PlaygroundController from '@/actions/App/Http/Controllers/PlaygroundController.ts';
import type {
    AnalyzePlaygroundSourceRequestData,
    AnalyzePlaygroundSourceResponseData,
} from '@/generated/types/App/Data/Http/Playground';
import type { SourceFileContentsData } from '@/generated/types/App/Data/SourceFile';
import type { StrategyOptions } from '@/global';
import type { NormalizationStrategy, VectorizationStrategy } from '@/generated/types/App/Models/Enums';

defineOptions({
    layout: {
        title: 'Playground',
        fluid: true,
    },
});

const props = defineProps<{
    contents: SourceFileContentsData | null;
    strategies: {
        vectorization: StrategyOptions<VectorizationStrategy>;
        normalization: StrategyOptions<NormalizationStrategy>;
    };
}>();

const extensions = [php()];

// Request state
const request = ref<AnalyzePlaygroundSourceRequestData>({
    source: props.contents
        ? props.contents.content_encoding === 'base64'
            ? window.atob(props.contents.contents)
            : props.contents.contents
        : '',
    vectorizationStrategy: props.strategies.vectorization[0].value,
    normalizationStrategy: props.strategies.normalization[0].value,
});

// Response state
const response = shallowRef<AnalyzePlaygroundSourceResponseData['response'] | undefined>(undefined);
const error = ref<string | undefined>(undefined);

// Other state
const analyzing = ref<boolean>(false);

let debounce: ReturnType<typeof setTimeout> | undefined = undefined;
let abortController: AbortController | undefined = undefined;
let generation = 0;

watch(
    request,
    (value) => {
        clearTimeout(debounce);
        debounce = setTimeout(() => {
            analyze(value);
        }, 500);
    },
    { deep: true },
);

async function analyze(request: AnalyzePlaygroundSourceRequestData): Promise<void> {
    abortController?.abort();

    const controller = new AbortController();
    abortController = controller;

    const currentGeneration = ++generation;

    response.value = undefined;
    error.value = undefined;

    if (request.source.length === 0) {
        return;
    }

    analyzing.value = true;

    try {
        const res = await axios.post(PlaygroundController.analyze().url, request, { signal: controller.signal });

        if (currentGeneration === generation) {
            const data = res.data as AnalyzePlaygroundSourceResponseData;

            if (data.response) {
                response.value = data.response;
            } else if (data.error) {
                error.value = data.error;
            } else {
                console.error(data);
                error.value = 'An unknown error occurred.';
            }
        }
    } catch (e) {
        if (axios.isCancel(e)) {
            return;
        }

        if (currentGeneration === generation) {
            error.value = 'Analysis failed due to an unknown error.';
            if (e instanceof Error) {
                error.value = `${e.name}: ${e.message}\n${e.stack ?? ''}\n${e.cause ?? ''}`;
            }
        }
    } finally {
        if (currentGeneration === generation) {
            analyzing.value = false;
        }
    }
}

onMounted(() => {
    if (request.value.source.length > 0) {
        analyze(request.value);
    }
});

onBeforeUnmount(() => {
    clearTimeout(debounce);
    abortController?.abort();
});
</script>

<template>
    <Toolbar title="Playground">
        <BSpinner v-if="analyzing" small />
    </Toolbar>
    <BRow>
        <BCol md="6">
            <h2 class="mb-3">Processing</h2>

            <BFormGroup class="mb-3" label="Vectorization strategy" label-for="vectorizationStrategy">
                <BFormSelect
                    id="vectorizationStrategy"
                    v-model="request.vectorizationStrategy"
                    :options="strategies.vectorization"
                />
            </BFormGroup>

            <BFormGroup class="mb-3" label="Normalization strategy" label-for="normalizationStrategy">
                <BFormSelect
                    id="normalizationStrategy"
                    v-model="request.normalizationStrategy"
                    :options="strategies.normalization"
                />
            </BFormGroup>

            <h2 class="mb-3">Source code</h2>
            <Codemirror v-model="request.source" :autofocus="true" :extensions :indent-with-tab="true" :tab-size="4" />
        </BCol>
        <BCol md="6">
            <BAlert :model-value="error !== undefined" variant="danger">
                <h4 class="alert-heading">An error occurred</h4>
                <p>Something went wrong while analyzing your code:</p>
                <CodeBlock variant="none">{{ error }}</CodeBlock>
            </BAlert>
            <template v-if="response">
                <h2 class="mb-3">Vectorized vector</h2>
                <ModernityVector :vector="response.vectors.vectorized" />

                <h2 class="mb-3">Normalized vector</h2>
                <ModernityVector :vector="response.vectors.normalized" />

                <h2 class="mb-3">Document</h2>
                <TurboDocument :document="response.analysis" />
            </template>
        </BCol>
    </BRow>
</template>
