<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps<{
    categories: {
        data: { id: number; nama: string; books_count: number }[];
        links: { url: string | null; label: string; active: boolean }[];
    };
    filters: { search?: string };
}>();

const page = usePage<any>();
const search = ref(props.filters.search ?? '');

let timer: ReturnType<typeof setTimeout>;
watch(search, (value) => {
    clearTimeout(timer);
    timer = setTimeout(() => {
        router.get(route('categories.index'), { search: value }, { preserveState: true, replace: true });
    }, 300);
});

function hapus(id: number) {
    if (confirm('Hapus kategori ini?')) {
        router.delete(route('categories.destroy', { category: id }), { preserveScroll: true });
    }
}
</script>

<template>
    <Head title="Kategori" />
    <AppLayout :breadcrumbs="[{ title: 'Kategori', href: '/categories' }]">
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
                    placeholder="Cari kategori..."
                    class="w-full max-w-sm rounded-md border bg-background px-3 py-2"
                />
                <Link :href="route('categories.create')" class="rounded-md bg-primary px-4 py-2 text-primary-foreground">
                    Tambah Kategori
                </Link>
            </div>

            <div class="overflow-x-auto rounded-md border">
                <table class="w-full text-left text-sm">
                    <thead class="bg-muted">
                        <tr>
                            <th class="px-4 py-2">Nama</th>
                            <th class="px-4 py-2">Jumlah Buku</th>
                            <th class="px-4 py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="c in categories.data" :key="c.id" class="border-t">
                            <td class="px-4 py-2">{{ c.nama }}</td>
                            <td class="px-4 py-2">{{ c.books_count }}</td>
                            <td class="space-x-3 px-4 py-2">
                                <Link :href="route('categories.edit', { category: c.id })" class="text-blue-600">Ubah</Link>
                                <button class="text-red-600" @click="hapus(c.id)">Hapus</button>
                            </td>
                        </tr>
                        <tr v-if="categories.data.length === 0">
                            <td colspan="3" class="px-4 py-6 text-center text-muted-foreground">Tidak ada data.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="flex flex-wrap gap-1">
                <button
                    v-for="(l, i) in categories.links"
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