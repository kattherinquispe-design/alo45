<script setup>
import Alo45Layout from '@/Layouts/Alo45Layout.vue';
import InputError from '@/Components/InputError.vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();

const preview = computed(() => page.props.flash?.importPreview);
const importPath = computed(() => page.props.flash?.importPath);
const importFileName = computed(() => page.props.flash?.importFileName);

const uploadForm = useForm({ file: null });
const importForm = useForm({
    import_path: '',
    replace: false,
});

const onFileChange = (e) => {
    uploadForm.file = e.target.files[0];
};

const previewFile = () => {
    uploadForm.post(route('importar.preview'), {
        forceFormData: true,
        onSuccess: () => {
            importForm.import_path = importPath.value || '';
        },
    });
};

const runImport = () => {
    importForm.import_path = importPath.value;
    importForm.post(route('importar.store'));
};

const fieldLabels = {
    unidad:           'Unidad',
    dni:              'DNI',
    nombre:           'Nombres completos',
    apellido_paterno: 'Apellido Paterno',
    apellido_materno: 'Apellido Materno',
    telefono:         'Teléfono / Celular',
};
</script>

<template>
    <Alo45Layout>
        <Head title="Importar Excel — Taxi ALÓ45" />

        <template #header>
            <div>
                <h1 class="text-2xl font-bold">Importar desde Excel</h1>
                <p class="mt-1 text-sm text-white/70">Sube tu archivo de conductores sin enviarlo a nadie — queda en tu PC</p>
            </div>
        </template>

        <div class="mx-auto max-w-3xl space-y-6">
            <!-- Paso 1 -->
            <div class="rounded-xl bg-white p-6 shadow-card">
                <h2 class="mb-1 font-bold text-alo-black">Paso 1 — Selecciona tu archivo</h2>
                <p class="mb-4 text-sm text-alo-gray-dark">
                    Formatos: <strong>.xlsx</strong>, <strong>.xls</strong>, <strong>.xlsm</strong> o <strong>.csv</strong>
                </p>

                <div class="rounded-lg border-2 border-dashed border-alo-green/40 bg-green-50/50 p-6 text-center">
                    <input
                        type="file"
                        accept=".xlsx,.xls,.xlsm,.csv,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
                        class="mx-auto block text-sm"
                        @change="onFileChange"
                    />
                    <p v-if="uploadForm.file" class="mt-2 text-sm font-medium text-alo-green">
                        {{ uploadForm.file.name }}
                    </p>
                </div>

                <InputError class="mt-2" :message="uploadForm.errors.file" />

                <button
                    type="button"
                    :disabled="!uploadForm.file || uploadForm.processing"
                    class="mt-4 rounded-lg bg-alo-green px-6 py-2.5 text-sm font-bold text-white transition hover:bg-alo-green-dark disabled:opacity-50"
                    @click="previewFile"
                >
                    {{ uploadForm.processing ? 'Leyendo...' : 'Vista previa' }}
                </button>
            </div>

            <!-- Paso 2: Preview -->
            <div v-if="preview" class="rounded-xl bg-white p-6 shadow-card">
                <h2 class="mb-1 font-bold text-alo-black">Paso 2 — Revisa las columnas detectadas</h2>
                <p class="mb-4 text-sm text-alo-gray-dark">
                    Archivo: <strong>{{ importFileName }}</strong> — {{ preview.total_rows.toLocaleString() }} filas
                </p>

                <!-- Columnas detectadas / no detectadas -->
                <div class="mb-4 grid gap-2 sm:grid-cols-2">
                    <div
                        v-for="(column, field) in preview.mapping"
                        :key="field"
                        class="flex items-center gap-2 rounded-lg bg-green-50 px-3 py-2 text-sm"
                    >
                        <span class="font-semibold text-alo-green">✓ {{ fieldLabels[field] || field }}</span>
                        <span class="text-alo-gray-dark">← {{ column }}</span>
                    </div>
                </div>

                <!-- Columnas del Excel que no se mapearon -->
                <div v-if="preview.unmapped?.length" class="mb-4 rounded-lg bg-yellow-50 border border-yellow-200 px-4 py-3 text-sm">
                    <p class="font-semibold text-yellow-800 mb-1">⚠ Columnas no reconocidas (no se importarán):</p>
                    <div class="flex flex-wrap gap-2">
                        <span
                            v-for="col in preview.unmapped"
                            :key="col"
                            class="rounded bg-yellow-100 px-2 py-0.5 text-yellow-900 font-mono text-xs"
                        >{{ col }}</span>
                    </div>
                    <p class="mt-2 text-xs text-yellow-700">
                        Si ves aquí "unidad", "celular" u otro campo importante, dile al soporte el nombre exacto de esa columna.
                    </p>
                </div>

                <div v-if="preview.sample?.length" class="mb-4 overflow-x-auto">
                    <table class="min-w-full text-xs">
                        <thead>
                            <tr class="bg-alo-green text-white">
                                <th v-for="(val, key) in preview.sample[0]" :key="key" class="px-2 py-1 text-left">{{ fieldLabels[key] || key }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(row, i) in preview.sample" :key="i" class="border-b">
                                <td v-for="(val, key) in row" :key="key" class="px-2 py-1">{{ val || '—' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <label class="mb-4 flex items-center gap-2">
                    <input v-model="importForm.replace" type="checkbox" class="rounded text-alo-green focus:ring-alo-green" />
                    <span class="text-sm text-alo-black">
                        <strong>Reemplazar</strong> todos los conductores y unidades actuales (borra los datos de prueba)
                    </span>
                </label>

                <button
                    type="button"
                    :disabled="importForm.processing"
                    class="rounded-lg bg-alo-red px-6 py-2.5 text-sm font-bold text-white transition hover:bg-alo-red-dark disabled:opacity-50"
                    @click="runImport"
                >
                    {{ importForm.processing ? 'Importando...' : 'Importar ahora' }}
                </button>
            </div>

            <!-- Ayuda columnas -->
            <div class="rounded-xl border border-gray-200 bg-white p-6 text-sm text-alo-gray-dark shadow-card">
                <h3 class="mb-2 font-bold text-alo-black">Tu Excel debe tener estas columnas</h3>

                <p class="mb-2 font-semibold text-alo-black">Opción A — Nombre en columnas separadas:</p>
                <ul class="mb-4 list-inside list-disc space-y-1">
                    <li><strong>UNIDAD</strong></li>
                    <li><strong>DNI</strong></li>
                    <li><strong>NOMBRE</strong></li>
                    <li><strong>APELLIDO PATERNO</strong></li>
                    <li><strong>APELLIDO MATERNO</strong></li>
                    <li><strong>TELEFONO</strong> o <strong>CELULAR</strong></li>
                </ul>

                <p class="mb-2 font-semibold text-alo-black">Opción B — Nombre completo en una sola columna:</p>
                <ul class="list-inside list-disc space-y-1">
                    <li><strong>UNIDAD</strong></li>
                    <li><strong>DNI</strong></li>
                    <li><strong>NOMBRES COMPLETOS</strong></li>
                    <li><strong>TELEFONO</strong> o <strong>CELULAR</strong></li>
                </ul>

                <p class="mt-3 text-xs">
                    La primera fila del Excel debe ser el encabezado con los nombres de columna.
                </p>
            </div>
        </div>
    </Alo45Layout>
</template>
