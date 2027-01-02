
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
} from 'lucide-vue-next';

import { adminNavigation } from '@/config/admin-navigation.js';

defineProps({
    collapsed: {
        type: Boolean,
        default: false,
    },
});

const page = usePage();

const iconMap = {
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
};

const permissions = computed(
    () => page.props.auth?.user?.permissions ?? []
);

const filteredNavigation = computed(() =>
    adminNavigation
        .map(group => ({
            ...group,
            iconComponent: iconMap[group.icon],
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
                        :is="group.iconComponent"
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
