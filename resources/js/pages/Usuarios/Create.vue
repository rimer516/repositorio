<template>
  <AppSidebarLayout>
    <div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-green-900/20 p-6">
      <div class="max-w-4xl mx-auto">
        
        <!-- Header -->
        <div class="mb-8">
          <div class="flex items-center gap-4">
            <a
              href="/usuarios"
              @click.prevent="goBack"
              class="p-2 rounded-xl bg-green-950/40 text-green-100/80 hover:text-green-50 hover:bg-green-900/60 transition-all border border-green-700/30 backdrop-blur-sm hover:border-green-600/50 cursor-pointer"
            >
              <ArrowLeft class="w-5 h-5" />
            </a>
            <div class="p-3 bg-gradient-to-br from-green-500/20 to-lime-500/10 rounded-xl border border-green-400/30 backdrop-blur-sm shadow-lg shadow-green-500/10">
              <Shield class="w-6 h-6 text-green-400" />
            </div>
            <div>
              <h1 class="text-2xl font-bold text-white tracking-tight">Nuevo Usuario</h1>
              <p class="text-green-200/70 text-sm">Registra un nuevo usuario en el sistema</p>
            </div>
          </div>
        </div>

        <!-- Formulario -->
        <div class="bg-gradient-to-br from-gray-800/80 to-green-950/40 backdrop-blur-xl rounded-2xl p-8 border border-green-500/20 shadow-2xl shadow-green-500/5 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-br from-green-500/10 to-lime-400/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
            <div class="absolute bottom-0 left-0 w-72 h-72 bg-lime-500/5 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2"></div>
            
          <Transition name="fade">
            <div
              v-if="showSuccessModal"
              class="absolute inset-0 z-50 flex items-center justify-center"
            >
              <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 p-8 transform animate-scale-in">
                <div class="flex justify-center mb-6">
                  <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center">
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
                <h2 class="text-2xl font-bold text-gray-800 text-center mb-2">
                  ¡Usuario Registrado Exitosamente!
                </h2>
                <p class="text-gray-600 text-center mb-6">
                  El usuario ha sido registrado correctamente en el sistema.
                </p>
              </div>
            </div>
          </Transition>

          <form @submit.prevent="submit" class="space-y-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nombre -->
                <div class="space-y-2">
                  <label class="text-sm font-semibold text-green-100 ml-1 flex items-center gap-2">
                    <span class="w-1.5 h-1.5 bg-lime-400 rounded-full"></span>
                    Nombre <span class="text-red-400">*</span>
                  </label>
                  <div class="relative group">
                    <input
                      v-model="form.nombre"
                      type="text"
                      maxlength="100"
                      autocomplete="off"
                      @input="(e) => form.nombre = e.target.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '')"
                      class="w-full bg-gray-900/50 border border-green-700/40 rounded-xl px-4 py-3.5 text-white placeholder-gray-400 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/30 transition-all duration-300 backdrop-blur-sm group-hover:border-green-600/60"
                      placeholder="Ej: Juan Pérez"
                    />
                  </div>
                  <p v-if="form.errors.nombre" class="text-red-400 text-sm ml-1">{{ form.errors.nombre }}</p>
                </div>

                <!-- Email -->
                <div class="space-y-2">
                  <label class="text-sm font-semibold text-green-100 ml-1 flex items-center gap-2">
                    <span class="w-1.5 h-1.5 bg-lime-400 rounded-full"></span>
                    Email <span class="text-red-400">*</span>
                  </label>
                  <div class="relative group">
                    <input
                      v-model="form.email"
                      type="email"
                      autocomplete="off"
                      class="w-full bg-gray-900/50 border border-green-700/40 rounded-xl px-4 py-3.5 text-white placeholder-gray-400 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/30 transition-all duration-300 backdrop-blur-sm group-hover:border-green-600/60"
                      placeholder="Ej: juan@example.com"
                    />
                  </div>
                  <p v-if="form.errors.email" class="text-red-400 text-sm ml-1">{{ form.errors.email }}</p>
                </div>

                <!-- CI -->
                <div class="space-y-2">
                  <label class="text-sm font-semibold text-green-100 ml-1 flex items-center gap-2">
                    <span class="w-1.5 h-1.5 bg-lime-400 rounded-full"></span>
                    CI <span class="text-red-400">*</span>
                  </label>
                  <div class="relative group">
                    <input
                      v-model="form.Ci"
                      type="text"
                      autocomplete="off"
                      maxlength="8"
                      @input="(e) => form.Ci = e.target.value.replace(/[^0-9]/g, '')"
                      class="w-full bg-gray-900/50 border border-green-700/40 rounded-xl px-4 py-3.5 text-white placeholder-gray-400 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/30 transition-all duration-300 backdrop-blur-sm group-hover:border-green-600/60"
                      placeholder="Ej: 12345678"
                    />
                  </div>
                  <p v-if="form.errors.Ci" class="text-red-400 text-sm ml-1">{{ form.errors.Ci }}</p>
                </div>

                <!-- Fecha Nacimiento -->
                <div class="space-y-2">
                  <label class="text-sm font-semibold text-green-100 ml-1 flex items-center gap-2">
                    <span class="w-1.5 h-1.5 bg-lime-400 rounded-full"></span>
                    Fecha de Nacimiento <span class="text-red-400">*</span>
                  </label>
                  <div class="relative group">
                    <input
                      v-model="form.fechaNacimiento"
                      type="date"
                      class="w-full bg-gray-900/50 border border-green-700/40 rounded-xl px-4 py-3.5 text-white placeholder-gray-400 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/30 transition-all duration-300 backdrop-blur-sm group-hover:border-green-600/60"
                    />
                  </div>
                  <p v-if="form.errors.fechaNacimiento" class="text-red-400 text-sm ml-1">{{ form.errors.fechaNacimiento }}</p>
                </div>
                
                <!-- Password -->
                <div class="space-y-2">
                  <label class="text-sm font-semibold text-green-100 ml-1 flex items-center gap-2">
                    <span class="w-1.5 h-1.5 bg-lime-400 rounded-full"></span>
                    Contraseña <span class="text-red-400">*</span>
                  </label>
                  <div class="relative group">
                    <input
                      v-model="form.password"
                      :type="showPassword ? 'text' : 'password'"
                      autocomplete="new-password"
                      class="w-full bg-gray-900/50 border border-green-700/40 rounded-xl px-4 py-3.5 text-white placeholder-gray-400 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/30 transition-all duration-300 backdrop-blur-sm group-hover:border-green-600/60 pr-10"
                      placeholder="********"
                    />
                    <button 
                      type="button"
                      @click="showPassword = !showPassword"
                      class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-green-400 transition-colors focus:outline-none"
                    >
                      <Eye v-if="!showPassword" class="w-5 h-5" />
                      <EyeOff v-else class="w-5 h-5" />
                    </button>
                  </div>
                  <p v-if="form.errors.password" class="text-red-400 text-sm ml-1">{{ form.errors.password }}</p>
                </div>

                 <!-- Confirm Password -->
                <div class="space-y-2">
                  <label class="text-sm font-semibold text-green-100 ml-1 flex items-center gap-2">
                    <span class="w-1.5 h-1.5 bg-lime-400 rounded-full"></span>
                    Confirmar Contraseña <span class="text-red-400">*</span>
                  </label>
                  <div class="relative group">
                    <input
                      v-model="form.password_confirmation"
                       :type="showPassword ? 'text' : 'password'"
                       autocomplete="new-password"
                      class="w-full bg-gray-900/50 border border-green-700/40 rounded-xl px-4 py-3.5 text-white placeholder-gray-400 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/30 transition-all duration-300 backdrop-blur-sm group-hover:border-green-600/60"
                      placeholder="********"
                    />
                  </div>
                </div>

                <!-- Rol -->
                <div class="space-y-2">
                  <label class="text-sm font-semibold text-green-100 ml-1 flex items-center gap-2">
                    <span class="w-1.5 h-1.5 bg-lime-400 rounded-full"></span>
                    Rol <span class="text-red-400">*</span>
                  </label>
                  <div class="relative group">
                    <select
                      v-model="form.idRol"
                      class="w-full bg-gray-900/50 border border-green-700/40 rounded-xl px-4 py-3.5 text-white placeholder-gray-400 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/30 transition-all duration-300 backdrop-blur-sm group-hover:border-green-600/60"
                    >
                      <option value="" disabled>Seleccione un rol</option>
                      <option v-for="rol in roles" :key="rol.idRol" :value="rol.idRol" class="bg-gray-800 text-white">
                        {{ rol.nombreRol }}
                      </option>
                    </select>
                  </div>
                  <p v-if="form.errors.idRol" class="text-red-400 text-sm ml-1">{{ form.errors.idRol }}</p>
                </div>
            </div>

            <!-- Estado -->
            <div class="space-y-3">
              <label class="text-sm font-semibold text-green-100 ml-1 flex items-center gap-2">
                <span class="w-1.5 h-1.5 bg-lime-400 rounded-full"></span>
                Estado
              </label>
              <div class="p-5 bg-gradient-to-r from-gray-900/40 to-green-950/30 rounded-xl border border-green-700/30 flex items-center justify-between group hover:border-green-600/50 transition-all duration-300 backdrop-blur-sm">
                  <div class="flex items-center gap-3">
                      <div :class="['w-3 h-3 rounded-full shadow-lg transition-all', form.estado ? 'bg-lime-400 shadow-lime-400/50 animate-pulse-slow' : 'bg-gray-500 shadow-gray-500/30']"></div>
                      <span :class="['text-sm font-semibold transition-colors', form.estado ? 'text-lime-300' : 'text-gray-400']">
                        {{ form.estado ? 'Activo' : 'Inactivo' }}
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
                <Shield v-else class="w-4 h-4" />
                <span>{{ form.processing ? 'Guardando...' : 'Guardar Usuario' }}</span>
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
import { ArrowLeft, Shield, Eye, EyeOff } from 'lucide-vue-next';
import { ref, watch } from 'vue';

const props = defineProps({
  roles: Array,
});

const showSuccessModal = ref(false);
const showPassword = ref(false);

const form = useForm({
  nombre: '',
  email: '',
  Ci: '',
  fechaNacimiento: '',
  password: '',
  password_confirmation: '',
  idRol: '',
  estado: true,
});

const goBack = () => {
  router.visit('/usuarios');
};

const closeSuccessModal = () => {
  showSuccessModal.value = false;
  router.visit('/usuarios');
};

watch(showSuccessModal, (value) => {
  if (value) {
    setTimeout(() => {
      closeSuccessModal();
    }, 2000);
  }
});

const submit = () => {
  form.post(route('usuarios.store'), {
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
