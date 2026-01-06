<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    category: Object,
});

const form = useForm({
    name: props.category.name,
    description: props.category.description || '',
    color: props.category.color,
    _method: 'PUT',
});

const submit = () => {
    form.post(route('admin.categories.update', props.category.id));
};

const deleteCategory = () => {
    if (confirm(`Are you sure you want to delete "${props.category.name}"? This action cannot be undone.`)) {
        form.delete(route('admin.categories.destroy', props.category.id));
    }
};
</script>

<template>
    <Head title="Edit Category" />

    <AuthenticatedLayout>
        <div class="py-12">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-8">
                    <div class="flex items-center justify-between mb-8">
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100">Edit Category</h1>
                        <button
                            @click="deleteCategory"
                            type="button"
                            class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-md"
                        >
                            Delete Category
                        </button>
                    </div>

                    <form @submit.prevent="submit" class="space-y-6">
                        <!-- Name -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Name <span class="text-red-500">*</span>
                            </label>
                            <input
                                v-model="form.name"
                                type="text"
                                class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600"
                                placeholder="e.g., Technology"
                            />
                            <div v-if="form.errors.name" class="text-red-600 text-sm mt-1">
                                {{ form.errors.name }}
                            </div>
                        </div>

                        <!-- Description -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Description
                            </label>
                            <textarea
                                v-model="form.description"
                                rows="3"
                                class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600"
                                placeholder="Brief description of this category"
                            ></textarea>
                            <div v-if="form.errors.description" class="text-red-600 text-sm mt-1">
                                {{ form.errors.description }}
                            </div>
                        </div>

                        <!-- Color -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Color <span class="text-red-500">*</span>
                            </label>
                            <div class="flex items-center gap-4">
                                <input
                                    v-model="form.color"
                                    type="color"
                                    class="h-10 w-20 rounded border-gray-300 dark:border-gray-700 cursor-pointer"
                                />
                                <input
                                    v-model="form.color"
                                    type="text"
                                    class="flex-1 rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600"
                                    placeholder="#3B82F6"
                                />
                            </div>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                This color will be used for category badges
                            </p>
                            <div v-if="form.errors.color" class="text-red-600 text-sm mt-1">
                                {{ form.errors.color }}
                            </div>
                        </div>

                        <!-- Preview -->
                        <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4">
                            <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Preview:</p>
                            <span
                                class="inline-block px-3 py-1 rounded-full text-sm font-medium text-white"
                                :style="{ backgroundColor: form.color }"
                            >
                                {{ form.name }}
                            </span>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center gap-4 pt-6 border-t border-gray-200 dark:border-gray-700">
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md disabled:opacity-50"
                            >
                                Update Category
                            </button>
                            <a
                                :href="route('admin.categories.index')"
                                class="px-6 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-300 dark:hover:bg-gray-600 rounded-md"
                            >
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
