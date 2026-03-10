<template>
  <AppSidebarLayout>
    <div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-green-900/20 p-6">
      <div class="max-w-7xl mx-auto">
        
        <!-- Header -->
        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
          <div class="flex items-center gap-4">
            <div class="p-3 bg-gradient-to-br from-green-500/20 to-lime-500/10 rounded-xl border border-green-400/30 backdrop-blur-sm shadow-lg shadow-green-500/10">
              <Shield class="w-8 h-8 text-green-400" />
            </div>
            <div>
              <h1 class="text-3xl font-bold text-white tracking-tight">Gestión de Roles</h1>
              <p class="text-green-200/70 text-sm mt-1">Administra los roles y permisos del sistema</p>
            </div>
          </div>

          <div class="flex items-center gap-4">
            <Link
              href="/roles/create"
              class="group relative inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-green-600 to-lime-500 hover:from-green-700 hover:to-lime-600 text-white font-semibold rounded-xl shadow-lg shadow-green-500/30 transition-all duration-300 transform hover:scale-105 active:scale-95 border border-green-400/20"
            >
              <Plus class="w-5 h-5" />
              <span>Nuevo Rol</span>
            </Link>
          </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Roles -->
            <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl p-6 border border-green-500/20 shadow-lg relative overflow-hidden group hover:scale-[1.02] transition-transform duration-300">
                <div class="absolute top-0 right-0 w-32 h-32 bg-green-500/10 rounded-full blur-2xl -translate-y-1/2 translate-x-1/2"></div>
                <div class="relative z-10 flex items-center justify-between">
                    <div>
                        <p class="text-green-400 font-medium text-sm mb-1 uppercase tracking-wider">Total Roles</p>
                        <h3 class="text-3xl font-bold text-white">{{ stats.totalRoles }}</h3>
                    </div>
                    <div class="p-3 bg-green-500/10 rounded-xl border border-green-500/20 text-green-400 group-hover:bg-green-500/20 transition-colors">
                        <Shield class="w-6 h-6" />
                    </div>
                </div>
            </div>

            <!-- Total Usuarios Relacionados -->
             <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl p-6 border border-blue-500/20 shadow-lg relative overflow-hidden group hover:scale-[1.02] transition-transform duration-300">
                <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500/10 rounded-full blur-2xl -translate-y-1/2 translate-x-1/2"></div>
                <div class="relative z-10 flex items-center justify-between">
                    <div>
                        <p class="text-blue-400 font-medium text-sm mb-1 uppercase tracking-wider">Total Usuarios</p>
                         <h3 class="text-3xl font-bold text-white">{{ stats.totalUsuarios }}</h3>
                    </div>
                     <div class="p-3 bg-blue-500/10 rounded-xl border border-blue-500/20 text-blue-400 group-hover:bg-blue-500/20 transition-colors">
                        <Users class="w-6 h-6" />
                    </div>
                </div>
            </div>

            <!-- Activos -->
            <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl p-6 border border-emerald-500/20 shadow-lg relative overflow-hidden group hover:scale-[1.02] transition-transform duration-300">
                <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-500/10 rounded-full blur-2xl -translate-y-1/2 translate-x-1/2"></div>
                <div class="relative z-10 flex items-center justify-between">
                    <div>
                        <p class="text-emerald-400 font-medium text-sm mb-1 uppercase tracking-wider">Activos</p>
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
                         <p class="text-red-400 font-medium text-sm mb-1 uppercase tracking-wider">Inactivos</p>
                        <h3 class="text-3xl font-bold text-white">{{ stats.inactivos }}</h3>
                    </div>
                     <div class="p-3 bg-red-500/10 rounded-xl border border-red-500/20 text-red-400 group-hover:bg-red-500/20 transition-colors">
                        <XCircle class="w-6 h-6" />
                    </div>
                </div>
            </div>

        </div>

        <!-- Modal de Confirmación de Baja -->
        <Transition name="fade">
          <div
            v-if="showStatusModal"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/10 transition-all duration-300"
          >
            <div class="bg-gray-900 border border-green-500/30 rounded-2xl shadow-2xl max-w-sm w-full mx-4 p-8 transform animate-scale-in">
              <div class="flex justify-center mb-6">
                <div class="w-20 h-20 bg-green-500/10 rounded-full flex items-center justify-center border border-green-500/20 shadow-[0_0_15px_rgba(34,197,94,0.1)]">
                  <UserX class="w-10 h-10 text-green-400" />
                </div>
              </div>
              <h2 class="text-xl font-bold text-white text-center mb-2">
                ¿Confirmar baja?
              </h2>
              <p class="text-gray-400 text-center mb-8 text-sm">
                ¿Estás seguro de que quieres dar de baja el rol <span class="text-white font-semibold">{{ itemToToggleStatus?.nombreRol }}</span>? Los usuarios con este rol ya no podrán acceder al sistema.
              </p>
              <div class="flex items-center gap-3">
                <button
                  @click="closeStatusModal"
                  class="flex-1 px-4 py-3 bg-gray-800 text-gray-300 rounded-xl hover:bg-gray-700 transition-all font-medium border border-white/5"
                >
                  Cancelar
                </button>
                <button
                  @click="confirmToggleStatus"
                  class="flex-1 px-4 py-3 bg-gradient-to-r from-green-600 to-lime-500 hover:from-green-700 hover:to-lime-600 text-white rounded-xl transition-all font-bold shadow-lg shadow-green-500/20"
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
                        v-model="searchForm.search"
                        type="text" 
                        placeholder="Buscar por nombre..." 
                        class="w-full bg-gray-800/40 border border-green-700/30 rounded-xl py-3 pl-12 pr-4 text-white placeholder-gray-500 focus:outline-none focus:border-green-500/50 focus:ring-2 focus:ring-green-500/20 transition-all"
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
                                Estado
                            </th>
                            <th class="px-6 py-4 text-xs font-bold text-green-100 uppercase tracking-wider text-right">
                                Acciones
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-green-700/10">
                        <tr v-for="rol in roles.data" :key="rol.idRol" class="group hover:bg-green-500/5 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-green-500/10 flex items-center justify-center text-green-400 group-hover:text-green-300 transition-colors">
                                        <Shield class="w-4 h-4" />
                                    </div>
                                    <span class="font-medium text-white group-hover:text-green-50 transition-colors">
                                        {{ rol.nombreRol }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span :class="[
                                    'inline-flex items-center px-3 py-1 rounded-full text-xs font-medium border',
                                    rol.estado 
                                        ? 'bg-green-500/10 text-green-300 border-green-500/20' 
                                        : 'bg-red-500/10 text-red-300 border-red-500/20'
                                ]">
                                    <span :class="[
                                        'w-1.5 h-1.5 rounded-full mr-2',
                                        rol.estado ? 'bg-green-400 animate-pulse' : 'bg-red-400'
                                    ]"></span>
                                    {{ rol.estado ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2 opacity-80 group-hover:opacity-100 transition-opacity">
                                    <Link 
                                        :href="`/roles/${rol.idRol}/edit`"
                                        class="p-2 rounded-lg text-blue-300 hover:bg-blue-500/10 hover:text-blue-200 transition-colors"
                                        title="Editar"
                                    >
                                        <Edit class="w-5 h-5" />
                                    </Link>
                                    <button 
                                        @click="handleToggleStatusClick(rol)"
                                        :class="[
                                            'p-2 rounded-lg transition-colors scale-110',
                                            rol.estado ? 'text-red-400 hover:bg-red-500/10 hover:text-red-300' : 'text-green-400 hover:bg-green-500/10 hover:text-green-300'
                                        ]"
                                        :title="rol.estado ? 'Dar de baja' : 'Activar'"
                                    >
                                        <UserX v-if="rol.estado" class="w-5 h-5" />
                                        <UserCheck v-else class="w-5 h-5" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="roles.data.length === 0">
                            <td colspan="3" class="px-6 py-12 text-center text-gray-400">
                                <div class="flex flex-col items-center gap-3">
                                    <Shield class="w-12 h-12 text-gray-600 mb-2" />
                                    <p class="text-lg font-medium">No se encontraron roles</p>
                                    <p class="text-sm">Intenta ajustar los términos de búsqueda</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="p-6 border-t border-green-700/20 bg-gray-900/30">
                 <Pagination :links="roles.links" />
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
import { Shield, Plus, Search, Edit, UserCheck, UserX, Users, CheckCircle, XCircle } from 'lucide-vue-next';

const props = defineProps({
    roles: Object,
    filters: Object,
    stats: Object,
});

const searchForm = useForm({
    search: props.filters.search || '',
});

const showStatusModal = ref(false);
const itemToToggleStatus = ref(null);

watch(
    () => searchForm.search,
    _.debounce((value) => {
        router.get(route('roles.index'), { search: value }, { preserveState: true, replace: true });
    }, 300)
);

const handleToggleStatusClick = (rol) => {
    if (rol.estado) {
        itemToToggleStatus.value = rol;
        showStatusModal.value = true;
    } else {
        confirmToggleStatusDirectly(rol);
    }
};

const closeStatusModal = () => {
    showStatusModal.value = false;
    itemToToggleStatus.value = null;
};

const confirmToggleStatus = () => {
    if (itemToToggleStatus.value) {
        confirmToggleStatusDirectly(itemToToggleStatus.value);
    }
    closeStatusModal();
};

const confirmToggleStatusDirectly = (rol) => {
    router.post(route('roles.toggle-status', rol.idRol), {}, {
        preserveScroll: true,
    });
};
</script>

<style scoped>
.fade-enter-active, .fade-leave-active { transition: opacity 0.3s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
@keyframes scale-in { 0% { transform: scale(0.9); opacity: 0; } 100% { transform: scale(1); opacity: 1; } }
.animate-scale-in { animation: scale-in 0.3s ease-out; }
</style>

<style scoped>
.fade-enter-active, .fade-leave-active { transition: opacity 0.3s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
@keyframes scale-in { 0% { transform: scale(0.9); opacity: 0; } 100% { transform: scale(1); opacity: 1; } }
.animate-scale-in { animation: scale-in 0.3s ease-out; }
</style>

