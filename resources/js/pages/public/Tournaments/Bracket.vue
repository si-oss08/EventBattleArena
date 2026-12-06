<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ChevronLeft, Trophy } from '@lucide/vue';
import BracketBoard from '@/components/arena/BracketBoard.vue';
import EmptyState from '@/components/arena/EmptyState.vue';
import PageHeader from '@/components/arena/PageHeader.vue';
import { show, standings as tournamentStandings } from '@/routes/tournaments';

type Team = { id: number; name: string; slug: string };

defineProps<{
    tournament: {
        slug: string;
        name: string;
        format_label: string;
        status_label: string;
        status_badge: string;
    };
    rounds: {
        round: number;
        label: string;
        matches: {
            id: number;
            round: number;
            match_number: number;
            scheduled_at: string | null;
            status_label: string;
            status_badge: string;
            team1: Team | null;
            team2: Team | null;
            team1_score: number | null;
            team2_score: number | null;
            winner_team_id: number | null;
            notes: string | null;
        }[];
    }[];
    champion: Team | null;
}>();
</script>

<template>
    <Head :title="`Bracket ${tournament.name}`" />

    <div class="arena-container space-y-8 py-10">
        <Link
            :href="show(tournament.slug)"
            class="inline-flex items-center gap-1 text-sm text-arena-muted hover:text-arena-accent"
        >
            <ChevronLeft class="size-4" aria-hidden="true" />
            Kembali ke detail turnamen
        </Link>

        <PageHeader
            eyebrow="Bracket"
            :title="tournament.name"
            :description="`Format ${tournament.format_label} · Status ${tournament.status_label}`"
        >
            <template #actions>
                <Link
                    :href="tournamentStandings(tournament.slug)"
                    class="inline-flex h-9 items-center rounded-md border border-arena-line-strong px-4 text-sm font-medium text-arena-ink transition-colors hover:border-arena-accent hover:text-arena-accent"
                >
                    Lihat Klasemen
                </Link>
            </template>
        </PageHeader>

        <div
            v-if="champion"
            class="arena-panel flex flex-wrap items-center gap-4 border-arena-accent/40 bg-arena-accent/5 p-5"
        >
            <span
                class="flex size-11 items-center justify-center rounded-full bg-arena-accent text-arena-canvas"
            >
                <Trophy class="size-5" aria-hidden="true" />
            </span>
            <div>
                <p class="arena-eyebrow">Juara Turnamen</p>
                <p class="font-display text-xl font-bold">
                    {{ champion.name }}
                </p>
            </div>
        </div>

        <BracketBoard v-if="rounds.length" :rounds="rounds" />

        <EmptyState
            v-else
            title="Bracket belum tersedia"
            description="Bracket akan tampil setelah administrator membuatnya saat turnamen berlangsung."
        />
    </div>
</template>
