<script setup lang="ts">
defineProps<{
    label: string;
    value: string | number;
    hint?: string;
    accent?: 'default' | 'accent' | 'danger' | 'warning' | 'violet';
}>();
</script>

<template>
    <div class="arena-panel flex flex-col gap-1 p-5">
        <span
            class="text-xs font-semibold tracking-[0.14em] text-arena-faint uppercase"
        >
            {{ label }}
        </span>
        <span
            class="font-display text-3xl leading-none font-bold tabular-nums"
            :class="{
                'text-arena-ink': !accent || accent === 'default',
                'text-arena-accent': accent === 'accent',
                'text-arena-danger': accent === 'danger',
                'text-arena-warning': accent === 'warning',
                'text-arena-violet': accent === 'violet',
            }"
        >
            {{ value }}
        </span>
        <span v-if="hint" class="text-xs text-arena-muted">{{ hint }}</span>
    </div>
</template>
