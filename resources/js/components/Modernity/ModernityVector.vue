<script lang="ts" setup>
import type { ModernityVector } from '@/generated/types/App/Data/Analysis';
import { computed } from 'vue';

const props = defineProps<{
    vector: ModernityVector;
}>();

const min = computed<number>(() => (props.vector.values?.length ? Math.min(...props.vector.values) : 0));
const max = computed<number>(() => (props.vector.values?.length ? Math.max(...props.vector.values) : 0));
const clamp = computed<(val: number) => number>(() => (val: number) => {
    if (min.value === max.value) return 0;
    const diff = max.value - min.value;
    return (val - min.value) / diff;
});
</script>

<template>
    <BTableSimple class="w-100 fs-0 modernity-vector-table text-center" small style="table-layout: fixed">
        <BThead>
            <BTr>
                <BTh v-for="version in vector.versions.versions" :key="version">
                    {{ version }}
                </BTh>
            </BTr>
        </BThead>
        <BTbody>
            <BTr>
                <BTd
                    v-for="(value, i) in vector.values"
                    :key="i"
                    :style="{ '--clamped': clamp(value) }"
                    class="modernity-vector-td"
                >
                    {{ value.toFixed(2) }}
                </BTd>
            </BTr>
        </BTbody>
    </BTableSimple>
</template>

<style scoped>
.modernity-vector-table {
    font-size: 0.8em;
}
.modernity-vector-td {
    --clamped: 0;
    /*noinspection CssUnresolvedCustomProperty*/
    background-color: color-mix(
        in srgb,
        var(--bs-success-bg-subtle) calc(var(--clamped) * 100%),
        var(--bs-warning-bg-subtle)
    );
}
</style>
