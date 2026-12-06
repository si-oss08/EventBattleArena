<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ChevronLeft } from '@lucide/vue';
import EmptyState from '@/components/arena/EmptyState.vue';
import PageHeader from '@/components/arena/PageHeader.vue';
import { formatDate } from '@/lib/format';
import { bracket as tournamentBracket, show } from '@/routes/tournaments';

type StandingRow = {
    team: { id: number; name: string; city: string };
    played: number;
    wins: number;
    losses: number;
    points: number;
    score_for: number;
    score_against: number;
    difference: number;
};

defineProps<{
    tournament: {
        slug: string;
        name: string;
        format_label: string;
        status_label: string;
        status_badge: string;
    };
    standings: StandingRow[];
    completedMatches: {
        id: number;
        team1: { name: string } | null;
        team2: { name: string } | null;
        team1_score: number | null;
        team2_score: number | null;
        scheduled_at: string | null;
    }[];
}>();
</script>

<template>
    <Head :title="`Klasemen ${tournament.name}`" />

    <div class="arena-container space-y-8 py-10">
        <Link
            :href="show(tournament.slug)"
            class="inline-flex items-center gap-1 text-sm text-arena-muted hover:text-arena-accent"
        >
            <ChevronLeft class="size-4" aria-hidden="true" />
            Kembali ke detail turnamen
        </Link>

        <PageHeader
            eyebrow="Klasemen"
            :title="tournament.name"
            :description="`Format ${tournament.format_label} · Kemenangan bernilai 3 poin, seri 1 poin.`"
        >
            <template #actions>
                <Link
                    :href="tournamentBracket(tournament.slug)"
                    class="inline-flex h-9 items-center rounded-md border border-arena-line-strong px-4 text-sm font-medium text-arena-ink transition-colors hover:border-arena-accent hover:text-arena-accent"
                >
                    Lihat Bracket
                </Link>
            </template>
        </PageHeader>

        <div v-if="standings.length" class="arena-panel overflow-hidden">
            <div class="scrollbar-thin overflow-x-auto">
                <table class="w-full min-w-[720px] text-sm">
                    <thead
                        class="bg-arena-surface-2 text-left text-xs tracking-wide text-arena-muted uppercase"
                    >
                        <tr>
                            <th class="px-4 py-3">#</th>
                            <th class="px-4 py-3">Tim</th>
                            <th class="px-4 py-3">Kota</th>
                            <th class="px-4 py-3 text-right">Main</th>
                            <th class="px-4 py-3 text-right">Menang</th>
                            <th class="px-4 py-3 text-right">Kalah</th>
                            <th class="px-4 py-3 text-right">Poin</th>
                            <th class="px-4 py-3 text-right">Selisih</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="(row, index) in standings"
                            :key="row.team.id"
                            class="border-t border-arena-line"
                        >
                            <td
                                class="px-4 py-3 font-display font-semibold text-arena-faint"
                            >
                                {{ index + 1 }}
                            </td>
                            <td class="px-4 py-3 font-semibold">
                                {{ row.team.name }}
                            </td>
                            <td class="px-4 py-3 text-arena-muted">
                                {{ row.team.city }}
                            </td>
                            <td class="px-4 py-3 text-right tabular-nums">
                                {{ row.played }}
                            </td>
                            <td class="px-4 py-3 text-right tabular-nums">
                                {{ row.wins }}
                            </td>
                            <td class="px-4 py-3 text-right tabular-nums">
                                {{ row.losses }}
                            </td>
                            <td
                                class="px-4 py-3 text-right font-display font-bold text-arena-accent tabular-nums"
                            >
                                {{ row.points }}
                            </td>
                            <td class="px-4 py-3 text-right tabular-nums">
                                {{ row.difference > 0 ? '+' : ''
                                }}{{ row.difference }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <EmptyState
            v-else
            title="Klasemen belum tersedia"
            description="Klasemen dihitung otomatis setelah pertandingan selesai diinput oleh administrator."
        />

        <section v-if="completedMatches.length" class="space-y-4">
            <h2 class="text-xl font-bold">Hasil Terbaru</h2>
            <div class="space-y-2">
                <article
                    v-for="match in completedMatches"
                    :key="match.id"
                    class="arena-panel flex flex-wrap items-center justify-between gap-3 p-4"
                >
                    <p class="text-sm font-medium">
                        {{ match.team1?.name ?? 'TBD' }}
                        <span
                            class="mx-1 font-display font-bold text-arena-accent"
                        >
                            {{ match.team1_score }} - {{ match.team2_score }}
                        </span>
                        {{ match.team2?.name ?? 'TBD' }}
                    </p>
                    <p class="text-xs text-arena-faint">
                        {{ formatDate(match.scheduled_at) }}
                    </p>
                </article>
            </div>
        </section>
    </div>
</template>
