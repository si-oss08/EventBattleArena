<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft } from '@lucide/vue';
import AnnouncementForm from '@/components/arena/AnnouncementForm.vue';
import PageHeader from '@/components/arena/PageHeader.vue';
import {
    index as announcementsIndex,
    update,
} from '@/routes/admin/announcements';

defineProps<{
    announcement: {
        id: number;
        title: string;
        body: string;
        tournament_id: number | null;
        published_at: string | null;
    };
    tournaments: { id: number; name: string; slug: string }[];
}>();
</script>

<template>
    <Head :title="`Edit ${announcement.title}`" />

    <div class="max-w-3xl space-y-6 p-4 md:p-6">
        <Link
            :href="announcementsIndex()"
            class="inline-flex items-center gap-1 text-sm text-arena-muted hover:text-arena-accent"
        >
            <ArrowLeft class="size-4" aria-hidden="true" />
            Kembali ke pengumuman
        </Link>

        <PageHeader
            eyebrow="Edit Pengumuman"
            :title="announcement.title"
            description="Perbarui judul, isi, atau waktu publikasi pengumuman."
        />

        <div class="arena-panel p-6">
            <AnnouncementForm
                :form="update.form({ announcement: announcement.id })"
                :tournaments="tournaments"
                :announcement="announcement"
            />
        </div>
    </div>
</template>
