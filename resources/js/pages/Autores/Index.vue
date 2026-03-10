<template>
  <AppSidebarLayout>
    <div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-green-900/20 p-6">
      <div class="max-w-7xl mx-auto">
        
        <!-- Header -->
        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
          <div class="flex items-center gap-4">
            <div class="p-3 bg-gradient-to-br from-green-500/20 to-lime-500/10 rounded-xl border border-green-400/30 backdrop-blur-sm shadow-lg shadow-green-500/10">
              <User class="w-8 h-8 text-green-400" />
            </div>
            <div>
              <h1 class="text-3xl font-bold text-white tracking-tight">Gestión de Autores</h1>
              <p class="text-green-200/70 text-sm mt-1">Administra los autores del repositorio</p>
            </div>
          </div>

          <div class="flex items-center gap-4">
            <!-- Import Button -->
            <div class="relative">
              <input
                type="file"
                ref="fileInput"
                @change="handleImport"
                class="hidden"
                accept=".xlsx,.xls,.csv"
              />
              <button
                @click="$refs.fileInput.click()"
                :disabled="importForm.processing"
                class="group relative inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-500 hover:from-blue-700 hover:to-indigo-600 text-white font-semibold rounded-xl shadow-lg shadow-blue-500/30 transition-all duration-300 transform hover:scale-105 active:scale-95 border border-blue-400/20 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                <FileUp class="w-5 h-5" />
                <span>{{ importForm.processing ? 'Importando...' : 'Importar Excel' }}</span>
              </button>
            </div>

            <Link
              href="/autores/create"
              class="group relative inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-green-600 to-lime-500 hover:from-green-700 hover:to-lime-600 text-white font-semibold rounded-xl shadow-lg shadow-green-500/30 transition-all duration-300 transform hover:scale-105 active:scale-95 border border-green-400/20"
            >
              <Plus class="w-5 h-5" />
              <span>Nuevo Autor</span>
            </Link>
          </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Total Autores -->
            <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl p-6 border border-green-500/20 shadow-lg relative overflow-hidden group hover:scale-[1.02] transition-transform duration-300">
                <div class="absolute top-0 right-0 w-32 h-32 bg-green-500/10 rounded-full blur-2xl -translate-y-1/2 translate-x-1/2"></div>
                <div class="relative z-10 flex items-center justify-between">
                    <div>
                        <p class="text-green-400 font-medium text-sm mb-1 uppercase tracking-wider">Total Autores</p>
                        <h3 class="text-3xl font-bold text-white">{{ stats.totalAutores }}</h3>
                    </div>
                    <div class="p-3 bg-green-500/10 rounded-xl border border-green-500/20 text-green-400 group-hover:bg-green-500/20 transition-colors">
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

        <!-- Modal de Confirmación de Eliminación -->
        <Transition name="fade">
          <div
            v-if="showDeleteModal"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 backdrop-blur-sm"
          >
                <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 p-8 transform animate-scale-in">
                  <div class="flex justify-center mb-6">
                    <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center">
                      <Trash2 class="w-12 h-12 text-red-600" />
                    </div>
                  </div>
                  <h2 class="text-2xl font-bold text-gray-800 text-center mb-6">
                    ¿Estás seguro de eliminar este autor?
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

        <!-- Modal de Confirmación de Importación -->
        <Transition name="fade">
          <div
            v-if="showImportConfirmModal"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 backdrop-blur-sm"
          >
                <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 p-8 transform animate-scale-in">
                  <div class="flex justify-center mb-6">
                    <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center">
                      <FileUp class="w-12 h-12 text-blue-600" />
                    </div>
                  </div>
                  <h2 class="text-2xl font-bold text-gray-800 text-center mb-2">
                    ¿Confirmar importación?
                  </h2>
                  <p class="text-gray-600 text-center mb-8">
                    Se procesará el archivo seleccionado y se añadirán los autores a la base de datos.
                  </p>
                  <div class="flex items-center gap-3">
                    <button
                      @click="cancelImport"
                      class="flex-1 px-4 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all font-medium"
                    >
                      Cancelar
                    </button>
                    <button
                      @click="confirmImport"
                      class="flex-1 px-4 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-all font-medium"
                    >
                      Importar Datos
                    </button>
                  </div>
                </div>
          </div>
        </Transition>

        <!-- Modal de Éxito de Importación -->
        <Transition name="fade">
          <div
            v-if="showImportSuccessModal"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm"
          >
            <div class="bg-white rounded-[2rem] shadow-2xl border-4 border-green-500 max-w-sm w-full mx-4 p-8 transform animate-scale-in relative overflow-hidden text-center">
              <div class="flex justify-center mb-6">
                <div class="w-20 h-20 bg-green-50 rounded-full flex items-center justify-center relative">
                   <div class="absolute inset-0 bg-green-100 rounded-full animate-ping opacity-50"></div>
                   <CheckCircle class="w-12 h-12 text-green-500 relative z-10" stroke-width="3" />
                </div>
              </div>
              <h2 class="text-2xl font-black text-green-600 mb-3 tracking-tight">
                ¡Importada Exitosamente!
              </h2>
              <p class="text-gray-600 text-sm font-medium leading-relaxed">
                La lista ha sido procesada y guardada correctamente.
              </p>
            </div>
          </div>
        </Transition>

        <!-- Modal de Error de Importación -->
        <Transition name="fade">
          <div
            v-if="showImportErrorModal"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 backdrop-blur-sm"
          >
                <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full mx-4 p-8 transform animate-scale-in">
                  <div class="flex justify-center mb-6">
                    <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center">
                      <AlertTriangle class="w-12 h-12 text-red-600" />
                    </div>
                  </div>
                  <h2 class="text-2xl font-bold text-gray-800 text-center mb-4">
                    Error al importar
                  </h2>
                  <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-8">
                    <p class="text-red-700 text-sm whitespace-pre-wrap font-mono">
                      {{ importErrorMessage }}
                    </p>
                  </div>
                  <div class="flex justify-center">
                    <button
                      @click="showImportErrorModal = false"
                      class="px-8 py-3 bg-gray-900 text-white rounded-xl hover:bg-gray-800 transition-all font-medium"
                    >
                      Entendido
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
                        placeholder="Buscar por nombre, apellido o CI..." 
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
                                Autor
                            </th>
                            <th class="px-6 py-4 text-xs font-bold text-green-100 uppercase tracking-wider">
                                CI
                            </th>
                             <th class="px-6 py-4 text-xs font-bold text-green-100 uppercase tracking-wider">
                                Género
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
                        <tr v-for="autor in autores.data" :key="autor.idAutor" class="group hover:bg-green-500/5 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-green-500/10 flex items-center justify-center text-green-400 group-hover:text-green-300 transition-colors">
                                        <User class="w-4 h-4" />
                                    </div>
                                    <div>
                                        <div class="font-medium text-white group-hover:text-green-50 transition-colors">
                                            {{ autor.nombres }} {{ autor.apellidos }}
                                        </div>
                                        <div class="text-xs text-gray-400" v-if="autor.telefono">
                                            {{ autor.telefono }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-300">
                                {{ autor.ci || '-' }}
                            </td>
                            <td class="px-6 py-4 text-gray-300">
                                {{ autor.Genero }}
                            </td>
                            <td class="px-6 py-4">
                                <span :class="[
                                    'inline-flex items-center px-3 py-1 rounded-full text-xs font-medium border',
                                    autor.estado 
                                        ? 'bg-green-500/10 text-green-300 border-green-500/20' 
                                        : 'bg-red-500/10 text-red-300 border-red-500/20'
                                ]">
                                    <span :class="[
                                        'w-1.5 h-1.5 rounded-full mr-2',
                                        autor.estado ? 'bg-green-400 animate-pulse' : 'bg-red-400'
                                    ]"></span>
                                    {{ autor.estado ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2 opacity-80 group-hover:opacity-100 transition-opacity">
                                    <Link 
                                        :href="`/autores/${autor.idAutor}/edit`"
                                        class="p-2 rounded-lg text-blue-300 hover:bg-blue-500/10 hover:text-blue-200 transition-colors"
                                        title="Editar"
                                    >
                                        <Edit class="w-5 h-5" />
                                    </Link>
                                    <button 
                                        @click="deleteAutor(autor)"
                                        class="p-2 rounded-lg text-red-300 hover:bg-red-500/10 hover:text-red-200 transition-colors"
                                        title="Eliminar"
                                    >
                                        <Trash2 class="w-5 h-5" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="autores.data.length === 0">
                            <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                                <div class="flex flex-col items-center gap-3">
                                    <User class="w-12 h-12 text-gray-600 mb-2" />
                                    <p class="text-lg font-medium">No se encontraron autores</p>
                                    <p class="text-sm">Intenta ajustar los términos de búsqueda</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="p-6 border-t border-green-700/20 bg-gray-900/30">
                 <Pagination :links="autores.links" />
            </div>

        </div>
      </div>
    </div>
  </AppSidebarLayout>
</template>

<script setup>
import _ from 'lodash';
import { ref, watch } from 'vue';
import { Link, useForm, router, usePage } from '@inertiajs/vue3';
import AppSidebarLayout from '@/layouts/app/AppSidebarLayout.vue';
import Pagination from '@/components/Pagination.vue';
import { User, Plus, Search, Edit, Trash2, Users, CheckCircle, XCircle, FileUp, AlertTriangle } from 'lucide-vue-next';

const page = usePage();
const props = defineProps({
    autores: Object,
    filters: Object,
    stats: Object,
});

const form = useForm({
    search: props.filters.search || '',
});

const importForm = useForm({
    file: null,
});

const fileInput = ref(null);
const showImportConfirmModal = ref(false);
const showImportErrorModal = ref(false);
const showImportSuccessModal = ref(false);
const importErrorMessage = ref('');

const handleImport = (event) => {
    const file = event.target.files[0];
    if (!file) return;

    importForm.file = file;
    showImportConfirmModal.value = true;
};

const confirmImport = () => {
    showImportConfirmModal.value = false;
    importForm.post(route('autores.import'), {
        onSuccess: () => {
            importForm.reset();
            if (fileInput.value) fileInput.value.value = '';
            showImportSuccessModal.value = true;
            setTimeout(() => {
                showImportSuccessModal.value = false;
            }, 2000);
        },
        onError: (errors) => {
            if (fileInput.value) fileInput.value.value = '';
            
            // Defensive handling of errors object
            let errorMessage = 'Ocurrió un error inesperado al importar los datos.';
            
            if (errors && typeof errors === 'object') {
                const values = Object.values(errors);
                if (values.length > 0) {
                    errorMessage = values.join('\n');
                }
            } else if (typeof errors === 'string') {
                errorMessage = errors;
            }
            
            importErrorMessage.value = errorMessage;
            showImportErrorModal.value = true;
        },
        onFinish: () => {
            // Check for flash error if no validation errors were found but something went wrong
            const flashError = page.props.flash?.error;
            if (flashError && !showImportErrorModal.value) {
                importErrorMessage.value = flashError;
                showImportErrorModal.value = true;
            }
        }
    });
};

const cancelImport = () => {
    showImportConfirmModal.value = false;
    importForm.reset();
    if (fileInput.value) fileInput.value.value = '';
};

const showDeleteModal = ref(false);
const itemToDelete = ref(null);

watch(
    () => form.search,
    _.debounce((value) => {
        router.get(route('autores.index'), { search: value }, { preserveState: true, replace: true });
    }, 300)
);

const deleteAutor = (autor) => {
    itemToDelete.value = autor;
    showDeleteModal.value = true;
};

const handleDelete = () => {
    if (itemToDelete.value) {
        router.delete(route('autores.destroy', itemToDelete.value.idAutor), {
            preserveScroll: true,
            preserveState: true,
        });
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
