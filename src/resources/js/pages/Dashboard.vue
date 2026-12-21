<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

type Terbaru = {
    id: number;
    tgl_pinjam: string;
    tgl_jatuh_tempo: string;
    status: string;
    member: { nama: string };
    books: { id: number; judul: string }[];
};

defineProps<{
    totalBuku: number;
    totalAnggota: number;
    pinjamanAktif: number;
    terbaru: Terbaru[];
}>();

const tanggal = (v: string) => v.substring(0, 10);
</script>

<template>
    <Head title="Dashboard" />
    <AppLayout :breadcrumbs="[{ title: 'Dashboard', href: '/dashboard' }]">
        <div class="space-y-6 p-4">
            <div class="grid gap-4 md:grid-cols-3">
                <div class="rounded-xl border p-5">
                    <p class="text-sm text-muted-foreground">Total Buku</p>
                    <p class="mt-1 text-3xl font-semibold">{{ totalBuku }}</p>
                </div>
                <div class="rounded-xl border p-5">
                    <p class="text-sm text-muted-foreground">Total Anggota</p>
                    <p class="mt-1 text-3xl font-semibold">{{ totalAnggota }}</p>
                </div>
                <div class="rounded-xl border p-5">
                    <p class="text-sm text-muted-foreground">Peminjaman Aktif</p>
                    <p class="mt-1 text-3xl font-semibold">{{ pinjamanAktif }}</p>
                </div>
            </div>

            <div>
                <h2 class="mb-2 text-lg font-semibold">Peminjaman Terbaru</h2>
                <div class="overflow-x-auto rounded-md border">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-muted">
                            <tr>
                                <th class="px-4 py-2">Anggota</th>
                                <th class="px-4 py-2">Buku</th>
                                <th class="px-4 py-2">Tgl Pinjam</th>
                                <th class="px-4 py-2">Jatuh Tempo</th>
                                <th class="px-4 py-2">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="l in terbaru" :key="l.id" class="border-t align-top">
                                <td class="px-4 py-2">{{ l.member.nama }}</td>
                                <td class="px-4 py-2">
                                    <div v-for="b in l.books" :key="b.id">{{ b.judul }}</div>
                                </td>
                                <td class="px-4 py-2">{{ tanggal(l.tgl_pinjam) }}</td>
                                <td class="px-4 py-2">{{ tanggal(l.tgl_jatuh_tempo) }}</td>
                                <td class="px-4 py-2">{{ l.status }}</td>
                            </tr>
                            <tr v-if="terbaru.length === 0">
                                <td colspan="5" class="px-4 py-6 text-center text-muted-foreground">Belum ada peminjaman.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AppLayout>
</template>