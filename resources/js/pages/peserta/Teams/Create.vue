<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import { ArrowLeft } from '@lucide/vue';
import InputError from '@/components/InputError.vue';
import PageHeader from '@/components/arena/PageHeader.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { index as teamsIndex } from '@/routes/peserta/teams';
import { store } from '@/routes/peserta/teams';
</script>

<template>
    <Head title="Buat Tim" />

    <div class="max-w-3xl space-y-6 p-4 md:p-6">
        <Link
            :href="teamsIndex()"
            class="inline-flex items-center gap-1 text-sm text-arena-muted hover:text-arena-accent"
        >
            <ArrowLeft class="size-4" aria-hidden="true" />
            Kembali ke Tim Saya
        </Link>

        <PageHeader
            eyebrow="Tim Baru"
            title="Buat Tim"
            description="Isi identitas tim. Setelah tim dibuat, akun Anda otomatis menjadi kapten dan dapat mengelola roster."
        />

        <Form
            v-bind="store.form()"
            v-slot="{ errors, processing }"
            class="arena-panel space-y-5 p-6"
        >
            <div class="grid gap-2">
                <Label for="name">Nama tim</Label>
                <Input
                    id="name"
                    name="name"
                    required
                    maxlength="100"
                    placeholder="Contoh: Garuda Syndicate"
                />
                <InputError :message="errors.name" />
            </div>

            <div class="grid gap-2">
                <Label for="city">Kota</Label>
                <Input
                    id="city"
                    name="city"
                    required
                    maxlength="80"
                    placeholder="Contoh: Jakarta"
                />
                <InputError :message="errors.city" />
            </div>

            <div class="grid gap-2">
                <Label for="description">Deskripsi tim</Label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    maxlength="1000"
                    class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                    placeholder="Ceritakan singkat gaya bermain atau asal tim"
                />
                <InputError :message="errors.description" />
            </div>

            <div class="grid gap-2">
                <Label for="logo">Logo tim (opsional)</Label>
                <input
                    id="logo"
                    name="logo"
                    type="file"
                    accept="image/png,image/jpeg,image/webp"
                    class="block w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm file:mr-3 file:rounded-sm file:border-0 file:bg-arena-surface-2 file:px-3 file:py-1.5 file:text-sm file:text-arena-ink"
                />
                <p class="text-xs text-arena-muted">
                    Format JPG, PNG, atau WEBP. Maksimal 2 MB.
                </p>
                <InputError :message="errors.logo" />
            </div>

            <div class="flex justify-end gap-2 border-t border-arena-line pt-5">
                <Link
                    :href="teamsIndex()"
                    class="inline-flex h-9 items-center rounded-md border border-arena-line-strong px-4 text-sm font-medium hover:border-arena-accent hover:text-arena-accent"
                >
                    Batal
                </Link>
                <Button type="submit" :disabled="processing">
                    <Spinner v-if="processing" />
                    Simpan Tim
                </Button>
            </div>
        </Form>
    </div>
</template>
