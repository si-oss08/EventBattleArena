<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft } from '@lucide/vue';
import PageHeader from '@/components/arena/PageHeader.vue';
import TournamentForm from '@/components/arena/TournamentForm.vue';
import { index as tournamentsIndex } from '@/routes/admin/tournaments';
import { store } from '@/routes/admin/tournaments';

defineProps<{
    formats: { value: string; label: string }[];
    statuses: { value: string; label: string }[];
}>();
</script>

<template>
    <Head title="Buat Turnamen" />

    <div class="max-w-4xl space-y-6 p-4 md:p-6">
        <Link
            :href="tournamentsIndex()"
            class="inline-flex items-center gap-1 text-sm text-arena-muted hover:text-arena-accent"
        >
            <ArrowLeft class="size-4" aria-hidden="true" />
            Kembali ke daftar turnamen
        </Link>

        <PageHeader
            eyebrow="Turnamen Baru"
            title="Buat Turnamen"
            description="Lengkapi data turnamen. Status draf menyembunyikan turnamen dari halaman publik."
        />

        <div class="arena-panel p-6">
            <TournamentForm
                :form="store.form()"
                :formats="formats"
                :statuses="statuses"
            />
        </div>
    </div>
</template>
