<script setup>
import Alo45Layout from '@/Layouts/Alo45Layout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';

const props = defineProps({
    stats: Object,
    categorias: Object,
});

// ── Contador animado ──────────────────────────────────────
const animatedStats = ref({
    total_unidades: 0,
    total_conductores: 0,
    activos: 0,
    mantenimiento: 0,
});

const animateCount = (key, target, duration = 1200) => {
    const start = 0;
    const steps = 60;
    const increment = target / steps;
    let current = start;
    let step = 0;
    const timer = setInterval(() => {
        step++;
        current = Math.min(Math.round(increment * step), target);
        animatedStats.value[key] = current;
        if (step >= steps) clearInterval(timer);
    }, duration / steps);
};

onMounted(() => {
    setTimeout(() => {
        animateCount('total_unidades',     props.stats.total_unidades);
        animateCount('total_conductores',  props.stats.total_conductores, 1400);
        animateCount('activos',            props.stats.activos, 1000);
        animateCount('mantenimiento',      props.stats.mantenimiento, 800);
    }, 300);
});

// ── Tarjetas de categoría ────────────────────────────────
const categoryCards = [
    {
        key: 'supervision',
        label: 'Supervisión',
        desc: 'Control general de flota',
        gradient: 'linear-gradient(135deg, #00983F 0%, #005a25 100%)',
        glow: 'rgba(0,152,63,0.35)',
        svg: `<svg viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="28" cy="28" r="24" fill="rgba(255,255,255,0.12)"/>
            <ellipse cx="28" cy="28" rx="18" ry="11" fill="rgba(255,255,255,0.85)"/>
            <circle cx="28" cy="28" r="6" fill="#00983F"/>
            <circle cx="28" cy="28" r="3" fill="white"/>
            <circle cx="28" cy="28" r="1.5" fill="#00983F"/>
            <line x1="10" y1="28" x2="16" y2="28" stroke="rgba(255,255,255,0.5)" stroke-width="2" stroke-linecap="round"/>
            <line x1="40" y1="28" x2="46" y2="28" stroke="rgba(255,255,255,0.5)" stroke-width="2" stroke-linecap="round"/>
            <line x1="28" y1="10" x2="28" y2="16" stroke="rgba(255,255,255,0.5)" stroke-width="2" stroke-linecap="round"/>
        </svg>`,
    },
    {
        key: 'san_pablo',
        label: 'San Pablo',
        desc: 'Ruta San Pablo',
        gradient: 'linear-gradient(135deg, #2563EB 0%, #1e3a8a 100%)',
        glow: 'rgba(37,99,235,0.35)',
        svg: `<svg viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="28" cy="28" r="24" fill="rgba(255,255,255,0.12)"/>
            <path d="M28 12C21 12 15 18 15 25C15 35 28 46 28 46C28 46 41 35 41 25C41 18 35 12 28 12Z" fill="rgba(255,255,255,0.85)"/>
            <circle cx="28" cy="25" r="6" fill="#2563EB"/>
            <circle cx="28" cy="25" r="3" fill="white"/>
        </svg>`,
    },
    {
        key: 'cerro_verde',
        label: 'Cerro Verde',
        desc: 'Minera Cerro Verde',
        gradient: 'linear-gradient(135deg, #059669 0%, #064e3b 100%)',
        glow: 'rgba(5,150,105,0.35)',
        svg: `<svg viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="28" cy="28" r="24" fill="rgba(255,255,255,0.12)"/>
            <path d="M8 42L18 24L26 34L31 26L44 42H8Z" fill="rgba(255,255,255,0.85)"/>
            <path d="M16 42L23 29L29 37L33 31L42 42H16Z" fill="rgba(255,255,255,0.55)"/>
            <circle cx="40" cy="17" r="5" fill="rgba(255,220,50,0.9)"/>
            <line x1="40" y1="12" x2="40" y2="8" stroke="rgba(255,220,50,0.7)" stroke-width="1.5" stroke-linecap="round"/>
        </svg>`,
    },
    {
        key: 'mitsui',
        label: 'Mitsui',
        desc: 'Ruta empresarial',
        gradient: 'linear-gradient(135deg, #7C3AED 0%, #3b0764 100%)',
        glow: 'rgba(124,58,237,0.35)',
        svg: `<svg viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="28" cy="28" r="24" fill="rgba(255,255,255,0.12)"/>
            <rect x="12" y="26" width="32" height="20" rx="2" fill="rgba(255,255,255,0.85)"/>
            <rect x="16" y="30" width="6" height="6" rx="1" fill="#7C3AED"/>
            <rect x="25" y="30" width="6" height="6" rx="1" fill="#7C3AED"/>
            <rect x="34" y="30" width="6" height="6" rx="1" fill="#7C3AED"/>
            <rect x="20" y="38" width="6" height="8" rx="1" fill="#7C3AED"/>
            <rect x="30" y="38" width="6" height="8" rx="1" fill="#7C3AED"/>
            <path d="M8 26L28 12L48 26H8Z" fill="rgba(255,255,255,0.65)"/>
            <rect x="24" y="14" width="8" height="6" rx="1" fill="rgba(255,220,50,0.9)"/>
        </svg>`,
    },
    {
        key: 'otros',
        label: 'Otros',
        desc: 'Flota general',
        gradient: 'linear-gradient(135deg, #64748b 0%, #1e293b 100%)',
        glow: 'rgba(100,116,139,0.35)',
        svg: `<svg viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="28" cy="28" r="24" fill="rgba(255,255,255,0.12)"/>
            <rect x="9" y="25" width="38" height="15" rx="4" fill="rgba(255,255,255,0.85)"/>
            <path d="M13 25L18 16H38L43 25H13Z" fill="rgba(255,255,255,0.65)"/>
            <circle cx="18" cy="40" r="5" fill="#475569"/>
            <circle cx="18" cy="40" r="2.5" fill="white"/>
            <circle cx="38" cy="40" r="5" fill="#475569"/>
            <circle cx="38" cy="40" r="2.5" fill="white"/>
            <rect x="22" y="28" width="12" height="8" rx="2" fill="#94a3b8"/>
            <rect x="12" y="28" width="8" height="8" rx="2" fill="#94a3b8" fill-opacity="0.6"/>
            <rect x="36" y="28" width="8" height="8" rx="2" fill="#94a3b8" fill-opacity="0.6"/>
        </svg>`,
    },
];
</script>

<template>
    <Alo45Layout>
        <Head title="Panel — Taxi ALÓ45 Supervisión" />

        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-white/60">Sistema de Supervisión</p>
                    <h1 class="mt-1 text-2xl font-black sm:text-3xl">Panel de Control</h1>
                    <p class="mt-1 text-sm text-white/70">
                        <span class="font-bold text-white">{{ stats.total_unidades.toLocaleString() }}</span>
                        unidades registradas en la flota ALÓ45
                    </p>
                </div>
                <div class="hidden sm:block">
                    <div class="rounded-xl bg-white/10 px-4 py-3 text-right backdrop-blur-sm">
                        <p class="text-xs text-white/60">Hoy</p>
                        <p class="text-sm font-bold text-white">
                            {{ new Date().toLocaleDateString('es-PE', { weekday: 'long', day: 'numeric', month: 'short' }) }}
                        </p>
                    </div>
                </div>
            </div>
        </template>

        <!-- KPI cards con contador animado -->
        <div class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <!-- Total unidades -->
            <div class="card-hover group relative overflow-hidden rounded-2xl bg-white p-5 shadow-card border border-gray-100">
                <div class="absolute right-0 top-0 h-20 w-20 translate-x-6 -translate-y-6 rounded-full bg-alo-green/8"></div>
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Total Unidades</p>
                        <p class="mt-2 text-4xl font-black text-gradient-green stat-number animate-count">
                            {{ animatedStats.total_unidades.toLocaleString() }}
                        </p>
                    </div>
                    <div class="rounded-xl bg-alo-green/10 p-2.5">
                        <svg class="h-5 w-5 text-alo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0zM13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-3 h-1 w-full overflow-hidden rounded-full bg-gray-100">
                    <div class="h-full rounded-full bg-gradient-to-r from-alo-green to-green-400 transition-all duration-1000"
                         :style="`width: ${animatedStats.total_unidades > 0 ? 100 : 0}%`"></div>
                </div>
            </div>

            <!-- Conductores -->
            <div class="card-hover group relative overflow-hidden rounded-2xl bg-white p-5 shadow-card border border-gray-100">
                <div class="absolute right-0 top-0 h-20 w-20 translate-x-6 -translate-y-6 rounded-full bg-alo-red/8"></div>
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Conductores</p>
                        <p class="mt-2 text-4xl font-black text-alo-red stat-number animate-count delay-100">
                            {{ animatedStats.total_conductores.toLocaleString() }}
                        </p>
                    </div>
                    <div class="rounded-xl bg-alo-red/10 p-2.5">
                        <svg class="h-5 w-5 text-alo-red" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                </div>
                <Link :href="route('conductores.index')"
                      class="mt-3 flex items-center gap-1 text-xs font-semibold text-alo-green transition hover:gap-2">
                    Ver listado completo
                    <svg class="h-3 w-3 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </Link>
            </div>

            <!-- Activas -->
            <div class="card-hover group relative overflow-hidden rounded-2xl bg-white p-5 shadow-card border border-gray-100">
                <div class="absolute right-0 top-0 h-20 w-20 translate-x-6 -translate-y-6 rounded-full bg-green-400/8"></div>
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Activas</p>
                        <p class="mt-2 text-4xl font-black text-alo-black stat-number animate-count delay-200">
                            {{ animatedStats.activos.toLocaleString() }}
                        </p>
                    </div>
                    <div class="rounded-xl bg-green-100 p-2.5">
                        <div class="h-5 w-5 flex items-center justify-center">
                            <div class="h-3 w-3 rounded-full bg-alo-green pulse-ring"></div>
                        </div>
                    </div>
                </div>
                <div class="mt-3 flex items-center gap-1.5">
                    <div class="h-2 w-2 rounded-full bg-alo-green"></div>
                    <span class="text-xs text-gray-400">En servicio actualmente</span>
                </div>
            </div>

            <!-- Mantenimiento -->
            <div class="card-hover group relative overflow-hidden rounded-2xl bg-white p-5 shadow-card border border-gray-100">
                <div class="absolute right-0 top-0 h-20 w-20 translate-x-6 -translate-y-6 rounded-full bg-orange-400/8"></div>
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Mantenimiento</p>
                        <p class="mt-2 text-4xl font-black text-orange-500 stat-number animate-count delay-300">
                            {{ animatedStats.mantenimiento.toLocaleString() }}
                        </p>
                    </div>
                    <div class="rounded-xl bg-orange-100 p-2.5">
                        <svg class="h-5 w-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-3 flex items-center gap-1.5">
                    <div class="h-2 w-2 rounded-full bg-orange-400"></div>
                    <span class="text-xs text-gray-400">Fuera de servicio</span>
                </div>
            </div>
        </div>

        <!-- Título sección zonas -->
        <div class="mb-4 flex items-center gap-3">
            <h2 class="text-lg font-black text-alo-black">Supervisión por zona</h2>
            <div class="flex-1 h-px bg-gradient-to-r from-gray-200 to-transparent"></div>
        </div>

        <!-- Tarjetas de zona -->
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
            <Link
                v-for="(card, idx) in categoryCards"
                :key="card.key"
                :href="route('supervision.index', { categoria: card.key })"
                class="group relative overflow-hidden rounded-2xl p-5 transition-all duration-300 hover:-translate-y-2 cursor-pointer"
                :style="`background: ${card.gradient}; animation-delay: ${idx * 80}ms`"
                :class="`animate-fade-up`"
            >
                <!-- Glow efecto en hover -->
                <div class="absolute inset-0 opacity-0 transition-opacity duration-300 group-hover:opacity-100 rounded-2xl"
                     :style="`box-shadow: 0 20px 50px ${card.glow}`"></div>

                <!-- Círculos decorativos -->
                <div class="absolute -right-6 -top-6 h-28 w-28 rounded-full bg-white/10 transition-transform duration-500 group-hover:scale-125"></div>
                <div class="absolute -bottom-8 -left-4 h-20 w-20 rounded-full bg-white/5 transition-transform duration-500 group-hover:scale-110"></div>

                <!-- Icono -->
                <div class="relative mb-3 h-14 w-14" v-html="card.svg"></div>

                <!-- Info -->
                <p class="relative text-xs font-semibold uppercase tracking-wider text-white/70">{{ card.desc }}</p>
                <p class="relative text-sm font-black text-white">{{ card.label }}</p>
                <p class="relative mt-1 text-4xl font-black text-white stat-number">
                    {{ (stats.categorias[card.key] || 0).toLocaleString() }}
                </p>

                <!-- Flecha hover -->
                <div class="relative mt-3 flex items-center gap-1 text-xs font-bold text-white/60 transition-all duration-200 group-hover:text-white/90 group-hover:gap-2">
                    <span>Supervisar</span>
                    <svg class="h-3 w-3 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </Link>
        </div>

        <!-- Acciones rápidas -->
        <div class="mt-8 flex flex-wrap gap-3">
            <Link
                :href="route('supervision.index')"
                class="btn-shimmer inline-flex items-center gap-2 rounded-xl px-6 py-3 text-sm font-bold text-white shadow-lg"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                Ir a Supervisión
            </Link>
            <Link
                :href="route('unidades.index')"
                class="inline-flex items-center gap-2 rounded-xl border-2 border-alo-green px-6 py-3 text-sm font-bold text-alo-green transition-all duration-200 hover:bg-alo-green hover:text-white hover:shadow-lg"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                </svg>
                Ver todas las unidades
            </Link>
            <Link
                :href="route('importar.index')"
                class="inline-flex items-center gap-2 rounded-xl border-2 border-gray-200 px-6 py-3 text-sm font-bold text-gray-500 transition-all duration-200 hover:border-alo-green hover:text-alo-green"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                </svg>
                Importar Excel
            </Link>
        </div>
    </Alo45Layout>
</template>
