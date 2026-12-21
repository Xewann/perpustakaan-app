<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps<{
    members: { id: number; no_anggota: string; nama: string }[];
    books: { id: number; judul: string; penulis: string; stok: number }[];
}>();

const form = useForm({
    member_id: '' as number | '',
    book_ids: [] as number[],
});

function submit() {
    form.post(route('loans.store'));
}
</script>

<template>
    <Head title="Peminjaman Baru" />
    <AppLayout :breadcrumbs="[{ title: 'Peminjaman', href: '/loans' }, { title: 'Baru', href: '#' }]">
        <form class="max-w-2xl space-y-4 p-4" @submit.prevent="submit">
            <div>
                <label class="mb-1 block text-sm font-medium">Anggota</label>
                <select v-model="form.member_id" class="w-full rounded-md border bg-background px-3 py-2">
                    <option value="" disabled>Pilih anggota</option>
                    <option v-for="m in members" :key="m.id" :value="m.id">{{ m.no_anggota }} - {{ m.nama }}</option>
                </select>
                <p v-if="form.errors.member_id" class="mt-1 text-sm text-red-600">{{ form.errors.member_id }}</p>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Buku (maksimal 3, hanya yang stoknya tersedia)</label>
                <div class="max-h-72 space-y-1 overflow-y-auto rounded-md border p-3">
                    <label v-for="b in books" :key="b.id" class="flex cursor-pointer items-center gap-2 text-sm">
                        <input v-model="form.book_ids" type="checkbox" :value="b.id" />
                        <span>
                            {{ b.judul }}
                            <span class="text-muted-foreground">({{ b.penulis }}, stok {{ b.stok }})</span>
                        </span>
                    </label>
                    <p v-if="books.length === 0" class="text-sm text-muted-foreground">
                        Tidak ada buku dengan stok tersedia.
                    </p>
                </div>
                <p v-if="form.errors.book_ids" class="mt-1 text-sm text-red-600">{{ form.errors.book_ids }}</p>
            </div>

            <div class="flex gap-3">
                <button type="submit" :disabled="form.processing" class="rounded-md bg-primary px-4 py-2 text-primary-foreground">
                    Simpan
                </button>
                <Link :href="route('loans.index')" class="rounded-md border px-4 py-2">Batal</Link>
            </div>
        </form>
    </AppLayout>
</template>