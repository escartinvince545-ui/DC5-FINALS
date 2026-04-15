<script setup>
defineProps({
    flash: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <div v-if="flash.success || flash.error" class="mb-6">
        <div
            class="rounded-2xl border px-4 py-3 text-sm font-medium"
            :class="flash.success ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-red-200 bg-red-50 text-red-700'"
        >
            {{ flash.success || flash.error }}
        </div>
    </div>
</template>
