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
    form.post('/articles');
};
</script>

<template>
    <AppLayout title="Create Article">
        <div class="mb-6">
            <h1 class="font-display text-4xl font-black text-slate-950">Create Article</h1>
            <p class="mt-2 text-slate-500">Add a new guide, policy, or technical note to the knowledge base.</p>
        </div>

        <ArticleForm :form="form" :statuses="statuses" submit-label="Publish article" @submit="submit" />
    </AppLayout>
</template>
