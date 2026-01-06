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
</script>

<template>
    <div>
        <div class="min-h-screen bg-gray-100">
            <nav class="border-b border-gray-100 bg-white">
                <!-- Primary Navigation Menu -->
                <nav class="border-b border-gray-100 bg-white">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="flex h-16 justify-between items-center">
      <!-- Left: Logo + Dashboard -->
      <div class="flex items-center gap-6">
        <Link :href="route('dashboard')">
          <ApplicationLogo class="h-9 w-auto fill-current text-gray-800" />
        </Link>

        <NavLink :href="route('dashboard')" :active="route().current('dashboard')">
          Dashboard
        </NavLink>

        <Link
          :href="route('posts.create')"
          class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md text-sm font-medium"
        >
          Create Post
        </Link>
      </div>

      <!-- Center: Search Bar -->
      <div class="flex-1 max-w-lg mx-4">
        <input
          type="text"
          placeholder="Search posts..."
          class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-100 dark:text-gray-900 focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2 text-sm"
        />
      </div>

      <!-- Right: Avatar + Profile Dropdown -->
      <div class="flex items-center gap-4">
        <img
          :src="$page.props.auth.user.avatar_url || '/images/avatar.png'"
          alt="Avatar"
          class="h-9 w-9 rounded-full border object-cover"
        />

        <Dropdown align="right" width="48">
          <template #trigger>
            <button
              class="inline-flex items-center rounded-md border border-transparent bg-white px-3 py-2 text-sm font-medium text-gray-500 hover:text-gray-700 focus:outline-none"
            >
              {{ $page.props.auth.user.name }}
              <svg class="ml-2 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
              </svg>
            </button>
          </template>

          <template #content>
            <DropdownLink :href="route('profile.edit')">Profile</DropdownLink>
            <DropdownLink :href="route('logout')" method="post" as="button">Log Out</DropdownLink>
          </template>
        </Dropdown>

        <!-- Mobile Hamburger -->
        <div class="sm:hidden">
          <button
            @click="showingNavigationDropdown = !showingNavigationDropdown"
            class="inline-flex items-center justify-center rounded-md p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-500 focus:outline-none"
          >
            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
              <path :class="{ hidden: showingNavigationDropdown, 'inline-flex': !showingNavigationDropdown }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
              <path :class="{ hidden: !showingNavigationDropdown, 'inline-flex': showingNavigationDropdown }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Responsive Menu -->
  <div :class="{ block: showingNavigationDropdown, hidden: !showingNavigationDropdown }" class="sm:hidden px-4 pt-2 pb-3 space-y-1">
    <ResponsiveNavLink :href="route('dashboard')" :active="route().current('dashboard')">Dashboard</ResponsiveNavLink>
    <ResponsiveNavLink :href="route('posts.create')">Create Post</ResponsiveNavLink>
    <ResponsiveNavLink :href="route('profile.edit')">Profile</ResponsiveNavLink>
    <ResponsiveNavLink :href="route('logout')" method="post" as="button">Log Out</ResponsiveNavLink>
  </div>
</nav>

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

            <!-- Footer -->
            <Footer />
            
        </div>
    </div>
</template>
