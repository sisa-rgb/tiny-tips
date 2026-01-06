<script setup>
import { Link } from "@inertiajs/vue3";
import Footer from "@/Components/Footer.vue";
</script>

<template>
    <section class="py-5 bg-light min-vh-100 d-flex flex-column">
        <!-- Top Logo -->
        <div class="container mb-4 d-flex align-items-center">
            <Link :href="route('home')">
                <img
                    src="/images/project_logo.png"
                    alt="Tiny Tips Logo"
                    class="me-3"
                    style="height: 50px; width: auto"
                />
            </Link>
            <h1 class="text-center flex-grow-1 m-0 fw-bold">About Us</h1>
        </div>

        <!-- Main Content -->
        <div class="container flex-grow-1">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-10">
                    <!-- Brief Introduction -->
                    <div class="text-center mb-5">
                        <p class="lead text-secondary">
                            Tiny Tips provides simple, friendly, and
                            research-based parenting guidance to help families
                            raise happy, healthy, and confident children. Our
                            content is practical, easy to understand, and
                            actionable for every parent.
                        </p>
                    </div>

                    <!-- Mission -->
                    <div
                        class="mb-5 p-4 bg-white rounded shadow-sm border-start border-5 border-warning"
                    >
                        <h3 class="fw-bold mb-3">Our Mission</h3>
                        <p>
                            To make parenting easier and more joyful — one
                            helpful tip at a time. We empower parents with the
                            knowledge and tools they need to thrive.
                        </p>
                    </div>

                    <!-- Vision -->
                    <div
                        class="mb-5 p-4 bg-white rounded shadow-sm border-start border-5 border-info"
                    >
                        <h3 class="fw-bold mb-3">Our Vision</h3>
                        <p>
                            We envision a world where every parent has access to
                            trusted guidance, nurturing confident, happy, and
                            well-rounded children.
                        </p>
                    </div>

                    <!-- Address -->
                    <div class="text-center p-4 bg-white rounded shadow-sm">
                        <h4 class="fw-bold mb-2">Contact Us</h4>
                        <p class="mb-0 text-secondary">
                            Tiny Tips Headquarters<br />
                            123 Parenting Lane, Happyville, Country 45678
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <Footer />
    </section>
</template>

<style scoped>
/* Optional subtle hover for sections */
.bg-white:hover {
    transform: translateY(-2px);
    transition: transform 0.3s ease;
}

/* Responsive adjustments */
@media (max-width: 576px) {
    h1 {
        font-size: 1.5rem;
    }
}
</style>
