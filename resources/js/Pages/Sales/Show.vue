<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const page = usePage();

defineProps({
    sale: { type: Object, required: true },
});
</script>

<template>
    <Head
        :title="`Receipt ${sale.receipt_code || sale.id}`"
    />

    <AuthenticatedLayout>
        <template #header>
            <div
                class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between"
            >
                <h2
                    class="text-xl font-semibold leading-tight text-gray-800"
                >
                    Sale {{ sale.receipt_code || `#${sale.id}` }}
                </h2>
                <div class="flex flex-wrap gap-2">
                    <Link :href="route('pos.index')">
                        <PrimaryButton
                            v-if="page.props.auth.user"
                            type="button"
                        >New sale</PrimaryButton>
                    </Link>
                    <Link
                        :href="route('sales.index')"
                        class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-2 text-xs font-semibold uppercase text-gray-700"
                    >Back to list</Link>
                </div>
            </div>
        </template>

        <div class="py-6">
            <div
                class="mx-auto max-w-2xl space-y-4 px-4 sm:px-6 lg:px-8"
            >
                <div
                    v-if="page.props.flash?.success"
                    class="rounded border border-emerald-200 bg-emerald-50 px-4 py-2 text-sm text-emerald-800"
                >
                    {{ page.props.flash.success }}
                </div>
                <div
                    class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm"
                >
                    <dl
                        class="grid gap-1 text-sm sm:grid-cols-2"
                    >
                        <div class="text-gray-500">
                            Cashier
                        </div>
                        <div
                            class="font-medium"
                        >{{ sale.user?.name }}</div>
                        <div class="text-gray-500">
                            Date
                        </div>
                        <div
                            class="font-mono"
                        >{{ sale.created_at }}</div>
                        <div class="text-gray-500">
                            Customer
                        </div>
                        <div>{{ sale.customer_name || "—" }}</div>
                        <div class="text-gray-500">
                            Phone
                        </div>
                        <div>
                            {{ sale.customer_phone || "—" }}
                        </div>
                        <div class="text-gray-500">
                            Payment
                        </div>
                        <div class="capitalize">
                            {{ sale.payment_method }}
                        </div>
                    </dl>
                </div>
                <div
                    class="overflow-x-auto overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm"
                >
                    <table
                        class="min-w-full text-left text-sm"
                    >
                        <thead
                            class="bg-gray-50"
                        >
                            <tr>
                                <th
                                    class="px-3 py-2"
                                >Item</th>
                                <th
                                    class="px-3 py-2"
                                >Qty</th>
                                <th
                                    class="px-3 py-2"
                                >Unit</th>
                                <th
                                    class="px-3 py-2 text-right"
                                >Line</th>
                            </tr>
                        </thead>
                        <tbody
                            class="divide-y divide-gray-100"
                        >
                            <tr
                                v-for="i in sale.items"
                                :key="i.id"
                            >
                                <td
                                    class="px-3 py-2"
                                >{{
                                    i.product_name
                                }}</td>
                                <td
                                    class="px-3 py-2"
                                >{{ i.quantity }}</td>
                                <td
                                    class="px-3 py-2"
                                >{{ i.unit }}</td>
                                <td
                                    class="px-3 py-2 text-right"
                                >{{
                                    Number(
                                        i.line_total,
                                    ).toFixed(2)
                                }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div
                    class="space-y-1 rounded border border-amber-100 bg-amber-50/50 p-4 text-sm"
                >
                    <div
                        class="flex justify-between"
                    >
                        <span
                            class="text-gray-600"
                        >Subtotal</span>
                        <span>{{
                            Number(
                                sale.subtotal,
                            ).toFixed(2)
                        }}</span>
                    </div>
                    <div
                        class="flex justify-between"
                    >
                        <span
                            class="text-gray-600"
                        >Tax / fees</span>
                        <span>{{
                            Number(
                                sale.tax,
                            ).toFixed(2)
                        }}</span>
                    </div>
                    <div
                        class="flex justify-between border-t border-amber-200 pt-1 text-base font-semibold"
                    >
                        <span>Total</span>
                        <span class="text-amber-900">{{
                            Number(
                                sale.total,
                            ).toFixed(2)
                        }}</span>
                    </div>
                </div>
                <p
                    v-if="sale.notes"
                    class="whitespace-pre-wrap text-sm text-gray-600"
                >
                    <span
                        class="font-medium"
                    >Notes: </span>{{ sale.notes }}
                </p>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
