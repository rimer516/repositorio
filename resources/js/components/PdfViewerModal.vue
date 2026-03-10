<template>
    <Teleport to="body">
        <Transition
            enter-active-class="transition duration-300 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition duration-200 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div v-if="open" class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6" role="dialog" aria-modal="true">
                <!-- Backdrop -->
                <div 
                    class="fixed inset-0 bg-black/90 backdrop-blur-sm transition-opacity" 
                    @click="close"
                    aria-hidden="true"
                ></div>

                <!-- Modal Panel -->
                <div class="relative w-full max-w-6xl h-[90vh] flex flex-col z-10">
                     <Transition
                        appear
                        enter-active-class="transition duration-300 ease-out"
                        enter-from-class="opacity-0 scale-95 translate-y-4"
                        enter-to-class="opacity-100 scale-100 translate-y-0"
                        leave-active-class="transition duration-200 ease-in"
                        leave-from-class="opacity-100 scale-100 translate-y-0"
                        leave-to-class="opacity-0 scale-95 translate-y-4"
                    >
                        <div 
                            v-if="open"
                            class="w-full h-full bg-gray-900 border border-green-500/20 rounded-2xl shadow-2xl flex flex-col overflow-hidden ring-1 ring-white/10"
                        >
                            <!-- Header -->
                            <div class="flex items-center justify-between border-b border-white/5 px-6 py-4 bg-gray-900/50 backdrop-blur-md">
                                <div class="flex items-center gap-3 overflow-hidden">
                                     <div class="p-2 rounded-lg bg-green-500/10 text-green-400">
                                        <FileText class="w-5 h-5" />
                                     </div>
                                    <h3 class="text-lg font-semibold text-white truncate">
                                        {{ title || 'Visor de Documento' }}
                                    </h3>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button
                                        type="button"
                                        class="p-2 rounded-lg text-gray-400 hover:bg-white/5 hover:text-white transition-colors focus:outline-none focus:ring-2 focus:ring-green-500/50"
                                        @click="close"
                                    >
                                        <X class="h-5 w-5" />
                                    </button>
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="flex-1 bg-gray-800 relative">
                                <VuePdfApp 
                                    v-if="url"
                                    :pdf="url"
                                    theme="dark"
                                    class="h-full w-full"
                                    :config="{
                                        toolbar: {
                                            toolbarViewerLeft: {
                                                findbar: true,
                                                previous: true,
                                                next: true,
                                                pageNumber: true,
                                            },
                                            toolbarViewerRight: {
                                                presentationMode: true,
                                                openFile: false,
                                                print: true,
                                                download: false,
                                                viewBookmark: false,
                                            },
                                        },
                                        secondaryToolbar: {
                                            cursorSelectTool: true,
                                            cursorHandTool: true,
                                            scrollVertical: true,
                                            scrollHorizontal: true,
                                            scrollWrapped: true,
                                            spreadNone: true,
                                            spreadOdd: true,
                                            spreadEven: true,
                                            documentProperties: true,
                                        }
                                    }"
                                />
                                <div v-else class="flex flex-col items-center justify-center h-full text-gray-500">
                                    <FileText class="h-16 w-16 mb-4 opacity-20" />
                                    <p>No se ha podido cargar el documento.</p>
                                </div>
                            </div>
                        </div>
                    </Transition>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>

<script setup>
import { X, FileText } from 'lucide-vue-next';
import VuePdfApp from "vue3-pdf-app";
import "vue3-pdf-app/dist/icons/main.css";

const props = defineProps({
    open: {
        type: Boolean,
        required: true
    },
    url: {
        type: String,
        default: ''
    },
    title: {
        type: String,
        default: ''
    }
});

const emit = defineEmits(['update:open']);

const close = () => {
    emit('update:open', false);
};
</script>

<style>
/* Override some PDF.js viewer styles to match our theme if needed */
.pdf-app.dark {
    --pdf-app-background-color: rgb(17, 24, 39);
    --pdf-toolbar-color: rgb(31, 41, 55);
}
</style>
