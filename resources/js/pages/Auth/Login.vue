<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const showPassword = ref(false);

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Sign In | PAYONDELIVERY" />

    <main class="flex min-h-screen bg-[#f5f7fb]">

        <!-- Branding Panel -->
        <section class="relative hidden w-[52%] flex-col justify-between overflow-hidden bg-[#071a38] px-16 py-12 text-white lg:flex xl:px-24">

            <div class="absolute inset-0 bg-gradient-to-br from-blue-900 via-[#071a38] to-slate-950"></div>

            <div class="absolute -right-40 top-1/4 h-[520px] w-[520px] rounded-full border border-blue-400/10"></div>
            <div class="absolute -right-20 top-1/3 h-[380px] w-[380px] rounded-full border border-blue-400/10"></div>

            <div class="relative z-10">
                <h1 class="text-3xl font-black tracking-tight">
                    PAYON<span class="text-blue-400">DELIVERY</span>
                </h1>
                <p class="mt-2 text-sm text-blue-200">Your marketplace. Your convenience.</p>
            </div>

            <div class="relative z-10 max-w-xl">

                <div class="mb-8 inline-flex rounded-full border border-blue-300/20 bg-blue-500/10 px-4 py-2 text-xs font-semibold tracking-widest text-blue-200">
                    SHOP • SELL • DELIVER
                </div>

                <h2 class="text-5xl font-extrabold leading-tight xl:text-6xl">
                    Shopping made
                    <span class="block text-blue-400">simple and secure.</span>
                </h2>

                <p class="mt-7 max-w-lg text-lg leading-8 text-slate-300">
                    Discover products, connect with trusted vendors and enjoy convenient delivery with flexible payment options.
                </p>

                <div class="mt-12 grid grid-cols-2 gap-6">

                    <div>
                        <div class="text-sm font-bold">Reliable Delivery</div>
                        <p class="mt-1 text-xs text-slate-400">Convenient doorstep delivery.</p>
                    </div>

                    <div>
                        <div class="text-sm font-bold">Secure Shopping</div>
                        <p class="mt-1 text-xs text-slate-400">Protected account access.</p>
                    </div>

                </div>
            </div>

            <div class="relative z-10 border-t border-white/10 pt-6 text-xs text-slate-400">
                © {{ new Date().getFullYear() }} PAYONDELIVERY. All rights reserved.
            </div>

        </section>

        <!-- Login Panel -->
        <section class="relative flex min-h-screen w-full items-center justify-center px-5 py-12 sm:px-10 lg:w-[48%]">

            <div class="absolute right-0 top-0 h-80 w-80 rounded-full bg-blue-100/60 blur-3xl"></div>

            <div class="relative z-10 w-full max-w-[440px]">

                <!-- Mobile Brand -->
                <div class="mb-12 lg:hidden">
                    <h1 class="text-2xl font-black text-[#071a38]">
                        PAYON<span class="text-blue-600">DELIVERY</span>
                    </h1>
                </div>

                <!-- Heading -->
                <div class="mb-9">

                    <p class="mb-4 text-xs font-bold uppercase tracking-[0.2em] text-blue-600">
                        Welcome Back
                    </p>

                    <h2 class="text-3xl font-extrabold tracking-tight text-[#10213d] sm:text-4xl">
                        Sign in to your account
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-slate-500">
                        Enter your account details to continue to PAYONDELIVERY.
                    </p>

                </div>

                <!-- Form -->
                <form @submit.prevent="submit" class="space-y-6">

                    <!-- Email -->
                    <div>

                        <label for="email" class="mb-2 block text-sm font-bold text-slate-700">
                            Email Address
                        </label>

                        <input
                            id="email"
                            v-model="form.email"
                            type="email"
                            autocomplete="username"
                            required
                            autofocus
                            placeholder="name@example.com"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-4 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                        />

                        <p v-if="form.errors.email" class="mt-2 text-xs font-medium text-red-600">
                            {{ form.errors.email }}
                        </p>

                    </div>

                    <!-- Password -->
                    <div>

                        <label for="password" class="mb-2 block text-sm font-bold text-slate-700">
                            Password
                        </label>

                        <div class="relative">

                            <input
                                id="password"
                                v-model="form.password"
                                :type="showPassword ? 'text' : 'password'"
                                autocomplete="current-password"
                                required
                                placeholder="Enter your password"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-4 pr-14 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                            />

                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 flex items-center px-4 text-sm font-semibold text-blue-600 hover:text-blue-800"
                            >
                                {{ showPassword ? 'Hide' : 'Show' }}
                            </button>

                        </div>

                        <p v-if="form.errors.password" class="mt-2 text-xs font-medium text-red-600">
                            {{ form.errors.password }}
                        </p>

                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between">

                        <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-600">
                            <input
                                v-model="form.remember"
                                type="checkbox"
                                class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                            />
                            Remember me
                        </label>

                        <span class="text-xs font-semibold text-slate-400">
                            Secure access
                        </span>

                    </div>

                    <!-- Submit -->
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="flex w-full items-center justify-center rounded-xl bg-blue-600 px-5 py-4 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:-translate-y-0.5 hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        {{ form.processing ? 'Signing you in...' : 'Sign In to Account' }}
                    </button>

                </form>

                <!-- Security Notice -->
                <div class="mt-9 rounded-xl border border-blue-100 bg-blue-50 p-4">

                    <h3 class="text-xs font-bold text-blue-900">
                        Your security matters
                    </h3>

                    <p class="mt-1 text-xs leading-5 text-blue-700">
                        Never share your password or account verification details with anyone.
                    </p>

                </div>

                <!-- Footer -->
                <div class="mt-10 text-center">
                    <p class="text-xs text-slate-400">
                        © {{ new Date().getFullYear() }} PAYONDELIVERY. All rights reserved.
                    </p>
                </div>

            </div>

        </section>

    </main>
</template>
```