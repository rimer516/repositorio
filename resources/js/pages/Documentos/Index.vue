<template>
  <AppSidebarLayout>
    <div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-green-900/20 p-6">
      <div class="max-w-7xl mx-auto">
        
        <!-- Header -->
        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
          <div class="flex items-center gap-4">
            <div class="p-3 bg-gradient-to-br from-green-500/20 to-lime-500/10 rounded-xl border border-green-400/30 backdrop-blur-sm shadow-lg shadow-green-500/10">
              <FileText class="w-8 h-8 text-green-400" />
            </div>
            <div>
              <h1 class="text-3xl font-bold text-white tracking-tight">Gestión de Documentos</h1>
              <p class="text-green-200/70 text-sm mt-1">Explora y administra el repositorio académico</p>
            </div>
          </div>

          <div class="flex items-center gap-4">
            <div class="relative" ref="reportDropdownRef">
                <button
                  @click="toggleReportDropdown"
                  class="group relative inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-500 hover:from-blue-700 hover:to-indigo-600 text-white font-semibold rounded-xl shadow-lg shadow-blue-500/30 transition-all duration-300 transform hover:scale-105 active:scale-95 border border-blue-400/20"
                >
                  <FileDown class="w-5 h-5" />
                  <span>Reporte</span>
                  <ChevronDown class="w-4 h-4 ml-1 transition-transform duration-200" :class="{ 'rotate-180': isReportDropdownOpen }" />
                </button>

                <!-- Report Dropdown Menu -->
                <Transition
                    enter-active-class="transition duration-100 ease-out"
                    enter-from-class="transform scale-95 opacity-0"
                    enter-to-class="transform scale-100 opacity-100"
                    leave-active-class="transition duration-75 ease-in"
                    leave-from-class="transform scale-100 opacity-100"
                    leave-to-class="transform scale-95 opacity-0"
                >
                    <div 
                        v-if="isReportDropdownOpen"
                        class="absolute right-0 z-50 mt-2 w-48 bg-gray-900 border border-blue-500/30 rounded-xl shadow-xl backdrop-blur-xl overflow-hidden"
                    >
                        <button 
                            @click="openReportModal('anual')"
                            class="w-full text-left px-4 py-3 text-sm text-gray-300 hover:bg-blue-500/20 hover:text-white transition-colors flex items-center gap-2"
                        >
                            <Calendar class="w-4 h-4 text-blue-400" />
                            Reporte Anual
                        </button>
                        <button 
                            @click="openReportModal('mensual')"
                            class="w-full text-left px-4 py-3 text-sm text-gray-300 hover:bg-blue-500/20 hover:text-white transition-colors flex items-center gap-2 border-t border-blue-500/10"
                        >
                            <Calendar class="w-4 h-4 text-indigo-400" />
                            Reporte Mensual
                        </button>
                        <button 
                            @click="openReportModal('rango')"
                            class="w-full text-left px-4 py-3 text-sm text-gray-300 hover:bg-blue-500/20 hover:text-white transition-colors flex items-center gap-2 border-t border-blue-500/10"
                        >
                            <Calendar class="w-4 h-4 text-emerald-400" />
                            Reporte por Rango
                        </button>
                        <button 
                            @click="openReportAuthorModal"
                            class="w-full text-left px-4 py-3 text-sm text-gray-300 hover:bg-blue-500/20 hover:text-white transition-colors flex items-center gap-2 border-t border-blue-500/10"
                        >
                            <User class="w-4 h-4 text-green-400" />
                            Reporte por Autor
                        </button>
                    </div>
                </Transition>
            </div>
            
             <Link
               href="/documentos/create"
               class="group relative inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-green-600 to-lime-500 hover:from-green-700 hover:to-lime-600 text-white font-semibold rounded-xl shadow-lg shadow-green-500/30 transition-all duration-300 transform hover:scale-105 active:scale-95 border border-green-400/20"
             >
               <Upload class="w-5 h-5" />
               <span>Subir Documento</span>
             </Link>
           </div>
         </div>
 
         <!-- Stats Grid -->
         <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
             <!-- Total Documentos -->
             <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl p-6 border border-green-500/20 shadow-lg relative overflow-hidden group hover:scale-[1.02] transition-transform duration-300">
                 <div class="absolute top-0 right-0 w-32 h-32 bg-green-500/10 rounded-full blur-2xl -translate-y-1/2 translate-x-1/2"></div>
                 <div class="relative z-10 flex items-center justify-between">
                     <div>
                         <p class="text-green-400 font-medium text-sm mb-1 uppercase tracking-wider">Total Documentos</p>
                         <h3 class="text-3xl font-bold text-white">{{ stats.totalDocumentos }}</h3>
                     </div>
                     <div class="p-3 bg-green-500/10 rounded-xl border border-green-500/20 text-green-400 group-hover:bg-green-500/20 transition-colors">
                         <FileText class="w-6 h-6" />
                     </div>
                 </div>
             </div>
 
             <!-- Del año -->
              <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl p-6 border border-blue-500/20 shadow-lg relative overflow-hidden group hover:scale-[1.02] transition-transform duration-300">
                 <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500/10 rounded-full blur-2xl -translate-y-1/2 translate-x-1/2"></div>
                 <div class="relative z-10 flex items-center justify-between">
                     <div>
                         <p class="text-blue-400 font-medium text-sm mb-1 uppercase tracking-wider">De este año</p>
                          <h3 class="text-3xl font-bold text-white">{{ stats.documentosAnio }}</h3>
                     </div>
                      <div class="p-3 bg-blue-500/10 rounded-xl border border-blue-500/20 text-blue-400 group-hover:bg-blue-500/20 transition-colors">
                         <Calendar class="w-6 h-6" />
                     </div>
                 </div>
             </div>
 
             <!-- Activos -->
             <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl p-6 border border-emerald-500/20 shadow-lg relative overflow-hidden group hover:scale-[1.02] transition-transform duration-300">
                 <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-500/10 rounded-full blur-2xl -translate-y-1/2 translate-x-1/2"></div>
                 <div class="relative z-10 flex items-center justify-between">
                     <div>
                         <p class="text-emerald-400 font-medium text-sm mb-1 uppercase tracking-wider">Visibles</p>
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
                          <p class="text-red-400 font-medium text-sm mb-1 uppercase tracking-wider">Ocultos</p>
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
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/30"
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
 
         <!-- Content Card -->
         <div class="bg-gradient-to-br from-gray-800/80 to-green-950/40 backdrop-blur-xl rounded-2xl border border-green-500/20 shadow-2xl shadow-green-500/5 overflow-hidden relative">
             <div class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-br from-green-500/10 to-lime-400/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
             
             <!-- Buscador y Filtros -->
             <div class="p-6 border-b border-green-700/20 flex flex-col xl:flex-row gap-4 justify-between items-start xl:items-center relative z-10">
                 <div class="flex flex-col md:flex-row gap-4 w-full xl:w-auto">
                     <!-- Search -->
                     <div class="relative w-full md:w-80 group">
                         <Search class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400 group-focus-within:text-green-400 transition-colors" />
                         <input 
                             v-model="form.search"
                             type="text" 
                             placeholder="Buscar por título..." 
                             class="w-full bg-gray-900/50 border border-green-700/30 rounded-xl py-3 pl-12 pr-4 text-white placeholder-gray-500 focus:outline-none focus:border-green-500/50 focus:ring-2 focus:ring-green-500/20 transition-all backdrop-blur-sm"
                         >
                     </div>
 
                     <!-- Carrera Filter -->
                     <div class="relative w-full md:w-56 group">
                         <select
                             v-model="form.carrera"
                             class="w-full bg-gray-900/50 border border-green-700/30 rounded-xl py-3 px-4 text-white placeholder-gray-500 focus:outline-none focus:border-green-500/50 focus:ring-2 focus:ring-green-500/20 transition-all backdrop-blur-sm appearance-none cursor-pointer"
                         >
                             <option value="">Todas las carreras</option>
                             <option v-for="carrera in carreras" :key="carrera.idCarrera" :value="carrera.idCarrera" class="bg-gray-800 text-white">
                                 {{ carrera.nombreCarrera }}
                             </option>
                         </select>
                         <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400">
                              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                         </div>
                     </div>
 
                     <!-- Area Filter -->
                     <div class="relative w-full md:w-48 group">
                         <select
                             v-model="form.area"
                             class="w-full bg-gray-900/50 border border-green-700/30 rounded-xl py-3 px-4 text-white placeholder-gray-500 focus:outline-none focus:border-green-500/50 focus:ring-2 focus:ring-green-500/20 transition-all backdrop-blur-sm appearance-none cursor-pointer"
                         >
                             <option value="">Todas las áreas</option>
                             <option v-for="area in areas" :key="area.idArea" :value="area.idArea" class="bg-gray-800 text-white">
                                 {{ area.nombreArea }}
                             </option>
                         </select>
                         <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400">
                              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                         </div>
                     </div>
 
                     <!-- Author Filter -->
                     <div class="relative w-full md:w-56 group">
                         <input
                             v-model="form.autor"
                             type="text"
                             placeholder="Buscar por autor..."
                             class="w-full bg-gray-900/50 border border-green-700/30 rounded-xl py-3 px-4 text-white placeholder-gray-500 focus:outline-none focus:border-green-500/50 focus:ring-2 focus:ring-green-500/20 transition-all backdrop-blur-sm"
                         />
                     </div>
 
                     <div class="relative w-full md:w-32 group">
                         <input
                             v-model="form.anio"
                             type="number"
                             placeholder="Año Defensa"
                              class="w-full bg-gray-900/50 border border-green-700/30 rounded-xl py-3 px-4 text-white placeholder-gray-500 focus:outline-none focus:border-green-500/50 focus:ring-2 focus:ring-green-500/20 transition-all backdrop-blur-sm"
                         />
                     </div>
 
                 </div>
 
 
             </div>
 
             <!-- Tabla -->
             <div class="overflow-x-auto relative z-10">
                 <table class="w-full text-left border-collapse">
                     <thead>
                         <tr class="border-b border-green-700/20 bg-gray-900/30">
                             <th class="px-6 py-4 text-xs font-bold text-green-100 uppercase tracking-wider">
                                 Documento
                             </th>
                             <th class="px-6 py-4 text-xs font-bold text-green-100 uppercase tracking-wider">
                                 Carrera
                             </th>
                             <th class="px-6 py-4 text-xs font-bold text-green-100 uppercase tracking-wider">
                                 Área
                             </th>
                              <th class="px-6 py-4 text-xs font-bold text-green-100 uppercase tracking-wider">
                                 Autores
                             </th>
                             <th class="px-6 py-4 text-xs font-bold text-green-100 uppercase tracking-wider">
                                 Archivo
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
                         <tr v-for="doc in documentos.data" :key="doc.idDocumento" class="group hover:bg-green-500/5 transition-colors">
                             <td class="px-6 py-4">
                                 <div class="flex flex-col">
                                     <span class="font-medium text-white group-hover:text-green-50 transition-colors line-clamp-2" :title="doc.titulo">
                                         {{ doc.titulo }}
                                     </span>
                                     <span class="text-xs text-green-400 mt-1 font-mono bg-green-900/30 px-2 py-0.5 rounded w-fit border border-green-500/20">
                                         {{ doc.anio }}
                                     </span>
                                 </div>
                             </td>
                             <td class="px-6 py-4 text-gray-300 text-sm">
                                 {{ doc.carrera?.nombreCarrera || 'Sin Carrera' }}
                             </td>
                             <td class="px-6 py-4 text-gray-300 text-sm">
                                 {{ doc.area?.nombreArea || 'Sin Área' }}
                             </td>
                             <td class="px-6 py-4">
                                 <div class="flex flex-wrap gap-1.5 align-middle">
                                     <span v-for="autor in doc.autores" :key="autor.idAutor" class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-blue-500/10 text-blue-300 border border-blue-500/20">
                                         {{ autor.nombres }} {{ autor.apellidos }}
                                     </span>
                                     <span v-if="!doc.autores || doc.autores.length === 0" class="text-xs text-gray-500 italic">
                                         Sin autores
                                     </span>
                                 </div>
                             </td>
                             <td class="px-6 py-4">
                                 <button 
                                     v-if="doc.archivo_pdf" 
                                     @click="openPdfViewer(doc)"
                                     class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-red-500/10 text-red-400 border border-red-500/20 hover:bg-red-500/20 transition-colors text-xs font-medium cursor-pointer"
                                     title="Ver PDF"
                                 >
                                     <FileText class="w-3.5 h-3.5" />
                                     PDF
                                 </button>
                                 <span v-else class="text-xs text-gray-500 italic">No disponible</span>
                             </td>
                             <td class="px-6 py-4">
                                 <span :class="[
                                     'inline-flex items-center px-3 py-1 rounded-full text-xs font-medium border',
                                     doc.estado 
                                         ? 'bg-green-500/10 text-green-300 border-green-500/20' 
                                         : 'bg-gray-500/10 text-gray-400 border-gray-500/20'
                                 ]">
                                     <span :class="[
                                         'w-1.5 h-1.5 rounded-full mr-2',
                                         doc.estado ? 'bg-green-400 animate-pulse' : 'bg-gray-400'
                                     ]"></span>
                                     {{ doc.estado ? 'Visible' : 'Oculto' }}
                                 </span>
                             </td>
                             <td class="px-6 py-4 text-right">
                                 <div class="flex items-center justify-end gap-2 opacity-80 group-hover:opacity-100 transition-opacity">
                                     <Link 
                                         :href="`/documentos/${doc.idDocumento}/edit`"
                                         class="p-2 rounded-lg text-blue-300 hover:bg-blue-500/10 hover:text-blue-200 transition-colors"
                                         title="Editar"
                                     >
                                         <Edit class="w-5 h-5" />
                                     </Link>
                                     <button 
                                         v-if="doc.archivo_pdf"
                                         @click="openPdfViewer(doc)"
                                         class="p-2 rounded-lg text-blue-300 hover:bg-blue-500/10 hover:text-blue-200 transition-colors"
                                         title="Ver/Descargar PDF"
                                     >
                                         <Eye class="w-5 h-5" />
                                     </button>
                                     <button 
                                         @click="deleteDocumento(doc)"
                                         class="p-2 rounded-lg text-red-300 hover:bg-red-500/10 hover:text-red-200 transition-colors"
                                         title="Eliminar"
                                     >
                                         <Trash2 class="w-5 h-5" />
                                     </button>
                                 </div>
                             </td>
                         </tr>
                         <tr v-if="documentos.data.length === 0">
                             <td colspan="7" class="px-6 py-12 text-center text-gray-400">
                                 <div class="flex flex-col items-center gap-3">
                                     <FileText class="w-12 h-12 text-gray-600 mb-2" />
                                     <p class="text-lg font-medium">No se encontraron documentos</p>
                                     <p class="text-sm">Intenta ajustar los filtros de búsqueda</p>
                                 </div>
                             </td>
                         </tr>
                     </tbody>
                 </table>
             </div>
 
             <!-- Pagination -->
             <div class="p-6 border-t border-green-700/20 bg-gray-900/30">
                  <Pagination :links="documentos.links" />
             </div>
 
         </div>
       </div>
     </div>
 
     <PdfViewerModal 
         v-model:open="showPdfModal"
         :url="selectedPdfUrl"
         :title="selectedPdfTitle"
     />
     
     <ReportYearModal
         v-model:open="showReportModal"
         :type="reportType"
     />

     <ReportAuthorModal
         v-model:open="showReportAuthorModal"
         :autores="autoresList"
     />
   </AppSidebarLayout>
 </template>
 
 <script setup>
 import _ from 'lodash';
 import { ref, watch, onMounted, onUnmounted } from 'vue';
 import { Link, useForm, router } from '@inertiajs/vue3';
 import AppSidebarLayout from '@/layouts/app/AppSidebarLayout.vue';
 import Pagination from '@/components/Pagination.vue';
 import { FileText, Upload, Search, Edit, Trash2, CheckCircle, XCircle, Calendar, GraduationCap, FileDown, ChevronDown, User, Eye, Download } from 'lucide-vue-next';
 
 const props = defineProps({
     documentos: Object,
     carreras: Array,
     areas: Array,
     autoresList: Array, // Received from controller
     filters: Object,
     stats: Object,
 });
 
 const form = useForm({
     search: props.filters.search || '',
     carrera: props.filters.carrera || '',
     area: props.filters.area || '',
     autor: props.filters.autor || '',
     anio: props.filters.anio || '',
 });
 
 const showDeleteModal = ref(false);
 const itemToDelete = ref(null);
 
 watch(
     () => form,
     _.debounce(() => {
         router.get(route('documentos.index'), form, { preserveState: true, replace: true });
     }, 300),
     { deep: true }
 );
 
 const deleteDocumento = (doc) => {
     itemToDelete.value = doc;
     showDeleteModal.value = true;
 };
 
 const handleDelete = () => {
     if (itemToDelete.value) {
         router.delete(route('documentos.destroy', itemToDelete.value.idDocumento));
     }
     showDeleteModal.value = false;
     itemToDelete.value = null;
 };
 
 // PDF Viewer Logic
 import PdfViewerModal from '@/components/PdfViewerModal.vue';
 import ReportYearModal from '@/components/ReportYearModal.vue';
 import ReportAuthorModal from '@/components/ReportAuthorModal.vue';
 
 const showPdfModal = ref(false);
 const selectedPdfUrl = ref('');
 const selectedPdfTitle = ref('');
 
 const openPdfViewer = (doc) => {
    const baseUrl = '/pdf/serve/' + doc.idDocumento;

    // Abrir en nueva pestaña para verlo
    window.open(baseUrl, '_blank');
};
 
 const showReportModal = ref(false);
 const showReportAuthorModal = ref(false); // State for author modal
 const reportType = ref('anual'); // Default
 
 const isReportDropdownOpen = ref(false);
 const reportDropdownRef = ref(null);
 
 const toggleReportDropdown = () => {
     isReportDropdownOpen.value = !isReportDropdownOpen.value;
 };
 
 const openReportModal = (type) => {
     reportType.value = type;
     showReportModal.value = true;
     isReportDropdownOpen.value = false;
 };

 const openReportAuthorModal = () => {
     showReportAuthorModal.value = true;
     isReportDropdownOpen.value = false;
 };
 
 // Close report dropdown when clicking outside
 const handleClickOutside = (event) => {
     if (reportDropdownRef.value && !reportDropdownRef.value.contains(event.target)) {
         isReportDropdownOpen.value = false;
     }
 };
 
 onMounted(() => {
     document.addEventListener('click', handleClickOutside);
 });
 
 onUnmounted(() => {
     document.removeEventListener('click', handleClickOutside);
 });
 
 </script>
 
 <style scoped>
 .fade-enter-active, .fade-leave-active { transition: opacity 0.3s ease; }
 .fade-enter-from, .fade-leave-to { opacity: 0; }
 @keyframes scale-in { 0% { transform: scale(0.9); opacity: 0; } 100% { transform: scale(1); opacity: 1; } }
 .animate-scale-in { animation: scale-in 0.3s ease-out; }
 </style>

