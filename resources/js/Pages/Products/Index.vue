<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({ products: Array, categories: Array });
const search = ref('');
const dialog = ref(false);
const isEdit = ref(false);

const form = useForm({
    id: null, category_id: null, sku: '', name: '', purchase_price: 0, selling_price: 0
});

const openModal = (item = null) => {
    isEdit.value = !!item;
    item ? Object.assign(form, item) : form.reset();
    dialog.value = true;
};

const submit = () => {
    const action = isEdit.value ? route('products.update', form.id) : route('products.store');
    form[isEdit.value ? 'put' : 'post'](action, { onSuccess: () => dialog.value = false });
};

const deleteItem = (id) => {
    if(confirm('Hapus produk ini?')) form.delete(route('products.destroy', id));
};

const filteredProducts = computed(() => {
    return props.products.filter(p => p.name.toLowerCase().includes(search.value.toLowerCase()) || p.sku.toLowerCase().includes(search.value.toLowerCase()));
});

const formatIDR = (val) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(val);
</script>

<template>
    <AppLayout title="Produk & SKU">
        <div class="d-flex align-center mb-6">
            <h2 class="text-h4 font-weight-black">Produk & SKU</h2>
            <v-spacer />
            <v-btn color="primary" prepend-icon="mdi-plus" rounded="lg" @click="openModal()">Tambah Produk</v-btn>
        </div>

        <v-card rounded="xl" border elevation="0" class="mb-6 pa-4">
            <v-text-field v-model="search" prepend-inner-icon="mdi-magnify" placeholder="Cari SKU atau Nama..." variant="outlined" hide-details rounded="lg" density="compact" />
        </v-card>

        <v-card rounded="xl" border elevation="0">
            <v-table>
                <thead>
                    <tr class="text-overline">
                        <th>SKU</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="p in filteredProducts" :key="p.id">
                        <td class="font-weight-bold text-primary">{{ p.sku }}</td>
                        <td>{{ p.name }}</td>
                        <td><v-chip size="x-small" color="primary" variant="tonal">{{ p.category?.name }}</v-chip></td>
                        <td>{{ formatIDR(p.purchase_price) }}</td>
                        <td class="font-weight-bold">{{ formatIDR(p.selling_price) }}</td>
                        <td class="text-center">
                            <v-btn icon="mdi-pencil-outline" variant="text" color="primary" @click="openModal(p)" />
                            <v-btn icon="mdi-delete-outline" variant="text" color="error" @click="deleteItem(p.id)" />
                        </td>
                    </tr>
                </tbody>
            </v-table>
        </v-card>

        <v-dialog v-model="dialog" max-width="600" persistent scrollable>
            <v-card rounded="xl">
                <v-card-title class="font-weight-bold pa-6">{{ isEdit ? 'Edit Produk' : 'Produk Baru' }}</v-card-title>
                <v-divider />
                <v-card-text class="pa-6" style="max-height: 500px;">
                    <v-row>
                        <v-col cols="12" md="6"><v-text-field v-model="form.sku" label="SKU" variant="outlined" rounded="lg" /></v-col>
                        <v-col cols="12" md="6"><v-select v-model="form.category_id" :items="categories" item-title="name" item-value="id" label="Kategori" variant="outlined" rounded="lg" /></v-col>
                        <v-col cols="12"><v-text-field v-model="form.name" label="Nama Produk" variant="outlined" rounded="lg" /></v-col>
                        <v-col cols="12" md="6"><v-text-field v-model="form.purchase_price" label="Harga Beli" type="number" prefix="Rp" variant="outlined" rounded="lg" /></v-col>
                        <v-col cols="12" md="6"><v-text-field v-model="form.selling_price" label="Harga Jual" type="number" prefix="Rp" variant="outlined" rounded="lg" /></v-col>
                    </v-row>
                </v-card-text>
                <v-divider />
                <v-card-actions class="pa-6">
                    <v-spacer /><v-btn variant="text" @click="dialog = false">Batal</v-btn>
                    <v-btn color="primary" variant="flat" rounded="lg" @click="submit" :loading="form.processing">Simpan Produk</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </AppLayout>
</template>