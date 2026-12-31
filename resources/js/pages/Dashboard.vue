<script setup>
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminLayout from '@/layouts/AdminLayout.vue';

defineOptions({
    layout: AdminLayout,
});

const activeMenu = ref('Executive Overview');
const dateRange = ref('This Month');
const notice = ref('');

const dashboardViews = [
    'Executive Overview',
    'Sales & Revenue Summary',
    'Order Performance',
    'Delivery Performance',
    'Financial Summary',
];

const selectMenu = (item) => {
    if (item === 'All Orders') {
        router.visit('/admin/orders');
        return;
    }

    if (dashboardViews.includes(item)) {
        activeMenu.value = item;
        notice.value = '';
        return;
    }

    notice.value = `${item} is not yet connected to an administrative page.`;
};

const quickAction = (action) => {
    notice.value = `${action} selected. The corresponding administrative workflow will be implemented next.`;
};

const kpis = [
    {
        label: 'Total Customers',
        value: '12,460',
        growth: '+12.5%',
        icon: '♙',
        color: 'blue',
    },
    {
        label: 'Total Vendors',
        value: '1,320',
        growth: '+8.4%',
        icon: '▣',
        color: 'green',
    },
    {
        label: 'Total Orders',
        value: '24,680',
        growth: '+18.7%',
        icon: '▢',
        color: 'orange',
    },
    {
        label: 'Active Deliveries',
        value: '3,560',
        growth: '+11.2%',
        icon: '▰',
        color: 'purple',
    },
    {
        label: 'Delivery Agents',
        value: '840',
        growth: '+6.8%',
        icon: '♙',
        color: 'teal',
    },
    {
        label: 'Platform Revenue',
        value: '₦8,540,320',
        growth: '+22.3%',
        icon: '₦',
        color: 'indigo',
    },
];

const orders = [
    { id: 'POD-102468', customer: 'Ekomobong Udo', vendor: "De'Essentials Store", amount: '₦45,600', status: 'In Transit', color: 'blue' },
    { id: 'POD-102467', customer: 'Bassey Etim', vendor: 'GFL Electronics', amount: '₦128,000', status: 'Assigned', color: 'orange' },
    { id: 'POD-102466', customer: 'Mercy Aniekeme', vendor: 'Ipoint Gadgets', amount: '₦32,000', status: 'Delivered', color: 'green' },
    { id: 'POD-102465', customer: 'James Okon', vendor: 'HomeMart Nigeria', amount: '₦76,900', status: 'Processing', color: 'indigo' },
    { id: 'POD-102464', customer: 'Blessing Udoh', vendor: 'AgroPlus Stores', amount: '₦19,800', status: 'Delivered', color: 'green' },
];

const pendingActions = [
    { icon: '▣', count: '36', label: 'Vendors Awaiting Verification', color: 'blue' },
    { icon: '◇', count: '18', label: 'Products Awaiting Approval', color: 'indigo' },
    { icon: '⬡', count: '12', label: 'Delivery Disputes to Resolve', color: 'orange' },
    { icon: '₦', count: '7', label: 'Settlement Requests Pending', color: 'green' },
    { icon: '↶', count: '5', label: 'Refund Requests Pending', color: 'red' },
];

const vendors = [
    { rank: 1, name: "De'Essentials Store", amount: '₦3,240,950', orders: '1,286', initials: 'DE' },
    { rank: 2, name: 'GFL Electronics', amount: '₦2,860,400', orders: '1,102', initials: 'GFL' },
    { rank: 3, name: 'Ipoint Gadgets', amount: '₦2,340,720', orders: '986', initials: 'IP' },
];

const categories = [
    { name: 'Electronics', percentage: 28.4, color: '#2563eb' },
    { name: 'Fashion & Apparel', percentage: 21.6, color: '#16a34a' },
    { name: 'Home & Kitchen', percentage: 16.2, color: '#f97316' },
    { name: 'Food & Groceries', percentage: 12.8, color: '#7c3aed' },
    { name: 'Health & Beauty', percentage: 8.4, color: '#db2777' },
];

const activities = [
    { text: 'Vendor "AkwaMart Stores" verified successfully.', time: '10 mins ago', color: 'green' },
    { text: 'Order POD-102468 assigned to Delivery Agent (DA-0142).', time: '28 mins ago', color: 'blue' },
    { text: 'Payment of ₦128,000 confirmed for order POD-102467.', time: '41 mins ago', color: 'purple' },
    { text: 'New delivery agent registered and pending verification.', time: '1 hour ago', color: 'orange' },
];
</script>

<template>
    <Head title="PAYONDELIVERY Administration Dashboard" />

    <div class="min-h-screen text-slate-800">
        <main class="space-y-4">

            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-extrabold text-slate-800">Platform Overview</h2>
                    <p class="mt-1 text-xs text-slate-500">Review key marketplace and operational performance.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button
                        v-for="view in dashboardViews"
                        :key="view"
                        type="button"
                        @click="selectMenu(view)"
                        class="rounded-lg border px-3 py-2 text-xs font-semibold transition"
                        :class="activeMenu === view
                            ? 'border-blue-600 bg-blue-600 text-white'
                            : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'"
                    >
                        {{ view }}
                    </button>
                </div>
            </div>

            <div
                v-if="notice"
                class="mb-4 flex items-center justify-between rounded-lg border border-blue-100 bg-blue-50 px-4 py-3 text-xs text-blue-800"
            >
                <span>{{ notice }}</span>
                <button type="button" @click="notice = ''" class="font-bold">×</button>
            </div>

            
            <template v-if="activeMenu === 'Executive Overview'">

                <!-- Welcome and date -->
                <section class="flex flex-col justify-between gap-4 xl:flex-row xl:items-center">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-xl font-extrabold tracking-tight text-[#101c36] sm:text-2xl">
                                Welcome, Super Administrator 👋
                            </h2>
                            <span class="rounded bg-amber-100 px-2 py-1 text-[9px] font-bold text-amber-700">
                                DEMO DATA
                            </span>
                        </div>
                        <p class="mt-1 text-xs text-slate-500">
                            Here's what's happening on PAYONDELIVERY today.
                        </p>
                    </div>

                    <select
                        v-model="dateRange"
                        class="w-fit rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-xs font-semibold shadow-sm outline-none focus:border-blue-500"
                    >
                        <option>This Month</option>
                        <option>Today</option>
                        <option>This Week</option>
                        <option>Last 30 Days</option>
                        <option>This Quarter</option>
                        <option>This Year</option>
                    </select>
                </section>

                <!-- Selection notice -->
                <div v-if="notice" class="flex items-center justify-between rounded-lg border border-blue-100 bg-blue-50 px-4 py-3 text-xs text-blue-800">
                    <span>{{ notice }}</span>
                    <button @click="notice = ''" class="font-bold">✕</button>
                </div>

                <!-- KPI CARDS -->
                <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-6">

                    <div
                        v-for="kpi in kpis"
                        :key="kpi.label"
                        class="flex min-w-0 items-center gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm"
                    >
                        <div
                            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl text-xl font-bold text-white"
                            :class="{
                                'bg-blue-600': kpi.color === 'blue',
                                'bg-green-600': kpi.color === 'green',
                                'bg-orange-500': kpi.color === 'orange',
                                'bg-purple-600': kpi.color === 'purple',
                                'bg-teal-500': kpi.color === 'teal',
                                'bg-indigo-700': kpi.color === 'indigo'
                            }"
                        >
                            {{ kpi.icon }}
                        </div>

                        <div class="min-w-0">
                            <h3 class="truncate text-xl font-extrabold tracking-tight text-[#101c36]">
                                {{ kpi.value }}
                            </h3>
                            <p class="truncate text-[10px] text-slate-500">
                                {{ kpi.label }}
                            </p>
                            <p class="mt-1 text-[10px] font-bold text-green-600">
                                ↑ {{ kpi.growth }} <span class="font-normal text-slate-400">vs last month</span>
                            </p>
                        </div>
                    </div>

                </section>

                <!-- CHARTS AND QUICK ACTIONS -->
                <section class="grid grid-cols-1 gap-4 2xl:grid-cols-12">

                    <!-- Revenue chart -->
                    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm 2xl:col-span-5">
                        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                            <h3 class="text-sm font-extrabold text-[#17233c]">▤ Orders & Revenue Trend</h3>
                            <div class="flex gap-4 text-[10px]">
                                <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-blue-600"></span>Orders</span>
                                <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-green-600"></span>Revenue (₦)</span>
                            </div>
                        </div>

                        <div class="relative h-48 w-full">
                            <svg viewBox="0 0 520 205" class="h-full w-full" preserveAspectRatio="none">
                                <g stroke="#e8edf4" stroke-width="1">
                                    <line x1="42" y1="20" x2="500" y2="20"/>
                                    <line x1="42" y1="58" x2="500" y2="58"/>
                                    <line x1="42" y1="96" x2="500" y2="96"/>
                                    <line x1="42" y1="134" x2="500" y2="134"/>
                                    <line x1="42" y1="172" x2="500" y2="172"/>
                                </g>

                                <g fill="#94a3b8" font-size="10">
                                    <text x="3" y="23">5,000</text>
                                    <text x="3" y="61">4,000</text>
                                    <text x="3" y="99">3,000</text>
                                    <text x="3" y="137">2,000</text>
                                    <text x="3" y="175">0</text>
                                </g>

                                <g fill="#60a5fa">
                                    <rect x="54" y="130" width="19" height="42" rx="2"/>
                                    <rect x="88" y="119" width="19" height="53" rx="2"/>
                                    <rect x="122" y="110" width="19" height="62" rx="2"/>
                                    <rect x="156" y="101" width="19" height="71" rx="2"/>
                                    <rect x="190" y="112" width="19" height="60" rx="2"/>
                                    <rect x="224" y="91" width="19" height="81" rx="2"/>
                                    <rect x="258" y="96" width="19" height="76" rx="2"/>
                                    <rect x="292" y="80" width="19" height="92" rx="2"/>
                                    <rect x="326" y="76" width="19" height="96" rx="2"/>
                                    <rect x="360" y="68" width="19" height="104" rx="2"/>
                                    <rect x="394" y="58" width="19" height="114" rx="2"/>
                                    <rect x="428" y="44" width="19" height="128" rx="2"/>
                                    <rect x="462" y="31" width="19" height="141" rx="2"/>
                                </g>

                                <polyline
                                    points="64,113 98,108 132,100 166,88 200,98 234,83 268,89 302,74 336,77 370,66 404,60 438,45 472,20"
                                    fill="none"
                                    stroke="#16a34a"
                                    stroke-width="3"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />

                                <g fill="#16a34a" stroke="white" stroke-width="2">
                                    <circle cx="64" cy="113" r="4"/>
                                    <circle cx="132" cy="100" r="4"/>
                                    <circle cx="200" cy="98" r="4"/>
                                    <circle cx="268" cy="89" r="4"/>
                                    <circle cx="336" cy="77" r="4"/>
                                    <circle cx="404" cy="60" r="4"/>
                                    <circle cx="472" cy="20" r="4"/>
                                </g>

                                <g fill="#64748b" font-size="10">
                                    <text x="52" y="193">Dec 1</text>
                                    <text x="120" y="193">Dec 5</text>
                                    <text x="188" y="193">Dec 9</text>
                                    <text x="255" y="193">Dec 13</text>
                                    <text x="322" y="193">Dec 17</text>
                                    <text x="390" y="193">Dec 21</text>
                                    <text x="452" y="193">Dec 29</text>
                                </g>
                            </svg>
                        </div>
                    </div>

                    <!-- Order status -->
                    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm 2xl:col-span-3">
                        <h3 class="mb-4 text-sm font-extrabold text-[#17233c]">▧ Order Status</h3>

                        <div class="flex flex-col items-center gap-5 sm:flex-row sm:justify-center">

                            <div class="relative flex h-36 w-36 shrink-0 items-center justify-center rounded-full"
                                style="background: conic-gradient(#16a34a 0% 66.6%, #2563eb 66.6% 82.4%, #f97316 82.4% 91.2%, #eab308 91.2% 97.4%, #dc2626 97.4% 100%)"
                            >
                                <div class="flex h-24 w-24 flex-col items-center justify-center rounded-full bg-white">
                                    <strong class="text-xl font-extrabold">24,680</strong>
                                    <span class="text-[10px] text-slate-500">Orders</span>
                                </div>
                            </div>

                            <div class="space-y-3 text-[10px]">
                                <div class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-green-600"></span>Completed <b>16,420</b></div>
                                <div class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-blue-600"></span>Processing <b>3,890</b></div>
                                <div class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-orange-500"></span>Assigned <b>2,180</b></div>
                                <div class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-yellow-500"></span>Pending <b>1,540</b></div>
                                <div class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-red-600"></span>Cancelled <b>650</b></div>
                            </div>

                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm 2xl:col-span-4">
                        <h3 class="mb-4 text-sm font-extrabold text-[#17233c]">ϟ Quick Actions</h3>

                        <div class="grid grid-cols-2 gap-2 sm:grid-cols-4 2xl:grid-cols-2">
                            <button @click="quickAction('Verify Vendors')" class="rounded-lg bg-blue-50 p-3 text-center transition hover:bg-blue-100">
                                <div class="text-2xl text-blue-700">▣</div>
                                <span class="mt-2 block text-[10px] font-semibold">Verify Vendors</span>
                            </button>

                            <button @click="quickAction('Assign Deliveries')" class="rounded-lg bg-blue-50 p-3 text-center transition hover:bg-blue-100">
                                <div class="text-2xl text-blue-700">▰</div>
                                <span class="mt-2 block text-[10px] font-semibold">Assign Deliveries</span>
                            </button>

                            <button @click="quickAction('Approve Products')" class="rounded-lg bg-blue-50 p-3 text-center transition hover:bg-blue-100">
                                <div class="text-2xl text-blue-700">◇</div>
                                <span class="mt-2 block text-[10px] font-semibold">Approve Products</span>
                            </button>

                            <button @click="quickAction('Manage Settlements')" class="rounded-lg bg-blue-50 p-3 text-center transition hover:bg-blue-100">
                                <div class="text-2xl text-blue-700">₦</div>
                                <span class="mt-2 block text-[10px] font-semibold">Manage Settlements</span>
                            </button>

                            <button @click="quickAction('Add Category')" class="rounded-lg bg-blue-50 p-3 text-center transition hover:bg-blue-100">
                                <div class="text-2xl text-blue-700">▤</div>
                                <span class="mt-2 block text-[10px] font-semibold">Add Category</span>
                            </button>

                            <button @click="quickAction('Create Promotion')" class="rounded-lg bg-blue-50 p-3 text-center transition hover:bg-blue-100">
                                <div class="text-2xl text-blue-700">◇</div>
                                <span class="mt-2 block text-[10px] font-semibold">Create Promo</span>
                            </button>

                            <button @click="quickAction('Send Notifications')" class="rounded-lg bg-blue-50 p-3 text-center transition hover:bg-blue-100">
                                <div class="text-2xl text-blue-700">♧</div>
                                <span class="mt-2 block text-[10px] font-semibold">Send Notification</span>
                            </button>

                            <button @click="quickAction('View Reports')" class="rounded-lg bg-blue-50 p-3 text-center transition hover:bg-blue-100">
                                <div class="text-2xl text-blue-700">▥</div>
                                <span class="mt-2 block text-[10px] font-semibold">View Reports</span>
                            </button>
                        </div>
                    </div>

                </section>

                <!-- ORDERS, PENDING AND OVERVIEW -->
                <section class="grid grid-cols-1 gap-4 xl:grid-cols-12">

                    <!-- Recent Orders -->
                    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm xl:col-span-6">
                        <div class="flex items-center justify-between border-b border-slate-100 p-4">
                            <h3 class="text-sm font-extrabold">🛒 Recent Orders</h3>
                            <button @click="selectMenu('All Orders')" class="text-[10px] font-bold text-blue-600">View All →</button>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[600px] text-left text-[10px]">
                                <thead class="bg-slate-50 text-slate-500">
                                    <tr>
                                        <th class="px-3 py-3">Order No.</th>
                                        <th class="px-3 py-3">Customer</th>
                                        <th class="px-3 py-3">Vendor</th>
                                        <th class="px-3 py-3">Amount</th>
                                        <th class="px-3 py-3">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="order in orders" :key="order.id" class="border-t border-slate-100 hover:bg-slate-50">
                                        <td class="px-3 py-3 font-bold text-blue-700">{{ order.id }}</td>
                                        <td class="px-3 py-3 font-medium">{{ order.customer }}</td>
                                        <td class="px-3 py-3">{{ order.vendor }}</td>
                                        <td class="px-3 py-3 font-bold">{{ order.amount }}</td>
                                        <td class="px-3 py-3">
                                            <span class="whitespace-nowrap rounded-full px-2.5 py-1 font-bold"
                                                :class="{
                                                    'bg-blue-100 text-blue-700': order.color === 'blue',
                                                    'bg-orange-100 text-orange-700': order.color === 'orange',
                                                    'bg-green-100 text-green-700': order.color === 'green',
                                                    'bg-indigo-100 text-indigo-700': order.color === 'indigo'
                                                }"
                                            >
                                                {{ order.status }}
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Pending actions -->
                    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm xl:col-span-3">
                        <h3 class="mb-4 text-sm font-extrabold">⌛ Pending Actions</h3>

                        <div class="space-y-2">
                            <button
                                v-for="item in pendingActions"
                                :key="item.label"
                                @click="quickAction(item.label)"
                                class="flex w-full items-center gap-2 rounded-lg border border-slate-100 px-2 py-3 text-left transition hover:bg-slate-50"
                            >
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-slate-50 text-lg" :class="{
                                    'text-blue-600': item.color === 'blue',
                                    'text-indigo-600': item.color === 'indigo',
                                    'text-orange-600': item.color === 'orange',
                                    'text-green-600': item.color === 'green',
                                    'text-red-600': item.color === 'red'
                                }">{{ item.icon }}</span>
                                <span class="min-w-0 flex-1 text-[10px] font-semibold">
                                    <b class="mr-1">{{ item.count }}</b>{{ item.label }}
                                </span>
                                <span class="text-slate-400">›</span>
                            </button>
                        </div>
                    </div>

                    <!-- Platform Overview -->
                    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm xl:col-span-3">
                        <h3 class="mb-5 text-sm font-extrabold">▤ Platform Overview</h3>

                        <div class="space-y-5">

                            <div>
                                <div class="mb-2 flex justify-between text-[10px]">
                                    <span class="font-semibold">Vendors Verified</span>
                                    <b>1,220 / 1,320</b>
                                </div>
                                <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full w-[92%] rounded-full bg-green-600"></div>
                                </div>
                                <p class="mt-1 text-right text-[10px] font-bold text-green-600">92%</p>
                            </div>

                            <div>
                                <div class="mb-2 flex justify-between text-[10px]">
                                    <span class="font-semibold">Deliveries Completed</span>
                                    <b>16,420 / 24,680</b>
                                </div>
                                <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full w-[66%] rounded-full bg-blue-600"></div>
                                </div>
                                <p class="mt-1 text-right text-[10px] font-bold text-blue-600">66%</p>
                            </div>

                            <div>
                                <div class="mb-2 flex justify-between text-[10px]">
                                    <span class="font-semibold">Agent Availability</span>
                                    <b>560 / 700</b>
                                </div>
                                <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full w-[80%] rounded-full bg-orange-500"></div>
                                </div>
                                <p class="mt-1 text-right text-[10px] font-bold text-orange-600">80%</p>
                            </div>

                            <div>
                                <div class="mb-2 flex justify-between text-[10px]">
                                    <span class="font-semibold">Agent Verification</span>
                                    <b>720 / 840</b>
                                </div>
                                <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full w-[86%] rounded-full bg-purple-600"></div>
                                </div>
                                <p class="mt-1 text-right text-[10px] font-bold text-purple-600">86%</p>
                            </div>

                        </div>
                    </div>

                </section>

                <!-- VENDORS, CATEGORIES, ACTIVITIES -->
                <section class="grid grid-cols-1 gap-4 xl:grid-cols-12">

                    <!-- Top Vendors -->
                    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm xl:col-span-4">
                        <div class="mb-4 flex items-center justify-between">
                            <h3 class="text-sm font-extrabold">🏆 Top Performing Vendors</h3>
                            <button @click="selectMenu('Vendor Performance')" class="text-[10px] font-bold text-blue-600">View All →</button>
                        </div>

                        <div v-for="vendor in vendors" :key="vendor.rank" class="flex items-center gap-3 border-b border-slate-100 py-3 last:border-0">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-amber-100 text-xs font-extrabold text-amber-700">{{ vendor.rank }}</span>
                            <span class="flex h-8 w-9 shrink-0 items-center justify-center rounded bg-slate-800 text-[9px] font-bold text-white">{{ vendor.initials }}</span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-[10px] font-bold">{{ vendor.name }}</p>
                                <p class="text-[9px] text-slate-400">{{ vendor.orders }} orders</p>
                            </div>
                            <b class="whitespace-nowrap text-[10px]">{{ vendor.amount }}</b>
                        </div>
                    </div>

                    <!-- Categories -->
                    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm xl:col-span-4">
                        <div class="mb-5 flex items-center justify-between">
                            <h3 class="text-sm font-extrabold">▥ Top Selling Categories</h3>
                            <button @click="selectMenu('Main Categories')" class="text-[10px] font-bold text-blue-600">View All →</button>
                        </div>

                        <div class="space-y-4">
                            <div v-for="category in categories" :key="category.name">
                                <div class="mb-1.5 flex justify-between text-[10px]">
                                    <span class="font-medium">{{ category.name }}</span>
                                    <b>{{ category.percentage }}%</b>
                                </div>
                                <div class="h-2.5 overflow-hidden rounded-full bg-slate-100">
                                    <div
                                        class="h-full rounded-full"
                                        :style="{ width: (category.percentage / 30 * 100) + '%', backgroundColor: category.color }"
                                    ></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Activities -->
                    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm xl:col-span-4">
                        <div class="mb-5 flex items-center justify-between">
                            <h3 class="text-sm font-extrabold">⌁ Latest Activities</h3>
                            <button @click="selectMenu('Administrator Activities')" class="text-[10px] font-bold text-blue-600">View All →</button>
                        </div>

                        <div class="space-y-4">
                            <div v-for="(activity, index) in activities" :key="index" class="flex gap-3">
                                <span class="mt-1.5 h-3 w-3 shrink-0 rounded-full"
                                    :class="{
                                        'bg-green-500': activity.color === 'green',
                                        'bg-blue-600': activity.color === 'blue',
                                        'bg-purple-600': activity.color === 'purple',
                                        'bg-orange-500': activity.color === 'orange'
                                    }"
                                ></span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-[10px] leading-5 text-slate-700">{{ activity.text }}</p>
                                    <p class="mt-1 text-[9px] text-slate-400">{{ activity.time }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </section>
</template>
            <template v-else-if="activeMenu === 'Sales & Revenue Summary'">
    <section class="space-y-6">

        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-2xl font-black text-slate-800">
                    Sales & Revenue Summary
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Monitor marketplace sales, revenue generation and transaction activity.
                </p>
            </div>

            <span class="w-fit rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-700">
                DEMO DATA
            </span>
        </div>

        <!-- Revenue KPI Cards -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Total Sales</p>
                <h3 class="mt-3 text-2xl font-black text-slate-800">₦8,450,000</h3>
                <p class="mt-2 text-xs font-semibold text-green-600">+12.8% from last month</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Platform Revenue</p>
                <h3 class="mt-3 text-2xl font-black text-slate-800">₦845,000</h3>
                <p class="mt-2 text-xs font-semibold text-green-600">+8.5% from last month</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Vendor Earnings</p>
                <h3 class="mt-3 text-2xl font-black text-slate-800">₦7,605,000</h3>
                <p class="mt-2 text-xs text-slate-500">After platform commission</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Average Order Value</p>
                <h3 class="mt-3 text-2xl font-black text-slate-800">₦16,900</h3>
                <p class="mt-2 text-xs font-semibold text-green-600">+5.2% from last month</p>
            </div>

        </div>

        <!-- Revenue Breakdown -->
        <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-bold text-slate-800">Revenue Breakdown</h3>
                <p class="mt-1 text-sm text-slate-500">Illustrative distribution of marketplace revenue.</p>

                <div class="mt-6 space-y-5">

                    <div>
                        <div class="mb-2 flex justify-between text-sm">
                            <span class="font-medium text-slate-600">Vendor Sales</span>
                            <strong class="text-slate-800">₦7,605,000</strong>
                        </div>
                        <div class="h-3 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full w-[90%] rounded-full bg-blue-600"></div>
                        </div>
                    </div>

                    <div>
                        <div class="mb-2 flex justify-between text-sm">
                            <span class="font-medium text-slate-600">Platform Commission</span>
                            <strong class="text-slate-800">₦845,000</strong>
                        </div>
                        <div class="h-3 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full w-[10%] rounded-full bg-indigo-500"></div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-bold text-slate-800">Sales Performance</h3>
                <p class="mt-1 text-sm text-slate-500">Illustrative monthly sales indicators.</p>

                <div class="mt-6 grid grid-cols-2 gap-4">

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs font-medium text-slate-500">Completed Orders</p>
                        <h4 class="mt-2 text-2xl font-black text-slate-800">425</h4>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs font-medium text-slate-500">Pending Payments</p>
                        <h4 class="mt-2 text-2xl font-black text-slate-800">38</h4>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs font-medium text-slate-500">Refunded Orders</p>
                        <h4 class="mt-2 text-2xl font-black text-slate-800">12</h4>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs font-medium text-slate-500">Total Transactions</p>
                        <h4 class="mt-2 text-2xl font-black text-slate-800">500</h4>
                    </div>

                </div>
            </div>

        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-bold text-slate-800">Sales Management</h3>
            <p class="mt-1 text-sm text-slate-500">
                Key areas for monitoring marketplace sales and revenue.
            </p>

            <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">

                <div class="rounded-xl border border-slate-100 p-4">
                    <h4 class="font-bold text-slate-700">Transaction Monitoring</h4>
                    <p class="mt-2 text-sm text-slate-500">Review payments and transaction records.</p>
                </div>

                <div class="rounded-xl border border-slate-100 p-4">
                    <h4 class="font-bold text-slate-700">Commission Tracking</h4>
                    <p class="mt-2 text-sm text-slate-500">Monitor platform commissions from vendor sales.</p>
                </div>

                <div class="rounded-xl border border-slate-100 p-4">
                    <h4 class="font-bold text-slate-700">Revenue Reports</h4>
                    <p class="mt-2 text-sm text-slate-500">Review sales and revenue reporting.</p>
                </div>

            </div>
        </div>

    </section>
</template>
<template v-else-if="activeMenu === 'Order Performance'">
    <section class="space-y-6">

        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-2xl font-black text-slate-800">Order Performance</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Monitor order volume, fulfilment, cancellations and customer activity.
                </p>
            </div>
            <span class="w-fit rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-700">
                DEMO DATA
            </span>
        </div>

        <!-- Order KPI Cards -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Total Orders</p>
                <h3 class="mt-3 text-2xl font-black text-slate-800">500</h3>
                <p class="mt-2 text-xs font-semibold text-green-600">+14.5% from last month</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Completed Orders</p>
                <h3 class="mt-3 text-2xl font-black text-slate-800">425</h3>
                <p class="mt-2 text-xs font-semibold text-green-600">85% completion rate</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Pending Orders</p>
                <h3 class="mt-3 text-2xl font-black text-slate-800">38</h3>
                <p class="mt-2 text-xs text-slate-500">Awaiting processing or fulfilment</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Cancelled Orders</p>
                <h3 class="mt-3 text-2xl font-black text-slate-800">25</h3>
                <p class="mt-2 text-xs font-semibold text-red-600">5% cancellation rate</p>
            </div>

        </div>

        <!-- Order Status -->
        <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-bold text-slate-800">Order Status Overview</h3>
                <p class="mt-1 text-sm text-slate-500">Illustrative distribution of orders.</p>

                <div class="mt-6 space-y-5">

                    <div>
                        <div class="mb-2 flex justify-between text-sm">
                            <span class="font-medium text-slate-600">Completed</span>
                            <strong class="text-slate-800">425 (85%)</strong>
                        </div>
                        <div class="h-3 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full w-[85%] rounded-full bg-green-500"></div>
                        </div>
                    </div>

                    <div>
                        <div class="mb-2 flex justify-between text-sm">
                            <span class="font-medium text-slate-600">Pending</span>
                            <strong class="text-slate-800">38 (7.6%)</strong>
                        </div>
                        <div class="h-3 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full w-[7.6%] rounded-full bg-amber-500"></div>
                        </div>
                    </div>

                    <div>
                        <div class="mb-2 flex justify-between text-sm">
                            <span class="font-medium text-slate-600">Cancelled</span>
                            <strong class="text-slate-800">25 (5%)</strong>
                        </div>
                        <div class="h-3 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full w-[5%] rounded-full bg-red-500"></div>
                        </div>
                    </div>

                    <div>
                        <div class="mb-2 flex justify-between text-sm">
                            <span class="font-medium text-slate-600">Processing / Other</span>
                            <strong class="text-slate-800">12 (2.4%)</strong>
                        </div>
                        <div class="h-3 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full w-[2.4%] rounded-full bg-blue-500"></div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-bold text-slate-800">Order Fulfilment Indicators</h3>
                <p class="mt-1 text-sm text-slate-500">Illustrative operational performance.</p>

                <div class="mt-6 grid grid-cols-2 gap-4">

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs text-slate-500">Average Processing Time</p>
                        <h4 class="mt-2 text-2xl font-black text-slate-800">2.4 hrs</h4>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs text-slate-500">Average Fulfilment Time</p>
                        <h4 class="mt-2 text-2xl font-black text-slate-800">28 hrs</h4>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs text-slate-500">Successful Fulfilment</p>
                        <h4 class="mt-2 text-2xl font-black text-slate-800">85%</h4>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs text-slate-500">Customer Disputes</p>
                        <h4 class="mt-2 text-2xl font-black text-slate-800">8</h4>
                    </div>

                </div>
            </div>

        </div>

        <!-- Order Management Areas -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-bold text-slate-800">Order Management Areas</h3>
            <p class="mt-1 text-sm text-slate-500">
                Key activities for monitoring and improving order operations.
            </p>

            <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">

                <div class="rounded-xl border border-slate-100 p-4">
                    <h4 class="font-bold text-slate-700">Order Processing</h4>
                    <p class="mt-2 text-sm text-slate-500">Monitor new orders and processing stages.</p>
                </div>

                <div class="rounded-xl border border-slate-100 p-4">
                    <h4 class="font-bold text-slate-700">Order Fulfilment</h4>
                    <p class="mt-2 text-sm text-slate-500">Track vendor preparation and order completion.</p>
                </div>

                <div class="rounded-xl border border-slate-100 p-4">
                    <h4 class="font-bold text-slate-700">Returns & Cancellations</h4>
                    <p class="mt-2 text-sm text-slate-500">Review cancelled orders, returns and refunds.</p>
                </div>

                <div class="rounded-xl border border-slate-100 p-4">
                    <h4 class="font-bold text-slate-700">Order Disputes</h4>
                    <p class="mt-2 text-sm text-slate-500">Monitor customer complaints and disputed orders.</p>
                </div>

                <div class="rounded-xl border border-slate-100 p-4">
                    <h4 class="font-bold text-slate-700">Order Trends</h4>
                    <p class="mt-2 text-sm text-slate-500">Review order volume and performance patterns.</p>
                </div>

                <div class="rounded-xl border border-slate-100 p-4">
                    <h4 class="font-bold text-slate-700">Customer Activity</h4>
                    <p class="mt-2 text-sm text-slate-500">Understand customer ordering behaviour.</p>
                </div>

            </div>
        </div>

    </section>
</template>
<template v-else-if="activeMenu === 'Delivery Performance'">
    <section class="space-y-6">

        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-2xl font-black text-slate-800">Delivery Performance</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Monitor delivery operations, delivery agents and fulfilment efficiency.
                </p>
            </div>
            <span class="w-fit rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-700">
                DEMO DATA
            </span>
        </div>

        <!-- Delivery KPI Cards -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Total Deliveries</p>
                <h3 class="mt-3 text-2xl font-black text-slate-800">425</h3>
                <p class="mt-2 text-xs text-slate-500">Recorded delivery assignments</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Successful Deliveries</p>
                <h3 class="mt-3 text-2xl font-black text-slate-800">391</h3>
                <p class="mt-2 text-xs font-semibold text-green-600">92% success rate</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Active Deliveries</p>
                <h3 class="mt-3 text-2xl font-black text-slate-800">22</h3>
                <p class="mt-2 text-xs text-slate-500">Currently in progress</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Failed Deliveries</p>
                <h3 class="mt-3 text-2xl font-black text-slate-800">12</h3>
                <p class="mt-2 text-xs font-semibold text-red-600">2.8% failure rate</p>
            </div>

        </div>

        <!-- Delivery Operations -->
        <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-bold text-slate-800">Delivery Status</h3>
                <p class="mt-1 text-sm text-slate-500">Illustrative delivery distribution.</p>

                <div class="mt-6 space-y-5">

                    <div>
                        <div class="mb-2 flex justify-between text-sm">
                            <span class="font-medium text-slate-600">Delivered</span>
                            <strong class="text-slate-800">391 (92%)</strong>
                        </div>
                        <div class="h-3 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full w-[92%] rounded-full bg-green-500"></div>
                        </div>
                    </div>

                    <div>
                        <div class="mb-2 flex justify-between text-sm">
                            <span class="font-medium text-slate-600">In Progress</span>
                            <strong class="text-slate-800">22 (5.2%)</strong>
                        </div>
                        <div class="h-3 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full w-[5.2%] rounded-full bg-blue-500"></div>
                        </div>
                    </div>

                    <div>
                        <div class="mb-2 flex justify-between text-sm">
                            <span class="font-medium text-slate-600">Failed</span>
                            <strong class="text-slate-800">12 (2.8%)</strong>
                        </div>
                        <div class="h-3 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full w-[2.8%] rounded-full bg-red-500"></div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-bold text-slate-800">Delivery Efficiency</h3>
                <p class="mt-1 text-sm text-slate-500">Illustrative operational indicators.</p>

                <div class="mt-6 grid grid-cols-2 gap-4">

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs text-slate-500">Average Delivery Time</p>
                        <h4 class="mt-2 text-2xl font-black text-slate-800">4.5 hrs</h4>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs text-slate-500">On-Time Delivery</p>
                        <h4 class="mt-2 text-2xl font-black text-slate-800">88%</h4>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs text-slate-500">Active Delivery Agents</p>
                        <h4 class="mt-2 text-2xl font-black text-slate-800">18</h4>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs text-slate-500">Delivery Complaints</p>
                        <h4 class="mt-2 text-2xl font-black text-slate-800">6</h4>
                    </div>

                </div>
            </div>

        </div>

        <!-- Delivery Management Areas -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-bold text-slate-800">Delivery Management Areas</h3>
            <p class="mt-1 text-sm text-slate-500">
                Operational areas for managing professional delivery services.
            </p>

            <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">

                <div class="rounded-xl border border-slate-100 p-4">
                    <h4 class="font-bold text-slate-700">Delivery Assignments</h4>
                    <p class="mt-2 text-sm text-slate-500">Monitor delivery jobs assigned to agents.</p>
                </div>

                <div class="rounded-xl border border-slate-100 p-4">
                    <h4 class="font-bold text-slate-700">Agent Performance</h4>
                    <p class="mt-2 text-sm text-slate-500">Review agent productivity and delivery records.</p>
                </div>

                <div class="rounded-xl border border-slate-100 p-4">
                    <h4 class="font-bold text-slate-700">Delivery Tracking</h4>
                    <p class="mt-2 text-sm text-slate-500">Monitor active deliveries and progress.</p>
                </div>

                <div class="rounded-xl border border-slate-100 p-4">
                    <h4 class="font-bold text-slate-700">Delivery Charges</h4>
                    <p class="mt-2 text-sm text-slate-500">Monitor delivery fees and related charges.</p>
                </div>

                <div class="rounded-xl border border-slate-100 p-4">
                    <h4 class="font-bold text-slate-700">Failed Deliveries</h4>
                    <p class="mt-2 text-sm text-slate-500">Review unsuccessful deliveries and reasons.</p>
                </div>

                <div class="rounded-xl border border-slate-100 p-4">
                    <h4 class="font-bold text-slate-700">Delivery Complaints</h4>
                    <p class="mt-2 text-sm text-slate-500">Monitor delivery-related customer complaints.</p>
                </div>

            </div>
        </div>

    </section>
</template>
<template v-else-if="activeMenu === 'Financial Summary'">
    <section class="space-y-6">

        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-2xl font-black text-slate-800">Financial Summary</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Monitor platform income, vendor settlements, delivery payments and financial obligations.
                </p>
            </div>
            <span class="w-fit rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-700">
                DEMO DATA
            </span>
        </div>

        <!-- Financial KPI Cards -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Total Platform Income</p>
                <h3 class="mt-3 text-2xl font-black text-slate-800">₦845,000</h3>
                <p class="mt-2 text-xs text-green-600">Illustrative commission income</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Vendor Payables</p>
                <h3 class="mt-3 text-2xl font-black text-slate-800">₦1,250,000</h3>
                <p class="mt-2 text-xs text-slate-500">Awaiting vendor settlement</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Delivery Agent Payables</p>
                <h3 class="mt-3 text-2xl font-black text-slate-800">₦185,000</h3>
                <p class="mt-2 text-xs text-slate-500">Illustrative delivery earnings</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Pending Refunds</p>
                <h3 class="mt-3 text-2xl font-black text-slate-800">₦75,000</h3>
                <p class="mt-2 text-xs text-slate-500">Awaiting refund processing</p>
            </div>

        </div>

        <!-- Financial Breakdown -->
        <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-bold text-slate-800">Income & Obligations</h3>
                <p class="mt-1 text-sm text-slate-500">
                    Illustrative overview of platform financial positions.
                </p>

                <div class="mt-6 space-y-5">

                    <div>
                        <div class="mb-2 flex justify-between text-sm">
                            <span class="font-medium text-slate-600">Platform Commission</span>
                            <strong class="text-slate-800">₦845,000</strong>
                        </div>
                        <div class="h-3 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full w-[100%] rounded-full bg-blue-600"></div>
                        </div>
                    </div>

                    <div>
                        <div class="mb-2 flex justify-between text-sm">
                            <span class="font-medium text-slate-600">Vendor Payables</span>
                            <strong class="text-slate-800">₦1,250,000</strong>
                        </div>
                        <div class="h-3 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full w-[75%] rounded-full bg-amber-500"></div>
                        </div>
                    </div>

                    <div>
                        <div class="mb-2 flex justify-between text-sm">
                            <span class="font-medium text-slate-600">Delivery Agent Payables</span>
                            <strong class="text-slate-800">₦185,000</strong>
                        </div>
                        <div class="h-3 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full w-[35%] rounded-full bg-indigo-500"></div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-bold text-slate-800">Payment Overview</h3>
                <p class="mt-1 text-sm text-slate-500">
                    Illustrative payment and settlement indicators.
                </p>

                <div class="mt-6 grid grid-cols-2 gap-4">

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs text-slate-500">Successful Payments</p>
                        <h4 class="mt-2 text-2xl font-black text-slate-800">465</h4>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs text-slate-500">Failed Payments</p>
                        <h4 class="mt-2 text-2xl font-black text-slate-800">15</h4>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs text-slate-500">Completed Settlements</p>
                        <h4 class="mt-2 text-2xl font-black text-slate-800">320</h4>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs text-slate-500">Pending Settlements</p>
                        <h4 class="mt-2 text-2xl font-black text-slate-800">45</h4>
                    </div>

                </div>
            </div>

        </div>

        <!-- Financial Management Areas -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-bold text-slate-800">Financial Management Areas</h3>
            <p class="mt-1 text-sm text-slate-500">
                Key financial control and reporting functions.
            </p>

            <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">

                <div class="rounded-xl border border-slate-100 p-4">
                    <h4 class="font-bold text-slate-700">Payment Monitoring</h4>
                    <p class="mt-2 text-sm text-slate-500">Review payment transactions and payment status.</p>
                </div>

                <div class="rounded-xl border border-slate-100 p-4">
                    <h4 class="font-bold text-slate-700">Vendor Settlements</h4>
                    <p class="mt-2 text-sm text-slate-500">Monitor and reconcile vendor payouts.</p>
                </div>

                <div class="rounded-xl border border-slate-100 p-4">
                    <h4 class="font-bold text-slate-700">Delivery Payments</h4>
                    <p class="mt-2 text-sm text-slate-500">Track professional delivery agent earnings and payments.</p>
                </div>

                <div class="rounded-xl border border-slate-100 p-4">
                    <h4 class="font-bold text-slate-700">Refund Management</h4>
                    <p class="mt-2 text-sm text-slate-500">Review refunds and customer reimbursement requests.</p>
                </div>

                <div class="rounded-xl border border-slate-100 p-4">
                    <h4 class="font-bold text-slate-700">Commission Management</h4>
                    <p class="mt-2 text-sm text-slate-500">Monitor platform commission calculations.</p>
                </div>

                <div class="rounded-xl border border-slate-100 p-4">
                    <h4 class="font-bold text-slate-700">Financial Reports</h4>
                    <p class="mt-2 text-sm text-slate-500">Review income, expenses and settlement reports.</p>
                </div>

            </div>
        </div>

    </section>
</template>
                    </main>
    </div>
</template>

<style scoped>
/* Professional PAYONDELIVERY dashboard typography */

:deep(body) {
    font-family: 'Instrument Sans', Arial, sans-serif;
}

/* Main dashboard typography */
:deep(main) {
    font-weight: 600;
    color: #17243a;
}

:deep(main h1),
:deep(main h2),
:deep(main h3),
:deep(main h4) {
    font-weight: 800 !important;
    letter-spacing: -0.35px;
    color: #17243a;
}
/* KPI numbers */
:deep(main .text-2xl),
:deep(main .text-3xl),
:deep(main .text-xl) {
    font-weight: 900 !important;
    letter-spacing: -0.7px;
}

/* KPI labels and descriptions */
:deep(main .text-xs),
:deep(main .text-sm) {
    font-weight: 600;
}

/* Table headings and content */
:deep(table th) {
    font-weight: 800 !important;
    color: #26354d;
}

:deep(table td) {
    font-weight: 600;
}

/* Buttons */
:deep(main button) {
    font-weight: 700;
}

/* Cards */
:deep(main .rounded-xl.border) {
    border-color: #dce2eb;
    box-shadow: 0 2px 5px rgba(15, 23, 42, 0.045);
}
</style>
