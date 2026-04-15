<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    form: {
        type: Object,
        required: true,
    },
    statuses: {
        type: Array,
        required: true,
    },
    submitLabel: {
        type: String,
        required: true,
    },
});
</script>

<template>
    <form class="grid gap-6" @submit.prevent="$emit('submit')">
        <div class="grid gap-6 lg:grid-cols-[1.25fr_0.75fr]">
            <div class="panel p-6">
                <div>
                    <label class="label" for="title">Article title</label>
                    <input id="title" v-model="form.title" class="field" type="text" />
                    <p v-if="form.errors.title" class="mt-2 text-sm text-red-600">{{ form.errors.title }}</p>
                </div>

                <div class="mt-5">
                    <label class="label" for="excerpt">Excerpt</label>
                    <textarea id="excerpt" v-model="form.excerpt" class="field min-h-28"></textarea>
                    <p v-if="form.errors.excerpt" class="mt-2 text-sm text-red-600">{{ form.errors.excerpt }}</p>
                </div>

                <div class="mt-5">
                    <label class="label" for="body">Body</label>
                    <textarea id="body" v-model="form.body" class="field min-h-80"></textarea>
                    <p v-if="form.errors.body" class="mt-2 text-sm text-red-600">{{ form.errors.body }}</p>
                </div>
            </div>

            <div class="space-y-6">
                <div class="panel p-6">
                    <div>
                        <label class="label" for="category">Category</label>
                        <input id="category" v-model="form.category" class="field" type="text" />
                        <p v-if="form.errors.category" class="mt-2 text-sm text-red-600">{{ form.errors.category }}</p>
                    </div>

                    <div class="mt-5">
                        <label class="label" for="tags">Tags</label>
                        <input id="tags" v-model="form.tags" class="field" type="text" placeholder="laravel, vue, onboarding" />
                        <p v-if="form.errors.tags" class="mt-2 text-sm text-red-600">{{ form.errors.tags }}</p>
                    </div>

                    <div class="mt-5">
                        <label class="label" for="status">Status</label>
                        <select id="status" v-model="form.status" class="field">
                            <option v-for="status in statuses" :key="status" :value="status">{{ status }}</option>
                        </select>
                    </div>

                    <div class="mt-5">
                        <label class="label" for="published_at">Publish date</label>
                        <input id="published_at" v-model="form.published_at" class="field" type="date" />
                    </div>

                    <label class="mt-5 flex items-center gap-3 text-sm text-slate-600">
                        <input v-model="form.is_featured" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-orange-500" />
                        Feature this article on the dashboard
                    </label>
                </div>

                <div class="panel p-6">
                    <p class="text-sm leading-6 text-slate-500">
                        Tip: publish customer-facing docs as `published`, stage work in `review`, and keep drafts hidden until ready.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <button class="btn-primary" :disabled="form.processing" type="submit">
                            {{ form.processing ? 'Saving...' : submitLabel }}
                        </button>
                        <Link class="btn-secondary" href="/articles">Cancel</Link>
                    </div>
                </div>
            </div>
        </div>
    </form>
</template>
