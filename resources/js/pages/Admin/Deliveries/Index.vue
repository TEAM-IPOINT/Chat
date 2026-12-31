<script setup>
import { Head, router } from '@inertiajs/vue3';
import { reactive } from 'vue';
import AdminLayout from '@/layouts/AdminLayout.vue';

defineOptions({
    layout: AdminLayout,
});

const props = defineProps({
    deliveries: {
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
    tabs: {
        type: Object,
        required: true,
    },
    tabCounts: {
        type: Object,
        required: true,
    },
    activeTab: {
        type: String,
        default: 'all',
    },
});

const tabItems = Object.entries(props.tabs).map(([key, label]) => ({
    key,
    label,
    count: props.tabCounts[key] ?? 0,
}));

const searchForm = reactive({
    search: props.filters.search || '',
    status: props.filters.status || '',
    delivery_method: props.filters.delivery_method || '',
    delivery_agent_id: props.filters.delivery_agent_id || '',
    date: props.filters.date || '',
});

const selectTab = (tabKey) => {
    router.get('/admin/deliveries', {
        ...searchForm,
        tab: tabKey,
    }, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
};

const applyFilters = () => {
    router.get('/admin/deliveries', {
        ...searchForm,
        tab: props.activeTab,
    }, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
};

const clearFilters = () => {
    searchForm.search = '';
    searchForm.status = '';
    searchForm.delivery_method = '';
    searchForm.delivery_agent_id = '';
    searchForm.date = '';

    applyFilters();
};

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-NG', {
        style: 'currency',
        currency: 'NGN',
        maximumFractionDigits: 2,
    }).format(Number(amount || 0));
};

const formatDate = (date) => {
    if (!date) return '—';

    return new Date(date).toLocaleDateString('en-NG', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    });
};

const formatStatus = (status) => {
    return (status || 'unknown')
        .replaceAll('_', ' ')
        .replace(/\b\w/g, letter => letter.toUpperCase());
};

const statusClass = (status) => {
    const styles = {
        unassigned: 'bg-amber-100 text-amber-700',
        assigned: 'bg-violet-100 text-violet-700',
        accepted: 'bg-indigo-100 text-indigo-700',
        ready_for_pickup: 'bg-cyan-100 text-cyan-700',
        picked_up: 'bg-blue-100 text-blue-700',
        in_transit: 'bg-sky-100 text-sky-700',
        out_for_delivery: 'bg-sky-100 text-sky-700',
        delivered: 'bg-emerald-100 text-emerald-700',
        failed: 'bg-red-100 text-red-700',
        cancelled: 'bg-slate-100 text-slate-600',
        returned: 'bg-orange-100 text-orange-700',
    };

    return styles[status] || 'bg-slate-100 text-slate-700';
};

const viewDelivery = (delivery) => {
    alert(
        `Delivery ${delivery.delivery_number}\n` +
        `Order: ${delivery.order?.order_number || 'Not available'}\n` +
        `Recipient: ${delivery.recipient_name}`
    );
};
</script>


defineOptions({
    layout: AdminLayout,
});

const props = defineProps({
    deliveries: {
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

const searchForm = reactive({
    search: props.filters.search || '',
    status: props.filters.status || '',
    delivery_method: props.filters.delivery_method || '',
    date: props.filters.date || '',
});

const applyFilters = () => {
    router.get('/admin/deliveries', searchForm, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
};

const clearFilters = () => {
    searchForm.search = '';
    searchForm.status = '';
    searchForm.delivery_method = '';
    searchForm.date = '';
    applyFilters();
};

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-NG', {
        style: 'currency',
        currency: 'NGN',
        maximumFractionDigits: 2,
    }).format(Number(amount || 0));
};

const formatDate = (date) => {
    if (!date) return '—';

    return new Date(date).toLocaleDateString('en-NG', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    });
};

const formatStatus = (status) => {
    return (status || 'unknown')
        .replaceAll('_', ' ')
        .replace(/\b\w/g, letter => letter.toUpperCase());
};

const statusClass = (status) => {
    const styles = {
        unassigned: 'bg-amber-100 text-amber-700',
        assigned: 'bg-violet-100 text-violet-700',
        accepted: 'bg-indigo-100 text-indigo-700',
        ready_for_pickup: 'bg-cyan-100 text-cyan-700',
        picked_up: 'bg-blue-100 text-blue-700',
        in_transit: 'bg-sky-100 text-sky-700',
        out_for_delivery: 'bg-sky-100 text-sky-700',
        delivered: 'bg-emerald-100 text-emerald-700',
        failed: 'bg-red-100 text-red-700',
        cancelled: 'bg-slate-100 text-slate-600',
        returned: 'bg-orange-100 text-orange-700',
    };

    return styles[status] || 'bg-slate-100 text-slate-700';
};

const viewDelivery = (delivery) => {
    alert(
        `Delivery ${delivery.delivery_number}\n` +
        `Order: ${delivery.order?.order_number || 'Not available'}\n` +
        `Recipient: ${delivery.recipient_name}`
    );
};

<template>
    <Head title="Delivery Management | PAYONDELIVERY" />

    <main class="space-y-6">


        <section class="mx-auto max-w-7xl space-y-6">

            <!-- Page heading -->
            <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-blue-600">
                        Administration / Operations
                    </p>

                    <h2 class="mt-2 text-3xl font-black text-slate-900">
                        Delivery Management
                    </h2>

                    <p class="mt-2 text-sm text-slate-500">
                        Monitor deliveries, manage assignments and track fulfilment operations.
                    </p>
                </div>

                <div class="rounded-xl bg-white px-4 py-3 shadow-sm">
                    <p class="text-xs text-slate-500">Total records</p>
                    <p class="text-xl font-bold text-[#071a38]">
                        {{ deliveries.total }}
                    </p>
                </div>
            </div>


<!-- Deliveries horizontal navigation -->
<div class="rounded-2xl border border-slate-100 bg-white p-3 shadow-sm">
    <div class="overflow-x-auto">
        <div class="flex min-w-max items-center gap-2">

            <button
                v-for="tab in tabItems"
                :key="tab.key"
                type="button"
                @click="selectTab(tab.key)"
                class="flex items-center gap-2 rounded-xl px-4 py-3 text-sm font-semibold transition"
                :class="props.activeTab === tab.key
                    ? 'bg-[#071a38] text-white shadow-sm'
                    : 'bg-slate-50 text-slate-600 hover:bg-blue-50 hover:text-blue-700'"
            >
                <span>{{ tab.label }}</span>

                <span
                    class="rounded-full px-2 py-0.5 text-xs"
                    :class="props.activeTab === tab.key
                        ? 'bg-white/15 text-white'
                        : 'bg-slate-200 text-slate-600'"
                >
                    {{ tab.count }}
                </span>
            </button>

        </div>
    </div>
</div>

            <!-- Statistics -->
            <div class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">

                <div class="rounded-2xl bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        Total Deliveries
                    </p>
                    <h3 class="mt-3 text-3xl font-black text-[#071a38]">
                        {{ statistics.total_deliveries }}
                    </h3>
                    <p class="mt-2 text-xs text-slate-400">
                        All registered deliveries
                    </p>
                </div>

                <div class="rounded-2xl bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        Unassigned Deliveries
                    </p>
                    <h3 class="mt-3 text-3xl font-black text-amber-600">
                        {{ statistics.unassigned_deliveries }}
                    </h3>
                    <p class="mt-2 text-xs text-slate-400">
                        Awaiting agent assignment
                    </p>
                </div>

                <div class="rounded-2xl bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        Active Deliveries
                    </p>
                    <h3 class="mt-3 text-3xl font-black text-blue-600">
                        {{ statistics.active_deliveries }}
                    </h3>
                    <p class="mt-2 text-xs text-slate-400">
                        Currently being fulfilled
                    </p>
                </div>

                <div class="rounded-2xl bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        Successfully Delivered
                    </p>
                    <h3 class="mt-3 text-3xl font-black text-emerald-600">
                        {{ statistics.delivered_deliveries }}
                    </h3>
                    <p class="mt-2 text-xs text-slate-400">
                        Completed deliveries
                    </p>
                </div>

            </div>

            <!-- Additional operational statistics -->
            <div class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">

                <div class="rounded-xl border border-violet-100 bg-white p-5 shadow-sm">
                    <p class="text-xs font-medium text-slate-500">
                        Assigned Deliveries
                    </p>
                    <p class="mt-2 text-2xl font-black text-violet-600">
                        {{ statistics.assigned_deliveries }}
                    </p>
                </div>

                <div class="rounded-xl border border-red-100 bg-white p-5 shadow-sm">
                    <p class="text-xs font-medium text-slate-500">
                        Failed Deliveries
                    </p>
                    <p class="mt-2 text-2xl font-black text-red-600">
                        {{ statistics.failed_deliveries }}
                    </p>
                </div>

                <div class="rounded-xl border border-orange-100 bg-white p-5 shadow-sm">
                    <p class="text-xs font-medium text-slate-500">
                        Returned Deliveries
                    </p>
                    <p class="mt-2 text-2xl font-black text-orange-600">
                        {{ statistics.returned_deliveries }}
                    </p>
                </div>

                <div class="rounded-xl bg-[#071a38] p-5 text-white shadow-sm">
                    <p class="text-xs text-blue-200">
                        Completed Delivery Fees
                    </p>
                    <p class="mt-2 text-xl font-black">
                        {{ formatCurrency(statistics.total_delivery_revenue) }}
                    </p>
                </div>

            </div>

            <!-- Filters -->
            <div class="mb-6 rounded-2xl bg-white p-5 shadow-sm">

                <div class="mb-4">
                    <h3 class="font-bold text-slate-900">
                        Search and Filter Deliveries
                    </h3>
                    <p class="mt-1 text-xs text-slate-500">
                        Find deliveries by reference, recipient, agent or status.
                    </p>
                </div>

                <form
                    @submit.prevent="applyFilters"
                    class="grid gap-4 md:grid-cols-2 lg:grid-cols-4"
                >

                    <input
                        v-model="searchForm.search"
                        type="search"
                        placeholder="Search delivery, order or recipient..."
                        class="rounded-lg border border-slate-200 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 lg:col-span-2"
                    />

                    <select
                        v-model="searchForm.status"
                        class="rounded-lg border border-slate-200 px-3 py-3 text-sm outline-none focus:border-blue-500"
                    >
                        <option value="">All Delivery Statuses</option>
                        <option value="unassigned">Unassigned</option>
                        <option value="assigned">Assigned</option>
                        <option value="accepted">Accepted</option>
                        <option value="ready_for_pickup">Ready for Pickup</option>
                        <option value="picked_up">Picked Up</option>
                        <option value="in_transit">In Transit</option>
                        <option value="out_for_delivery">Out for Delivery</option>
                        <option value="delivered">Delivered</option>
                        <option value="failed">Failed</option>
                        <option value="cancelled">Cancelled</option>
                        <option value="returned">Returned</option>
                    </select>

                    <select
                        v-model="searchForm.delivery_method"
                        class="rounded-lg border border-slate-200 px-3 py-3 text-sm outline-none focus:border-blue-500"
                    >
                        <option value="">All Delivery Methods</option>
                        <option value="professional_agent">
                            Professional Delivery Agent
                        </option>
                        <option value="vendor_managed">
                            Vendor Managed
                        </option>
                    </select>

                    <input
                        v-model="searchForm.date"
                        type="date"
                        class="rounded-lg border border-slate-200 px-3 py-3 text-sm outline-none focus:border-blue-500"
                    />

                    <div class="flex flex-wrap gap-2 lg:col-span-4">
                        <button
                            type="submit"
                            class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700"
                        >
                            Apply Filters
                        </button>

                        <button
                            type="button"
                            @click="clearFilters"
                            class="rounded-lg border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50"
                        >
                            Clear Filters
                        </button>
                    </div>

                </form>
            </div>

            <!-- Deliveries table -->
            <div class="overflow-hidden rounded-2xl bg-white shadow-sm">

                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-5">
                    <div>
                        <h3 class="font-bold text-slate-900">
    {{ props.tabs[props.activeTab] }}
</h3>
                        <p class="mt-1 text-xs text-slate-500">
                            Showing {{ deliveries.data.length }} of
                            {{ deliveries.total }} deliveries
                        </p>
                    </div>

                    <span class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700">
                        Delivery Operations
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1250px] text-left text-sm">

                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-5 py-4">Delivery Reference</th>
                                <th class="px-5 py-4">Order Reference</th>
                                <th class="px-5 py-4">Recipient</th>
                                <th class="px-5 py-4">Delivery Agent</th>
                                <th class="px-5 py-4">Destination</th>
                                <th class="px-5 py-4">Delivery Fee</th>
                                <th class="px-5 py-4">Status</th>
                                <th class="px-5 py-4">Date</th>
                                <th class="px-5 py-4">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            <tr
                                v-for="delivery in deliveries.data"
                                :key="delivery.id"
                                class="hover:bg-slate-50"
                            >

                                <td class="px-5 py-4">
                                    <p class="font-bold text-blue-700">
                                        {{ delivery.delivery_number }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-400">
                                        {{ formatStatus(delivery.delivery_method) }}
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-semibold text-slate-800">
                                        {{ delivery.order?.order_number || 'Unavailable' }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-400">
                                        Vendor:
                                        {{ delivery.vendor_order?.vendor_order_number || 'N/A' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-semibold text-slate-800">
                                        {{ delivery.recipient_name }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-400">
                                        {{ delivery.recipient_phone }}
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-semibold text-slate-800">
                                        {{ delivery.delivery_agent?.name || 'Not assigned' }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-400">
                                        {{ delivery.delivery_agent?.email || 'Awaiting assignment' }}
                                    </p>
                                </td>

                                <td class="max-w-[200px] px-5 py-4">
                                    <p class="font-medium text-slate-700">
                                        {{ delivery.delivery_city || '—' }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-400">
                                        {{ delivery.delivery_state || delivery.delivery_address }}
                                    </p>
                                </td>

                                <td class="px-5 py-4 font-bold text-slate-800">
                                    {{ formatCurrency(delivery.total_fee) }}
                                </td>

                                <td class="px-5 py-4">
                                    <span
                                        class="rounded-full px-3 py-1 text-xs font-semibold"
                                        :class="statusClass(delivery.status)"
                                    >
                                        {{ formatStatus(delivery.status) }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 text-slate-500">
                                    {{ formatDate(delivery.created_at) }}
                                </td>

                                <td class="px-5 py-4">
                                    <button
                                        type="button"
                                        @click="viewDelivery(delivery)"
                                        class="rounded-lg border border-blue-200 px-3 py-2 text-xs font-semibold text-blue-700 hover:bg-blue-50"
                                    >
                                        View
                                    </button>
                                </td>

                            </tr>

                            <tr v-if="deliveries.data.length === 0">
                                <td colspan="9" class="px-5 py-16 text-center">
                                    <p class="font-semibold text-slate-700">
                                        No deliveries found
                                    </p>
                                    <p class="mt-2 text-sm text-slate-400">
                                        Delivery records will appear here when fulfilment deliveries are created.
                                    </p>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 px-5 py-4">

                    <p class="text-xs text-slate-500">
                        Page {{ deliveries.current_page }} of
                        {{ deliveries.last_page }}
                    </p>

                    <div class="flex flex-wrap gap-2">
                        <template
                            v-for="(link, index) in deliveries.links"
                            :key="index"
                        >
                            <button
                                v-if="link.url"
                                type="button"
                                @click="router.get(link.url, {}, {
                                    preserveState: true,
                                    preserveScroll: true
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

        </section>
    </main>
</template>
