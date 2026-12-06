<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import EmptyState from '@/components/arena/EmptyState.vue';
import PageHeader from '@/components/arena/PageHeader.vue';
import { formatDateTime } from '@/lib/format';
import { show as tournamentShow } from '@/routes/tournaments';

type Match = {
    id: number;
    team1_id: number | null;
    team2_id: number | null;
    team1_score: number | null;
    team2_score: number | null;
    winner_team_id: number | null;
    scheduled_at: string | null;
    team1: { id: number; name: string } | null;
    team2: { id: number; name: string } | null;
    tournament: { name: string; slug: string };
};

const props = defineProps<{
    team: { id: number; name: string; slug: string } | null;
    matches: Match[];
}>();

function opponent(match: Match): string {
    if (!props.team) {
        return 'TBD';
    }

    return match.team1_id === props.team.id
        ? (match.team2?.name ?? 'TBD')
        : (match.team1?.name ?? 'TBD');
}

function score(match: Match): string {
    if (!props.team) {
        return '-';
    }

    return match.team1_id === props.team.id
        ? `${match.team1_score} - ${match.team2_score}`
        : `${match.team2_score} - ${match.team1_score}`;
}

function isWin(match: Match): boolean {
    return props.team !== null && match.winner_team_id === props.team.id;
}
</script>

<template>
    <Head title="Riwayat Pertandingan" />

    <div class="space-y-6 p-4 md:p-6">
        <PageHeader
            eyebrow="Peserta"
            title="Riwayat Pertandingan"
            description="Arsip hasil pertandingan tim Anda beserta skor akhir dan status kemenangan."
        />

        <div v-if="team && matches.length" class="arena-panel overflow-hidden">
            <div class="scrollbar-thin overflow-x-auto">
                <table class="w-full min-w-[760px] text-sm">
                    <thead
                        class="bg-arena-surface-2 text-left text-xs tracking-wide text-arena-muted uppercase"
                    >
                        <tr>
                            <th class="px-4 py-3">Turnamen</th>
                            <th class="px-4 py-3">Lawan</th>
                            <th class="px-4 py-3 text-center">Skor</th>
                            <th class="px-4 py-3">Hasil</th>
                            <th class="px-4 py-3">Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="match in matches"
                            :key="match.id"
                            class="border-t border-arena-line"
                        >
                            <td class="px-4 py-3">
                                <Link
                                    :href="
                                        tournamentShow(match.tournament.slug)
                                    "
                                    class="hover:text-arena-accent"
                                >
                                    {{ match.tournament.name }}
                                </Link>
                            </td>
                            <td class="px-4 py-3">{{ opponent(match) }}</td>
                            <td
                                class="px-4 py-3 text-center font-display font-semibold tabular-nums"
                            >
                                {{ score(match) }}
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold"
                                    :class="
                                        isWin(match)
                                            ? 'border-arena-accent/40 bg-arena-accent/10 text-arena-accent'
                                            : 'border-arena-danger/40 bg-arena-danger/10 text-arena-danger'
                                    "
                                >
                                    {{ isWin(match) ? 'Menang' : 'Kalah' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-xs text-arena-muted">
                                {{ formatDateTime(match.scheduled_at) }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <EmptyState
            v-else
            title="Belum ada riwayat pertandingan"
            description="Hasil pertandingan akan tercatat setelah administrator menginput skor akhir."
        />
    </div>
</template>
