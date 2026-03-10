<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Shield, Eye, EyeOff } from 'lucide-vue-next';
import { ref, computed } from 'vue';
import SuccessModal from '@/components/global/SuccessModal.vue';

defineProps<{
    status?: string;
    canResetPassword: boolean;
    canRegister: boolean;
}>();

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const showPassword = ref(false);
const showErrorModal = ref(false);
const errorMessage = ref('');

const submit = () => {
    form.post(route('login'), {
        onFinish: () => {
            form.reset('password');
        },
        onError: (errors) => {
            if (errors.email) {
                errorMessage.value = errors.email;
                showErrorModal.value = true;
            } else if (errors.password) {
                errorMessage.value = errors.password;
                showErrorModal.value = true;
            }

            if (showErrorModal.value) {
                setTimeout(() => {
                    showErrorModal.value = false;
                }, 2000);
            }
        }
    });
};

const loginWithGoogle = () => {
    window.location.href = route('auth.google');
};
</script>

<template>
    <Head title="Login" />

    <!-- Error Modal -->
    <SuccessModal 
        :show="showErrorModal" 
        type="error"
        title="Error de Acceso"
        :message="errorMessage"
        @close="showErrorModal = false"
    />

    <div class="min-h-screen bg-gradient-to-br from-gray-950 via-gray-900 to-green-950 flex items-center justify-center p-6 relative overflow-hidden">
        <!-- Decorative Background Elements -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
            <div class="absolute top-1/4 left-1/4 w-[500px] h-[500px] bg-green-500/20 rounded-full blur-[100px] -translate-x-1/2 -translate-y-1/2 mix-blend-screen animate-pulse"></div>
            <div class="absolute bottom-1/4 right-1/4 w-[500px] h-[500px] bg-lime-500/10 rounded-full blur-[100px] translate-x-1/2 translate-y-1/2 mix-blend-screen animate-pulse delay-1000"></div>
        </div>

        <div class="w-full max-w-[28rem] relative z-10">
            <!-- Glassmorphism Card -->
            <div class="relative bg-white/5 backdrop-blur-2xl rounded-3xl p-8 sm:p-10 border border-white/10 shadow-2xl shadow-black/50 overflow-hidden">
                <!-- Inner glow -->
                <div class="absolute inset-0 bg-gradient-to-b from-white/5 to-transparent pointer-events-none"></div>
                
                <!-- Logo & Header -->
                <div class="flex flex-col items-center mb-6 relative z-10 transition-all duration-500 hover:scale-105">
                    <div class="flex items-center w-full mb-8">
                        <div class="flex-1 h-px bg-gradient-to-r from-transparent via-white/20 to-white/40"></div>
                        <h2 class="px-6 text-2xl font-bold text-white tracking-tight text-center">Iniciar sesión</h2>
                        <div class="flex-1 h-px bg-gradient-to-l from-transparent via-white/20 to-white/40"></div>
                    </div>
                    <img src="/images/cef1.jpg" alt="Escudo" class="h-52 w-auto mb-4 rounded-2xl shadow-2xl drop-shadow-[0_0_25px_rgba(34,197,94,0.4)] object-cover border border-white/10" />
                </div>

                <div v-if="status" class="mb-6 p-4 rounded-xl bg-green-500/10 border border-green-500/20 text-sm font-medium text-green-400 text-center backdrop-blur-sm">
                    {{ status }}
                </div>

                <form @submit.prevent="submit" class="space-y-6 relative z-10">
                    <!-- Email -->
                    <div class="space-y-1.5 group">
                        <label class="text-[10px] font-semibold text-green-300/80 ml-1 uppercase tracking-wider">Email</label>
                        <div class="relative transition-all duration-300 transform group-focus-within:scale-[1.01]">
                            <input
                                v-model="form.email"
                                type="email"
                                required
                                autofocus
                                autocomplete="username"
                                class="w-full bg-black/80 border border-green-500/20 rounded-xl px-4 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-green-400 focus:ring-2 focus:ring-green-400/20 focus:bg-black transition-all duration-300 hover:border-lime-500/40"
                                placeholder="tu@email.com"
                            />
                        </div>
                        <p v-if="form.errors.email" class="text-red-400 text-[10px] ml-1 font-medium mt-1">{{ form.errors.email }}</p>
                    </div>

                    <!-- Password -->
                    <div class="space-y-1.5 group">
                        <label class="text-[10px] font-semibold text-green-300/80 ml-1 uppercase tracking-wider">Contraseña</label>
                        <div class="relative transition-all duration-300 transform group-focus-within:scale-[1.01]">
                            <input
                                v-model="form.password"
                                :type="showPassword ? 'text' : 'password'"
                                required
                                autocomplete="current-password"
                                class="w-full bg-black/80 border border-green-500/20 rounded-xl px-4 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-green-400 focus:ring-2 focus:ring-green-400/20 focus:bg-black transition-all duration-300 hover:border-lime-500/40 pr-12"
                                placeholder="********"
                            />
                            <button 
                                type="button" 
                                @click="showPassword = !showPassword"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-white/30 hover:text-green-400 transition-colors focus:outline-none p-1"
                            >
                                <Eye v-if="!showPassword" class="w-4 h-4" />
                                <EyeOff v-else class="w-4 h-4" />
                            </button>
                        </div>
                        <p v-if="form.errors.password" class="text-red-400 text-[10px] ml-1 font-medium mt-1">{{ form.errors.password }}</p>
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full py-3 bg-gradient-to-r from-green-700 via-green-600 to-lime-500 hover:from-green-600 hover:to-lime-400 text-white font-black rounded-xl shadow-[0_0_20px_rgba(34,197,94,0.4)] transition-all duration-300 transform hover:scale-[1.02] active:scale-[0.98] border border-white/10 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2 mt-4 relative overflow-hidden group uppercase tracking-widest text-sm"
                    >
                        <div class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-500 blur-md"></div>
                        <div v-if="form.processing" class="animate-spin w-4 h-4 border-2 border-white/30 border-t-white rounded-full relative z-10"></div>
                        <span v-else class="relative z-10">INICIAR SESIÓN</span>
                    </button>
                </form>

                    <!-- Divider -->
                    <div class="flex items-center my-6 relative z-10">
                        <div class="flex-1 h-px bg-white/10"></div>
                        <span class="px-4 text-xs text-white/30 uppercase tracking-widest font-medium">o continúa con</span>
                        <div class="flex-1 h-px bg-white/10"></div>
                    </div>

                    <!-- Continuar con Google -->
                    <button
                        type="button"
                        @click="loginWithGoogle"
                        class="w-full flex items-center justify-center gap-3 py-3 px-4 bg-white/5 hover:bg-white/10 border border-white/10 hover:border-white/20 text-white rounded-xl transition-all duration-300 transform hover:scale-[1.01] active:scale-[0.98] relative z-10 group"
                    >
                        <!-- Google Logo SVG -->
                        <svg class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" fill="#FBBC05"/>
                            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                        </svg>
                        <span class="text-xs font-semibold text-white/80 group-hover:text-white transition-colors">Continuar con Google</span>
                    </button> 
            </div>
            
            <!-- Bottom decorative line -->
            <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-3/4 h-px bg-gradient-to-r from-transparent via-green-500/50 to-transparent blur-sm"></div>
        </div>
    </div>
</template>

<style scoped>
/* Force black background and white text for autofill inputs */
input:-webkit-autofill,
input:-webkit-autofill:hover,
input:-webkit-autofill:focus,
input:-webkit-autofill:active {
    -webkit-box-shadow: 0 0 0 1000px #000 inset !important;
    -webkit-text-fill-color: white !important;
    transition: background-color 5000s ease-in-out 0s;
}

/* Optional: improve focus transition */
input {
    transition: all 0.3s ease;
}
</style>
