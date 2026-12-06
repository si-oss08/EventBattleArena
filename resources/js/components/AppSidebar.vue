<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    Bell,
    CalendarDays,
    ClipboardList,
    FileBarChart,
    Globe,
    History,
    LayoutGrid,
    Megaphone,
    ShieldCheck,
    Trophy,
    UserCog,
    Users,
} from '@lucide/vue';
import AppLogo from '@/components/AppLogo.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard } from '@/routes';
import { index as adminTournaments } from '@/routes/admin/tournaments';
import { index as adminRegistrations } from '@/routes/admin/registrations';
import { index as adminUsers } from '@/routes/admin/users';
import { index as adminAnnouncements } from '@/routes/admin/announcements';
import { index as adminReports } from '@/routes/admin/reports';
import { dashboard as pesertaDashboard } from '@/routes/peserta';
import { index as pesertaTeams } from '@/routes/peserta/teams';
import { index as pesertaRegistrations } from '@/routes/peserta/registrations';
import { index as pesertaSchedule } from '@/routes/peserta/schedule';
import { index as pesertaHistory } from '@/routes/peserta/history';
import { index as pesertaNotifications } from '@/routes/peserta/notifications';
import { home } from '@/routes';
import type { NavItem, User } from '@/types';

const page = usePage();
const user = page.props.auth?.user as User | undefined;
const isAdmin = user?.role === 'admin';

const pesertaNav: NavItem[] = [
    { title: 'Dasbor', href: pesertaDashboard(), icon: LayoutGrid },
    { title: 'Tim Saya', href: pesertaTeams(), icon: Users },
    { title: 'Pendaftaran', href: pesertaRegistrations(), icon: ClipboardList },
    { title: 'Jadwal', href: pesertaSchedule(), icon: CalendarDays },
    { title: 'Riwayat', href: pesertaHistory(), icon: History },
    { title: 'Notifikasi', href: pesertaNotifications(), icon: Bell },
];

const adminNav: NavItem[] = [
    { title: 'Dasbor', href: dashboard(), icon: LayoutGrid },
    { title: 'Turnamen', href: adminTournaments(), icon: Trophy },
    { title: 'Verifikasi', href: adminRegistrations(), icon: ShieldCheck },
    { title: 'Pengguna', href: adminUsers(), icon: UserCog },
    { title: 'Pengumuman', href: adminAnnouncements(), icon: Megaphone },
    { title: 'Laporan', href: adminReports(), icon: FileBarChart },
];

const mainNavItems = isAdmin ? adminNav : pesertaNav;
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link
                            :href="isAdmin ? dashboard() : pesertaDashboard()"
                        >
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain
                :items="mainNavItems"
                :label="isAdmin ? 'Administrasi' : 'Peserta'"
            />
        </SidebarContent>

        <SidebarFooter>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton as-child>
                        <Link :href="home()">
                            <Globe />
                            <span>Situs Publik</span>
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
