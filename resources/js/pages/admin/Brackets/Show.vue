<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ArrowLeft, Wand2 } from '@lucide/vue';
import BracketBoard from '@/components/arena/BracketBoard.vue';
import EmptyState from '@/components/arena/EmptyState.vue';
import PageHeader from '@/components/arena/PageHeader.vue';
import StatusBadge from '@/components/arena/StatusBadge.vue';
import { Button } from '@/components/ui/button';
import { index as tournamentsIndex } from '@/routes/admin/tournaments';
import { generate } from '@/routes/admin/brackets';
import { index as matchesIndex } from '@/routes/admin/matches';

const props = defineProps<{
    tournament: {
        slug: string;
        name: string;
        format_label: string;
        status_label: string;
        status_badge: string;
    };
    teams: { id: number; name: string; slug: string }[];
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
            team1: { id: number; name: string; slug: string } | null;
            team2: { id: number; name: string; slug: string } | null;
            team1_score: number | null;
            team2_score: number | null;
            winner_team_id: number | null;
            notes: string | null;
        }[];
    }[];
    hasBracket: boolean;
    canGenerate: boolean;
}>();

function generateBracket(): void {
    if (!confirm('Buat bracket otomatis dari tim yang telah disetujui?')) {
        return;
    }

    router.post(
        generate.url({ tournament: props.tournament.slug }),
        {},
        { preserveScroll: true },
    );
}
</script>

<template>
    <Head :title="`Bracket ${tournament.name}`" />

    <div class="space-y-6 p-4 md:p-6">
        <Link
            :href="tournamentsIndex()"
            class="inline-flex items-center gap-1 text-sm text-arena-muted hover:text-arena-accent"
        >
            <ArrowLeft class="size-4" aria-hidden="true" />
            Kembali ke daftar turnamen
        </Link>

        <PageHeader
            eyebrow="Penyusun Bracket"
            :title="tournament.name"
            :description="`Format ${tournament.format_label} · ${teams.length} tim disetujui`"
        >
            <template #actions>
                <Link
                    :href="matchesIndex({ tournament: tournament.slug })"
                    class="inline-flex h-9 items-center rounded-md border border-arena-line-strong px-4 text-sm font-medium hover:border-arena-accent hover:text-arena-accent"
                >
                    Jadwal &amp; Hasil
                </Link>
                <Button
                    v-if="canGenerate"
                    :disabled="teams.length < 2"
                    @click="generateBracket"
                >
                    <Wand2 class="size-4" aria-hidden="true" />
                    Buat Bracket
                </Button>
            </template>
        </PageHeader>

        <div class="flex flex-wrap items-center gap-3">
            <StatusBadge
                :label="tournament.status_label"
                :badge-class="tournament.status_badge"
            />
            <span class="text-xs text-arena-muted"
                >Tim disetujui: {{ teams.length }}</span
            >
            <span
                v-if="tournament.status_label !== 'Berlangsung' && !hasBracket"
                class="text-xs text-arena-warning"
            >
                Bracket hanya dapat dibuat saat status turnamen Berlangsung.
            </span>
        </div>

        <section v-if="teams.length" class="arena-panel p-4">
            <h2 class="text-sm font-semibold">Tim Peserta</h2>
            <div class="mt-2 flex flex-wrap gap-2">
                <span
                    v-for="team in teams"
                    :key="team.id"
                    class="rounded-sm border border-arena-line bg-arena-surface-2 px-2.5 py-1 text-xs"
                >
                    {{ team.name }}
                </span>
            </div>
        </section>

        <BracketBoard v-if="hasBracket" :rounds="rounds" />

        <EmptyState
            v-else
            title="Bracket belum dibuat"
            description="Pastikan minimal dua tim telah disetujui, ubah status turnamen menjadi Berlangsung, lalu buat bracket."
        />
    </div>
</template>
