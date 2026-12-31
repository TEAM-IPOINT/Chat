
<script setup>
import { Head, router } from '@inertiajs/vue3';
import { reactive } from 'vue';
import AdminLayout from '@/layouts/AdminLayout.vue';

defineOptions({
    layout: AdminLayout,
});


const props = defineProps({
    orders: {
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

const selectTab = (tabKey) => {
    router.get('/admin/orders', {
        ...searchForm,
        tab: tabKey,
    }, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
};


const searchForm = reactive({
    search: props.filters.search || '',
    status: props.filters.status || '',
    payment_status: props.filters.payment_status || '',
    date: props.filters.date || '',
});

const applyFilters = () => {
    router.get('/admin/orders', {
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
    searchForm.payment_status = '';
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
        pending: 'bg-amber-100 text-amber-700',
        awaiting_payment: 'bg-amber-100 text-amber-700',
        awaiting_vendor_acceptance: 'bg-blue-100 text-blue-700',
        accepted: 'bg-indigo-100 text-indigo-700',
        processing: 'bg-blue-100 text-blue-700',
        ready_for_pickup: 'bg-cyan-100 text-cyan-700',
        assigned_to_delivery: 'bg-violet-100 text-violet-700',
        picked_up: 'bg-indigo-100 text-indigo-700',
        in_transit: 'bg-sky-100 text-sky-700',
        out_for_delivery: 'bg-sky-100 text-sky-700',
        delivered: 'bg-emerald-100 text-emerald-700',
        completed: 'bg-emerald-100 text-emerald-700',
        cancelled: 'bg-red-100 text-red-700',
        returned: 'bg-orange-100 text-orange-700',
        refunded: 'bg-purple-100 text-purple-700',
        disputed: 'bg-rose-100 text-rose-700',
    };

    return styles[status] || 'bg-slate-100 text-slate-700';
};

const paymentClass = (status) => {
    const styles = {
        paid: 'bg-emerald-100 text-emerald-700',
        confirmed: 'bg-emerald-100 text-emerald-700',
        pending: 'bg-amber-100 text-amber-700',
        unpaid: 'bg-amber-100 text-amber-700',
        failed: 'bg-red-100 text-red-700',
        refunded: 'bg-purple-100 text-purple-700',
        disputed: 'bg-rose-100 text-rose-700',
    };

    return styles[status] || 'bg-slate-100 text-slate-700';
};

const vendorNames = (order) => {
    return order.vendor_orders
        ?.map(item => item.vendor?.name)
        .filter(Boolean)
        .join(', ') || 'No vendor assigned';
};

const viewOrder = (order) => {
    alert(`Order details for ${order.order_number} will be implemented in the next phase.`);
};
</script>

<template>
    <Head title="Orders Management | PAYONDELIVERY" />

    <section class="mx-auto max-w-7xl space-y-6">

            <!-- Page heading -->
            <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-blue-600">
                        Administration / Sales
                    </p>

                    <h2 class="mt-2 text-3xl font-black text-slate-900">
                        Orders Management
                    </h2>

                    <p class="mt-2 text-sm text-slate-500">
                        Monitor customer orders, vendor fulfilment and payments.
                    </p>
                </div>

                <div class="rounded-xl bg-white px-4 py-3 shadow-sm">
                    <p class="text-xs text-slate-500">Total records</p>
                    <p class="text-xl font-bold text-[#071a38]">
                        {{ orders.total }}
                    </p>
                </div>
            </div>


<!-- Orders horizontal navigation -->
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
                    <p class="text-sm font-medium text-slate-500">Total Orders</p>
                    <h3 class="mt-3 text-3xl font-black text-[#071a38]">
                        {{ statistics.total_orders }}
                    </h3>
                    <p class="mt-2 text-xs text-slate-400">All registered orders</p>
                </div>

                <div class="rounded-2xl bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Pending Orders</p>
                    <h3 class="mt-3 text-3xl font-black text-amber-600">
                        {{ statistics.pending_orders }}
                    </h3>
                    <p class="mt-2 text-xs text-slate-400">Awaiting processing</p>
                </div>

                <div class="rounded-2xl bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Processing Orders</p>
                    <h3 class="mt-3 text-3xl font-black text-blue-600">
                        {{ statistics.processing_orders }}
                    </h3>
                    <p class="mt-2 text-xs text-slate-400">Accepted or processing</p>
                </div>

                <div class="rounded-2xl bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Delivered Orders</p>
                    <h3 class="mt-3 text-3xl font-black text-emerald-600">
                        {{ statistics.delivered_orders }}
                    </h3>
                    <p class="mt-2 text-xs text-slate-400">Delivered or completed</p>
                </div>

            </div>

            <!-- Financial summary -->
            <div class="mb-8 grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl bg-[#071a38] p-6 text-white shadow-sm">
                    <p class="text-sm text-blue-200">Confirmed Paid Revenue</p>
                    <h3 class="mt-3 text-3xl font-black">
                        {{ formatCurrency(statistics.paid_revenue) }}
                    </h3>
                    <p class="mt-2 text-xs text-blue-200">
                        Based on orders with paid payment status
                    </p>
                </div>

                <div class="rounded-2xl border border-amber-100 bg-white p-6 shadow-sm">
                    <p class="text-sm text-slate-500">Unpaid Orders</p>
                    <h3 class="mt-3 text-3xl font-black text-amber-600">
                        {{ statistics.unpaid_orders }}
                    </h3>
                    <p class="mt-2 text-xs text-slate-400">
                        Orders awaiting payment
                    </p>
                </div>
            </div>

            <!-- Filters -->
            <div class="mb-6 rounded-2xl bg-white p-5 shadow-sm">
                <div class="mb-4">
                    <h3 class="font-bold text-slate-900">Search and Filter Orders</h3>
                    <p class="mt-1 text-xs text-slate-500">
                        Find orders using their reference, customer or order status.
                    </p>
                </div>

                <form @submit.prevent="applyFilters" class="grid gap-4 md:grid-cols-2 lg:grid-cols-5">

                    <input
                        v-model="searchForm.search"
                        type="search"
                        placeholder="Search order or customer..."
                        class="rounded-lg border border-slate-200 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 lg:col-span-2"
                    />

                    <select
                        v-model="searchForm.status"
                        class="rounded-lg border border-slate-200 px-3 py-3 text-sm outline-none focus:border-blue-500"
                    >
                        <option value="">All Order Statuses</option>
                        <option value="pending">Pending</option>
                        <option value="awaiting_payment">Awaiting Payment</option>
                        <option value="awaiting_vendor_acceptance">Awaiting Vendor Acceptance</option>
                        <option value="accepted">Accepted</option>
                        <option value="processing">Processing</option>
                        <option value="ready_for_pickup">Ready for Pickup</option>
                        <option value="assigned_to_delivery">Assigned to Delivery</option>
                        <option value="in_transit">In Transit</option>
                        <option value="delivered">Delivered</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                        <option value="returned">Returned</option>
                        <option value="refunded">Refunded</option>
                        <option value="disputed">Disputed</option>
                    </select>

                    <select
                        v-model="searchForm.payment_status"
                        class="rounded-lg border border-slate-200 px-3 py-3 text-sm outline-none focus:border-blue-500"
                    >
                        <option value="">All Payment Statuses</option>
                        <option value="pending">Pending</option>
                        <option value="unpaid">Unpaid</option>
                        <option value="paid">Paid</option>
                        <option value="failed">Failed</option>
                        <option value="refunded">Refunded</option>
                        <option value="disputed">Disputed</option>
                    </select>

                    <input
                        v-model="searchForm.date"
                        type="date"
                        class="rounded-lg border border-slate-200 px-3 py-3 text-sm outline-none focus:border-blue-500"
                    />

                    <div class="flex flex-wrap gap-2 lg:col-span-5">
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

            <!-- Orders table -->
            <div class="overflow-hidden rounded-2xl bg-white shadow-sm">

                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-5">
                    <div>
                        <h3 class="font-bold text-slate-900">
    {{ props.tabs[props.activeTab] }}
</h3>
                        <p class="mt-1 text-xs text-slate-500">
                            Showing {{ orders.data.length }} of {{ orders.total }} orders
                        </p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1050px] text-left text-sm">

                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-5 py-4">Order Reference</th>
                                <th class="px-5 py-4">Customer</th>
                                <th class="px-5 py-4">Vendor</th>
                                <th class="px-5 py-4">Amount</th>
                                <th class="px-5 py-4">Payment</th>
                                <th class="px-5 py-4">Order Status</th>
                                <th class="px-5 py-4">Date</th>
                                <th class="px-5 py-4">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            <tr v-for="order in orders.data" :key="order.id" class="hover:bg-slate-50">

                                <td class="px-5 py-4 font-bold text-blue-700">
                                    {{ order.order_number }}
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-semibold text-slate-800">
                                        {{ order.customer?.name || 'Unknown customer' }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-400">
                                        {{ order.customer?.email || 'No email' }}
                                    </p>
                                </td>

                                <td class="max-w-[200px] px-5 py-4 text-slate-600">
                                    {{ vendorNames(order) }}
                                </td>

                                <td class="px-5 py-4 font-bold text-slate-800">
                                    {{ formatCurrency(order.total_amount) }}
                                </td>

                                <td class="px-5 py-4">
                                    <span
                                        class="rounded-full px-3 py-1 text-xs font-semibold"
                                        :class="paymentClass(order.payment_status)"
                                    >
                                        {{ formatStatus(order.payment_status) }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <span
                                        class="rounded-full px-3 py-1 text-xs font-semibold"
                                        :class="statusClass(order.order_status)"
                                    >
                                        {{ formatStatus(order.order_status) }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 text-slate-500">
                                    {{ formatDate(order.created_at) }}
                                </td>

                                <td class="px-5 py-4">
                                    <button
                                        @click="viewOrder(order)"
                                        class="rounded-lg border border-blue-200 px-3 py-2 text-xs font-semibold text-blue-700 hover:bg-blue-50"
                                    >
                                        View
                                    </button>
                                </td>

                            </tr>

                            <tr v-if="orders.data.length === 0">
                                <td colspan="8" class="px-5 py-16 text-center">
                                    <p class="font-semibold text-slate-700">
                                        No orders found
                                    </p>
                                    <p class="mt-2 text-sm text-slate-400">
                                        Orders will appear here when customers place them.
                                    </p>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 px-5 py-4">

                    <p class="text-xs text-slate-500">
                        Page {{ orders.current_page }} of {{ orders.last_page }}
                    </p>

                    <div class="flex flex-wrap gap-2">
                        <template v-for="(link, index) in orders.links" :key="index">
                            <button
                                v-if="link.url"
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
</template>
