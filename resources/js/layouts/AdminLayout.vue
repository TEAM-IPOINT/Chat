
<script setup>
import { ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import AdminSidebar from '@/components/admin/AdminSidebar.vue';
import AdminHeader from '@/components/admin/AdminHeader.vue';

const sidebarCollapsed = ref(false);
const mobileSidebarOpen = ref(false);

const page = usePage();

watch(
    () => page.url,
    () => {
        mobileSidebarOpen.value = false;
    }
);
</script>

<template>
    <div class="min-h-screen bg-[#F5F7FB]">

        <!-- Desktop Sidebar -->
        <aside
            class="fixed inset-y-0 left-0 z-40 hidden transition-all duration-300 lg:block"
            :class="sidebarCollapsed ? 'w-[76px]' : 'w-[260px]'"
        >
            <AdminSidebar :collapsed="sidebarCollapsed" />
        </aside>

        <!-- Mobile Overlay -->
        <div
            v-if="mobileSidebarOpen"
            class="fixed inset-0 z-40 bg-slate-950/50 lg:hidden"
            @click="mobileSidebarOpen = false"
        ></div>

        <!-- Mobile Sidebar -->
        <aside
            class="fixed inset-y-0 left-0 z-50 w-[280px] transition-transform duration-300 lg:hidden"
            :class="mobileSidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <AdminSidebar :collapsed="false" />
        </aside>

        <!-- Main Workspace -->
        <div
            class="min-h-screen transition-all duration-300"
            :class="sidebarCollapsed ? 'lg:ml-[76px]' : 'lg:ml-[260px]'"
        >
            <AdminHeader
                :collapsed="sidebarCollapsed"
                @toggle-sidebar="sidebarCollapsed = !sidebarCollapsed"
                @toggle-mobile-sidebar="mobileSidebarOpen = !mobileSidebarOpen"
            />

            <main class="min-h-[calc(100vh-64px)] p-4 sm:p-5 lg:p-6">
                <slot />
            </main>

            <footer class="border-t border-slate-200 bg-white px-6 py-4 text-center text-[10px] text-slate-400">
                © {{ new Date().getFullYear() }} PAYONDELIVERY. All rights reserved.
            </footer>
        </div>

    </div>
</template>
