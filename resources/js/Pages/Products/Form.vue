<script setup>
import { watch } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    product: { type: [Object, null], default: null },
    categories: { type: Array, required: true },
});

const form = useForm({
    category_id: props.product?.category_id ?? '',
    name: props.product?.name ?? '',
    sku: props.product?.sku ?? '',
    unit: props.product?.unit ?? 'pc',
    unit_price: props.product
        ? String(props.product.unit_price)
        : '',
    track_stock: Boolean(props.product?.track_stock),
    stock_qty: props.product?.stock_qty != null
        ? String(props.product.stock_qty)
        : '',
    is_active: props.product
        ? Boolean(props.product.is_active)
        : true,
    description: props.product?.description ?? '',
});

watch(
    () => form.track_stock,
    (v) => {
        if (! v) {
            form.stock_qty = '';
        }
    },
);

function save() {
    if (form.track_stock) {
        if (form.stock_qty === '' || form.stock_qty === null) {
            form.stock_qty = '0';
        }
    } else {
        form.stock_qty = '';
    }
    if (props.product) {
        form.put(route('products.update', props.product.id));
    } else {
        form.post(route('products.store'));
    }
}
</script>

<template>
    <Head
        :title="product ? 'Edit product' : 'New product'"
    />

    <AuthenticatedLayout>
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800"
            >
                {{ product ? "Edit product" : "New product" }}
            </h2>
        </template>

        <div class="py-6">
            <form
                class="mx-auto max-w-2xl space-y-4 px-4 sm:px-6 lg:px-8"
                @submit.prevent="save"
            >
                <div>
                    <InputLabel
                        for="category"
                        value="Category"
                    />
                    <select
                        id="category"
                        v-model="form.category_id"
                        class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm"
                    >
                        <option value="">
                            — None —
                        </option>
                        <option
                            v-for="c in categories"
                            :key="c.id"
                            :value="c.id"
                        >
                            {{ c.name }}
                        </option>
                    </select>
                </div>
                <div>
                    <InputLabel
                        for="name"
                        value="Name"
                    />
                    <TextInput
                        id="name"
                        v-model="form.name"
                        class="mt-1 block w-full"
                        required
                    />
                    <InputError
                        :message="form.errors.name"
                        class="mt-1"
                    />
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <InputLabel
                            for="sku"
                            value="SKU (optional)"
                        />
                        <TextInput
                            id="sku"
                            v-model="form.sku"
                            class="mt-1 block w-full"
                        />
                        <InputError
                            :message="form.errors.sku"
                            class="mt-1"
                        />
                    </div>
                    <div>
                        <InputLabel
                            for="unit"
                            value="Unit (pc, kg, m, m2, h…)"
                        />
                        <TextInput
                            id="unit"
                            v-model="form.unit"
                            class="mt-1 block w-full"
                            required
                        />
                        <InputError
                            :message="form.errors.unit"
                            class="mt-1"
                        />
                    </div>
                </div>
                <div>
                    <InputLabel
                        for="unit_price"
                        value="Unit price"
                    />
                    <TextInput
                        id="unit_price"
                        v-model="form.unit_price"
                        class="mt-1 block w-full"
                        type="number"
                        min="0"
                        step="0.01"
                        required
                    />
                    <InputError
                        :message="form.errors.unit_price"
                        class="mt-1"
                    />
                </div>
                <div class="flex items-center gap-2">
                    <input
                        id="track"
                        v-model="form.track_stock"
                        class="rounded border-gray-300"
                        type="checkbox"
                    >
                    <InputLabel
                        for="track"
                        value="Track stock"
                    />
                </div>
                <div
                    v-if="form.track_stock"
                >
                    <InputLabel
                        for="stock"
                        value="On hand (quantity)"
                    />
                    <TextInput
                        id="stock"
                        v-model="form.stock_qty"
                        class="mt-1 block w-full"
                        type="number"
                        min="0"
                        step="any"
                    />
                    <InputError
                        :message="form.errors.stock_qty"
                        class="mt-1"
                    />
                </div>
                <div class="flex items-center gap-2">
                    <input
                        id="active"
                        v-model="form.is_active"
                        class="rounded border-gray-300"
                        type="checkbox"
                    >
                    <InputLabel
                        for="active"
                        value="Active (shown in POS)"
                    />
                </div>
                <div>
                    <InputLabel
                        for="description"
                        value="Description (optional)"
                    />
                    <textarea
                        id="description"
                        v-model="form.description"
                        class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm"
                        rows="3"
                    />
                </div>
                <div class="flex flex-wrap gap-2">
                    <PrimaryButton
                        :disabled="form.processing"
                        type="submit"
                    >
                        Save
                    </PrimaryButton>
                    <Link :href="route('products.index')">
                        <SecondaryButton type="button">Cancel</SecondaryButton>
                    </Link>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
