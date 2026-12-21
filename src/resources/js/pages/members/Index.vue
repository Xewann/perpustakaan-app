<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps<{
    members: {
        data: { id: number; no_anggota: string; nama: string; telepon: string }[];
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
        router.get(route('members.index'), { search: value }, { preserveState: true, replace: true });
    }, 300);
});

function hapus(id: number) {
    if (confirm('Hapus anggota ini?')) {
        router.delete(route('members.destroy', { member: id }), { preserveScroll: true });
    }
}
</script>

<template>
    <Head title="Anggota" />
    <AppLayout :breadcrumbs="[{ title: 'Anggota', href: '/members' }]">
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
                    placeholder="Cari nama atau no. anggota..."
                    class="w-full max-w-sm rounded-md border bg-background px-3 py-2"
                />
                <Link :href="route('members.create')" class="rounded-md bg-primary px-4 py-2 text-primary-foreground">
                    Tambah Anggota
                </Link>
            </div>

            <div class="overflow-x-auto rounded-md border">
                <table class="w-full text-left text-sm">
                    <thead class="bg-muted">
                        <tr>
                            <th class="px-4 py-2">No. Anggota</th>
                            <th class="px-4 py-2">Nama</th>
                            <th class="px-4 py-2">Telepon</th>
                            <th class="px-4 py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="m in members.data" :key="m.id" class="border-t">
                            <td class="px-4 py-2">{{ m.no_anggota }}</td>
                            <td class="px-4 py-2">{{ m.nama }}</td>
                            <td class="px-4 py-2">{{ m.telepon }}</td>
                            <td class="space-x-3 px-4 py-2">
                                <Link :href="route('members.edit', { member: m.id })" class="text-blue-600">Ubah</Link>
                                <button class="text-red-600" @click="hapus(m.id)">Hapus</button>
                            </td>
                        </tr>
                        <tr v-if="members.data.length === 0">
                            <td colspan="4" class="px-4 py-6 text-center text-muted-foreground">Tidak ada data.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="flex flex-wrap gap-1">
                <button
                    v-for="(l, i) in members.links"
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