<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Plus, X } from '@lucide/vue';
import EmptyState from '@/components/arena/EmptyState.vue';
import PageHeader from '@/components/arena/PageHeader.vue';
import StatCard from '@/components/arena/StatCard.vue';
import StatusBadge from '@/components/arena/StatusBadge.vue';
import { Button } from '@/components/ui/button';
import { formatDate } from '@/lib/format';
import {
    destroy as registrationDestroy,
    store as registrationStore,
} from '@/routes/peserta/registrations';
import { create as teamCreate } from '@/routes/peserta/teams';
import { show as tournamentShow } from '@/routes/tournaments';

type Registration = {
    id: number;
    status: string;
    status_label: string;
    status_badge: string;
    note: string | null;
    created_at: string;
    tournament: {
        id: number;
        name: string;
        slug: string;
        start_date: string;
        registration_end: string;
    } | null;
};

const props = defineProps<{
    team: {
        id: number;
        name: string;
        slug: string;
        members: { id: number }[];
        registrations: Registration[];
    } | null;
    openTournaments: {
        id: number;
        name: string;
        slug: string;
        format_label: string;
        registration_end: string;
        start_date: string;
        max_teams: number;
        approved_registrations_count: number;
    }[];
    summary: { pending: number; approved: number; rejected: number };
}>();

function register(tournamentId: number): void {
    if (!props.team) {
        return;
    }

    router.post(
        registrationStore.url(),
        { tournament_id: tournamentId, team_id: props.team.id },
        { preserveScroll: true },
    );
}

function cancel(registration: Registration): void {
    if (
        !confirm(`Batalkan pendaftaran pada ${registration.tournament?.name}?`)
    ) {
        return;
    }

    router.delete(registrationDestroy.url({ registration: registration.id }), {
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Pendaftaran Saya" />

    <div class="space-y-6 p-4 md:p-6">
        <PageHeader
            eyebrow="Peserta"
            title="Pendaftaran Saya"
            description="Kirim pendaftaran tim ke turnamen yang sedang dibuka dan pantau status verifikasinya."
        />

        <template v-if="team">
            <div class="grid gap-4 sm:grid-cols-3">
                <StatCard
                    label="Menunggu"
                    :value="summary.pending"
                    accent="warning"
                />
                <StatCard
                    label="Disetujui"
                    :value="summary.approved"
                    accent="accent"
                />
                <StatCard
                    label="Ditolak"
                    :value="summary.rejected"
                    accent="danger"
                />
            </div>

            <section class="space-y-3">
                <h2 class="text-xl font-bold">Riwayat Pendaftaran</h2>

                <div
                    v-if="team.registrations.length"
                    class="arena-panel overflow-hidden"
                >
                    <div class="scrollbar-thin overflow-x-auto">
                        <table class="w-full min-w-[720px] text-sm">
                            <thead
                                class="bg-arena-surface-2 text-left text-xs tracking-wide text-arena-muted uppercase"
                            >
                                <tr>
                                    <th class="px-4 py-3">Turnamen</th>
                                    <th class="px-4 py-3">Dikirim</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3">Catatan</th>
                                    <th class="px-4 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="registration in team.registrations"
                                    :key="registration.id"
                                    class="border-t border-arena-line"
                                >
                                    <td class="px-4 py-3">
                                        <Link
                                            v-if="registration.tournament"
                                            :href="
                                                tournamentShow(
                                                    registration.tournament
                                                        .slug,
                                                )
                                            "
                                            class="font-medium hover:text-arena-accent"
                                        >
                                            {{ registration.tournament.name }}
                                        </Link>
                                        <span v-else class="text-arena-muted"
                                            >Turnamen dihapus</span
                                        >
                                    </td>
                                    <td class="px-4 py-3 text-arena-muted">
                                        {{
                                            formatDate(registration.created_at)
                                        }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <StatusBadge
                                            :label="registration.status_label"
                                            :badge-class="
                                                registration.status_badge
                                            "
                                        />
                                    </td>
                                    <td
                                        class="max-w-[240px] px-4 py-3 text-xs text-arena-muted"
                                    >
                                        {{ registration.note ?? '—' }}
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <button
                                            v-if="
                                                registration.status ===
                                                'pending'
                                            "
                                            type="button"
                                            class="inline-flex h-8 items-center gap-1 rounded-md border border-arena-danger/40 px-3 text-xs font-medium text-arena-danger hover:bg-arena-danger/10"
                                            @click="cancel(registration)"
                                        >
                                            <X
                                                class="size-3"
                                                aria-hidden="true"
                                            />
                                            Batalkan
                                        </button>
                                        <span
                                            v-else
                                            class="text-xs text-arena-faint"
                                            >—</span
                                        >
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <EmptyState
                    v-else
                    title="Belum ada pendaftaran"
                    description="Pilih turnamen yang membuka pendaftaran pada daftar di bawah."
                />
            </section>

            <section class="space-y-3">
                <h2 class="text-xl font-bold">
                    Turnamen yang Membuka Pendaftaran
                </h2>

                <div
                    v-if="openTournaments.length"
                    class="grid gap-4 md:grid-cols-2"
                >
                    <article
                        v-for="tournament in openTournaments"
                        :key="tournament.id"
                        class="arena-panel flex flex-col gap-3 p-5"
                    >
                        <div class="flex items-start justify-between gap-3">
                            <Link
                                :href="tournamentShow(tournament.slug)"
                                class="font-display text-lg font-semibold hover:text-arena-accent"
                            >
                                {{ tournament.name }}
                            </Link>
                            <span class="text-xs text-arena-muted">{{
                                tournament.format_label
                            }}</span>
                        </div>
                        <p class="text-xs text-arena-muted">
                            Pendaftaran ditutup
                            {{ formatDate(tournament.registration_end) }} ·
                            {{ tournament.approved_registrations_count }}/{{
                                tournament.max_teams
                            }}
                            tim
                        </p>

                        <div
                            class="mt-auto flex items-center justify-between gap-3 border-t border-arena-line pt-3"
                        >
                            <p
                                v-if="team.members.length < 5"
                                class="text-xs text-arena-warning"
                            >
                                Roster kurang
                                {{ 5 - team.members.length }} anggota.
                            </p>
                            <p v-else class="text-xs text-arena-muted">
                                Roster memenuhi syarat.
                            </p>

                            <Button
                                size="sm"
                                :disabled="
                                    team.members.length < 5 ||
                                    tournament.approved_registrations_count >=
                                        tournament.max_teams
                                "
                                @click="register(tournament.id)"
                            >
                                <Plus class="size-4" aria-hidden="true" />
                                Daftar
                            </Button>
                        </div>
                    </article>
                </div>

                <EmptyState
                    v-else
                    title="Tidak ada turnamen yang membuka pendaftaran"
                    description="Pantau halaman katalog turnamen untuk melihat jadwal pendaftaran berikutnya."
                />
            </section>
        </template>

        <EmptyState
            v-else
            title="Buat tim terlebih dahulu"
            description="Pendaftaran turnamen hanya dapat dilakukan oleh kapten yang sudah memiliki tim."
        >
            <Link
                :href="teamCreate()"
                class="inline-flex h-10 items-center rounded-md bg-arena-accent px-4 text-sm font-semibold text-arena-canvas hover:bg-arena-accent-hover"
            >
                Buat Tim
            </Link>
        </EmptyState>
    </div>
</template>
