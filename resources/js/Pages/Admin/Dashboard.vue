<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link } from "@inertiajs/vue3";

const props = defineProps({
    stats: Object,
    recentPosts: Array,
    recentComments: Array,
    postsPerMonth: Array,
    topPosts: Array,
});

const formatDate = (date) => {
    return new Date(date).toLocaleDateString("en-US", {
        month: "short",
        day: "numeric",
        year: "numeric",
    });
};

const getStatusColor = (status) => {
    return (
        {
            published:
                "bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300",
            draft: "bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300",
            pending:
                "bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-300",
        }[status] ||
        "bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-300"
    );
};
</script>

<template>
    <Head title="Admin Dashboard" />

    <AuthenticatedLayout>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="mb-8">
                    <h1
                        class="text-3xl font-bold text-gray-900 dark:text-gray-100"
                    >
                        Admin Dashboard
                    </h1>
                    <p class="mt-2 text-gray-600 dark:text-gray-400">
                        Overview of the blog's performance and activity
                    </p>
                </div>

                <!-- Statistics Cards -->
                <div
                    class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8"
                >
                    <!-- Total Posts -->
                    <div
                        class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6"
                    >
                        <div class="flex items-center justify-between">
                            <div>
                                <p
                                    class="text-sm font-medium text-gray-600 dark:text-gray-400"
                                >
                                    Total Posts
                                </p>
                                <p
                                    class="text-3xl font-bold text-gray-900 dark:text-gray-100 mt-2"
                                >
                                    {{ stats.total_posts }}
                                </p>
                                <p
                                    class="text-sm text-gray-500 dark:text-gray-400 mt-1"
                                >
                                    {{ stats.published_posts }} published,
                                    {{ stats.draft_posts }} drafts
                                </p>
                            </div>
                            <div
                                class="p-3 bg-blue-100 dark:bg-blue-900 rounded-full"
                            >
                                <svg
                                    class="w-8 h-8 text-blue-600 dark:text-blue-300"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                    ></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Total Comments -->
                    <div
                        class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6"
                    >
                        <div class="flex items-center justify-between">
                            <div>
                                <p
                                    class="text-sm font-medium text-gray-600 dark:text-gray-400"
                                >
                                    Total Comments
                                </p>
                                <p
                                    class="text-3xl font-bold text-gray-900 dark:text-gray-100 mt-2"
                                >
                                    {{ stats.total_comments }}
                                </p>
                                <p
                                    class="text-sm text-orange-600 dark:text-orange-400 mt-1"
                                >
                                    {{ stats.pending_comments }} pending
                                </p>
                            </div>
                            <div
                                class="p-3 bg-green-100 dark:bg-green-900 rounded-full"
                            >
                                <svg
                                    class="w-8 h-8 text-green-600 dark:text-green-300"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"
                                    ></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Total Users -->
                    <div
                        class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6"
                    >
                        <div class="flex items-center justify-between">
                            <div>
                                <p
                                    class="text-sm font-medium text-gray-600 dark:text-gray-400"
                                >
                                    Total Users
                                </p>
                                <p
                                    class="text-3xl font-bold text-gray-900 dark:text-gray-100 mt-2"
                                >
                                    {{ stats.total_users }}
                                </p>
                                <Link
                                    :href="route('admin.users.index')"
                                    class="text-sm text-indigo-600 hover:text-indigo-700 dark:text-indigo-400 mt-1 inline-block"
                                >
                                    Manage users →
                                </Link>
                            </div>
                            <div
                                class="p-3 bg-purple-100 dark:bg-purple-900 rounded-full"
                            >
                                <svg
                                    class="w-8 h-8 text-purple-600 dark:text-purple-300"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"
                                    ></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Total Views -->
                    <div
                        class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6"
                    >
                        <div class="flex items-center justify-between">
                            <div>
                                <p
                                    class="text-sm font-medium text-gray-600 dark:text-gray-400"
                                >
                                    Total Views
                                </p>
                                <p
                                    class="text-3xl font-bold text-gray-900 dark:text-gray-100 mt-2"
                                >
                                    {{ stats.total_views.toLocaleString() }}
                                </p>
                                <p
                                    class="text-sm text-gray-500 dark:text-gray-400 mt-1"
                                >
                                    All time
                                </p>
                            </div>
                            <div
                                class="p-3 bg-yellow-100 dark:bg-yellow-900 rounded-full"
                            >
                                <svg
                                    class="w-8 h-8 text-yellow-600 dark:text-yellow-300"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                                    ></path>
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                                    ></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <!-- Recent Posts -->
                    <div
                        class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg"
                    >
                        <div
                            class="p-6 border-b border-gray-200 dark:border-gray-700"
                        >
                            <div class="flex items-center justify-between">
                                <h2
                                    class="text-xl font-bold text-gray-900 dark:text-gray-100"
                                >
                                    Recent Posts
                                </h2>
                                <Link
                                    :href="route('admin.posts.index')"
                                    class="text-sm text-indigo-600 hover:text-indigo-700 dark:text-indigo-400"
                                >
                                    View all →
                                </Link>
                            </div>
                        </div>
                        <div
                            class="divide-y divide-gray-200 dark:divide-gray-700"
                        >
                            <div
                                v-for="post in recentPosts"
                                :key="post.id"
                                class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors"
                            >
                                <div class="flex items-start justify-between">
                                    <div class="flex-1 min-w-0">
                                        <Link
                                            :href="
                                                route('posts.show', post.slug)
                                            "
                                            class="text-gray-900 dark:text-gray-100 font-medium hover:text-indigo-600 dark:hover:text-indigo-400 truncate block"
                                        >
                                            {{ post.title }}
                                        </Link>
                                        <div
                                            class="flex items-center gap-3 mt-1 text-sm text-gray-500 dark:text-gray-400"
                                        >
                                            <span>By {{ post.user.name }}</span>
                                            <span
                                                >{{
                                                    post.views_count
                                                }}
                                                views</span
                                            >
                                            <span>{{
                                                formatDate(post.created_at)
                                            }}</span>
                                        </div>
                                    </div>
                                    <span
                                        :class="[
                                            'px-2 py-1 text-xs font-medium rounded-full ml-3',
                                            getStatusColor(post.status),
                                        ]"
                                    >
                                        {{ post.status }}
                                    </span>
                                </div>
                            </div>
                            <p
                                v-if="recentPosts.length === 0"
                                class="p-8 text-center text-gray-500 dark:text-gray-400"
                            >
                                No posts yet
                            </p>
                        </div>
                    </div>

                    <!-- Recent Comments -->
                    <div
                        class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg"
                    >
                        <div
                            class="p-6 border-b border-gray-200 dark:border-gray-700"
                        >
                            <div class="flex items-center justify-between">
                                <h2
                                    class="text-xl font-bold text-gray-900 dark:text-gray-100"
                                >
                                    Recent Comments
                                </h2>
                                <Link
                                    :href="route('admin.comments.index')"
                                    class="text-sm text-indigo-600 hover:text-indigo-700 dark:text-indigo-400"
                                >
                                    View all →
                                </Link>
                            </div>
                        </div>
                        <div
                            class="divide-y divide-gray-200 dark:divide-gray-700"
                        >
                            <div
                                v-for="comment in recentComments"
                                :key="comment.id"
                                class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors"
                            >
                                <div
                                    class="flex items-start justify-between mb-2"
                                >
                                    <div
                                        class="font-medium text-gray-900 dark:text-gray-100"
                                    >
                                        {{ comment.user.name }}
                                    </div>
                                    <span
                                        :class="[
                                            'px-2 py-1 text-xs font-medium rounded-full',
                                            getStatusColor(comment.status),
                                        ]"
                                    >
                                        {{ comment.status }}
                                    </span>
                                </div>
                                <p
                                    class="text-sm text-gray-700 dark:text-gray-300 mb-2 line-clamp-2"
                                >
                                    {{ comment.body }}
                                </p>
                                <div
                                    class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400"
                                >
                                    <span>on</span>
                                    <Link
                                        :href="
                                            route(
                                                'posts.show',
                                                comment.post.slug
                                            )
                                        "
                                        class="text-indigo-600 hover:text-indigo-700 dark:text-indigo-400 truncate"
                                    >
                                        {{ comment.post.title }}
                                    </Link>
                                    <span>•</span>
                                    <span>{{
                                        formatDate(comment.created_at)
                                    }}</span>
                                </div>
                            </div>
                            <p
                                v-if="recentComments.length === 0"
                                class="p-8 text-center text-gray-500 dark:text-gray-400"
                            >
                                No comments yet
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Top Posts by Views -->
                <div
                    class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg"
                >
                    <div
                        class="p-6 border-b border-gray-200 dark:border-gray-700"
                    >
                        <h2
                            class="text-xl font-bold text-gray-900 dark:text-gray-100"
                        >
                            Top Posts by Views
                        </h2>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <div
                                v-for="(post, index) in topPosts"
                                :key="post.id"
                                class="flex items-center gap-4"
                            >
                                <div
                                    class="flex-shrink-0 w-8 h-8 rounded-full bg-indigo-100 dark:bg-indigo-900 flex items-center justify-center"
                                >
                                    <span
                                        class="text-sm font-bold text-indigo-600 dark:text-indigo-300"
                                        >{{ index + 1 }}</span
                                    >
                                </div>
                                <div class="flex-1 min-w-0">
                                    <Link
                                        :href="route('posts.show', post.slug)"
                                        class="text-gray-900 dark:text-gray-100 hover:text-indigo-600 dark:hover:text-indigo-400 truncate block"
                                    >
                                        {{ post.title }}
                                    </Link>
                                </div>
                                <div class="flex-shrink-0 text-right">
                                    <p
                                        class="text-sm font-semibold text-gray-900 dark:text-gray-100"
                                    >
                                        {{ post.views_count.toLocaleString() }}
                                    </p>
                                    <p
                                        class="text-xs text-gray-500 dark:text-gray-400"
                                    >
                                        views
                                    </p>
                                </div>
                            </div>
                            <p
                                v-if="topPosts.length === 0"
                                class="text-center text-gray-500 dark:text-gray-400 py-4"
                            >
                                No published posts yet
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="mt-8 grid grid-cols-1 md:grid-cols-4 gap-4">
                    <Link
                        :href="route('posts.create')"
                        class="flex items-center justify-center gap-2 p-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-colors"
                    >
                        <svg
                            class="w-5 h-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 4v16m8-8H4"
                            ></path>
                        </svg>
                        <span class="font-medium">New Post</span>
                    </Link>
                    <Link
                        :href="route('admin.categories.index')"
                        class="flex items-center justify-center gap-2 p-4 bg-white dark:bg-gray-800 border-2 border-indigo-600 text-indigo-600 dark:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-gray-700 rounded-lg transition-colors"
                    >
                        <svg
                            class="w-5 h-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"
                            ></path>
                        </svg>
                        <span class="font-medium">Categories</span>
                    </Link>
                    <Link
                        :href="route('admin.comments.index')"
                        class="flex items-center justify-center gap-2 p-4 bg-white dark:bg-gray-800 border-2 border-indigo-600 text-indigo-600 dark:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-gray-700 rounded-lg transition-colors"
                    >
                        <svg
                            class="w-5 h-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"
                            ></path>
                        </svg>
                        <span class="font-medium">Comments</span>
                        <span
                            v-if="stats.pending_comments > 0"
                            class="px-2 py-0.5 bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-300 text-xs font-bold rounded-full"
                        >
                            {{ stats.pending_comments }}
                        </span>
                    </Link>
                    <Link
                        :href="route('admin.users.index')"
                        class="flex items-center justify-center gap-2 p-4 bg-white dark:bg-gray-800 border-2 border-indigo-600 text-indigo-600 dark:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-gray-700 rounded-lg transition-colors"
                    >
                        <svg
                            class="w-5 h-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"
                            ></path>
                        </svg>
                        <span class="font-medium">Users</span>
                    </Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
