<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps<{
    category: { id: number; nama: string } | null;
}>();

const form = useForm({
    nama: props.category?.nama ?? '',
});

function submit() {
    if (props.category) {
        form.put(route('categories.update', { category: props.category.id }));
    } else {
        form.post(route('categories.store'));
    }
}
</script>

<template>
    <Head :title="category ? 'Ubah Kategori' : 'Tambah Kategori'" />
    <AppLayout :breadcrumbs="[{ title: 'Kategori', href: '/categories' }, { title: category ? 'Ubah' : 'Tambah', href: '#' }]">
        <form class="max-w-xl space-y-4 p-4" @submit.prevent="submit">
            <div>
                <label class="mb-1 block text-sm font-medium">Nama</label>
                <input v-model="form.nama" type="text" class="w-full rounded-md border bg-background px-3 py-2" />
                <p v-if="form.errors.nama" class="mt-1 text-sm text-red-600">{{ form.errors.nama }}</p>
            </div>

            <div class="flex gap-3">
                <button type="submit" :disabled="form.processing" class="rounded-md bg-primary px-4 py-2 text-primary-foreground">
                    Simpan
                </button>
                <Link :href="route('categories.index')" class="rounded-md border px-4 py-2">Batal</Link>
            </div>
        </form>
    </AppLayout>
</template>