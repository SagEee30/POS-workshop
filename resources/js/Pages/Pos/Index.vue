<script setup>
import { computed, ref, watch } from 'vue';
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';

const page = usePage();

const props = defineProps({
    products: { type: Array, required: true },
    search: { type: String, default: '' },
});

const searchLocal = ref(props.search);

watch(
    () => props.search,
    (v) => {
        searchLocal.value = v;
    },
);

let searchTimer;
function onSearchInput() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        router.get(
            route('pos.index'),
            { q: searchLocal.value },
            { preserveState: true, replace: true },
        );
    }, 300);
}

/** @type {import('vue').Ref<Array<{ product_id: number, name: string, unit: string, unit_price: string, quantity: number }>>} */
const lines = ref([]);

function addProduct(p) {
    const existing = lines.value.find((l) => l.product_id === p.id);
    if (existing) {
        existing.quantity = round3(existing.quantity + 1);
        return;
    }
    lines.value.push({
        product_id: p.id,
        name: p.name,
        unit: p.unit,
        unit_price: p.unit_price,
        quantity: 1,
    });
}

function removeLine(i) {
    lines.value.splice(i, 1);
}

const subtotal = computed(() => {
    let t = 0;
    for (const l of lines.value) {
        t += Number(l.unit_price) * Number(l.quantity);
    }
    return Math.round(t * 100) / 100;
});

const checkout = useForm({
    items: [],
    tax: 0,
    payment_method: 'cash',
    customer_name: '',
    customer_phone: '',
    notes: '',
});

const total = computed(() => {
    const t = subtotal.value + (Number(checkout.tax) || 0);
    return Math.round(t * 100) / 100;
});

function round3(n) {
    return Math.round(n * 1000) / 1000;
}

function submitSale() {
    if (lines.value.length === 0) {
        return;
    }
    checkout.items = lines.value.map((l) => ({
        product_id: l.product_id,
        quantity: l.quantity,
    }));
    checkout.tax = Number(checkout.tax) || 0;
    checkout.post(route('pos.store'), {
        onSuccess: () => {
            lines.value = [];
            checkout.tax = 0;
        },
    });
}
</script>

<template>
    <Head title="Point of sale" />

    <AuthenticatedLayout>
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800"
            >
                Point of sale
            </h2>
        </template>

        <div class="py-6">
            <div
                class="mx-auto max-w-7xl space-y-4 px-4 sm:px-6 lg:px-8"
            >
                <div
                    v-if="page.props.flash?.success"
                    class="rounded border border-emerald-200 bg-emerald-50 px-4 py-2 text-sm text-emerald-800"
                >
                    {{ page.props.flash.success }}
                </div>
                <div
                    v-if="Object.keys(checkout.errors).length"
                    class="rounded border border-red-200 bg-red-50 px-4 py-2 text-sm text-red-800"
                >
                    <div v-for="(msg, k) in checkout.errors" :key="k">
                        {{ Array.isArray(msg) ? msg[0] : msg }}
                    </div>
                </div>

                <div class="grid gap-6 lg:grid-cols-2">
                    <div
                        class="space-y-3 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm"
                    >
                        <div
                            class="border-b border-gray-100 p-4"
                        >
                            <InputLabel
                                for="q"
                                value="Search products"
                            />
                            <TextInput
                                id="q"
                                v-model="searchLocal"
                                type="search"
                                class="mt-1 block w-full"
                                placeholder="Name or SKU"
                                @input="onSearchInput"
                            />
                        </div>
                        <div
                            class="max-h-[32rem] space-y-2 overflow-y-auto p-4"
                        >
                            <button
                                v-for="p in products"
                                :key="p.id"
                                type="button"
                                class="flex w-full items-center justify-between rounded border border-gray-200 px-3 py-2 text-left text-sm transition hover:border-amber-400 hover:bg-amber-50/40"
                                @click="addProduct(p)"
                            >
                                <div>
                                    <div class="font-medium text-gray-900">
                                        {{ p.name }}
                                    </div>
                                    <div
                                        v-if="p.sku"
                                        class="text-xs text-gray-500"
                                    >
                                        {{ p.sku }} ·
                                        {{ p.unit }}
                                    </div>
                                </div>
                                <div class="shrink-0 pl-2 text-amber-700">
                                    {{ Number(p.unit_price).toFixed(2) }}
                                </div>
                            </button>
                        </div>
                    </div>

                    <div
                        class="space-y-3 rounded-lg border border-gray-200 bg-white p-4 shadow-sm"
                    >
                        <h3 class="text-sm font-medium text-gray-800">
                            Cart
                        </h3>
                        <p
                            v-if="lines.length === 0"
                            class="text-sm text-gray-500"
                        >
                            Add products from the list. Adjust quantities
                            as needed, then check out.
                        </p>
                        <div
                            v-else
                            class="space-y-2"
                        >
                            <div
                                v-for="(line, i) in lines"
                                :key="line.product_id + '-' + i"
                                class="flex items-end gap-2 text-sm"
                            >
                                <div class="min-w-0 flex-1">
                                    <div class="truncate font-medium text-gray-900">
                                        {{ line.name }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ line.unit }} ·
                                        {{ Number(line.unit_price).toFixed(2) }}
                                    </div>
                                </div>
                                <input
                                    v-model.number="line.quantity"
                                    class="w-20 rounded border-gray-300 text-right text-sm"
                                    type="number"
                                    min="0.001"
                                    step="any"
                                />
                                <button
                                    type="button"
                                    class="text-xs text-red-600"
                                    @click="removeLine(i)"
                                >
                                    Remove
                                </button>
                            </div>
                        </div>

                        <div
                            class="border-t border-gray-200 pt-3"
                        >
                            <div
                                class="grid gap-2 sm:grid-cols-2"
                            >
                                <div>
                                    <InputLabel
                                        for="tax"
                                        value="Tax / fees (optional)"
                                    />
                                    <TextInput
                                        id="tax"
                                        v-model="checkout.tax"
                                        type="number"
                                        class="mt-1 block w-full"
                                        min="0"
                                        step="0.01"
                                    />
                                </div>
                                <div>
                                    <InputLabel
                                        for="payment"
                                        value="Payment"
                                    />
                                    <select
                                        id="payment"
                                        v-model="checkout.payment_method"
                                        class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm"
                                    >
                                        <option value="cash">
                                            Cash
                                        </option>
                                        <option value="card">
                                            Card
                                        </option>
                                        <option value="transfer">
                                            Transfer
                                        </option>
                                        <option value="other">
                                            Other
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div
                                class="mt-2 grid gap-2 sm:grid-cols-2"
                            >
                                <div>
                                    <InputLabel
                                        for="cust"
                                        value="Customer (optional)"
                                    />
                                    <TextInput
                                        id="cust"
                                        v-model="checkout.customer_name"
                                        class="mt-1 block w-full"
                                    />
                                </div>
                                <div>
                                    <InputLabel
                                        for="phone"
                                        value="Phone"
                                    />
                                    <TextInput
                                        id="phone"
                                        v-model="checkout.customer_phone"
                                        class="mt-1 block w-full"
                                    />
                                </div>
                            </div>
                            <div class="mt-2">
                                <InputLabel
                                    for="notes"
                                    value="Notes"
                                />
                                <textarea
                                    id="notes"
                                    v-model="checkout.notes"
                                    class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm"
                                    rows="2"
                                />
                            </div>

                            <div
                                class="mt-3 flex items-center justify-between text-sm"
                            >
                                <span
                                    class="text-gray-600"
                                >
                                    Subtotal
                                </span>
                                <span
                                    class="font-medium"
                                >{{ subtotal.toFixed(2) }}</span>
                            </div>
                            <div
                                class="flex items-center justify-between text-sm"
                            >
                                <span
                                    class="text-gray-600"
                                >Total</span>
                                <span
                                    class="text-lg font-semibold text-amber-800"
                                >{{ total.toFixed(2) }}</span>
                            </div>
                            <div
                                class="mt-3 flex flex-wrap gap-2"
                            >
                                <PrimaryButton
                                    :disabled="lines.length === 0 || checkout.processing"
                                    :class="{
                                        'cursor-not-allowed opacity-50':
                                            lines.length === 0
                                            || checkout.processing,
                                    }"
                                    @click="submitSale"
                                >
                                    Complete sale
                                </PrimaryButton>
                                <SecondaryButton
                                    v-if="lines.length"
                                    type="button"
                                    @click="lines = []"
                                >
                                    Clear
                                </SecondaryButton>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
