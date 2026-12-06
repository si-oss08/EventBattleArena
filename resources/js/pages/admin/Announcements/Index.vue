<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Pencil, Plus, Trash2 } from '@lucide/vue';
import EmptyState from '@/components/arena/EmptyState.vue';
import PageHeader from '@/components/arena/PageHeader.vue';
import PaginationLinks from '@/components/arena/PaginationLinks.vue';
import { formatDateTime } from '@/lib/format';
import {
    create,
    destroy,
    edit,
    index as announcementsIndex,
} from '@/routes/admin/announcements';

type Announcement = {
    id: number;
    title: string;
    body: string;
    published_at: string | null;
    created_at: string;
    tournament: { id: number; name: string; slug: string } | null;
};

defineProps<{
    announcements: {
        data: Announcement[];
        current_page: number;
        last_page: number;
        total: number;
        prev_page_url: string | null;
        next_page_url: string | null;
    };
}>();

function remove(announcement: Announcement): void {
    if (!confirm(`Hapus pengumuman "${announcement.title}"?`)) {
        return;
    }

    router.delete(destroy.url({ announcement: announcement.id }), {
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Kelola Pengumuman" />

    <div class="space-y-6 p-4 md:p-6">
        <PageHeader
            eyebrow="Administrasi"
            title="Kelola Pengumuman"
            description="Informasi penting yang tampil pada halaman publik BattleArena."
        >
            <template #actions>
                <Link
                    :href="create()"
                    class="inline-flex h-9 items-center gap-2 rounded-md bg-arena-accent px-4 text-sm font-semibold text-arena-canvas hover:bg-arena-accent-hover"
                >
                    <Plus class="size-4" aria-hidden="true" />
                    Buat Pengumuman
                </Link>
            </template>
        </PageHeader>

        <div v-if="announcements.data.length" class="space-y-3">
            <article
                v-for="announcement in announcements.data"
                :key="announcement.id"
                class="arena-panel flex flex-col gap-4 p-5 md:flex-row md:items-start md:justify-between"
            >
                <div class="min-w-0 space-y-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="font-display text-lg font-semibold">
                            {{ announcement.title }}
                        </h2>
                        <span
                            v-if="announcement.tournament"
                            class="rounded-sm border border-arena-line-strong px-2 py-0.5 text-xs text-arena-muted"
                        >
                            {{ announcement.tournament.name }}
                        </span>
                        <span
                            v-else
                            class="rounded-sm border border-arena-line-strong px-2 py-0.5 text-xs text-arena-muted"
                        >
                            Umum
                        </span>
                    </div>
                    <p class="line-clamp-2 text-sm text-arena-muted">
                        {{ announcement.body }}
                    </p>
                    <p class="text-xs text-arena-faint">
                        Dipublikasikan
                        {{
                            announcement.published_at
                                ? formatDateTime(announcement.published_at)
                                : 'segera'
                        }}
                    </p>
                </div>

                <div class="flex shrink-0 gap-2">
                    <Link
                        :href="edit({ announcement: announcement.id })"
                        class="inline-flex size-8 items-center justify-center rounded-md border border-arena-line text-arena-muted hover:border-arena-accent hover:text-arena-accent"
                        :aria-label="`Ubah ${announcement.title}`"
                    >
                        <Pencil class="size-4" aria-hidden="true" />
                    </Link>
                    <button
                        type="button"
                        class="inline-flex size-8 items-center justify-center rounded-md border border-arena-danger/40 text-arena-danger hover:bg-arena-danger/10"
                        :aria-label="`Hapus ${announcement.title}`"
                        @click="remove(announcement)"
                    >
                        <Trash2 class="size-4" aria-hidden="true" />
                    </button>
                </div>
            </article>
        </div>

        <EmptyState
            v-else
            title="Belum ada pengumuman"
            description="Buat pengumuman pertama untuk memberikan informasi terbaru kepada peserta."
        >
            <Link
                :href="create()"
                class="inline-flex h-10 items-center gap-2 rounded-md bg-arena-accent px-4 text-sm font-semibold text-arena-canvas hover:bg-arena-accent-hover"
            >
                <Plus class="size-4" aria-hidden="true" />
                Buat Pengumuman
            </Link>
        </EmptyState>

        <PaginationLinks :paginator="announcements" />
    </div>
</template>
