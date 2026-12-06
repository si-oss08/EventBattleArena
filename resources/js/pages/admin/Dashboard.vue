<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, ShieldCheck } from '@lucide/vue';
import ArenaChart from '@/components/arena/ArenaChart.vue';
import EmptyState from '@/components/arena/EmptyState.vue';
import PageHeader from '@/components/arena/PageHeader.vue';
import StatCard from '@/components/arena/StatCard.vue';
import StatusBadge from '@/components/arena/StatusBadge.vue';
import { dashboard as adminDashboard } from '@/routes/admin';
import { index as adminTournaments } from '@/routes/admin/tournaments';
import { index as adminRegistrations } from '@/routes/admin/registrations';
import { index as adminReports } from '@/routes/admin/reports';
import { formatDate } from '@/lib/format';
import { usePage } from '@inertiajs/vue3';
import type { User } from '@/types';

type Tournament = {
    slug: string;
    name: string;
    status_label: string;
    status_badge: string;
    start_date: string;
    approved_registrations_count?: number;
    max_teams: number;
};

defineProps<{
    stats: {
        tournaments: number;
        activeTournaments: number;
        teams: number;
        pendingRegistrations: number;
        completedMatches: number;
    };
    statusChart: { labels: string[]; data: number[] };
    registrationChart: { labels: string[]; data: number[] };
    pendingRegistrations: {
        id: number;
        created_at: string;
        team: { name: string; slug: string };
        tournament: { name: string; slug: string };
    }[];
    recentTournaments: Tournament[];
}>();

const page = usePage();
const user = page.props.auth?.user as User | undefined;
</script>

<template>
    <Head title="Dasbor Administrator" />

    <div class="space-y-6 p-4 md:p-6">
        <PageHeader
            eyebrow="Administrasi"
            :title="`Dasbor Administrator`"
            :description="`Selamat datang, ${user?.name ?? 'Admin'}. Pantau kondisi turnamen dan verifikasi pendaftaran terbaru.`"
        >
            <template #actions>
                <Link
                    :href="adminTournaments()"
                    class="inline-flex h-9 items-center gap-2 rounded-md bg-arena-accent px-4 text-sm font-semibold text-arena-canvas hover:bg-arena-accent-hover"
                >
                    Kelola Turnamen
                    <ArrowRight class="size-4" aria-hidden="true" />
                </Link>
            </template>
        </PageHeader>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <StatCard
                label="Total turnamen"
                :value="stats.tournaments"
                :hint="`${stats.activeTournaments} berlangsung`"
            />
            <StatCard
                label="Tim terdaftar"
                :value="stats.teams"
                accent="violet"
            />
            <StatCard
                label="Menunggu verifikasi"
                :value="stats.pendingRegistrations"
                accent="warning"
                hint="Perlu ditinjau"
            />
            <StatCard
                label="Pertandingan selesai"
                :value="stats.completedMatches"
                accent="accent"
            />
        </div>

        <div class="grid gap-5 xl:grid-cols-2">
            <section class="arena-panel p-5">
                <div class="mb-4">
                    <p class="arena-eyebrow">Statistik</p>
                    <h2 class="mt-1 font-display text-lg font-semibold">
                        Turnamen per Status
                    </h2>
                </div>
                <ArenaChart
                    type="bar"
                    :labels="statusChart.labels"
                    :data="statusChart.data"
                    :height="230"
                />
            </section>

            <section class="arena-panel p-5">
                <div class="mb-4">
                    <p class="arena-eyebrow">Tren</p>
                    <h2 class="mt-1 font-display text-lg font-semibold">
                        Pendaftaran Enam Bulan Terakhir
                    </h2>
                </div>
                <ArenaChart
                    type="line"
                    :labels="registrationChart.labels"
                    :data="registrationChart.data"
                    :height="230"
                />
            </section>
        </div>

        <div class="grid gap-5 xl:grid-cols-[1.1fr_0.9fr]">
            <section class="arena-panel overflow-hidden">
                <div
                    class="flex items-center justify-between border-b border-arena-line px-5 py-4"
                >
                    <h2 class="font-display text-lg font-semibold">
                        Turnamen Terbaru
                    </h2>
                    <Link
                        :href="adminTournaments()"
                        class="text-sm font-semibold text-arena-accent hover:underline"
                    >
                        Lihat semua
                    </Link>
                </div>
                <div class="scrollbar-thin overflow-x-auto">
                    <table class="w-full min-w-[560px] text-sm">
                        <thead
                            class="bg-arena-surface-2 text-left text-xs tracking-wide text-arena-muted uppercase"
                        >
                            <tr>
                                <th class="px-4 py-3">Turnamen</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Tim</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="tournament in recentTournaments"
                                :key="tournament.slug"
                                class="border-t border-arena-line"
                            >
                                <td class="px-4 py-3">
                                    <p class="font-medium">
                                        {{ tournament.name }}
                                    </p>
                                    <p class="text-xs text-arena-faint">
                                        {{ formatDate(tournament.start_date) }}
                                    </p>
                                </td>
                                <td class="px-4 py-3">
                                    <StatusBadge
                                        :label="tournament.status_label"
                                        :badge-class="tournament.status_badge"
                                    />
                                </td>
                                <td
                                    class="px-4 py-3 text-right text-arena-muted"
                                >
                                    {{
                                        tournament.approved_registrations_count ??
                                        0
                                    }}/{{ tournament.max_teams }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="arena-panel p-5">
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-lg font-semibold">
                        Perlu Verifikasi
                    </h2>
                    <Link
                        :href="adminRegistrations()"
                        class="text-sm font-semibold text-arena-accent hover:underline"
                    >
                        Buka verifikasi
                    </Link>
                </div>

                <div v-if="pendingRegistrations.length" class="mt-4 space-y-3">
                    <article
                        v-for="registration in pendingRegistrations"
                        :key="registration.id"
                        class="rounded-md border border-arena-line bg-arena-surface-2 p-3"
                    >
                        <p class="font-medium">{{ registration.team.name }}</p>
                        <p class="text-xs text-arena-muted">
                            {{ registration.tournament.name }}
                        </p>
                        <p class="mt-1 text-xs text-arena-faint">
                            Dikirim {{ formatDate(registration.created_at) }}
                        </p>
                    </article>
                </div>
                <EmptyState
                    v-else
                    title="Tidak ada pendaftaran menunggu"
                    description="Semua pendaftaran sudah diproses."
                >
                    <ShieldCheck
                        class="size-4 text-arena-accent"
                        aria-hidden="true"
                    />
                </EmptyState>
            </section>
        </div>

        <section
            class="arena-panel flex flex-col gap-4 p-5 md:flex-row md:items-center md:justify-between"
        >
            <div>
                <h2 class="font-display text-lg font-semibold">
                    Laporan Turnamen
                </h2>
                <p class="text-sm text-arena-muted">
                    Unduh rekap klasemen dan hasil pertandingan dalam format
                    CSV.
                </p>
            </div>
            <Link
                :href="adminReports()"
                class="inline-flex h-9 items-center rounded-md border border-arena-line-strong px-4 text-sm font-medium hover:border-arena-accent hover:text-arena-accent"
            >
                Buka Laporan
            </Link>
        </section>

        <p class="text-xs text-arena-faint">
            Dasbor aktif: {{ adminDashboard.url() }} · Data diperbarui otomatis
            setiap halaman dimuat.
        </p>
    </div>
</template>
