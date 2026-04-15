<script setup>
const props = defineProps({
    status: {
        type: String,
        required: true,
    },
});

const variants = {
    draft: 'bg-slate-100 text-slate-600',
    review: 'bg-amber-100 text-amber-700',
    published: 'bg-emerald-100 text-emerald-700',
};
</script>

<template>
    <span class="badge" :class="variants[props.status] ?? 'bg-slate-100 text-slate-600'">
        {{ props.status }}
    </span>
</template>
