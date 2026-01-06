<script setup>
import { Link } from "@inertiajs/vue3";
import ApplicationLogo from "@/Components/ApplicationLogo.vue";
import Footer from "@/Components/Footer.vue";
</script>

<template>
    <div class="min-h-screen flex flex-col bg-gray-100">
        <!-- NAVBAR -->
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between">
                    <!-- Left: Logo -->
                    <Link href="/" class="flex items-center space-x-2">
                        <ApplicationLogo class="h-8 w-8 text-brown-600" />
                        <span class="font-semibold text-gray-800">
                            Tiny Tips
                        </span>
                    </Link>

                    <!-- Right: Links -->
                    <nav class="flex items-center space-x-6">
                        <Link
                            href="/"
                            class="text-gray-600 hover:text-indigo-600"
                        >
                            Home
                        </Link>

                        <Link
                            href="/about"
                            class="text-gray-600 hover:text-indigo-600"
                        >
                            About Us
                        </Link>

                        <Link
                            href="/posts"
                            class="text-gray-600 hover:text-indigo-600"
                        >
                            Blog
                        </Link>

                        <Link href="/login" class="text-indigo-600 font-medium">
                            Login
                        </Link>
                    </nav>
                </div>
            </div>
        </header>

        <!-- PAGE CONTENT -->
        <main class="flex-grow">
            <slot />
        </main>

        <!-- FOOTER -->
        <Footer />
    </div>
</template>
