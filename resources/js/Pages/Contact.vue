<script setup></script>

<template>
    <div class="max-w-3xl mx-auto py-12 px-4">
        <h1 class="text-3xl font-bold mb-6">Contact Us</h1>

        <p class="text-gray-700 mb-6">
            If you have any questions, feel free to contact us using the form
            below.
        </p>

        <div class="bg-white p-6 rounded shadow">
            <form>
                <div class="mb-4">
                    <label class="block font-medium mb-1">Name</label>
                    <input
                        type="text"
                        class="w-full border rounded px-3 py-2"
                    />
                </div>

                <div class="mb-4">
                    <label class="block font-medium mb-1">Email</label>
                    <input
                        type="email"
                        class="w-full border rounded px-3 py-2"
                    />
                </div>

                <div class="mb-4">
                    <label class="block font-medium mb-1">Message</label>
                    <textarea
                        class="w-full border rounded px-3 py-2"
                        rows="4"
                    ></textarea>
                </div>

                <button
                    type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
                >
                    Send Message
                </button>
            </form>
        </div>
    </div>
</template>
