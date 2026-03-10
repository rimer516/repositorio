<template>
    <Head title="Inicio" />
    
    <PublicLayout :authors="autores" :modalidades="modalidades" :fechas="fechas" :hideSidebarSearch="hasFilters">
        <!-- SEARCH RESULTS VIEW -->
        <div v-if="hasFilters" class="space-y-6">



            <!-- Search Box Area -->
            <div class="border border-gray-300 rounded-sm overflow-hidden">
                <div class="bg-[#E7E7E8] px-4 py-2 font-bold text-[#575757] border-b border-gray-300">
                    Buscar
                </div>
                <div class="bg-[#EBF0F6] p-4">
                    <div class="flex flex-col md:flex-row gap-2">
                        <select v-model="selectedCarrera" class="border border-gray-300 px-3 py-2 text-sm text-gray-700 bg-white rounded-sm w-full md:w-auto focus:outline-none max-w-xs">
                            <option value="">Todas las carreras</option>
                            <option v-for="carrera in carreras" :key="carrera.idCarrera" :value="carrera.idCarrera">
                                {{ carrera.nombreCarrera }}
                            </option>
                        </select>

                        <div class="relative flex-1">
                            <input 
                                v-model="search"
                                @keyup.enter="handleSearch"
                                type="text" 
                                class="w-full border border-gray-300 px-3 py-2 text-sm text-gray-900 bg-white focus:outline-none focus:border-blue-400 focus:ring-1 focus:ring-blue-400 rounded-sm"
                            />
                        </div>

                        <button 
                            @click="handleSearch" 
                            class="bg-[#Dddddd] text-gray-800 px-6 py-2 hover:bg-gray-400 transition-colors font-bold text-sm border border-gray-400 rounded-sm"
                        >
                            Ir
                        </button>
                    </div>
                     <div class="flex justify-end mt-1">
                         <a href="#" class="text-xs text-[#555555] hover:underline">Mostrar filtros avanzados</a>
                     </div>
                </div>
            </div>

            <!-- Results Count -->
            <div v-if="recentDocuments.data.length > 0">
                <div class="flex justify-between items-end mb-4 border-b border-gray-200 pb-2">
                    <span class="text-sm text-gray-600">
                        Mostrando items {{ recentDocuments.from }}-{{ recentDocuments.to }} de {{ recentDocuments.total }}
                    </span>
                    <button class="p-1 text-gray-400 hover:text-gray-600"><Settings class="w-4 h-4" /></button>
                </div>

                <!-- Results Grid -->
                <div class="space-y-6">
                    <div v-for="doc in recentDocuments.data" :key="doc.idDocumento" class="flex gap-6">
                        <!-- Thumbnail -->
                        <Link 
                            :href="'/documento/' + doc.idDocumento" 
                            @click.capture="handlePdfAccess($event, doc)"
                            class="w-32 h-44 flex-shrink-0 border border-gray-300 shadow-sm flex items-center justify-center bg-white p-1 overflow-hidden hover:opacity-80 transition-opacity"
                        >
                             <VuePdfEmbed 
                                v-if="doc.archivo_pdf"
                                :source="'/pdf/serve/' + doc.idDocumento + '?thumbnail=1'" 
                                :page="1"
                                class="w-full h-auto"
                            />
                            <div v-else class="w-full h-full border border-gray-100 flex items-center justify-center bg-gray-50">
                                <span class="text-[0.6rem] text-gray-400 font-mono">NO PDF</span>
                            </div>
                        </Link>

                        <!-- Content -->
                        <div class="flex-1">
                            <h4 class="text-xl font-bold text-gray-800 mb-1 leading-tight">
                                <Link 
                                    :href="'/documento/' + doc.idDocumento" 
                                    @click.capture="handlePdfAccess($event, doc)"
                                    class="hover:underline hover:text-green-700"
                                >
                                    {{ doc.titulo }}
                                </Link>
                            </h4>
                            <div class="text-base text-gray-600 mb-3">
                                <span v-for="(autor, i) in doc.autores" :key="autor.idAutor" class="uppercase">
                                    <Link :href="'/?autor_id=' + autor.idAutor + '&search=' + autor.nombres + ' ' + autor.apellidos" class="hover:underline hover:text-green-700">
                                        {{ autor.nombres }} {{ autor.apellidos }}
                                    </Link>{{ i < doc.autores.length - 1 ? '; ' : '' }}
                                </span>
                                <span> ({{ doc.anio }})</span>
                            </div>
                            <p class="text-base text-gray-800 line-clamp-3">
                                 <span class="font-bold">Resumen: </span>
                                 {{ doc.resumen }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                 <div class="mt-8 flex justify-center gap-2">
                    <Link 
                        v-for="(link, k) in recentDocuments.links" 
                        :key="k"
                        :href="link.url"
                        v-html="link.label"
                        class="px-3 py-1 border text-sm"
                        :class="[
                            link.active ? 'bg-green-700 text-white border-green-700' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50',
                            !link.url ? 'text-gray-400 cursor-not-allowed' : ''
                        ]"
                    />
                 </div>
            </div>
            
            <div v-else class="py-12 text-center text-gray-500">
                No se encontraron resultados para su búsqueda.
            </div>
        </div>

        <!-- YEARS SECTION VIEW -->
        <div v-else-if="filters.section === 'anios'" class="space-y-6">
            <div class="bg-green-300 border border-green-400 px-4 py-2 mb-4 rounded-sm">
                <h3 class="text-base font-bold text-green-900">Años de Defensa registrados</h3>
            </div>
            
            <p class="text-gray-600 mb-4 text-sm">Elija un año para listar sus documentos</p>
            
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
                <Link 
                    v-for="fecha in fechas" 
                    :key="fecha.anio"
                    :href="'/?anio=' + fecha.anio"
                    class="bg-white border border-gray-200 p-4 rounded-md shadow-sm hover:shadow-md hover:border-green-500 transition-all text-center group"
                >
                    <div class="text-2xl font-bold text-gray-800 group-hover:text-green-700">{{ fecha.anio }}</div>
                    <div class="text-xs text-gray-500 mt-1">{{ fecha.total }} documentos</div>
                </Link>
            </div>
        </div>

        <!-- DEFAULT HOME VIEW -->
        <div v-else>
            <!-- Welcome Message -->
            <div class="mb-8">
                <div class="bg-green-300 border border-green-400 px-4 py-2 mb-4 rounded-sm">
                    <h2 class="text-base font-bold text-green-900">Bienvenido</h2>
                </div>
                <p class="text-gray-800 leading-relaxed text-sm text-justify">
                    El Repositorio Institucional del Instituto Tecnológico Eterazama se constituye en la forma más apropiada para proporcionar acceso abierto a texto completo a diversos recursos de información producida por la comunidad académica. Su modelo de operación sigue estándares internacionales que buscan mantener, preservar y diseminar la información académica, científica, tecnológica y de innovación derivada de las investigaciones, productos educativos y académicos de las Carreras.
                </p>
            </div>
    
            <!-- Communities Section -->
            <div class="mb-8">
                <div class="bg-green-300 border border-green-400 px-4 py-2 mb-4 rounded-sm">
                    <h3 class="text-base font-bold text-green-900">Carreras</h3>
                </div>
                
                <p class="text-gray-600 mb-4 text-sm">Elija una carrera para listar sus colecciones</p>
                
                <ul class="space-y-2 pl-2">
                    <li v-for="carrera in carreras" :key="carrera.idCarrera">
                        <Link :href="'/?carrera_id=' + carrera.idCarrera" class="text-base text-gray-800 hover:text-green-700 hover:underline">
                            {{ carrera.nombreCarrera }}
                        </Link>
                    </li>
                </ul>
            </div>
    
            <!-- Recent Documents Section -->
            <div v-if="recentDocuments.data.length > 0" class="mt-8">
                <div class="bg-green-300 border border-green-400 px-4 py-2 mb-4 rounded-sm">
                     <h3 class="text-base font-bold text-green-900">Envíos Recientes</h3>
                </div>
                
                <div class="space-y-6">
                    <div v-for="doc in recentDocuments.data" :key="doc.idDocumento" class="flex gap-4">
                         <!-- Thumbnail Placeholder -->
                        <Link 
                            :href="'/documento/' + doc.idDocumento" 
                            @click.capture="handlePdfAccess($event, doc)"
                            class="w-20 h-28 flex-shrink-0 border border-gray-300 shadow-sm flex items-center justify-center bg-white p-1 overflow-hidden hover:opacity-80 transition-opacity"
                        >
                            <VuePdfEmbed 
                                v-if="doc.archivo_pdf"
                                :source="'/storage/' + doc.archivo_pdf + '?thumbnail=1'" 
                                :page="1"
                                class="w-full h-auto"
                            />
                             <div v-else class="w-full h-full border border-gray-100 flex items-center justify-center bg-gray-50">
                                 <span class="text-[0.6rem] text-gray-400 font-mono">PDF</span>
                             </div>
                        </Link>
    
                        <div class="flex-1">
                            <h4 class="font-bold text-gray-800 text-base md:text-lg mb-1 leading-tight">
                                <Link 
                                    :href="'/documento/' + doc.idDocumento" 
                                    @click.capture="handlePdfAccess($event, doc)"
                                    class="hover:underline hover:text-green-700"
                                >
                                    {{ doc.titulo }}
                                </Link>
                            </h4>
                            <div class="text-sm text-gray-500 mb-2">
                                <span v-for="(autor, i) in doc.autores" :key="autor.idAutor">
                                    <Link :href="'/?autor_id=' + autor.idAutor + '&search=' + autor.nombres + ' ' + autor.apellidos" class="hover:underline hover:text-green-700">
                                        {{ autor.nombres }} {{ autor.apellidos }}
                                    </Link>{{ i < doc.autores.length - 1 ? '; ' : '' }}
                                </span>
                                <span> ({{ doc.anio }})</span>
                            </div>
                            <p class="text-sm text-gray-600 line-clamp-2">
                                 {{ doc.resumen }}
                            </p>
                        </div>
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
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import PublicLayout from '@/layouts/PublicLayout.vue';
import SuccessModal from '@/components/global/SuccessModal.vue';
import { Settings } from 'lucide-vue-next';
import { ref, watch, computed, onMounted } from 'vue';
import VuePdfEmbed from 'vue-pdf-embed';

const props = defineProps({
    canRegister: Boolean,
    carreras: Array,
    recentDocuments: Object, 
    filters: Object,
    autores: Array,
    modalidades: Array,
    fechas: Array,
});

const page = usePage();
const search = ref(props.filters.search || '');
const selectedCarrera = ref(props.filters.carrera_id || '');
const selectedAutor = ref(props.filters.autor_id || '');
const selectedModalidad = ref(props.filters.modalidad_id || '');
const selectedAnio = ref(props.filters.anio || '');

// Sync search when filters change (e.g. from sidebar)
watch(() => props.filters.search, (newSearch) => {
    search.value = newSearch || '';
});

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

// Check for flash messages on mount and change
const checkFlashes = () => {
    const flash = page.props.flash;
    if (flash.success) {
        showModal('¡Inicio de sesión exitoso!', flash.success, 'success');
        flash.success = null; // Clear to prevent multiple shows
    } else if (flash.visitor_success) {
        showModal('¡Inicio de sesión exitoso!', flash.visitor_success, 'success');
        flash.visitor_success = null;
    } else if (flash.denied) {
        showModal('Acceso denegado', flash.denied, 'error', 'Entendido');
        flash.denied = null;
    }
};

onMounted(checkFlashes);
watch(() => page.props.flash, checkFlashes, { deep: true });

const user = computed(() => page.props.auth.user);
const canAccessPdf = computed(() => {
    if (!user.value || !user.value.rol) return false;
    const role = user.value.rol.nombreRol.toLowerCase();
    return ['administrador', 'estudiante'].includes(role);
});

const handlePdfAccess = (e, doc) => {
    if (!canAccessPdf.value) {
        e.preventDefault();
        showModal(
            'Acceso denegado', 
            'Para ver o descargar este documento, debes estar registrado con tu cuenta de Google.', 
            'error', 
            'Entendido'
        );
        return false;
    }
    return true;
};

const hasFilters = computed(() => {
    return !!(props.filters.search || 
             props.filters.carrera_id || 
             props.filters.autor_id || 
             props.filters.modalidad_id || 
             props.filters.anio ||
             props.filters.section);
});

const handleSearch = () => {
    router.get('/', { 
        search: search.value,
        carrera_id: selectedCarrera.value,
        autor_id: selectedAutor.value,
        modalidad_id: selectedModalidad.value,
        anio: selectedAnio.value
    }, { preserveState: true, preserveScroll: true });
};
</script>
