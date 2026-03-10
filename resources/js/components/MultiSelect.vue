<template>
  <div class="relative group" ref="container">
    <label v-if="title" class="text-sm font-semibold text-green-100 ml-1 flex items-center gap-2 mb-2">
      <span class="w-1.5 h-1.5 bg-lime-400 rounded-full"></span>
      {{ title }}
    </label>
    
    <div 
        class="w-full bg-gray-900/50 border border-green-700/40 rounded-xl px-4 py-2 min-h-[52px] text-white flex flex-wrap gap-2 items-center cursor-text transition-all duration-300 backdrop-blur-sm hover:border-green-600/60 focus-within:border-green-500 focus-within:ring-2 focus-within:ring-green-500/30"
        @click="openDropdown"
    >
      <!-- Selected Chips -->
      <div 
        v-for="item in selectedItems" 
        :key="item[trackBy]"
        class="bg-green-500/20 text-green-200 text-sm px-2 py-1 rounded-lg border border-green-500/30 flex items-center gap-1 group/chip"
      >
        <span>{{ getLabel(item) }}</span>
        <button 
            @click.stop="removeItem(item)"
            class="hover:text-white hover:bg-green-500/30 rounded-full p-0.5 transition-colors"
        >
            <X class="w-3 h-3" />
        </button>
      </div>

      <!-- Search Input -->
      <input
        ref="searchInput"
        v-model="search"
        type="text"
        :placeholder="selectedItems.length === 0 ? placeholder : ''"
        class="bg-transparent border-none outline-none text-white placeholder-gray-400 flex-1 min-w-[120px] py-1"
        @keydown.backspace="handleBackspace"
        @focus="openDropdown"
      />
      
      <!-- Arrows -->
      <div class="ml-auto text-gray-400">
        <ChevronDown class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': isOpen }" />
      </div>
    </div>

    <!-- Dropdown -->
     <Transition
      enter-active-class="transition duration-200 ease-out"
      enter-from-class="transform scale-95 opacity-0"
      enter-to-class="transform scale-100 opacity-100"
      leave-active-class="transition duration-75 ease-in"
      leave-from-class="transform scale-100 opacity-100"
      leave-to-class="transform scale-95 opacity-0"
    >
        <div v-if="isOpen" class="absolute z-50 w-full mt-2 bg-gray-900 border border-green-700/40 rounded-xl shadow-xl overflow-hidden backdrop-blur-xl max-h-60 overflow-y-auto custom-scrollbar">
            <div 
                v-for="option in filteredOptions" 
                :key="option[trackBy]"
                @click="selectOption(option)"
                class="px-4 py-3 text-sm text-gray-300 hover:bg-green-500/10 hover:text-white cursor-pointer transition-colors flex items-center justify-between group/option"
                :class="{ 'bg-green-500/5 text-green-400': isSelected(option) }"
            >
                <span>{{ getLabel(option) }}</span>
                <Check v-if="isSelected(option)" class="w-4 h-4 text-green-400" />
            </div>
            <div v-if="filteredOptions.length === 0" class="px-4 py-3 text-sm text-gray-500 text-center">
                No se encontraron resultados
            </div>
        </div>
    </Transition>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import { X, ChevronDown, Check } from 'lucide-vue-next';

const props = defineProps({
  modelValue: {
    type: Array,
    default: () => [],
  },
  options: {
    type: Array,
    default: () => [],
  },
  label: {
    type: [String, Function],
    required: true,
  },
  trackBy: {
    type: String,
    required: true,
  },
  placeholder: {
    type: String,
    default: 'Seleccionar...',
  },
  title: {
      type: String,
      default: '',
  },
  maxItems: {
      type: Number,
      default: null
  }
});

const emit = defineEmits(['update:modelValue']);

const container = ref(null);
const searchInput = ref(null);
const search = ref('');
const isOpen = ref(false);

// Format the display label
const getLabel = (option) => {
    if (typeof props.label === 'function') {
        return props.label(option);
    }
    return option[props.label];
};

// Filter options based on search (searches all fields)
const filteredOptions = computed(() => {
    const query = search.value.toLowerCase();
    if (!query) return props.options;

    return props.options.filter(option => {
        // Search in the label first
        const label = getLabel(option);
        if (label && label.toString().toLowerCase().includes(query)) return true;
        
        // Search in all other string/number properties
        return Object.values(option).some(val => {
            if (val === null || val === undefined) return false;
            return val.toString().toLowerCase().includes(query);
        });
    });
});

// Computed for selected full objects based on IDs in modelValue
const selectedItems = computed(() => {
    return props.options.filter(option => props.modelValue.includes(option[props.trackBy]));
});

const isSelected = (option) => {
    return props.modelValue.includes(option[props.trackBy]);
};

const openDropdown = () => {
    isOpen.value = true;
    searchInput.value.focus();
};

const closeDropdown = () => {
    isOpen.value = false;
    search.value = ''; // Reset search on close
};

const selectOption = (option) => {
    const id = option[props.trackBy];
    const newSelection = [...props.modelValue];
    
    if (isSelected(option)) {
        const index = newSelection.indexOf(id);
        newSelection.splice(index, 1);
    } else {
        // Max items logic
        if (props.maxItems !== null) {
            if (props.maxItems === 1) {
                // Single select mode: replace selection
                newSelection.splice(0, newSelection.length, id);
            } else if (newSelection.length < props.maxItems) {
                newSelection.push(id);
            }
            // else: limit reached, do nothing
        } else {
            newSelection.push(id);
        }
    }
    
    emit('update:modelValue', newSelection);
    search.value = ''; // Clear search after selection
    if (props.maxItems !== 1) {
        searchInput.value.focus(); // Keep focus for multiple selection
    } else {
        closeDropdown(); // Close on single selection
    }
};

const removeItem = (item) => {
    const id = item[props.trackBy];
    const newSelection = props.modelValue.filter(val => val !== id);
    emit('update:modelValue', newSelection);
};

const handleBackspace = () => {
    if (search.value === '' && props.modelValue.length > 0) {
        // Remove the last selected item if search is empty
        const newSelection = [...props.modelValue];
        newSelection.pop();
        emit('update:modelValue', newSelection);
    }
};

// Click outside to close
const handleClickOutside = (event) => {
    if (container.value && !container.value.contains(event.target)) {
        closeDropdown();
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
/* Custom Scrollbar */
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: rgba(31, 41, 55, 0.5);
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: rgba(34, 197, 94, 0.3);
    border-radius: 4px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: rgba(34, 197, 94, 0.5);
}
</style>
