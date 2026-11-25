<script setup lang="ts">
import { Form, Link } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { dateTimeInput } from '@/lib/format';
import { index as announcementsIndex } from '@/routes/admin/announcements';

type Announcement = {
    id: number;
    title: string;
    body: string;
    tournament_id: number | null;
    published_at: string | null;
};

defineProps<{
    form: Record<string, unknown>;
    tournaments: { id: number; name: string; slug: string }[];
    announcement?: Announcement;
}>();
</script>

<template>
    <Form v-bind="form" v-slot="{ errors, processing }" class="space-y-5">
        <div class="grid gap-2">
            <Label for="title">Judul pengumuman</Label>
            <Input
                id="title"
                name="title"
                required
                maxlength="150"
                :default-value="announcement?.title"
                placeholder="Contoh: Jadwal babak semifinal diperbarui"
            />
            <InputError :message="errors.title" />
        </div>

        <div class="grid gap-2">
            <Label for="tournament_id">Turnamen terkait (opsional)</Label>
            <select
                id="tournament_id"
                name="tournament_id"
                class="h-9 w-full rounded-md border border-input bg-transparent px-3 text-sm outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                :value="announcement?.tournament_id ?? ''"
            >
                <option value="">Pengumuman umum</option>
                <option
                    v-for="tournament in tournaments"
                    :key="tournament.id"
                    :value="tournament.id"
                >
                    {{ tournament.name }}
                </option>
            </select>
            <InputError :message="errors.tournament_id" />
        </div>

        <div class="grid gap-2">
            <Label for="published_at">Waktu publikasi</Label>
            <Input
                id="published_at"
                name="published_at"
                type="datetime-local"
                :default-value="dateTimeInput(announcement?.published_at)"
            />
            <p class="text-xs text-arena-muted">
                Kosongkan untuk publikasikan pengumuman segera.
            </p>
            <InputError :message="errors.published_at" />
        </div>

        <div class="grid gap-2">
            <Label for="body">Isi pengumuman</Label>
            <textarea
                id="body"
                name="body"
                rows="8"
                required
                maxlength="5000"
                class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                :value="announcement?.body ?? ''"
                placeholder="Tuliskan informasi lengkap untuk peserta"
            />
            <InputError :message="errors.body" />
        </div>

        <div class="flex justify-end gap-2 border-t border-arena-line pt-5">
            <Link
                :href="announcementsIndex()"
                class="inline-flex h-9 items-center rounded-md border border-arena-line-strong px-4 text-sm font-medium hover:border-arena-accent hover:text-arena-accent"
            >
                Batal
            </Link>
            <Button type="submit" :disabled="processing">
                <Spinner v-if="processing" />
                Simpan Pengumuman
            </Button>
        </div>
    </Form>
</template>
