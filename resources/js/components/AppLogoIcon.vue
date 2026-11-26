<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

defineOptions({
    inheritAttrs: false,
});

type Props = {
    className?: HTMLAttributes['class'];
};

defineProps<Props>();
</script>

<template>
    <svg
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 48 48"
        :class="className"
        v-bind="$attrs"
    >
        <g
            fill="none"
            stroke="currentColor"
            stroke-width="2.4"
            stroke-linecap="round"
            stroke-linejoin="round"
        >
            <circle cx="24" cy="24" r="19" />
            <path
                d="M24 5v8M24 35v8M5 24h8M35 24h8M10.6 10.6l5.7 5.7M31.7 31.7l5.7 5.7M37.4 10.6l-5.7 5.7M16.3 31.7l-5.7 5.7"
            />
        </g>
        <path
            fill="currentColor"
            d="M24 17.2c1.6 0 2.8 1.2 2.6 2.8l-1.1 8.4c-.2 1.5-1.5 2.5-3 2.5s-2.8-1-3-2.5l-1.1-8.4c-.2-1.6 1-2.8 2.6-2.8Z"
        />
        <circle cx="24" cy="35" r="2.5" fill="currentColor" />
    </svg>
</template>
