<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { CalendarDays, MapPin, Trophy } from '@lucide/vue';
import StatusBadge from '@/components/arena/StatusBadge.vue';
import { formatCurrency, formatDate } from '@/lib/format';
import { show } from '@/routes/tournaments';

type TournamentCardData = {
    slug: string;
    name: string;
    city?: string;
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
    tournament: TournamentCardData;
}>();
</script>

<template>
    <Link
        :href="show(props.tournament.slug)"
        class="arena-panel group flex h-full flex-col gap-4 p-5 transition-colors hover:border-arena-line-strong"
    >
        <div class="flex items-start justify-between gap-3">
            <div class="space-y-1">
                <p
                    class="text-xs font-medium tracking-wide text-arena-faint uppercase"
                >
                    {{ tournament.format_label }}
                </p>
                <h2
                    class="font-display text-lg leading-tight font-semibold group-hover:text-arena-accent"
                >
                    {{ tournament.name }}
                </h2>
            </div>
            <StatusBadge
                :label="tournament.status_label"
                :badge-class="tournament.status_badge"
            />
        </div>

        <p class="line-clamp-2 text-sm text-arena-muted">
            {{ tournament.description }}
        </p>

        <dl class="mt-auto grid grid-cols-2 gap-3 text-sm">
            <div class="flex items-center gap-2 text-arena-muted">
                <CalendarDays
                    class="size-4 text-arena-faint"
                    aria-hidden="true"
                />
                <span>{{ formatDate(tournament.start_date) }}</span>
            </div>
            <div class="flex items-center gap-2 text-arena-muted">
                <MapPin class="size-4 text-arena-faint" aria-hidden="true" />
                <span>{{ tournament.city ?? 'Online' }}</span>
            </div>
            <div class="flex items-center gap-2 text-arena-muted">
                <Trophy class="size-4 text-arena-faint" aria-hidden="true" />
                <span>{{ formatCurrency(tournament.prize_pool) }}</span>
            </div>
            <div class="text-right text-arena-muted">
                <span class="font-semibold text-arena-ink">
                    {{ tournament.approved_registrations_count ?? 0 }}
                </span>
                / {{ tournament.max_teams }} tim
            </div>
        </dl>
    </Link>
</template>
