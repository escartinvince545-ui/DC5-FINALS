<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';

const page = usePage();
</script>

<template>
    <Head title="Welcome" />

    <div class="shell">
        <div class="mx-auto grid min-h-screen max-w-7xl items-center gap-10 px-4 py-12 sm:px-6 lg:grid-cols-[1.1fr_0.9fr] lg:px-8">
            <section>
                <p class="mb-4 inline-flex rounded-full border border-orange-200 bg-orange-50 px-4 py-2 text-xs font-semibold uppercase tracking-[0.3em] text-orange-600">
                    Knowledge Base System
                </p>
                <h1 class="font-display text-5xl font-black tracking-tight text-slate-950 sm:text-6xl">
                    A modern home for team documentation and searchable article workflows.
                </h1>
                <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-600">
                    Manage onboarding notes, technical docs, troubleshooting guides, and internal SOPs with Laravel, Vue, Inertia, secure middleware, and Axios-powered insights.
                </p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <Link class="btn-primary" :href="page.props.auth?.user ? '/dashboard' : '/login'">
                        {{ page.props.auth?.user ? 'Open dashboard' : 'Sign in' }}
                    </Link>
                    <Link class="btn-secondary" href="/register">Create editor account</Link>
                </div>
            </section>

            <section class="panel grid gap-5 p-6 sm:p-8">
                <div class="panel-muted p-6">
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-orange-600">Content Operations</p>
                    <p class="mt-3 text-3xl font-black text-slate-950">Draft to publish</p>
                    <p class="mt-3 text-sm leading-6 text-slate-600">
                        Build a structured editorial workflow with categories, tags, status tracking, and protected management actions.
                    </p>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="panel p-5">
                        <p class="text-sm text-slate-500">Powered by</p>
                        <p class="mt-2 font-display text-2xl font-bold text-slate-950">Laravel + Inertia + Vue</p>
                    </div>
                    <div class="panel p-5">
                        <p class="text-sm text-slate-500">Designed for</p>
                        <p class="mt-2 font-display text-2xl font-bold text-slate-950">Docs, SOPs, and playbooks</p>
                    </div>
                </div>
            </section>
        </div>
    </div>
</template>
