<script setup lang="ts">
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { useInitials } from '@/composables/useInitials';
import type { User } from '@/types';
import { computed } from 'vue';

interface Props {
    user: User;
    showEmail?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    showEmail: false,
});

const { getInitials } = useInitials();

// Compute whether we should show the avatar image
const showAvatar = computed(
    () => props.user.avatar && props.user.avatar !== '',
);
</script>

<template>
    <div class="flex items-center gap-3 p-1">
        <Avatar class="h-10 w-10 overflow-hidden rounded-xl border-2 border-green-500/20 shadow-sm transition-all hover:border-green-400/40">
            <AvatarImage v-if="showAvatar" :src="user.avatar!" :alt="user.nombre || user.name" />
            <AvatarFallback class="rounded-xl bg-gradient-to-br from-green-900 to-gray-800 text-green-100 font-bold">
                {{ getInitials(user.nombre || user.name) }}
            </AvatarFallback>
        </Avatar>

        <div class="grid flex-1 text-left leading-tight">
            <!-- User requested "where the email is, show the full name". 
                 I'm putting the Name in the primary spot with clear styling. 
                 I'll keep email as subtitle but smaller, or hiding it if it confuses them. 
                 But full info usually includes email. I will make Name very distinct. -->
            <span class="truncate font-bold text-sm text-green-50">{{ user.nombre || user.name }}</span>
            <span class="truncate text-xs text-green-400/50 font-medium">{{ user.email }}</span>
        </div>
    </div>
</template>
