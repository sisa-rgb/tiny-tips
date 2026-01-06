<script setup>
import { Head, Link } from "@inertiajs/vue3";
import Footer from "@/Components/Footer.vue";

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
    laravelVersion: {
        type: String,
        required: true,
    },
    phpVersion: {
        type: String,
        required: true,
    },
});

function handleImageError() {
    document.getElementById("screenshot-container")?.classList.add("!hidden");
    document.getElementById("docs-card")?.classList.add("!row-span-1");
    document.getElementById("docs-card-content")?.classList.add("!flex-row");
    document.getElementById("background")?.classList.add("!hidden");
}
</script>

<style scoped>
/* Fade from left */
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

/* Fade from right */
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

/* Button hover animation */
.btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 18px rgba(0, 0, 0, 0.15);
}
</style>

<template>
    <Head title="Welcome" />

    <!-- Bootstrap CDN -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
    />

    <!-- HERO SECTION-->
    <section class="bg-blue-400 text-white text-center py-5">
        <div class="container">
            <h1 class="display-4 fw-bold">Welcome to Tiny Tips</h1>
            <p class="lead mt-3">
                “A simple yet friendly guide for parents to raise happy,
                healthy, and confident kids.”
            </p>

            <div class="mt-4">
                <Link
                    v-if="canLogin"
                    :href="route('login')"
                    class="btn btn-primary btn-md me-2"
                >
                    Login
                </Link>

                <Link
                    v-if="canRegister"
                    :href="route('register')"
                    class="btn btn-outline-light btn-md"
                >
                    Create Account
                </Link>
            </div>
        </div>
    </section>

    <!-- ABOUT US SECTION -->
    <section class="py-5 bg-light">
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

                <!-- TEXT RIGHT IN A CARD -->
                <div class="col-md-6 animate-fade-in-right d-flex">
                    <div
                        class="p-4 rounded shadow border bg-white w-100"
                        style="height: 100%; max-height: 370px"
                    >
                        <h2 class="fw-bold mb-3 text-center">About Us</h2>

                        <p class="mb-3">
                            Tiny Tips provides simple, friendly, and
                            research-based parenting guidance to help families
                            raise happy, healthy, and confident children.
                        </p>

                        <!-- Mission Highlight -->
                        <div
                            class="p-3 rounded mt-3"
                            style="
                                background-color: #fdf3c4;
                                border-left: 4px solid #f7c948;
                            "
                        >
                            <strong>Our mission:</strong>
                            <br />
                            To make parenting easier and more joyful — one
                            helpful tip at a time.
                        </div>

                        <div class="text-center mt-4">
                            <a
                                href="#"
                                class="btn btn-primary px-4 py-2"
                                style="transition: 0.3s"
                            >
                                Learn More
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES / NAV-->
    <section class="py-5">
        <div class="container text-center">
            <h2 class="fw-bold mb-4">Explore the Platform</h2>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="p-4 border rounded shadow-sm">
                        <h4 class="fw-bold">Blog Posts</h4>
                        <p>Read the latest posts from our community.</p>
                        <Link
                            :href="route('posts.index')"
                            class="btn btn-outline-primary"
                        >
                            Browse Posts
                        </Link>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-4 border rounded shadow-sm">
                        <h4 class="fw-bold">Search</h4>
                        <p>Find posts by title, category, or keyword.</p>
                        <Link
                            :href="route('search')"
                            class="btn btn-outline-primary"
                        >
                            Search Posts
                        </Link>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-4 border rounded shadow-sm">
                        <h4 class="fw-bold">Your Dashboard</h4>
                        <p>Manage your posts, profile, and settings.</p>
                        <Link
                            v-if="$page.props.auth?.user"
                            :href="route('dashboard')"
                            class="btn btn-outline-primary"
                        >
                            Go to Dashboard
                        </Link>

                        <span v-else class="text-muted">
                            Login to access dashboard
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER-->

    <footer class="py-3" style="background-color: #ffe066">
        <div class="container">
            <!-- Top Section: Contact + Social Media -->
            <div class="row text-center text-md-start mb-3">
                <!-- Contact Info -->
                <div class="col-md-6 mb-2 mb-md-0">
                    <h6 class="fw-bold">Contact Us</h6>
                    <p class="mb-1">
                        Email:
                        <a
                            href="mailto:info@parentingtips.com"
                            class="text-dark"
                            >info@parentingtips.com</a
                        >
                    </p>
                    <p class="mb-0">
                        Phone:
                        <a href="tel:+1234567890" class="text-dark"
                            >+1 234 567 890</a
                        >
                    </p>
                </div>

                <!-- Social Media -->
                <div class="col-md-6">
                    <h6 class="fw-bold">Follow Us</h6>
                    <a href="#" class="text-dark me-3">Facebook</a>
                    <a href="#" class="text-dark me-3">Twitter</a>
                    <a href="#" class="text-dark">Instagram</a>
                </div>
            </div>

            <!-- Horizontal Rule -->
            <hr class="border-dark" />

            <!-- Bottom Section: Copyright -->
            <div class="text-center">
                <small class="text-dark"
                    >&copy; {{ new Date().getFullYear() }} Parenting Tips Blog.
                    All rights reserved.</small
                >
            </div>
        </div>
    </footer>
</template>
