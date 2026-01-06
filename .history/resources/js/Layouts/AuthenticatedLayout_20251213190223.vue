<script setup>
import { ref } from "vue";
import ApplicationLogo from "@/Components/ApplicationLogo.vue";
import Dropdown from "@/Components/Dropdown.vue";
import DropdownLink from "@/Components/DropdownLink.vue";
import NavLink from "@/Components/NavLink.vue";
import ResponsiveNavLink from "@/Components/ResponsiveNavLink.vue";
import { Link } from "@inertiajs/vue3";
import Footer from "@/Components/Footer.vue";

const showingNavigationDropdown = ref(false);
const mobileMenuOpen = ref(false);
</script>

<template>
    <div>
        <div class="min-h-screen bg-gray-100">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between">
                    <!-- Left: Logo + Dashboard -->
                    <div class="flex items-center space-x-4">
                        <Link :href="route('dashboard')">
                            <ApplicationLogo
                                class="block h-9 w-auto fill-current text-gray-800"
                            />
                        </Link>

                        <NavLink
                            :href="route('dashboard')"
                            :active="route().current('dashboard')"
                            class="hidden sm:flex"
                        >
                            Dashboard
                        </NavLink>
                    </div>

                    <!-- Center: Search + Create Post -->
                    <div class="flex items-center space-x-4">
                        <Link
                            :href="route('posts.index')"
                            class="px-3 py-1 bg-indigo-600 text-white rounded-md hover:bg-indigo-700"
                        >
                            All Posts
                        </Link>

                        <Link
                            :href="route('posts.create')"
                            class="px-3 py-1 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700"
                        >
                            Create Post
                        </Link>
                    </div>

                    <!-- Right: Profile Dropdown -->
                    <!-- Right: Profile Dropdown with Avatar -->
                    <div class="hidden sm:flex sm:items-center">
                        <Dropdown align="right" width="48">
                            <template #trigger>
                                <button
                                    type="button"
                                    class="inline-flex items-center space-x-2 rounded-md border border-transparent bg-white px-3 py-2 text-sm font-medium text-gray-500 hover:text-gray-700 focus:outline-none"
                                >
                                    <!-- Avatar -->
                                    <img
                                        :src="
                                            $page.props.auth.user.avatar ||
                                            '/images/avatar.png'
                                        "
                                        alt="Avatar"
                                        class="h-8 w-8 rounded-full border"
                                    />
                                    <!-- Name -->
                                    <span>{{
                                        $page.props.auth.user?.name || "Guest"
                                    }}</span>
                                    <!-- Dropdown Arrow -->
                                    <svg
                                        class="h-4 w-4"
                                        xmlns="http://www.w3.org/2000/svg"
                                        fill="currentColor"
                                        viewBox="0 0 20 20"
                                    >
                                        <path
                                            fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>
                                </button>
                            </template>
                            <template #content>
                                <DropdownLink :href="route('profile.edit')"
                                    >Profile</DropdownLink
                                >
                                <DropdownLink
                                    :href="route('logout')"
                                    method="post"
                                    as="button"
                                    >Log Out</DropdownLink
                                >
                            </template>
                        </Dropdown>
                    </div>
                </div>
            </div>

            <!-- Page Heading -->
            <header class="bg-white shadow" v-if="$slots.header">
                <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                    <slot name="header" />
                </div>
            </header>

            <!-- Page Content -->
            <main>
                <slot />
            </main>
        </div>
        <!-- Footer -->
        <Footer />
    </div>
</template>
