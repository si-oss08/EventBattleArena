<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Plus, Search } from '@lucide/vue';
import { reactive } from 'vue';
import EmptyState from '@/components/arena/EmptyState.vue';
import PageHeader from '@/components/arena/PageHeader.vue';
import PaginationLinks from '@/components/arena/PaginationLinks.vue';
import StatusBadge from '@/components/arena/StatusBadge.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { formatDate } from '@/lib/format';
import {
    create,
    destroy,
    edit,
    index as tournamentsIndex,
} from '@/routes/admin/tournaments';
import { show as bracketShow } from '@/routes/admin/brackets';
import { index as matchesIndex } from '@/routes/admin/matches';
import { winner } from '@/routes/admin/tournaments';

type Tournament = {
    slug: string;
    name: string;
    format_label: string;
    status_label: string;
    status_badge: string;
    start_date: string;
    end_date: string;
    max_teams: number;
    approved_registrations_count: number;
    matches_count: number;
};

const props = defineProps<{
    tournaments: {
        data: Tournament[];
        current_page: number;
        last_page: number;
        total: number;
        prev_page_url: string | null;
        next_page_url: string | null;
    };
    filters: { q: string; status: string };
    statuses: { value: string; label: string }[];
}>();

const filters = reactive({ ...props.filters });

function submit(): void {
    router.get(
        tournamentsIndex.url(),
        { q: filters.q, status: filters.status },
        { preserveState: true, preserveScroll: true, replace: true },
    );
}

function remove(tournament: Tournament): void {
    if (
        !confirm(
            `Hapus turnamen "${tournament.name}"? Tindakan ini tidak dapat dibatalkan.`,
        )
    ) {
        return;
    }

    router.delete(destroy.url({ tournament: tournament.slug }), {
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Kelola Turnamen" />

    <div class="space-y-6 p-4 md:p-6">
        <PageHeader
            eyebrow="Administrasi"
            title="Kelola Turnamen"
            description="Buat, ubah, dan atur seluruh turnamen BattleArena."
        >
            <template #actions>
                <Link
                    :href="create()"
                    class="inline-flex h-9 items-center gap-2 rounded-md bg-arena-accent px-4 text-sm font-semibold text-arena-canvas hover:bg-arena-accent-hover"
                >
                    <Plus class="size-4" aria-hidden="true" />
                    Buat Turnamen
                </Link>
            </template>
        </PageHeader>

        <form
            class="arena-panel grid gap-4 p-5 md:grid-cols-[1.6fr_1fr_auto] md:items-end"
            @submit.prevent="submit"
        >
            <div class="grid gap-2">
                <label for="q" class="text-sm font-medium">Cari turnamen</label>
                <div class="relative">
                    <Search
                        class="absolute top-1/2 left-3 size-4 -translate-y-1/2 text-arena-faint"
                        aria-hidden="true"
                    />
                    <Input
                        id="q"
                        v-model="filters.q"
                        class="pl-9"
                        placeholder="Nama turnamen"
                    />
                </div>
            </div>

            <div class="grid gap-2">
                <label for="status" class="text-sm font-medium">Status</label>
                <select
                    id="status"
                    v-model="filters.status"
                    class="h-9 w-full rounded-md border border-input bg-transparent px-3 text-sm outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                >
                    <option value="">Semua status</option>
                    <option
                        v-for="option in statuses"
                        :key="option.value"
                        :value="option.value"
                    >
                        {{ option.label }}
                    </option>
                </select>
            </div>

            <div class="flex gap-2">
                <Button type="submit">Terapkan</Button>
                <Button
                    type="button"
                    variant="outline"
                    @click="
                        filters.q = '';
                        filters.status = '';
                        submit();
                    "
                >
                    Reset
                </Button>
            </div>
        </form>

        <div v-if="tournaments.data.length" class="arena-panel overflow-hidden">
            <div class="scrollbar-thin overflow-x-auto">
                <table class="w-full min-w-[960px] text-sm">
                    <thead
                        class="bg-arena-surface-2 text-left text-xs tracking-wide text-arena-muted uppercase"
                    >
                        <tr>
                            <th class="px-4 py-3">Turnamen</th>
                            <th class="px-4 py-3">Format</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Jadwal</th>
                            <th class="px-4 py-3 text-right">Tim</th>
                            <th class="px-4 py-3 text-right">Pertandingan</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="tournament in tournaments.data"
                            :key="tournament.slug"
                            class="border-t border-arena-line"
                        >
                            <td class="px-4 py-3">
                                <p class="font-medium">{{ tournament.name }}</p>
                                <p class="text-xs text-arena-faint">
                                    {{ tournament.slug }}
                                </p>
                            </td>
                            <td class="px-4 py-3 text-arena-muted">
                                {{ tournament.format_label }}
                            </td>
                            <td class="px-4 py-3">
                                <StatusBadge
                                    :label="tournament.status_label"
                                    :badge-class="tournament.status_badge"
                                />
                            </td>
                            <td class="px-4 py-3 text-xs text-arena-muted">
                                {{ formatDate(tournament.start_date) }} –
                                {{ formatDate(tournament.end_date) }}
                            </td>
                            <td class="px-4 py-3 text-right tabular-nums">
                                {{ tournament.approved_registrations_count }}/{{
                                    tournament.max_teams
                                }}
                            </td>
                            <td class="px-4 py-3 text-right tabular-nums">
                                {{ tournament.matches_count }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap justify-end gap-1.5">
                                    <Link
                                        :href="
                                            edit({
                                                tournament: tournament.slug,
                                            })
                                        "
                                        class="rounded-sm border border-arena-line px-2 py-1 text-xs hover:border-arena-accent hover:text-arena-accent"
                                        >Ubah</Link
                                    >
                                    <Link
                                        :href="
                                            bracketShow({
                                                tournament: tournament.slug,
                                            })
                                        "
                                        class="rounded-sm border border-arena-line px-2 py-1 text-xs hover:border-arena-accent hover:text-arena-accent"
                                        >Bracket</Link
                                    >
                                    <Link
                                        :href="
                                            matchesIndex({
                                                tournament: tournament.slug,
                                            })
                                        "
                                        class="rounded-sm border border-arena-line px-2 py-1 text-xs hover:border-arena-accent hover:text-arena-accent"
                                        >Jadwal</Link
                                    >
                                    <Link
                                        :href="
                                            winner({
                                                tournament: tournament.slug,
                                            })
                                        "
                                        class="rounded-sm border border-arena-line px-2 py-1 text-xs hover:border-arena-accent hover:text-arena-accent"
                                        >Juara</Link
                                    >
                                    <button
                                        type="button"
                                        class="rounded-sm border border-arena-danger/40 px-2 py-1 text-xs text-arena-danger hover:bg-arena-danger/10"
                                        @click="remove(tournament)"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <EmptyState
            v-else
            title="Belum ada turnamen"
            description="Buat turnamen pertama untuk mulai menerima pendaftaran tim."
        >
            <Link
                :href="create()"
                class="inline-flex h-10 items-center gap-2 rounded-md bg-arena-accent px-4 text-sm font-semibold text-arena-canvas hover:bg-arena-accent-hover"
            >
                <Plus class="size-4" aria-hidden="true" />
                Buat Turnamen
            </Link>
        </EmptyState>

        <PaginationLinks :paginator="tournaments" />
    </div>
</template>
