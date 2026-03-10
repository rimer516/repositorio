<template>
  <AppSidebarLayout>
    <div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-green-900/20 p-6">
      <div class="max-w-7xl mx-auto">
        
        <!-- Header -->
        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
          <div class="flex items-center gap-4">
            <div class="p-3 bg-gradient-to-br from-green-500/20 to-lime-500/10 rounded-xl border border-green-400/30 backdrop-blur-sm shadow-lg shadow-green-500/10">
              <Layers class="w-8 h-8 text-green-400" />
            </div>
            <div>
              <h1 class="text-3xl font-bold text-white tracking-tight">Gestión de Modalidades</h1>
              <p class="text-green-200/70 text-sm mt-1">Administra las modalidades de titulación</p>
            </div>
          </div>

          <div class="flex items-center gap-4">
            <Link
              href="/modalidades/create"
              class="group relative inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-green-600 to-lime-500 hover:from-green-700 hover:to-lime-600 text-white font-semibold rounded-xl shadow-lg shadow-green-500/30 transition-all duration-300 transform hover:scale-105 active:scale-95 border border-green-400/20"
            >
              <Plus class="w-5 h-5" />
              <span>Nueva Modalidad</span>
            </Link>
          </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Modalidades -->
            <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl p-6 border border-green-500/20 shadow-lg relative overflow-hidden group hover:scale-[1.02] transition-transform duration-300">
                <div class="absolute top-0 right-0 w-32 h-32 bg-green-500/10 rounded-full blur-2xl -translate-y-1/2 translate-x-1/2"></div>
                <div class="relative z-10 flex items-center justify-between">
                    <div>
                        <p class="text-green-400 font-medium text-sm mb-1 uppercase tracking-wider">Total Modalidades</p>
                        <h3 class="text-3xl font-bold text-white">{{ stats.totalModalidades }}</h3>
                    </div>
                    <div class="p-3 bg-green-500/10 rounded-xl border border-green-500/20 text-green-400 group-hover:bg-green-500/20 transition-colors">
                        <Layers class="w-6 h-6" />
                    </div>
                </div>
            </div>

            <!-- Total Documentos Relacionados -->
             <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl p-6 border border-blue-500/20 shadow-lg relative overflow-hidden group hover:scale-[1.02] transition-transform duration-300">
                <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500/10 rounded-full blur-2xl -translate-y-1/2 translate-x-1/2"></div>
                <div class="relative z-10 flex items-center justify-between">
                    <div>
                        <p class="text-blue-400 font-medium text-sm mb-1 uppercase tracking-wider">Documentos</p>
                         <h3 class="text-3xl font-bold text-white">{{ stats.totalDocumentos }}</h3>
                    </div>
                     <div class="p-3 bg-blue-500/10 rounded-xl border border-blue-500/20 text-blue-400 group-hover:bg-blue-500/20 transition-colors">
                        <FileText class="w-6 h-6" />
                    </div>
                </div>
            </div>

            <!-- Activos -->
            <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl p-6 border border-emerald-500/20 shadow-lg relative overflow-hidden group hover:scale-[1.02] transition-transform duration-300">
                <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-500/10 rounded-full blur-2xl -translate-y-1/2 translate-x-1/2"></div>
                <div class="relative z-10 flex items-center justify-between">
                    <div>
                        <p class="text-emerald-400 font-medium text-sm mb-1 uppercase tracking-wider">Activas</p>
                        <h3 class="text-3xl font-bold text-white">{{ stats.activos }}</h3>
                    </div>
                     <div class="p-3 bg-emerald-500/10 rounded-xl border border-emerald-500/20 text-emerald-400 group-hover:bg-emerald-500/20 transition-colors">
                        <CheckCircle class="w-6 h-6" />
                    </div>
                </div>
            </div>
            
            <!-- Inactivos -->
            <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl p-6 border border-red-500/20 shadow-lg relative overflow-hidden group hover:scale-[1.02] transition-transform duration-300">
                <div class="absolute top-0 right-0 w-32 h-32 bg-red-500/10 rounded-full blur-2xl -translate-y-1/2 translate-x-1/2"></div>
                <div class="relative z-10 flex items-center justify-between">
                    <div>
                         <p class="text-red-400 font-medium text-sm mb-1 uppercase tracking-wider">Inactivas</p>
                        <h3 class="text-3xl font-bold text-white">{{ stats.inactivos }}</h3>
                    </div>
                     <div class="p-3 bg-red-500/10 rounded-xl border border-red-500/20 text-red-400 group-hover:bg-red-500/20 transition-colors">
                        <XCircle class="w-6 h-6" />
                    </div>
                </div>
            </div>

        </div>

        <!-- Modal de Confirmación de Eliminación -->
        <Transition name="fade">
          <div
            v-if="showDeleteModal"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/30"
          >
                <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 p-8 transform animate-scale-in">
                  <div class="flex justify-center mb-6">
                    <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center">
                      <svg
                        class="w-12 h-12 text-red-600"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                      >
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"
                        />
                      </svg>
                    </div>
                  </div>
                  <h2 class="text-2xl font-bold text-gray-800 text-center mb-6">
                    ¿Estás seguro de eliminar esta modalidad?
                  </h2>
                  <div class="flex items-center gap-3">
                    <button
                      @click="showDeleteModal = false"
                      class="flex-1 px-4 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all font-medium"
                    >
                      Cancelar
                    </button>
                    <button
                      @click="handleDelete"
                      class="flex-1 px-4 py-3 bg-red-600 text-white rounded-xl hover:bg-red-700 transition-all font-medium"
                    >
                      Confirmar
                    </button>
                  </div>
                </div>
          </div>
        </Transition>

        <!-- Content Card -->
        <div class="bg-gradient-to-br from-gray-800/80 to-green-950/40 backdrop-blur-xl rounded-2xl border border-green-500/20 shadow-2xl shadow-green-500/5 overflow-hidden relative">
            <div class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-br from-green-500/10 to-lime-400/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
            
            <!-- Buscador y Filtros -->
            <div class="p-6 border-b border-green-700/20 flex flex-col sm:flex-row gap-4 justify-between items-center relative z-10">
                <div class="relative w-full sm:w-96 group">
                    <Search class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400 group-focus-within:text-green-400 transition-colors" />
                    <input 
                        v-model="form.search"
                        type="text" 
                        placeholder="Buscar por nombre..." 
                        class="w-full bg-gray-900/50 border border-green-700/30 rounded-xl py-3 pl-12 pr-4 text-white placeholder-gray-500 focus:outline-none focus:border-green-500/50 focus:ring-2 focus:ring-green-500/20 transition-all backdrop-blur-sm"
                    >
                </div>

            </div>

            <!-- Tabla -->
            <div class="overflow-x-auto relative z-10">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-green-700/20 bg-gray-900/30">
                            <th class="px-6 py-4 text-xs font-bold text-green-100 uppercase tracking-wider">
                                Nombre
                            </th>
                            <th class="px-6 py-4 text-xs font-bold text-green-100 uppercase tracking-wider">
                                Descripción
                            </th>
                            <th class="px-6 py-4 text-xs font-bold text-green-100 uppercase tracking-wider">
                                Estado
                            </th>
                            <th class="px-6 py-4 text-xs font-bold text-green-100 uppercase tracking-wider text-right">
                                Acciones
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-green-700/10">
                        <tr v-for="modalidad in modalidades.data" :key="modalidad.idModalidad" class="group hover:bg-green-500/5 transition-colors">
                            <td class="px-6 py-4">
                                <span class="font-medium text-white group-hover:text-green-50 transition-colors">
                                    {{ modalidad.nombreModalidad }}
                                </span>
                            </td>
                             <td class="px-6 py-4 text-gray-300 max-w-xs truncate" :title="modalidad.descripcion">
                                {{ modalidad.descripcion || 'Sin descripción' }}
                            </td>
                            <td class="px-6 py-4">
                                <span :class="[
                                    'inline-flex items-center px-3 py-1 rounded-full text-xs font-medium border',
                                    modalidad.estado 
                                        ? 'bg-green-500/10 text-green-300 border-green-500/20' 
                                        : 'bg-red-500/10 text-red-300 border-red-500/20'
                                ]">
                                    <span :class="[
                                        'w-1.5 h-1.5 rounded-full mr-2',
                                        modalidad.estado ? 'bg-green-400 animate-pulse' : 'bg-red-400'
                                    ]"></span>
                                    {{ modalidad.estado ? 'Activa' : 'Inactiva' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2 opacity-80 group-hover:opacity-100 transition-opacity">
                                    <Link 
                                        :href="`/modalidades/${modalidad.idModalidad}/edit`"
                                        class="p-2 rounded-lg text-blue-300 hover:bg-blue-500/10 hover:text-blue-200 transition-colors"
                                        title="Editar"
                                    >
                                        <Edit class="w-5 h-5" />
                                    </Link>
                                    <button 
                                        @click="deleteModalidad(modalidad)"
                                        class="p-2 rounded-lg text-red-300 hover:bg-red-500/10 hover:text-red-200 transition-colors"
                                        title="Eliminar"
                                    >
                                        <Trash2 class="w-5 h-5" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="modalidades.data.length === 0">
                            <td colspan="4" class="px-6 py-12 text-center text-gray-400">
                                <div class="flex flex-col items-center gap-3">
                                    <Layers class="w-12 h-12 text-gray-600 mb-2" />
                                    <p class="text-lg font-medium">No se encontraron modalidades</p>
                                    <p class="text-sm">Intenta ajustar los términos de búsqueda</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="p-6 border-t border-green-700/20 bg-gray-900/30">
                 <Pagination :links="modalidades.links" />
            </div>

        </div>
      </div>
    </div>
  </AppSidebarLayout>
</template>

<script setup>
import _ from 'lodash';
import { ref, watch } from 'vue';
import { Link, useForm, router } from '@inertiajs/vue3';
import AppSidebarLayout from '@/layouts/app/AppSidebarLayout.vue';
import Pagination from '@/components/Pagination.vue';
import { Layers, Plus, Search, Edit, Trash2, CheckCircle, XCircle, FileText } from 'lucide-vue-next';

const props = defineProps({
    modalidades: Object,
    filters: Object,
    stats: Object,
});

const form = useForm({
    search: props.filters.search || '',
});

const showDeleteModal = ref(false);
const itemToDelete = ref(null);

watch(
    () => form.search,
    _.debounce((value) => {
        router.get(route('modalidades.index'), { search: value }, { preserveState: true, replace: true });
    }, 300)
);

const deleteModalidad = (item) => {
    itemToDelete.value = item;
    showDeleteModal.value = true;
};

const handleDelete = () => {
    if (itemToDelete.value) {
        router.delete(route('modalidades.destroy', itemToDelete.value.idModalidad));
    }
    showDeleteModal.value = false;
    itemToDelete.value = null;
};
</script>

<style scoped>
.fade-enter-active, .fade-leave-active { transition: opacity 0.3s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
@keyframes scale-in { 0% { transform: scale(0.9); opacity: 0; } 100% { transform: scale(1); opacity: 1; } }
.animate-scale-in { animation: scale-in 0.3s ease-out; }
</style>

