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
    <div class="px-6 min-h-screen flex flex-col bg-gray-100">
        <!-- Page Header -->
        <header class="bg-white shadow">
            <div
                class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 text-center"
            >
                <h1 class="text-3xl font-bold text-gray-900">About Us</h1>
            </div>
        </header>

        <!-- Main Content -->
        <section class="py-5 mt-6 mb-15 bg-light">
            <div class="container d-flex justify-content-center">
                <div
                    class="row align-items-stretch justify-content-center g-5"
                    style="max-width: 1100px"
                >
                    <!-- IMAGE LEFT -->
                    <div class="col-md-5 animate-fade-in-left d-flex">
                        <img
                            src="/images/project_logo.png"
                            alt="About Tiny Tips"
                            class="img-fluid rounded shadow w-100"
                            style="
                                object-fit: cover;
                                height: 100%;
                                max-height: 370px;
                            "
                        />
                    </div>

                    <!-- RIGHT CARD WITH ELABORATED CONTENT -->
                    <div class="col-md-6 animate-fade-in-right d-flex">
                        <div
                            class="md:w-100 bg-white p-6 rounded shadow border h-full flex flex-col justify-between w-100"
                            style="max-height: 370px"
                        >
                            <!-- Introduction -->
                            <p class="mb-4 text-gray-700">
                                At Tiny Tips, we believe parenting should be
                                empowering, joyful, and accessible to all. We
                                provide evidence-based guidance, practical
                                advice, and friendly insights designed to
                                support families in nurturing happy, healthy,
                                and well-rounded children.
                            </p>

                            <!-- Mission -->
                            <div
                                class="p-4 rounded mt-3 bg-yellow-50 border-l-4 border-yellow-400"
                            >
                                <strong>Our Mission:</strong>
                                <p class="mt-1">
                                    To simplify the parenting journey by
                                    offering clear, research-backed tips and
                                    strategies, helping parents navigate daily
                                    challenges with confidence and care.
                                </p>
                            </div>

                            <!-- Vision -->
                            <div
                                class="p-4 rounded mt-3 bg-blue-50 border-l-4 border-blue-400"
                            >
                                <strong>Our Vision:</strong>
                                <p class="mt-1">
                                    To create a world where every parent feels
                                    supported and empowered, fostering children
                                    who are confident, curious, and emotionally
                                    healthy.
                                </p>
                            </div>

                            <!-- Address -->
                            <div
                                class="p-4 rounded mt-3 bg-gray-50 border-l-4 border-gray-300"
                            >
                                <strong>Contact / Address:</strong>
                                <p class="mt-1">
                                    Tiny Tips HQ<br />
                                    123 Family Lane, Happy Town, HT 45678<br />
                                    Email: info@tinytips.com
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <div>
        <!-- Footer -->
        <Footer />
    </div>
</template>
