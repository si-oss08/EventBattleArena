<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { MapPin, Pencil, Plus, Users } from '@lucide/vue';
import EmptyState from '@/components/arena/EmptyState.vue';
import PageHeader from '@/components/arena/PageHeader.vue';
import StatusBadge from '@/components/arena/StatusBadge.vue';
import { create as teamCreate, edit as teamEdit } from '@/routes/peserta/teams';

defineProps<{
    team: {
        id: number;
        name: string;
        slug: string;
        city: string;
        description: string | null;
        logo_path: string | null;
        members: {
            id: number;
            name: string;
            nickname: string;
            role_label: string;
        }[];
        registrations: {
            id: number;
            status_label: string;
            status_badge: string;
            tournament: { name: string; slug: string } | null;
        }[];
    } | null;
}>();
</script>

<template>
    <Head title="Tim Saya" />

    <div class="space-y-6 p-4 md:p-6">
        <PageHeader
            eyebrow="Peserta"
            title="Tim Saya"
            description="Kelola identitas tim, logo, dan roster yang akan digunakan pada seluruh turnamen."
        >
            <template #actions>
                <Link
                    v-if="team"
                    :href="teamEdit(team.slug)"
                    class="inline-flex h-9 items-center gap-2 rounded-md bg-arena-accent px-4 text-sm font-semibold text-arena-canvas hover:bg-arena-accent-hover"
                >
                    <Pencil class="size-4" aria-hidden="true" />
                    Kelola Tim
                </Link>
                <Link
                    v-else
                    :href="teamCreate()"
                    class="inline-flex h-9 items-center gap-2 rounded-md bg-arena-accent px-4 text-sm font-semibold text-arena-canvas hover:bg-arena-accent-hover"
                >
                    <Plus class="size-4" aria-hidden="true" />
                    Buat Tim
                </Link>
            </template>
        </PageHeader>

        <template v-if="team">
            <section class="arena-panel overflow-hidden">
                <div
                    class="flex flex-col gap-5 p-6 md:flex-row md:items-center md:justify-between"
                >
                    <div class="flex items-center gap-4">
                        <div
                            class="flex size-16 shrink-0 items-center justify-center rounded-lg border border-arena-line-strong bg-arena-surface-2 font-display text-2xl font-bold text-arena-accent"
                        >
                            {{ team.name.slice(0, 2).toUpperCase() }}
                        </div>
                        <div>
                            <h2 class="font-display text-2xl font-bold">
                                {{ team.name }}
                            </h2>
                            <p
                                class="mt-1 flex items-center gap-1 text-sm text-arena-muted"
                            >
                                <MapPin class="size-4" aria-hidden="true" />
                                {{ team.city }}
                            </p>
                        </div>
                    </div>
                    <div class="flex gap-3 text-sm">
                        <div class="arena-panel px-4 py-3 text-center">
                            <p class="font-display text-xl font-bold">
                                {{ team.members.length }}
                            </p>
                            <p class="text-xs text-arena-muted">Anggota</p>
                        </div>
                        <div class="arena-panel px-4 py-3 text-center">
                            <p class="font-display text-xl font-bold">
                                {{ team.registrations.length }}
                            </p>
                            <p class="text-xs text-arena-muted">Pendaftaran</p>
                        </div>
                    </div>
                </div>
                <p
                    v-if="team.description"
                    class="border-t border-arena-line px-6 py-4 text-sm text-arena-muted"
                >
                    {{ team.description }}
                </p>
            </section>

            <section class="arena-panel overflow-hidden">
                <div
                    class="flex items-center justify-between border-b border-arena-line px-5 py-4"
                >
                    <h2 class="font-display text-lg font-semibold">
                        Roster Tim
                    </h2>
                    <span
                        class="inline-flex items-center gap-1 text-xs text-arena-muted"
                    >
                        <Users class="size-4" aria-hidden="true" />
                        {{ team.members.length }} anggota
                    </span>
                </div>
                <div class="scrollbar-thin overflow-x-auto">
                    <table class="w-full min-w-[520px] text-sm">
                        <thead
                            class="bg-arena-surface-2 text-left text-xs tracking-wide text-arena-muted uppercase"
                        >
                            <tr>
                                <th class="px-4 py-3">Nama</th>
                                <th class="px-4 py-3">Nama Panggilan</th>
                                <th class="px-4 py-3">Peran</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="member in team.members"
                                :key="member.id"
                                class="border-t border-arena-line"
                            >
                                <td class="px-4 py-3 font-medium">
                                    {{ member.name }}
                                </td>
                                <td class="px-4 py-3 text-arena-muted">
                                    {{ member.nickname }}
                                </td>
                                <td class="px-4 py-3">
                                    {{ member.role_label }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="space-y-3">
                <h2 class="text-xl font-bold">Riwayat Pendaftaran</h2>
                <div v-if="team.registrations.length" class="space-y-2">
                    <article
                        v-for="registration in team.registrations"
                        :key="registration.id"
                        class="arena-panel flex flex-wrap items-center justify-between gap-3 p-4"
                    >
                        <p class="text-sm font-medium">
                            {{
                                registration.tournament?.name ??
                                'Turnamen dihapus'
                            }}
                        </p>
                        <StatusBadge
                            :label="registration.status_label"
                            :badge-class="registration.status_badge"
                        />
                    </article>
                </div>
                <EmptyState
                    v-else
                    title="Belum ada pendaftaran turnamen"
                    description="Setelah roster lengkap, daftarkan tim Anda melalui halaman pendaftaran."
                />
            </section>
        </template>

        <EmptyState
            v-else
            title="Belum ada tim"
            description="Buat tim untuk mulai mengelola roster dan mengikuti turnamen MLBB."
        >
            <Link
                :href="teamCreate()"
                class="inline-flex h-10 items-center gap-2 rounded-md bg-arena-accent px-4 text-sm font-semibold text-arena-canvas hover:bg-arena-accent-hover"
            >
                <Plus class="size-4" aria-hidden="true" />
                Buat Tim
            </Link>
        </EmptyState>
    </div>
</template>
