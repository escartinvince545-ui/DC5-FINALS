<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '../../Layouts/AppLayout.vue';
import ArticleForm from './Partials/ArticleForm.vue';

const props = defineProps({
    article: {
        type: Object,
        required: true,
    },
    statuses: {
        type: Array,
        required: true,
    },
});

const form = useForm({
    ...props.article,
    tags: props.article.tags.join(', '),
});

const submit = () => {
    form.put(`/articles/${props.article.id}`);
};
</script>

<template>
    <AppLayout title="Edit Article">
        <div class="mb-6">
            <h1 class="font-display text-4xl font-black text-slate-950">Edit Article</h1>
            <p class="mt-2 text-slate-500">Refine content, move it through review, or adjust publishing details.</p>
        </div>

        <ArticleForm :form="form" :statuses="statuses" submit-label="Save changes" @submit="submit" />
    </AppLayout>
</template>
