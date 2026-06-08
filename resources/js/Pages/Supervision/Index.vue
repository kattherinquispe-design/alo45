<script setup>
import Alo45Layout from '@/Layouts/Alo45Layout.vue';
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const page = usePage();
const successMsg = page.props.flash?.success;

const props = defineProps({
    categoria:        String,
    categorias:       Object,
    search:           String,
    unidadEncontrada: Object,
    historial:        Array,
    stats:            Object,
    tipos:            Object,
});

// ── Tabs de categoría ─────────────────────────────────────
const categoryIcons = {
    supervision: '👁',
    san_pablo:   '📍',
    cerro_verde: '🏔',
    mitsui:      '🏭',
    otros:       '🚕',
};

const goCategoria = (key) => {
    router.get(route('supervision.index'), { categoria: key }, { preserveState: false });
};

// ── Búsqueda de unidad ────────────────────────────────────
const searchInput = ref(props.search || '');

const buscar = () => {
    router.get(route('supervision.index'), {
        categoria: props.categoria,
        search: searchInput.value.trim() || undefined,
    }, { preserveState: false });
};

const onKeydown = (e) => { if (e.key === 'Enter') buscar(); };

// ── Formulario de falta ───────────────────────────────────
const showFaltaForm = ref(false);
const faltaForm = useForm({
    unidad_id:   props.unidadEncontrada?.id ?? '',
    tipo:        'observacion',
    descripcion: '',
});

watch(() => props.unidadEncontrada, (u) => {
    if (u) {
        faltaForm.unidad_id = u.id;
        showFaltaForm.value  = false;
        faltaForm.reset('tipo', 'descripcion');
    }
});

const submitFalta = () => {
    faltaForm.post(route('supervision.faltas.store'), {
        onSuccess: () => {
            showFaltaForm.value  = false;
            faltaForm.reset('tipo', 'descripcion');
        },
    });
};

// ── Eliminar falta ────────────────────────────────────────
const confirmDeleteFalta = ref(null);
const doDeleteFalta = () => {
    router.delete(route('supervision.faltas.destroy', confirmDeleteFalta.value), {
        onSuccess: () => { confirmDeleteFalta.value = null; },
    });
};

// ── Colores de tipo ───────────────────────────────────────
const tipoColor = {
    observacion:        'bg-yellow-100 text-yellow-800',
    falta_grave:        'bg-orange-100 text-orange-800',
    expulsado:          'bg-red-100 text-red-700',
    tarifa_negociable:  'bg-blue-100 text-blue-700',
    libre:              'bg-green-100 text-green-700',
};

const tipoIcon = {
    observacion:        '⚠️',
    falta_grave:        '🚨',
    expulsado:          '🚫',
    tarifa_negociable:  '💰',
    libre:              '✅',
};
</script>

<template>
    <Alo45Layout>
        <Head title="Supervisión — Taxi ALÓ45" />

        <template #header>
            <div>
                <p class="text-sm font-medium text-white/80">Sistema de Supervisión</p>
                <h1 class="text-2xl font-bold">Registro de Faltas</h1>
                <p class="mt-1 text-sm text-white/70">Busca una unidad, revisa su historial y registra una falta</p>
            </div>
        </template>

        <!-- Tabs de categoría -->
        <div class="mb-6 flex flex-wrap gap-2">
            <button
                v-for="(label, key) in categorias"
                :key="key"
                @click="goCategoria(key)"
                class="flex items-center gap-2 rounded-full px-4 py-1.5 text-sm font-semibold transition"
                :class="categoria === key
                    ? 'bg-alo-green text-white shadow-alo'
                    : 'bg-white text-alo-black shadow-card hover:bg-alo-green/10 hover:text-alo-green'"
            >
                <span>{{ categoryIcons[key] }}</span>
                {{ label }}
            </button>
        </div>

        <!-- Stats rápidas de la categoría -->
        <div class="mb-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
            <div v-for="(label, tipo) in tipos" :key="tipo"
                class="rounded-xl bg-white p-4 shadow-card text-center">
                <p class="text-lg font-black" :class="{
                    'text-yellow-600': tipo === 'observacion',
                    'text-orange-600': tipo === 'falta_grave',
                    'text-alo-red':    tipo === 'expulsado',
                    'text-alo-green':  tipo === 'libre',
                }">{{ (stats[tipo] || 0).toLocaleString() }}</p>
                <p class="text-xs font-medium text-alo-gray-dark mt-0.5">{{ label }}</p>
            </div>
        </div>

        <!-- Buscador de unidad -->
        <div class="mb-6 rounded-xl bg-white p-5 shadow-card">
            <h2 class="mb-3 font-bold text-alo-black">Buscar unidad</h2>
            <div class="flex gap-3">
                <input
                    v-model="searchInput"
                    type="text"
                    placeholder="Ej: 1015, P112, A421..."
                    @keydown="onKeydown"
                    class="flex-1 rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-alo-green focus:outline-none focus:ring-2 focus:ring-alo-green/20"
                />
                <button
                    @click="buscar"
                    class="rounded-lg bg-alo-green px-6 py-2.5 text-sm font-bold text-white transition hover:bg-alo-green-dark"
                >
                    Buscar
                </button>
            </div>
            <p v-if="search && !unidadEncontrada" class="mt-3 text-sm font-semibold text-alo-red">
                No se encontró la unidad "{{ search }}".
            </p>
        </div>

        <!-- Resultado de búsqueda: tarjeta de unidad -->
        <div v-if="unidadEncontrada" class="mb-6 rounded-xl bg-white shadow-card overflow-hidden">
            <!-- Cabecera de la unidad -->
            <div class="flex items-start justify-between bg-alo-green px-5 py-4">
                <div>
                    <p class="text-sm font-medium text-white/80">Unidad encontrada</p>
                    <h2 class="text-2xl font-black text-white">#{{ unidadEncontrada.codigo }}</h2>
                    <p class="text-sm text-white/90 font-mono">{{ unidadEncontrada.placa }}</p>
                </div>
                <button
                    @click="showFaltaForm = true"
                    class="rounded-lg bg-white px-4 py-2 text-sm font-bold text-alo-green shadow transition hover:bg-alo-green hover:text-white hover:shadow-alo"
                >
                    + Registrar falta
                </button>
            </div>

            <!-- Info del conductor y vehículo -->
            <div class="grid gap-4 p-5 sm:grid-cols-2">
                <div>
                    <p class="text-xs font-semibold uppercase text-alo-gray-dark mb-1">Conductor</p>
                    <div v-if="unidadEncontrada.conductor">
                        <p class="font-bold text-alo-black">{{ unidadEncontrada.conductor.nombre }}</p>
                        <p class="text-sm text-alo-gray-dark">DNI: {{ unidadEncontrada.conductor.dni }}</p>
                        <p class="text-sm text-alo-gray-dark">📞 {{ unidadEncontrada.conductor.telefono || '—' }}</p>
                    </div>
                    <p v-else class="text-sm text-gray-400">Sin conductor asignado</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase text-alo-gray-dark mb-1">Vehículo</p>
                    <p class="font-bold text-alo-black">{{ [unidadEncontrada.marca, unidadEncontrada.modelo].filter(Boolean).join(' ') || '—' }}</p>
                    <p class="text-sm text-alo-gray-dark">{{ [unidadEncontrada.color, unidadEncontrada.anio].filter(Boolean).join(' · ') }}</p>
                </div>
            </div>

            <!-- Historial de faltas de esta unidad -->
            <div class="border-t border-gray-100 px-5 pb-5">
                <h3 class="mb-3 pt-4 font-bold text-alo-black">
                    Historial de faltas de esta unidad
                    <span class="ml-1 rounded-full bg-gray-100 px-2 py-0.5 text-xs text-gray-500">{{ unidadEncontrada.faltas.length }}</span>
                </h3>

                <div v-if="unidadEncontrada.faltas.length === 0" class="text-sm text-gray-400 italic">
                    Sin faltas registradas.
                </div>

                <div v-else class="space-y-2">
                    <div
                        v-for="falta in unidadEncontrada.faltas"
                        :key="falta.id"
                        class="flex items-start justify-between rounded-lg border border-gray-100 bg-gray-50 px-4 py-3"
                    >
                        <div class="flex-1">
                            <div class="flex flex-wrap items-center gap-2 mb-1">
                                <span class="text-base">{{ tipoIcon[falta.tipo] }}</span>
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-bold" :class="tipoColor[falta.tipo]">
                                    {{ falta.tipo_label }}
                                </span>
                                <span class="text-xs text-gray-400">{{ falta.fecha_falta }}</span>
                            </div>
                            <p class="text-sm text-alo-black">{{ falta.descripcion }}</p>
                            <p class="mt-1 text-xs text-gray-400">Supervisor: {{ falta.supervisor || '—' }}</p>
                        </div>
                        <button
                            @click="confirmDeleteFalta = falta.id"
                            class="ml-3 text-xs text-gray-300 transition hover:text-alo-red"
                            title="Eliminar falta"
                        >✕</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Historial general de la categoría -->
        <div class="rounded-xl bg-white shadow-card overflow-hidden">
            <div class="border-b border-gray-100 px-5 py-4">
                <h2 class="font-bold text-alo-black">
                    Últimas faltas — {{ categorias[categoria] }}
                    <span class="ml-1 rounded-full bg-gray-100 px-2 py-0.5 text-xs font-normal text-gray-500">últimas 30</span>
                </h2>
            </div>

            <div v-if="historial.length === 0" class="py-12 text-center text-sm text-gray-400 italic">
                No hay faltas registradas en esta categoría.
            </div>

            <div v-else class="divide-y divide-gray-50">
                <div
                    v-for="falta in historial"
                    :key="falta.id"
                    class="flex items-start gap-4 px-5 py-3 hover:bg-gray-50 transition"
                >
                    <div class="w-16 flex-shrink-0 text-center">
                        <p class="font-black text-alo-green text-sm">#{{ falta.unidad_codigo }}</p>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-0.5">
                            <span class="rounded-full px-2 py-0.5 text-xs font-bold" :class="falta.tipo_color">
                                {{ tipoIcon[falta.tipo] }} {{ falta.tipo_label }}
                            </span>
                            <span class="text-xs text-gray-400">{{ falta.fecha_falta }}</span>
                        </div>
                        <p class="text-sm text-alo-black truncate">{{ falta.descripcion }}</p>
                        <p class="text-xs text-gray-400">{{ falta.conductor }} · Sup: {{ falta.supervisor || '—' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── Modal: Registrar Falta ── -->
        <div v-if="showFaltaForm" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div class="w-full max-w-md rounded-xl bg-white shadow-xl">
                <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                    <div>
                        <h2 class="font-bold text-alo-black">Registrar Falta</h2>
                        <p class="text-xs text-gray-400">Unidad #{{ unidadEncontrada?.codigo }} — {{ unidadEncontrada?.conductor?.nombre || 'Sin conductor' }}</p>
                    </div>
                    <button @click="showFaltaForm = false" class="text-gray-400 hover:text-gray-600">✕</button>
                </div>
                <form @submit.prevent="submitFalta" class="space-y-4 px-6 py-5">
                    <input type="hidden" v-model="faltaForm.unidad_id" />

                    <div>
                        <label class="mb-1 block text-sm font-semibold text-alo-black">Tipo de falta *</label>
                        <div class="grid grid-cols-2 gap-2 sm:grid-cols-3">
                            <button
                                v-for="(label, tipo) in tipos"
                                :key="tipo"
                                type="button"
                                @click="faltaForm.tipo = tipo"
                                class="rounded-lg border-2 px-3 py-2 text-sm font-semibold transition"
                                :class="faltaForm.tipo === tipo
                                    ? {
                                        observacion:       'border-yellow-400 bg-yellow-50 text-yellow-800',
                                        falta_grave:       'border-orange-400 bg-orange-50 text-orange-800',
                                        expulsado:         'border-red-400 bg-red-50 text-red-700',
                                        tarifa_negociable: 'border-blue-400 bg-blue-50 text-blue-700',
                                        libre:             'border-green-400 bg-green-50 text-green-700',
                                    }[tipo]
                                    : 'border-gray-200 text-gray-500 hover:border-gray-300'"
                            >
                                {{ tipoIcon[tipo] }} {{ label }}
                            </button>
                        </div>
                        <p v-if="faltaForm.errors.tipo" class="mt-1 text-xs text-red-500">{{ faltaForm.errors.tipo }}</p>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-semibold text-alo-black">Descripción *</label>
                        <textarea
                            v-model="faltaForm.descripcion"
                            rows="4"
                            required
                            maxlength="1000"
                            placeholder="Describe la falta o situación observada..."
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-alo-green focus:outline-none focus:ring-2 focus:ring-alo-green/20"
                        ></textarea>
                        <p class="mt-1 text-right text-xs text-gray-400">{{ faltaForm.descripcion.length }}/1000</p>
                        <p v-if="faltaForm.errors.descripcion" class="text-xs text-red-500">{{ faltaForm.errors.descripcion }}</p>
                    </div>

                    <div class="flex gap-3 pt-1">
                        <button type="button" @click="showFaltaForm = false"
                            class="flex-1 rounded-lg border border-gray-300 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-50">
                            Cancelar
                        </button>
                        <button type="submit" :disabled="faltaForm.processing"
                            class="flex-1 rounded-lg bg-alo-green py-2 text-sm font-bold text-white hover:bg-alo-green-dark disabled:opacity-50">
                            {{ faltaForm.processing ? 'Guardando...' : 'Guardar falta' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ── Modal: Confirmar eliminar falta ── -->
        <div v-if="confirmDeleteFalta" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div class="w-full max-w-sm rounded-xl bg-white p-6 shadow-xl">
                <h2 class="mb-2 font-bold text-alo-black">¿Eliminar esta falta?</h2>
                <p class="mb-6 text-sm text-alo-gray-dark">Esta acción no se puede deshacer.</p>
                <div class="flex gap-3">
                    <button @click="confirmDeleteFalta = null"
                        class="flex-1 rounded-lg border border-gray-300 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-50">
                        Cancelar
                    </button>
                    <button @click="doDeleteFalta"
                        class="flex-1 rounded-lg bg-alo-red py-2 text-sm font-bold text-white hover:bg-alo-red-dark">
                        Eliminar
                    </button>
                </div>
            </div>
        </div>

        <!-- Notificación de éxito flotante -->
        <div v-if="successMsg"
            class="fixed bottom-6 right-6 z-50 rounded-xl bg-alo-green px-5 py-3 text-sm font-bold text-white shadow-alo">
            ✓ {{ successMsg }}
        </div>
    </Alo45Layout>
</template>
