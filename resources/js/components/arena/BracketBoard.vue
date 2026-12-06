<script setup lang="ts">
import StatusBadge from '@/components/arena/StatusBadge.vue';
import { formatDateTime } from '@/lib/format';

type BracketTeam = {
    id: number;
    name: string;
    slug: string;
    logo_path?: string | null;
};

type BracketMatch = {
    id: number;
    round: number;
    match_number: number;
    scheduled_at: string | null;
    status_label: string;
    status_badge: string;
    team1: BracketTeam | null;
    team2: BracketTeam | null;
    team1_score: number | null;
    team2_score: number | null;
    winner_team_id: number | null;
    notes: string | null;
};

type BracketRound = {
    round: number;
    label: string;
    matches: BracketMatch[];
};

defineProps<{
    rounds: BracketRound[];
}>();

function isWinner(match: BracketMatch, teamId?: number): boolean {
    return teamId !== undefined && match.winner_team_id === teamId;
}
</script>

<template>
    <div class="scrollbar-thin overflow-x-auto pb-2">
        <div class="flex min-w-max gap-6">
            <section
                v-for="round in rounds"
                :key="round.round"
                class="flex w-[260px] shrink-0 flex-col gap-4"
            >
                <h2
                    class="font-display text-sm font-semibold tracking-[0.16em] text-arena-accent uppercase"
                >
                    {{ round.label }}
                </h2>

                <div class="flex flex-1 flex-col justify-around gap-4">
                    <article
                        v-for="match in round.matches"
                        :key="match.id"
                        class="arena-panel p-3"
                    >
                        <div
                            class="mb-2 flex items-center justify-between gap-2"
                        >
                            <span class="text-xs text-arena-faint">
                                Pertandingan {{ match.match_number }}
                            </span>
                            <StatusBadge
                                :label="match.status_label"
                                :badge-class="match.status_badge"
                            />
                        </div>

                        <div class="space-y-1">
                            <div
                                class="flex items-center justify-between gap-2 rounded-sm px-2 py-1.5"
                                :class="
                                    isWinner(match, match.team1?.id)
                                        ? 'bg-arena-accent/10 font-semibold text-arena-accent'
                                        : 'text-arena-ink'
                                "
                            >
                                <span class="truncate text-sm">
                                    {{ match.team1?.name ?? 'TBD' }}
                                </span>
                                <span class="font-display text-sm tabular-nums">
                                    {{ match.team1_score ?? '–' }}
                                </span>
                            </div>
                            <div
                                class="flex items-center justify-between gap-2 rounded-sm px-2 py-1.5"
                                :class="
                                    isWinner(match, match.team2?.id)
                                        ? 'bg-arena-accent/10 font-semibold text-arena-accent'
                                        : 'text-arena-ink'
                                "
                            >
                                <span class="truncate text-sm">
                                    {{ match.team2?.name ?? 'TBD' }}
                                </span>
                                <span class="font-display text-sm tabular-nums">
                                    {{ match.team2_score ?? '–' }}
                                </span>
                            </div>
                        </div>

                        <p class="mt-2 text-xs text-arena-faint">
                            {{ formatDateTime(match.scheduled_at) }}
                        </p>
                        <p
                            v-if="match.notes"
                            class="text-xs text-arena-warning"
                        >
                            {{ match.notes }}
                        </p>
                    </article>
                </div>
            </section>
        </div>
    </div>
</template>
