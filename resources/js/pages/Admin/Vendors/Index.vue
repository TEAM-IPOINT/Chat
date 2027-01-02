
<script setup>
import { Head, router } from '@inertiajs/vue3';
import { reactive } from 'vue';
import AdminLayout from '@/layouts/AdminLayout.vue';

defineOptions({
    layout: AdminLayout,
});

const props = defineProps({
    vendors: {
        type: Object,
        required: true,
    },
    statistics: {
        type: Object,
        required: true,
    },
    filters: {
        type: Object,
        required: true,
    },
});

const form = reactive({
    search: props.filters.search || '',
    status: props.filters.status || '',
});

const applyFilters = () => {
    router.get('/admin/vendors', form, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
};

const clearFilters = () => {
    form.search = '';
    form.status = '';
    applyFilters();
};

const formatStatus = (status) => {
    return (status || 'unknown')
        .replaceAll('_', ' ')
        .replace(/\b\w/g, letter => letter.toUpperCase());
};

const statusClass = (status) => {
    const styles = {
        pending: 'bg-amber-100 text-amber-700',
        approved: 'bg-emerald-100 text-emerald-700',
        rejected: 'bg-red-100 text-red-700',
        suspended: 'bg-slate-200 text-slate-700',
    };

    return styles[status] || 'bg-slate-100 text-slate-700';
};

const viewVendor = (vendor) => {
    router.visit(`/admin/vendors/${vendor.id}`);
};
</script>

<template>
    <Head title="Vendor Management | PAYONDELIVERY" />

    <div class="space-y-6">

        <!-- Page heading -->
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-blue-600">
                    Administration / Vendors
                </p>

                <h1 class="mt-2 text-2xl font-black text-slate-900 sm:text-3xl">
                    Vendor Management
                </h1>

                <p class="mt-2 text-sm text-slate-500">
                    Manage vendor applications, verification and account status.
                </p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white px-5 py-3 shadow-sm">
                <p class="text-xs text-slate-500">Total records</p>
                <p class="mt-1 text-2xl font-black text-slate-900">
                    {{ vendors.total }}
                </p>
            </div>
        </div>

        <!-- Statistics -->
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Total Vendors</p>
                <h2 class="mt-3 text-3xl font-black text-slate-900">
                    {{ statistics.total }}
                </h2>
            </div>

            <div class="rounded-xl border border-amber-100 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Pending</p>
                <h2 class="mt-3 text-3xl font-black text-amber-600">
                    {{ statistics.pending }}
                </h2>
            </div>

            <div class="rounded-xl border border-emerald-100 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Approved</p>
                <h2 class="mt-3 text-3xl font-black text-emerald-600">
                    {{ statistics.approved }}
                </h2>
            </div>

            <div class="rounded-xl border border-red-100 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Rejected</p>
                <h2 class="mt-3 text-3xl font-black text-red-600">
                    {{ statistics.rejected }}
                </h2>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Suspended</p>
                <h2 class="mt-3 text-3xl font-black text-slate-700">
                    {{ statistics.suspended }}
                </h2>
            </div>
        </div>

        <!-- Search and filters -->
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="font-bold text-slate-800">
                Search and Filter Vendors
            </h2>

            <form
                @submit.prevent="applyFilters"
                class="mt-4 grid gap-3 md:grid-cols-3"
            >
                <input
                    v-model="form.search"
                    type="search"
                    placeholder="Search vendor, business or email..."
                    class="rounded-lg border border-slate-200 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 md:col-span-2"
                />

                <select
                    v-model="form.status"
                    class="rounded-lg border border-slate-200 px-4 py-3 text-sm outline-none focus:border-blue-500"
                >
                    <option value="">All Verification Statuses</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                    <option value="suspended">Suspended</option>
                </select>

                <div class="flex gap-2 md:col-span-3">
                    <button
                        type="submit"
                        class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700"
                    >
                        Search
                    </button>

                    <button
                        type="button"
                        @click="clearFilters"
                        class="rounded-lg border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50"
                    >
                        Clear
                    </button>
                </div>
            </form>
        </div>

        <!-- Vendors table -->
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="font-bold text-slate-800">Registered Vendors</h2>
                <p class="mt-1 text-xs text-slate-500">
                    Showing {{ vendors.data.length }} of {{ vendors.total }} vendors
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[950px] text-left text-sm">

                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-4">Business</th>
                            <th class="px-5 py-4">Vendor</th>
                            <th class="px-5 py-4">Contact</th>
                            <th class="px-5 py-4">Location</th>
                            <th class="px-5 py-4">Stores</th>
                            <th class="px-5 py-4">Documents</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        <tr
                            v-for="vendor in vendors.data"
                            :key="vendor.id"
                            class="hover:bg-slate-50"
                        >
                            <td class="px-5 py-4">
                                <p class="font-bold text-slate-800">
                                    {{ vendor.business_name }}
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    {{ vendor.business_type || 'Business type not specified' }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-700">
                                    {{ vendor.user?.name || 'Unknown user' }}
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    {{ vendor.user?.email || 'No email' }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ vendor.business_phone || 'Not provided' }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ [vendor.city, vendor.state].filter(Boolean).join(', ') || 'Not provided' }}
                            </td>

                            <td class="px-5 py-4 font-semibold">
                                {{ vendor.stores?.length || 0 }}
                            </td>

                            <td class="px-5 py-4 font-semibold">
                                {{ vendor.documents_count || 0 }}
                            </td>

                            <td class="px-5 py-4">
                                <span
                                    class="rounded-full px-3 py-1 text-xs font-semibold"
                                    :class="statusClass(vendor.verification_status)"
                                >
                                    {{ formatStatus(vendor.verification_status) }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <button
                                    type="button"
                                    @click="viewVendor(vendor)"
                                    class="rounded-lg border border-blue-200 px-3 py-2 text-xs font-semibold text-blue-700 hover:bg-blue-50"
                                >
                                    View
                                </button>
                            </td>
                        </tr>

                        <tr v-if="vendors.data.length === 0">
                            <td colspan="8" class="px-5 py-16 text-center">
                                <p class="font-semibold text-slate-700">
                                    No vendors found
                                </p>
                                <p class="mt-2 text-sm text-slate-400">
                                    Vendor applications will appear here when submitted.
                                </p>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 px-5 py-4">
                <p class="text-xs text-slate-500">
                    Page {{ vendors.current_page }} of {{ vendors.last_page }}
                </p>

                <div class="flex flex-wrap gap-2">
                    <template v-for="(link, index) in vendors.links" :key="index">
                        <button
                            v-if="link.url"
                            type="button"
                            @click="router.visit(link.url, {
                                preserveState: true,
                                preserveScroll: true,
                            })"
                            :disabled="link.active"
                            class="rounded-lg border px-3 py-2 text-xs font-semibold"
                            :class="link.active
                                ? 'border-blue-600 bg-blue-600 text-white'
                                : 'border-slate-200 text-slate-600 hover:bg-slate-50'"
                            v-html="link.label"
                        />
                    </template>
                </div>
            </div>

        </div>
    </div>
</template>
