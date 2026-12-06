<script setup lang="ts">
defineProps<{
    eyebrow?: string;
    title: string;
    description?: string;
}>();
</script>

<template>
    <div
        class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between"
    >
        <div class="space-y-2">
            <p v-if="eyebrow" class="arena-eyebrow">{{ eyebrow }}</p>
            <h1 class="text-2xl font-bold md:text-3xl">{{ title }}</h1>
            <p v-if="description" class="max-w-2xl text-sm text-arena-muted">
                {{ description }}
            </p>
        </div>
        <div v-if="$slots.actions" class="flex flex-wrap gap-2">
            <slot name="actions" />
        </div>
    </div>
</template>
