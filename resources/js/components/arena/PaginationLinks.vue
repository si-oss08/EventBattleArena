<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ChevronLeft, ChevronRight } from '@lucide/vue';

type Paginator = {
    current_page: number;
    last_page: number;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
};

defineProps<{
    paginator: Paginator;
}>();
</script>

<template>
    <div
        v-if="paginator.last_page > 1"
        class="flex flex-col items-center justify-between gap-3 pt-2 sm:flex-row"
    >
        <p class="text-xs text-arena-muted">
            Halaman {{ paginator.current_page }} dari
            {{ paginator.last_page }} · {{ paginator.total }} data
        </p>
        <div class="flex items-center gap-2">
            <Link
                v-if="paginator.prev_page_url"
                :href="paginator.prev_page_url"
                preserve-scroll
                class="inline-flex h-9 items-center gap-1 rounded-md border border-arena-line px-3 text-sm text-arena-muted transition-colors hover:border-arena-accent hover:text-arena-accent"
            >
                <ChevronLeft class="size-4" aria-hidden="true" />
                Sebelumnya
            </Link>
            <span
                v-else
                class="inline-flex h-9 items-center gap-1 rounded-md border border-arena-line px-3 text-sm text-arena-faint opacity-60"
            >
                <ChevronLeft class="size-4" aria-hidden="true" />
                Sebelumnya
            </span>

            <Link
                v-if="paginator.next_page_url"
                :href="paginator.next_page_url"
                preserve-scroll
                class="inline-flex h-9 items-center gap-1 rounded-md border border-arena-line px-3 text-sm text-arena-muted transition-colors hover:border-arena-accent hover:text-arena-accent"
            >
                Berikutnya
                <ChevronRight class="size-4" aria-hidden="true" />
            </Link>
            <span
                v-else
                class="inline-flex h-9 items-center gap-1 rounded-md border border-arena-line px-3 text-sm text-arena-faint opacity-60"
            >
                Berikutnya
                <ChevronRight class="size-4" aria-hidden="true" />
            </span>
        </div>
    </div>
</template>
