<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import StatusBadge from '../../Components/StatusBadge.vue';
import AppLayout from '../../Layouts/AppLayout.vue';

const props = defineProps({
    article: {
        type: Object,
        required: true,
    },
});

const page = usePage();
const canManage = computed(() => page.props.auth.can_manage_articles);

const destroy = () => {
    if (window.confirm('Delete this article? This action cannot be undone.')) {
        router.delete(`/articles/${props.article.id}`);
    }
};
</script>

<template>
    <AppLayout :title="article.title">
        <article class="panel p-6 sm:p-8">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
                <div>
                    <div class="flex flex-wrap items-center gap-3">
                        <StatusBadge :status="article.status" />
                        <span class="badge bg-slate-100 text-slate-600">{{ article.category }}</span>
                        <span v-if="article.is_featured" class="badge bg-orange-100 text-orange-700">featured</span>
                    </div>
                    <h1 class="mt-5 font-display text-4xl font-black text-slate-950">{{ article.title }}</h1>
                    <p class="mt-4 max-w-3xl text-lg leading-8 text-slate-600">{{ article.excerpt }}</p>
                    <p class="mt-4 text-sm text-slate-400">
                        {{ article.author.name }} • {{ article.author.email }} • Updated {{ article.updated_at }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <Link class="btn-secondary" href="/articles">Back</Link>
                    <Link v-if="canManage" class="btn-secondary" :href="`/articles/${article.id}/edit`">Edit</Link>
                    <button v-if="canManage" class="btn-danger" type="button" @click="destroy">Delete</button>
                </div>
            </div>

            <div class="mt-8 flex flex-wrap gap-2">
                <span v-for="tag in article.tags" :key="tag" class="badge bg-teal-50 text-teal-700">{{ tag }}</span>
            </div>

            <div class="mt-8 rounded-3xl border border-slate-100 bg-slate-50/70 p-6">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-orange-600">Content</p>
                <div class="mt-5 whitespace-pre-line text-base leading-8 text-slate-700">
                    {{ article.body }}
                </div>
            </div>
        </article>
    </AppLayout>
</template>
