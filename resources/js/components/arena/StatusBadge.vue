<script setup lang="ts">
defineProps<{
    label: string;
    badgeClass?: string;
}>();
</script>

<template>
    <span
        class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-semibold whitespace-nowrap"
        :class="
            badgeClass ??
            'border-arena-line-strong bg-arena-surface-2 text-arena-muted'
        "
    >
        <span class="size-1.5 rounded-full bg-current" aria-hidden="true" />
        {{ label }}
    </span>
</template>
