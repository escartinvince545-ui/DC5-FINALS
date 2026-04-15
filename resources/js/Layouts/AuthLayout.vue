<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import AppLogo from '../Components/AppLogo.vue';

defineProps({
    title: {
        type: String,
        required: true,
    },
    subtitle: {
        type: String,
        required: true,
    },
});

const page = usePage();
</script>

<template>
    <Head :title="title" />

    <div class="shell flex min-h-screen items-center justify-center px-4 py-10 sm:px-6">
        <div class="grid w-full max-w-6xl gap-8 lg:grid-cols-[1.05fr_0.95fr]">
            <section class="panel relative overflow-hidden p-8 sm:p-10">
                <div class="absolute inset-x-0 top-0 h-48 bg-[radial-gradient(circle_at_top_left,_rgba(20,184,166,0.2),_transparent_45%),radial-gradient(circle_at_top_right,_rgba(249,115,22,0.18),_transparent_40%)]"></div>
                <div class="relative">
                    <AppLogo />
                    <div class="mt-12 max-w-xl">
                        <p class="mb-4 inline-flex rounded-full border border-orange-200 bg-orange-50 px-4 py-2 text-xs font-semibold uppercase tracking-[0.3em] text-orange-600">
                            Modern documentation workspace
                        </p>
                        <h1 class="font-display text-4xl font-black tracking-tight text-slate-950 sm:text-5xl">
                            Keep articles organized, searchable, and ready for your team.
                        </h1>
                        <p class="mt-5 text-base leading-7 text-slate-600 sm:text-lg">
                            Ship internal guides, technical notes, onboarding docs, and SOPs in one responsive knowledge base.
                        </p>
                    </div>
                    <div class="mt-10 grid gap-4 sm:grid-cols-3">
                        <div class="panel-muted p-5">
                            <p class="text-2xl font-black text-slate-950">CRUD</p>
                            <p class="mt-2 text-sm text-slate-600">Create, review, update, and archive content fast.</p>
                        </div>
                        <div class="panel-muted p-5">
                            <p class="text-2xl font-black text-slate-950">Axios API</p>
                            <p class="mt-2 text-sm text-slate-600">Live metrics and secure content actions.</p>
                        </div>
                        <div class="panel-muted p-5">
                            <p class="text-2xl font-black text-slate-950">Roles</p>
                            <p class="mt-2 text-sm text-slate-600">Protected routes for editors and admins.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="panel p-8 sm:p-10">
                <div class="mb-8">
                    <h2 class="font-display text-3xl font-bold text-slate-950">{{ title }}</h2>
                    <p class="mt-2 text-sm text-slate-500">{{ subtitle }}</p>
                </div>

                <slot />

                <p class="mt-8 text-sm text-slate-500">
                    <Link class="font-semibold text-slate-900" :href="page.url === '/login' ? '/register' : '/login'">
                        {{ page.url === '/login' ? 'Create an account' : 'Return to sign in' }}
                    </Link>
                </p>
            </section>
        </div>
    </div>
</template>
