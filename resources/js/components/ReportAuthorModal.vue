<template>
    <div v-if="open" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <!-- Backdrop -->
        <div class="fixed inset-0 transition-opacity" @click="close"></div>

        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-2xl bg-gray-900/40 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border border-blue-500/30 backdrop-blur-xl">
                
                <!-- Header -->
                <div class="bg-gray-900/60 px-4 py-3 sm:px-6 border-b border-white/5 backdrop-blur-md">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium leading-6 text-white" id="modal-title">
                            Generar Reporte por Autor
                        </h3>
                        <button @click="close" class="text-gray-400 hover:text-white transition-colors">
                            <X class="w-5 h-5" />
                        </button>
                    </div>
                </div>

                <!-- Body -->
                <div class="bg-transparent px-4 pt-5 pb-4 sm:p-6 flex flex-col h-[500px]">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-400 mb-2 uppercase tracking-widest">Buscar Autor por Nombre o CI</label>
                        <div class="relative">
                            <Search class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-500" />
                            <input 
                                v-model="searchQuery" 
                                ref="searchInput"
                                type="text" 
                                class="w-full bg-gray-900/50 border border-blue-500/30 rounded-xl py-2.5 pl-10 pr-4 text-sm text-white focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all font-medium placeholder-gray-600"
                                placeholder="Escribe para buscar..."
                                autofocus
                            >
                        </div>
                    </div>

                    <!-- Authors List (Main Content) -->
                    <div class="flex-1 overflow-y-auto custom-scrollbar -mx-2 px-2">
                        <ul class="space-y-2">
                            <li 
                                v-for="autor in filteredAutores" 
                                :key="autor.idAutor"
                                @click="selectAutor(autor)"
                                class="group cursor-pointer select-none relative p-2.5 rounded-xl border transition-all"
                                :class="isSelected(autor) 
                                    ? 'bg-blue-600/20 border-blue-500 shadow-lg shadow-blue-500/10' 
                                    : 'bg-gray-900/40 border-white/5 hover:border-blue-500/30 hover:bg-gray-800/60'"
                            >
                                <div class="flex items-center justify-between">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-semibold text-white group-hover:text-blue-400 transition-colors" :class="{ 'text-blue-400': isSelected(autor) }">
                                            {{ autor.nombres }} {{ autor.apellidos }}
                                        </span>
                                        <span class="text-xs text-gray-500 font-mono mt-1 uppercase tracking-tighter">
                                            CARNET DE IDENTIDAD: <span class="text-gray-300 font-semibold">{{ autor.ci }}</span>
                                        </span>
                                    </div>
                                    
                                    <div v-if="isSelected(autor)" class="bg-blue-500 rounded-full p-1 shadow-lg">
                                        <Check class="w-6 h-6 text-white" />
                                    </div>
                                    <ChevronRight v-else class="w-6 h-6 text-gray-600 group-hover:text-gray-400" />
                                </div>
                            </li>
                            <li v-if="filteredAutores.length === 0" class="py-12 text-center">
                                <User class="w-12 h-12 text-gray-700 mx-auto mb-2 opacity-50" />
                                <p class="text-lg text-gray-500">No se encontraron autores para tu búsqueda.</p>
                            </li>
                        </ul>
                    </div>
                    
                    <p v-if="error" class="mt-4 text-center text-sm text-red-500 bg-red-500/10 py-2 rounded-xl border border-red-500/20">{{ error }}</p>
                </div>

                <!-- Footer -->
                <div class="bg-gray-900/60 px-4 py-4 sm:px-6 sm:flex sm:flex-row-reverse border-t border-white/5 backdrop-blur-md">
                    <button 
                        type="button" 
                        class="w-full inline-flex justify-center rounded-2xl border border-transparent shadow-xl px-8 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-lg font-bold text-white hover:from-blue-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto disabled:opacity-50 disabled:cursor-not-allowed transition-all transform hover:scale-105 active:scale-95"
                        @click="generateReport"
                        :disabled="!selectedAutor"
                    >
                        <FileDown class="w-6 h-6 mr-2" />
                        Generar Reporte
                    </button>
                    <button 
                        type="button" 
                        class="mt-3 w-full inline-flex justify-center rounded-2xl border border-white/10 shadow-sm px-6 py-3 bg-white/5 text-lg font-medium text-gray-300 hover:text-white hover:bg-white/10 focus:outline-none transition-colors sm:mt-0 sm:ml-3 sm:w-auto"
                        @click="close"
                    >
                        Cancelar
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import { X, FileDown, Check, Search, ChevronRight, User } from 'lucide-vue-next';

const props = defineProps({
    open: {
        type: Boolean,
        required: true
    },
    autores: {
        type: Array,
        default: () => []
    }
});

const emit = defineEmits(['update:open']);

const isOpen = ref(false);
const selectedAutor = ref(null);
const searchQuery = ref('');
const error = ref('');
const dropdownRef = ref(null);
const searchInput = ref(null);

const filteredAutores = computed(() => {
    if (!searchQuery.value) return props.autores;
    const query = searchQuery.value.toLowerCase().trim();
    return props.autores.filter(autor => {
        const nombres = autor.nombres || '';
        const apellidos = autor.apellidos || '';
        const fullName = `${nombres} ${apellidos}`.toLowerCase();
        
        return fullName.includes(query) || 
               nombres.toLowerCase().includes(query) || 
               apellidos.toLowerCase().includes(query) ||
               (autor.ci && autor.ci.toString().includes(query));
    });
});

const isSelected = (autor) => {
    return selectedAutor.value && selectedAutor.value.idAutor === autor.idAutor;
};

const toggleDropdown = () => {
    isOpen.value = !isOpen.value;
    if (isOpen.value) {
        nextTick(() => {
            searchInput.value?.focus();
        });
    }
};

const selectAutor = (autor) => {
    selectedAutor.value = autor;
    isOpen.value = false;
    searchQuery.value = '';
    error.value = '';
};

const close = () => {
    emit('update:open', false);
    // Reset state after transition
    setTimeout(() => {
        selectedAutor.value = null;
        searchQuery.value = '';
        isOpen.value = false;
        error.value = '';
    }, 200);
};

const generateReport = () => {
    if (!selectedAutor.value) {
        error.value = 'Por favor selecciona un autor.';
        return;
    }

    const url = route('documentos.reporte_autor', { autor_id: selectedAutor.value.idAutor });
    window.open(url, '_blank');
    close();
};

const handleClickOutside = (event) => {
    if (dropdownRef.value && !dropdownRef.value.contains(event.target)) {
        isOpen.value = false;
    }
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
});
</script>
