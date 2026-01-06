<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, useForm } from "@inertiajs/vue3";
import { ref } from "vue";

const props = defineProps({
    post: Object,
    categories: Array,
    selectedCategories: Array,
});

const form = useForm({
    title: props.post.title,
    excerpt: props.post.excerpt || "",
    content: props.post.content,
    featured_image: null,
    status: props.post.status,
    categories: props.selectedCategories || [],
    _method: "PUT",
});

const imagePreview = ref(props.post.featured_image_url || null);

const handleImageChange = (e) => {
    const file = e.target.files[0];
    if (file) {
        form.featured_image = file;
        const reader = new FileReader();
        reader.onload = (e) => {
            imagePreview.value = e.target.result;
        };
        reader.readAsDataURL(file);
    }
};

const removeImage = () => {
    form.featured_image = null;
    imagePreview.value = null;
};

const submit = () => {
    form.post(route("posts.update", props.post.id), {
        forceFormData: true,
        preserveScroll: true,
    });
};

const deletePost = () => {
    if (
        confirm(
            "Are you sure you want to delete this post? This action cannot be undone."
        )
    ) {
        form.delete(route("posts.destroy", props.post.id));
    }
};
</script>

<template>
    <Head title="Edit Post" />

    <AuthenticatedLayout>
        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div
                    class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-8"
                >
                    <div class="flex items-center justify-between mb-8">
                        <h1
                            class="text-3xl font-bold text-gray-900 dark:text-gray-100"
                        >
                            Edit Post
                        </h1>
                        <button
                            @click="deletePost"
                            type="button"
                            class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-md"
                        >
                            Delete Post
                        </button>
                    </div>

                    <form @submit.prevent="submit" class="space-y-6">
                        <!-- Title -->
                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"
                            >
                                Title <span class="text-red-500">*</span>
                            </label>
                            <input
                                v-model="form.title"
                                type="text"
                                class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600"
                                placeholder="Enter post title"
                            />
                            <div
                                v-if="form.errors.title"
                                class="text-red-600 text-sm mt-1"
                            >
                                {{ form.errors.title }}
                            </div>
                        </div>

                        <!-- Excerpt -->
                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"
                            >
                                Excerpt
                            </label>
                            <textarea
                                v-model="form.excerpt"
                                rows="3"
                                class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600"
                                placeholder="Brief summary of the post (auto-generated if left empty)"
                            ></textarea>
                            <div
                                v-if="form.errors.excerpt"
                                class="text-red-600 text-sm mt-1"
                            >
                                {{ form.errors.excerpt }}
                            </div>
                        </div>

                        <!-- Content -->
                        <!-- NOTE: Replace this textarea with a rich text editor like TinyMCE, Quill, or Tiptap -->
                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"
                            >
                                Content <span class="text-red-500">*</span>
                            </label>
                            <div
                                class="text-xs text-gray-500 dark:text-gray-400 mb-2"
                            >
                                Note: HTML is supported. Consider integrating a
                                WYSIWYG editor (TinyMCE, Quill, or Tiptap) for a
                                better experience.
                            </div>
                            <textarea
                                v-model="form.content"
                                rows="15"
                                class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 font-mono text-sm"
                                placeholder="Write your post content here... (HTML supported)"
                            ></textarea>
                            <div
                                v-if="form.errors.content"
                                class="text-red-600 text-sm mt-1"
                            >
                                {{ form.errors.content }}
                            </div>
                        </div>

                        <!-- Current Featured Image -->
                        <div v-if="post.featured_image_url && !imagePreview">
                            <label
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"
                            >
                                Current Featured Image
                            </label>
                            <img
                                :src="post.featured_image_url"
                                alt="Current featured image"
                                class="w-64 h-48 object-cover rounded-lg mb-3"
                            />
                        </div>

                        <!-- Featured Image -->
                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"
                            >
                                {{
                                    post.featured_image_url
                                        ? "Change Featured Image"
                                        : "Featured Image"
                                }}
                            </label>
                            <div
                                v-if="imagePreview"
                                class="mb-3 relative inline-block"
                            >
                                <img
                                    :src="imagePreview"
                                    alt="Preview"
                                    class="w-64 h-48 object-cover rounded-lg"
                                />
                                <button
                                    type="button"
                                    @click="removeImage"
                                    class="absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-white rounded-full p-2"
                                >
                                    <svg
                                        class="w-4 h-4"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12"
                                        ></path>
                                    </svg>
                                </button>
                            </div>
                            <input
                                type="file"
                                @change="handleImageChange"
                                accept="image/*"
                                class="block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 dark:file:bg-indigo-900 dark:file:text-indigo-300"
                            />
                            <div
                                v-if="form.errors.featured_image"
                                class="text-red-600 text-sm mt-1"
                            >
                                {{ form.errors.featured_image }}
                            </div>
                        </div>

                        <!-- Categories -->
                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"
                            >
                                Categories
                            </label>
                            <div class="flex flex-wrap gap-3">
                                <label
                                    v-for="category in categories"
                                    :key="category.id"
                                    class="flex items-center gap-2 px-3 py-2 rounded-md border-2 cursor-pointer transition-colors"
                                    :style="{
                                        borderColor: category.color,
                                        backgroundColor:
                                            form.categories.includes(
                                                category.id
                                            )
                                                ? category.color
                                                : 'transparent',
                                    }"
                                    :class="
                                        form.categories.includes(category.id)
                                            ? 'text-white'
                                            : 'text-gray-700 dark:text-gray-300'
                                    "
                                >
                                    <input
                                        type="checkbox"
                                        :value="category.id"
                                        v-model="form.categories"
                                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                    />
                                    <span>{{ category.name }}</span>
                                </label>
                            </div>
                            <div
                                v-if="form.errors.categories"
                                class="text-red-600 text-sm mt-1"
                            >
                                {{ form.errors.categories }}
                            </div>
                        </div>

                        <!-- Status -->
                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"
                            >
                                Status <span class="text-red-500">*</span>
                            </label>
                            <div class="flex gap-4">
                                <label
                                    class="flex items-center gap-2 cursor-pointer"
                                >
                                    <input
                                        type="radio"
                                        value="draft"
                                        v-model="form.status"
                                        class="text-indigo-600 focus:ring-indigo-500"
                                    />
                                    <span
                                        class="text-gray-700 dark:text-gray-300"
                                        >Draft</span
                                    >
                                </label>
                                <label
                                    class="flex items-center gap-2 cursor-pointer"
                                >
                                    <input
                                        type="radio"
                                        value="published"
                                        v-model="form.status"
                                        class="text-indigo-600 focus:ring-indigo-500"
                                    />
                                    <span
                                        class="text-gray-700 dark:text-gray-300"
                                        >Published</span
                                    >
                                </label>
                            </div>
                            <div
                                v-if="form.errors.status"
                                class="text-red-600 text-sm mt-1"
                            >
                                {{ form.errors.status }}
                            </div>
                        </div>

                        <!-- Post Stats -->
                        <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4">
                            <h3
                                class="font-semibold text-gray-900 dark:text-gray-100 mb-2"
                            >
                                Post Statistics
                            </h3>
                            <div
                                class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm"
                            >
                                <div>
                                    <p class="text-gray-500 dark:text-gray-400">
                                        Views
                                    </p>
                                    <p
                                        class="text-lg font-semibold text-gray-900 dark:text-gray-100"
                                    >
                                        {{ post.views_count }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-gray-500 dark:text-gray-400">
                                        Comments
                                    </p>
                                    <p
                                        class="text-lg font-semibold text-gray-900 dark:text-gray-100"
                                    >
                                        {{ post.approved_comments_count || 0 }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-gray-500 dark:text-gray-400">
                                        Created
                                    </p>
                                    <p
                                        class="text-sm text-gray-900 dark:text-gray-100"
                                    >
                                        {{
                                            new Date(
                                                post.created_at
                                            ).toLocaleDateString()
                                        }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-gray-500 dark:text-gray-400">
                                        Published
                                    </p>
                                    <p
                                        class="text-sm text-gray-900 dark:text-gray-100"
                                    >
                                        {{
                                            post.published_at
                                                ? new Date(
                                                      post.published_at
                                                  ).toLocaleDateString()
                                                : "Not published"
                                        }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div
                            class="flex items-center gap-4 pt-6 border-t border-gray-200 dark:border-gray-700"
                        >
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md disabled:opacity-50"
                            >
                                Update Post
                            </button>
                            <a
                                :href="route('posts.show', post.slug)"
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
