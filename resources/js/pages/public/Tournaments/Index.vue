<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { Search } from '@lucide/vue';
import { reactive } from 'vue';
import EmptyState from '@/components/arena/EmptyState.vue';
import PageHeader from '@/components/arena/PageHeader.vue';
import PaginationLinks from '@/components/arena/PaginationLinks.vue';
import TournamentCard from '@/components/arena/TournamentCard.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { index as tournamentsIndex } from '@/routes/tournaments';

type Option = { value: string; label: string };

type Tournament = {
    slug: string;
    name: string;
    description: string;
    format_label: string;
    status_label: string;
    status_badge: string;
    start_date: string;
    registration_end: string;
    max_teams: number;
    prize_pool: string | number;
    approved_registrations_count?: number;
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
    filters: { q: string; status: string; format: string };
    statuses: Option[];
    formats: Option[];
}>();

const filters = reactive({ ...props.filters });

function submit(): void {
    router.get(
        tournamentsIndex.url(),
        { q: filters.q, status: filters.status, format: filters.format },
        { preserveState: true, preserveScroll: true, replace: true },
    );
}

function reset(): void {
    filters.q = '';
    filters.status = '';
    filters.format = '';
    submit();
}
</script>

<template>
    <Head title="Turnamen" />

    <div class="arena-container space-y-8 py-10">
        <PageHeader
            eyebrow="Katalog"
            title="Daftar Turnamen"
            description="Temukan turnamen MLBB yang sedang membuka pendaftaran, berlangsung, atau telah selesai."
        />

        <form
            class="arena-panel grid gap-4 p-5 md:grid-cols-[1.4fr_1fr_1fr_auto] md:items-end"
            @submit.prevent="submit"
        >
            <div class="grid gap-2">
                <label for="q" class="text-sm font-medium">Kata kunci</label>
                <div class="relative">
                    <Search
                        class="absolute top-1/2 left-3 size-4 -translate-y-1/2 text-arena-faint"
                        aria-hidden="true"
                    />
                    <Input
                        id="q"
                        v-model="filters.q"
                        class="pl-9"
                        placeholder="Cari nama turnamen"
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

            <div class="grid gap-2">
                <label for="format" class="text-sm font-medium">Format</label>
                <select
                    id="format"
                    v-model="filters.format"
                    class="h-9 w-full rounded-md border border-input bg-transparent px-3 text-sm outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                >
                    <option value="">Semua format</option>
                    <option
                        v-for="option in formats"
                        :key="option.value"
                        :value="option.value"
                    >
                        {{ option.label }}
                    </option>
                </select>
            </div>

            <div class="flex gap-2">
                <Button type="submit">Terapkan</Button>
                <Button type="button" variant="outline" @click="reset">
                    Reset
                </Button>
            </div>
        </form>

        <div class="flex items-center justify-between gap-3">
            <p class="text-sm text-arena-muted">
                Menampilkan {{ tournaments.data.length }} dari
                {{ tournaments.total }} turnamen
            </p>
        </div>

        <div
            v-if="tournaments.data.length"
            class="grid gap-5 md:grid-cols-2 lg:grid-cols-3"
        >
            <TournamentCard
                v-for="tournament in tournaments.data"
                :key="tournament.slug"
                :tournament="tournament"
            />
        </div>

        <EmptyState
            v-else
            title="Turnamen tidak ditemukan"
            description="Coba ubah kata kunci atau filter status dan format untuk melihat turnamen lain."
        >
            <Button variant="outline" @click="reset">Bersihkan filter</Button>
        </EmptyState>

        <PaginationLinks :paginator="tournaments" />
    </div>
</template>
