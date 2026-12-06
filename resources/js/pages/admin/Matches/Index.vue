<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { CalendarClock, Save } from '@lucide/vue';
import { reactive } from 'vue';
import EmptyState from '@/components/arena/EmptyState.vue';
import PageHeader from '@/components/arena/PageHeader.vue';
import StatusBadge from '@/components/arena/StatusBadge.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { dateTimeInput, formatDateTime } from '@/lib/format';
import { index as tournamentsIndex } from '@/routes/admin/tournaments';
import { show as bracketShow } from '@/routes/admin/brackets';
import { index as matchesIndex, schedule, score } from '@/routes/admin/matches';

type Team = {
    id: number;
    name: string;
    slug: string;
    logo_path: string | null;
} | null;

type Match = {
    id: number;
    round: number;
    match_number: number;
    team1: Team;
    team2: Team;
    team1_score: number | null;
    team2_score: number | null;
    winner_team_id: number | null;
    scheduled_at: string | null;
    status: string;
    status_label: string;
    status_badge: string;
    notes: string | null;
};

const props = defineProps<{
    tournaments: { id: number; name: string; slug: string; status: string }[];
    tournament: {
        id: number;
        name: string;
        slug: string;
        status: string;
        start_date: string;
        end_date: string;
    } | null;
    matches: Match[];
    roundLabels: Record<string, string>;
    statuses: Record<string, string>;
}>();

const schedules = reactive<Record<number, string>>({});
const scores = reactive<Record<number, { team1: string; team2: string }>>({});

for (const match of props.matches) {
    schedules[match.id] = dateTimeInput(match.scheduled_at);
    scores[match.id] = {
        team1: match.team1_score?.toString() ?? '',
        team2: match.team2_score?.toString() ?? '',
    };
}

function switchTournament(slug: string): void {
    router.get(
        matchesIndex.url({ tournament: slug }),
        {},
        { preserveState: false },
    );
}

function saveSchedule(match: Match): void {
    router.patch(
        schedule.url({ match: match.id }),
        { scheduled_at: schedules[match.id] || null },
        { preserveScroll: true },
    );
}

function saveScore(match: Match): void {
    router.patch(
        score.url({ match: match.id }),
        {
            team1_score: Number(scores[match.id]?.team1 ?? 0),
            team2_score: Number(scores[match.id]?.team2 ?? 0),
        },
        { preserveScroll: true },
    );
}

function isWinner(match: Match, teamId?: number): boolean {
    return teamId !== undefined && match.winner_team_id === teamId;
}
</script>

<template>
    <Head title="Jadwal & Hasil" />

    <div class="space-y-6 p-4 md:p-6">
        <PageHeader
            eyebrow="Administrasi"
            title="Jadwal & Hasil"
            description="Atur waktu pertandingan dan input skor akhir untuk memperbarui bracket serta klasemen."
        >
            <template #actions>
                <Link
                    v-if="tournament"
                    :href="bracketShow({ tournament: tournament.slug })"
                    class="inline-flex h-9 items-center rounded-md border border-arena-line-strong px-4 text-sm font-medium hover:border-arena-accent hover:text-arena-accent"
                >
                    Buka Bracket
                </Link>
                <Link
                    :href="tournamentsIndex()"
                    class="inline-flex h-9 items-center rounded-md border border-arena-line-strong px-4 text-sm font-medium hover:border-arena-accent hover:text-arena-accent"
                >
                    Daftar Turnamen
                </Link>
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

        <template v-if="tournament">
            <div
                class="flex flex-wrap items-center gap-3 text-sm text-arena-muted"
            >
                <span class="font-medium text-arena-ink">{{
                    tournament.name
                }}</span>
                <span>·</span>
                <span>{{ matches.length }} pertandingan</span>
            </div>

            <div v-if="matches.length" class="space-y-6">
                <section
                    v-for="(round, key) in Object.keys(roundLabels)"
                    :key="key"
                >
                    <h2
                        class="mb-3 font-display text-sm font-semibold tracking-[0.16em] text-arena-accent uppercase"
                    >
                        {{ roundLabels[round] }}
                    </h2>

                    <div class="space-y-3">
                        <article
                            v-for="match in matches.filter(
                                (item) => item.round === Number(round),
                            )"
                            :key="match.id"
                            class="arena-panel p-4"
                        >
                            <div
                                class="flex flex-wrap items-center justify-between gap-3"
                            >
                                <div
                                    class="flex flex-wrap items-center gap-2 text-sm"
                                >
                                    <span class="text-xs text-arena-faint">
                                        Pertandingan {{ match.match_number }}
                                    </span>
                                    <StatusBadge
                                        :label="match.status_label"
                                        :badge-class="match.status_badge"
                                    />
                                </div>
                                <p
                                    class="flex items-center gap-1 text-xs text-arena-muted"
                                >
                                    <CalendarClock
                                        class="size-3.5"
                                        aria-hidden="true"
                                    />
                                    {{
                                        match.scheduled_at
                                            ? formatDateTime(match.scheduled_at)
                                            : 'Belum dijadwalkan'
                                    }}
                                </p>
                            </div>

                            <div
                                class="mt-3 grid gap-4 lg:grid-cols-[1fr_1fr_auto] lg:items-end"
                            >
                                <div class="space-y-2">
                                    <div
                                        class="flex items-center justify-between rounded-sm border px-3 py-2"
                                        :class="
                                            isWinner(match, match.team1?.id)
                                                ? 'border-arena-accent/40 bg-arena-accent/10'
                                                : 'border-arena-line'
                                        "
                                    >
                                        <span
                                            class="truncate text-sm font-medium"
                                        >
                                            {{ match.team1?.name ?? 'TBD' }}
                                        </span>
                                        <span
                                            class="font-display text-base font-bold tabular-nums"
                                        >
                                            {{ match.team1_score ?? '–' }}
                                        </span>
                                    </div>
                                    <div
                                        class="flex items-center justify-between rounded-sm border px-3 py-2"
                                        :class="
                                            isWinner(match, match.team2?.id)
                                                ? 'border-arena-accent/40 bg-arena-accent/10'
                                                : 'border-arena-line'
                                        "
                                    >
                                        <span
                                            class="truncate text-sm font-medium"
                                        >
                                            {{ match.team2?.name ?? 'TBD' }}
                                        </span>
                                        <span
                                            class="font-display text-base font-bold tabular-nums"
                                        >
                                            {{ match.team2_score ?? '–' }}
                                        </span>
                                    </div>
                                </div>

                                <div class="grid gap-2">
                                    <label
                                        :for="`schedule-${match.id}`"
                                        class="text-xs font-medium text-arena-muted"
                                    >
                                        Jadwal pertandingan
                                    </label>
                                    <div class="flex gap-2">
                                        <Input
                                            :id="`schedule-${match.id}`"
                                            v-model="schedules[match.id]"
                                            type="datetime-local"
                                        />
                                        <Button
                                            size="sm"
                                            variant="outline"
                                            :aria-label="`Simpan jadwal match ${match.match_number}`"
                                            @click="saveSchedule(match)"
                                        >
                                            <Save
                                                class="size-4"
                                                aria-hidden="true"
                                            />
                                        </Button>
                                    </div>
                                </div>

                                <div class="grid gap-2">
                                    <span
                                        class="text-xs font-medium text-arena-muted"
                                        >Skor akhir</span
                                    >
                                    <div class="flex items-end gap-2">
                                        <Input
                                            v-model="scores[match.id].team1"
                                            type="number"
                                            min="0"
                                            max="99"
                                            class="w-16 text-center"
                                            :aria-label="`Skor ${match.team1?.name ?? 'tim 1'}`"
                                        />
                                        <span class="pb-2 text-arena-faint"
                                            >:</span
                                        >
                                        <Input
                                            v-model="scores[match.id].team2"
                                            type="number"
                                            min="0"
                                            max="99"
                                            class="w-16 text-center"
                                            :aria-label="`Skor ${match.team2?.name ?? 'tim 2'}`"
                                        />
                                        <Button
                                            size="sm"
                                            @click="saveScore(match)"
                                        >
                                            Simpan
                                        </Button>
                                    </div>
                                </div>
                            </div>

                            <p
                                v-if="match.notes"
                                class="mt-2 text-xs text-arena-warning"
                            >
                                {{ match.notes }}
                            </p>
                        </article>
                    </div>
                </section>
            </div>

            <EmptyState
                v-else
                title="Belum ada pertandingan"
                description="Buat bracket terlebih dahulu pada halaman bracket turnamen."
            />
        </template>

        <EmptyState
            v-else
            title="Belum ada turnamen aktif"
            description="Buat turnamen terlebih dahulu untuk mengatur jadwal pertandingan."
        />
    </div>
</template>
