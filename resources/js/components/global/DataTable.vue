<template>
    <div class="overflow-x-auto rounded-lg border border-gray-200 shadow-sm">
        <table class="min-w-full divide-y divide-gray-200 bg-white">
            <thead class="bg-gray-50">
                <tr>
                    <th
                        v-for="header in headers"
                        :key="header.key"
                        scope="col"
                        class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500"
                    >
                        {{ header.label }}
                    </th>
                    <th v-if="$slots.actions" scope="col" class="relative px-6 py-3">
                        <span class="sr-only">Acciones</span>
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                <tr v-for="(item, index) in items" :key="index">
                    <td
                        v-for="header in headers"
                        :key="header.key"
                        class="whitespace-nowrap px-6 py-4 text-sm text-gray-900"
                    >
                        <slot :name="header.key" :item="item" :value="item[header.key]">
                            {{ item[header.key] }}
                        </slot>
                    </td>
                    <td v-if="$slots.actions" class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                        <slot name="actions" :item="item"></slot>
                    </td>
                </tr>
                <tr v-if="items.length === 0">
                    <td :colspan="headers.length + ($slots.actions ? 1 : 0)" class="px-6 py-4 text-center text-gray-500">
                        No se encontraron registros.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>

<script setup>
defineProps({
    headers: {
        type: Array,
        required: true,
        // Format: [{ key: 'name', label: 'Name' }]
    },
    items: {
        type: Array,
        required: true,
    },
});
</script>
