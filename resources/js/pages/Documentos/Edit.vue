<template>
  <AppSidebarLayout>
    <div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-green-900/20 p-6">
      <div class="max-w-4xl mx-auto">
        
        <!-- Header -->
        <div class="mb-8">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
              <a
                href="/documentos"
                @click.prevent="goBack"
                class="p-2 rounded-xl bg-green-950/40 text-green-100/80 hover:text-green-50 hover:bg-green-900/60 transition-all border border-green-700/30 backdrop-blur-sm hover:border-green-600/50 cursor-pointer"
              >
                <ArrowLeft class="w-5 h-5" />
              </a>
              <div class="p-3 bg-gradient-to-br from-green-500/20 to-lime-500/10 rounded-xl border border-green-400/30 backdrop-blur-sm shadow-lg shadow-green-500/10">
                <FileText class="w-6 h-6 text-green-400" />
              </div>
              <div>
                <h1 class="text-2xl font-bold text-white tracking-tight">Editar Documento</h1>
                <p class="text-green-200/70 text-sm">Actualiza la información del documento</p>
              </div>
            </div>

             <button
                @click="confirmDelete"
                class="p-2.5 bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white rounded-xl border border-red-500/20 transition-all duration-300 flex items-center gap-2 backdrop-blur-sm"
                title="Eliminar Documento"
            >
                <Trash2 class="w-5 h-5" />
                <span class="hidden sm:inline font-medium text-sm">Eliminar</span>
            </button>
          </div>
        </div>

        <!-- Formulario -->
        <div class="bg-gradient-to-br from-gray-800/80 to-green-950/40 backdrop-blur-xl rounded-2xl p-8 border border-green-500/20 shadow-2xl shadow-green-500/5 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-br from-green-500/10 to-lime-400/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
            <div class="absolute bottom-0 left-0 w-72 h-72 bg-lime-500/5 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2"></div>
            
          <!-- Modal de Confirmación de Eliminación -->
          <Transition name="fade">
            <div
              v-if="showDeleteModal"
              class="absolute inset-0 z-50 flex items-center justify-center"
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
                  ¿Estás seguro de eliminar este documento?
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

          <Transition name="fade">
            <div
              v-if="showSuccessModal"
              class="absolute inset-0 z-50 flex items-center justify-center"
            >
              <div class="bg-gradient-to-br from-white to-green-50 rounded-2xl shadow-2xl max-w-md w-full mx-4 p-8 border-2 border-green-500 relative overflow-hidden transform animate-scale-in">
                <!-- Background decoration -->
                <div class="absolute top-0 right-0 w-32 h-32 bg-lime-300/20 rounded-full blur-2xl"></div>
                
                <!-- Icono de éxito -->
                <div class="flex justify-center mb-6 relative">
                  <div class="w-20 h-20 bg-gradient-to-br from-green-100 to-lime-100 rounded-full flex items-center justify-center shadow-lg shadow-green-200/50 animate-bounce-slow">
                    <svg
                      class="w-12 h-12 text-green-600"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="3"
                        d="M5 13l4 4L19 7"
                      />
                    </svg>
                  </div>
                </div>

                <!-- Título -->
                <h2 class="text-2xl font-bold bg-gradient-to-r from-green-700 to-lime-600 bg-clip-text text-transparent text-center mb-4">
                  ¡Documento Actualizado Exitosamente!
                </h2>

                <!-- Mensaje -->
                <p class="text-gray-700 text-center mb-6 leading-relaxed">
                  La información del documento ha sido actualizada correctamente en el sistema.
                </p>


              </div>
            </div>
          </Transition>

          <form @submit.prevent="submit" class="space-y-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Título -->
                <div class="col-span-1 md:col-span-2 space-y-2">
                  <label class="text-sm font-semibold text-green-100 ml-1 flex items-center gap-2">
                    <span class="w-1.5 h-1.5 bg-lime-400 rounded-full"></span>
                    Título del Documento <span class="text-red-400">*</span>
                  </label>
                  <div class="relative group">
                    <input
                      v-model="form.titulo"
                      type="text"
                      maxlength="250"
                      class="w-full bg-gray-900/50 border border-green-700/40 rounded-xl px-4 py-3.5 text-white placeholder-gray-400 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/30 transition-all duration-300 backdrop-blur-sm group-hover:border-green-600/60"
                      placeholder="Ingrese el título del documento"
                    />
                  </div>
                  <p v-if="form.errors.titulo" class="text-red-400 text-sm ml-1">{{ form.errors.titulo }}</p>
                </div>

                <!-- Resumen -->
                <div class="col-span-1 md:col-span-2 space-y-2">
                  <label class="text-sm font-semibold text-green-100 ml-1 flex items-center gap-2">
                    <span class="w-1.5 h-1.5 bg-lime-400 rounded-full"></span>
                    Resumen <span class="text-red-400">*</span>
                  </label>
                  <div class="relative group">
                    <textarea
                      v-model="form.resumen"
                      rows="4"
                      class="w-full bg-gray-900/50 border border-green-700/40 rounded-xl px-4 py-3.5 text-white placeholder-gray-400 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/30 transition-all duration-300 backdrop-blur-sm group-hover:border-green-600/60 resize-none"
                      placeholder="Breve descripción del contenido..."
                    ></textarea>
                  </div>
                  <p v-if="form.errors.resumen" class="text-red-400 text-sm ml-1">{{ form.errors.resumen }}</p>
                </div>

                 <!-- Carrera -->
                <div class="space-y-2">
                  <label class="text-sm font-semibold text-green-100 ml-1 flex items-center gap-2">
                    <span class="w-1.5 h-1.5 bg-lime-400 rounded-full"></span>
                    Carrera <span class="text-red-400">*</span>
                  </label>
                  <div class="relative group">
                    <select
                      v-model="form.idCarrera"
                      class="w-full bg-gray-900/50 border border-green-700/40 rounded-xl px-4 py-3.5 text-white placeholder-gray-400 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/30 transition-all duration-300 backdrop-blur-sm group-hover:border-green-600/60"
                    >
                      <option value="" disabled>Seleccione una Carrera</option>
                      <option v-for="carrera in carreras" :key="carrera.idCarrera" :value="carrera.idCarrera" class="bg-gray-800 text-white">
                        {{ carrera.nombreCarrera }}
                      </option>
                    </select>
                  </div>
                  <p v-if="form.errors.idCarrera" class="text-red-400 text-sm ml-1">{{ form.errors.idCarrera }}</p>
                </div>

                <!-- Modalidad -->
                <div class="space-y-2">
                  <label class="text-sm font-semibold text-green-100 ml-1 flex items-center gap-2">
                    <span class="w-1.5 h-1.5 bg-lime-400 rounded-full"></span>
                    Modalidad <span class="text-red-400">*</span>
                  </label>
                  <div class="relative group">
                    <select
                      v-model="form.idModalidad"
                      class="w-full bg-gray-900/50 border border-green-700/40 rounded-xl px-4 py-3.5 text-white placeholder-gray-400 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/30 transition-all duration-300 backdrop-blur-sm group-hover:border-green-600/60"
                    >
                      <option value="" disabled>Seleccione una Modalidad</option>
                      <option v-for="modalidad in modalidades" :key="modalidad.idModalidad" :value="modalidad.idModalidad" class="bg-gray-800 text-white">
                        {{ modalidad.nombreModalidad }}
                      </option>
                    </select>
                  </div>
                  <p v-if="form.errors.idModalidad" class="text-red-400 text-sm ml-1">{{ form.errors.idModalidad }}</p>
                </div>

                <!-- Año -->
                <div class="space-y-2">
                  <label class="text-sm font-semibold text-green-100 ml-1 flex items-center gap-2">
                    <span class="w-1.5 h-1.5 bg-lime-400 rounded-full"></span>
                    Año de Defensa <span class="text-red-400">*</span>
                  </label>
                  <div class="relative group">
                    <input
                      v-model="form.anio"
                      type="number"
                      class="w-full bg-gray-900/50 border border-green-700/40 rounded-xl px-4 py-3.5 text-white placeholder-gray-400 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/30 transition-all duration-300 backdrop-blur-sm group-hover:border-green-600/60"
                    />
                  </div>
                  <p v-if="form.errors.anio" class="text-red-400 text-sm ml-1">{{ form.errors.anio }}</p>
                </div>

                <!-- Área -->
                <div class="space-y-2">
                  <label class="text-sm font-semibold text-green-100 ml-1 flex items-center gap-2">
                    <span class="w-1.5 h-1.5 bg-lime-400 rounded-full"></span>
                    Área <span class="text-red-400">*</span>
                  </label>
                  <div class="relative group">
                    <select
                      v-model="form.idArea"
                      class="w-full bg-gray-900/50 border border-green-700/40 rounded-xl px-4 py-3.5 text-white placeholder-gray-400 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/30 transition-all duration-300 backdrop-blur-sm group-hover:border-green-600/60 transition-all cursor-pointer"
                    >
                      <option value="" disabled>Seleccione una Área</option>
                      <option v-for="area in areas" :key="area.idArea" :value="area.idArea" class="bg-gray-800 text-white">
                        {{ area.nombreArea }}
                      </option>
                    </select>
                  </div>
                  <p v-if="form.errors.idArea" class="text-red-400 text-sm ml-1">{{ form.errors.idArea }}</p>
                </div>

                 <!-- Autores -->
                <div class="col-span-1 space-y-2">
                   <MultiSelect 
                        v-model="form.autores" 
                        :options="autores" 
                        label="full_name" 
                        track-by="idAutor"
                        title="Autores"
                        :max-items="maxAutores"
                        placeholder="Buscar y seleccionar autores..." 
                        :class="{'border-red-500/50': form.errors.autores}"
                   />
                  <p v-if="form.errors.autores" class="text-red-400 text-sm ml-1">{{ form.errors.autores }}</p>
                </div>

                <!-- Archivo PDF -->
                <div class="col-span-1 space-y-2">
                  <label class="text-sm font-semibold text-green-100 ml-1 flex items-center gap-2">
                    <span class="w-1.5 h-1.5 bg-lime-400 rounded-full"></span>
                    Archivo PDF
                    <span class="text-xs text-gray-400 font-normal ml-1">(Opcional si ya existe)</span>
                  </label>
                  
                  <div v-if="documento.archivo_pdf" class="mb-3 flex items-center gap-2 text-sm bg-green-900/20 p-2 rounded-lg border border-green-500/30">
                     <FileText class="w-4 h-4 text-green-400" />
                     <span class="text-green-200">Archivo actual:</span>
                     <a :href="`/storage/${documento.archivo_pdf}`" target="_blank" class="text-lime-400 hover:text-lime-300 underline underline-offset-2">Ver PDF</a>
                  </div>

                  <div class="bg-gray-900/50 border border-green-700/40 rounded-xl p-2.5 flex items-center gap-4 backdrop-blur-sm group-hover:border-green-600/60 transition-all duration-300">
                    <label class="cursor-pointer group flex-shrink-0">
                      <div class="bg-green-600 hover:bg-green-500 text-white px-5 py-2.5 rounded-xl font-bold transition-all duration-300 shadow-lg shadow-green-900/20 active:scale-95">
                        <span>Elegir archivo</span>
                      </div>
                      <input
                        type="file"
                        @input="form.archivo_pdf = $event.target.files[0]"
                        accept=".pdf"
                        class="hidden"
                      />
                    </label>
                    <span class="text-sm text-gray-400 font-medium truncate max-w-[200px]">
                      {{ form.archivo_pdf ? form.archivo_pdf.name : 'No se ha seleccionado ningún archivo' }}
                    </span>
                  </div>
                   <div v-if="form.progress" class="w-full bg-gray-700 rounded-full h-2.5 mt-2">
                        <div class="bg-green-600 h-2.5 rounded-full" :style="{ width: form.progress.percentage + '%' }"></div>
                    </div>
                  <p v-if="form.errors.archivo_pdf" class="text-red-400 text-sm ml-1">{{ form.errors.archivo_pdf }}</p>
                </div>

            </div>

            <!-- Estado -->
            <div class="space-y-3">
              <label class="text-sm font-semibold text-green-100 ml-1 flex items-center gap-2">
                <span class="w-1.5 h-1.5 bg-lime-400 rounded-full"></span>
                Visibilidad
              </label>
              <div class="p-5 bg-gradient-to-r from-gray-900/40 to-green-950/30 rounded-xl border border-green-700/30 flex items-center justify-between group hover:border-green-600/50 transition-all duration-300 backdrop-blur-sm">
                  <div class="flex items-center gap-3">
                      <div :class="['w-3 h-3 rounded-full shadow-lg transition-all', form.estado ? 'bg-lime-400 shadow-lime-400/50 animate-pulse-slow' : 'bg-gray-500 shadow-gray-500/30']"></div>
                      <span :class="['text-sm font-semibold transition-colors', form.estado ? 'text-lime-300' : 'text-gray-400']">
                        {{ form.estado ? 'Visible al público' : 'Oculto' }}
                      </span>
                  </div>
                <label class="relative inline-flex cursor-pointer items-center">
                  <input v-model="form.estado" type="checkbox" class="peer sr-only" />
                  <div class="peer h-7 w-14 rounded-full bg-gray-700 peer-checked:bg-gradient-to-r peer-checked:from-green-600 peer-checked:to-lime-500 peer-checked:after:translate-x-7 after:absolute after:left-[4px] after:top-[4px] after:h-5 after:w-5 after:rounded-full after:bg-white after:transition-all"></div>
                </label>
              </div>
            </div>

            <!-- Botones -->
            <div class="flex items-center justify-end gap-4 pt-6 border-t border-green-700/20">
              <button type="button" @click="goBack" class="px-6 py-3 text-green-200/80 hover:text-green-50 hover:bg-green-900/30 rounded-xl transition-all border border-green-700/20 hover:border-green-600/40 backdrop-blur-sm">
                Cancelar
              </button>
              <button type="submit" :disabled="form.processing" class="px-8 py-3 bg-gradient-to-r from-green-600 to-lime-500 hover:from-green-700 hover:to-lime-600 text-white rounded-xl shadow-lg shadow-green-500/30 transition-all transform hover:scale-105 active:scale-95 border border-green-400/20 flex items-center gap-2 font-semibold disabled:opacity-50">
                <div v-if="form.processing" class="animate-spin rounded-full h-4 w-4 border-2 border-white/30 border-t-white"></div>
                <FileText v-else class="w-4 h-4" />
                <span>{{ form.processing ? 'Actualizando...' : 'Actualizar Documento' }}</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AppSidebarLayout>
</template>

<script setup>
import { useForm, router } from '@inertiajs/vue3';
import AppSidebarLayout from '@/layouts/app/AppSidebarLayout.vue';
import { ArrowLeft, FileText, Upload, Trash2 } from 'lucide-vue-next';
import MultiSelect from '@/components/MultiSelect.vue';
import { ref, watch, computed } from 'vue';

const props = defineProps({
    documento: Object,
    carreras: Array,
    modalidades: Array,
    areas: Array,
    autores: Array,
});

const showSuccessModal = ref(false);
const showDeleteModal = ref(false);

const form = useForm({
    _method: 'PUT', // For handling file upload with PUT
    titulo: props.documento.titulo,
    resumen: props.documento.resumen,
    archivo_pdf: null,
    anio: props.documento.anio,
    idCarrera: props.documento.idCarrera,
    idModalidad: props.documento.idModalidad,
    idArea: props.documento.idArea,
    autores: props.documento.autores.map(a => a.idAutor),
    estado: Boolean(props.documento.estado),
});

// Computed property to determine max authors based on selected modality
const maxAutores = computed(() => {
    const selectedModality = props.modalidades.find(m => m.idModalidad === form.idModalidad);
    if (selectedModality) {
        const nombreNorm = selectedModality.nombreModalidad.toLowerCase().replace(/\s+/g, ' ').trim();
        if (nombreNorm.includes('proyecto de grado')) {
            return 1;
        }
    }
    return null; // Unlimited
});

// Watch for maxAutores changes to enforce limit on existing selection
watch(maxAutores, (newMax) => {
    if (newMax !== null && form.autores.length > newMax) {
        form.autores = form.autores.slice(0, newMax);
    }
});

const goBack = () => {
    router.visit('/documentos');
};

const closeSuccessModal = () => {
    showSuccessModal.value = false;
    router.visit('/documentos');
};

watch(showSuccessModal, (value) => {
    if (value) {
        setTimeout(() => {
            closeSuccessModal();
        }, 2000);
    }
});

const submit = () => {
    form.post(route('documentos.update', props.documento.idDocumento), {
        preserveScroll: true,
        onSuccess: () => {
            showSuccessModal.value = true;
        },
    });
};

const confirmDelete = () => {
    showDeleteModal.value = true;
};

const handleDelete = () => {
    showDeleteModal.value = false;
    router.delete(route('documentos.destroy', props.documento.idDocumento), {
        onSuccess: () => {
            // Backend redirects
        },
    });
};
</script>

<style scoped>
.fade-enter-active, .fade-leave-active { transition: opacity 0.3s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
@keyframes scale-in { 0% { transform: scale(0.9); opacity: 0; } 100% { transform: scale(1); opacity: 1; } }
.animate-scale-in { animation: scale-in 0.3s ease-out; }
@keyframes bounce-slow { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
.animate-bounce-slow { animation: bounce-slow 2s infinite; }
@keyframes pulse-slow { 0%, 100% { opacity: 1; } 50% { opacity: 0.6; } }
.animate-pulse-slow { animation: pulse-slow 2s infinite; }

/* Custom Scrollbar for autores list */
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: rgba(31, 41, 55, 0.5);
    border-radius: 4px;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: rgba(34, 197, 94, 0.5);
    border-radius: 4px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: rgba(34, 197, 94, 0.7);
}
</style>
