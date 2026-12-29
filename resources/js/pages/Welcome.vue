<script setup>
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Welcome" />

    <main class="min-h-screen bg-slate-950 flex items-center justify-center px-6">
        <div class="max-w-3xl text-center">
            <div class="mb-6 inline-flex rounded-full bg-blue-500/10 px-5 py-2 text-sm font-semibold text-blue-400">
                PAYONDELIVERY
            </div>

            <h1 class="text-4xl font-bold tracking-tight text-white sm:text-6xl">
                Shop with confidence.
                <span class="text-blue-500">Pay on delivery.</span>
            </h1>

            <p class="mt-6 text-lg leading-8 text-slate-400">
                A smarter way to shop, sell and deliver.
                Your trusted marketplace for convenient online shopping.
            </p>

            <div class="mt-10 flex justify-center gap-4">
                <button class="rounded-lg bg-blue-600 px-6 py-3 font-semibold text-white hover:bg-blue-700">
                    Start Shopping
                </button>

                <button class="rounded-lg border border-slate-600 px-6 py-3 font-semibold text-white hover:bg-slate-800">
                    Become a Seller
                </button>
            </div>
        </div>
    </main>
</template>