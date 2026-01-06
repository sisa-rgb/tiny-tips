<template>
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
    />
    <footer class="bg-gray-200 text-gray-800">
        <!-- Top Section -->
        <div
            class="max-w-5xl mx-auto px-4 py-8 flex flex-col md:flex-row justify-between items-center gap-6"
        >
            <!-- Contact Info -->
            <div class="text-center md:text-left">
                <h6 class="font-semibold mb-2">Contact Us</h6>
                <p class="text-sm">
                    Email:
                    <a
                        href="mailto:info@example.com"
                        class="text-blue-600 hover:underline"
                        >info@example.com</a
                    >
                </p>
                <p class="text-sm">
                    Phone:
                    <a
                        href="tel:+1234567890"
                        class="text-blue-600 hover:underline"
                        >+1 234 567 890</a
                    >
                </p>
            </div>

            <!-- Social Media -->
            <div class="flex flex-col items-center">
                <p class="mb-2 font-medium">Follow Us</p>
                <div class="flex gap-4">
                    <a
                        href="https://www.facebook.com"
                        target="_blank"
                        class="text-blue-600 hover:text-blue-800 text-2xl"
                    >
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a
                        href="https://www.twitter.com"
                        target="_blank"
                        class="text-sky-400 hover:text-sky-600 text-2xl"
                    >
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a
                        href="https://www.instagram.com"
                        target="_blank"
                        class="text-pink-500 hover:text-pink-700 text-2xl"
                    >
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a
                        href="https://www.linkedin.com"
                        target="_blank"
                        class="text-blue-700 hover:text-blue-900 text-2xl"
                    >
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Horizontal Rule -->
        <hr class="border-purple-400 mx-4 md:mx-0" />

        <!-- Bottom Section -->
        <div class="text-center py-4 text-sm">
            &copy; {{ new Date().getFullYear() }} Your Company. All rights
            reserved.
        </div>
    </footer>
</template>

<script setup></script>
