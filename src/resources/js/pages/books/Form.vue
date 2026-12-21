<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps<{
    book: { id: number; category_id: number; judul: string; penulis: string; stok: number } | null;
    categories: { id: number; nama: string }[];
}>();

const form = useForm({
    category_id: props.book?.category_id ?? '',
    judul: props.book?.judul ?? '',
    penulis: props.book?.penulis ?? '',
    stok: props.book?.stok ?? 0,
});

function submit() {
    if (props.book) {
        form.put(route('books.update', { book: props.book.id }));
    } else {
        form.post(route('books.store'));
    }
}
</script>

<template>
    <Head :title="book ? 'Ubah Buku' : 'Tambah Buku'" />
    <AppLayout :breadcrumbs="[{ title: 'Buku', href: '/books' }, { title: book ? 'Ubah' : 'Tambah', href: '#' }]">
        <form class="max-w-xl space-y-4 p-4" @submit.prevent="submit">
            <div>
                <label class="mb-1 block text-sm font-medium">Kategori</label>
                <select v-model="form.category_id" class="w-full rounded-md border bg-background px-3 py-2">
                    <option value="" disabled>Pilih kategori</option>
                    <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.nama }}</option>
                </select>
                <p v-if="form.errors.category_id" class="mt-1 text-sm text-red-600">{{ form.errors.category_id }}</p>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Judul</label>
                <input v-model="form.judul" type="text" class="w-full rounded-md border bg-background px-3 py-2" />
                <p v-if="form.errors.judul" class="mt-1 text-sm text-red-600">{{ form.errors.judul }}</p>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Penulis</label>
                <input v-model="form.penulis" type="text" class="w-full rounded-md border bg-background px-3 py-2" />
                <p v-if="form.errors.penulis" class="mt-1 text-sm text-red-600">{{ form.errors.penulis }}</p>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Stok</label>
                <input v-model="form.stok" type="number" min="0" class="w-full rounded-md border bg-background px-3 py-2" />
                <p v-if="form.errors.stok" class="mt-1 text-sm text-red-600">{{ form.errors.stok }}</p>
            </div>

            <div class="flex gap-3">
                <button type="submit" :disabled="form.processing" class="rounded-md bg-primary px-4 py-2 text-primary-foreground">
                    Simpan
                </button>
                <Link :href="route('books.index')" class="rounded-md border px-4 py-2">Batal</Link>
            </div>
        </form>
    </AppLayout>
</template>