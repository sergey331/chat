<template>
    <div ref="root" class="relative inline-block w-full">
        <!-- Selected Value -->
        <label class="block text-sm font-medium text-gray-700 mb-1">
            {{ label }}
        </label>
        <div
            class="w-full h-[54px] px-3 py-2 bg-white border rounded-lg shadow-sm flex justify-between items-center cursor-pointer"
            @click="toggle"
        >
              <span class="truncate text-gray-700">
                {{ selectedLabel || placeholder }}
              </span>
            <svg
                class="w-5 h-5 text-gray-500 transition-transform"
                :class="{ 'rotate-180': open }"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
            >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M19 9l-7 7-7-7" />
            </svg>
        </div>

        <transition name="fade">
            <div
                v-if="open"
                class="absolute z-50 mt-1 w-full bg-white border rounded-lg shadow-lg max-h-60 overflow-auto"
            >
                <!-- Search -->
                <div v-if="searchable" class="p-2 border-b">
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Search..."
                        class="w-full px-2 py-1 border rounded-md focus:ring-indigo-500 focus:border-indigo-500"
                    />
                </div>

                <ul>
                    <li
                        v-for="opt in filteredOptions"
                        :key="opt.value"
                        class="px-3 py-2 cursor-pointer hover:bg-indigo-50 flex justify-between"
                        :class="{ 'bg-gray-100': isSelected(opt) }"
                        @click="select(opt)"
                    >
                        <span>{{ opt.label }}</span>
                        <span v-if="isSelected(opt)">✔️</span>
                    </li>
                </ul>
            </div>
        </transition>
    </div>
</template>
<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue';

const props = defineProps({
    modelValue: [String, Array, Number, Object],
    options: { type: Array, required: true },
    placeholder: { type: String, default: 'Select an option' },
    multiple: { type: Boolean, default: false },
    searchable: { type: Boolean, default: false },
    label: { type: String, default: '' }
});

const emit = defineEmits(['update:modelValue']);

const open = ref(false);
const search = ref('');
const root = ref(null);

function toggle() {
    open.value = !open.value;
}

function close() {
    open.value = false;
}

function select(option) {
    if (props.multiple) {
        const current = Array.isArray(props.modelValue) ? [...props.modelValue] : [];
        const index = current.indexOf(option.value);
        if (index === -1) {
            current.push(option.value);
        } else {
            current.splice(index, 1);
        }
        emit('update:modelValue', current);
    } else {
        emit('update:modelValue', option.value);
        close();
    }
}

function isSelected(option) {
    return props.multiple
        ? Array.isArray(props.modelValue) && props.modelValue.includes(option.value)
        : props.modelValue === option.value;
}

const selectedLabel = computed(() => {
    if (props.multiple) {
        return props.options
            .filter((opt) => isSelected(opt))
            .map((opt) => opt.label)
            .join(', ');
    }
    const opt = props.options.find((opt) => opt.value === props.modelValue);
    return opt ? opt.label : '';
});

const filteredOptions = computed(() => {
    if (!props.searchable || !search.value) return props.options;
    return props.options.filter((opt) =>
        opt.label.toLowerCase().includes(search.value.toLowerCase())
    );
});

function handleClickOutside(e) {
    if (root.value && !root.value.contains(e.target)) {
        close();
    }
}

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});
onBeforeUnmount(() => {
    document.removeEventListener('click', handleClickOutside);
});
</script>
<style>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.15s;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}
</style>
