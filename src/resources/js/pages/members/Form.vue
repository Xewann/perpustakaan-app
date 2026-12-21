<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps<{
    member: { id: number; no_anggota: string; nama: string; telepon: string } | null;
}>();

const form = useForm({
    no_anggota: props.member?.no_anggota ?? '',
    nama: props.member?.nama ?? '',
    telepon: props.member?.telepon ?? '',
});

function submit() {
    if (props.member) {
        form.put(route('members.update', { member: props.member.id }));
    } else {
        form.post(route('members.store'));
    }
}
</script>

<template>
    <Head :title="member ? 'Ubah Anggota' : 'Tambah Anggota'" />
    <AppLayout :breadcrumbs="[{ title: 'Anggota', href: '/members' }, { title: member ? 'Ubah' : 'Tambah', href: '#' }]">
        <form class="max-w-xl space-y-4 p-4" @submit.prevent="submit">
            <div>
                <label class="mb-1 block text-sm font-medium">No. Anggota</label>
                <input v-model="form.no_anggota" type="text" class="w-full rounded-md border bg-background px-3 py-2" />
                <p v-if="form.errors.no_anggota" class="mt-1 text-sm text-red-600">{{ form.errors.no_anggota }}</p>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Nama</label>
                <input v-model="form.nama" type="text" class="w-full rounded-md border bg-background px-3 py-2" />
                <p v-if="form.errors.nama" class="mt-1 text-sm text-red-600">{{ form.errors.nama }}</p>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Telepon</label>
                <input v-model="form.telepon" type="text" class="w-full rounded-md border bg-background px-3 py-2" />
                <p v-if="form.errors.telepon" class="mt-1 text-sm text-red-600">{{ form.errors.telepon }}</p>
            </div>

            <div class="flex gap-3">
                <button type="submit" :disabled="form.processing" class="rounded-md bg-primary px-4 py-2 text-primary-foreground">
                    Simpan
                </button>
                <Link :href="route('members.index')" class="rounded-md border px-4 py-2">Batal</Link>
            </div>
        </form>
    </AppLayout>
</template>