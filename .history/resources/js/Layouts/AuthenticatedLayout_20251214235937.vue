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
            <div class="bg-white border-b">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="flex h-16 items-center justify-between">
                        <!-- Left -->
                        <div class="flex items-center space-x-4">
                            <Link :href="route('dashboard')">
                                <ApplicationLogo
                                    class="h-9 w-auto text-gray-800"
                                />
                            </Link>

                            <NavLink
                                :href="route('dashboard')"
                                :active="route().current('dashboard')"
                                class="hidden sm:inline-flex"
                            >
                                Dashboard
                            </NavLink>
                        </div>

                        <!-- Center (Desktop only) -->
                        <div class="hidden sm:flex items-center space-x-3">
                            <Link
                                :href="route('posts.index')"
                                class="px-3 py-1 rounded-md bg-indigo-600 text-white text-sm hover:bg-indigo-700"
                            >
                                All Posts
                            </Link>

                            <Link
                                :href="route('posts.create')"
                                class="px-3 py-1 rounded-md bg-indigo-600 text-white text-sm hover:bg-indigo-700"
                            >
                                Create Post
                            </Link>
                        </div>

                        <!-- Right (Desktop) -->
                        <div class="hidden sm:flex items-center">
                            <Dropdown align="right" width="48">
                                <template #trigger>
                                    <button class="flex items-center space-x-2">
                                        <img
                                            :src="
                                                $page.props.auth.user.avatar ||
                                                '/images/avatar.png'
                                            "
                                            class="h-8 w-8 rounded-full border"
                                        />
                                        <span class="text-sm text-gray-600">
                                            {{ $page.props.auth.user.name }}
                                        </span>
                                    </button>
                                </template>

                                <template #content>
                                    <DropdownLink :href="route('profile.edit')">
                                        Profile
                                    </DropdownLink>
                                    <DropdownLink
                                        :href="route('logout')"
                                        method="post"
                                        as="button"
                                    >
                                        Log Out
                                    </DropdownLink>
                                </template>
                            </Dropdown>
                        </div>

                        <!-- Mobile Menu Button -->
                        <button
                            class="sm:hidden inline-flex items-center justify-center rounded-md p-2 text-gray-600 hover:bg-gray-100"
                            @click="mobileMenuOpen = !mobileMenuOpen"
                        >
                            <svg
                                class="h-6 w-6"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16"
                                />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Mobile Menu -->
                <div v-if="mobileMenuOpen" class="sm:hidden border-t bg-white">
                    <div class="space-y-1 px-4 py-3">
                        <NavLink :href="route('dashboard')">Dashboard</NavLink>
                        <NavLink :href="route('posts.index')"
                            >All Posts</NavLink
                        >
                        <NavLink :href="route('posts.create')"
                            >Create Post</NavLink
                        >

                        <Link
                            :href="route('about')"
                            class="px-3 py-1 text-gray-700 hover:text-gray-900"
                        >
                            About Us
                        </Link>

                        <NavLink :href="route('profile.edit')">Profile</NavLink>
                        <NavLink
                            :href="route('logout')"
                            method="post"
                            as="button"
                        >
                            Log Out
                        </NavLink>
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
