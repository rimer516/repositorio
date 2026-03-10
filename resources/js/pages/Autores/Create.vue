<template>
  <AppSidebarLayout>
    <div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-green-900/20 p-6">
      <div class="max-w-4xl mx-auto">
        
        <!-- Header -->
        <div class="mb-8">
          <div class="flex items-center gap-4">
            <a
              href="/autores"
              @click.prevent="goBack"
              class="p-2 rounded-xl bg-green-950/40 text-green-100/80 hover:text-green-50 hover:bg-green-900/60 transition-all border border-green-700/30 backdrop-blur-sm hover:border-green-600/50 cursor-pointer"
            >
              <ArrowLeft class="w-5 h-5" />
            </a>
            <div class="p-3 bg-gradient-to-br from-green-500/20 to-lime-500/10 rounded-xl border border-green-400/30 backdrop-blur-sm shadow-lg shadow-green-500/10">
              <User class="w-6 h-6 text-green-400" />
            </div>
            <div>
              <h1 class="text-2xl font-bold text-white tracking-tight">Nuevo Autor</h1>
              <p class="text-green-200/70 text-sm">Registra un nuevo autor en el repositorio</p>
            </div>
          </div>
        </div>

        <!-- Formulario -->
        <div class="bg-gradient-to-br from-gray-800/80 to-green-950/40 backdrop-blur-xl rounded-2xl p-8 border border-green-500/20 shadow-2xl shadow-green-500/5 relative overflow-hidden">
            <!-- Background Decoration -->
            <div class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-br from-green-500/10 to-lime-400/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
            <div class="absolute bottom-0 left-0 w-72 h-72 bg-lime-500/5 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2"></div>
            
            <!-- Modal de Éxito -->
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
                  ¡Autor Registrado Exitosamente!
                </h2>

                <!-- Mensaje -->
                <p class="text-gray-700 text-center mb-6 leading-relaxed">
                  El autor ha sido registrado correctamente en el sistema.
                </p>


              </div>
            </div>
          </Transition>

          <form @submit.prevent="submit" class="space-y-6 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nombres -->
                <div class="space-y-2">
                    <label class="text-sm font-semibold text-green-100 ml-1">Nombres <span class="text-red-400">*</span></label>
                    <input
                        v-model="form.nombres"
                        type="text"
                        class="w-full bg-gray-900/50 border rounded-xl px-4 py-3.5 text-white placeholder-gray-400 focus:outline-none transition-all duration-300 backdrop-blur-sm"
                        :class="form.errors.nombres ? 'border-red-500/50 focus:border-red-400' : 'border-green-700/40 focus:border-green-500'"
                        placeholder="Nombres del autor"
                    />
                    <p v-if="form.errors.nombres" class="text-red-400 text-sm ml-1">{{ form.errors.nombres }}</p>
                </div>

                <!-- Apellidos -->
                <div class="space-y-2">
                    <label class="text-sm font-semibold text-green-100 ml-1">Apellidos <span class="text-red-400">*</span></label>
                    <input
                        v-model="form.apellidos"
                        type="text"
                        class="w-full bg-gray-900/50 border rounded-xl px-4 py-3.5 text-white placeholder-gray-400 focus:outline-none transition-all duration-300 backdrop-blur-sm"
                        :class="form.errors.apellidos ? 'border-red-500/50 focus:border-red-400' : 'border-green-700/40 focus:border-green-500'"
                        placeholder="Apellidos del autor"
                    />
                    <p v-if="form.errors.apellidos" class="text-red-400 text-sm ml-1">{{ form.errors.apellidos }}</p>
                </div>

                <!-- CI -->
                <div class="space-y-2">
                    <label class="text-sm font-semibold text-green-100 ml-1">CI</label>
                    <input
                        v-model="form.ci"
                        type="text"
                        class="w-full bg-gray-900/50 border rounded-xl px-4 py-3.5 text-white placeholder-gray-400 focus:outline-none transition-all duration-300 backdrop-blur-sm"
                        :class="form.errors.ci ? 'border-red-500/50 focus:border-red-400' : 'border-green-700/40 focus:border-green-500'"
                        placeholder="Cédula de Identidad"
                    />
                    <p v-if="form.errors.ci" class="text-red-400 text-sm ml-1">{{ form.errors.ci }}</p>
                </div>

                <!-- Teléfono -->
                <div class="space-y-2">
                    <label class="text-sm font-semibold text-green-100 ml-1">Teléfono</label>
                    <input
                        v-model="form.telefono"
                        type="text"
                        class="w-full bg-gray-900/50 border rounded-xl px-4 py-3.5 text-white placeholder-gray-400 focus:outline-none transition-all duration-300 backdrop-blur-sm"
                        :class="form.errors.telefono ? 'border-red-500/50 focus:border-red-400' : 'border-green-700/40 focus:border-green-500'"
                        placeholder="Teléfono/Celular"
                    />
                    <p v-if="form.errors.telefono" class="text-red-400 text-sm ml-1">{{ form.errors.telefono }}</p>
                </div>

                <!-- Fecha Nacimiento -->
                <div class="space-y-2">
                    <label class="text-sm font-semibold text-green-100 ml-1">Fecha de Nacimiento</label>
                    <input
                        v-model="form.fecha_nacimiento"
                        type="date"
                        class="w-full bg-gray-900/50 border rounded-xl px-4 py-3.5 text-white placeholder-gray-400 focus:outline-none transition-all duration-300 backdrop-blur-sm"
                        :class="form.errors.fecha_nacimiento ? 'border-red-500/50 focus:border-red-400' : 'border-green-700/40 focus:border-green-500'"
                    />
                    <p v-if="form.errors.fecha_nacimiento" class="text-red-400 text-sm ml-1">{{ form.errors.fecha_nacimiento }}</p>
                </div>

                <!-- Género -->
                <div class="space-y-2">
                    <label class="text-sm font-semibold text-green-100 ml-1">Género <span class="text-red-400">*</span></label>
                    <select
                        v-model="form.Genero"
                        class="w-full bg-gray-900/50 border rounded-xl px-4 py-3.5 text-white focus:outline-none transition-all duration-300 backdrop-blur-sm"
                         :class="form.errors.Genero ? 'border-red-500/50 focus:border-red-400' : 'border-green-700/40 focus:border-green-500'"
                    >
                        <option value="" disabled>Seleccione Género</option>
                        <option value="Masculino">Masculino</option>
                        <option value="Femenino">Femenino</option>
                    </select>
                    <p v-if="form.errors.Genero" class="text-red-400 text-sm ml-1">{{ form.errors.Genero }}</p>
                </div>
            </div>

            <!-- Estado -->
            <div class="space-y-3">
              <label class="text-sm font-semibold text-green-100 ml-1">Estado</label>
              <div class="p-5 bg-gradient-to-r from-gray-900/40 to-green-950/30 rounded-xl border border-green-700/30 flex items-center justify-between group hover:border-green-600/50 transition-all duration-300 backdrop-blur-sm">
                  <div class="flex items-center gap-3">
                      <div :class="['w-3 h-3 rounded-full shadow-lg transition-all', form.estado ? 'bg-lime-400 shadow-lime-400/50 animate-pulse-slow' : 'bg-gray-500']"></div>
                      <span :class="['text-sm font-semibold', form.estado ? 'text-lime-300' : 'text-gray-400']">
                        {{ form.estado ? 'Activo' : 'Inactivo' }}
                      </span>
                  </div>
                  
                <label class="relative inline-flex cursor-pointer items-center">
                  <input v-model="form.estado" type="checkbox" class="peer sr-only" />
                  <div class="peer h-7 w-14 rounded-full bg-gray-700 after:absolute after:left-[4px] after:top-[4px] after:h-5 after:w-5 after:rounded-full after:bg-white after:transition-all after:content-[''] peer-checked:bg-gradient-to-r peer-checked:from-green-600 peer-checked:to-lime-500 peer-checked:after:translate-x-7 peer-focus:outline-none peer-focus:ring-3 peer-focus:ring-green-500/40 shadow-inner"></div>
                </label>
              </div>
            </div>

            <!-- Botones action -->
            <div class="flex items-center justify-end gap-4 pt-6 border-t border-green-700/20">
              <button
                type="button"
                @click="goBack"
                class="px-6 py-3 text-green-200/80 hover:text-green-50 hover:bg-green-900/30 rounded-xl transition-all duration-200 font-medium text-sm border border-green-700/20"
              >
                Cancelar
              </button>
              <button
                type="submit"
                :disabled="form.processing"
                class="px-8 py-3 bg-gradient-to-r from-green-600 to-lime-500 hover:from-green-700 hover:to-lime-600 text-white rounded-xl shadow-lg shadow-green-500/30 transition-all duration-300 flex items-center gap-2 font-semibold text-sm disabled:opacity-50 disabled:cursor-not-allowed transform hover:scale-105 active:scale-95 border border-green-400/20"
              >
                <div v-if="form.processing" class="animate-spin rounded-full h-4 w-4 border-2 border-white/30 border-t-white"></div>
                <User v-else class="w-4 h-4" />
                <span>{{ form.processing ? 'Guardando...' : 'Guardar Autor' }}</span>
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
import { ArrowLeft, User } from 'lucide-vue-next';
import { ref, watch } from 'vue';

const showSuccessModal = ref(false);

const form = useForm({
  nombres: '',
  apellidos: '',
  ci: '',
  telefono: '',
  fecha_nacimiento: '',
  Genero: 'Masculino',
  estado: true
});

const goBack = () => {
  router.visit('/autores');
};

const closeSuccessModal = () => {
  showSuccessModal.value = false;
  router.visit('/autores');
};

watch(showSuccessModal, (value) => {
  if (value) {
    setTimeout(() => {
      closeSuccessModal();
    }, 2000);
  }
});

const submit = () => {
  form.post('/autores', {
    preserveScroll: true,
    onSuccess: () => {
      showSuccessModal.value = true;
      form.reset();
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
</style>
