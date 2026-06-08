<script setup>
import Alo45Layout from '@/Layouts/Alo45Layout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({
    unidades: Object,
    filters: Object,
    stats: Object,
    categorias: Object,
});

const search = ref(props.filters.search || '');
let searchTimeout = null;

const tabs = [
    { key: null, label: 'Todas' },
    { key: 'supervision', label: 'Supervisión' },
    { key: 'san_pablo', label: 'San Pablo' },
    { key: 'cerro_verde', label: 'Cerro Verde' },
    { key: 'mitsui', label: 'Mitsui' },
    { key: 'otros', label: 'Otros' },
];

const applyFilters = (categoria = props.filters.categoria) => {
    router.get(route('unidades.index'), {
        categoria: categoria || undefined,
        search: search.value || undefined,
    }, { preserveState: true, replace: true });
};

watch(search, () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => applyFilters(), 400);
});

const estadoClass = (estado) => ({
    activo: 'bg-green-100 text-alo-green',
    inactivo: 'bg-gray-100 text-gray-500',
    mantenimiento: 'bg-orange-100 text-orange-600',
}[estado] || 'bg-gray-100 text-gray-500');
</script>

<template>
    <Alo45Layout>
        <Head title="Unidades — Taxi ALÓ45" />

        <template #header>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold">Listado de Unidades</h1>
                    <p class="mt-1 text-sm text-white/70">{{ stats.total.toLocaleString() }} unidades en total</p>
                </div>
                <input
                    v-model="search"
                    type="search"
                    placeholder="Buscar por código, placa o conductor..."
                    class="w-full rounded-lg border-0 bg-white/20 px-4 py-2 text-sm text-white placeholder-white/60 backdrop-blur focus:bg-white focus:text-alo-black focus:outline-none focus:placeholder-gray-400 sm:max-w-xs"
                />
            </div>
        </template>

        <div class="mb-6 flex flex-wrap gap-2">
            <button
                v-for="tab in tabs"
                :key="tab.label"
                @click="applyFilters(tab.key)"
                class="rounded-full px-4 py-1.5 text-sm font-semibold transition"
                :class="(filters.categoria || null) === tab.key
                    ? 'bg-alo-green text-white shadow-alo'
                    : 'bg-white text-alo-black shadow-card hover:bg-alo-green/10 hover:text-alo-green'"
            >
                {{ tab.label }}
                <span v-if="tab.key && stats[tab.key]" class="ml-1 opacity-70">
                    ({{ stats[tab.key].toLocaleString() }})
                </span>
                <span v-else-if="!tab.key" class="ml-1 opacity-70">
                    ({{ stats.total.toLocaleString() }})
                </span>
            </button>
        </div>

        <div class="overflow-hidden rounded-xl bg-white shadow-card">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-alo-green">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-white">Código</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-white">Placa</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-white">Categoría</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-white">Conductor</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-white">Vehículo</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-white">Estado</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <tr
                            v-for="unidad in unidades.data"
                            :key="unidad.id"
                            class="transition hover:bg-green-50/50"
                        >
                            <td class="whitespace-nowrap px-4 py-3 text-sm font-bold text-alo-green">
                                #{{ unidad.codigo }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 font-mono text-sm font-semibold text-alo-black">{{ unidad.placa }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-sm text-alo-gray-dark">
                                {{ categorias[unidad.categoria] }}
                            </td>
                            <td class="px-4 py-3 text-sm text-alo-black">
                                <span v-if="unidad.conductor">{{ unidad.conductor.nombre }}</span>
                                <span v-else class="text-gray-400">—</span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-sm text-alo-gray-dark">
                                {{ [unidad.marca, unidad.modelo, unidad.color, unidad.anio].filter(Boolean).join(' · ') || '—' }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <span
                                    class="rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize"
                                    :class="estadoClass(unidad.estado)"
                                >
                                    {{ unidad.estado }}
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="unidades.data.length === 0" class="py-16 text-center text-alo-gray-dark">
                No se encontraron unidades con los filtros aplicados.
            </div>

            <div
                v-if="unidades.links.length > 3"
                class="flex flex-wrap items-center justify-between gap-2 border-t border-gray-100 px-4 py-3"
            >
                <p class="text-sm text-alo-gray-dark">
                    Mostrando {{ unidades.from }}–{{ unidades.to }} de {{ unidades.total.toLocaleString() }}
                </p>
                <div class="flex flex-wrap gap-1">
                    <Link
                        v-for="link in unidades.links"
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
    </Alo45Layout>
</template>
