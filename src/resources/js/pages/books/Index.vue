<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps<{
    books: { data: any[]; links: { url: string | null; label: string; active: boolean }[] };
    filters: { search?: string };
}>();

const page = usePage<any>();
const search = ref(props.filters.search ?? '');

let timer: ReturnType<typeof setTimeout>;
watch(search, (value) => {
    clearTimeout(timer);
    timer = setTimeout(() => {
        router.get(route('books.index'), { search: value }, { preserveState: true, replace: true });
    }, 300);
});

function hapus(id: number) {
    if (confirm('Hapus buku ini?')) {
        router.delete(route('books.destroy', { book: id }), { preserveScroll: true });
    }
}
</script>

<template>
    <Head title="Buku" />
    <AppLayout :breadcrumbs="[{ title: 'Buku', href: '/books' }]">
        <div class="space-y-4 p-4">
            <div v-if="page.props.flash?.success" class="rounded-md bg-green-100 px-4 py-2 text-green-800">
                {{ page.props.flash.success }}
            </div>
            <div v-if="page.props.flash?.error" class="rounded-md bg-red-100 px-4 py-2 text-red-800">
                {{ page.props.flash.error }}
            </div>

            <div class="flex items-center justify-between gap-4">
                <input
                    v-model="search"
                    type="text"
                    placeholder="Cari judul atau penulis..."
                    class="w-full max-w-sm rounded-md border bg-background px-3 py-2"
                />
                <Link :href="route('books.create')" class="rounded-md bg-primary px-4 py-2 text-primary-foreground">
                    Tambah Buku
                </Link>
            </div>

            <div class="overflow-x-auto rounded-md border">
                <table class="w-full text-left text-sm">
                    <thead class="bg-muted">
                        <tr>
                            <th class="px-4 py-2">Judul</th>
                            <th class="px-4 py-2">Penulis</th>
                            <th class="px-4 py-2">Kategori</th>
                            <th class="px-4 py-2">Stok</th>
                            <th class="px-4 py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="b in books.data" :key="b.id" class="border-t">
                            <td class="px-4 py-2">{{ b.judul }}</td>
                            <td class="px-4 py-2">{{ b.penulis }}</td>
                            <td class="px-4 py-2">{{ b.category?.nama }}</td>
                            <td class="px-4 py-2">{{ b.stok }}</td>
                            <td class="space-x-3 px-4 py-2">
                                <Link :href="route('books.edit', { book: b.id })" class="text-blue-600">Ubah</Link>
                                <button class="text-red-600" @click="hapus(b.id)">Hapus</button>
                            </td>
                        </tr>
                        <tr v-if="books.data.length === 0">
                            <td colspan="5" class="px-4 py-6 text-center text-muted-foreground">Tidak ada data.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="flex flex-wrap gap-1">
                <button
                    v-for="(l, i) in books.links"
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