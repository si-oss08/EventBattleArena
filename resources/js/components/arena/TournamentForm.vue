<script setup lang="ts">
import { Form, Link } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { dateInput } from '@/lib/format';
import { index as tournamentsIndex } from '@/routes/admin/tournaments';

type Option = { value: string; label: string };

type Tournament = {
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

defineProps<{
    form: Record<string, unknown>;
    formats: Option[];
    statuses: Option[];
    tournament?: Tournament;
}>();

const model = (value?: string | number | null): string | number | undefined =>
    value ?? undefined;
</script>

<template>
    <Form v-bind="form" v-slot="{ errors, processing }" class="space-y-5">
        <div class="grid gap-4 md:grid-cols-2">
            <div class="grid gap-2 md:col-span-2">
                <Label for="name">Nama turnamen</Label>
                <Input
                    id="name"
                    name="name"
                    required
                    maxlength="120"
                    :default-value="model(tournament?.name)"
                    placeholder="Contoh: MLBB National Championship 2026"
                />
                <InputError :message="errors.name" />
            </div>

            <div class="grid gap-2">
                <Label for="format">Format</Label>
                <select
                    id="format"
                    name="format"
                    class="h-9 w-full rounded-md border border-input bg-transparent px-3 text-sm outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                    :value="tournament?.format ?? formats[0]?.value"
                >
                    <option
                        v-for="option in formats"
                        :key="option.value"
                        :value="option.value"
                    >
                        {{ option.label }}
                    </option>
                </select>
                <InputError :message="errors.format" />
            </div>

            <div class="grid gap-2">
                <Label for="status">Status</Label>
                <select
                    id="status"
                    name="status"
                    class="h-9 w-full rounded-md border border-input bg-transparent px-3 text-sm outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                    :value="tournament?.status ?? 'draft'"
                >
                    <option
                        v-for="option in statuses"
                        :key="option.value"
                        :value="option.value"
                    >
                        {{ option.label }}
                    </option>
                </select>
                <InputError :message="errors.status" />
            </div>

            <div class="grid gap-2 md:col-span-2">
                <Label for="description">Deskripsi</Label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    required
                    maxlength="3000"
                    class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                    :value="tournament?.description ?? ''"
                    placeholder="Jelaskan tujuan, peserta, dan gambaran umum turnamen"
                />
                <InputError :message="errors.description" />
            </div>

            <div class="grid gap-2">
                <Label for="registration_start">Pendaftaran dibuka</Label>
                <Input
                    id="registration_start"
                    name="registration_start"
                    type="date"
                    required
                    :default-value="dateInput(tournament?.registration_start)"
                />
                <InputError :message="errors.registration_start" />
            </div>

            <div class="grid gap-2">
                <Label for="registration_end">Pendaftaran ditutup</Label>
                <Input
                    id="registration_end"
                    name="registration_end"
                    type="date"
                    required
                    :default-value="dateInput(tournament?.registration_end)"
                />
                <InputError :message="errors.registration_end" />
            </div>

            <div class="grid gap-2">
                <Label for="start_date">Mulai turnamen</Label>
                <Input
                    id="start_date"
                    name="start_date"
                    type="date"
                    required
                    :default-value="dateInput(tournament?.start_date)"
                />
                <InputError :message="errors.start_date" />
            </div>

            <div class="grid gap-2">
                <Label for="end_date">Selesai turnamen</Label>
                <Input
                    id="end_date"
                    name="end_date"
                    type="date"
                    required
                    :default-value="dateInput(tournament?.end_date)"
                />
                <InputError :message="errors.end_date" />
            </div>

            <div class="grid gap-2">
                <Label for="max_teams">Kuota tim</Label>
                <Input
                    id="max_teams"
                    name="max_teams"
                    type="number"
                    min="2"
                    max="64"
                    required
                    :default-value="model(tournament?.max_teams ?? 8)"
                />
                <InputError :message="errors.max_teams" />
            </div>

            <div class="grid gap-2">
                <Label for="prize_pool">Total hadiah (Rp)</Label>
                <Input
                    id="prize_pool"
                    name="prize_pool"
                    type="number"
                    min="0"
                    step="1000"
                    required
                    :default-value="model(tournament?.prize_pool ?? 0)"
                />
                <InputError :message="errors.prize_pool" />
            </div>

            <div class="grid gap-2 md:col-span-2">
                <Label for="rules">Peraturan turnamen</Label>
                <textarea
                    id="rules"
                    name="rules"
                    rows="4"
                    maxlength="3000"
                    class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                    :value="tournament?.rules ?? ''"
                    placeholder="Tuliskan peraturan penting yang harus dipatuhi peserta"
                />
                <InputError :message="errors.rules" />
            </div>
        </div>

        <div class="flex justify-end gap-2 border-t border-arena-line pt-5">
            <Link
                :href="tournamentsIndex()"
                class="inline-flex h-9 items-center rounded-md border border-arena-line-strong px-4 text-sm font-medium hover:border-arena-accent hover:text-arena-accent"
            >
                Batal
            </Link>
            <Button type="submit" :disabled="processing">
                <Spinner v-if="processing" />
                Simpan Turnamen
            </Button>
        </div>
    </Form>
</template>
