<script setup lang="ts">
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import { type NavItem } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';
import { ArrowLeftRight, BarChart3, BookOpen, Folder, LayoutGrid, Library, Tags, Users } from 'lucide-vue-next'; // ikon baru ditambahkan
import { computed } from 'vue'; // baru
import AppLogo from './AppLogo.vue';

const page = usePage<any>(); // baru
const role = computed(() => page.props.auth?.user?.role); // baru

const menuUmum = [
    { title: 'Dashboard', url: '/dashboard', icon: LayoutGrid },
    { title: 'Peminjaman', url: '/loans', icon: ArrowLeftRight },
    { title: 'Rekap Bulanan', url: '/reports', icon: BarChart3 },
];

const menuAdmin = [
    { title: 'Buku', url: '/books', icon: Library },
    { title: 'Kategori', url: '/categories', icon: Tags },
    { title: 'Anggota', url: '/members', icon: Users },
];

const mainNavItems = computed(() => (role.value === 'admin' ? [...menuUmum, ...menuAdmin] : menuUmum));

const footerNavItems: NavItem[] = [
    {
        title: 'Github Repo',
        href: 'https://github.com/Xewann/perpustakaan-app',
        icon: Folder,
    },
    {
        title: 'Documentation',
        href: 'https://laravel.com/docs/starter-kits',
        icon: BookOpen,
    },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="route('dashboard')">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
</template>