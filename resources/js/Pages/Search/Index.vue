<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({
    query: String,
    posts: [Object, Array],
});

const searchQuery = ref(props.query);

watch(searchQuery, (value) => {
    if (value.length >= 2 || value.length === 0) {
        router.get(route('search'), { q: value }, {
            preserveState: true,
            preserveScroll: true,
        });
    }
});

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};
</script>

<template>
    <Head title="Search Results" />

    <AuthenticatedLayout>
        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <!-- Search Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-4">Search Blog Posts</h1>
                    <input
                        v-model="searchQuery"
                        type="text"
                        placeholder="Search by title, content, or author..."
                        class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600"
                    />
                    <p v-if="query" class="mt-2 text-gray-600 dark:text-gray-400">
                        <span v-if="posts.data && posts.data.length > 0">
                            Found {{ posts.total }} result(s) for "<span class="font-semibold">{{ query }}</span>"
                        </span>
                        <span v-else>
                            No results found for "<span class="font-semibold">{{ query }}</span>"
                        </span>
                    </p>
                </div>

                <!-- Search Results -->
                <div v-if="posts.data && posts.data.length > 0" class="space-y-6">
                    <article
                        v-for="post in posts.data"
                        :key="post.id"
                        class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 hover:shadow-lg transition-shadow"
                    >
                        <!-- Categories -->
                        <div class="flex flex-wrap gap-2 mb-3">
                            <span
                                v-for="category in post.categories"
                                :key="category.id"
                                class="px-2 py-1 rounded text-xs font-medium text-white"
                                :style="{ backgroundColor: category.color }"
                            >
                                {{ category.name }}
                            </span>
                        </div>

                        <!-- Title -->
                        <Link :href="route('posts.show', post.slug)">
                            <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-2 hover:text-indigo-600 dark:hover:text-indigo-400">
                                {{ post.title }}
                            </h2>
                        </Link>

                        <!-- Excerpt -->
                        <p class="text-gray-600 dark:text-gray-400 mb-4">
                            {{ post.excerpt }}
                        </p>

                        <!-- Meta -->
                        <div class="flex items-center justify-between text-sm text-gray-500 dark:text-gray-400">
                            <div class="flex items-center gap-2">
                                <span>By {{ post.user.name }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span>{{ formatDate(post.published_at) }}</span>
                                <span>{{ post.approved_comments_count }} comments</span>
                            </div>
                        </div>
                    </article>

                    <!-- Pagination -->
                    <div v-if="posts.links && posts.links.length > 3" class="flex justify-center gap-1 mt-8">
                        <Link
                            v-for="(link, index) in posts.links"
                            :key="index"
                            :href="link.url"
                            :class="[
                                'px-4 py-2 rounded-md text-sm font-medium',
                                link.active
                                    ? 'bg-indigo-600 text-white'
                                    : link.url
                                    ? 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700'
                                    : 'bg-gray-100 dark:bg-gray-900 text-gray-400 cursor-not-allowed'
                            ]"
                            :disabled="!link.url"
                            v-html="link.label"
                        />
                    </div>
                </div>

                <!-- No Results / Empty State -->
                <div v-else-if="query && query.length >= 2" class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-12 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <h3 class="mt-2 text-lg font-medium text-gray-900 dark:text-gray-100">No results found</h3>
                    <p class="mt-1 text-gray-500 dark:text-gray-400">
                        Try adjusting your search terms or browse all posts
                    </p>
                    <Link
                        :href="route('posts.index')"
                        class="mt-4 inline-block px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md"
                    >
                        Browse All Posts
                    </Link>
                </div>

                <!-- Initial State -->
                <div v-else class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-12 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <h3 class="mt-2 text-lg font-medium text-gray-900 dark:text-gray-100">Start searching</h3>
                    <p class="mt-1 text-gray-500 dark:text-gray-400">
                        Enter at least 2 characters to search posts
                    </p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
