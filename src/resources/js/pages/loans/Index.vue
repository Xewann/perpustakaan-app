<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

type Loan = {
    id: number;
    tgl_pinjam: string;
    tgl_jatuh_tempo: string;
    tgl_kembali: string | null;
    status: string;
    denda: number;
    member: { nama: string; no_anggota: string };
    books: { id: number; judul: string }[];
};

const props = defineProps<{
    loans: { data: Loan[]; links: { url: string | null; label: string; active: boolean }[] };
    filters: { search?: string; status?: string };
}>();

const page = usePage<any>();
const search = ref(props.filters.search ?? '');
const status = ref(props.filters.status ?? '');

let timer: ReturnType<typeof setTimeout>;
function cari() {
    clearTimeout(timer);
    timer = setTimeout(() => {
        router.get(
            route('loans.index'),
            { search: search.value, status: status.value },
            { preserveState: true, replace: true },
        );
    }, 300);
}
watch([search, status], cari);

function kembalikan(id: number) {
    if (confirm('Tandai peminjaman ini sudah dikembalikan?')) {
        router.patch(route('loans.return', { loan: id }), {}, { preserveScroll: true });
    }
}

const tanggal = (v: string | null) => (v ? v.substring(0, 10) : '-');
const rupiah = (v: number) => 'Rp' + v.toLocaleString('id-ID');
</script>

<template>
    <Head title="Peminjaman" />
    <AppLayout :breadcrumbs="[{ title: 'Peminjaman', href: '/loans' }]">
        <div class="space-y-4 p-4">
            <div v-if="page.props.flash?.success" class="rounded-md bg-green-100 px-4 py-2 text-green-800">
                {{ page.props.flash.success }}
            </div>
            <div v-if="page.props.flash?.error" class="rounded-md bg-red-100 px-4 py-2 text-red-800">
                {{ page.props.flash.error }}
            </div>

            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex flex-wrap gap-3">
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Cari nama atau no. anggota..."
                        class="w-72 rounded-md border bg-background px-3 py-2"
                    />
                    <select v-model="status" class="rounded-md border bg-background px-3 py-2">
                        <option value="">Semua status</option>
                        <option value="dipinjam">Dipinjam</option>
                        <option value="dikembalikan">Dikembalikan</option>
                    </select>
                </div>
                <Link :href="route('loans.create')" class="rounded-md bg-primary px-4 py-2 text-primary-foreground">
                    Peminjaman Baru
                </Link>
            </div>

            <div class="overflow-x-auto rounded-md border">
                <table class="w-full text-left text-sm">
                    <thead class="bg-muted">
                        <tr>
                            <th class="px-4 py-2">Anggota</th>
                            <th class="px-4 py-2">Buku</th>
                            <th class="px-4 py-2">Tgl Pinjam</th>
                            <th class="px-4 py-2">Jatuh Tempo</th>
                            <th class="px-4 py-2">Tgl Kembali</th>
                            <th class="px-4 py-2">Status</th>
                            <th class="px-4 py-2">Denda</th>
                            <th class="px-4 py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="l in loans.data" :key="l.id" class="border-t align-top">
                            <td class="px-4 py-2">
                                {{ l.member.nama }}<br />
                                <span class="text-xs text-muted-foreground">{{ l.member.no_anggota }}</span>
                            </td>
                            <td class="px-4 py-2">
                                <div v-for="b in l.books" :key="b.id">{{ b.judul }}</div>
                            </td>
                            <td class="px-4 py-2">{{ tanggal(l.tgl_pinjam) }}</td>
                            <td class="px-4 py-2">{{ tanggal(l.tgl_jatuh_tempo) }}</td>
                            <td class="px-4 py-2">{{ tanggal(l.tgl_kembali) }}</td>
                            <td class="px-4 py-2">
                                <span
                                    class="rounded-full px-2 py-0.5 text-xs"
                                    :class="l.status === 'dipinjam' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800'"
                                >
                                    {{ l.status }}
                                </span>
                            </td>
                            <td class="px-4 py-2">{{ rupiah(l.denda) }}</td>
                            <td class="px-4 py-2">
                                <button
                                    v-if="l.status === 'dipinjam'"
                                    class="rounded-md bg-primary px-3 py-1 text-xs text-primary-foreground"
                                    @click="kembalikan(l.id)"
                                >
                                    Kembalikan
                                </button>
                            </td>
                        </tr>
                        <tr v-if="loans.data.length === 0">
                            <td colspan="8" class="px-4 py-6 text-center text-muted-foreground">Tidak ada data.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="flex flex-wrap gap-1">
                <button
                    v-for="(l, i) in loans.links"
                    :key="i"
                    :disabled="!l.url"
                    class="rounded border px-3 py-1 text-sm disabled:opacity-40"
                    :class="{ 'bg-primary text-primary-foreground': l.active }"
                    @click="l.url && router.get(l.url, {}, { preserveState: true })"
                    v-html="l.label"
                />
            </div>
        </div>
    </AppLayout>
</template>