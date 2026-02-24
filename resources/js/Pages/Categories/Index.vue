<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({ categories: Array });
const dialog = ref(false);
const isEdit = ref(false);

const form = useForm({ id: null, name: '' });

const openModal = (item = null) => {
    isEdit.value = !!item;
    item ? (form.id = item.id, form.name = item.name) : form.reset();
    dialog.value = true;
};

const submit = () => {
    const action = isEdit.value ? route('categories.update', form.id) : route('categories.store');
    const method = isEdit.value ? 'put' : 'post';
    form[method](action, { onSuccess: () => dialog.value = false });
};

const deleteItem = (id) => {
    if(confirm('Hapus kategori ini?')) form.delete(route('categories.destroy', id));
};
</script>

<template>
    <AppLayout title="Kategori Produk">
        <div class="d-flex align-center mb-6">
            <div>
                <h2 class="text-h4 font-weight-black text-slate-900">Kategori Produk</h2>
                <p class="text-grey-darken-1">Kelola pengelompokan barang dagangan Anda.</p>
            </div>
            <v-spacer />
            <v-btn color="primary" prepend-icon="mdi-plus" rounded="lg" size="large" @click="openModal()">Tambah Kategori</v-btn>
        </div>

        <v-card rounded="xl" border elevation="0">
            <v-table>
                <thead>
                    <tr>
                        <th class="font-weight-bold">Nama Kategori</th>
                        <th class="font-weight-bold">Slug</th>
                        <th class="text-center font-weight-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="cat in categories" :key="cat.id">
                        <td>{{ cat.name }}</td>
                        <td><v-chip size="x-small">{{ cat.slug }}</v-chip></td>
                        <td class="text-center">
                            <v-btn icon="mdi-pencil-outline" variant="text" color="primary" @click="openModal(cat)" />
                            <v-btn icon="mdi-delete-outline" variant="text" color="error" @click="deleteItem(cat.id)" />
                        </td>
                    </tr>
                </tbody>
            </v-table>
        </v-card>

        <v-dialog v-model="dialog" max-width="400" persistent scrollable>
            <v-card rounded="xl">
                <v-card-title class="font-weight-bold pa-6">{{ isEdit ? 'Edit Kategori' : 'Kategori Baru' }}</v-card-title>
                <v-card-text class="pa-6">
                    <v-text-field v-model="form.name" label="Nama Kategori" variant="outlined" rounded="lg" color="primary" :error-messages="form.errors.name" />
                </v-card-text>
                <v-card-actions class="pa-6">
                    <v-btn variant="text" @click="dialog = false">Batal</v-btn>
                    <v-btn color="primary" variant="flat" rounded="lg" @click="submit" :loading="form.processing">Simpan</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </AppLayout>
</template>