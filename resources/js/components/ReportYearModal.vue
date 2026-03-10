<template>
    <Teleport to="body">
        <Transition
            enter-active-class="transition duration-300 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition duration-200 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div v-if="open" class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6" role="dialog" aria-modal="true">
                <!-- Backdrop (Invisible as requested to see underlying list) -->
                <div 
                    class="fixed inset-0 bg-transparent transition-opacity" 
                    @click="close"
                    aria-hidden="true"
                ></div>

                <!-- Modal Panel -->
                <div class="relative w-full max-w-2xl z-10">
                     <Transition
                        appear
                        enter-active-class="transition duration-300 ease-out"
                        enter-from-class="opacity-0 scale-95 translate-y-4"
                        enter-to-class="opacity-100 scale-100 translate-y-0"
                        leave-active-class="transition duration-200 ease-in"
                        leave-from-class="opacity-100 scale-100 translate-y-0"
                        leave-to-class="opacity-0 scale-95 translate-y-4"
                    >
                        <div 
                            class="w-full bg-gray-900 border border-green-500/20 rounded-2xl shadow-2xl flex flex-col ring-1 ring-white/10 relative"
                        >
                            <!-- Header -->
                            <div class="flex items-center justify-between border-b border-white/5 px-6 py-4 bg-gray-900/50 backdrop-blur-md rounded-t-2xl">
                                <div class="flex items-center gap-3">
                                     <div class="p-2 rounded-lg bg-green-500/10 text-green-400">
                                        <FileDown class="w-5 h-5" />
                                     </div>
                                    <h3 class="text-lg font-semibold text-white">
                                        {{ 
                                            type === 'mensual' ? 'Generar Reporte Mensual' : 
                                            type === 'rango' ? 'Generar Reporte por Rango' : 
                                            'Generar Reporte Anual' 
                                        }}
                                    </h3>
                                </div>
                                <button
                                    type="button"
                                    class="p-2 rounded-lg text-gray-400 hover:bg-white/5 hover:text-white transition-colors focus:outline-none focus:ring-2 focus:ring-green-500/50"
                                    @click="close"
                                >
                                    <X class="h-5 w-5" />
                                </button>
                            </div>

                            <!-- Content -->
                            <div class="p-6 bg-transparent space-y-4 min-h-[200px]">
                                <!-- Date Range Mode -->
                                <div v-if="type === 'rango'" class="grid grid-cols-2 gap-4 animate-scale-in">
                                    <div class="space-y-2">
                                        <label class="block text-sm font-medium text-gray-300">Fecha Inicio</label>
                                        <input 
                                            v-model="fechaInicio"
                                            type="date"
                                            class="w-full bg-gray-900/50 border border-green-700/30 rounded-xl py-3 px-4 text-white focus:outline-none focus:border-green-500/50 focus:ring-2 focus:ring-green-500/20 transition-all"
                                        >
                                    </div>
                                    <div class="space-y-2">
                                        <label class="block text-sm font-medium text-gray-300">Fecha Fin</label>
                                        <input 
                                            v-model="fechaFin"
                                            type="date"
                                            class="w-full bg-gray-900/50 border border-green-700/30 rounded-xl py-3 px-4 text-white focus:outline-none focus:border-green-500/50 focus:ring-2 focus:ring-green-500/20 transition-all"
                                        >
                                    </div>
                                </div>

                                <!-- Annual/Monthly Type Selection -->
                                <div v-if="type !== 'rango'" class="relative" ref="dropdownContainer">
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Seleccione el Año</label>
                                    
                                    <!-- Custom Dropdown Trigger (Year) -->
                                    <button 
                                        type="button"
                                        @click="toggleDropdown"
                                        class="w-full bg-gray-900/50 border border-green-700/30 rounded-xl py-3 px-4 text-white text-left flex justify-between items-center focus:outline-none focus:border-green-500/50 focus:ring-2 focus:ring-green-500/20 transition-all"
                                    >
                                        <span>{{ selectedYear }}</span>
                                        <ChevronDown 
                                            class="w-5 h-5 text-gray-400 transition-transform duration-200"
                                            :class="{ 'rotate-180': isOpen }" 
                                        />
                                    </button>

                                    <!-- Dropdown Menu (Year) -->
                                    <Transition
                                        enter-active-class="transition duration-100 ease-out"
                                        enter-from-class="transform scale-95 opacity-0"
                                        enter-to-class="transform scale-100 opacity-100"
                                        leave-active-class="transition duration-75 ease-in"
                                        leave-from-class="transform scale-100 opacity-100"
                                        leave-to-class="transform scale-95 opacity-0"
                                    >
                                        <div 
                                            v-if="isOpen"
                                            class="absolute z-50 mt-1 w-full bg-gray-900 border border-green-700/40 rounded-xl shadow-xl max-h-48 overflow-y-auto custom-scrollbar backdrop-blur-xl"
                                        >
                                            <div 
                                                v-for="year in years" 
                                                :key="year" 
                                                @click="selectYear(year)"
                                                class="px-4 py-3 text-sm text-gray-300 hover:bg-green-500/10 hover:text-white cursor-pointer transition-colors flex items-center justify-between"
                                                :class="{ 'bg-green-500/5 text-green-400': selectedYear === year }"
                                            >
                                                <span>{{ year }}</span>
                                                <Check v-if="selectedYear === year" class="w-4 h-4 text-green-400" />
                                            </div>
                                        </div>
                                    </Transition>
                                </div>

                                <div v-if="type === 'mensual'" class="relative" ref="monthDropdownContainer">
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Seleccione el Mes</label>
                                    
                                    <!-- Custom Dropdown Trigger (Month) -->
                                    <button 
                                        type="button"
                                        @click="toggleMonthDropdown"
                                        class="w-full bg-gray-900/50 border border-green-700/30 rounded-xl py-3 px-4 text-white text-left flex justify-between items-center focus:outline-none focus:border-green-500/50 focus:ring-2 focus:ring-green-500/20 transition-all"
                                    >
                                        <span>{{ selectedMonth ? months[selectedMonth - 1] : 'Todos los meses' }}</span>
                                        <ChevronDown 
                                            class="w-5 h-5 text-gray-400 transition-transform duration-200"
                                            :class="{ 'rotate-180': isMonthOpen }" 
                                        />
                                    </button>

                                    <!-- Dropdown Menu (Month) -->
                                    <Transition
                                        enter-active-class="transition duration-100 ease-out"
                                        enter-from-class="transform scale-95 opacity-0"
                                        enter-to-class="transform scale-100 opacity-100"
                                        leave-active-class="transition duration-75 ease-in"
                                        leave-from-class="transform scale-100 opacity-100"
                                        leave-to-class="transform scale-95 opacity-0"
                                    >
                                        <div 
                                            v-if="isMonthOpen"
                                            class="absolute z-40 mt-1 w-full bg-gray-900 border border-green-700/40 rounded-xl shadow-xl max-h-48 overflow-y-auto custom-scrollbar backdrop-blur-xl"
                                        >
                                            <!-- Option: Todos los meses -->
                                             <div 
                                                @click="selectMonth(null)"
                                                class="px-4 py-3 text-sm text-gray-300 hover:bg-green-500/10 hover:text-white cursor-pointer transition-colors flex items-center justify-between"
                                                :class="{ 'bg-green-500/5 text-green-400': selectedMonth === null }"
                                            >
                                                <span>Todos los meses</span>
                                                <Check v-if="selectedMonth === null" class="w-4 h-4 text-green-400" />
                                            </div>

                                            <div 
                                                v-for="(month, index) in months" 
                                                :key="index" 
                                                @click="selectMonth(index + 1)"
                                                class="px-4 py-3 text-sm text-gray-300 hover:bg-green-500/10 hover:text-white cursor-pointer transition-colors flex items-center justify-between"
                                                :class="{ 'bg-green-500/5 text-green-400': selectedMonth === index + 1 }"
                                            >
                                                <span>{{ month }}</span>
                                                <Check v-if="selectedMonth === index + 1" class="w-4 h-4 text-green-400" />
                                            </div>
                                        </div>
                                    </Transition>
                                </div>
                                
                                <p v-if="type === 'rango'" class="text-sm text-gray-400">
                                    Genera un reporte filtrando todos los documentos cuya fecha de subida esté dentro del rango seleccionado.
                                </p>
                                <p v-else class="text-sm text-gray-400">
                                    Se generará un reporte PDF detallado con los documentos agrupados por carrera para el periodo seleccionado.
                                </p>
                            </div>

                            <!-- Footer -->
                            <div class="flex justify-end gap-3 px-6 py-4 bg-gray-900/50 border-t border-white/5 backdrop-blur-md rounded-b-2xl">
                                <button
                                    @click="close"
                                    class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-white bg-white/5 hover:bg-white/10 rounded-lg transition-colors"
                                >
                                    Cancelar
                                </button>
                                <button
                                    @click="generateReport"
                                    :disabled="type === 'rango' && (!fechaInicio || !fechaFin)"
                                    class="px-4 py-2 text-sm font-medium text-white bg-green-600 hover:bg-green-700 rounded-lg shadow-lg shadow-green-500/20 transition-all transform hover:scale-105 active:scale-95 disabled:opacity-50 disabled:scale-100 disabled:cursor-not-allowed"
                                >
                                    Generar PDF
                                </button>
                            </div>
                        </div>
                    </Transition>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, watch } from 'vue';
import { X, FileDown, ChevronDown, Check } from 'lucide-vue-next';

const props = defineProps({
    open: {
        type: Boolean,
        required: true
    },
    type: {
        type: String,
        default: 'anual' // 'anual' | 'mensual'
    }
});

const emit = defineEmits(['update:open']);

const close = () => {
    emit('update:open', false);
};

const currentYear = new Date().getFullYear();
const selectedYear = ref(currentYear);
const years = computed(() => {
    const yrs = [];
    for (let i = currentYear; i >= 2000; i--) {
        yrs.push(i);
    }
    return yrs;
});

// Date Range Data
const fechaInicio = ref('');
const fechaFin = ref('');

// Month Data
const months = [
    'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
    'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
];
const selectedMonth = ref(null); // null means "Todos los meses"

// Dropdown Logic (Year)
const isOpen = ref(false);
const dropdownContainer = ref(null);

const toggleDropdown = () => {
    isOpen.value = !isOpen.value;
    if (isOpen.value) isMonthOpen.value = false; // Close other dropdown
};

const selectYear = (year) => {
    selectedYear.value = year;
    isOpen.value = false;
};

// Dropdown Logic (Month)
const isMonthOpen = ref(false);
const monthDropdownContainer = ref(null);

const toggleMonthDropdown = () => {
    isMonthOpen.value = !isMonthOpen.value;
    if (isMonthOpen.value) isOpen.value = false; // Close other dropdown
};

const selectMonth = (monthIndex) => {
    selectedMonth.value = monthIndex;
    isMonthOpen.value = false;
};

// Close dropdown when clicking outside
const handleClickOutside = (event) => {
    if (dropdownContainer.value && !dropdownContainer.value.contains(event.target)) {
        isOpen.value = false;
    }
    if (monthDropdownContainer.value && !monthDropdownContainer.value.contains(event.target)) {
        isMonthOpen.value = false;
    }
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
});

// Reset internal state if type changes
watch(() => props.type, (newType) => {
    if (newType === 'anual') {
        selectedMonth.value = null;
    }
    if (newType !== 'rango') {
        fechaInicio.value = '';
        fechaFin.value = '';
    }
});

const generateReport = () => {
    const params = {};
    
    if (props.type === 'rango') {
        params.fecha_inicio = fechaInicio.value;
        params.fecha_fin = fechaFin.value;
    } else {
        params.anio = selectedYear.value;
        if (props.type === 'mensual' && selectedMonth.value) {
            params.mes = selectedMonth.value;
        }
    }
    
    const url = route('documentos.reporte', params);
    window.open(url, '_blank');
    close();
};
</script>

<style scoped>
/* Custom Scrollbar */
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: rgba(31, 41, 55, 0.5);
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: rgba(34, 197, 94, 0.3);
    border-radius: 4px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: rgba(34, 197, 94, 0.5);
}
</style>
