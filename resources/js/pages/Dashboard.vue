<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem, type Documento, type DashboardStats } from '@/types';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ref, onMounted, onUnmounted, computed } from 'vue';
import SuccessModal from '@/components/global/SuccessModal.vue';
import { 
    FileText, 
    Users, 
    GraduationCap, 
    PenTool, 
    Upload, 
    Clock, 
    ArrowRight,
    Layers 
} from 'lucide-vue-next';
import {
  Chart as ChartJS,
  Title,
  Tooltip,
  Legend,
  BarElement,
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  Filler
} from 'chart.js';
import { Bar } from 'vue-chartjs';

ChartJS.register(CategoryScale, LinearScale, BarElement, Title, Tooltip, Legend, PointElement, LineElement, Filler);

interface ChartData {
    month?: number;
    year?: number;
    day?: string;
    date?: string;
    count: number;
}

const props = defineProps<{
    stats: DashboardStats;
    charts: {
        documentsPerMonth: ChartData[];
        documentsPerDay: ChartData[];
    };
    documentosRecientes: Documento[];
}>();

const { props: pageProps } = usePage() as any;
const showSuccessModal = ref(!!pageProps.flash?.success);
const successMessage = ref(pageProps.flash?.success || '');

// Clock Logic
const currentTime = ref(new Date());
let timer: ReturnType<typeof setInterval>;

onMounted(() => {
    timer = setInterval(() => {
        currentTime.value = new Date();
    }, 1000);

    // Auto-close success modal after 2 seconds
    if (showSuccessModal.value) {
        setTimeout(() => {
            showSuccessModal.value = false;
        }, 2000);
    }
});

onUnmounted(() => {
    clearInterval(timer);
});

// Chart Configuration
const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            display: false
        },
        tooltip: {
            backgroundColor: 'rgba(17, 24, 39, 0.9)',
            titleColor: '#fff',
            bodyColor: '#fff',
            padding: 12,
            cornerRadius: 8,
            displayColors: false,
            titleFont: {
                size: 14,
                weight: 'bold' as const
            }
        }
    },
    scales: {
        x: {
            grid: {
                display: false
            },
            ticks: {
                color: '#9ca3af',
                font: {
                    size: 11
                }
            }
        },
        y: {
            beginAtZero: true,
            grid: {
                color: 'rgba(255, 255, 255, 0.05)',
                drawBorder: false
            },
            ticks: {
                color: '#9ca3af',
                stepSize: 1,
                padding: 10,
                font: {
                    size: 11
                }
            },
            border: {
                display: false
            }
        }
    },
    layout: {
        padding: {
            top: 20 // Add space for labels
        }
    }
};

const dataLabelsPlugin = {
  id: 'dataLabels',
  afterDatasetsDraw(chart: any) {
    const { ctx } = chart;
    chart.data.datasets.forEach((dataset: any, i: number) => {
      const meta = chart.getDatasetMeta(i);
      meta.data.forEach((bar: any, index: number) => {
        const data = dataset.data[index] as number;
        if (data > 0) { // Only draw if > 0 to keep it clean, or >= 0 if desired. User shows 1s.
            ctx.fillStyle = '#ffffff';
            ctx.font = 'bold 12px sans-serif';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'bottom';
            ctx.fillText(data.toString(), bar.x, bar.y - 5);
        }
      });
    });
  }
};

const monthlyChartData = computed(() => {
    const months = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
    // Data is already strictly ordered 1-12 from backend
    const labels = months;
    const data = props.charts?.documentsPerMonth.map(d => d.count);

    return {
        labels: labels,
        datasets: [{
            label: 'Documentos',
            backgroundColor: '#4ade80',
            borderRadius: 4,
            barPercentage: 0.7,
            categoryPercentage: 0.8,
            data: data || []
        }]
    };
});

const dailyChartData = computed(() => {
    // Data is already strictly ordered Mon-Sun from backend
    const labels = props.charts?.documentsPerDay.map(d => d.day?.substring(0, 3)); // Mon, Tue, etc
    const data = props.charts?.documentsPerDay.map(d => d.count);

    return {
        labels: labels || [],
        datasets: [{
            label: 'Documentos',
            backgroundColor: '#a3e635',
            borderRadius: 4,
            barPercentage: 0.7,
            categoryPercentage: 0.8,
            data: data || []
        }]
    };
});

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
];

const statCards = [
    { 
        title: 'Total Documentos', 
        value: props.stats?.totalDocumentos || 0, 
        icon: FileText, 
        color: 'text-blue-400', 
        bg: 'bg-blue-500/10', 
        border: 'border-blue-500/20' 
    },
    { 
        title: 'Usuarios Registrados', 
        value: props.stats?.totalUsuarios || 0, 
        icon: Users, 
        color: 'text-green-400', 
        bg: 'bg-green-500/10', 
        border: 'border-green-500/20' 
    },
    { 
        title: 'Carreras', 
        value: props.stats?.totalCarreras || 0, 
        icon: GraduationCap, 
        color: 'text-purple-400', 
        bg: 'bg-purple-500/10', 
        border: 'border-purple-500/20' 
    },
    { 
        title: 'Autores', 
        value: props.stats?.totalAutores || 0, 
        icon: PenTool, 
        color: 'text-amber-400', 
        bg: 'bg-amber-500/10', 
        border: 'border-amber-500/20' 
    },
    { 
        title: 'Modalidades', 
        value: props.stats?.totalModalidades || 0, 
        icon: Layers, 
        color: 'text-rose-400', 
        bg: 'bg-rose-500/10', 
        border: 'border-rose-500/20' 
    },
];

// Report Audit Logic
const isReportModalOpen = ref(false);
const reportMode = ref('anual'); // 'anual' or 'rango'
const selectedYear = ref(new Date().getFullYear());
const fechaInicio = ref('');
const fechaFin = ref('');

const years = computed(() => {
    const currentYear = new Date().getFullYear();
    const startYear = 2024;
    const yearsArray = [];
    for (let y = currentYear; y >= startYear; y--) {
        yearsArray.push(y);
    }
    return yearsArray;
});

const generateAuditPdf = () => {
    const params: any = {};
    if (reportMode.value === 'rango') {
        if (!fechaInicio.value || !fechaFin.value) return;
        params.fecha_inicio = fechaInicio.value;
        params.fecha_fin = fechaFin.value;
    } else {
        params.anio = selectedYear.value;
    }

    window.open(route('reporte.auditoria', params), '_blank');
    isReportModalOpen.value = false;
};
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <!-- Success Modal -->
        <SuccessModal 
            :show="showSuccessModal" 
            :title="'¡Bienvenido, ' + pageProps.auth.user?.nombre + '!'"
            :message="'Iniciaste sesión correctamente como ' + (pageProps.auth.user?.rol?.nombreRol || 'Usuario')"
            @close="showSuccessModal = false"
        />
        <div class="flex h-full flex-1 flex-col gap-6 overflow-y-auto p-6 bg-gradient-to-br from-gray-900 via-gray-800 to-green-900/20">
            <!-- Header Section -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-white tracking-tight">Panel Principal</h1>
                    <p class="text-gray-400 text-sm">Resumen general del repositorio académico</p>
                </div>
                
                <!-- Right side: Report Button + Digital Clock -->
                <div class="flex items-center gap-4">
                    <!-- Audit Report Button -->
                    <button
                        @click="isReportModalOpen = true"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-500/20 border border-blue-500/30 text-blue-300 hover:bg-blue-500/30 hover:text-white transition-all font-semibold text-sm shadow-lg shadow-blue-900/20"
                    >
                        <FileText class="w-4 h-4" />
                        Reporte de Descargas
                    </button>

                    <!-- Digital Clock -->
                    <div class="text-right">
                        <div class="flex items-center justify-end gap-3 text-green-50">
                            <Clock class="w-8 h-8 text-green-400 opacity-80" />
                            <div class="text-4xl font-bold font-mono tracking-wider border-b border-green-500/30 pb-1">
                                {{ currentTime.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: false }) }}
                            </div>
                        </div>
                        <div class="text-green-400/80 text-sm font-medium capitalize mt-1">
                            {{ currentTime.toLocaleDateString([], { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }) }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Grid - now with 5 columns on XL screens, wrapping on smaller -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">
                <div v-for="(stat, index) in statCards" :key="index" 
                    class="relative overflow-hidden rounded-2xl p-6 backdrop-blur-xl border transition-all duration-300 hover:scale-[1.02]"
                    :class="[stat.bg, stat.border]"
                >
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-400 mb-1">{{ stat.title }}</p>
                            <h3 class="text-3xl font-bold text-white">{{ stat.value }}</h3>
                        </div>
                        <div class="p-3 rounded-xl bg-white/5 backdrop-blur-sm">
                            <component :is="stat.icon" class="w-6 h-6" :class="stat.color" />
                        </div>
                    </div>
                    <!-- Decorative circle -->
                    <div class="absolute -bottom-4 -right-4 w-24 h-24 rounded-full opacity-10 blur-2xl" :class="stat.color.replace('text', 'bg')"></div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Monthly Chart -->
                <div class="rounded-2xl border border-gray-700/50 bg-gray-900/50 backdrop-blur-xl p-6">
                    <h3 class="text-white font-bold mb-4 flex items-center gap-2">
                        <FileText class="w-5 h-5 text-green-400" />
                        Cantidad de Documentos subidos por Mes
                    </h3>
                    <div class="h-64">
                         <Bar :data="monthlyChartData" :options="chartOptions" :plugins="[dataLabelsPlugin]" />
                    </div>
                </div>

                <!-- Daily Chart -->
                <div class="rounded-2xl border border-gray-700/50 bg-gray-900/50 backdrop-blur-xl p-6">
                    <h3 class="text-white font-bold mb-4 flex items-center gap-2">
                        <Clock class="w-5 h-5 text-lime-400" />
                        Cantidad de Documentos subidos por Dia
                    </h3>
                    <div class="h-64">
                        <Bar :data="dailyChartData" :options="chartOptions" :plugins="[dataLabelsPlugin]" />
                    </div>
                </div>
            </div>

            <!-- Recent Activity + Quick Actions -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Recent Documents List -->
                <div class="lg:col-span-2 rounded-2xl border border-green-700/20 bg-gray-900/50 backdrop-blur-xl overflow-hidden shadow-xl">
                    <div class="p-6 border-b border-green-700/20 flex items-center justify-between">
                        <h2 class="text-lg font-bold text-white flex items-center gap-2">
                            <Clock class="w-5 h-5 text-green-400" />
                            Documentos Recientes
                        </h2>
                        <Link href="/documentos" class="text-sm text-green-400 hover:text-green-300 transition-colors flex items-center gap-1">
                            Ver todos <ArrowRight class="w-4 h-4" />
                        </Link>
                    </div>
                    
                    <div class="p-0">
                        <div v-if="documentosRecientes && documentosRecientes.length > 0" class="divide-y divide-green-700/10">
                            <div v-for="doc in documentosRecientes" :key="doc.idDocumento" 
                                class="p-4 hover:bg-white/5 transition-colors group flex items-center gap-4"
                            >
                                <div class="p-3 rounded-lg bg-red-500/10 border border-red-500/20 text-red-400 group-hover:bg-red-500/20 transition-colors">
                                    <FileText class="w-6 h-6" />
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-white font-medium truncate group-hover:text-green-400 transition-colors">
                                        {{ doc.titulo }}
                                    </h4>
                                    <div class="flex items-center gap-3 text-sm text-gray-400 mt-1">
                                        <span class="flex items-center gap-1">
                                            <GraduationCap class="w-3 h-3" />
                                            {{ doc.carrera?.nombreCarrera || 'Sin carrera' }}
                                        </span>
                                        <span class="w-1 h-1 rounded-full bg-gray-600"></span>
                                        <span>{{ new Date(doc.created_at).toLocaleDateString() }}</span>
                                    </div>
                                </div>
                                <Link 
                                    :href="`/documentos/${doc.idDocumento}/edit`"
                                    class="p-2 rounded-lg text-gray-400 hover:text-white hover:bg-white/10 transition-all opacity-0 group-hover:opacity-100"
                                    title="Editar"
                                >
                                    <ArrowRight class="w-5 h-5" />
                                </Link>
                            </div>
                        </div>
                        <div v-else class="p-8 text-center text-gray-400">
                            <Clock class="w-12 h-12 mx-auto mb-3 opacity-20" />
                            <p>No hay documentos recientes</p>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions Only (System Status Removed) -->
                <div class="space-y-6">
                    <!-- Quick Upload Card -->
                    <div class="rounded-2xl border border-lime-500/20 bg-gradient-to-br from-lime-900/20 to-green-900/20 backdrop-blur-xl p-6 relative overflow-hidden group">
                        <div class="absolute inset-0 bg-gradient-to-r from-lime-500/10 to-green-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        <h3 class="text-white font-bold text-lg mb-2 relative z-10">¿Nuevo trabajo de grado?</h3>
                        <p class="text-green-200/70 text-sm mb-6 relative z-10">
                            Sube y registra nuevos Proyectos de grado, Emprendimientos al repositorio.
                        </p>
                        <Link 
                            href="/documentos/create" 
                            class="w-full py-3 px-4 rounded-xl bg-lime-500/20 border border-lime-500/30 text-lime-300 hover:bg-lime-500/30 hover:text-white transition-all flex items-center justify-center gap-2 font-semibold relative z-10"
                        >
                            <Upload class="w-4 h-4" />
                            Comenzar Subida
                        </Link>
                    </div>


                </div>
            </div>
        </div>

        <!-- Year Selector Modal -->
        <div v-if="isReportModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/80 backdrop-blur-sm">
            <div class="bg-gray-800 border border-gray-700 rounded-2xl w-full max-w-md shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-300">
                <div class="p-6">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="p-3 rounded-xl bg-blue-500/10 text-blue-400">
                            <FileText class="w-6 h-6" />
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white">Generar Reporte de Auditoría</h3>
                            <p class="text-gray-400 text-sm">Selecciona el año para filtrar la actividad</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <!-- Mode Selector -->
                        <div class="flex p-1 bg-gray-900 rounded-xl border border-gray-700/50 mb-4">
                            <button 
                                @click="reportMode = 'anual'"
                                :class="[
                                    'flex-1 py-2 px-4 rounded-lg text-sm font-bold transition-all',
                                    reportMode === 'anual' ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-400 hover:text-gray-200'
                                ]"
                            >
                                Anual
                            </button>
                            <button 
                                @click="reportMode = 'rango'"
                                :class="[
                                    'flex-1 py-2 px-4 rounded-lg text-sm font-bold transition-all',
                                    reportMode === 'rango' ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-400 hover:text-gray-200'
                                ]"
                            >
                                Rango de Fechas
                            </button>
                        </div>

                        <!-- Year Selection -->
                        <div v-if="reportMode === 'anual'">
                            <label class="block text-sm font-medium text-gray-400 mb-2">Año del Reporte</label>
                            <select 
                                v-model="selectedYear"
                                class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-blue-500 transition-all outline-none"
                            >
                                <option v-for="year in years" :key="year" :value="year">{{ year }}</option>
                            </select>
                        </div>

                        <!-- Date Range Selection -->
                        <div v-else class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">Fecha Inicio</label>
                                <input 
                                    type="date" 
                                    v-model="fechaInicio"
                                    class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-2.5 text-white focus:ring-2 focus:ring-blue-500 transition-all outline-none text-sm"
                                />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">Fecha Fin</label>
                                <input 
                                    type="date" 
                                    v-model="fechaFin"
                                    class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-2.5 text-white focus:ring-2 focus:ring-blue-500 transition-all outline-none text-sm"
                                />
                            </div>
                        </div>

                        <div class="flex gap-3 pt-4">
                            <button 
                                @click="isReportModalOpen = false"
                                class="flex-1 py-3 px-4 rounded-xl bg-gray-700 text-gray-300 hover:bg-gray-600 transition-colors font-semibold"
                            >
                                Cancelar
                            </button>
                            <button 
                                @click="generateAuditPdf"
                                :disabled="reportMode === 'rango' && (!fechaInicio || !fechaFin)"
                                class="flex-1 py-3 px-4 rounded-xl bg-blue-600 text-white hover:bg-blue-500 transition-colors font-semibold flex items-center justify-center gap-2 shadow-lg shadow-blue-600/20 disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                <FileText class="w-4 h-4" />
                                Generar PDF
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
