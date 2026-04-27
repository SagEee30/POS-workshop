<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const page = usePage();

defineProps({
    sales: { type: Object, required: true },
});
</script>

<template>
    <Head title="Sales" />

    <AuthenticatedLayout>
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800"
            >
                Sales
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
                    class="overflow-x-auto overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm"
                >
                    <table
                        class="min-w-full divide-y divide-gray-200 text-left text-sm"
                    >
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    class="px-4 py-2 font-medium text-gray-700"
                                >Receipt</th>
                                <th
                                    class="px-4 py-2 font-medium text-gray-700"
                                >When</th>
                                <th
                                    class="px-4 py-2 font-medium text-gray-700"
                                >User</th>
                                <th
                                    class="px-4 py-2 font-medium text-gray-700"
                                >Items</th>
                                <th
                                    class="px-4 py-2 font-medium text-gray-700"
                                >Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr
                                v-for="s in sales.data"
                                :key="s.id"
                            >
                                <td class="px-4 py-2">
                                    <Link
                                        :href="route('sales.show', s.id)"
                                        class="font-mono text-amber-800 hover:underline"
                                    >{{ s.receipt_code || "…" }}</Link>
                                </td>
                                <td
                                    class="px-4 py-2 text-gray-600"
                                >{{ s.created_at }}</td>
                                <td
                                    class="px-4 py-2"
                                >{{ s.user?.name }}</td>
                                <td
                                    class="px-4 py-2"
                                >{{ s.items_count }}</td>
                                <td
                                    class="px-4 py-2 font-medium"
                                >{{
                                    Number(
                                        s.total,
                                    ).toFixed(2)
                                }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div
                    v-if="sales.last_page > 1"
                    class="flex items-center justify-between text-sm text-gray-600"
                >
                    <div>
                        Page
                        {{ sales.current_page }} of
                        {{ sales.last_page }}
                    </div>
                    <div class="flex gap-2">
                        <Link
                            v-if="sales.prev_page_url"
                            :href="sales.prev_page_url"
                            class="text-amber-800 hover:underline"
                        >Previous</Link>
                        <Link
                            v-if="sales.next_page_url"
                            :href="sales.next_page_url"
                            class="text-amber-800 hover:underline"
                        >Next</Link>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
