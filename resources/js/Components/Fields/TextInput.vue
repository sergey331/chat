<template>
    <div class="text-input">
        <label v-if="label" :for="id" class="text-input__label">{{ label }}</label>

        <div
            :class="[
        'text-input__control',
        sizeClass,
        { 'text-input__control--disabled': disabled, 'text-input__control--error': !!error }
      ]"
        >
            <slot name="prepend" />

            <input
                :id="id"
                :type="type"
                :placeholder="placeholder"
                :disabled="disabled"
                :aria-invalid="!!error"
                :aria-describedby="error ? id + '-error' : undefined"
                v-model="localValue"
                @focus="$emit('focus', $event)"
                @blur="$emit('blur', $event)"
                @input="$emit('input', $event.target.value)"
                class="text-input__input"
            />

            <button
                v-if="clearable && localValue && !disabled"
                type="button"
                class="text-input__clear"
                @click="clear"
                :aria-label="clearLabel"
            >
                ×
            </button>

            <slot name="append" />
        </div>

        <p v-if="hint && !error" class="text-input__hint">{{ hint }}</p>
        <p v-if="error" :id="id + '-error'" class="text-input__error">{{ error }}</p>
    </div>
</template>

<script>
import { ref, computed, watch } from 'vue';

export default {
    name: 'TextInput',
    props: {
        modelValue: { type: [String, Number], default: '' },
        label: { type: String, default: '' },
        placeholder: { type: String, default: '' },
        hint: { type: String, default: '' },
        error: { type: String, default: '' },
        type: { type: String, default: 'text' },
        clearable: { type: Boolean, default: false },
        disabled: { type: Boolean, default: false },
        size: { type: String, default: 'md' }, // sm | md | lg
        id: { type: String, default: () => `textinput-${Math.random().toString(36).slice(2, 9)}` },
        clearLabel: { type: String, default: 'Clear input' }
    },
    emits: ['update:modelValue', 'input', 'focus', 'blur', 'clear'],
    setup(props, { emit }) {
        const localValue = ref(props.modelValue);

        watch(
            () => props.modelValue,
            (v) => {
                if (v !== localValue.value) localValue.value = v;
            }
        );

        watch(localValue, (v) => emit('update:modelValue', v));

        const clear = () => {
            localValue.value = '';
            emit('clear');
            // update:modelValue emitted by watcher
        };

        const sizeClass = computed(() => {
            switch (props.size) {
                case 'sm':
                    return 'text-input__control--sm';
                case 'lg':
                    return 'text-input__control--lg';
                default:
                    return 'text-input__control--md';
            }
        });

        return { localValue, clear, sizeClass };
    }
};
</script>

<style scoped>
.text-input {
    display: flex;
    flex-direction: column;
}

.text-input__label {
    margin-bottom: 6px;
    font-size: 0.9rem;
    color: #111827;
}

.text-input__control {
    display: flex;
    align-items: center;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    padding: 6px 8px;
    gap: 8px;
    background: white;
}

.text-input__control--sm { padding: 4px 6px; }
.text-input__control--md { padding: 6px 8px; }
.text-input__control--lg { padding: 10px 12px; }

.text-input__control--disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.text-input__control--error { border-color: #ef4444; }

.text-input__input {
    flex: 1 1 auto;
    border: none;
    outline: none;
    font-size: 1rem;
    background: transparent;
}

.text-input__clear {
    border: none;
    background: transparent;
    cursor: pointer;
    font-size: 1.1rem;
    line-height: 1;
    padding: 4px;
}

.text-input__hint {
    margin-top: 6px;
    font-size: 0.8rem;
    color: #6b7280;
}

.text-input__error {
    margin-top: 6px;
    font-size: 0.8rem;
    color: #dc2626;
}
</style>

