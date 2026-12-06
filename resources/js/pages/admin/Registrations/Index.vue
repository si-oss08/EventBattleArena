<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Check, ChevronDown, ExternalLink, ShieldCheck, X } from '@lucide/vue';
import { reactive, ref } from 'vue';
import EmptyState from '@/components/arena/EmptyState.vue';
import PageHeader from '@/components/arena/PageHeader.vue';
import PaginationLinks from '@/components/arena/PaginationLinks.vue';
import StatCard from '@/components/arena/StatCard.vue';
import StatusBadge from '@/components/arena/StatusBadge.vue';
import { Button } from '@/components/ui/button';
import { formatDate } from '@/lib/format';
import {
    approve,
    index as registrationsIndex,
    reject,
} from '@/routes/admin/registrations';
import { show as tournamentShow } from '@/routes/tournaments';

type Member = {
    id: number;
    name: string;
    nickname: string;
    mlbb_id: string;
};

type Registration = {
    id: number;
    status: string;
    status_label: string;
    status_badge: string;
    note: string | null;
    created_at: string;
    verified_at: string | null;
    team: {
        id: number;
        name: string;
        slug: string;
        city: string;
        logo_path: string | null;
        captain: { id: number; name: string; email: string } | null;
        members: Member[];
    };
    tournament: { id: number; name: string; slug: string; max_teams: number };
    verifier: { id: number; name: string } | null;
};

const props = defineProps<{
    registrations: {
        data: Registration[];
        current_page: number;
        last_page: number;
        total: number;
        prev_page_url: string | null;
        next_page_url: string | null;
    };
    filters: { status: string; tournament: string };
    statuses: Record<string, string>;
    tournaments: { id: number; name: string; slug: string }[];
    counts: { pending: number; approved: number; rejected: number };
}>();

const filtersState = reactive({ ...props.filters });
const rejectNotes = reactive<Record<number, string>>({});
const openReject = ref<number | null>(null);

function applyFilters(): void {
    router.get(
        registrationsIndex.url(),
        { status: filtersState.status, tournament: filtersState.tournament },
        { preserveState: true, preserveScroll: true, replace: true },
    );
}

function approveRegistration(registration: Registration): void {
    router.patch(
        approve.url({ registration: registration.id }),
        {},
        { preserveScroll: true },
    );
}

function rejectRegistration(registration: Registration): void {
    router.patch(
        reject.url({ registration: registration.id }),
        { note: rejectNotes[registration.id] ?? '' },
        {
            preserveScroll: true,
            onSuccess: () => {
                openReject.value = null;
                rejectNotes[registration.id] = '';
            },
        },
    );
}
</script>

<template>
    <Head title="Verifikasi Pendaftaran" />

    <div class="space-y-6 p-4 md:p-6">
        <PageHeader
            eyebrow="Administrasi"
            title="Verifikasi Pendaftaran"
            description="Tinjau kelengkapan roster sebelum menyetujui tim sebagai peserta turnamen."
        />

        <div class="grid gap-4 sm:grid-cols-3">
            <StatCard
                label="Menunggu"
                :value="counts.pending"
                accent="warning"
            />
            <StatCard
                label="Disetujui"
                :value="counts.approved"
                accent="accent"
            />
            <StatCard
                label="Ditolak"
                :value="counts.rejected"
                accent="danger"
            />
        </div>

        <form
            class="arena-panel grid gap-4 p-5 md:grid-cols-[1fr_1fr_auto] md:items-end"
            @submit.prevent="applyFilters"
        >
            <div class="grid gap-2">
                <label for="status" class="text-sm font-medium">Status</label>
                <select
                    id="status"
                    v-model="filtersState.status"
                    name="status"
                    class="h-9 w-full rounded-md border border-input bg-transparent px-3 text-sm outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                >
                    <option
                        v-for="(label, value) in statuses"
                        :key="value"
                        :value="value"
                    >
                        {{ label }}
                    </option>
                </select>
            </div>

            <div class="grid gap-2">
                <label for="tournament" class="text-sm font-medium"
                    >Turnamen</label
                >
                <select
                    id="tournament"
                    v-model="filtersState.tournament"
                    name="tournament"
                    class="h-9 w-full rounded-md border border-input bg-transparent px-3 text-sm outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                >
                    <option value="">Semua turnamen</option>
                    <option
                        v-for="tournament in tournaments"
                        :key="tournament.id"
                        :value="tournament.slug"
                    >
                        {{ tournament.name }}
                    </option>
                </select>
            </div>

            <Button type="submit">Terapkan Filter</Button>
        </form>

        <div v-if="registrations.data.length" class="space-y-4">
            <article
                v-for="registration in registrations.data"
                :key="registration.id"
                class="arena-panel overflow-hidden"
            >
                <div
                    class="flex flex-col gap-4 p-5 lg:flex-row lg:items-start lg:justify-between"
                >
                    <div class="space-y-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="font-display text-lg font-semibold">
                                {{ registration.team.name }}
                            </h2>
                            <StatusBadge
                                :label="registration.status_label"
                                :badge-class="registration.status_badge"
                            />
                        </div>
                        <p class="text-xs text-arena-muted">
                            {{ registration.team.city }} · dikirim
                            {{ formatDate(registration.created_at) }}
                        </p>
                        <p class="flex flex-wrap items-center gap-2 text-sm">
                            <span class="text-arena-muted">Turnamen:</span>
                            <Link
                                :href="
                                    tournamentShow(registration.tournament.slug)
                                "
                                class="inline-flex items-center gap-1 font-medium hover:text-arena-accent"
                            >
                                {{ registration.tournament.name }}
                                <ExternalLink
                                    class="size-3"
                                    aria-hidden="true"
                                />
                            </Link>
                        </p>
                        <p class="text-xs text-arena-faint">
                            Kapten:
                            {{ registration.team.captain?.name ?? '—' }}
                            <span v-if="registration.team.captain?.email">
                                ({{ registration.team.captain.email }})
                            </span>
                        </p>
                        <p
                            v-if="registration.verifier"
                            class="text-xs text-arena-faint"
                        >
                            Diverifikasi oleh {{ registration.verifier.name }} ·
                            {{ formatDate(registration.verified_at) }}
                        </p>
                        <p
                            v-if="registration.note"
                            class="rounded-sm border border-arena-danger/30 bg-arena-danger/10 p-2 text-xs text-arena-danger"
                        >
                            Catatan: {{ registration.note }}
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <Button
                            v-if="registration.status === 'pending'"
                            size="sm"
                            @click="approveRegistration(registration)"
                        >
                            <Check class="size-4" aria-hidden="true" />
                            Setujui
                        </Button>
                        <Button
                            v-if="registration.status === 'pending'"
                            size="sm"
                            variant="outline"
                            class="border-arena-danger/40 text-arena-danger hover:bg-arena-danger/10"
                            @click="
                                openReject =
                                    openReject === registration.id
                                        ? null
                                        : registration.id
                            "
                        >
                            <X class="size-4" aria-hidden="true" />
                            Tolak
                        </Button>
                        <span
                            v-else
                            class="inline-flex items-center gap-1 text-xs text-arena-faint"
                        >
                            <ShieldCheck class="size-3.5" aria-hidden="true" />
                            Sudah diproses
                        </span>
                    </div>
                </div>

                <div
                    class="border-t border-arena-line bg-arena-surface-2 px-5 py-4"
                >
                    <button
                        type="button"
                        class="flex w-full items-center justify-between text-left text-xs font-semibold tracking-wide text-arena-muted uppercase"
                        @click="
                            openReject =
                                openReject === -registration.id
                                    ? null
                                    : -registration.id
                        "
                    >
                        Roster ({{ registration.team.members.length }} anggota)
                        <ChevronDown class="size-4" aria-hidden="true" />
                    </button>

                    <div
                        v-if="openReject === -registration.id"
                        class="mt-3 grid gap-2 sm:grid-cols-2"
                    >
                        <div
                            v-for="member in registration.team.members"
                            :key="member.id"
                            class="rounded-sm border border-arena-line bg-arena-canvas px-3 py-2 text-sm"
                        >
                            <p class="font-medium">
                                {{ member.name }}
                                <span class="text-xs text-arena-muted">{{
                                    member.nickname
                                }}</span>
                            </p>
                            <p class="text-xs text-arena-faint">
                                ID MLBB: {{ member.mlbb_id }}
                            </p>
                        </div>
                    </div>
                </div>

                <div
                    v-if="openReject === registration.id"
                    class="border-t border-arena-danger/30 bg-arena-danger/5 px-5 py-4"
                >
                    <label
                        :for="`note-${registration.id}`"
                        class="text-sm font-medium text-arena-danger"
                    >
                        Alasan penolakan
                    </label>
                    <textarea
                        :id="`note-${registration.id}`"
                        v-model="rejectNotes[registration.id]"
                        rows="2"
                        maxlength="500"
                        class="mt-2 w-full rounded-md border border-arena-danger/40 bg-arena-canvas px-3 py-2 text-sm"
                        placeholder="Contoh: roster belum memenuhi lima anggota."
                    />
                    <div class="mt-3 flex justify-end gap-2">
                        <Button
                            size="sm"
                            variant="outline"
                            @click="openReject = null"
                        >
                            Batal
                        </Button>
                        <Button
                            size="sm"
                            @click="rejectRegistration(registration)"
                        >
                            Kirim Penolakan
                        </Button>
                    </div>
                </div>
            </article>
        </div>

        <EmptyState
            v-else
            title="Tidak ada pendaftaran"
            description="Belum ada pendaftaran dengan status dan turnamen yang dipilih."
        />

        <PaginationLinks :paginator="registrations" />
    </div>
</template>
