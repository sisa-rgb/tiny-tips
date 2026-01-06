<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import { ref } from "vue";

const props = defineProps({
    post: Object,
    relatedPosts: Array,
});

const commentForm = useForm({
    body: "",
    parent_id: null,
});

const replyingTo = ref(null);

const submitComment = () => {
    commentForm.post(route("comments.store", { post: props.post.id }), {
        preserveScroll: true,
        onSuccess: () => {
            commentForm.reset();
            replyingTo.value = null;
        },
    });
};

const replyToComment = (comment) => {
    replyingTo.value = comment;
    commentForm.parent_id = comment.id;
};

const cancelReply = () => {
    replyingTo.value = null;
    commentForm.parent_id = null;
};

const deleteComment = (commentId) => {
    if (confirm("Are you sure you want to delete this comment?")) {
        useForm({}).delete(route("comments.destroy", commentId), {
            preserveScroll: true,
        });
    }
};

const formatDate = (date) => {
    return new Date(date).toLocaleDateString("en-US", {
        year: "numeric",
        month: "long",
        day: "numeric",
    });
};

const canModifyComment = (comment) => {
    return (
        $page.props.auth.user && $page.props.auth.user.id === comment.user_id
    );
};
</script>

<template>
    <Head :title="post.title" />

    <AuthenticatedLayout>
        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <!-- Post Header -->
                <article
                    class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-8"
                >
                    <!-- Featured Image -->
                    <div
                        v-if="post.featured_image_url"
                        class="aspect-video bg-gray-200 dark:bg-gray-700 overflow-hidden"
                    >
                        <img
                            :src="post.featured_image_url"
                            :alt="post.title"
                            class="w-full h-full object-cover"
                        />
                    </div>

                    <div class="p-8">
                        <!-- Categories -->
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span
                                v-for="category in post.categories"
                                :key="category.id"
                                class="px-3 py-1 rounded-full text-sm font-medium text-white"
                                :style="{ backgroundColor: category.color }"
                            >
                                {{ category.name }}
                            </span>
                        </div>

                        <!-- Title -->
                        <h1
                            class="text-4xl font-bold text-gray-900 dark:text-gray-100 mb-4"
                        >
                            {{ post.title }}
                        </h1>

                        <!-- Meta -->
                        <div
                            class="flex items-center gap-4 text-gray-600 dark:text-gray-400 mb-6 pb-6 border-b border-gray-200 dark:border-gray-700"
                        >
                            <div class="flex items-center gap-2">
                                <img
                                    v-if="post.user.avatar"
                                    :src="post.user.avatar"
                                    :alt="post.user.name"
                                    class="w-10 h-10 rounded-full"
                                />
                                <div>
                                    <p
                                        class="font-medium text-gray-900 dark:text-gray-100"
                                    >
                                        {{ post.user.name }}
                                    </p>
                                    <p class="text-sm">
                                        {{ formatDate(post.published_at) }}
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4 ml-auto">
                                <span>{{ post.reading_time }} min read</span>
                                <span>{{ post.views_count }} views</span>
                            </div>
                        </div>

                        <!-- Content -->
                        <div
                            class="prose prose-lg dark:prose-invert max-w-none"
                            v-html="post.content"
                        ></div>

                        <!-- Author Bio -->
                        <div
                            v-if="post.user.bio"
                            class="mt-8 pt-8 border-t border-gray-200 dark:border-gray-700"
                        >
                            <h3
                                class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2"
                            >
                                About the Author
                            </h3>
                            <div class="flex items-start gap-4">
                                <img
                                    v-if="post.user.avatar"
                                    :src="post.user.avatar"
                                    :alt="post.user.name"
                                    class="w-16 h-16 rounded-full"
                                />
                                <div>
                                    <p
                                        class="font-medium text-gray-900 dark:text-gray-100"
                                    >
                                        {{ post.user.name }}
                                    </p>
                                    <p
                                        class="text-gray-600 dark:text-gray-400 mt-1"
                                    >
                                        {{ post.user.bio }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div
                            v-if="
                                $page.props.auth.user &&
                                $page.props.auth.user.id === post.user_id
                            "
                            class="mt-6 flex gap-3"
                        >
                            <Link
                                :href="route('posts.edit', post.id)"
                                class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md"
                            >
                                Edit Post
                            </Link>
                        </div>
                    </div>
                </article>

                <!-- Comments Section -->
                <div
                    class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-8 mb-8"
                >
                    <h2
                        class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6"
                    >
                        Comments ({{ post.approved_comments.length }})
                    </h2>

                    <!-- Comment Form -->
                    <form
                        v-if="$page.props.auth.user"
                        @submit.prevent="submitComment"
                        class="mb-8"
                    >
                        <div
                            v-if="replyingTo"
                            class="mb-3 p-3 bg-blue-50 dark:bg-blue-900/20 rounded-md flex items-center justify-between"
                        >
                            <span
                                class="text-sm text-blue-800 dark:text-blue-200"
                            >
                                Replying to {{ replyingTo.user.name }}
                            </span>
                            <button
                                type="button"
                                @click="cancelReply"
                                class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-200"
                            >
                                Cancel
                            </button>
                        </div>

                        <textarea
                            v-model="commentForm.body"
                            rows="3"
                            placeholder="Write a comment..."
                            class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600"
                        ></textarea>
                        <div
                            v-if="commentForm.errors.body"
                            class="text-red-600 text-sm mt-1"
                        >
                            {{ commentForm.errors.body }}
                        </div>
                        <button
                            type="submit"
                            :disabled="commentForm.processing"
                            class="mt-3 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md disabled:opacity-50"
                        >
                            Post Comment
                        </button>
                    </form>

                    <div
                        v-else
                        class="mb-8 p-4 bg-gray-50 dark:bg-gray-900 rounded-md text-center"
                    >
                        <p class="text-gray-600 dark:text-gray-400">
                            Please
                            <Link
                                :href="route('login')"
                                class="text-indigo-600 hover:text-indigo-700"
                                >login</Link
                            >
                            to comment.
                        </p>
                    </div>

                    <!-- Comments List -->
                    <div class="space-y-6">
                        <div
                            v-for="comment in post.approved_comments"
                            :key="comment.id"
                            class="border-l-2 border-gray-200 dark:border-gray-700 pl-4"
                        >
                            <!-- Comment -->
                            <div class="flex items-start gap-3">
                                <img
                                    v-if="comment.user.avatar"
                                    :src="comment.user.avatar"
                                    :alt="comment.user.name"
                                    class="w-10 h-10 rounded-full"
                                />
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-1">
                                        <p
                                            class="font-medium text-gray-900 dark:text-gray-100"
                                        >
                                            {{ comment.user.name }}
                                        </p>
                                        <span
                                            class="text-sm text-gray-500 dark:text-gray-400"
                                        >
                                            {{ formatDate(comment.created_at) }}
                                        </span>
                                    </div>
                                    <p class="text-gray-700 dark:text-gray-300">
                                        {{ comment.body }}
                                    </p>
                                    <div class="flex items-center gap-3 mt-2">
                                        <button
                                            v-if="$page.props.auth.user"
                                            @click="replyToComment(comment)"
                                            class="text-sm text-indigo-600 hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300"
                                        >
                                            Reply
                                        </button>
                                        <button
                                            v-if="canModifyComment(comment)"
                                            @click="deleteComment(comment.id)"
                                            class="text-sm text-red-600 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300"
                                        >
                                            Delete
                                        </button>
                                    </div>

                                    <!-- Replies -->
                                    <div
                                        v-if="
                                            comment.approved_replies &&
                                            comment.approved_replies.length > 0
                                        "
                                        class="mt-4 space-y-4"
                                    >
                                        <div
                                            v-for="reply in comment.approved_replies"
                                            :key="reply.id"
                                            class="flex items-start gap-3 pl-4 border-l-2 border-gray-200 dark:border-gray-700"
                                        >
                                            <img
                                                v-if="reply.user.avatar"
                                                :src="reply.user.avatar"
                                                :alt="reply.user.name"
                                                class="w-8 h-8 rounded-full"
                                            />
                                            <div class="flex-1">
                                                <div
                                                    class="flex items-center gap-2 mb-1"
                                                >
                                                    <p
                                                        class="font-medium text-gray-900 dark:text-gray-100"
                                                    >
                                                        {{ reply.user.name }}
                                                    </p>
                                                    <span
                                                        class="text-sm text-gray-500 dark:text-gray-400"
                                                    >
                                                        {{
                                                            formatDate(
                                                                reply.created_at
                                                            )
                                                        }}
                                                    </span>
                                                </div>
                                                <p
                                                    class="text-gray-700 dark:text-gray-300"
                                                >
                                                    {{ reply.body }}
                                                </p>
                                                <button
                                                    v-if="
                                                        canModifyComment(reply)
                                                    "
                                                    @click="
                                                        deleteComment(reply.id)
                                                    "
                                                    class="text-sm text-red-600 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300 mt-2"
                                                >
                                                    Delete
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <p
                            v-if="post.approved_comments.length === 0"
                            class="text-gray-500 dark:text-gray-400 text-center py-8"
                        >
                            No comments yet. Be the first to comment!
                        </p>
                    </div>
                </div>

                <!-- Related Posts -->
                <div
                    v-if="relatedPosts.length > 0"
                    class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-8"
                >
                    <h2
                        class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6"
                    >
                        Related Posts
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <Link
                            v-for="relatedPost in relatedPosts"
                            :key="relatedPost.id"
                            :href="route('posts.show', relatedPost.slug)"
                            class="group"
                        >
                            <div
                                class="aspect-video bg-gray-200 dark:bg-gray-700 rounded-lg overflow-hidden mb-3"
                            >
                                <img
                                    v-if="relatedPost.thumbnail_url"
                                    :src="relatedPost.thumbnail_url"
                                    :alt="relatedPost.title"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                />
                            </div>
                            <div class="flex flex-wrap gap-1 mb-2">
                                <span
                                    v-for="category in relatedPost.categories"
                                    :key="category.id"
                                    class="px-2 py-1 rounded text-xs font-medium text-white"
                                    :style="{ backgroundColor: category.color }"
                                >
                                    {{ category.name }}
                                </span>
                            </div>
                            <h3
                                class="font-semibold text-gray-900 dark:text-gray-100 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 line-clamp-2"
                            >
                                {{ relatedPost.title }}
                            </h3>
                            <p
                                class="text-sm text-gray-600 dark:text-gray-400 mt-1"
                            >
                                By {{ relatedPost.user.name }}
                            </p>
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
