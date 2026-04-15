<script setup>
import axios from 'axios';
import { Link, usePage } from '@inertiajs/vue3';
import { computed, onMounted, ref } from 'vue';
import StatusBadge from '../Components/StatusBadge.vue';
import AppLayout from '../Layouts/AppLayout.vue';

defineProps({
    headlineArticles: {
        type: Array,
        required: true,
    },
});

const metrics = ref([]);
const recent = ref([]);
const loading = ref(true);
const page = usePage();
const canManage = computed(() => page.props.auth.can_manage_articles);

onMounted(async () => {
    try {
        const { data } = await axios.get('/api/dashboard');
        metrics.value = data.metrics;
        recent.value = data.recent;
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <AppLayout title="Dashboard">
        <section class="grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
            <div class="panel overflow-hidden p-8">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-orange-600">Overview</p>
                <h1 class="mt-4 font-display text-4xl font-black tracking-tight text-slate-950">
                    Manage documentation with a cleaner editorial workflow.
                </h1>
                <p class="mt-4 max-w-2xl text-base leading-7 text-slate-600">
                    The dashboard mixes server-rendered article highlights with Axios-fetched metrics so content teams get fast navigation and live operational visibility.
                </p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <Link class="btn-primary" href="/articles">Browse articles</Link>
                    <Link v-if="canManage" class="btn-secondary" href="/articles/create">Create a guide</Link>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-3 xl:grid-cols-1">
                <article v-for="item in metrics" :key="item.label" class="kpi-card">
                    <p class="text-sm text-slate-500">{{ item.label }}</p>
                    <p class="mt-3 font-display text-4xl font-black text-slate-950">
                        {{ loading ? '...' : item.value }}
                    </p>
                </article>
            </div>
        </section>

        <section class="mt-8 grid gap-6 xl:grid-cols-[1fr_1fr]">
            <div class="panel p-6">
                <div class="mb-6 flex items-center justify-between gap-4">
                    <div>
                        <h2 class="font-display text-2xl font-bold text-slate-950">Latest Articles</h2>
                        <p class="text-sm text-slate-500">Freshly updated knowledge base content</p>
                    </div>
                    <Link class="btn-secondary" href="/articles">See all</Link>
                </div>
                <div class="space-y-4">
                    <article v-for="article in headlineArticles" :key="article.id" class="rounded-3xl border border-slate-100 bg-slate-50/80 p-5">
                        <div class="flex flex-wrap items-center gap-3">
                            <StatusBadge :status="article.status" />
                            <span v-if="article.is_featured" class="badge bg-orange-100 text-orange-700">featured</span>
                            <span class="text-xs font-medium uppercase tracking-[0.2em] text-slate-400">{{ article.category }}</span>
                        </div>
                        <h3 class="mt-4 text-xl font-bold text-slate-950">{{ article.title }}</h3>
                        <p class="mt-2 text-sm text-slate-500">By {{ article.author }} on {{ article.published_at || 'Not published yet' }}</p>
                    </article>
                </div>
            </div>

            <div class="panel p-6">
                <h2 class="font-display text-2xl font-bold text-slate-950">Activity Feed</h2>
                <p class="mt-1 text-sm text-slate-500">Loaded through the protected Axios dashboard API.</p>
                <div class="mt-6 space-y-4">
                    <article v-for="item in recent" :key="item.id" class="rounded-3xl border border-slate-100 bg-white p-5">
                        <div class="flex items-center justify-between gap-4">
                            <h3 class="font-semibold text-slate-900">{{ item.title }}</h3>
                            <StatusBadge :status="item.status" />
                        </div>
                        <p class="mt-2 text-sm text-slate-500">{{ item.category }} • {{ item.updated_at }}</p>
                    </article>
                    <p v-if="!loading && !recent.length" class="rounded-3xl border border-dashed border-slate-200 p-6 text-sm text-slate-500">
                        No recent article activity yet.
                    </p>
                </div>
            </div>
        </section>
    </AppLayout>
</template>
