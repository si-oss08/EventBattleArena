<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { CalendarDays, ChevronRight, Trophy, Users } from '@lucide/vue';
import EmptyState from '@/components/arena/EmptyState.vue';
import StatusBadge from '@/components/arena/StatusBadge.vue';
import { Button } from '@/components/ui/button';
import { formatCurrency, formatDate } from '@/lib/format';
import { login } from '@/routes';
import {
    store as registrationStore,
    index as registrationsIndex,
} from '@/routes/peserta/registrations';
import { create as teamCreate, edit as teamEdit } from '@/routes/peserta/teams';
import {
    bracket as tournamentBracket,
    index as tournamentsIndex,
    standings as tournamentStandings,
} from '@/routes/tournaments';
import type { User } from '@/types';

type Team = {
    id: number;
    name: string;
    slug: string;
    city: string;
    members: { id: number; name: string; nickname: string }[];
};

type Registration = {
    id: number;
    status_label: string;
    status_badge: string;
    note: string | null;
};

const props = defineProps<{
    tournament: {
        id: number;
        slug: string;
        name: string;
        description: string;
        rules: string | null;
        format_label: string;
        status_label: string;
        status_badge: string;
        registration_start: string;
        registration_end: string;
        start_date: string;
        end_date: string;
        max_teams: number;
        prize_pool: string | number;
    };
    teams: Team[];
    announcements: {
        id: number;
        title: string;
        body: string;
        published_at: string | null;
    }[];
    myTeam: {
        id: number;
        slug: string;
        name: string;
        members_count: number;
    } | null;
    registration: Registration | null;
    canRegister: boolean;
}>();

const page = usePage();
const user = page.props.auth?.user as User | undefined;

function register(): void {
    if (!props.myTeam) {
        return;
    }

    router.post(
        registrationStore.url(),
        {
            tournament_id: props.tournament.id,
            team_id: props.myTeam.id,
        },
        { preserveScroll: true },
    );
}
</script>

<template>
    <Head :title="tournament.name" />

    <div class="arena-container space-y-8 py-10">
        <nav class="flex items-center gap-2 text-xs text-arena-faint">
            <Link :href="tournamentsIndex()" class="hover:text-arena-accent"
                >Turnamen</Link
            >
            <ChevronRight class="size-3" aria-hidden="true" />
            <span class="text-arena-muted">{{ tournament.name }}</span>
        </nav>

        <section class="grid gap-6 lg:grid-cols-[1.5fr_0.9fr]">
            <div class="arena-panel space-y-5 p-6">
                <div class="flex flex-wrap items-center gap-3">
                    <StatusBadge
                        :label="tournament.status_label"
                        :badge-class="tournament.status_badge"
                    />
                    <span
                        class="text-xs font-medium tracking-wide text-arena-faint uppercase"
                    >
                        {{ tournament.format_label }}
                    </span>
                </div>

                <h1 class="text-3xl leading-tight font-bold md:text-4xl">
                    {{ tournament.name }}
                </h1>
                <p class="text-sm leading-relaxed text-arena-muted">
                    {{ tournament.description }}
                </p>

                <dl
                    class="grid gap-4 border-t border-arena-line pt-5 sm:grid-cols-2"
                >
                    <div class="flex items-start gap-3">
                        <CalendarDays
                            class="mt-0.5 size-4 text-arena-accent"
                            aria-hidden="true"
                        />
                        <div>
                            <dt class="text-xs text-arena-faint">
                                Jadwal turnamen
                            </dt>
                            <dd class="text-sm">
                                {{ formatDate(tournament.start_date) }} –
                                {{ formatDate(tournament.end_date) }}
                            </dd>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <Trophy
                            class="mt-0.5 size-4 text-arena-accent"
                            aria-hidden="true"
                        />
                        <div>
                            <dt class="text-xs text-arena-faint">
                                Total hadiah
                            </dt>
                            <dd class="font-display text-base font-semibold">
                                {{ formatCurrency(tournament.prize_pool) }}
                            </dd>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <Users
                            class="mt-0.5 size-4 text-arena-accent"
                            aria-hidden="true"
                        />
                        <div>
                            <dt class="text-xs text-arena-faint">
                                Peserta terverifikasi
                            </dt>
                            <dd class="text-sm">
                                {{ teams.length }} /
                                {{ tournament.max_teams }} tim
                            </dd>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <CalendarDays
                            class="mt-0.5 size-4 text-arena-accent"
                            aria-hidden="true"
                        />
                        <div>
                            <dt class="text-xs text-arena-faint">
                                Periode pendaftaran
                            </dt>
                            <dd class="text-sm">
                                {{ formatDate(tournament.registration_start) }}
                                –
                                {{ formatDate(tournament.registration_end) }}
                            </dd>
                        </div>
                    </div>
                </dl>

                <div
                    class="flex flex-wrap gap-2 border-t border-arena-line pt-5"
                >
                    <Link
                        :href="tournamentBracket(tournament.slug)"
                        class="inline-flex h-9 items-center rounded-md border border-arena-line-strong px-4 text-sm font-medium text-arena-ink transition-colors hover:border-arena-accent hover:text-arena-accent"
                    >
                        Lihat Bracket
                    </Link>
                    <Link
                        :href="tournamentStandings(tournament.slug)"
                        class="inline-flex h-9 items-center rounded-md border border-arena-line-strong px-4 text-sm font-medium text-arena-ink transition-colors hover:border-arena-accent hover:text-arena-accent"
                    >
                        Lihat Klasemen
                    </Link>
                </div>
            </div>

            <aside class="arena-panel flex flex-col gap-4 p-6">
                <h2 class="font-display text-lg font-semibold">Pendaftaran</h2>

                <template v-if="!user">
                    <p class="text-sm text-arena-muted">
                        Masuk dengan akun kapten untuk mendaftarkan tim pada
                        turnamen ini.
                    </p>
                    <Link
                        :href="login()"
                        class="inline-flex h-10 items-center justify-center rounded-md bg-arena-accent px-4 text-sm font-semibold text-arena-canvas hover:bg-arena-accent-hover"
                    >
                        Masuk untuk Mendaftar
                    </Link>
                </template>

                <template v-else-if="registration">
                    <StatusBadge
                        :label="registration.status_label"
                        :badge-class="registration.status_badge"
                    />
                    <p class="text-sm text-arena-muted">
                        Tim
                        <strong class="text-arena-ink">{{
                            myTeam?.name
                        }}</strong>
                        sudah mengirim pendaftaran. Status saat ini:
                        {{ registration.status_label.toLowerCase() }}.
                    </p>
                    <p
                        v-if="registration.note"
                        class="rounded-sm border border-arena-danger/30 bg-arena-danger/10 p-3 text-xs text-arena-danger"
                    >
                        Catatan admin: {{ registration.note }}
                    </p>
                    <Link
                        :href="registrationsIndex()"
                        class="text-sm font-semibold text-arena-accent hover:underline"
                    >
                        Buka halaman pendaftaran saya
                    </Link>
                </template>

                <template v-else-if="!myTeam">
                    <p class="text-sm text-arena-muted">
                        Anda belum membuat tim. Buat tim terlebih dahulu,
                        lengkapi roster minimal lima anggota, lalu kembali ke
                        halaman ini.
                    </p>
                    <Link
                        :href="teamCreate()"
                        class="inline-flex h-10 items-center justify-center rounded-md bg-arena-accent px-4 text-sm font-semibold text-arena-canvas hover:bg-arena-accent-hover"
                    >
                        Buat Tim
                    </Link>
                </template>

                <template v-else-if="canRegister">
                    <p class="text-sm text-arena-muted">
                        Tim
                        <strong class="text-arena-ink">{{
                            myTeam.name
                        }}</strong>
                        memenuhi syarat untuk mendaftar. Pastikan data roster
                        sudah benar sebelum mengirim.
                    </p>
                    <Button class="w-full" @click="register">
                        Daftarkan Tim Saya
                    </Button>
                </template>

                <template v-else>
                    <p class="text-sm text-arena-muted">
                        Pendaftaran belum dapat dilakukan. Periksa periode
                        pendaftaran, kuota turnamen, dan jumlah anggota roster
                        (minimal 5).
                    </p>
                    <Link
                        :href="teamEdit(myTeam.slug)"
                        class="text-sm font-semibold text-arena-accent hover:underline"
                    >
                        Kelola roster tim ({{ myTeam.members_count }} anggota)
                    </Link>
                </template>

                <div
                    v-if="tournament.rules"
                    class="border-t border-arena-line pt-4"
                >
                    <h3 class="text-sm font-semibold">Peraturan singkat</h3>
                    <p
                        class="mt-2 text-xs leading-relaxed whitespace-pre-line text-arena-muted"
                    >
                        {{ tournament.rules }}
                    </p>
                </div>
            </aside>
        </section>

        <section class="space-y-4">
            <h2 class="text-xl font-bold">Tim Peserta</h2>
            <div
                v-if="teams.length"
                class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4"
            >
                <article
                    v-for="team in teams"
                    :key="team.id"
                    class="arena-panel p-4"
                >
                    <p class="font-display text-base font-semibold">
                        {{ team.name }}
                    </p>
                    <p class="text-xs text-arena-muted">{{ team.city }}</p>
                    <p class="mt-2 text-xs text-arena-faint">
                        {{ team.members.length }} anggota roster
                    </p>
                </article>
            </div>
            <EmptyState
                v-else
                title="Belum ada tim terverifikasi"
                description="Tim yang disetujui administrator akan muncul di bagian ini."
            />
        </section>

        <section class="space-y-4">
            <h2 class="text-xl font-bold">Pengumuman Turnamen</h2>
            <div v-if="announcements.length" class="space-y-3">
                <article
                    v-for="announcement in announcements"
                    :key="announcement.id"
                    class="arena-panel p-5"
                >
                    <h3 class="font-display text-base font-semibold">
                        {{ announcement.title }}
                    </h3>
                    <p
                        class="mt-2 text-sm whitespace-pre-line text-arena-muted"
                    >
                        {{ announcement.body }}
                    </p>
                    <p class="mt-3 text-xs text-arena-faint">
                        {{ formatDate(announcement.published_at) }}
                    </p>
                </article>
            </div>
            <EmptyState
                v-else
                title="Belum ada pengumuman"
                description="Informasi terbaru dari penyelenggara akan tampil di sini."
            />
        </section>
    </div>
</template>
