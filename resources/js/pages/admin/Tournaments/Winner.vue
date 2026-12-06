<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, Trophy } from '@lucide/vue';
import EmptyState from '@/components/arena/EmptyState.vue';
import PageHeader from '@/components/arena/PageHeader.vue';
import StatCard from '@/components/arena/StatCard.vue';
import { formatDate } from '@/lib/format';
import { index as tournamentsIndex } from '@/routes/admin/tournaments';
import { show as bracketShow } from '@/routes/admin/brackets';

type Team = {
    id: number;
    name: string;
    city?: string;
    members?: { id: number; name: string }[];
};

defineProps<{
    tournament: { name: string; slug: string; status_label: string };
    final: {
        id: number;
        team1: Team | null;
        team2: Team | null;
        team1_score: number | null;
        team2_score: number | null;
        scheduled_at: string | null;
    } | null;
    winner: Team | null;
    runnerUp: Team | null;
    stats: { totalMatches: number; completedMatches: number; teams: number };
}>();
</script>

<template>
    <Head :title="`Pemenang ${tournament.name}`" />

    <div class="space-y-6 p-4 md:p-6">
        <Link
            :href="tournamentsIndex()"
            class="inline-flex items-center gap-1 text-sm text-arena-muted hover:text-arena-accent"
        >
            <ArrowLeft class="size-4" aria-hidden="true" />
            Kembali ke daftar turnamen
        </Link>

        <PageHeader
            eyebrow="Hasil Akhir"
            :title="tournament.name"
            description="Penentuan juara berdasarkan hasil pertandingan final yang telah selesai."
        >
            <template #actions>
                <Link
                    :href="bracketShow({ tournament: tournament.slug })"
                    class="inline-flex h-9 items-center rounded-md border border-arena-line-strong px-4 text-sm font-medium hover:border-arena-accent hover:text-arena-accent"
                >
                    Lihat Bracket
                </Link>
            </template>
        </PageHeader>

        <div class="grid gap-4 sm:grid-cols-3">
            <StatCard label="Tim peserta" :value="stats.teams" />
            <StatCard label="Pertandingan" :value="stats.totalMatches" />
            <StatCard
                label="Selesai"
                :value="stats.completedMatches"
                accent="accent"
            />
        </div>

        <template v-if="winner">
            <section
                class="arena-panel relative overflow-hidden border-arena-accent/40 p-8 text-center"
            >
                <div
                    class="arena-grid absolute inset-0 opacity-40"
                    aria-hidden="true"
                />
                <div class="relative space-y-3">
                    <span
                        class="mx-auto flex size-16 items-center justify-center rounded-full bg-arena-accent text-arena-canvas"
                    >
                        <Trophy class="size-8" aria-hidden="true" />
                    </span>
                    <p class="arena-eyebrow">Juara Turnamen</p>
                    <h2 class="font-display text-3xl font-bold md:text-4xl">
                        {{ winner.name }}
                    </h2>
                    <p v-if="winner.city" class="text-sm text-arena-muted">
                        {{ winner.city }}
                    </p>
                </div>
            </section>

            <div class="grid gap-5 md:grid-cols-2">
                <section class="arena-panel p-5">
                    <h2 class="font-display text-lg font-semibold">
                        Pertandingan Final
                    </h2>
                    <div class="mt-4 flex items-center justify-between gap-4">
                        <p class="font-display text-lg font-semibold">
                            {{ final?.team1?.name ?? 'TBD' }}
                        </p>
                        <p
                            class="font-display text-2xl font-bold text-arena-accent tabular-nums"
                        >
                            {{ final?.team1_score ?? '-' }} :
                            {{ final?.team2_score ?? '-' }}
                        </p>
                        <p
                            class="text-right font-display text-lg font-semibold"
                        >
                            {{ final?.team2?.name ?? 'TBD' }}
                        </p>
                    </div>
                    <p class="mt-3 text-xs text-arena-faint">
                        {{
                            final?.scheduled_at
                                ? formatDate(final.scheduled_at)
                                : 'Jadwal final belum tercatat'
                        }}
                    </p>
                </section>

                <section class="arena-panel p-5">
                    <h2 class="font-display text-lg font-semibold">
                        Runner-up
                    </h2>
                    <p
                        v-if="runnerUp"
                        class="mt-3 font-display text-xl font-semibold"
                    >
                        {{ runnerUp.name }}
                    </p>
                    <p class="mt-1 text-sm text-arena-muted">
                        {{ runnerUp?.city ?? 'Kota belum diisi' }}
                    </p>
                    <p class="mt-4 text-xs text-arena-faint">
                        Posisi runner-up diambil dari tim yang kalah pada
                        pertandingan final.
                    </p>
                </section>
            </div>
        </template>

        <EmptyState
            v-else
            title="Juara belum ditentukan"
            description="Input skor pertandingan hingga final selesai untuk menetapkan juara turnamen."
        />
    </div>
</template>
