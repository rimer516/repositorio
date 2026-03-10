<template>
  <AppSidebarLayout>
    <div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-green-900/20 p-6">
      <div class="max-w-4xl mx-auto">
        
        <!-- Header -->
        <div class="mb-8">
          <div class="flex items-center justify-between">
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
                <h1 class="text-2xl font-bold text-white tracking-tight">Editar Usuario</h1>
                <p class="text-green-200/70 text-sm">Actualice la información del usuario</p>
              </div>
            </div>

            <button
                @click="confirmDelete"
                class="p-2.5 bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white rounded-xl border border-red-500/20 transition-all duration-300 flex items-center gap-2 backdrop-blur-sm"
                title="Eliminar Usuario"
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
                  ¿Estás seguro de eliminar este usuario?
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
                  ¡Usuario Actualizado Exitosamente!
                </h2>

                <!-- Mensaje -->
                <p class="text-gray-700 text-center mb-6 leading-relaxed">
                  La información del usuario ha sido actualizada correctamente en el sistema.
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
                      autocomplete="off"
                      class="w-full bg-gray-900/50 border border-green-700/40 rounded-xl px-4 py-3.5 text-white placeholder-gray-400 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/30 transition-all duration-300 backdrop-blur-sm group-hover:border-green-600/60"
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
                      maxlength="8"
                      autocomplete="off"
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
                
                <!-- Password (Optional) -->
                <div class="space-y-2">
                  <label class="text-sm font-semibold text-green-100 ml-1 flex items-center gap-2">
                    <span class="w-1.5 h-1.5 bg-lime-400 rounded-full"></span>
                    Contraseña
                  </label>
                  <div class="relative group">
                    <input
                      v-model="form.password"
                      :type="showPassword ? 'text' : 'password'"
                      autocomplete="new-password"
                      class="w-full bg-gray-900/50 border border-green-700/40 rounded-xl px-4 py-3.5 text-white placeholder-gray-400 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/30 transition-all duration-300 backdrop-blur-sm group-hover:border-green-600/60 pr-10"
                      placeholder="Dejar vacío para mantener actual"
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
                    Confirmar Contraseña
                  </label>
                  <div class="relative group">
                    <input
                      v-model="form.password_confirmation"
                      :type="showPassword ? 'text' : 'password'"
                      autocomplete="new-password"
                      class="w-full bg-gray-900/50 border border-green-700/40 rounded-xl px-4 py-3.5 text-white placeholder-gray-400 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/30 transition-all duration-300 backdrop-blur-sm group-hover:border-green-600/60"
                      placeholder="Dejar vacío para mantener actual"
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
                <span>{{ form.processing ? 'Actualizando...' : 'Actualizar Usuario' }}</span>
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
import { ArrowLeft, Shield, Trash2, Eye, EyeOff } from 'lucide-vue-next';
import { ref, watch } from 'vue';

const props = defineProps({
  usuario: Object,
  roles: Array,
});

const showSuccessModal = ref(false);
const showDeleteModal = ref(false);
const showPassword = ref(false);

const form = useForm({
  nombre: props.usuario.nombre,
  email: props.usuario.email,
  Ci: props.usuario.Ci,
  fechaNacimiento: props.usuario.fechaNacimiento,
  password: '',
  password_confirmation: '',
  idRol: props.usuario.idRol,
  estado: Boolean(props.usuario.estado),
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
  form.put(route('usuarios.update', props.usuario.idUsuario), {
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
    router.delete(route('usuarios.destroy', props.usuario.idUsuario), {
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
</style>
