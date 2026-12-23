<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

type Baris = {
    bulan: string;
    total_peminjaman: number | string;
    total_kembali: number | string;
    total_denda: number | string;
};

const props = defineProps<{
    rekap: Baris[];
    filters: { bulan?: string };
}>();

const bulan = ref(props.filters.bulan ?? '');

watch(bulan, (value) => {
    router.get(route('reports.index'), { bulan: value }, { preserveState: true, replace: true });
});

const rupiah = (v: number | string) => 'Rp' + Number(v).toLocaleString('id-ID');

const totalPeminjaman = computed(() => props.rekap.reduce((s, r) => s + Number(r.total_peminjaman), 0));
const totalDenda = computed(() => props.rekap.reduce((s, r) => s + Number(r.total_denda), 0));
</script>

<template>
    <Head title="Rekap Bulanan" />
    <AppLayout :breadcrumbs="[{ title: 'Rekap Bulanan', href: '/reports' }]">
        <div class="space-y-4 p-4">
            <div class="flex items-center gap-3">
                <label class="text-sm font-medium">Bulan</label>
                <input v-model="bulan" type="month" class="rounded-md border bg-background px-3 py-2" />
                <button v-if="bulan" class="rounded-md border px-3 py-2 text-sm" @click="bulan = ''">Reset</button>
            </div>

            <div class="overflow-x-auto rounded-md border">
                <table class="w-full text-left text-sm">
                    <thead class="bg-muted">
                        <tr>
                            <th class="px-4 py-2">Bulan</th>
                            <th class="px-4 py-2">Jumlah Peminjaman</th>
                            <th class="px-4 py-2">Sudah Dikembalikan</th>
                            <th class="px-4 py-2">Total Denda</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="r in rekap" :key="r.bulan" class="border-t">
                            <td class="px-4 py-2">{{ r.bulan }}</td>
                            <td class="px-4 py-2">{{ r.total_peminjaman }}</td>
                            <td class="px-4 py-2">{{ r.total_kembali }}</td>
                            <td class="px-4 py-2">{{ rupiah(r.total_denda) }}</td>
                        </tr>
                        <tr v-if="rekap.length === 0">
                            <td colspan="4" class="px-4 py-6 text-center text-muted-foreground">Tidak ada data.</td>
                        </tr>
                    </tbody>
                    <tfoot v-if="rekap.length > 1" class="border-t bg-muted font-medium">
                        <tr>
                            <td class="px-4 py-2">Total</td>
                            <td class="px-4 py-2">{{ totalPeminjaman }}</td>
                            <td class="px-4 py-2"></td>
                            <td class="px-4 py-2">{{ rupiah(totalDenda) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </AppLayout>
</template>