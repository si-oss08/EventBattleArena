<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Download, Trophy } from '@lucide/vue';
import EmptyState from '@/components/arena/EmptyState.vue';
import PageHeader from '@/components/arena/PageHeader.vue';
import StatCard from '@/components/arena/StatCard.vue';
import { formatDate } from '@/lib/format';
import { exportMethod, index as reportsIndex } from '@/routes/admin/reports';

type TournamentOption = {
    id: number;
    name: string;
    slug: string;
    status: string;
};

type StandingRow = {
    team: { id: number; name: string; city: string | null };
    played: number;
    wins: number;
    losses: number;
    points: number;
    score_for: number;
    score_against: number;
    difference: number;
};

const props = defineProps<{
    tournaments: TournamentOption[];
    tournament: {
        id: number;
        name: string;
        slug: string;
        status: string;
    } | null;
    summary: {
        registrations: { pending: number; approved: number; rejected: number };
        matches: number;
        completedMatches: number;
        approvedTeams: number;
        champion: { id: number; name: string } | null;
    } | null;
    standings: StandingRow[];
    recentMatches: {
        id: number;
        team1: { id: number; name: string } | null;
        team2: { id: number; name: string } | null;
        team1_score: number | null;
        team2_score: number | null;
        winner: { id: number; name: string } | null;
        updated_at: string;
    }[];
}>();

function switchTournament(slug: string): void {
    router.get(
        reportsIndex.url(),
        { tournament: slug },
        { preserveState: false },
    );
}
</script>

<template>
    <Head title="Laporan Turnamen" />

    <div class="space-y-6 p-4 md:p-6">
        <PageHeader
            eyebrow="Administrasi"
            title="Laporan Turnamen"
            description="Rekap pendaftaran, klasemen akhir, dan hasil pertandingan yang dapat diunduh sebagai CSV."
        >
            <template #actions>
                <a
                    v-if="tournament"
                    :href="exportMethod.url({ tournament: tournament.slug })"
                    class="inline-flex h-9 items-center gap-2 rounded-md bg-arena-accent px-4 text-sm font-semibold text-arena-canvas hover:bg-arena-accent-hover"
                >
                    <Download class="size-4" aria-hidden="true" />
                    Unduh CSV
                </a>
            </template>
        </PageHeader>

        <div
            v-if="tournaments.length"
            class="arena-panel flex flex-wrap gap-2 p-3"
        >
            <button
                v-for="option in tournaments"
                :key="option.id"
                type="button"
                class="rounded-md border px-3 py-1.5 text-sm font-medium transition-colors"
                :class="
                    tournament?.id === option.id
                        ? 'border-arena-accent bg-arena-accent/10 text-arena-accent'
                        : 'border-arena-line text-arena-muted hover:border-arena-line-strong hover:text-arena-ink'
                "
                @click="switchTournament(option.slug)"
            >
                {{ option.name }}
            </button>
        </div>

        <template v-if="tournament && summary">
            <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <StatCard
                    label="Tim disetujui"
                    :value="summary.approvedTeams"
                    accent="accent"
                    :hint="`${summary.registrations.pending} menunggu · ${summary.registrations.rejected} ditolak`"
                />
                <StatCard label="Total pertandingan" :value="summary.matches" />
                <StatCard
                    label="Pertandingan selesai"
                    :value="summary.completedMatches"
                    accent="violet"
                />
                <StatCard
                    label="Juara"
                    :value="summary.champion?.name ?? 'Belum ada'"
                    accent="violet"
                />
            </section>

            <section class="space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-xl font-bold">Klasemen</h2>
                    <Link
                        :href="reportsIndex()"
                        class="text-xs text-arena-faint hover:text-arena-accent"
                    >
                        Muat ulang data
                    </Link>
                </div>

                <div
                    v-if="standings.length"
                    class="arena-panel overflow-hidden"
                >
                    <div class="scrollbar-thin overflow-x-auto">
                        <table class="w-full min-w-[760px] text-sm">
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
                                    <th class="px-4 py-3 text-right">
                                        Selisih
                                    </th>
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
                                        {{ row.team.city ?? '—' }}
                                    </td>
                                    <td
                                        class="px-4 py-3 text-right tabular-nums"
                                    >
                                        {{ row.played }}
                                    </td>
                                    <td
                                        class="px-4 py-3 text-right tabular-nums"
                                    >
                                        {{ row.wins }}
                                    </td>
                                    <td
                                        class="px-4 py-3 text-right tabular-nums"
                                    >
                                        {{ row.losses }}
                                    </td>
                                    <td
                                        class="px-4 py-3 text-right font-display font-bold text-arena-accent tabular-nums"
                                    >
                                        {{ row.points }}
                                    </td>
                                    <td
                                        class="px-4 py-3 text-right tabular-nums"
                                    >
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
                    description="Klasemen dihitung setelah pertandingan selesai diinput."
                />
            </section>

            <section class="space-y-3">
                <h2 class="text-xl font-bold">Hasil Pertandingan Terbaru</h2>

                <div v-if="recentMatches.length" class="space-y-2">
                    <article
                        v-for="match in recentMatches"
                        :key="match.id"
                        class="arena-panel flex flex-wrap items-center justify-between gap-3 p-4"
                    >
                        <div class="flex items-center gap-2 text-sm">
                            <Trophy
                                class="size-4 text-arena-accent"
                                aria-hidden="true"
                            />
                            <span class="font-medium">{{
                                match.team1?.name ?? 'TBD'
                            }}</span>
                            <span
                                class="font-display font-bold text-arena-accent tabular-nums"
                            >
                                {{ match.team1_score }} -
                                {{ match.team2_score }}
                            </span>
                            <span class="font-medium">{{
                                match.team2?.name ?? 'TBD'
                            }}</span>
                        </div>
                        <p class="text-xs text-arena-faint">
                            Pemenang: {{ match.winner?.name ?? '—' }} ·
                            {{ formatDate(match.updated_at) }}
                        </p>
                    </article>
                </div>

                <EmptyState
                    v-else
                    title="Belum ada hasil pertandingan"
                    description="Input skor pada halaman jadwal untuk menampilkan hasil di sini."
                />
            </section>
        </template>

        <EmptyState
            v-else
            title="Belum ada turnamen"
            description="Buat turnamen dan selesaikan pertandingan untuk menghasilkan laporan."
        />
    </div>
</template>
