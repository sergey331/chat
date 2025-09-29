<script setup>
import { ref, watch } from "vue";

const props = defineProps({
    modelValue: { type: String, default: "" },
    placeholder: { type: String, default: "+374 XX XXX XXX" }, // Armenian default format
});

const emit = defineEmits(["update:modelValue"]);

const phone = ref(props.modelValue);

// Sync with v-model
watch(
    () => props.modelValue,
    (val) => {
        if (val !== phone.value) {
            phone.value = val;
        }
    }
);

watch(phone, (val) => {
    emit("update:modelValue", val);
});

// Optional: basic numeric filter
function onInput(e) {
    let value = e.target.value.replace(/\D/g, ""); // only digits
    if (value.startsWith("374")) {
        value = "+" + value;
    }
    phone.value = value;
}
</script>

<template>
    <div class="w-full">
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Phone Number
        </label>
        <input
            type="tel"
            v-model="phone"
            :placeholder="placeholder"
            @input="onInput"
            class="w-full px-3 py-2 h-[54px] border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
        />
    </div>
</template>
