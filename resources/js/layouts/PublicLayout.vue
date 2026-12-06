<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { Toaster } from '@/components/ui/sonner';
import { dashboard, home, login, register } from '@/routes';
import { index as tournamentsIndex } from '@/routes/tournaments';
import type { User } from '@/types';

const page = usePage();
const user = page.props.auth?.user as User | undefined;
</script>

<template>
    <div class="flex min-h-svh flex-col bg-background">
        <header
            class="sticky top-0 z-40 border-b border-arena-line bg-arena-canvas"
        >
            <div
                class="arena-container flex h-16 items-center justify-between gap-4"
            >
                <Link :href="home()" class="flex items-center gap-3">
                    <span
                        class="flex size-9 items-center justify-center rounded-md bg-arena-accent text-arena-canvas"
                    >
                        <AppLogoIcon class="size-5 fill-current" />
                    </span>
                    <span class="font-display text-xl font-bold tracking-wide">
                        BATTLE<span class="text-arena-accent">ARENA</span>
                    </span>
                </Link>

                <nav class="hidden items-center gap-6 md:flex">
                    <Link
                        :href="home()"
                        class="text-sm font-medium text-arena-muted transition-colors hover:text-arena-ink"
                    >
                        Beranda
                    </Link>
                    <Link
                        :href="tournamentsIndex()"
                        class="text-sm font-medium text-arena-muted transition-colors hover:text-arena-ink"
                    >
                        Turnamen
                    </Link>
                </nav>

                <div class="flex items-center gap-2">
                    <template v-if="user">
                        <Link
                            :href="dashboard()"
                            class="inline-flex h-9 items-center rounded-md bg-arena-accent px-4 text-sm font-semibold text-arena-canvas transition-colors hover:bg-arena-accent-hover"
                        >
                            Dasbor
                        </Link>
                    </template>
                    <template v-else>
                        <Link
                            :href="login()"
                            class="inline-flex h-9 items-center rounded-md border border-arena-line-strong px-4 text-sm font-medium text-arena-ink transition-colors hover:border-arena-accent hover:text-arena-accent"
                        >
                            Masuk
                        </Link>
                        <Link
                            :href="register()"
                            class="inline-flex h-9 items-center rounded-md bg-arena-accent px-4 text-sm font-semibold text-arena-canvas transition-colors hover:bg-arena-accent-hover"
                        >
                            Daftar
                        </Link>
                    </template>
                </div>
            </div>

            <nav
                class="arena-container flex items-center gap-5 border-t border-arena-line py-3 md:hidden"
            >
                <Link
                    :href="home()"
                    class="text-sm font-medium text-arena-muted hover:text-arena-ink"
                >
                    Beranda
                </Link>
                <Link
                    :href="tournamentsIndex()"
                    class="text-sm font-medium text-arena-muted hover:text-arena-ink"
                >
                    Turnamen
                </Link>
            </nav>
        </header>

        <main class="flex-1">
            <slot />
        </main>

        <footer class="border-t border-arena-line bg-arena-surface">
            <div
                class="arena-container flex flex-col gap-6 py-10 md:flex-row md:items-center md:justify-between"
            >
                <div class="space-y-2">
                    <p class="font-display text-lg font-bold">
                        BATTLE<span class="text-arena-accent">ARENA</span>
                    </p>
                    <p class="max-w-md text-sm text-arena-muted">
                        Platform turnamen Mobile Legends: Bang Bang untuk
                        komunitas, kampus, dan penyelenggara esports.
                    </p>
                </div>
                <div class="flex flex-wrap gap-x-8 gap-y-2 text-sm">
                    <Link
                        :href="home()"
                        class="text-arena-muted hover:text-arena-ink"
                        >Beranda</Link
                    >
                    <Link
                        :href="tournamentsIndex()"
                        class="text-arena-muted hover:text-arena-ink"
                        >Turnamen</Link
                    >
                    <Link
                        :href="login()"
                        class="text-arena-muted hover:text-arena-ink"
                        >Masuk</Link
                    >
                </div>
            </div>
            <div class="border-t border-arena-line">
                <div class="arena-container py-4 text-xs text-arena-faint">
                    © 2026 BattleArena. Seluruh hak cipta dilindungi.
                </div>
            </div>
        </footer>

        <Toaster />
    </div>
</template>
