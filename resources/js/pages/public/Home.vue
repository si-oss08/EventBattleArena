<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ArrowRight, Radio, Swords, Trophy, Users } from '@lucide/vue';
import TournamentCard from '@/components/arena/TournamentCard.vue';
import { formatDate, formatNumber } from '@/lib/format';
import { dashboard, register } from '@/routes';
import {
    bracket as tournamentBracket,
    index as tournamentsIndex,
} from '@/routes/tournaments';
import type { User } from '@/types';

type Tournament = {
    slug: string;
    name: string;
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

type Announcement = {
    id: number;
    title: string;
    body: string;
    published_at: string | null;
    tournament?: { name: string; slug: string } | null;
};

defineProps<{
    stats: {
        tournaments: number;
        teams: number;
        matches: number;
        registrations: number;
    };
    featured: Tournament[];
    ongoing: Tournament[];
    announcements: Announcement[];
    statusLabels: unknown;
}>();

const page = usePage();
const isAuthenticated = Boolean(page.props.auth?.user as User | undefined);
</script>

<template>
    <Head title="Beranda" />

    <section class="relative overflow-hidden border-b border-arena-line">
        <div
            class="arena-grid absolute inset-0 opacity-60"
            aria-hidden="true"
        />
        <div class="arena-container relative py-16 md:py-24">
            <div
                class="grid gap-10 lg:grid-cols-[1.15fr_0.85fr] lg:items-center"
            >
                <div class="space-y-6">
                    <p class="arena-eyebrow">Arena Mobile Legends Indonesia</p>
                    <h1
                        class="max-w-2xl text-4xl leading-tight font-bold md:text-5xl"
                    >
                        Turnamen MLBB,
                        <span class="text-arena-accent">satu arena</span>
                        untuk tim dan penyelenggara.
                    </h1>
                    <p class="max-w-xl text-base text-arena-muted">
                        BattleArena mengelola pendaftaran tim, verifikasi
                        roster, bracket otomatis, jadwal pertandingan, hasil,
                        klasemen, hingga laporan turnamen dalam satu platform.
                    </p>
                    <div class="flex flex-wrap gap-3">
                        <Link
                            :href="tournamentsIndex()"
                            class="inline-flex h-11 items-center gap-2 rounded-md bg-arena-accent px-5 text-sm font-semibold text-arena-canvas transition-colors hover:bg-arena-accent-hover"
                        >
                            Lihat Turnamen
                            <ArrowRight class="size-4" aria-hidden="true" />
                        </Link>
                        <Link
                            v-if="!isAuthenticated"
                            :href="register()"
                            class="inline-flex h-11 items-center gap-2 rounded-md border border-arena-line-strong px-5 text-sm font-medium text-arena-ink transition-colors hover:border-arena-accent hover:text-arena-accent"
                        >
                            Daftar Akun
                        </Link>
                        <Link
                            v-else
                            :href="dashboard()"
                            class="inline-flex h-11 items-center gap-2 rounded-md border border-arena-line-strong px-5 text-sm font-medium text-arena-ink transition-colors hover:border-arena-accent hover:text-arena-accent"
                        >
                            Buka Dasbor
                        </Link>
                    </div>
                    <dl
                        class="grid max-w-lg grid-cols-3 gap-4 border-t border-arena-line pt-6"
                    >
                        <div>
                            <dt
                                class="text-xs tracking-wide text-arena-faint uppercase"
                            >
                                Turnamen
                            </dt>
                            <dd
                                class="font-display text-2xl font-bold text-arena-ink"
                            >
                                {{ formatNumber(stats.tournaments) }}
                            </dd>
                        </div>
                        <div>
                            <dt
                                class="text-xs tracking-wide text-arena-faint uppercase"
                            >
                                Tim terdaftar
                            </dt>
                            <dd
                                class="font-display text-2xl font-bold text-arena-ink"
                            >
                                {{ formatNumber(stats.teams) }}
                            </dd>
                        </div>
                        <div>
                            <dt
                                class="text-xs tracking-wide text-arena-faint uppercase"
                            >
                                Pertandingan
                            </dt>
                            <dd
                                class="font-display text-2xl font-bold text-arena-ink"
                            >
                                {{ formatNumber(stats.matches) }}
                            </dd>
                        </div>
                    </dl>
                </div>

                <aside class="arena-panel relative overflow-hidden p-6">
                    <div class="flex items-center justify-between">
                        <p class="arena-eyebrow">Arena Langsung</p>
                        <span
                            class="inline-flex items-center gap-2 rounded-full border border-arena-accent/40 bg-arena-accent/10 px-3 py-1 text-xs font-semibold text-arena-accent"
                        >
                            <Radio class="size-3" aria-hidden="true" />
                            Berlangsung
                        </span>
                    </div>

                    <div v-if="ongoing.length" class="mt-5 space-y-4">
                        <div
                            v-for="tournament in ongoing"
                            :key="tournament.slug"
                            class="border-b border-arena-line pb-4 last:border-0 last:pb-0"
                        >
                            <p class="font-display text-lg font-semibold">
                                {{ tournament.name }}
                            </p>
                            <p class="mt-1 text-xs text-arena-muted">
                                {{ tournament.format_label }} · mulai
                                {{ formatDate(tournament.start_date) }}
                            </p>
                            <Link
                                :href="tournamentBracket(tournament.slug)"
                                class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-arena-accent hover:underline"
                            >
                                Lihat bracket
                                <ArrowRight class="size-3" aria-hidden="true" />
                            </Link>
                        </div>
                    </div>
                    <p v-else class="mt-5 text-sm text-arena-muted">
                        Belum ada turnamen yang sedang berlangsung. Pantau
                        halaman turnamen untuk jadwal terbaru.
                    </p>

                    <div
                        class="mt-6 grid grid-cols-3 gap-3 border-t border-arena-line pt-5 text-center"
                    >
                        <div>
                            <Swords
                                class="mx-auto size-4 text-arena-faint"
                                aria-hidden="true"
                            />
                            <p class="mt-1 font-display text-lg font-bold">
                                {{ formatNumber(stats.matches) }}
                            </p>
                            <p class="text-xs text-arena-faint">Selesai</p>
                        </div>
                        <div>
                            <Users
                                class="mx-auto size-4 text-arena-faint"
                                aria-hidden="true"
                            />
                            <p class="mt-1 font-display text-lg font-bold">
                                {{ formatNumber(stats.registrations) }}
                            </p>
                            <p class="text-xs text-arena-faint">Disetujui</p>
                        </div>
                        <div>
                            <Trophy
                                class="mx-auto size-4 text-arena-faint"
                                aria-hidden="true"
                            />
                            <p class="mt-1 font-display text-lg font-bold">
                                {{ formatNumber(stats.tournaments) }}
                            </p>
                            <p class="text-xs text-arena-faint">Turnamen</p>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <section class="arena-container py-14">
        <div
            class="mb-6 flex flex-col gap-2 md:flex-row md:items-end md:justify-between"
        >
            <div>
                <p class="arena-eyebrow">Sorotan</p>
                <h2 class="mt-1 text-2xl font-bold">Turnamen terbaru</h2>
            </div>
            <Link
                :href="tournamentsIndex()"
                class="inline-flex items-center gap-1 text-sm font-semibold text-arena-accent hover:underline"
            >
                Semua turnamen
                <ArrowRight class="size-4" aria-hidden="true" />
            </Link>
        </div>

        <div
            v-if="featured.length"
            class="grid gap-5 md:grid-cols-2 lg:grid-cols-3"
        >
            <TournamentCard
                v-for="tournament in featured"
                :key="tournament.slug"
                :tournament="tournament"
            />
        </div>
        <div
            v-else
            class="arena-panel p-8 text-center text-sm text-arena-muted"
        >
            Belum ada turnamen yang dipublikasikan.
        </div>
    </section>

    <section class="border-y border-arena-line bg-arena-surface">
        <div
            class="arena-container grid gap-8 py-14 lg:grid-cols-[0.9fr_1.1fr]"
        >
            <div>
                <p class="arena-eyebrow">Informasi</p>
                <h2 class="mt-1 text-2xl font-bold">Pengumuman terbaru</h2>
                <p class="mt-3 max-w-md text-sm text-arena-muted">
                    Perubahan jadwal, pembukaan pendaftaran, dan informasi
                    penting dari penyelenggara akan tampil di sini.
                </p>
            </div>

            <div class="space-y-3">
                <article
                    v-for="announcement in announcements"
                    :key="announcement.id"
                    class="arena-panel p-5"
                >
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="font-display text-base font-semibold">
                            {{ announcement.title }}
                        </h3>
                        <span
                            v-if="announcement.tournament"
                            class="rounded-sm border border-arena-line-strong px-2 py-0.5 text-xs text-arena-muted"
                        >
                            {{ announcement.tournament.name }}
                        </span>
                    </div>
                    <p class="mt-2 line-clamp-2 text-sm text-arena-muted">
                        {{ announcement.body }}
                    </p>
                    <p class="mt-3 text-xs text-arena-faint">
                        {{ formatDate(announcement.published_at) }}
                    </p>
                </article>
                <p
                    v-if="!announcements.length"
                    class="text-sm text-arena-muted"
                >
                    Belum ada pengumuman.
                </p>
            </div>
        </div>
    </section>

    <section class="arena-container py-14">
        <div
            class="arena-panel flex flex-col items-start justify-between gap-6 p-8 md:flex-row md:items-center"
        >
            <div class="space-y-2">
                <p class="arena-eyebrow">Siap bertanding?</p>
                <h2 class="text-2xl font-bold">
                    Bangun tim, lengkapi roster, lalu daftar turnamen.
                </h2>
                <p class="max-w-2xl text-sm text-arena-muted">
                    Satu akun dapat membuat tim, mengelola lima anggota roster,
                    dan memantau status verifikasi pendaftaran secara langsung.
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                <Link
                    :href="register()"
                    class="inline-flex h-11 items-center rounded-md bg-arena-accent px-5 text-sm font-semibold text-arena-canvas transition-colors hover:bg-arena-accent-hover"
                >
                    Daftar Sekarang
                </Link>
                <Link
                    :href="tournamentsIndex()"
                    class="inline-flex h-11 items-center rounded-md border border-arena-line-strong px-5 text-sm font-medium text-arena-ink transition-colors hover:border-arena-accent hover:text-arena-accent"
                >
                    Lihat Turnamen
                </Link>
            </div>
        </div>
    </section>
</template>
