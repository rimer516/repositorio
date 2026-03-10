<script setup lang="ts">
import {
    SidebarGroup,
    SidebarGroupLabel,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { urlIsActive } from '@/lib/utils';
import { type NavItem } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';

defineProps<{
    items: NavItem[];
}>();

const page = usePage();
</script>

<template>
    <SidebarGroup class="px-2 py-2">
        <SidebarGroupLabel class="text-xs font-semibold text-green-500/80 uppercase tracking-wider mb-2 px-2">Modulos del Sistema</SidebarGroupLabel>
        <SidebarMenu>
            <SidebarMenuItem v-for="item in items" :key="item.title" class="mb-1">
                <SidebarMenuButton
                    as-child
                    :is-active="urlIsActive(item.href, page.url)"
                    :tooltip="item.title"
                    class="h-10 w-full transition-all duration-300 rounded-xl hover:bg-green-500/10 hover:shadow-lg hover:shadow-green-500/5 group data-[active=true]:bg-gradient-to-r data-[active=true]:from-green-600/90 data-[active=true]:to-lime-600/90 data-[active=true]:text-white data-[active=true]:shadow-green-500/20"
                >
                    <Link :href="item.href" class="flex items-center gap-3 w-full px-3">
                        <component 
                            :is="item.icon" 
                            class="size-4 transition-transform duration-300 group-hover:scale-110 group-data-[active=true]:text-lime-100 group-hover:text-lime-400" 
                        />
                        <span class="text-[13px] font-medium tracking-wide transition-colors group-hover:text-green-100">{{ item.title }}</span>
                        <!-- Active Indicator -->
                        <div 
                            v-if="urlIsActive(item.href, page.url)"
                            class="ml-auto w-1.5 h-1.5 rounded-full bg-lime-300 shadow-[0_0_8px_rgba(190,242,100,0.8)]"
                        ></div>
                    </Link>
                </SidebarMenuButton>
            </SidebarMenuItem>
        </SidebarMenu>
    </SidebarGroup>
</template>
