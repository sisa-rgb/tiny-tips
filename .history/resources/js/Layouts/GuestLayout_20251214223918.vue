<script setup>
import ApplicationLogo from "@/Components/ApplicationLogo.vue";
import { Link } from "@inertiajs/vue3";
import Footer from "@/Components/Footer.vue";
</script>

<template>
    <div class="min-h-screen flex flex-col bg-gray-100">
        <!-- Logo -->
        <div class="flex justify-center pt-6">
            <Link href="/">
                <ApplicationLogo class="h-20 w-20 fill-current text-gray-500" />
            </Link>
        </div>

        <!-- Main content -->
        <main class="flex-1 flex items-center justify-center px-4">
            <div
                class="w-full max-w-md bg-white px-6 py-4 shadow-md rounded-lg"
            >
                <slot />
            </div>
        </main>

        <!-- Footer -->
        <Footer />
    </div>
</template>
