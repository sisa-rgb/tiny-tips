<script setup>
import { Link } from "@inertiajs/vue3";
import Footer from "@/Components/Footer.vue";
</script>

<style scoped>
/* Optional: add subtle hover effect for sections */
.bg-white:hover {
    transform: translateY(-2px);
    transition: transform 0.3s ease;
}

/* Responsive adjustments */
@media (max-width: 576px) {
    header h1 {
        font-size: 1.5rem;
    }
}
</style>

<template>
    <section class="min-vh-100 d-flex flex-column bg-light">
        <!-- Header with small logo -->
        <header
            class="py-3 px-4 d-flex align-items-center border-bottom bg-white"
        >
            <Link :href="route('home')">
                <img
                    src="/images/project_logo.png"
                    alt="Tiny Tips Logo"
                    class="me-3"
                    style="height: 50px; width: auto"
                />
            </Link>
            <h1
                class="text-center flex-grow-1 m-0 fw-bold"
                style="font-size: 2rem"
            >
                About Us
            </h1>
        </header>

        <!-- Main content -->
        <main
            class="flex-grow-1 d-flex align-items-center justify-content-center py-5"
        >
            <div class="container" style="max-width: 900px">
                <!-- Brief Introduction -->
                <div class="mb-5 text-center">
                    <p class="lead text-secondary">
                        Tiny Tips provides simple, friendly, and research-based
                        parenting guidance to help families raise happy,
                        healthy, and confident children. Our content is designed
                        to be easy to understand and actionable, so every parent
                        can feel supported.
                    </p>
                </div>

                <!-- Mission Statement -->
                <div
                    class="mb-5 p-4 bg-white rounded shadow-sm border-start border-5 border-warning"
                >
                    <h3 class="fw-bold mb-3">Our Mission</h3>
                    <p>
                        To make parenting easier and more joyful — one helpful
                        tip at a time. We aim to empower parents with knowledge,
                        tools, and guidance that fit into busy modern lives.
                    </p>
                </div>

                <!-- Vision -->
                <div
                    class="mb-5 p-4 bg-white rounded shadow-sm border-start border-5 border-info"
                >
                    <h3 class="fw-bold mb-3">Our Vision</h3>
                    <p>
                        We envision a world where every parent has access to
                        trusted advice and practical resources to raise
                        confident, happy, and well-rounded children, nurturing
                        the next generation with care and knowledge.
                    </p>
                </div>

                <!-- Address -->
                <div class="text-center mt-5 p-3 bg-white rounded shadow-sm">
                    <h4 class="fw-bold mb-2">Contact Us</h4>
                    <p class="mb-0 text-secondary">
                        Tiny Tips Headquarters <br />
                        123 Parenting Lane, Happyville, Country 45678
                    </p>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <Footer />
    </section>
</template>
