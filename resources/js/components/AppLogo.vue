<script setup lang="ts">
import { Library } from 'lucide-vue-next';
</script>

<template>
    <div
        class="flex aspect-square size-10 items-center justify-center rounded-xl bg-gradient-to-br from-green-600 to-lime-500 text-white shadow-lg shadow-green-500/30"
    >
        <Library class="size-6 text-white" />
    </div>
    <div class="ml-3 grid flex-1 text-left text-sm">
        <span class="truncate font-bold text-base bg-gradient-to-r from-green-400 to-lime-400 bg-clip-text text-transparent"
            >Sistema de Repositorio</span
        >
        <p class="text-xs text-gray-400 font-medium">Gestión Académica</p>
    </div>
</template>
