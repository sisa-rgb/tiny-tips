<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    recentPosts: {
        type: Array,
        default: () => []
    },
    userPosts: {
        type: Array,
        default: () => []
    },
});

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric'
    });
};
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <!-- Welcome Section -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-8">
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-2">
                        Welcome back, {{ $page.props.auth.user.name }}! 👋
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400">
                        {{ $page.props.auth.user.role === 'admin' ? 'Manage your blog system from here.' :
                           $page.props.auth.user.role === 'author' ? 'Create and manage your blog posts.' :
                           'Explore the latest blog posts and join the conversation.' }}
                    </p>
                </div>

                <!-- Quick Actions -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <Link
                        :href="route('posts.index')"
                        class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 hover:shadow-lg transition-shadow"
                    >
                        <div class="flex items-center gap-3">
                            <div class="p-3 bg-blue-100 dark:bg-blue-900 rounded-full">
                                <svg class="w-6 h-6 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Browse</p>
                                <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">All Posts</p>
                            </div>
                        </div>
                    </Link>

                    <Link
                        v-if="$page.props.auth.user.role === 'author' || $page.props.auth.user.role === 'admin'"
                        :href="route('posts.create')"
                        class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 hover:shadow-lg transition-shadow"
                    >
                        <div class="flex items-center gap-3">
                            <div class="p-3 bg-green-100 dark:bg-green-900 rounded-full">
                                <svg class="w-6 h-6 text-green-600 dark:text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Create</p>
                                <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">New Post</p>
                            </div>
                        </div>
                    </Link>

                    <Link
                        :href="route('search')"
                        class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 hover:shadow-lg transition-shadow"
                    >
                        <div class="flex items-center gap-3">
                            <div class="p-3 bg-purple-100 dark:bg-purple-900 rounded-full">
                                <svg class="w-6 h-6 text-purple-600 dark:text-purple-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Search</p>
                                <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">Find Posts</p>
                            </div>
                        </div>
                    </Link>

                    <Link
                        v-if="$page.props.auth.user.role === 'admin'"
                        :href="route('admin.dashboard')"
                        class="bg-gradient-to-r from-indigo-600 to-purple-600 overflow-hidden shadow-sm sm:rounded-lg p-6 hover:shadow-lg transition-shadow"
                    >
                        <div class="flex items-center gap-3">
                            <div class="p-3 bg-white/20 rounded-full">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-white/80">Admin</p>
                                <p class="text-lg font-semibold text-white">Dashboard</p>
                            </div>
                        </div>
                    </Link>
                </div>

                <!-- User's Posts (for authors/admins) -->
                <div v-if="userPosts.length > 0" class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-8">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Your Posts</h2>
                        <Link :href="route('posts.create')" class="text-indigo-600 hover:text-indigo-700 dark:text-indigo-400 text-sm font-medium">
                            Create New →
                        </Link>
                    </div>
                    <div class="space-y-4">
                        <Link
                            v-for="post in userPosts"
                            :key="post.id"
                            :href="route('posts.edit', post.id)"
                            class="block p-4 border border-gray-200 dark:border-gray-700 rounded-lg hover:border-indigo-500 dark:hover:border-indigo-400 transition-colors"
                        >
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-900 dark:text-gray-100 mb-1">{{ post.title }}</h3>
                                    <div class="flex items-center gap-4 text-sm text-gray-500 dark:text-gray-400">
                                        <span :class="[
                                            'px-2 py-1 rounded text-xs font-medium',
                                            post.status === 'published' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' :
                                            post.status === 'draft' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300' :
                                            'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-300'
                                        ]">
                                            {{ post.status }}
                                        </span>
                                        <span>{{ formatDate(post.created_at) }}</span>
                                        <span>{{ post.views_count || 0 }} views</span>
                                        <span>{{ post.comments_count || 0 }} comments</span>
                                    </div>
                                </div>
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                        </Link>
                    </div>
                </div>

                <!-- Recent Posts -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-8">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Recent Posts</h2>
                        <Link :href="route('posts.index')" class="text-indigo-600 hover:text-indigo-700 dark:text-indigo-400 text-sm font-medium">
                            View All →
                        </Link>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <Link
                            v-for="post in recentPosts"
                            :key="post.id"
                            :href="route('posts.show', post.slug)"
                            class="group"
                        >
                            <div class="aspect-video bg-gray-200 dark:bg-gray-700 rounded-lg overflow-hidden mb-3">
                                <img
                                    v-if="post.thumbnail_url"
                                    :src="post.thumbnail_url"
                                    :alt="post.title"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                />
                                <div v-else class="w-full h-full flex items-center justify-center text-gray-400">
                                    No Image
                                </div>
                            </div>
                            <div class="flex flex-wrap gap-2 mb-2">
                                <span
                                    v-for="category in post.categories"
                                    :key="category.id"
                                    class="px-2 py-1 rounded text-xs font-medium text-white"
                                    :style="{ backgroundColor: category.color }"
                                >
                                    {{ category.name }}
                                </span>
                            </div>
                            <h3 class="font-semibold text-gray-900 dark:text-gray-100 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 line-clamp-2 mb-2">
                                {{ post.title }}
                            </h3>
                            <div class="flex items-center justify-between text-sm text-gray-500 dark:text-gray-400">
                                <span>By {{ post.user.name }}</span>
                                <span>{{ post.approved_comments_count }} comments</span>
                            </div>
                        </Link>
                    </div>
                    <p v-if="recentPosts.length === 0" class="text-center text-gray-500 dark:text-gray-400 py-8">
                        No posts yet. Be the first to create one!
                    </p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
