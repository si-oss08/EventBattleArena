<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Bell, CalendarDays, ClipboardList } from '@lucide/vue';
import EmptyState from '@/components/arena/EmptyState.vue';
import PageHeader from '@/components/arena/PageHeader.vue';
import { formatDateTime } from '@/lib/format';

type NotificationItem = {
    type: 'registration' | 'match';
    title: string;
    description: string;
    badge: string;
    at: string | null;
};

defineProps<{
    team: { id: number; name: string } | null;
    items: NotificationItem[];
}>();
</script>

<template>
    <Head title="Notifikasi" />

    <div class="space-y-6 p-4 md:p-6">
        <PageHeader
            eyebrow="Peserta"
            title="Notifikasi"
            description="Aktivitas pendaftaran dan hasil pertandingan tim Anda dalam satu daftar."
        />

        <div v-if="items.length" class="space-y-3">
            <article
                v-for="(item, index) in items"
                :key="`${item.type}-${index}`"
                class="arena-panel flex gap-4 p-4"
            >
                <span
                    class="flex size-10 shrink-0 items-center justify-center rounded-full border border-arena-line-strong text-arena-muted"
                >
                    <ClipboardList
                        v-if="item.type === 'registration'"
                        class="size-4"
                        aria-hidden="true"
                    />
                    <CalendarDays v-else class="size-4" aria-hidden="true" />
                </span>

                <div class="min-w-0 space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="font-display text-base font-semibold">
                            {{ item.title }}
                        </h2>
                        <span
                            class="inline-flex items-center rounded-full border px-2 py-0.5 text-xs font-medium"
                            :class="item.badge"
                        >
                            {{
                                item.type === 'registration'
                                    ? 'Pendaftaran'
                                    : 'Pertandingan'
                            }}
                        </span>
                    </div>
                    <p class="text-sm text-arena-muted">
                        {{ item.description }}
                    </p>
                    <p class="text-xs text-arena-faint">
                        {{ formatDateTime(item.at) }}
                    </p>
                </div>
            </article>
        </div>

        <EmptyState
            v-else
            title="Belum ada notifikasi"
            description="Aktivitas pendaftaran dan hasil pertandingan akan tampil di sini."
        >
            <Bell class="size-4 text-arena-faint" aria-hidden="true" />
        </EmptyState>
    </div>
</template>
