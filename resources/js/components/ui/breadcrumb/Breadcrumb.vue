<script lang="ts" setup>
import type { HTMLAttributes } from "vue"

const props = defineProps<{
  class?: HTMLAttributes["class"]
}>()
</script>

<template>
  <nav
    aria-label="jejak navigasi"
    data-slot="breadcrumb"
    :class="props.class"
  >
    <slot />
  </nav>
</template>
