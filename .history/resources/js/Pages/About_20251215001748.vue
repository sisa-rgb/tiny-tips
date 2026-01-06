<script setup>
import Footer from "@/Components/Footer.vue";
</script>

<style scoped>
@keyframes fadeInLeft {
    from {
        opacity: 0;
        transform: translateX(-40px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes fadeInRight {
    from {
        opacity: 0;
        transform: translateX(40px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.animate-fade-in-left {
    animation: fadeInLeft 1s ease forwards;
}

.animate-fade-in-right {
    animation: fadeInRight 1s ease forwards;
}
</style>

<template>
    <div class="min-h-screen flex flex-col bg-gray-100">
        <!-- Page Header -->
        <header class="bg-white shadow">
            <div
                class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 text-center"
            >
                <h1 class="text-3xl font-bold text-gray-900">About Us</h1>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-grow">
            <section class="py-12">
                <div
                    class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center gap-8"
                >
                    <!-- Image Left -->
                    <div class="md:w-5/12 animate-fade-in-left">
                        <img
                            src="/images/project_logo.png"
                            alt="About Tiny Tips"
                            class="w-full h-full object-cover rounded shadow-lg"
                            style="max-height: 370px"
                        />
                    </div>

                    <!-- Text Right -->
                    <div
                        class="md:w-7/12 animate-fade-in-right bg-white p-6 rounded shadow border h-full flex flex-col justify-between"
                    >
                        <div>
                            <p class="mb-4 text-gray-700">
                                Tiny Tips provides simple, friendly, and
                                research-based parenting guidance to help
                                families raise happy, healthy, and confident
                                children.
                            </p>

                            <div
                                class="p-4 rounded mt-3 bg-yellow-50 border-l-4 border-yellow-400"
                            >
                                <strong>Our mission:</strong>
                                <p class="mt-1">
                                    To make parenting easier and more joyful —
                                    one helpful tip at a time.
                                </p>
                            </div>
                        </div>

                        <div class="mt-6 text-center">
                            <a
                                href="#"
                                class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition"
                            >
                                Learn More
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <Footer />
    </div>
</template>
