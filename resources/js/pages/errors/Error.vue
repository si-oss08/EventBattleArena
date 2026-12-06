<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, ShieldAlert } from '@lucide/vue';
import { home } from '@/routes';

const props = defineProps<{
    status: number;
    message?: string;
}>();

const titles: Record<number, string> = {
    403: 'Akses ditolak',
    404: 'Halaman tidak ditemukan',
    419: 'Sesi kedaluwarsa',
    429: 'Terlalu banyak permintaan',
    500: 'Terjadi kesalahan server',
};

const title = titles[props.status] ?? 'Terjadi kesalahan';
</script>

<template>
    <Head :title="title" />

    <div
        class="arena-container flex min-h-[70vh] items-center justify-center py-16"
    >
        <div class="arena-panel max-w-lg p-8 text-center">
            <span
                class="mx-auto flex size-14 items-center justify-center rounded-full border border-arena-danger/40 bg-arena-danger/10 text-arena-danger"
            >
                <ShieldAlert class="size-7" aria-hidden="true" />
            </span>
            <p class="mt-5 font-display text-5xl font-bold text-arena-accent">
                {{ status }}
            </p>
            <h1 class="mt-2 text-xl font-bold">{{ title }}</h1>
            <p class="mt-3 text-sm text-arena-muted">
                {{
                    message ?? 'Permintaan Anda tidak dapat diproses saat ini.'
                }}
            </p>
            <Link
                :href="home()"
                class="mt-6 inline-flex h-10 items-center gap-2 rounded-md bg-arena-accent px-5 text-sm font-semibold text-arena-canvas transition-colors hover:bg-arena-accent-hover"
            >
                <ArrowLeft class="size-4" aria-hidden="true" />
                Kembali ke Beranda
            </Link>
        </div>
    </div>
</template>
