<script setup>
import { Head, router } from '@inertiajs/vue3';

const logout = () => {
    router.post('/logout');
};
</script>

<template>
    <Head title="Dashboard | PAYONDELIVERY" />

    <main class="min-h-screen bg-slate-100">

        <header class="flex items-center justify-between bg-[#071a38] px-6 py-5 text-white shadow-lg">
            <h1 class="text-xl font-black">
                PAYON<span class="text-blue-400">DELIVERY</span>
            </h1>

            <button
                @click="logout"
                class="rounded-lg bg-red-500 px-5 py-2 text-sm font-semibold hover:bg-red-600"
            >
                Sign Out
            </button>
        </header>

        <section class="mx-auto max-w-7xl px-6 py-12">

            <p class="text-sm font-semibold uppercase tracking-widest text-blue-600">
                Administration
            </p>

            <h2 class="mt-3 text-3xl font-bold text-slate-900">
                Welcome to PAYONDELIVERY
            </h2>

            <p class="mt-3 text-slate-500">
                Your administrator account is successfully authenticated.
            </p>

            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">

                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <p class="text-sm text-slate-500">Platform</p>
                    <h3 class="mt-3 text-xl font-bold text-blue-700">PAYONDELIVERY</h3>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <p class="text-sm text-slate-500">Account Type</p>
                    <h3 class="mt-3 text-xl font-bold text-slate-900">Super Admin</h3>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <p class="text-sm text-slate-500">Authentication</p>
                    <h3 class="mt-3 text-xl font-bold text-emerald-600">Successful</h3>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <p class="text-sm text-slate-500">System Status</p>
                    <h3 class="mt-3 text-xl font-bold text-emerald-600">Active</h3>
                </div>

            </div>

            <div class="mt-8 rounded-2xl border border-blue-100 bg-blue-50 p-6">
                <h3 class="font-bold text-blue-900">Next Development Phase</h3>
                <p class="mt-2 text-sm leading-6 text-blue-800">
                    The full Super Administrator dashboard, analytics,
                    user management, vendor management, orders,
                    deliveries and financial management will be implemented next.
                </p>
            </div>

        </section>

    </main>
</template>