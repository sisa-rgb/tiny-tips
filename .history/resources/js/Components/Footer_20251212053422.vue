<template>
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
    />
    <footer class="bg-white text-gray-700 border-t">
        <!-- Top Section -->
        <div class="max-w-7xl mx-auto px-6 py-10">
            <div
                class="flex flex-col md:flex-row justify-between items-center md:items-start gap-8"
            >
                <!-- Contact Info -->
                <div class="text-center md:text-left">
                    <h2 class="text-xl font-semibold mb-2">Contact Us</h2>
                    <p class="text-gray-600">Email: support@example.com</p>
                    <p class="text-gray-600">Phone: +1 (555) 123-4567</p>
                    <p class="text-gray-600">Location: Nairobi, Kenya</p>
                </div>

                <!-- Social Icons -->
                <div class="text-center md:text-right">
                    <h2 class="text-xl font-semibold mb-2">Follow Us</h2>

                    <div
                        class="flex justify-center md:justify-end gap-6 text-2xl"
                    >
                        <!-- Facebook -->
                        <a
                            href="#"
                            class="text-gray-600 hover:text-blue-600 transition"
                        >
                            <i class="fab fa-facebook"></i>
                        </a>

                        <!-- Twitter/X -->
                        <a
                            href="#"
                            class="text-gray-600 hover:text-black transition"
                        >
                            <i class="fab fa-x-twitter"></i>
                        </a>

                        <!-- Instagram -->
                        <a
                            href="#"
                            class="text-gray-600 hover:text-pink-600 transition"
                        >
                            <i class="fab fa-instagram"></i>
                        </a>

                        <!-- LinkedIn -->
                        <a
                            href="#"
                            class="text-gray-600 hover:text-blue-700 transition"
                        >
                            <i class="fab fa-linkedin"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Section -->
        <div class="border-t">
            <div
                class="max-w-7xl mx-auto text-center py-4 text-gray-600 text-sm"
            >
                © {{ new Date().getFullYear() }} Your Company Name. All Rights
                Reserved.
            </div>
        </div>
    </footer>
</template>
