<script setup>
import Alo45Logo from '@/Components/Alo45Logo.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { ref, onMounted, onUnmounted } from 'vue';

const page = usePage();
const showingMobile = ref(false);
const scrolled = ref(false);

const navItems = [
    { name: 'Panel',        route: 'dashboard',        icon: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6' },
    { name: 'Supervisión',  route: 'supervision.index', icon: 'M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z' },
    { name: 'Unidades',     route: 'unidades.index',    icon: 'M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0' },
    { name: 'Conductores',  route: 'conductores.index', icon: 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z' },
    { name: 'Importar',     route: 'importar.index',    icon: 'M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12' },
];

const isActive = (routeName) => route().current(routeName);

const handleScroll = () => { scrolled.value = window.scrollY > 10; };
onMounted(() => window.addEventListener('scroll', handleScroll));
onUnmounted(() => window.removeEventListener('scroll', handleScroll));
</script>

<template>
    <div class="min-h-screen" style="background: linear-gradient(160deg, #f0faf4 0%, #f4f4f4 50%, #fafafa 100%)">

        <!-- Top bar -->
        <div class="bg-alo-black py-2 text-center text-xs text-white">
            <span class="font-bold text-alo-green">📞 (054) 454545</span>
            <span class="mx-3 text-white/30">|</span>
            <a href="mailto:info@taxialo45.com.pe"
               class="text-white/60 transition-colors duration-200 hover:text-alo-green">
                info@taxialo45.com.pe
            </a>
        </div>

        <!-- Navbar -->
        <nav class="sticky top-0 z-50 transition-all duration-300"
             :class="scrolled
                ? 'bg-white/95 backdrop-blur-md shadow-lg border-b border-gray-100'
                : 'bg-white border-b border-gray-100 shadow-sm'">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-18 items-center justify-between py-3">

                    <!-- Logo + nombre -->
                    <Link :href="route('dashboard')" class="group flex items-center gap-3">
                        <div class="relative">
                            <div class="absolute inset-0 rounded-full bg-alo-green/20 blur-md opacity-0 transition-opacity duration-300 group-hover:opacity-100"></div>
                            <Alo45Logo size="sm" :show-subtitle="false" class="relative" />
                        </div>
                        <div class="hidden border-l-2 border-gray-100 pl-3 sm:block">
                            <p class="text-base font-black text-alo-black leading-tight">Taxi ALÓ45</p>
                            <p class="text-[10px] font-semibold uppercase tracking-widest text-alo-green">
                                Sistema de Supervisión
                            </p>
                        </div>
                    </Link>

                    <!-- Nav links desktop -->
                    <div class="hidden md:flex md:items-center md:gap-1">
                        <Link
                            v-for="item in navItems"
                            :key="item.route"
                            :href="route(item.route)"
                            class="group relative flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-semibold transition-all duration-200"
                            :class="isActive(item.route)
                                ? 'bg-alo-green text-white shadow-md shadow-alo-green/30'
                                : 'text-gray-600 hover:bg-gray-100 hover:text-alo-green'"
                        >
                            <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" :d="item.icon" />
                            </svg>
                            {{ item.name }}
                            <!-- Indicador activo -->
                            <span v-if="isActive(item.route)"
                                  class="absolute -bottom-1 left-1/2 h-0.5 w-4 -translate-x-1/2 rounded-full bg-white/60"></span>
                        </Link>
                    </div>

                    <!-- Usuario + logout -->
                    <div class="flex items-center gap-3">
                        <div class="hidden items-center gap-2 rounded-full bg-gray-100 px-3 py-1.5 sm:flex">
                            <div class="flex h-6 w-6 items-center justify-center rounded-full bg-alo-green text-xs font-black text-white">
                                {{ page.props.auth.user.name.charAt(0).toUpperCase() }}
                            </div>
                            <span class="text-xs font-semibold text-gray-700">{{ page.props.auth.user.name }}</span>
                        </div>
                        <Link
                            :href="route('logout')"
                            method="post"
                            as="button"
                            class="flex items-center gap-1.5 rounded-lg border-2 border-alo-red/70 px-3 py-1.5 text-xs font-bold text-alo-red transition-all duration-200 hover:bg-alo-red hover:text-white hover:shadow-md hover:shadow-alo-red/20"
                        >
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            Salir
                        </Link>

                        <!-- Hamburguesa móvil -->
                        <button
                            class="rounded-lg p-2 text-gray-500 transition hover:bg-gray-100 md:hidden"
                            @click="showingMobile = !showingMobile"
                        >
                            <svg class="h-5 w-5 transition-transform duration-200"
                                 :class="showingMobile ? 'rotate-90' : ''"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path v-if="!showingMobile" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                                <path v-else stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Mobile menu -->
                <Transition
                    enter-active-class="transition-all duration-200 ease-out"
                    enter-from-class="opacity-0 -translate-y-2"
                    enter-to-class="opacity-100 translate-y-0"
                    leave-active-class="transition-all duration-150 ease-in"
                    leave-from-class="opacity-100 translate-y-0"
                    leave-to-class="opacity-0 -translate-y-2"
                >
                    <div v-show="showingMobile" class="border-t border-gray-100 pb-3 pt-2 md:hidden">
                        <Link
                            v-for="item in navItems"
                            :key="item.route"
                            :href="route(item.route)"
                            class="flex items-center gap-2 rounded-lg px-3 py-2.5 text-sm font-semibold transition"
                            :class="isActive(item.route)
                                ? 'bg-alo-green text-white'
                                : 'text-gray-600 hover:bg-gray-100'"
                            @click="showingMobile = false"
                        >
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" :d="item.icon" />
                            </svg>
                            {{ item.name }}
                        </Link>
                    </div>
                </Transition>
            </div>
        </nav>

        <!-- Hero strip -->
        <div class="hero-strip py-7 text-white">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="animate-fade-down">
                    <slot name="header" />
                </div>
            </div>
        </div>

        <!-- Contenido principal -->
        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="animate-fade-up">
                <slot />
            </div>
        </main>

        <!-- Footer -->
        <footer class="mt-12 border-t border-gray-200 bg-white">
            <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                <div class="flex flex-col items-center gap-4 sm:flex-row sm:justify-between">
                    <div class="flex items-center gap-3">
                        <Alo45Logo size="sm" :show-subtitle="false" class="opacity-80" />
                        <div>
                            <p class="text-sm font-bold text-alo-black">Taxi ALÓ45</p>
                            <p class="text-xs text-gray-400">Sistema de Supervisión Interna</p>
                        </div>
                    </div>
                    <div class="text-center sm:text-right">
                        <p class="text-xs text-gray-400">© {{ new Date().getFullYear() }} taxialo45.com.pe</p>
                        <p class="text-xs text-gray-300">Vive la experiencia ALÓ45 — Arequipa</p>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</template>
