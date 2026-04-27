<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';
import { ref, watch } from 'vue';

const props = defineProps({
    products: { type: Object, required: true },
    filters: { type: Object, default: () => ({ q: '' }) },
});

const q = ref(props.filters?.q || '');

watch(
    () => props.filters,
    (f) => {
        if (f?.q !== undefined) {
            q.value = f.q || '';
        }
    },
    { deep: true },
);

let t;
function debounceSearch() {
    clearTimeout(t);
    t = setTimeout(() => {
        router.get(
            route('products.index'),
            { q: q.value },
            { preserveState: true, replace: true },
        );
    }, 300);
}
</script>

<template>
    <Head title="Inventory" />

    <AuthenticatedLayout>
        <template #header>
            <div
                class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between"
            >
                <h2
                    class="text-xl font-semibold leading-tight text-gray-800"
                >
                    Inventory
                </h2>
                <Link :href="route('products.create')">
                    <PrimaryButton type="button">
                        Add product
                    </PrimaryButton>
                </Link>
            </div>
        </template>

        <div class="py-6">
            <div
                class="mx-auto max-w-7xl space-y-4 px-4 sm:px-6 lg:px-8"
            >
                <div
                    v-if="$page.props.flash?.success"
                    class="rounded border border-emerald-200 bg-emerald-50 px-4 py-2 text-sm text-emerald-800"
                >
                    {{ $page.props.flash.success }}
                </div>
                <div
                    class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm"
                >
                    <div class="border-b p-4">
                        <InputLabel
                            for="q"
                            value="Search"
                        />
                        <TextInput
                            id="q"
                            v-model="q"
                            type="search"
                            class="mt-1 block max-w-md"
                            placeholder="Name or SKU"
                            @input="debounceSearch"
                        />
                    </div>
                    <div
                        class="overflow-x-auto"
                    >
                        <table
                            class="min-w-full divide-y divide-gray-200 text-left text-sm"
                        >
                            <thead class="bg-gray-50">
                                <tr>
                                    <th
                                        class="px-4 py-2 font-medium text-gray-700"
                                    >Name</th>
                                    <th
                                        class="px-4 py-2 font-medium text-gray-700"
                                    >SKU</th>
                                    <th
                                        class="px-4 py-2 font-medium text-gray-700"
                                    >Unit</th>
                                    <th
                                        class="px-4 py-2 font-medium text-gray-700"
                                    >Price</th>
                                    <th
                                        class="px-4 py-2 font-medium text-gray-700"
                                    >Stock</th>
                                    <th
                                        class="px-4 py-2 font-medium text-gray-700"
                                    />
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr
                                    v-for="p in products.data"
                                    :key="p.id"
                                >
                                    <td
                                        class="px-4 py-2"
                                    >{{ p.name }}</td>
                                    <td
                                        class="px-4 py-2 text-gray-600"
                                    >{{ p.sku || "—" }}</td>
                                    <td
                                        class="px-4 py-2"
                                    >{{ p.unit }}</td>
                                    <td
                                        class="px-4 py-2"
                                    >{{
                                        Number(
                                            p.unit_price,
                                        ).toFixed(2)
                                    }}</td>
                                    <td
                                        class="px-4 py-2"
                                    >
                                        <span
                                            v-if="p.track_stock"
                                        >{{ p.stock_qty ?? "0" }}</span>
                                        <span
                                            v-else
                                        >—</span>
                                    </td>
                                    <td
                                        class="px-4 py-2 text-right"
                                    >
                                        <Link
                                            :href="
                                                route('products.edit', p.id)
                                            "
                                            class="text-amber-800 hover:underline"
                                        >Edit</Link>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div
                        v-if="products.last_page > 1"
                        class="flex items-center justify-between border-t p-3 text-sm text-gray-600"
                    >
                        <div>
                            Page
                            {{ products.current_page }} of
                            {{ products.last_page }}
                        </div>
                        <div class="flex gap-2">
                            <Link
                                v-if="products.prev_page_url"
                                :href="products.prev_page_url"
                                class="text-amber-800 hover:underline"
                            >Previous</Link>
                            <Link
                                v-if="products.next_page_url"
                                :href="products.next_page_url"
                                class="text-amber-800 hover:underline"
                            >Next</Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
