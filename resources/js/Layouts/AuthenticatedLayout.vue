<script setup>
import { ref, computed } from 'vue';
import { usePage, Link } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';

const sidebarOpen = ref(false);
const sidebarMinimized = ref(localStorage.getItem('posbengkel.sidebarMinimized') === 'true');

function toggleSidebarMinimized() {
    sidebarMinimized.value = !sidebarMinimized.value;
    localStorage.setItem('posbengkel.sidebarMinimized', String(sidebarMinimized.value));
}

const page = usePage();
const user = computed(() => page.props.auth?.user || {});
const workshop = computed(() => page.props.workshop || {});
const flash = computed(() => page.props.flash || {});

const isAdmin = computed(() => {
    return user.value.role === 'admin' || user.value.role?.value === 'admin';
});
const dashboardUrl = computed(() => route(isAdmin.value ? 'admin.dashboard' : 'kasir.dashboard'));
const hasTransactionRoutes = computed(() => {
    const prefix = isAdmin.value ? 'admin' : 'kasir';

    return route().has(`${prefix}.transactions.create`)
        && route().has(`${prefix}.transactions.index`);
});
const hasAdminMechanicsRoute = computed(() => route().has('admin.mechanics.index'));
const hasAdminCategoriesRoute = computed(() => route().has('admin.categories.index'));
const hasAdminShiftsRoute = computed(() => route().has('admin.shifts.index'));
const hasAdminSettingsRoute = computed(() => route().has('admin.settings.edit'));
const hasProfileRoute = computed(() => route().has('profile.edit'));
const hasProductRoute = computed(() => route().has(isAdmin.value ? 'admin.products.index' : 'kasir.products.index'));
const hasVehicleRoute = computed(() => route().has(isAdmin.value ? 'admin.vehicles.index' : 'kasir.vehicles.index'));
const hasCashierSessionRoute = computed(() => route().has(isAdmin.value ? 'admin.cashier-sessions.index' : 'kasir.cashier-sessions.index'));

const isRouteActive = (pattern) => {
    return route().current(pattern);
};

</script>

<template>
    <div class="flex h-screen overflow-hidden font-sans text-slate-900 bg-slate-50 antialiased">

        <!-- Overlay Mobile Sidebar -->
        <div
            v-if="sidebarOpen"
            @click="sidebarOpen = false"
            class="fixed inset-0 z-20 bg-black/50 transition-opacity lg:hidden"
        ></div>

        <!-- Sidebar Navigation -->
        <aside
            :class="[
                sidebarOpen ? 'translate-x-0' : '-translate-x-full',
                sidebarMinimized ? 'lg:w-20' : 'lg:w-64'
            ]"
            class="fixed inset-y-0 left-0 z-30 flex flex-col w-64 h-full transition-all duration-300 transform bg-slate-900 lg:translate-x-0 lg:static lg:inset-0 shadow-xl lg:shadow-none"
        >
            <!-- Sidebar Header / Logo -->
            <div
                class="flex items-center py-4 border-b h-16 bg-slate-950 border-slate-800"
                :class="sidebarMinimized ? 'justify-center px-0' : 'justify-between px-6'"
            >
                <a :href="dashboardUrl" class="flex items-center text-white" :class="sidebarMinimized ? 'space-x-0' : 'space-x-3'">
                    <ApplicationLogo class="w-auto h-8 text-blue-500 fill-current shrink-0" />
                    <div v-show="!sidebarMinimized" class="flex flex-col leading-tight overflow-hidden">
                        <span class="text-sm font-black tracking-wider text-white whitespace-nowrap">POS BENGKEL</span>
                        <span class="max-w-44 truncate text-[10px] font-bold text-blue-400 font-mono tracking-widest uppercase" :title="workshop.name || 'Nama bengkel belum diatur'">
                            {{ workshop.name || 'Nama bengkel belum diatur' }}
                        </span>
                    </div>
                </a>
                <button
                    @click="sidebarOpen = false"
                    class="text-gray-400 focus:outline-none lg:hidden"
                    v-show="!sidebarMinimized"
                >
                    <i class="text-xl fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Area Menu Navigation -->
            <nav
                class="flex-1 px-3 py-4 space-y-1.5 overflow-y-auto overflow-x-hidden"
                :class="sidebarMinimized ? 'px-2' : 'px-4'"
            >
                <!-- Dashboard Link -->
                <a
                    :href="dashboardUrl"
                    title="Dashboard"
                    class="flex items-center py-3 text-sm font-bold rounded-xl transition-colors duration-200 group"
                    :class="[
                        isRouteActive('dashboard') || isRouteActive('*.dashboard')
                            ? 'border border-transparent bg-blue-600 text-white shadow-sm'
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white',
                        sidebarMinimized ? 'justify-center px-0' : 'px-4'
                    ]"
                >
                    <i
                        class="fa-solid fa-chart-pie transition-colors"
                        :class="[
                            isRouteActive('dashboard') || isRouteActive('*.dashboard') ? 'text-white' : 'text-slate-400 group-hover:text-white',
                            sidebarMinimized ? 'text-xl' : 'w-5 mr-3 text-lg'
                        ]"
                    ></i>
                    <span v-show="!sidebarMinimized" class="whitespace-nowrap">Dashboard</span>
                </a>

                <details
                    v-if="hasTransactionRoutes"
                    :open="isRouteActive('*.transactions.*') || isRouteActive('*.cashier-sessions.*')"
                    class="group"
                >
                    <summary
                        title="Transaksi"
                        class="flex cursor-pointer list-none items-center rounded-xl py-3 text-sm font-bold transition-colors duration-200 hover:bg-slate-800 hover:text-white [&::-webkit-details-marker]:hidden"
                        :class="[
                            isRouteActive('*.transactions.*') ? 'bg-slate-800 text-white' : 'text-slate-300',
                            sidebarMinimized ? 'justify-center px-0' : 'px-4'
                        ]"
                    >
                        <i
                            class="fa-solid fa-cash-register"
                            :class="sidebarMinimized ? 'text-xl' : 'mr-3 w-5 text-lg text-slate-400'"
                        ></i>
                        <span v-show="!sidebarMinimized" class="flex-1">Transaksi</span>
                        <i v-if="!sidebarMinimized" class="fa-solid fa-chevron-down text-[10px] text-slate-500 transition-transform group-open:rotate-180"></i>
                    </summary>
                    <div class="ml-3 mt-1 space-y-1 border-l border-slate-700 pl-2">
                <Link
                    v-if="hasTransactionRoutes"
                    :href="isAdmin ? route('admin.transactions.create') : route('kasir.transactions.create')"
                    title="POS Kasir"
                    class="flex items-center py-3 text-sm font-bold rounded-xl transition-colors duration-200 group"
                    :class="[
                        isRouteActive('*.transactions.create')
                            ? 'border border-transparent bg-blue-600 text-white shadow-sm'
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white',
                        sidebarMinimized ? 'justify-center px-0' : 'px-4'
                    ]"
                >
                    <i
                        class="fa-solid fa-cash-register transition-colors"
                        :class="[
                            isRouteActive('*.transactions.create') ? 'text-white' : 'text-slate-400 group-hover:text-white',
                            sidebarMinimized ? 'text-xl' : 'w-5 mr-3 text-lg'
                        ]"
                    ></i>
                    <span v-show="!sidebarMinimized" class="whitespace-nowrap">POS Kasir</span>
                </Link>

                <!-- Menu Riwayat Transaksi (Admin & Kasir) -->
                <Link
                    v-if="hasTransactionRoutes"
                    :href="isAdmin ? route('admin.transactions.index') : route('kasir.transactions.index')"
                    title="Riwayat Transaksi"
                    class="flex items-center py-3 text-sm font-bold rounded-xl transition-colors duration-200 group"
                    :class="[
                        isRouteActive('*.transactions.index') || isRouteActive('*.transactions.show')
                            ? 'border border-transparent bg-blue-600 text-white shadow-sm'
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white',
                        sidebarMinimized ? 'justify-center px-0' : 'px-4'
                    ]"
                >
                    <i
                        class="fa-solid fa-receipt transition-colors"
                        :class="[
                            isRouteActive('*.transactions.index') || isRouteActive('*.transactions.show') ? 'text-white' : 'text-slate-400 group-hover:text-white',
                            sidebarMinimized ? 'text-xl' : 'w-5 mr-3 text-lg'
                        ]"
                    ></i>
                    <span v-show="!sidebarMinimized" class="whitespace-nowrap">Riwayat Transaksi</span>
                </Link>

                <Link
                    v-if="hasCashierSessionRoute"
                    :href="route(isAdmin ? 'admin.cashier-sessions.index' : 'kasir.cashier-sessions.index')"
                    title="Sesi Kasir"
                    class="flex items-center py-3 text-sm font-bold rounded-xl transition-colors duration-200 group"
                    :class="[
                        isRouteActive('*.cashier-sessions.*')
                            ? 'border border-transparent bg-blue-600 text-white shadow-sm'
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white',
                        sidebarMinimized ? 'justify-center px-0' : 'px-4'
                    ]"
                >
                    <i
                        class="fa-solid fa-clock-rotate-left transition-colors"
                        :class="[
                            isRouteActive('*.cashier-sessions.*') ? 'text-white' : 'text-slate-400 group-hover:text-white',
                            sidebarMinimized ? 'text-xl' : 'w-5 mr-3 text-lg'
                        ]"
                    ></i>
                    <span v-show="!sidebarMinimized" class="whitespace-nowrap">Sesi Kasir</span>
                </Link>
                    </div>
                </details>

                <details
                    :open="isRouteActive('admin.users.*') || isRouteActive('admin.mechanics.*') || isRouteActive('admin.categories.*') || isRouteActive('admin.shifts.*') || isRouteActive('*.products.*') || isRouteActive('*.vehicles.*')"
                    class="group"
                >
                    <summary
                        title="Master Data"
                        class="flex cursor-pointer list-none items-center rounded-xl py-3 text-sm font-bold text-slate-300 transition-colors duration-200 hover:bg-slate-800 hover:text-white [&::-webkit-details-marker]:hidden"
                        :class="[
                            isRouteActive('admin.users.*') || isRouteActive('admin.mechanics.*') || isRouteActive('admin.categories.*') || isRouteActive('admin.shifts.*') || isRouteActive('*.products.*') || isRouteActive('*.vehicles.*')
                                ? 'bg-slate-800 text-white'
                                : '',
                            sidebarMinimized ? 'justify-center px-0' : 'px-4'
                        ]"
                    >
                        <i class="fa-solid fa-database" :class="sidebarMinimized ? 'text-xl' : 'mr-3 w-5 text-lg text-slate-400'"></i>
                        <span v-show="!sidebarMinimized" class="flex-1">Master Data</span>
                        <i v-if="!sidebarMinimized" class="fa-solid fa-chevron-down text-[10px] text-slate-500 transition-transform group-open:rotate-180"></i>
                    </summary>
                    <div class="ml-3 mt-1 space-y-1 border-l border-slate-700 pl-2">

                <!-- Menu Khusus Admin -->
                <template v-if="isAdmin">
                    <Link
                        :href="route('admin.users.index')"
                        title="Kelola User"
                        class="flex items-center py-3 text-sm font-bold rounded-xl transition-colors duration-200 group"
                        :class="[
                            isRouteActive('admin.users.*')
                                ? 'border border-transparent bg-blue-600 text-white shadow-sm'
                                : 'text-slate-300 hover:bg-slate-800 hover:text-white',
                            sidebarMinimized ? 'justify-center px-0' : 'px-4'
                        ]"
                    >
                        <i
                            class="fa-solid fa-users transition-colors"
                            :class="[
                                isRouteActive('admin.users.*') ? 'text-white' : 'text-slate-400 group-hover:text-white',
                                sidebarMinimized ? 'text-xl' : 'w-5 mr-3 text-lg'
                            ]"
                        ></i>
                        <span v-show="!sidebarMinimized" class="whitespace-nowrap">Kelola User</span>
                    </Link>

                    <Link
                        v-if="hasAdminMechanicsRoute"
                        :href="route('admin.mechanics.index')"
                        title="Kelola Montir"
                        class="flex items-center py-3 text-sm font-bold rounded-xl transition-colors duration-200 group"
                        :class="[
                            isRouteActive('admin.mechanics.*')
                                ? 'border border-transparent bg-blue-600 text-white shadow-sm'
                                : 'text-slate-300 hover:bg-slate-800 hover:text-white',
                            sidebarMinimized ? 'justify-center px-0' : 'px-4'
                        ]"
                    >
                        <i
                            class="fa-solid fa-user-gear transition-colors"
                            :class="[
                                isRouteActive('admin.mechanics.*') ? 'text-white' : 'text-slate-400 group-hover:text-white',
                                sidebarMinimized ? 'text-xl' : 'w-5 mr-3 text-lg'
                            ]"
                        ></i>
                        <span v-show="!sidebarMinimized" class="whitespace-nowrap">Kelola Montir</span>
                    </Link>

                    <Link
                        v-if="hasAdminCategoriesRoute"
                        :href="route('admin.categories.index')"
                        title="Kelola Kategori"
                        class="flex items-center py-3 text-sm font-bold rounded-xl transition-colors duration-200 group"
                        :class="[
                            isRouteActive('admin.categories.*') ? 'border border-transparent bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white',
                            sidebarMinimized ? 'justify-center px-0' : 'px-4'
                        ]"
                    >
                        <i class="fa-solid fa-tags transition-colors" :class="[
                            isRouteActive('admin.categories.*') ? 'text-white' : 'text-slate-400 group-hover:text-white',
                            sidebarMinimized ? 'text-xl' : 'w-5 mr-3 text-lg'
                        ]"></i>
                        <span v-show="!sidebarMinimized" class="whitespace-nowrap">Kelola Kategori</span>
                    </Link>

                    <Link
                        v-if="hasAdminShiftsRoute"
                        :href="route('admin.shifts.index')"
                        title="Kelola Shift"
                        class="flex items-center py-3 text-sm font-bold rounded-xl transition-colors duration-200 group"
                        :class="[
                            isRouteActive('admin.shifts.*') ? 'border border-transparent bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white',
                            sidebarMinimized ? 'justify-center px-0' : 'px-4'
                        ]"
                    >
                        <i class="fa-solid fa-clock transition-colors" :class="[
                            isRouteActive('admin.shifts.*') ? 'text-white' : 'text-slate-400 group-hover:text-white',
                            sidebarMinimized ? 'text-xl' : 'w-5 mr-3 text-lg'
                        ]"></i>
                        <span v-show="!sidebarMinimized" class="whitespace-nowrap">Kelola Shift</span>
                    </Link>
                </template>

                <!-- Menu Produk (Admin & Kasir) -->
                <Link
                    v-if="hasProductRoute"
                    :href="isAdmin ? route('admin.products.index') : route('kasir.products.index')"
                    title="Kelola Produk"
                    class="flex items-center py-3 text-sm font-bold rounded-xl transition-colors duration-200 group"
                    :class="[
                        isRouteActive('*.products.*')
                            ? 'border border-transparent bg-blue-600 text-white shadow-sm'
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white',
                        sidebarMinimized ? 'justify-center px-0' : 'px-4'
                    ]"
                >
                    <i
                        class="fa-solid fa-boxes-stacked transition-colors"
                        :class="[
                            isRouteActive('*.products.*') ? 'text-white' : 'text-slate-400 group-hover:text-white',
                            sidebarMinimized ? 'text-xl' : 'w-5 mr-3 text-lg'
                        ]"
                    ></i>
                    <span v-show="!sidebarMinimized" class="whitespace-nowrap">Katalog Produk</span>
                </Link>

                <!-- Menu Kendaraan (Admin & Kasir) -->
                <Link
                    v-if="hasVehicleRoute"
                    :href="isAdmin ? route('admin.vehicles.index') : route('kasir.vehicles.index')"
                    title="Kelola Kendaraan"
                    class="flex items-center py-3 text-sm font-bold rounded-xl transition-colors duration-200 group"
                    :class="[
                        isRouteActive('*.vehicles.*')
                            ? 'border border-transparent bg-blue-600 text-white shadow-sm'
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white',
                        sidebarMinimized ? 'justify-center px-0' : 'px-4'
                    ]"
                >
                    <i
                        class="fa-solid fa-motorcycle transition-colors"
                        :class="[
                            isRouteActive('*.vehicles.*') ? 'text-white' : 'text-slate-400 group-hover:text-white',
                            sidebarMinimized ? 'text-xl' : 'w-5 mr-3 text-lg'
                        ]"
                    ></i>
                    <span v-show="!sidebarMinimized" class="whitespace-nowrap">Data Kendaraan</span>
                </Link>
                    </div>
                </details>

                <details
                    v-if="isAdmin"
                    :open="isRouteActive('admin.activity-logs.*') || isRouteActive('admin.settings.*')"
                    class="group"
                >
                    <summary
                        title="Pengaturan"
                        class="flex cursor-pointer list-none items-center rounded-xl py-3 text-sm font-bold text-slate-300 transition-colors duration-200 hover:bg-slate-800 hover:text-white [&::-webkit-details-marker]:hidden"
                        :class="[
                            isRouteActive('admin.activity-logs.*') || isRouteActive('admin.settings.*')
                                ? 'bg-slate-800 text-white'
                                : '',
                            sidebarMinimized ? 'justify-center px-0' : 'px-4'
                        ]"
                    >
                        <i class="fa-solid fa-sliders" :class="sidebarMinimized ? 'text-xl' : 'mr-3 w-5 text-lg text-slate-400'"></i>
                        <span v-show="!sidebarMinimized" class="flex-1">Pengaturan</span>
                        <i v-if="!sidebarMinimized" class="fa-solid fa-chevron-down text-[10px] text-slate-500 transition-transform group-open:rotate-180"></i>
                    </summary>
                    <div class="ml-3 mt-1 space-y-1 border-l border-slate-700 pl-2">
                <Link
                    v-if="route().has('admin.activity-logs.index')"
                    :href="route('admin.activity-logs.index')"
                    title="Log Aktivitas"
                    class="flex items-center py-3 text-sm font-bold rounded-xl transition-colors duration-200 group"
                    :class="[
                        isRouteActive('admin.activity-logs.*')
                            ? 'border border-transparent bg-blue-600 text-white shadow-sm'
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white',
                        sidebarMinimized ? 'justify-center px-0' : 'px-4'
                    ]"
                >
                    <i
                        class="fa-solid fa-clock-rotate-left transition-colors"
                        :class="[
                            isRouteActive('admin.activity-logs.*') ? 'text-white' : 'text-slate-400 group-hover:text-white',
                            sidebarMinimized ? 'text-xl' : 'w-5 mr-3 text-lg'
                        ]"
                    ></i>
                    <span v-show="!sidebarMinimized" class="whitespace-nowrap">Log Aktivitas</span>
                </Link>

                <Link
                    v-if="hasAdminSettingsRoute"
                    :href="route('admin.settings.edit')"
                    title="Pengaturan Toko"
                    class="flex items-center py-3 text-sm font-bold rounded-xl transition-colors duration-200 group"
                    :class="[
                        isRouteActive('admin.settings.*')
                            ? 'border border-transparent bg-blue-600 text-white shadow-sm'
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white',
                        sidebarMinimized ? 'justify-center px-0' : 'px-4'
                    ]"
                >
                    <i class="fa-solid fa-store transition-colors" :class="[
                        isRouteActive('admin.settings.*') ? 'text-white' : 'text-slate-400 group-hover:text-white',
                        sidebarMinimized ? 'text-xl' : 'w-5 mr-3 text-lg'
                    ]"></i>
                    <span v-show="!sidebarMinimized" class="whitespace-nowrap">Pengaturan Toko</span>
                </Link>

                    </div>
                </details>

                <Link
                    v-if="hasProfileRoute"
                    :href="route('profile.edit')"
                    title="Profile"
                    class="flex items-center py-3 text-sm font-bold text-slate-300 rounded-xl transition-colors duration-200 group hover:bg-slate-800 hover:text-white"
                    :class="[
                        isRouteActive('profile.*') ? 'bg-blue-600 text-white shadow-sm' : '',
                        sidebarMinimized ? 'justify-center px-0' : 'px-4'
                    ]"
                >
                    <i
                        class="fa-solid fa-user-gear transition-colors"
                        :class="[
                            isRouteActive('profile.*') ? 'text-white' : 'text-slate-400 group-hover:text-white',
                            sidebarMinimized ? 'text-xl' : 'w-5 mr-3 text-lg'
                        ]"
                    ></i>
                    <span v-show="!sidebarMinimized" class="whitespace-nowrap">Profile</span>
                </Link>

                <Link
                    :href="route('logout')"
                    method="post"
                    as="button"
                    title="Logout"
                    class="flex w-full items-center py-3 text-sm font-bold text-slate-300 rounded-xl transition-colors duration-200 group hover:bg-red-500 hover:text-white"
                    :class="sidebarMinimized ? 'justify-center px-0' : 'px-4 text-left'"
                >
                    <i class="fa-solid fa-arrow-right-from-bracket text-slate-400 transition-colors group-hover:text-white" :class="sidebarMinimized ? 'text-xl' : 'w-5 mr-3 text-lg'"></i>
                    <span v-show="!sidebarMinimized" class="whitespace-nowrap">Logout</span>
                </Link>
            </nav>

            <!-- Sidebar Footer Profile -->
            <div
                class="flex items-center p-4 border-t bg-slate-950 border-slate-800 text-slate-400 overflow-hidden"
                :class="sidebarMinimized ? 'justify-center space-x-0' : 'space-x-3'"
            >
                <div class="flex items-center justify-center w-8 h-8 font-bold text-white bg-blue-600 border border-blue-500 rounded-full shrink-0 shadow-[0_0_15px_-3px_rgba(59,130,246,0.5)]">
                    {{ user.name ? user.name.charAt(0).toUpperCase() : 'U' }}
                </div>
                <div v-show="!sidebarMinimized" class="flex-1 truncate">
                    <p class="text-xs font-bold leading-none text-white truncate">{{ user.name }}</p>
                    <span class="text-[9px] text-gray-500 font-mono block mt-1 uppercase tracking-wider">
                        Role: <span :class="isAdmin ? 'text-amber-400' : 'text-blue-400'" class="font-bold">{{ user.role?.value || user.role }}</span>
                    </span>
                </div>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex flex-col flex-1 overflow-x-hidden overflow-y-auto">

            <!-- Header Topbar -->
            <header class="flex items-center justify-between h-16 px-6 bg-white border-b border-slate-100 shadow-sm shrink-0">
                <div class="flex items-center flex-1 min-w-0 mr-4">

                    <!-- Tombol Mobile Sidebar (Off-canvas) -->
                    <button
                        @click="sidebarOpen = !sidebarOpen"
                        class="mr-4 text-slate-500 focus:outline-none lg:hidden shrink-0 hover:text-blue-600 transition-colors"
                    >
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>

                    <!-- Tombol Desktop Sidebar (Minimize) -->
                    <button
                        @click="toggleSidebarMinimized"
                        class="hidden mr-4 text-slate-500 focus:outline-none lg:block shrink-0 hover:text-blue-600 transition-colors"
                        title="Toggle Sidebar"
                    >
                        <i
                            class="fa-solid fa-bars-staggered text-lg transition-transform duration-300"
                            :class="sidebarMinimized ? 'rotate-180' : ''"
                        ></i>
                    </button>

                    <!-- Page Title / Header Slot -->
                    <div v-if="$slots.header" class="w-full truncate">
                        <slot name="header" />
                    </div>
                </div>

                <div class="flex items-center gap-2 text-sm text-slate-600 font-bold">
                    <i class="fa-regular fa-circle-user text-lg"></i>
                    <span class="max-w-40 truncate">{{ user.name }}</span>
                </div>
            </header>

            <!-- Main Page Content -->
            <main class="flex-1 bg-slate-50 p-6">
                <!-- Flash Message Success -->
                <div v-if="flash.success" class="mb-4 overflow-hidden bg-white border border-slate-100 shadow-sm rounded-xl">
                    <div class="p-4 text-green-800 border-l-4 border-green-200 bg-green-50 font-medium">
                        {{ flash.success }}
                    </div>
                </div>

                <!-- Flash Message Error -->
                <div v-if="flash.error" class="mb-4 overflow-hidden bg-white border border-red-100 shadow-sm rounded-xl" role="alert">
                    <div class="flex items-start gap-3 p-4 text-red-800 border-l-4 border-red-400 bg-red-50 font-medium">
                        <span>{{ flash.error }}</span>
                    </div>
                </div>

                <!-- Slot Konten Halaman -->
                <slot />
            </main>

            <!-- Footer -->
            <footer class="mt-auto bg-white border-t border-slate-100">
                <div class="flex items-center justify-center px-6 py-3 mx-auto max-w-7xl">
                    <p class="text-xs text-center text-slate-500">&copy; {{ new Date().getFullYear() }} POS Bengkel System. All rights reserved.</p>
                </div>
            </footer>
        </div>

    </div>
</template>
