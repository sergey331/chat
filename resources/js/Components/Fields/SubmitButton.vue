<template>
    <button
        :type="type"
        :disabled="disabled || loading"
        :class="[
      'submit-button',
      sizeClass,
      variantClass,
      { 'submit-button--disabled': disabled || loading }
    ]"
        @click="$emit('click', $event)"
    >
        <span v-if="loading" class="submit-button__spinner">⏳</span>
        <slot>{{ label }}</slot>
    </button>
</template>

<script>
import { computed } from 'vue';

export default {
    name: 'SubmitButton',
    props: {
        label: { type: String, default: 'Submit' },
        type: { type: String, default: 'submit' },
        disabled: { type: Boolean, default: false },
        loading: { type: Boolean, default: false },
        size: { type: String, default: 'md' }, // sm | md | lg
        variant: { type: String, default: 'primary' } // primary | secondary | danger
    },
    emits: ['click'],
    setup(props) {
        const sizeClass = computed(() => {
            switch (props.size) {
                case 'sm': return 'submit-button--sm';
                case 'lg': return 'submit-button--lg';
                default: return 'submit-button--md';
            }
        });

        const variantClass = computed(() => `submit-button--${props.variant}`);

        return { sizeClass, variantClass };
    }
};
</script>

<style scoped>
.submit-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: none;
    border-radius: 6px;
    padding: 8px 14px;
    font-size: 1rem;
    cursor: pointer;
    transition: background 0.2s ease;
    color: white;
}

.submit-button--sm { padding: 6px 10px; font-size: 0.85rem; }
.submit-button--md { padding: 8px 14px; font-size: 1rem; }
.submit-button--lg { padding: 12px 18px; font-size: 1.1rem; }

.submit-button--primary { background: #2563eb; }
.submit-button--primary:hover:not(.submit-button--disabled) { background: #1e40af; }

.submit-button--secondary { background: #6b7280; }
.submit-button--secondary:hover:not(.submit-button--disabled) { background: #4b5563; }

.submit-button--danger { background: #dc2626; }
.submit-button--danger:hover:not(.submit-button--disabled) { background: #b91c1c; }

.submit-button--disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.submit-button__spinner {
    margin-right: 6px;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}
</style>
