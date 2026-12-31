
<script setup>
import { computed } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import {
    Menu,
    PanelLeftClose,
    PanelLeftOpen,
    Search,
    Bell,
    LogOut,
    UserRound,
    ChevronDown,
} from 'lucide-vue-next';

defineProps({
    collapsed: Boolean,
});

const emit = defineEmits([
    'toggle-sidebar',
    'toggle-mobile-sidebar',
]);

const page = usePage();

const user = computed(() => page.props.auth?.user);

const pageTitle = computed(() => {
    const path = page.url.split('?')[0];

    const titles = {
        '/dashboard': 'Dashboard',
        '/admin/orders': 'Order Management',
        '/admin/users': 'User Management',
        '/admin/vendors': 'Vendor Management',
        '/admin/stores': 'Store Management',
        '/admin/customers': 'Customer Management',
        '/admin/products': 'Product Management',
        '/admin/inventory': 'Inventory Management',
        '/admin/categories': 'Categories',
        '/admin/brands': 'Brands',
    };

    return titles[path] ?? 'Platform Administration';
});

const logout = () => {
    router.post('/logout');
};
</script>

<template>
    <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-6">

        <div class="flex min-w-0 items-center gap-3">

            <button
                @click="emit('toggle-mobile-sidebar')"
                class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden"
                aria-label="Open navigation"
            >
                <Menu class="h-5 w-5" />
            </button>

            <button
                @click="emit('toggle-sidebar')"
                class="hidden rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:block"
                aria-label="Toggle sidebar"
            >
                <PanelLeftClose v-if="!collapsed" class="h-5 w-5" />
                <PanelLeftOpen v-else class="h-5 w-5" />
            </button>

            <div class="min-w-0">
                <h1 class="truncate text-sm font-extrabold text-slate-800 sm:text-base">
                    {{ pageTitle }}
                </h1>
                <p class="hidden text-[10px] text-slate-400 sm:block">
                    PAYONDELIVERY Administration Platform
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2 sm:gap-4">

            <div class="hidden items-center rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 md:flex">
                <Search class="h-4 w-4 text-slate-400" />
                <input
                    type="search"
                    placeholder="Search platform..."
                    class="w-36 border-0 bg-transparent text-xs outline-none focus:ring-0 lg:w-48"
                />
            </div>

            <button
                type="button"
                aria-label="Notifications"
                class="relative rounded-lg p-2 text-slate-500 hover:bg-slate-100"
            >
                <Bell class="h-5 w-5" />
                <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-red-500"></span>
            </button>

            <div class="hidden h-8 w-px bg-slate-200 sm:block"></div>

            <div class="flex items-center gap-2">
                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-700">
                    {{ user?.name?.charAt(0)?.toUpperCase() ?? 'A' }}
                </div>

                <div class="hidden min-w-0 sm:block">
                    <p class="max-w-32 truncate text-xs font-bold text-slate-700">
                        {{ user?.name ?? 'Administrator' }}
                    </p>
                    <p class="text-[10px] text-slate-400">
                        {{ user?.roles?.[0]?.replaceAll('_', ' ') ?? 'Admin' }}
                    </p>
                </div>

                <button
                    @click="logout"
                    title="Sign out"
                    aria-label="Sign out"
                    class="rounded-lg p-2 text-slate-500 hover:bg-red-50 hover:text-red-600"
                >
                    <LogOut class="h-4 w-4" />
                </button>
            </div>

        </div>
    </header>
</template>
