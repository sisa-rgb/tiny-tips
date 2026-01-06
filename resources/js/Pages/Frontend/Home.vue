<script setup>
import { Head } from "@inertiajs/vue3";

const props = defineProps({
    posts: Array,
    categories: Array,
});
</script>

<template>
    <Head title="Home" />

    <div class="max-w-4xl mx-auto py-10">
        <h1 class="text-3xl font-bold mb-6">Home</h1>

        <!-- Categories -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold mb-2">Categories</h2>
            <ul class="flex gap-3">
                <li
                    v-for="cat in categories"
                    :key="cat.id"
                    class="px-3 py-1 bg-gray-200 rounded"
                >
                    {{ cat.name }}
                </li>
            </ul>
        </div>

        <!-- Posts -->
        <div>
            <h2 class="text-xl font-semibold mb-2">Posts</h2>

            <div v-if="posts.length === 0">No posts found.</div>

            <div
                v-for="post in posts"
                :key="post.id"
                class="border rounded p-4 mb-4"
            >
                <h3 class="text-lg font-bold">{{ post.title }}</h3>
                <p class="text-gray-700">{{ post.excerpt }}</p>
            </div>
        </div>
    </div>
</template>
