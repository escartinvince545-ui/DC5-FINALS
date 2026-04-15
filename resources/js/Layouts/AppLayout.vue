<script setup>
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import AppLogo from '../Components/AppLogo.vue';
import FlashMessage from '../Components/FlashMessage.vue';

defineProps({
    title: {
        type: String,
        required: true,
    },
});

const page = usePage();
const user = computed(() => page.props.auth.user);
const canManage = computed(() => page.props.auth.can_manage_articles);
const flash = computed(() => page.props.flash);

const logout = () => {
    router.post('/logout');
};
</script>

<template>
    <Head :title="title" />

    <div class="shell">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 py-6 sm:px-6 lg:px-8">
            <header class="panel flex flex-col gap-5 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
                <AppLogo />
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                    <nav class="flex flex-wrap items-center gap-2 text-sm font-medium text-slate-600">
                        <Link class="rounded-full px-4 py-2 transition hover:bg-orange-50 hover:text-slate-900" href="/dashboard">Dashboard</Link>
                        <Link class="rounded-full px-4 py-2 transition hover:bg-orange-50 hover:text-slate-900" href="/articles">Articles</Link>
                        <Link
                            v-if="canManage"
                            class="rounded-full px-4 py-2 transition hover:bg-orange-50 hover:text-slate-900"
                            href="/articles/create"
                        >
                            New Article
                        </Link>
                    </nav>
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm">
                        <p class="font-semibold text-slate-900">{{ user?.name }}</p>
                        <p class="capitalize text-slate-500">{{ user?.role }}</p>
                    </div>
                    <button class="btn-secondary" type="button" @click="logout">Sign out</button>
                </div>
            </header>

            <FlashMessage :flash="flash" />

            <main>
                <slot />
            </main>
        </div>
    </div>
</template>
