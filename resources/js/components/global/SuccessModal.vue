<script setup lang="ts">
const props = defineProps<{
    show: boolean;
    title?: string;
    message?: string;
    actionLabel?: string;
    type?: 'success' | 'error';
}>();

const emit = defineEmits(['close', 'action']);

const handleAction = () => {
    emit('action');
    emit('close');
};
</script>

<template>
  <Transition name="fade">
    <div
      v-if="show"
      class="fixed inset-0 z-50 flex items-center justify-center"
    >
      <div :class="[
        'bg-gradient-to-br rounded-2xl shadow-2xl max-w-md w-full mx-4 p-8 border-2 relative overflow-hidden transform animate-scale-in',
        type === 'error' ? 'from-white to-red-50 border-red-500' : 'from-white to-green-50 border-green-500'
      ]">
        <!-- Background decoration -->
        <div :class="[
            'absolute top-0 right-0 w-32 h-32 rounded-full blur-2xl',
            type === 'error' ? 'bg-red-300/20' : 'bg-lime-300/20'
        ]"></div>
        
        <!-- Icono -->
        <div class="flex justify-center mb-6 relative">
          <div :class="[
            'w-20 h-20 rounded-full flex items-center justify-center shadow-lg animate-bounce-slow',
            type === 'error' ? 'bg-gradient-to-br from-red-100 to-orange-100 shadow-red-200/50' : 'bg-gradient-to-br from-green-100 to-lime-100 shadow-green-200/50'
          ]">
            <svg
              v-if="type !== 'error'"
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
            <svg
              v-else
              class="w-12 h-12 text-red-600"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="3"
                d="M6 18L18 6M6 6l12 12"
              />
            </svg>
          </div>
        </div>

        <!-- Título -->
        <h2 :class="[
            'text-2xl font-bold bg-clip-text text-transparent text-center mb-4',
            type === 'error' ? 'bg-gradient-to-r from-red-700 to-orange-600' : 'bg-gradient-to-r from-green-700 to-lime-600'
        ]">
          {{ title || (type === 'error' ? '¡Algo salió mal!' : '¡Operación Exitosa!') }}
        </h2>

        <!-- Mensaje -->
        <p class="text-gray-700 text-center mb-6 leading-relaxed">
          {{ message || (type === 'error' ? 'Ha ocurrido un error inesperado.' : 'La operación se ha completado correctamente en el sistema.') }}
        </p>

        <!-- Botones (Opcional, si se quiere cerrar manualmente) -->
         <div v-if="actionLabel" class="flex justify-center">
             <button
                   @click="handleAction"
                   :class="[
                     'w-full text-white font-semibold py-3 px-6 rounded-xl shadow-lg transition-all duration-300 transform hover:scale-105 active:scale-95',
                     type === 'error' ? 'bg-gradient-to-r from-red-600 to-orange-500 hover:from-red-700 hover:to-orange-600 shadow-red-500/30' : 'bg-gradient-to-r from-green-600 to-lime-500 hover:from-green-700 hover:to-lime-600 shadow-green-500/30'
                   ]"
                 >
                   {{ actionLabel || 'Entendido' }}
             </button>
         </div>
      </div>
    </div>
  </Transition>
</template>

<style scoped>
/* Transición del modal */
.fade-enter-active, .fade-leave-active {
  transition: opacity 0.3s ease;
}
.fade-enter-from, .fade-leave-to {
  opacity: 0;
}

/* Animación de escala para el modal */
@keyframes scale-in {
  0% {
    transform: scale(0.9);
    opacity: 0;
  }
  100% {
    transform: scale(1);
    opacity: 1;
  }
}

.animate-scale-in {
  animation: scale-in 0.3s ease-out;
}

/* Animación de rebote suave */
@keyframes bounce-slow {
  0%, 100% {
    transform: translateY(0);
  }
  50% {
    transform: translateY(-10px);
  }
}

.animate-bounce-slow {
  animation: bounce-slow 2s infinite;
}
</style>
