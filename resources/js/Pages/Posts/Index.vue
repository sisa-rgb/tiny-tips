<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, router } from "@inertiajs/vue3";
import { ref, computed } from "vue";

const props = defineProps({
    posts: Object,
    categories: Array,
    filters: Object,
});

const search = ref(props.filters.search || "");
const selectedCategory = ref(props.filters.category || "");

const searchPosts = () => {
    router.get(
        route("posts.index"),
        {
            search: search.value,
            category: selectedCategory.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
        }
    );
};

const filterByCategory = (categorySlug) => {
    selectedCategory.value =
        categorySlug === selectedCategory.value ? "" : categorySlug;
    searchPosts();
};

const clearFilters = () => {
    search.value = "";
    selectedCategory.value = "";
    router.get(route("posts.index"));
};

const formatDate = (date) => {
    return new Date(date).toLocaleDateString("en-US", {
        year: "numeric",
        month: "long",
        day: "numeric",
    });
};
</script>

<template>
    <Head title="Blog Posts" />

    <AuthenticatedLayout>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="mb-8">
                    <h1
                        class="text-3xl font-bold text-gray-900 dark:text-gray-100"
                    >
                        Blog Posts
                    </h1>
                    <p class="mt-2 text-gray-600 dark:text-gray-400">
                        Explore our latest articles and insights
                    </p>
                </div>

                <!-- Search and Filter -->
                <div
                    class="mb-8 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6"
                >
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Search -->
                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"
                            >
                                Search Posts
                            </label>
                            <div class="flex gap-2">
                                <input
                                    v-model="search"
                                    type="text"
                                    placeholder="Search by title, content, or author..."
                                    @keyup.enter="searchPosts"
                                    class="flex-1 rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600"
                                />
                                <button
                                    @click="searchPosts"
                                    class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md"
                                >
                                    Search
                                </button>
                            </div>
                        </div>

                        <!-- Categories Filter -->
                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"
                            >
                                Filter by Category
                            </label>
                            <div class="flex flex-wrap gap-2">
                                <button
                                    v-for="category in categories"
                                    :key="category.id"
                                    @click="filterByCategory(category.slug)"
                                    :class="[
                                        'px-3 py-1 rounded-full text-sm font-medium transition-colors',
                                        selectedCategory === category.slug
                                            ? 'text-white'
                                            : 'text-gray-700 dark:text-gray-300 hover:opacity-80',
                                    ]"
                                    :style="{
                                        backgroundColor:
                                            selectedCategory === category.slug
                                                ? category.color
                                                : 'transparent',
                                        border: `2px solid ${category.color}`,
                                    }"
                                >
                                    {{ category.name }} ({{
                                        category.posts_count || 0
                                    }})
                                </button>
                                <button
                                    v-if="search || selectedCategory"
                                    @click="clearFilters"
                                    class="px-3 py-1 rounded-full text-sm font-medium bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-300 dark:hover:bg-gray-600"
                                >
                                    Clear Filters
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Posts Grid -->
                <div
                    v-if="posts.data.length > 0"
                    class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8"
                >
                    <article
                        v-for="post in posts.data"
                        :key="post.id"
                        class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition-shadow"
                    >
                        <!-- Featured Image -->
                        <Link :href="route('posts.show', post.slug)">
                            <div
                                class="aspect-video bg-gray-200 dark:bg-gray-700 overflow-hidden"
                            >
                                <img
                                    v-if="post.thumbnail_url"
                                    :src="post.thumbnail_url"
                                    :alt="post.title"
                                    class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
                                />
                                <div
                                    v-else
                                    class="w-full h-full flex items-center justify-center text-gray-400"
                                >
                                    No Image
                                </div>
                            </div>
                        </Link>

                        <!-- Content -->
                        <div class="p-6">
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
                                <h2
                                    class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2 hover:text-indigo-600 dark:hover:text-indigo-400"
                                >
                                    {{ post.title }}
                                </h2>
                            </Link>

                            <!-- Excerpt -->
                            <p
                                class="text-gray-600 dark:text-gray-400 text-sm mb-4 line-clamp-3"
                            >
                                {{ post.excerpt }}
                            </p>

                            <!-- Meta -->
                            <div
                                class="flex items-center justify-between text-sm text-gray-500 dark:text-gray-400"
                            >
                                <div class="flex items-center gap-2">
                                    <img
                                        v-if="post.user.avatar"
                                        :src="post.user.avatar"
                                        :alt="post.user.name"
                                        class="w-6 h-6 rounded-full"
                                    />
                                    <span>{{ post.user.name }}</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span>{{
                                        formatDate(post.published_at)
                                    }}</span>
                                    <span
                                        >{{
                                            post.approved_comments_count
                                        }}
                                        comments</span
                                    >
                                </div>
                            </div>
                        </div>
                    </article>
                </div>

                <!-- No Results -->
                <div
                    v-else
                    class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-12 text-center"
                >
                    <p class="text-gray-600 dark:text-gray-400 text-lg">
                        No posts found.
                    </p>
                    <button
                        v-if="search || selectedCategory"
                        @click="clearFilters"
                        class="mt-4 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md"
                    >
                        Clear Filters
                    </button>
                </div>

                <!-- Pagination -->
                <div
                    v-if="posts.links.length > 3"
                    class="flex justify-center gap-1"
                >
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
                                : 'bg-gray-100 dark:bg-gray-900 text-gray-400 cursor-not-allowed',
                        ]"
                        :disabled="!link.url"
                        v-html="link.label"
                    />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
