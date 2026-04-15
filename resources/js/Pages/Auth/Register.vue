<script setup>
import { useForm } from '@inertiajs/vue3';
import AuthLayout from '../../Layouts/AuthLayout.vue';

const form = useForm({
    name: '',
    email: '',
    role: 'editor',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post('/register');
};
</script>

<template>
    <AuthLayout title="Create account" subtitle="New users can join as editors or viewers.">
        <form class="space-y-5" @submit.prevent="submit">
            <div>
                <label class="label" for="name">Full name</label>
                <input id="name" v-model="form.name" class="field" type="text" autocomplete="name" />
                <p v-if="form.errors.name" class="mt-2 text-sm text-red-600">{{ form.errors.name }}</p>
            </div>

            <div>
                <label class="label" for="email">Email</label>
                <input id="email" v-model="form.email" class="field" type="email" autocomplete="email" />
                <p v-if="form.errors.email" class="mt-2 text-sm text-red-600">{{ form.errors.email }}</p>
            </div>

            <div>
                <label class="label" for="role">Role</label>
                <select id="role" v-model="form.role" class="field">
                    <option value="editor">Editor</option>
                    <option value="viewer">Viewer</option>
                </select>
                <p v-if="form.errors.role" class="mt-2 text-sm text-red-600">{{ form.errors.role }}</p>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="label" for="password">Password</label>
                    <input id="password" v-model="form.password" class="field" type="password" autocomplete="new-password" />
                    <p v-if="form.errors.password" class="mt-2 text-sm text-red-600">{{ form.errors.password }}</p>
                </div>
                <div>
                    <label class="label" for="password_confirmation">Confirm password</label>
                    <input
                        id="password_confirmation"
                        v-model="form.password_confirmation"
                        class="field"
                        type="password"
                        autocomplete="new-password"
                    />
                </div>
            </div>

            <button class="btn-primary w-full" :disabled="form.processing" type="submit">
                {{ form.processing ? 'Creating account...' : 'Create account' }}
            </button>
        </form>
    </AuthLayout>
</template>
