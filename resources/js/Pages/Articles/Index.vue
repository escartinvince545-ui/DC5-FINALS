<script setup>
import axios from 'axios';
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed, reactive, ref } from 'vue';
import StatusBadge from '../../Components/StatusBadge.vue';
import AppLayout from '../../Layouts/AppLayout.vue';

const props = defineProps({
    articles: {
        type: Object,
        required: true,
    },
    filters: {
        type: Object,
        required: true,
    },
    categories: {
        type: Array,
        required: true,
    },
    statuses: {
        type: Array,
        required: true,
    },
});

const page = usePage();
const canManage = computed(() => page.props.auth.can_manage_articles);
const busyArticleId = ref(null);

const filters = reactive({
    search: props.filters.search ?? '',
    status: props.filters.status ?? '',
    category: props.filters.category ?? '',
});

const applyFilters = () => {
    router.get('/articles', filters, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
};

const clearFilters = () => {
    filters.search = '';
    filters.status = '';
    filters.category = '';
    applyFilters();
};

const toggleFeature = async (articleId) => {
    busyArticleId.value = articleId;

    try {
        await axios.patch(`/api/articles/${articleId}/feature`);
        router.reload({ only: ['articles'] });
    } finally {
        busyArticleId.value = null;
    }
};
</script>

<template>
    <AppLayout title="Articles">
        <section class="panel p-6 sm:p-8">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-orange-600">Article Library</p>
                    <h1 class="mt-3 font-display text-4xl font-black text-slate-950">Store and manage articles or documentation</h1>
                    <p class="mt-3 max-w-2xl text-slate-500">
                        Search content, filter by workflow state, and keep featured resources surfaced for your team.
                    </p>
                </div>
                <Link v-if="canManage" class="btn-primary" href="/articles/create">New Article</Link>
            </div>

            <div class="mt-8 grid gap-4 md:grid-cols-3">
                <input v-model="filters.search" class="field" type="text" placeholder="Search title, excerpt, or content" />
                <select v-model="filters.status" class="field">
                    <option value="">All statuses</option>
                    <option v-for="status in statuses" :key="status" :value="status">{{ status }}</option>
                </select>
                <select v-model="filters.category" class="field">
                    <option value="">All categories</option>
                    <option v-for="category in categories" :key="category" :value="category">{{ category }}</option>
                </select>
            </div>

            <div class="mt-4 flex flex-wrap gap-3">
                <button class="btn-primary" type="button" @click="applyFilters">Apply Filters</button>
                <button class="btn-secondary" type="button" @click="clearFilters">Reset</button>
            </div>
        </section>

        <section class="mt-8 grid gap-5">
            <article v-for="article in articles.data" :key="article.id" class="panel p-6">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                    <div class="max-w-3xl">
                        <div class="flex flex-wrap items-center gap-3">
                            <StatusBadge :status="article.status" />
                            <span class="badge bg-slate-100 text-slate-600">{{ article.category }}</span>
                            <span v-if="article.is_featured" class="badge bg-orange-100 text-orange-700">featured</span>
                        </div>
                        <h2 class="mt-4 font-display text-2xl font-bold text-slate-950">{{ article.title }}</h2>
                        <p class="mt-3 text-sm leading-6 text-slate-600">{{ article.excerpt }}</p>
                        <div class="mt-4 flex flex-wrap gap-2">
                            <span v-for="tag in article.tags" :key="tag" class="badge bg-teal-50 text-teal-700">{{ tag }}</span>
                        </div>
                        <p class="mt-4 text-sm text-slate-400">
                            By {{ article.author }} • Updated {{ article.updated_at }} • {{ article.published_at || 'Not published yet' }}
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <Link class="btn-secondary" :href="`/articles/${article.id}`">View</Link>
                        <Link v-if="canManage" class="btn-secondary" :href="`/articles/${article.id}/edit`">Edit</Link>
                        <button
                            v-if="canManage"
                            class="btn-secondary"
                            type="button"
                            :disabled="busyArticleId === article.id"
                            @click="toggleFeature(article.id)"
                        >
                            {{ busyArticleId === article.id ? 'Updating...' : article.is_featured ? 'Unfeature' : 'Feature' }}
                        </button>
                    </div>
                </div>
            </article>

            <div v-if="!articles.data.length" class="panel border-dashed p-10 text-center">
                <h2 class="font-display text-2xl font-bold text-slate-950">No articles found</h2>
                <p class="mt-2 text-slate-500">Try broadening your filters or create the first article in this category.</p>
            </div>
        </section>

        <section v-if="articles.links?.length > 3" class="mt-8 flex flex-wrap gap-3">
            <Link
                v-for="link in articles.links"
                :key="`${link.label}-${link.url}`"
                class="rounded-2xl border px-4 py-2 text-sm font-semibold transition"
                :class="link.active ? 'border-slate-950 bg-slate-950 text-white' : 'border-slate-200 bg-white text-slate-600'"
                :href="link.url || '#'"
                v-html="link.label"
            />
        </section>
    </AppLayout>
</template>
