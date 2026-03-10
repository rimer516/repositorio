<template>
    <Head :title="documento.titulo" />
    
    <PublicLayout :authors="autores" :modalidades="modalidades" :fechas="fechas">
        <div class="space-y-8">
            <!-- Title Section -->
            <div class="bg-[#DEEAF6] border border-[#B9D1E7] p-5 rounded-sm shadow-sm">
                <h1 class="text-xl md:text-2xl font-bold text-[#1C365D] uppercase text-left leading-tight">
                    {{ documento.titulo }}
                </h1>
            </div>
 
            <!-- Content Grid -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pt-2">
                <!-- Left Column (Thumbnail) -->
                <div class="md:col-span-4 lg:col-span-3">
                    <!-- PDF Thumbnail -->
                    <div class="border border-gray-200 shadow-sm p-1 bg-white rounded-sm overflow-hidden w-full max-w-[240px] mx-auto md:mx-0">
                        <VuePdfEmbed 
                            v-if="documento.archivo_pdf"
                            :source="'/pdf/serve/' + documento.idDocumento + '?thumbnail=1'" 
                            :page="1"
                            class="w-full h-auto"
                        />
                        <div v-else class="aspect-[3/4] flex items-center justify-center bg-gray-50 border border-gray-100">
                            <span class="text-gray-400 font-mono text-[10px] uppercase tracking-widest">No hay PDF</span>
                        </div>
                    </div>
                </div>
 
                <!-- Right Column (Abstract & Major) -->
                <div class="md:col-span-8 lg:col-span-9 space-y-8">
                    <!-- Resumen -->
                    <div class="space-y-2">
                        <h2 class="text-[14px] font-bold text-[#444444]">Resumen</h2>
                        <p class="text-[#555555] leading-relaxed text-justice text-[15px]">
                            {{ documento.resumen }}
                        </p>
                    </div>
 
                    <!-- Carrera, Modalidad & Área in one row -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                        <div class="space-y-2">
                            <h2 class="text-[14px] font-bold text-[#444444]">Carrera</h2>
                            <p class="text-[#555555] text-[14px]">
                                {{ documento.carrera?.nombreCarrera || 'No especificada' }}
                            </p>
                        </div>
 
                        <div class="space-y-2">
                            <h2 class="text-[14px] font-bold text-[#444444]">Modalidad</h2>
                            <p class="text-[#555555] text-[14px]">
                                {{ documento.modalidad?.nombreModalidad || 'No especificada' }}
                            </p>
                        </div>

                        <div class="space-y-2">
                            <h2 class="text-[14px] font-bold text-[#444444]">Área</h2>
                            <p class="text-[#555555] text-[14px]">
                                {{ documento.area?.nombreArea || 'No especificada' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
 
            <!-- Full Width Metadata Section (Vertical Stack) -->
            <div class="space-y-8 pt-4">
                <!-- File Link -->
                <div v-if="documento.archivo_pdf" class="space-y-3">
                    <h3 class="text-[14px] font-bold text-[#444444]">Ver/Descargar</h3>
                    <div class="flex items-center gap-4">
                        <a 
                            href="#"
                            @click.prevent="handlePdfClick"
                            class="text-[#555555] hover:underline text-[14px] flex items-center gap-2 cursor-pointer group" 
                            :title="documento.archivo_pdf.split('/').pop()"
                        >
                            <Eye class="w-4 h-4 text-blue-500 group-hover:scale-110 transition-transform" />
                            <span class="break-all">{{ documento.archivo_pdf.split('/').pop() }}</span>
                        </a>
                    </div>
                </div>
 
                <!-- Date -->
                <div class="space-y-1">
                    <h3 class="text-[14px] font-bold text-[#444444]">Año de Defensa</h3>
                    <p class="text-[#555555] text-[14px]">{{ documento.anio }}</p>
                </div>
 
                <!-- Author(s) -->
                <div class="space-y-1">
                    <h3 class="text-[14px] font-bold text-[#444444]">Autor</h3>
                    <div class="space-y-1">
                        <p v-for="autor in documento.autores" :key="autor.idAutor" class="text-[#555555] text-[14px]">
                            {{ autor.nombres }} {{ autor.apellidos }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </PublicLayout>
 
    <SuccessModal 
        :show="modalConfig.show" 
        :title="modalConfig.title" 
        :message="modalConfig.message" 
        :type="modalConfig.type"
        :actionLabel="modalConfig.actionLabel"
        @close="modalConfig.show = false"
    />
</template>
 
<script setup>
import { Head, usePage } from '@inertiajs/vue3';
import PublicLayout from '@/layouts/PublicLayout.vue';
import SuccessModal from '@/components/global/SuccessModal.vue';
import { ref, computed } from 'vue';
import VuePdfEmbed from 'vue-pdf-embed';
import { Download, Eye } from 'lucide-vue-next';
 
const props = defineProps({
    documento: Object,
    autores: Array,
    modalidades: Array,
    fechas: Array,
});
 
const page = usePage();
 
// Modal state
const modalConfig = ref({
    show: false,
    title: '',
    message: '',
    type: 'success',
    actionLabel: 'Entendido'
});
 
let modalTimer = null;
 
const showModal = (title, message, type = 'success', actionLabel = 'Entendido') => {
    // Clear any existing timer
    if (modalTimer) clearTimeout(modalTimer);
 
    modalConfig.value = {
        show: true,
        title,
        message,
        type,
        actionLabel
    };
 
    // Auto-close if no action label is provided
    if (!actionLabel) {
        modalTimer = setTimeout(() => {
            modalConfig.value.show = false;
        }, 3000);
    }
};
 
const user = computed(() => page.props.auth.user);
const canAccessPdf = computed(() => {
    if (!user.value || !user.value.rol) return false;
    const role = user.value.rol.nombreRol.toLowerCase();
    return ['administrador', 'estudiante'].includes(role);
});
 
const handlePdfClick = () => {
    if (!canAccessPdf.value) {
        showModal('Acceso denegado', 'Debes estar registrado como estudiante o administrador para ver o descargar este documento.', 'error', null);
        return;
    }

    const baseUrl = '/pdf/serve/' + props.documento.idDocumento;

    // Abrir en nueva pestaña para verlo
    window.open(baseUrl, '_blank');
};
</script>
 
<style scoped>
.text-justice {
    text-align: justify;
}
</style>
