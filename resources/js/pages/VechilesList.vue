<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

interface Vehicle {
    id: number;
    brand: string;
    model: string;
    year: number;
    color: null | string;
    description: null | string;
    plate: string;
}

interface PaginatedVehicles {
    current_page: number;
    data: Vehicle[];
    from: null | number;
    last_page: number;
    next_page_url: null | string;
    per_page: number;
    prev_page_url: null | string;
    to: null | number;
    total: number;
}

defineProps<{
    vehicles: PaginatedVehicles;
}>();
</script>

<template>
    <Head title="Vehicles" />

    <main class="min-h-screen bg-[radial-gradient(circle_at_top,_#f4efe6,_#e6dccb_45%,_#d8ccb8)] px-4 py-10 text-stone-900 sm:px-6 lg:px-8">
        <div class="mx-auto flex w-full max-w-4xl flex-col gap-6">
            <section class="rounded-[28px] border border-stone-900/10 bg-white/80 p-5 shadow-[0_24px_80px_rgba(51,36,20,0.12)] backdrop-blur sm:p-7">
                <div class="flex flex-col gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.32em] text-stone-500">Vehicle index</p>
                        <h1 class="mt-2 text-3xl font-semibold tracking-tight text-stone-900">Search and browse vehicles</h1>
                    </div>

                    <label class="block">
                        <span class="sr-only">Search vehicles</span>
                        <input
                            type="search"
                            placeholder="Search by {relevant fields}"
                            class="w-full rounded-2xl border border-stone-200 bg-stone-50 px-4 py-3 text-base text-stone-900 outline-none transition focus:border-stone-400 focus:bg-white"
                        />
                    </label>
                </div>
            </section>

            <section class="overflow-hidden rounded-[28px] border border-stone-900/10 bg-white/85 shadow-[0_24px_80px_rgba(51,36,20,0.12)] backdrop-blur">
                <ul v-if="vehicles.data.length" class="divide-y divide-stone-200/80">
                    <li v-for="vehicle in vehicles.data" :key="vehicle.id" class="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-7">
                        <div>
                            <h2 class="text-lg font-semibold text-stone-900">{{ vehicle.brand }} {{ vehicle.model }}</h2>
                            <p class="text-sm text-stone-600">{{ vehicle.year }}<span v-if="vehicle.color"> · {{ vehicle.color }}</span></p>
                            <p v-if="vehicle.description" class="mt-1 max-w-2xl text-sm leading-6 text-stone-500">
                                {{ vehicle.description }}
                            </p>
                        </div>

                        <div class="inline-flex w-fit rounded-full bg-stone-900 px-3 py-1 text-sm font-medium tracking-[0.18em] text-stone-50 uppercase">
                            {{ vehicle.plate }}
                        </div>
                    </li>
                </ul>

                <div v-else class="px-5 py-10 text-center sm:px-7">
                    <p class="text-sm font-medium text-stone-500">No vehicles found.</p>
                </div>

                <div class="flex items-center justify-between border-t border-stone-200/80 px-5 py-4 sm:px-7">
                    <p class="text-sm text-stone-500">
                        Showing {{ vehicles.from ?? 0 }}-{{ vehicles.to ?? 0 }} of {{ vehicles.total }}
                    </p>

                    <div class="flex items-center gap-2">
                        <Link
                            v-if="vehicles.prev_page_url"
                            :href="vehicles.prev_page_url"
                            class="rounded-full border border-stone-300 px-4 py-2 text-sm font-medium text-stone-700 transition hover:border-stone-500 hover:text-stone-900"
                        >
                            Previous
                        </Link>
                        <span v-else class="rounded-full border border-stone-200 px-4 py-2 text-sm font-medium text-stone-300">
                            Previous
                        </span>

                        <span class="text-sm font-medium text-stone-600">
                            Page {{ vehicles.current_page }} of {{ vehicles.last_page }}
                        </span>

                        <Link
                            v-if="vehicles.next_page_url"
                            :href="vehicles.next_page_url"
                            class="rounded-full border border-stone-300 bg-stone-900 px-4 py-2 text-sm font-medium text-stone-50 transition hover:bg-stone-700"
                        >
                            Next
                        </Link>
                        <span v-else class="rounded-full border border-stone-200 bg-stone-100 px-4 py-2 text-sm font-medium text-stone-300">
                            Next
                        </span>
                    </div>
                </div>
            </section>
        </div>
    </main>
</template>