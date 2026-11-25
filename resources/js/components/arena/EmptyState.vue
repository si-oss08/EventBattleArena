<script setup lang="ts">
import { Trophy } from '@lucide/vue';

defineProps<{
    title: string;
    description?: string;
}>();
</script>

<template>
    <div
        class="arena-panel flex flex-col items-center justify-center gap-3 px-6 py-12 text-center"
    >
        <span
            class="flex size-12 items-center justify-center rounded-full border border-arena-line-strong text-arena-faint"
        >
            <Trophy class="size-6" aria-hidden="true" />
        </span>
        <h2 class="font-display text-lg font-semibold">{{ title }}</h2>
        <p v-if="description" class="max-w-md text-sm text-arena-muted">
            {{ description }}
        </p>
        <div v-if="$slots.default" class="pt-2">
            <slot />
        </div>
    </div>
</template>
