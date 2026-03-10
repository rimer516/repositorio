<script setup lang="ts">
import NavFooter from '@/components/NavFooter.vue';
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
import { type NavItem } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { 
    BookOpen, 
    Folder, 
    LayoutGrid, 
    Shield, 
    Users, 
    GraduationCap, 
    Layers, 
    PenTool, 
    FileText,
    Boxes
} from 'lucide-vue-next';
import AppLogo from './AppLogo.vue';

const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: dashboard(),
        icon: LayoutGrid,
    },
    {
        title: 'Roles',
        href: '/roles',
        icon: Shield,
    },
    {
        title: 'Usuarios',
        href: '/usuarios',
        icon: Users,
    },
    {
        title: 'Carreras',
        href: '/carreras',
        icon: GraduationCap,
    },
    {
        title: 'Modalidades',
        href: '/modalidades',
        icon: Layers,
    },
    {
        title: 'Áreas',
        href: '/areas',
        icon: Boxes,
    },
    {
        title: 'Autores',
        href: '/autores',
        icon: PenTool,
    },
    {
        title: 'Documentos',
        href: '/documentos',
        icon: FileText,
    },
];

const filteredNavItems = computed(() => {
    const userRole = usePage().props.auth.user?.rol?.nombreRol;
    if (userRole === 'Administrador') {
        return mainNavItems;
    }
    // Filter out Roles and Usuarios for other roles (like Secretaria)
    return mainNavItems.filter(item => !['Roles', 'Usuarios'].includes(item.title));
});

const footerNavItems: NavItem[] = [
    {
        title: 'Github Repo',
        href: 'https://github.com/laravel/vue-starter-kit',
        icon: Folder,
    },
    {
        title: 'Documentation',
        href: 'https://laravel.com/docs/starter-kits#vue',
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
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="filteredNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
