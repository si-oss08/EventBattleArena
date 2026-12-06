<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { Search, Trash2 } from '@lucide/vue';
import { reactive } from 'vue';
import EmptyState from '@/components/arena/EmptyState.vue';
import PageHeader from '@/components/arena/PageHeader.vue';
import PaginationLinks from '@/components/arena/PaginationLinks.vue';
import StatCard from '@/components/arena/StatCard.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { formatDate } from '@/lib/format';
import {
    destroy,
    index as usersIndex,
    role as updateRole,
} from '@/routes/admin/users';

type UserRow = {
    id: number;
    name: string;
    email: string;
    role: string;
    created_at: string;
    team_count: number;
    team_members_count: number;
};

const props = defineProps<{
    users: {
        data: UserRow[];
        current_page: number;
        last_page: number;
        total: number;
        prev_page_url: string | null;
        next_page_url: string | null;
    };
    filters: { q: string; role: string };
    roles: Record<string, string>;
    counts: { admin: number; kapten: number; anggota: number };
}>();

const filtersState = reactive({ ...props.filters });

function submit(): void {
    router.get(
        usersIndex.url(),
        { q: filtersState.q, role: filtersState.role },
        { preserveState: true, preserveScroll: true, replace: true },
    );
}

function changeRole(user: UserRow, event: Event): void {
    const role = (event.target as HTMLSelectElement).value;

    router.patch(
        updateRole.url({ user: user.id }),
        { role },
        { preserveScroll: true },
    );
}

function remove(user: UserRow): void {
    if (
        !confirm(
            `Hapus akun ${user.name} (${user.email})? Tindakan ini tidak dapat dibatalkan.`,
        )
    ) {
        return;
    }

    router.delete(destroy.url({ user: user.id }), { preserveScroll: true });
}
</script>

<template>
    <Head title="Kelola Pengguna" />

    <div class="space-y-6 p-4 md:p-6">
        <PageHeader
            eyebrow="Administrasi"
            title="Kelola Pengguna"
            description="Atur peran akun peserta dan administrator. Minimal satu administrator harus tetap aktif."
        />

        <div class="grid gap-4 sm:grid-cols-3">
            <StatCard
                label="Administrator"
                :value="counts.admin"
                accent="violet"
            />
            <StatCard
                label="Kapten tim"
                :value="counts.kapten"
                accent="accent"
            />
            <StatCard label="Anggota" :value="counts.anggota" />
        </div>

        <form
            class="arena-panel grid gap-4 p-5 md:grid-cols-[1.6fr_1fr_auto] md:items-end"
            @submit.prevent="submit"
        >
            <div class="grid gap-2">
                <label for="q" class="text-sm font-medium">Cari pengguna</label>
                <div class="relative">
                    <Search
                        class="absolute top-1/2 left-3 size-4 -translate-y-1/2 text-arena-faint"
                        aria-hidden="true"
                    />
                    <Input
                        id="q"
                        v-model="filtersState.q"
                        class="pl-9"
                        placeholder="Nama atau email"
                    />
                </div>
            </div>

            <div class="grid gap-2">
                <label for="role" class="text-sm font-medium">Peran</label>
                <select
                    id="role"
                    v-model="filtersState.role"
                    class="h-9 w-full rounded-md border border-input bg-transparent px-3 text-sm outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                >
                    <option value="">Semua peran</option>
                    <option
                        v-for="(label, value) in roles"
                        :key="value"
                        :value="value"
                    >
                        {{ label }}
                    </option>
                </select>
            </div>

            <div class="flex gap-2">
                <Button type="submit">Terapkan</Button>
                <Button
                    type="button"
                    variant="outline"
                    @click="
                        filtersState.q = '';
                        filtersState.role = '';
                        submit();
                    "
                >
                    Reset
                </Button>
            </div>
        </form>

        <div v-if="users.data.length" class="arena-panel overflow-hidden">
            <div class="scrollbar-thin overflow-x-auto">
                <table class="w-full min-w-[880px] text-sm">
                    <thead
                        class="bg-arena-surface-2 text-left text-xs tracking-wide text-arena-muted uppercase"
                    >
                        <tr>
                            <th class="px-4 py-3">Pengguna</th>
                            <th class="px-4 py-3">Peran</th>
                            <th class="px-4 py-3 text-right">Tim</th>
                            <th class="px-4 py-3 text-right">Roster</th>
                            <th class="px-4 py-3">Terdaftar</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="user in users.data"
                            :key="user.id"
                            class="border-t border-arena-line"
                        >
                            <td class="px-4 py-3">
                                <p class="font-medium">{{ user.name }}</p>
                                <p class="text-xs text-arena-faint">
                                    {{ user.email }}
                                </p>
                            </td>
                            <td class="px-4 py-3">
                                <select
                                    :value="user.role"
                                    class="h-8 rounded-md border border-input bg-transparent px-2 text-xs"
                                    :aria-label="`Peran ${user.name}`"
                                    @change="changeRole(user, $event)"
                                >
                                    <option
                                        v-for="(label, value) in roles"
                                        :key="value"
                                        :value="value"
                                    >
                                        {{ label }}
                                    </option>
                                </select>
                            </td>
                            <td class="px-4 py-3 text-right tabular-nums">
                                {{ user.team_count }}
                            </td>
                            <td class="px-4 py-3 text-right tabular-nums">
                                {{ user.team_members_count }}
                            </td>
                            <td class="px-4 py-3 text-xs text-arena-muted">
                                {{ formatDate(user.created_at) }}
                            </td>
                            <td class="px-4 py-3 text-right">
                                <button
                                    type="button"
                                    class="inline-flex size-8 items-center justify-center rounded-md border border-arena-danger/40 text-arena-danger hover:bg-arena-danger/10"
                                    :aria-label="`Hapus ${user.name}`"
                                    @click="remove(user)"
                                >
                                    <Trash2 class="size-4" aria-hidden="true" />
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <EmptyState
            v-else
            title="Pengguna tidak ditemukan"
            description="Coba ubah kata kunci atau filter peran."
        />

        <PaginationLinks :paginator="users" />
    </div>
</template>
