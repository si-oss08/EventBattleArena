<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { CalendarDays, Clock } from '@lucide/vue';
import EmptyState from '@/components/arena/EmptyState.vue';
import PageHeader from '@/components/arena/PageHeader.vue';
import StatusBadge from '@/components/arena/StatusBadge.vue';
import { formatDateTime } from '@/lib/format';
import { show as tournamentShow } from '@/routes/tournaments';

type Match = {
    id: number;
    team1_id: number | null;
    team2_id: number | null;
    scheduled_at: string | null;
    status_label: string;
    status_badge: string;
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
</script>

<template>
    <Head title="Jadwal Pertandingan" />

    <div class="space-y-6 p-4 md:p-6">
        <PageHeader
            eyebrow="Peserta"
            title="Jadwal Pertandingan"
            description="Daftar pertandingan mendatang untuk tim Anda pada seluruh turnamen yang diikuti."
        />

        <div v-if="!team">
            <EmptyState
                title="Belum memiliki tim"
                description="Jadwal pertandingan akan tampil setelah tim terdaftar pada turnamen."
            />
        </div>

        <div v-else-if="matches.length" class="grid gap-4 md:grid-cols-2">
            <article
                v-for="match in matches"
                :key="match.id"
                class="arena-panel flex flex-col gap-4 p-5"
            >
                <div class="flex items-start justify-between gap-3">
                    <Link
                        :href="tournamentShow(match.tournament.slug)"
                        class="text-xs font-semibold tracking-wide text-arena-accent uppercase hover:underline"
                    >
                        {{ match.tournament.name }}
                    </Link>
                    <StatusBadge
                        :label="match.status_label"
                        :badge-class="match.status_badge"
                    />
                </div>

                <div class="flex items-center justify-between gap-3">
                    <p class="font-display text-lg font-semibold">
                        {{ team.name }}
                    </p>
                    <span class="text-xs text-arena-faint">vs</span>
                    <p class="text-right font-display text-lg font-semibold">
                        {{ opponent(match) }}
                    </p>
                </div>

                <div
                    class="flex flex-wrap items-center gap-4 border-t border-arena-line pt-3 text-xs text-arena-muted"
                >
                    <span class="inline-flex items-center gap-1">
                        <CalendarDays class="size-3.5" aria-hidden="true" />
                        {{ formatDateTime(match.scheduled_at) }}
                    </span>
                    <span class="inline-flex items-center gap-1">
                        <Clock class="size-3.5" aria-hidden="true" />
                        Best of 3
                    </span>
                </div>
            </article>
        </div>

        <EmptyState
            v-else
            title="Belum ada pertandingan terjadwal"
            description="Jadwal akan muncul setelah administrator menyusun bracket dan menentukan waktu pertandingan."
        />
    </div>
</template>
