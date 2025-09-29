<template>
    <div class="password-input">
        <label v-if="label" :for="id" class="password-input__label">{{ label }}</label>

        <div
            :class="[
        'password-input__control',
        sizeClass,
        { 'password-input__control--disabled': disabled, 'password-input__control--error': !!error }
      ]"
        >
            <slot name="prepend" />

            <input
                :id="id"
                :type="showPassword ? 'text' : 'password'"
                :placeholder="placeholder"
                :disabled="disabled"
                :aria-invalid="!!error"
                :aria-describedby="error ? id + '-error' : undefined"
                v-model="localValue"
                @focus="$emit('focus', $event)"
                @blur="$emit('blur', $event)"
                @input="$emit('input', $event.target.value)"
                class="password-input__input"
            />

            <button
                v-if="toggleVisibility"
                type="button"
                class="password-input__toggle"
                @click="showPassword = !showPassword"
                :aria-label="showPassword ? hideLabel : showLabel"
            >
                {{ showPassword ? '🙈' : '👁️' }}
            </button>

            <button
                v-if="clearable && localValue && !disabled"
                type="button"
                class="password-input__clear"
                @click="clear"
                :aria-label="clearLabel"
            >
                ×
            </button>

            <slot name="append" />
        </div>

        <p v-if="hint && !error" class="password-input__hint">{{ hint }}</p>
        <p v-if="error" :id="id + '-error'" class="password-input__error">{{ error }}</p>
    </div>
</template>

<script>
import { ref, computed, watch } from 'vue';

export default {
    name: 'PasswordInput',
    props: {
        modelValue: { type: [String, Number], default: '' },
        label: { type: String, default: '' },
        placeholder: { type: String, default: '' },
        hint: { type: String, default: '' },
        error: { type: String, default: '' },
        clearable: { type: Boolean, default: false },
        disabled: { type: Boolean, default: false },
        size: { type: String, default: 'md' }, // sm | md | lg
        toggleVisibility: { type: Boolean, default: true },
        id: { type: String, default: () => `passwordinput-${Math.random().toString(36).slice(2, 9)}` },
        clearLabel: { type: String, default: 'Clear input' },
        showLabel: { type: String, default: 'Show password' },
        hideLabel: { type: String, default: 'Hide password' }
    },
    emits: ['update:modelValue', 'input', 'focus', 'blur', 'clear'],
    setup(props, { emit }) {
        const localValue = ref(props.modelValue);
        const showPassword = ref(false);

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
        };

        const sizeClass = computed(() => {
            switch (props.size) {
                case 'sm':
                    return 'password-input__control--sm';
                case 'lg':
                    return 'password-input__control--lg';
                default:
                    return 'password-input__control--md';
            }
        });

        return { localValue, clear, sizeClass, showPassword };
    }
};
</script>

<style scoped>
.password-input {
    display: flex;
    flex-direction: column;
}

.password-input__label {
    margin-bottom: 6px;
    font-size: 0.9rem;
    color: #111827;
}

.password-input__control {
    display: flex;
    align-items: center;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    padding: 6px 8px;
    gap: 8px;
    background: white;
}

.password-input__control--sm {
    padding: 4px 6px;
}

.password-input__control--md {
    padding: 6px 8px;
}

.password-input__control--lg {
    padding: 10px 12px;
}

.password-input__control--disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.password-input__control--error {
    border-color: #ef4444;
}

.password-input__input {
    flex: 1 1 auto;
    border: none;
    outline: none;
    font-size: 1rem;
    background: transparent;
}

.password-input__clear,
.password-input__toggle {
    border: none;
    background: transparent;
    cursor: pointer;
    font-size: 1.1rem;
    line-height: 1;
    padding: 4px;
}

.password-input__hint {
    margin-top: 6px;
    font-size: 0.8rem;
    color: #6b7280;
}

.password-input__error {
    margin-top: 6px;
    font-size: 0.8rem;
    color: #dc2626;
}
</style>
