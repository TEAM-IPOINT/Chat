<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import {
    LayoutDashboard,
    Users,
    Store,
    UserRound,
    Package,
    Tags,
    ShoppingCart,
    Truck,
    Bike,
    CreditCard,
    Wallet,
    ShieldCheck,
    ChartNoAxesCombined,
    Bell,
    Settings,
    FileText,
    ChevronDown,
} from 'lucide-vue-next';

defineProps({
    collapsed: {
        type: Boolean,
        default: false,
    },
});

const page = usePage();

const navigation = [
    {
        title: 'Dashboard',
        icon: LayoutDashboard,
        items: [
            { label: 'Executive Overview', href: '/dashboard', permission: 'dashboard.view' },
        ],
    },
    {
        title: 'User Management',
        icon: Users,
        items: [
            { label: 'All Users', href: '/admin/users', permission: 'users.view' },
            { label: 'User Roles', href: '/admin/roles', permission: 'roles.view' },
            { label: 'Roles & Permissions', href: '/admin/permissions', permission: 'roles.manage' },
            { label: 'User Activity', href: '/admin/user-activity', permission: 'audit.view' },
        ],
    },
    {
        title: 'Vendors & Stores',
        icon: Store,
        items: [
            { label: 'All Vendors', href: '/admin/vendors', permission: 'vendors.view' },
            { label: 'Store Profiles', href: '/admin/stores', permission: 'stores.view' },
            { label: 'Vendor Documents', href: '/admin/vendor-documents', permission: 'vendors.view' },
        ],
    },
    {
        title: 'Customers',
        icon: UserRound,
        items: [
            { label: 'All Customers', href: '/admin/customers', permission: 'users.view' },
        ],
    },
    {
        title: 'Products & Inventory',
        icon: Package,
        items: [
            { label: 'All Products', href: '/admin/products', permission: 'products.view' },
            { label: 'Inventory Management', href: '/admin/inventory', permission: 'inventory.manage' },
        ],
    },
    {
        title: 'Categories & Brands',
        icon: Tags,
        items: [
            { label: 'Main Categories', href: '/admin/categories', permission: 'categories.manage' },
            { label: 'Product Brands', href: '/admin/brands', permission: 'brands.manage' },
        ],
    },
    {
        title: 'Orders',
        icon: ShoppingCart,
        items: [
            { label: 'All Orders', href: '/admin/orders', permission: 'orders.view' },
        ],
    },
    {
        title: 'Deliveries & Logistics',
        icon: Truck,
        items: [
            { label: 'All Deliveries', href: '/admin/deliveries', permission: 'deliveries.view' },
        ],
    },
    {
        title: 'Delivery Agents',
        icon: Bike,
        items: [
            { label: 'All Delivery Agents', href: '/admin/delivery-agents', permission: 'deliveries.view' },
        ],
    },
    {
        title: 'Payments & Transactions',
        icon: CreditCard,
        items: [
            { label: 'Payments', href: '/admin/payments', permission: 'payments.view' },
        ],
    },
    {
        title: 'Settlements & Payouts',
        icon: Wallet,
        items: [
            { label: 'Settlements', href: '/admin/settlements', permission: 'settlements.view' },
        ],
    },
    {
        title: 'Disputes & Refunds',
        icon: ShieldCheck,
        items: [
            { label: 'Disputes', href: '/admin/disputes', permission: 'disputes.view' },
        ],
    },
    {
        title: 'Reports & Analytics',
        icon: ChartNoAxesCombined,
        items: [
            { label: 'Reports', href: '/admin/reports', permission: 'reports.view' },
        ],
    },
    {
        title: 'Notifications',
        icon: Bell,
        items: [
            { label: 'Notification Centre', href: '/admin/notifications', permission: 'support.view' },
        ],
    },
    {
        title: 'System Settings',
        icon: Settings,
        items: [
            { label: 'Platform Settings', href: '/admin/settings', permission: 'settings.manage' },
        ],
    },
    {
        title: 'Audit Logs',
        icon: FileText,
        items: [
            { label: 'Audit Logs', href: '/admin/audit-logs', permission: 'audit.view' },
        ],
    },
];

const permissions = computed(
    () => page.props.auth?.user?.permissions ?? []
);

const filteredNavigation = computed(() =>
    navigation
        .map(group => ({
            ...group,
            items: group.items.filter(item =>
                permissions.value.includes(item.permission)
            ),
        }))
        .filter(group => group.items.length > 0)
);

const isActive = (href) => {
    const current = page.url.split('?')[0];

    return current === href || current.startsWith(`${href}/`);
};
</script>

<template>
    <aside
        class="flex h-full flex-col bg-[#102448] text-white"
        :class="collapsed ? 'w-[76px]' : 'w-[260px]'"
    >
        <div class="flex h-16 shrink-0 items-center border-b border-white/10 px-4">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-600 font-black">
                P
            </div>

            <div v-if="!collapsed" class="ml-3 min-w-0">
                <h1 class="truncate text-sm font-extrabold">PAYONDELIVERY</h1>
                <p class="text-[9px] uppercase tracking-widest text-blue-300">
                    Administration
                </p>
            </div>
        </div>

        <nav class="flex-1 space-y-2 overflow-y-auto p-3">
            <div v-for="group in filteredNavigation" :key="group.title">
                <div
                    v-if="!collapsed"
                    class="mb-2 px-2 pt-3 text-[9px] font-bold uppercase tracking-widest text-slate-400"
                >
                    {{ group.title }}
                </div>

                <div v-else class="mb-2 border-t border-white/10 pt-2"></div>

                <Link
                    v-for="item in group.items"
                    :key="item.href"
                    :href="item.href"
                    :title="collapsed ? item.label : ''"
                    class="mb-1 flex items-center gap-3 rounded-lg px-3 py-2.5 text-xs transition"
                    :class="isActive(item.href)
                        ? 'bg-blue-600 text-white shadow-lg'
                        : 'text-slate-300 hover:bg-white/10 hover:text-white'"
                >
                    <component
                        :is="group.icon"
                        class="h-4 w-4 shrink-0"
                    />

                    <span v-if="!collapsed" class="truncate">
                        {{ item.label }}
                    </span>
                </Link>
            </div>
        </nav>

        <div class="shrink-0 border-t border-white/10 p-3">
            <div class="flex items-center gap-3 rounded-lg bg-white/5 p-2">
                <ShieldCheck class="h-5 w-5 shrink-0 text-blue-300" />

                <span v-if="!collapsed" class="text-[10px] text-slate-300">
                    Secure Administration
                </span>
            </div>
        </div>
    </aside>
</template>
