<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ArrowRight, CalendarDays, Plus, Users } from '@lucide/vue';
import EmptyState from '@/components/arena/EmptyState.vue';
import PageHeader from '@/components/arena/PageHeader.vue';
import StatCard from '@/components/arena/StatCard.vue';
import StatusBadge from '@/components/arena/StatusBadge.vue';
import { formatDateTime } from '@/lib/format';
import { create as teamCreate, edit as teamEdit } from '@/routes/peserta/teams';
import { index as scheduleIndex } from '@/routes/peserta/schedule';
import type { User } from '@/types';

type MatchTeam = { id: number; name: string; slug: string } | null;

type Match = {
    id: number;
    tournament_id: number;
    team1_id: number | null;
    team2_id: number | null;
    team1_score: number | null;
    team2_score: number | null;
    winner_team_id: number | null;
    scheduled_at: string | null;
    status_label: string;
    status_badge: string;
    team1: MatchTeam;
    team2: MatchTeam;
    tournament: { name: string; slug: string };
};

const props = defineProps<{
    team: {
        id: number;
        name: string;
        slug: string;
        city: string;
        members: {
            id: number;
            name: string;
            nickname: string;
            role_label: string;
        }[];
        registrations: {
            id: number;
            status_label: string;
            status_badge: string;
            tournament: { name: string; slug: string } | null;
        }[];
    } | null;
    upcoming: Match[];
    results: Match[];
    stats: {
        members: number;
        registrations: { pending: number; approved: number; rejected: number };
        wins: number;
        played: number;
    };
}>();

const page = usePage();
const user = page.props.auth?.user as User | undefined;

function opponent(match: Match): string {
    if (!props.team) {
        return 'TBD';
    }

    return match.team1_id === props.team.id
        ? (match.team2?.name ?? 'TBD')
        : (match.team1?.name ?? 'TBD');
}

function isWin(match: Match): boolean {
    return props.team !== null && match.winner_team_id === props.team.id;
}
</script>

<template>
    <Head title="Dasbor Peserta" />

    <div class="space-y-6 p-4 md:p-6">
        <PageHeader
            eyebrow="Dasbor Peserta"
            :title="`Halo, ${user?.name ?? 'Peserta'}`"
            description="Pantau kondisi tim, status pendaftaran, dan jadwal pertandingan terdekat."
        >
            <template #actions>
                <Link
                    v-if="!team"
                    :href="teamCreate()"
                    class="inline-flex h-9 items-center gap-2 rounded-md bg-arena-accent px-4 text-sm font-semibold text-arena-canvas hover:bg-arena-accent-hover"
                >
                    <Plus class="size-4" aria-hidden="true" />
                    Buat Tim
                </Link>
                <Link
                    v-else
                    :href="teamEdit(team.slug)"
                    class="inline-flex h-9 items-center gap-2 rounded-md border border-arena-line-strong px-4 text-sm font-medium hover:border-arena-accent hover:text-arena-accent"
                >
                    Kelola Tim
                </Link>
            </template>
        </PageHeader>

        <template v-if="team">
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <StatCard
                    label="Anggota roster"
                    :value="stats.members"
                    hint="Minimal 5 untuk mendaftar"
                />
                <StatCard
                    label="Pendaftaran disetujui"
                    :value="stats.registrations.approved"
                    accent="accent"
                    :hint="`${stats.registrations.pending} menunggu verifikasi`"
                />
                <StatCard
                    label="Pertandingan selesai"
                    :value="stats.played"
                    hint="Dari seluruh turnamen"
                />
                <StatCard
                    label="Kemenangan"
                    :value="stats.wins"
                    accent="violet"
                    hint="Hasil pertandingan tim"
                />
            </div>

            <div class="grid gap-5 xl:grid-cols-[1.2fr_0.8fr]">
                <section class="arena-panel p-5">
                    <div
                        class="flex flex-wrap items-center justify-between gap-3"
                    >
                        <div>
                            <p class="arena-eyebrow">Tim Saya</p>
                            <h2 class="mt-1 font-display text-xl font-semibold">
                                {{ team.name }}
                            </h2>
                            <p class="text-sm text-arena-muted">
                                {{ team.city }}
                            </p>
                        </div>
                        <Link
                            :href="teamEdit(team.slug)"
                            class="text-sm font-semibold text-arena-accent hover:underline"
                        >
                            Ubah data tim
                        </Link>
                    </div>

                    <div class="mt-5 grid gap-2">
                        <div
                            v-for="member in team.members"
                            :key="member.id"
                            class="flex items-center justify-between gap-3 border-b border-arena-line py-2 text-sm last:border-0"
                        >
                            <div class="min-w-0">
                                <p class="truncate font-medium">
                                    {{ member.name }}
                                </p>
                                <p class="text-xs text-arena-muted">
                                    {{ member.nickname }}
                                </p>
                            </div>
                            <span class="text-xs text-arena-faint">{{
                                member.role_label
                            }}</span>
                        </div>
                    </div>

                    <div
                        class="mt-4 flex items-center gap-2 text-sm text-arena-muted"
                    >
                        <Users
                            class="size-4 text-arena-faint"
                            aria-hidden="true"
                        />
                        {{ team.members.length }} anggota terdaftar
                    </div>
                </section>

                <section class="arena-panel flex flex-col gap-4 p-5">
                    <div class="flex items-center justify-between">
                        <p class="arena-eyebrow">Pertandingan Berikutnya</p>
                        <CalendarDays
                            class="size-4 text-arena-faint"
                            aria-hidden="true"
                        />
                    </div>

                    <template v-if="upcoming.length">
                        <article
                            v-for="match in upcoming.slice(0, 3)"
                            :key="match.id"
                            class="border-b border-arena-line pb-3 last:border-0 last:pb-0"
                        >
                            <p class="text-xs text-arena-faint">
                                {{ match.tournament.name }}
                            </p>
                            <p
                                class="mt-1 font-display text-base font-semibold"
                            >
                                {{ team.name }} vs {{ opponent(match) }}
                            </p>
                            <p class="mt-1 text-xs text-arena-muted">
                                {{ formatDateTime(match.scheduled_at) }}
                            </p>
                        </article>
                        <Link
                            :href="scheduleIndex()"
                            class="mt-auto inline-flex items-center gap-1 text-sm font-semibold text-arena-accent hover:underline"
                        >
                            Lihat semua jadwal
                            <ArrowRight class="size-4" aria-hidden="true" />
                        </Link>
                    </template>
                    <p v-else class="text-sm text-arena-muted">
                        Belum ada pertandingan terjadwal untuk tim ini.
                    </p>
                </section>
            </div>

            <section class="space-y-3">
                <h2 class="text-xl font-bold">Status Pendaftaran</h2>
                <div
                    v-if="team.registrations.length"
                    class="arena-panel overflow-hidden"
                >
                    <div class="scrollbar-thin overflow-x-auto">
                        <table class="w-full min-w-[560px] text-sm">
                            <thead
                                class="bg-arena-surface-2 text-left text-xs tracking-wide text-arena-muted uppercase"
                            >
                                <tr>
                                    <th class="px-4 py-3">Turnamen</th>
                                    <th class="px-4 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="registration in team.registrations"
                                    :key="registration.id"
                                    class="border-t border-arena-line"
                                >
                                    <td class="px-4 py-3">
                                        {{
                                            registration.tournament?.name ??
                                            'Turnamen dihapus'
                                        }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <StatusBadge
                                            :label="registration.status_label"
                                            :badge-class="
                                                registration.status_badge
                                            "
                                        />
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <EmptyState
                    v-else
                    title="Belum ada pendaftaran"
                    description="Daftarkan tim ke turnamen yang sedang membuka pendaftaran."
                />
            </section>
        </template>

        <EmptyState
            v-else
            title="Anda belum memiliki tim"
            description="Buat tim terlebih dahulu, lalu lengkapi roster minimal lima anggota agar dapat mengikuti turnamen."
        >
            <Link
                :href="teamCreate()"
                class="inline-flex h-10 items-center gap-2 rounded-md bg-arena-accent px-4 text-sm font-semibold text-arena-canvas hover:bg-arena-accent-hover"
            >
                <Plus class="size-4" aria-hidden="true" />
                Buat Tim Sekarang
            </Link>
        </EmptyState>
    </div>
</template>
