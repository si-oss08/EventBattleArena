<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft } from '@lucide/vue';
import AnnouncementForm from '@/components/arena/AnnouncementForm.vue';
import PageHeader from '@/components/arena/PageHeader.vue';
import { index as announcementsIndex, store } from '@/routes/admin/announcements';

defineProps<{
    tournaments: { id: number; name: string; slug: string }[];
}>();
</script>

<template>
    <Head title="Buat Pengumuman" />

    <div class="max-w-3xl space-y-6 p-4 md:p-6">
        <Link
            :href="announcementsIndex()"
            class="inline-flex items-center gap-1 text-sm text-arena-muted hover:text-arena-accent"
        >
            <ArrowLeft class="size-4" aria-hidden="true" />
            Kembali ke pengumuman
        </Link>

        <PageHeader
            eyebrow="Pengumuman Baru"
            title="Buat Pengumuman"
            description="Bagikan jadwal, peraturan, dan informasi penting lainnya kepada peserta."
        />

        <div class="arena-panel p-6">
            <AnnouncementForm
                :form="store.form()"
                :tournaments="tournaments"
            />
        </div>
    </div>
</template>
