<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    comments: Object,
    filters: Object,
    counts: Object,
});

const selectedComments = ref([]);

const approveComment = (commentId) => {
    router.post(route('admin.comments.approve', commentId), {}, {
        preserveScroll: true,
    });
};

const rejectComment = (commentId) => {
    router.post(route('admin.comments.reject', commentId), {}, {
        preserveScroll: true,
    });
};

const deleteComment = (commentId) => {
    if (confirm('Are you sure you want to delete this comment?')) {
        router.delete(route('admin.comments.destroy', commentId), {
            preserveScroll: true,
        });
    }
};

const filterByStatus = (status) => {
    router.get(route('admin.comments.index'), { status }, {
        preserveState: true,
        preserveScroll: true,
    });
};

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric'
    });
};

const getStatusColor = (status) => {
    return {
        approved: 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
        pending: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
        rejected: 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300',
    }[status] || 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-300';
};
</script>

<template>
    <Head title="Manage Comments" />

    <AuthenticatedLayout>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100">Manage Comments</h1>
                    <p class="mt-2 text-gray-600 dark:text-gray-400">Moderate and manage user comments</p>
                </div>

                <!-- Filters -->
                <div class="mb-6 flex gap-3">
                    <button
                        @click="filterByStatus(null)"
                        :class="[
                            'px-4 py-2 rounded-md font-medium transition-colors',
                            !filters.status
                                ? 'bg-indigo-600 text-white'
                                : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700'
                        ]"
                    >
                        All ({{ counts.all }})
                    </button>
                    <button
                        @click="filterByStatus('pending')"
                        :class="[
                            'px-4 py-2 rounded-md font-medium transition-colors',
                            filters.status === 'pending'
                                ? 'bg-indigo-600 text-white'
                                : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700'
                        ]"
                    >
                        Pending ({{ counts.pending }})
                    </button>
                    <button
                        @click="filterByStatus('approved')"
                        :class="[
                            'px-4 py-2 rounded-md font-medium transition-colors',
                            filters.status === 'approved'
                                ? 'bg-indigo-600 text-white'
                                : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700'
                        ]"
                    >
                        Approved ({{ counts.approved }})
                    </button>
                </div>

                <!-- Comments List -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg divide-y divide-gray-200 dark:divide-gray-700">
                    <div
                        v-for="comment in comments.data"
                        :key="comment.id"
                        class="p-6 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors"
                    >
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex-1 min-w-0">
                                <!-- User & Status -->
                                <div class="flex items-center gap-3 mb-2">
                                    <span class="font-medium text-gray-900 dark:text-gray-100">
                                        {{ comment.user.name }}
                                    </span>
                                    <span class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ comment.user.email }}
                                    </span>
                                    <span :class="['px-2 py-1 text-xs font-medium rounded-full', getStatusColor(comment.status)]">
                                        {{ comment.status }}
                                    </span>
                                </div>

                                <!-- Comment Body -->
                                <p class="text-gray-700 dark:text-gray-300 mb-3">
                                    {{ comment.body }}
                                </p>

                                <!-- Post Link & Date -->
                                <div class="flex items-center gap-3 text-sm text-gray-500 dark:text-gray-400">
                                    <span>on</span>
                                    <Link
                                        :href="route('posts.show', comment.post.slug)"
                                        class="text-indigo-600 hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300 truncate"
                                        target="_blank"
                                    >
                                        {{ comment.post.title }}
                                    </Link>
                                    <span>•</span>
                                    <span>{{ formatDate(comment.created_at) }}</span>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center gap-2">
                                <button
                                    v-if="comment.status !== 'approved'"
                                    @click="approveComment(comment.id)"
                                    class="px-3 py-1 bg-green-600 hover:bg-green-700 text-white text-sm rounded-md"
                                >
                                    Approve
                                </button>
                                <button
                                    v-if="comment.status !== 'rejected'"
                                    @click="rejectComment(comment.id)"
                                    class="px-3 py-1 bg-yellow-600 hover:bg-yellow-700 text-white text-sm rounded-md"
                                >
                                    Reject
                                </button>
                                <button
                                    @click="deleteComment(comment.id)"
                                    class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white text-sm rounded-md"
                                >
                                    Delete
                                </button>
                            </div>
                        </div>
                    </div>

                    <div v-if="comments.data.length === 0" class="p-12 text-center text-gray-500 dark:text-gray-400">
                        No comments found.
                    </div>
                </div>

                <!-- Pagination -->
                <div v-if="comments.links.length > 3" class="flex justify-center gap-1 mt-6">
                    <Link
                        v-for="(link, index) in comments.links"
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
        </div>
    </AuthenticatedLayout>
</template>
