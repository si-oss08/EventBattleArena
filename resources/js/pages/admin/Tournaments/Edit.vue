<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft } from '@lucide/vue';
import PageHeader from '@/components/arena/PageHeader.vue';
import TournamentForm from '@/components/arena/TournamentForm.vue';
import { index as tournamentsIndex } from '@/routes/admin/tournaments';
import { update } from '@/routes/admin/tournaments';

defineProps<{
    tournament: {
        name: string;
        slug: string;
        description: string;
        format: string;
        status: string;
        registration_start: string;
        registration_end: string;
        start_date: string;
        end_date: string;
        max_teams: number;
        prize_pool: string | number;
        rules: string | null;
    };
    formats: { value: string; label: string }[];
    statuses: { value: string; label: string }[];
}>();
</script>

<template>
    <Head :title="`Edit ${tournament.name}`" />

    <div class="max-w-4xl space-y-6 p-4 md:p-6">
        <Link
            :href="tournamentsIndex()"
            class="inline-flex items-center gap-1 text-sm text-arena-muted hover:text-arena-accent"
        >
            <ArrowLeft class="size-4" aria-hidden="true" />
            Kembali ke daftar turnamen
        </Link>

        <PageHeader
            eyebrow="Edit Turnamen"
            :title="tournament.name"
            description="Perubahan status menentukan apakah turnamen tampil di publik dan dapat menerima pendaftaran."
        />

        <div class="arena-panel p-6">
            <TournamentForm
                :form="update.form({ tournament: tournament.slug })"
                :formats="formats"
                :statuses="statuses"
                :tournament="tournament"
            />
        </div>
    </div>
</template>
