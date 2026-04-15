<script setup>
import { useForm } from '@inertiajs/vue3';
import AuthLayout from '../../Layouts/AuthLayout.vue';

const form = useForm({
    email: 'admin@knowledgebase.test',
    password: 'password',
    remember: true,
});

const submit = () => {
    form.post('/login');
};
</script>

<template>
    <AuthLayout title="Sign in" subtitle="Use one of the seeded accounts or create a new editor account.">
        <form class="space-y-5" @submit.prevent="submit">
            <div>
                <label class="label" for="email">Email</label>
                <input id="email" v-model="form.email" class="field" type="email" autocomplete="email" />
                <p v-if="form.errors.email" class="mt-2 text-sm text-red-600">{{ form.errors.email }}</p>
            </div>

            <div>
                <label class="label" for="password">Password</label>
                <input id="password" v-model="form.password" class="field" type="password" autocomplete="current-password" />
                <p v-if="form.errors.password" class="mt-2 text-sm text-red-600">{{ form.errors.password }}</p>
            </div>

            <label class="flex items-center gap-3 text-sm text-slate-600">
                <input v-model="form.remember" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-orange-500" />
                Remember this device
            </label>

            <button class="btn-primary w-full" :disabled="form.processing" type="submit">
                {{ form.processing ? 'Signing in...' : 'Sign in' }}
            </button>
        </form>
    </AuthLayout>
</template>
