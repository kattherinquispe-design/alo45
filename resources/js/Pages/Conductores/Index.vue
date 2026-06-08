<script setup>
import Alo45Layout from '@/Layouts/Alo45Layout.vue';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const page = usePage();
const importResult = page.props.flash?.importResult;
const successMsg  = page.props.flash?.success;

const props = defineProps({
    conductores: Object,
    filters: Object,
    stats: Object,
});

// ── Filtros ────────────────────────────────────────────────
const search = ref(props.filters.search || '');
const estado = ref(props.filters.estado || '');
let searchTimeout = null;

const applyFilters = () => {
    router.get(route('conductores.index'), {
        search: search.value || undefined,
        estado: estado.value || undefined,
    }, { preserveState: true, replace: true });
};

watch(search, () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => applyFilters(), 400);
});
watch(estado, () => applyFilters());

// ── Modal agregar conductor ────────────────────────────────
const showAdd = ref(false);
const form = useForm({
    nombre:   '',
    dni:      '',
    telefono: '',
    estado:   'activo',
});

const submitAdd = () => {
    form.post(route('conductores.store'), {
        onSuccess: () => {
            showAdd.value = false;
            form.reset();
        },
    });
};

// ── Eliminar conductor ────────────────────────────────────
const confirmDelete = ref(null); // id del conductor a eliminar

const doDelete = () => {
    router.delete(route('conductores.destroy', confirmDelete.value), {
        onSuccess: () => { confirmDelete.value = null; },
    });
};

// ── Estilos estado ────────────────────────────────────────
const estadoClass = (e) => ({
    activo:     'bg-green-100 text-alo-green',
    inactivo:   'bg-gray-100 text-gray-500',
    suspendido: 'bg-red-100 text-alo-red',
}[e] || 'bg-gray-100 text-gray-500');
</script>

<template>
    <Alo45Layout>
        <Head title="Conductores — Taxi ALÓ45" />

        <template #header>
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h1 class="text-2xl font-bold">Listado de Conductores</h1>
                    <p class="mt-1 text-sm text-white/70">{{ stats.total.toLocaleString() }} conductores registrados</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <input
                        v-model="search"
                        type="search"
                        placeholder="Buscar nombre, DNI, teléfono o unidad..."
                        class="w-full rounded-lg border-0 bg-white/20 px-4 py-2 text-sm text-white placeholder-white/60 backdrop-blur focus:bg-white focus:text-alo-black focus:outline-none lg:w-72"
                    />
                    <select
                        v-model="estado"
                        class="rounded-lg border-0 bg-white/20 px-4 py-2 text-sm text-white backdrop-blur focus:bg-white focus:text-alo-black focus:outline-none"
                    >
                        <option value="" class="text-alo-black">Todos los estados</option>
                        <option value="activo" class="text-alo-black">Activo ({{ stats.activos.toLocaleString() }})</option>
                        <option value="inactivo" class="text-alo-black">Inactivo ({{ stats.inactivos.toLocaleString() }})</option>
                        <option value="suspendido" class="text-alo-black">Suspendido ({{ stats.suspendidos.toLocaleString() }})</option>
                    </select>
                    <button
                        @click="showAdd = true"
                        class="rounded-lg bg-white px-5 py-2 text-sm font-bold text-alo-green shadow transition hover:bg-alo-green hover:text-white"
                    >
                        + Agregar conductor
                    </button>
                </div>
            </div>
        </template>

        <!-- Notificaciones -->
        <div v-if="importResult" class="mb-4 rounded-xl border border-alo-green bg-green-50 px-4 py-3 text-sm text-alo-black">
            Importación completada:
            <strong>{{ importResult.imported_conductores }}</strong> conductores,
            <strong>{{ importResult.imported_unidades }}</strong> unidades.
            <span v-if="importResult.skipped"> ({{ importResult.skipped }} filas omitidas)</span>
        </div>
        <div v-if="successMsg" class="mb-4 rounded-xl border border-alo-green bg-green-50 px-4 py-3 text-sm text-alo-green font-semibold">
            {{ successMsg }}
        </div>

        <!-- Stats -->
        <div class="mb-6 grid gap-4 sm:grid-cols-4">
            <div class="rounded-xl border-l-4 border-alo-green bg-white p-4 text-center shadow-card">
                <p class="text-2xl font-black text-alo-green">{{ stats.total.toLocaleString() }}</p>
                <p class="text-xs font-medium text-alo-gray-dark">Total</p>
            </div>
            <div class="rounded-xl border-l-4 border-alo-green bg-white p-4 text-center shadow-card">
                <p class="text-2xl font-black text-alo-green">{{ stats.activos.toLocaleString() }}</p>
                <p class="text-xs font-medium text-alo-gray-dark">Activos</p>
            </div>
            <div class="rounded-xl border-l-4 border-gray-300 bg-white p-4 text-center shadow-card">
                <p class="text-2xl font-black text-gray-500">{{ stats.inactivos.toLocaleString() }}</p>
                <p class="text-xs font-medium text-alo-gray-dark">Inactivos</p>
            </div>
            <div class="rounded-xl border-l-4 border-alo-red bg-white p-4 text-center shadow-card">
                <p class="text-2xl font-black text-alo-red">{{ stats.suspendidos.toLocaleString() }}</p>
                <p class="text-xs font-medium text-alo-gray-dark">Suspendidos</p>
            </div>
        </div>

        <!-- Tabla -->
        <div class="overflow-hidden rounded-xl bg-white shadow-card">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-alo-green">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase text-white">Unidad</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase text-white">DNI</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase text-white">Nombres completos</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase text-white">Teléfono / Celular</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase text-white">Estado</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase text-white">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <tr
                            v-for="conductor in conductores.data"
                            :key="conductor.id"
                            class="transition hover:bg-green-50/50"
                        >
                            <td class="whitespace-nowrap px-4 py-3 text-sm">
                                <Link
                                    v-if="conductor.unidad"
                                    :href="route('unidades.index', { search: conductor.unidad.codigo })"
                                    class="font-bold text-alo-green hover:underline"
                                >
                                    #{{ conductor.unidad.codigo }}
                                </Link>
                                <span v-else class="text-gray-400">—</span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 font-mono text-sm text-alo-gray-dark">{{ conductor.dni }}</td>
                            <td class="px-4 py-3 text-sm font-semibold text-alo-black">{{ conductor.nombre }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-sm text-alo-gray-dark">{{ conductor.telefono || '—' }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize" :class="estadoClass(conductor.estado)">
                                    {{ conductor.estado }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <button
                                    @click="confirmDelete = conductor.id"
                                    class="rounded px-2 py-1 text-xs font-semibold text-alo-red transition hover:bg-red-50"
                                >
                                    Eliminar
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="conductores.data.length === 0" class="py-16 text-center text-alo-gray-dark">
                No se encontraron conductores.
            </div>

            <!-- Paginación -->
            <div v-if="conductores.links.length > 3" class="flex flex-wrap items-center justify-between gap-2 border-t border-gray-100 px-4 py-3">
                <p class="text-sm text-alo-gray-dark">
                    Mostrando {{ conductores.from }}–{{ conductores.to }} de {{ conductores.total.toLocaleString() }}
                </p>
                <div class="flex flex-wrap gap-1">
                    <Link
                        v-for="link in conductores.links"
                        :key="link.label"
                        :href="link.url"
                        v-html="link.label"
                        class="rounded px-3 py-1 text-sm transition"
                        :class="[
                            link.active ? 'bg-alo-green text-white font-bold' : 'text-alo-gray-dark hover:bg-gray-100',
                            !link.url ? 'pointer-events-none opacity-40' : '',
                        ]"
                    />
                </div>
            </div>
        </div>

        <!-- ── Modal: Agregar Conductor ── -->
        <div v-if="showAdd" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div class="w-full max-w-md rounded-xl bg-white shadow-xl">
                <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                    <h2 class="font-bold text-alo-black">Agregar Conductor</h2>
                    <button @click="showAdd = false; form.reset()" class="text-gray-400 hover:text-gray-600">✕</button>
                </div>
                <form @submit.prevent="submitAdd" class="space-y-4 px-6 py-5">
                    <div>
                        <label class="mb-1 block text-sm font-semibold text-alo-black">Nombres completos *</label>
                        <input v-model="form.nombre" type="text" required
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-alo-green focus:outline-none focus:ring-2 focus:ring-alo-green/20"
                            placeholder="Ej: JUAN PABLO GOMEZ QUISPE" />
                        <p v-if="form.errors.nombre" class="mt-1 text-xs text-red-500">{{ form.errors.nombre }}</p>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-semibold text-alo-black">DNI *</label>
                        <input v-model="form.dni" type="text" required maxlength="15"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-alo-green focus:outline-none focus:ring-2 focus:ring-alo-green/20"
                            placeholder="Ej: 12345678" />
                        <p v-if="form.errors.dni" class="mt-1 text-xs text-red-500">{{ form.errors.dni }}</p>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-semibold text-alo-black">Teléfono / Celular</label>
                        <input v-model="form.telefono" type="text" maxlength="20"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-alo-green focus:outline-none focus:ring-2 focus:ring-alo-green/20"
                            placeholder="Ej: 987654321" />
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-semibold text-alo-black">Estado *</label>
                        <select v-model="form.estado"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-alo-green focus:outline-none">
                            <option value="activo">Activo</option>
                            <option value="inactivo">Inactivo</option>
                            <option value="suspendido">Suspendido</option>
                        </select>
                    </div>
                    <div class="flex gap-3 pt-2">
                        <button type="button" @click="showAdd = false; form.reset()"
                            class="flex-1 rounded-lg border border-gray-300 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-50">
                            Cancelar
                        </button>
                        <button type="submit" :disabled="form.processing"
                            class="flex-1 rounded-lg bg-alo-green py-2 text-sm font-bold text-white hover:bg-alo-green-dark disabled:opacity-50">
                            {{ form.processing ? 'Guardando...' : 'Guardar' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ── Modal: Confirmar Eliminar ── -->
        <div v-if="confirmDelete" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div class="w-full max-w-sm rounded-xl bg-white p-6 shadow-xl">
                <h2 class="mb-2 font-bold text-alo-black">¿Eliminar conductor?</h2>
                <p class="mb-6 text-sm text-alo-gray-dark">
                    Esta acción no se puede deshacer. La unidad asignada quedará sin conductor.
                </p>
                <div class="flex gap-3">
                    <button @click="confirmDelete = null"
                        class="flex-1 rounded-lg border border-gray-300 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-50">
                        Cancelar
                    </button>
                    <button @click="doDelete"
                        class="flex-1 rounded-lg bg-alo-red py-2 text-sm font-bold text-white hover:bg-alo-red-dark">
                        Eliminar
                    </button>
                </div>
            </div>
        </div>
    </Alo45Layout>
</template>
