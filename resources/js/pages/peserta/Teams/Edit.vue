<script setup lang="ts">
import { Form, Head, Link, router } from '@inertiajs/vue3';
import { ArrowLeft, Plus, Trash2 } from '@lucide/vue';
import InputError from '@/components/InputError.vue';
import PageHeader from '@/components/arena/PageHeader.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import {
    destroy as memberDestroy,
    store as memberStore,
    update as memberUpdate,
} from '@/routes/peserta/members';
import { index as teamsIndex, update } from '@/routes/peserta/teams';

type Member = {
    id: number;
    name: string;
    nickname: string;
    mlbb_id: string;
    role: string;
    role_label: string;
};

const props = defineProps<{
    team: {
        id: number;
        slug: string;
        name: string;
        city: string;
        description: string | null;
        logo_path: string | null;
        members: Member[];
    };
    roles: { value: string; label: string }[];
}>();

function removeMember(member: Member): void {
    if (!confirm(`Hapus ${member.name} dari roster tim?`)) {
        return;
    }

    router.delete(
        memberDestroy.url({ team: props.team.slug, member: member.id }),
        { preserveScroll: true },
    );
}
</script>

<template>
    <Head :title="`Kelola ${team.name}`" />

    <div class="space-y-6 p-4 md:p-6">
        <Link
            :href="teamsIndex()"
            class="inline-flex items-center gap-1 text-sm text-arena-muted hover:text-arena-accent"
        >
            <ArrowLeft class="size-4" aria-hidden="true" />
            Kembali ke Tim Saya
        </Link>

        <PageHeader
            eyebrow="Pengaturan Tim"
            :title="team.name"
            description="Perbarui identitas tim dan kelola roster pemain yang akan bertanding."
        />

        <div class="grid gap-6 xl:grid-cols-[1fr_1fr]">
            <section class="arena-panel p-6">
                <h2 class="font-display text-lg font-semibold">
                    Identitas Tim
                </h2>

                <Form
                    v-bind="update.form({ team: team.slug })"
                    v-slot="{ errors, processing }"
                    class="mt-4 space-y-4"
                >
                    <div class="grid gap-2">
                        <Label for="team-name">Nama tim</Label>
                        <Input
                            id="team-name"
                            name="name"
                            required
                            maxlength="100"
                            :default-value="team.name"
                        />
                        <InputError :message="errors.name" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="team-city">Kota</Label>
                        <Input
                            id="team-city"
                            name="city"
                            required
                            maxlength="80"
                            :default-value="team.city"
                        />
                        <InputError :message="errors.city" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="team-description">Deskripsi</Label>
                        <textarea
                            id="team-description"
                            name="description"
                            rows="4"
                            maxlength="1000"
                            class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                            :value="team.description ?? ''"
                        />
                        <InputError :message="errors.description" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="team-logo">Ganti logo (opsional)</Label>
                        <div class="flex items-center gap-4">
                            <div
                                class="flex size-14 items-center justify-center overflow-hidden rounded-md border border-arena-line-strong bg-arena-surface-2 font-display text-lg font-bold text-arena-accent"
                            >
                                <img
                                    v-if="team.logo_path"
                                    :src="`/storage/${team.logo_path}`"
                                    :alt="`Logo ${team.name}`"
                                    class="size-full object-cover"
                                />
                                <span v-else>{{
                                    team.name.slice(0, 2).toUpperCase()
                                }}</span>
                            </div>
                            <input
                                id="team-logo"
                                name="logo"
                                type="file"
                                accept="image/png,image/jpeg,image/webp"
                                class="block w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm file:mr-3 file:rounded-sm file:border-0 file:bg-arena-surface-2 file:px-3 file:py-1.5 file:text-sm file:text-arena-ink"
                            />
                        </div>
                        <InputError :message="errors.logo" />
                    </div>

                    <div
                        class="flex justify-end border-t border-arena-line pt-4"
                    >
                        <Button type="submit" :disabled="processing">
                            <Spinner v-if="processing" />
                            Simpan Perubahan
                        </Button>
                    </div>
                </Form>
            </section>

            <section class="arena-panel p-6">
                <h2 class="font-display text-lg font-semibold">
                    Tambah Anggota
                </h2>
                <p class="mt-1 text-sm text-arena-muted">
                    Roster minimal lima anggota. ID MLBB harus unik di dalam
                    tim.
                </p>

                <Form
                    v-bind="memberStore.form({ team: team.slug })"
                    v-slot="{ errors, processing }"
                    class="mt-4 space-y-4"
                    :reset-on-success="['name', 'nickname', 'mlbb_id']"
                >
                    <div class="grid gap-2 sm:grid-cols-2">
                        <div class="grid gap-2">
                            <Label for="member-name">Nama lengkap</Label>
                            <Input
                                id="member-name"
                                name="name"
                                required
                                maxlength="100"
                            />
                            <InputError :message="errors.name" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="member-nickname"
                                >Nama panggilan MLBB</Label
                            >
                            <Input
                                id="member-nickname"
                                name="nickname"
                                required
                                maxlength="60"
                            />
                            <InputError :message="errors.nickname" />
                        </div>
                    </div>

                    <div class="grid gap-2 sm:grid-cols-2">
                        <div class="grid gap-2">
                            <Label for="member-mlbb">ID MLBB</Label>
                            <Input
                                id="member-mlbb"
                                name="mlbb_id"
                                required
                                maxlength="30"
                            />
                            <InputError :message="errors.mlbb_id" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="member-role">Peran</Label>
                            <select
                                id="member-role"
                                name="role"
                                class="h-9 w-full rounded-md border border-input bg-transparent px-3 text-sm outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                            >
                                <option
                                    v-for="role in roles"
                                    :key="role.value"
                                    :value="role.value"
                                >
                                    {{ role.label }}
                                </option>
                            </select>
                            <InputError :message="errors.role" />
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <Button type="submit" :disabled="processing">
                            <Plus class="size-4" aria-hidden="true" />
                            Tambah Anggota
                        </Button>
                    </div>
                </Form>
            </section>
        </div>

        <section class="arena-panel overflow-hidden">
            <div class="border-b border-arena-line px-5 py-4">
                <h2 class="font-display text-lg font-semibold">
                    Roster Saat Ini
                </h2>
                <p class="text-sm text-arena-muted">
                    {{ team.members.length }} anggota terdaftar
                </p>
            </div>

            <div v-if="team.members.length" class="divide-y divide-arena-line">
                <article
                    v-for="member in team.members"
                    :key="member.id"
                    class="p-4"
                >
                    <div
                        class="flex flex-wrap items-center justify-between gap-3"
                    >
                        <div>
                            <p class="font-medium">
                                {{ member.name }}
                                <span class="ml-2 text-xs text-arena-muted">{{
                                    member.nickname
                                }}</span>
                            </p>
                            <p class="text-xs text-arena-faint">
                                ID MLBB: {{ member.mlbb_id }} ·
                                {{ member.role_label }}
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <details class="group">
                                <summary
                                    class="inline-flex h-8 cursor-pointer list-none items-center rounded-md border border-arena-line px-3 text-xs font-medium text-arena-muted hover:border-arena-accent hover:text-arena-accent"
                                >
                                    Ubah
                                </summary>
                                <Form
                                    v-bind="
                                        memberUpdate.form({
                                            team: team.slug,
                                            member: member.id,
                                        })
                                    "
                                    v-slot="{ errors, processing }"
                                    class="mt-3 grid gap-3 rounded-md border border-arena-line bg-arena-surface-2 p-3 sm:grid-cols-2"
                                >
                                    <div class="grid gap-1">
                                        <Label :for="`name-${member.id}`"
                                            >Nama</Label
                                        >
                                        <Input
                                            :id="`name-${member.id}`"
                                            name="name"
                                            required
                                            :default-value="member.name"
                                        />
                                        <InputError :message="errors.name" />
                                    </div>
                                    <div class="grid gap-1">
                                        <Label :for="`nickname-${member.id}`"
                                            >Nama Panggilan</Label
                                        >
                                        <Input
                                            :id="`nickname-${member.id}`"
                                            name="nickname"
                                            required
                                            :default-value="member.nickname"
                                        />
                                        <InputError
                                            :message="errors.nickname"
                                        />
                                    </div>
                                    <div class="grid gap-1">
                                        <Label :for="`mlbb-${member.id}`"
                                            >ID MLBB</Label
                                        >
                                        <Input
                                            :id="`mlbb-${member.id}`"
                                            name="mlbb_id"
                                            required
                                            :default-value="member.mlbb_id"
                                        />
                                        <InputError :message="errors.mlbb_id" />
                                    </div>
                                    <div class="grid gap-1">
                                        <Label :for="`role-${member.id}`"
                                            >Peran</Label
                                        >
                                        <select
                                            :id="`role-${member.id}`"
                                            name="role"
                                            class="h-9 w-full rounded-md border border-input bg-transparent px-3 text-sm"
                                            :value="member.role"
                                        >
                                            <option
                                                v-for="role in roles"
                                                :key="role.value"
                                                :value="role.value"
                                            >
                                                {{ role.label }}
                                            </option>
                                        </select>
                                        <InputError :message="errors.role" />
                                    </div>
                                    <div class="flex justify-end sm:col-span-2">
                                        <Button
                                            type="submit"
                                            size="sm"
                                            :disabled="processing"
                                        >
                                            Simpan Anggota
                                        </Button>
                                    </div>
                                </Form>
                            </details>

                            <button
                                type="button"
                                class="inline-flex size-8 items-center justify-center rounded-md border border-arena-danger/40 text-arena-danger hover:bg-arena-danger/10"
                                :aria-label="`Hapus ${member.name}`"
                                @click="removeMember(member)"
                            >
                                <Trash2 class="size-4" aria-hidden="true" />
                            </button>
                        </div>
                    </div>
                </article>
            </div>

            <div v-else class="p-8 text-center text-sm text-arena-muted">
                Roster masih kosong. Tambahkan minimal lima anggota.
            </div>
        </section>
    </div>
</template>
