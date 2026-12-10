<script lang="ts" setup>
import { computed, inject } from 'vue';
import { DEFAULT_LABEL_SIZE, labelSizeKey } from '@/components/DetailList/index.ts';

const labelSize = inject(labelSizeKey, DEFAULT_LABEL_SIZE);
const detailSize = computed<number>(() => 12 - labelSize.value);

withDefaults(
    defineProps<{
        label?: string;
        align?: 'start' | 'center' | 'end';
    }>(),
    { label: undefined, align: 'start' },
);
</script>

<template>
    <BListGroupItem>
        <div class="row">
            <div :class="`col-lg-${labelSize}`">
                <strong
                    ><slot name="label">
                        {{ label }}
                    </slot></strong
                >
            </div>
            <div :class="`col-lg-${detailSize}`" :style="{ 'text-align': align }">
                <slot />
            </div>
        </div>
    </BListGroupItem>
</template>
