<template>
  <AppSidebarLayout>
    <div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-green-900/20 p-6">
      <div class="max-w-4xl mx-auto">
        
        <!-- Header -->
        <div class="mb-8">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
              <a
                href="/areas"
                @click.prevent="router.visit('/areas')"
                class="p-2 rounded-xl bg-green-950/40 text-green-100/80 hover:text-green-50 hover:bg-green-900/60 transition-all border border-green-700/30 backdrop-blur-sm hover:border-green-600/50 cursor-pointer"
              >
                <ArrowLeft class="w-5 h-5" />
              </a>
              <div class="p-3 bg-gradient-to-br from-green-500/20 to-lime-500/10 rounded-xl border border-green-400/30 backdrop-blur-sm shadow-lg shadow-green-500/10">
                <Layers class="w-6 h-6 text-green-400" />
              </div>
              <div>
                <h1 class="text-2xl font-bold text-white tracking-tight">Detalles del Área</h1>
                <p class="text-green-200/70 text-sm">Información detallada del área</p>
              </div>
            </div>

            <Link
                :href="`/areas/${area.idArea}/edit`"
                class="px-6 py-2.5 bg-gradient-to-r from-green-600 to-lime-500 hover:from-green-700 hover:to-lime-600 text-white font-semibold rounded-xl shadow-lg shadow-green-500/30 transition-all transform hover:scale-105 active:scale-95 border border-green-400/20 flex items-center gap-2"
            >
                <Edit class="w-4 h-4" />
                <span>Editar</span>
            </Link>
          </div>
        </div>

        <!-- Info Card -->
        <div class="bg-gradient-to-br from-gray-800/80 to-green-950/40 backdrop-blur-xl rounded-2xl p-8 border border-green-500/20 shadow-2xl shadow-green-500/5 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-br from-green-500/10 to-lime-400/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
            
            <div class="relative z-10 space-y-8">
                <!-- Name -->
                <div>
                    <label class="text-xs font-bold text-green-400 uppercase tracking-widest mb-2 block">Nombre del Área</label>
                    <p class="text-2xl font-bold text-white">{{ area.nombreArea }}</p>
                </div>

                <!-- Description -->
                <div>
                    <label class="text-xs font-bold text-green-400 uppercase tracking-widest mb-2 block">Descripción</label>
                    <div class="bg-gray-900/40 rounded-xl p-4 border border-green-700/20 backdrop-blur-sm">
                        <p class="text-gray-200 leading-relaxed">{{ area.descripcion || 'Sin descripción disponible.' }}</p>
                    </div>
                </div>

                <!-- Status and Metadata -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="text-xs font-bold text-green-400 uppercase tracking-widest mb-2 block">Estado</label>
                        <div class="flex items-center">
                            <span :class="[
                                'inline-flex items-center px-4 py-1.5 rounded-full text-sm font-semibold border',
                                area.estado 
                                    ? 'bg-green-500/10 text-green-300 border-green-500/20' 
                                    : 'bg-red-500/10 text-red-300 border-red-500/20'
                            ]">
                                <span :class="[
                                    'w-2 h-2 rounded-full mr-2',
                                    area.estado ? 'bg-green-400 animate-pulse' : 'bg-red-400'
                                ]"></span>
                                {{ area.estado ? 'Activa' : 'Inactiva' }}
                            </span>
                        </div>
                    </div>

                    <div>
                        <label class="text-xs font-bold text-green-400 uppercase tracking-widest mb-2 block">Fecha de Registro</label>
                        <div class="flex items-center gap-2 text-gray-300">
                            <Clock class="w-4 h-4 text-green-500/60" />
                            <span>{{ new Date(area.created_at).toLocaleDateString() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
      </div>
    </div>
  </AppSidebarLayout>
</template>

<script setup>
import { router, Link } from '@inertiajs/vue3';
import AppSidebarLayout from '@/layouts/app/AppSidebarLayout.vue';
import { ArrowLeft, Layers, Edit, Clock } from 'lucide-vue-next';

defineProps({
  area: Object,
});
</script>
