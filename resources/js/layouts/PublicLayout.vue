<template>
    <div class="min-h-screen bg-gray-100 font-sans">
        
        <!-- Top Bar outside the box (imitating the UMSA/Reference image) -->
        <div class="w-full bg-gradient-to-r from-green-900 via-green-700 to-green-400 text-white shadow-sm">
             <div class="max-w-6xl mx-auto px-4 h-14 flex items-center justify-between">
                <!-- Left: Logo/Icon Area (Placeholder for Shield) -->
                <div class="flex items-center">
                    <!-- If you have a small shield logo, uncomment and use it here -->
                     <!-- <img src="/images/shield.png" alt="Escudo" class="h-8 w-auto" /> -->
                </div>

                <!-- Right: Login/Logout Link -->
                <div class="flex items-center gap-4">
                    <!-- If user is Estudiante, show name and logout -->
                    <template v-if="$page.props.auth.user && $page.props.auth.user.rol?.nombreRol?.toLowerCase() === 'estudiante'">
                        <span class="text-xs font-bold uppercase tracking-wider hidden md:inline">
                            {{ $page.props.auth.user.nombre }}
                        </span>
                        <button @click="handleLogout" class="flex items-center text-xs font-bold uppercase tracking-wider hover:text-green-100 transition-colors">
                            <LogOut class="w-4 h-4 mr-2" />
                            Salir
                        </button>
                    </template>
                    <!-- If Guest OR Admin, show Acceder (Admins go to dashboard) -->
                    <Link v-else :href="$page.props.auth.user ? '/dashboard' : '/login'" class="flex items-center text-xs font-bold uppercase tracking-wider hover:text-green-100 transition-colors">
                        <User class="w-4 h-4 mr-2" />
                        Acceder
                    </Link>
                </div>
             </div>
        </div>

        <div class="py-6">
            <!-- Main Boxed Container -->
            <div class="max-w-6xl mx-auto bg-white shadow-xl rounded-xl overflow-hidden border border-[#1B365D] relative p-3">
            
            <!-- Header Banner -->
            <header class="w-full bg-white relative">
                <!-- User provided banner -->
                <img 
                    src="/images/logo.png" 
                    alt="Repositorio Institucional Header" 
                    class="w-full h-auto max-h-[300px] object-cover object-top"
                />
            </header>
    
            <!-- Navbar (Restored & Styled Blue) -->
            <!-- Navbar (Restored & Styled Blue) -->
            <nav class="bg-green-800 text-white shadow-sm mt-1 border-t border-green-700">
                <div class="px-4 h-9 flex items-center gap-2 font-bold text-sm tracking-wide">
                    <Link href="/" class="flex items-center gap-2 hover:bg-green-700 px-2 h-full transition-colors">
                        <Home class="w-4 h-4" />
                        Inicio
                    </Link>
                    <span v-if="hideSidebarSearch" class="opacity-80">/</span>
                    <span v-if="hideSidebarSearch">Buscar</span>
                </div>
            </nav>
    
            <!-- Navbar -->
            <!-- Main Content Area -->
            <div class="flex-1 py-8">
                <!-- Mobile Search Widget (Visible only on small screens) -->
                <div v-if="!hideSidebarSearch" class="lg:hidden mb-6">
                    <div class="flex shadow-sm">
                        <input 
                            v-model="searchQuery"
                            @keyup.enter="handleSearch"
                            type="text" 
                            placeholder="Buscar documentos, autores..." 
                            class="w-full border border-gray-300 px-3 py-2 text-sm text-gray-900 bg-white focus:outline-none focus:border-green-600 focus:ring-1 focus:ring-green-600 rounded-l-sm"
                        />
                        <button @click="handleSearch" class="bg-green-700 text-white px-4 py-2 hover:bg-green-800 transition-colors rounded-r-sm flex items-center justify-center">
                            <Search class="w-5 h-5" />
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                    
                    <!-- Sidebar (Left) - Span 3 -->
                    <aside class="hidden lg:block lg:col-span-3 space-y-6">
                        
                    <!-- Search Widget -->
                    <div v-if="!hideSidebarSearch" class="mb-6">
                        <div class="flex shadow-sm">
                            <input 
                                v-model="searchQuery"
                                @keyup.enter="handleSearch"
                                type="text" 
                                placeholder="Búsquedas" 
                                class="w-full border border-gray-300 px-3 py-1.5 text-sm text-gray-900 bg-white focus:outline-none focus:border-green-600 focus:ring-1 focus:ring-green-600"
                            />
                            <button @click="handleSearch" class="bg-green-700 text-white px-3 py-1.5 hover:bg-green-800 transition-colors">
                                <Search class="w-4 h-4" />
                            </button>
                        </div>

                    </div>
    
                     <div class="rounded-md overflow-hidden border border-gray-200 shadow-sm">
                         <div class="bg-green-700 text-white px-3 py-2.5 font-bold text-sm uppercase tracking-wide">
                            Listar
                        </div>
                        <nav class="flex flex-col text-sm bg-white divide-y divide-gray-100">
                            <Link href="/?section=carreras" class="px-3 py-2 hover:bg-green-50 text-gray-700 hover:text-green-800 transition-colors block">
                                Carreras & Colecciones
                            </Link>
                            <Link href="/?section=anios" class="px-3 py-2 hover:bg-green-50 text-gray-700 hover:text-green-800 transition-colors block">
                                Año de Defensa 
                            </Link>
                            <Link href="/?section=autores" class="px-3 py-2 hover:bg-green-50 text-gray-700 hover:text-green-800 transition-colors block">
                                Autores
                            </Link>
                        </nav>
                    </div>

                     <div class="rounded-md overflow-hidden border border-gray-200 shadow-sm">
                         <div class="bg-green-700 text-white px-3 py-2.5 font-bold text-sm uppercase tracking-wide">
                            Mi Cuenta
                        </div>
                        <nav class="flex flex-col text-sm bg-white divide-y divide-gray-100">
                            <!-- If user is Estudiante, show name and logout -->
                            <template v-if="$page.props.auth.user && $page.props.auth.user.rol?.nombreRol?.toLowerCase() === 'estudiante'">
                                <div class="px-3 py-2.5 text-green-800 font-bold bg-green-50 border-l-4 border-green-600">
                                    {{ $page.props.auth.user.nombre }}
                                </div>
                                <button @click="handleLogout" class="px-3 py-2 text-left hover:bg-green-50 text-red-600 hover:text-red-800 transition-colors flex items-center gap-2">
                                    <LogOut class="w-4 h-4" />
                                    Cerrar Sesión
                                </button>
                            </template>
                            <!-- If Guest OR Admin, show Acceder and optionally Registrarse -->
                            <template v-else>
                                <Link :href="$page.props.auth.user ? '/dashboard' : '/login'" class="px-3 py-2 hover:bg-green-50 text-gray-700 hover:text-green-800 transition-colors block">
                                    Acceder
                                </Link>
                                <Link v-if="!$page.props.auth.user" href="/register" class="px-3 py-2 hover:bg-green-50 text-gray-700 hover:text-green-800 transition-colors block">
                                    Registrarse
                                </Link>
                            </template>
                        </nav>
                    </div>

                     <div class="rounded-md overflow-hidden border border-gray-200 shadow-sm">
                         <div class="bg-green-700 text-white px-3 py-2.5 font-bold text-sm uppercase tracking-wide">
                            Autores
                        </div>
                         <div class="text-sm text-gray-600 bg-white max-h-40 overflow-y-auto custom-scrollbar">
                             <ul class="divide-y divide-gray-100">
                                 <li v-for="author in authors" :key="author.idAutor">
                                    <Link :href="'/?autor_id=' + author.idAutor + '&search=' + author.nombres + ' ' + author.apellidos" class="block px-3 py-2 hover:bg-gray-50 hover:text-green-700 transition-colors">
                                        {{ author.nombres }} {{ author.apellidos }} ({{ author.documentos_count }})
                                    </Link>
                                 </li>
                             </ul>
                        </div>
                    </div>

                    <div class="rounded-md overflow-hidden border border-gray-200 shadow-sm">
                         <div class="bg-green-700 text-white px-3 py-2.5 font-bold text-sm uppercase tracking-wide">
                            Modalidades
                        </div>
                         <div class="text-sm text-gray-600 bg-white max-h-40 overflow-y-auto custom-scrollbar">
                             <ul class="divide-y divide-gray-100">
                                 <li v-for="modalidad in modalidades" :key="modalidad.idModalidad">
                                    <Link :href="'/?modalidad_id=' + modalidad.idModalidad" class="block px-3 py-2 hover:bg-gray-50 hover:text-green-700 transition-colors">
                                        {{ modalidad.nombreModalidad }} ({{ modalidad.documentos_count }})
                                    </Link>
                                 </li>
                             </ul>
                        </div>
                    </div>

                    <div class="rounded-md overflow-hidden border border-gray-200 shadow-sm">
                         <div class="bg-green-700 text-white px-3 py-2.5 font-bold text-sm uppercase tracking-wide">
                            Año de Defensa
                        </div>
                         <div class="text-sm text-gray-600 bg-white max-h-40 overflow-y-auto custom-scrollbar">
                             <ul class="divide-y divide-gray-100">
                                 <li v-for="fecha in fechas" :key="fecha.anio">
                                    <Link :href="'/?anio=' + fecha.anio" class="block px-3 py-2 hover:bg-gray-50 hover:text-green-700 transition-colors">
                                        {{ fecha.anio }} ({{ fecha.total }})
                                    </Link>
                                 </li>
                             </ul>
                        </div>
                    </div>
    
                    </aside>
    
                    <!-- Content (Right) - Span 9 -->
                    <main class="lg:col-span-9">
                        <slot />
                    </main>
                </div>
            </div>
    
            <!-- Footer -->
            <footer class="bg-white border-t border-gray-300 mt-auto py-8">
                <div class="container mx-auto px-4 text-center text-sm text-gray-500">
                    <p class="mb-2 font-semibold text-green-800">Repositorio Institucional - Instituto Tecnológico Eterazama</p>
                    <div class="flex justify-center gap-4 mt-4 text-xs text-gray-400">
                         <span>© {{ new Date().getFullYear() }} Todos los derechos reservados.</span>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    </div>
</template>

<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import { Home, Search, User, LogOut } from 'lucide-vue-next';
import { ref, watch } from 'vue';

const page = usePage();

const props = defineProps({
    authors: {
        type: Array,
        default: () => []
    },
    modalidades: {
        type: Array,
        default: () => []
    },
    fechas: {
        type: Array,
        default: () => []
    },
    hideSidebarSearch: {
        type: Boolean,
        default: false
    }
});



const searchQuery = ref(new URLSearchParams(window.location.search).get('search') || '');

// Keep sidebar search in sync with URL
watch(() => page.url, () => {
    searchQuery.value = new URLSearchParams(window.location.search).get('search') || '';
});

const handleLogout = () => {
    router.post(route('logout'), {}, {
        onSuccess: () => {
            router.get(route('home'));
        }
    });
};

const handleSearch = () => {
    router.get('/', { search: searchQuery.value }, { 
        preserveState: true, 
        preserveScroll: true,
        replace: true 
    });
};
</script>

<style scoped>
/* Add any custom styles here if simple helper classes aren't enough */
</style>
