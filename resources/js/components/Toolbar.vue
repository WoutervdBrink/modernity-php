<script lang="ts" setup>
withDefaults(
    defineProps<{
        title: string;
        titleElement?: string;
    }>(),
    {
        titleElement: 'h1',
    },
);
</script>

<template>
    <div class="d-flex mb-3 justify-content-between align-items-center">
        <component :is="titleElement">{{ title }}</component>
        <div class="d-flex gap-2 align-items-center">
            <slot />
        </div>
    </div>
</template>
