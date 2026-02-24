<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    inventories: Array, // Data stok saat ini di sistem
    products: Array     // Daftar produk untuk input opname baru
});

const search = ref('');
const dialog = ref(false);

// Form untuk penyesuaian stok
const form = useForm({
    product_id: null,
    actual_quantity: 0,
    note: ''
});

const openModal = (item = null) => {
    if (item) {
        form.product_id = item.product_id;
        form.actual_quantity = item.quantity;
    } else {
        form.reset();
    }
    dialog.value = true;
};

const submit = () => {
    form.post(route('stock-opname.store'), {
        onSuccess: () => {
            dialog.value = false;
            form.reset();
            alert('Stok fisik berhasil disinkronkan!');
        }
    });
};

// Filter untuk tabel stok
const filteredInventories = computed(() => {
    return props.inventories.filter(inv => 
        inv.product.name.toLowerCase().includes(search.value.toLowerCase()) || 
        inv.product.sku.toLowerCase().includes(search.value.toLowerCase())
    );
});
</script>

<template>
    <AppLayout title="Stock Opname">
        <template #default>
            <div class="d-flex align-center mb-6">
                <div>
                    <h2 class="text-h4 font-weight-black text-slate-900">Stock Opname</h2>
                    <p class="text-grey-darken-1">Audit dan sesuaikan jumlah stok fisik dengan catatan sistem.</p>
                </div>
                <v-spacer />
                <v-btn color="primary" prepend-icon="mdi-clipboard-edit-outline" rounded="lg" size="large" @click="openModal()">
                    Input Opname Baru
                </v-btn>
            </div>

            <v-card rounded="xl" border elevation="0">
                <v-card-title class="pa-4">
                    <v-text-field
                        v-model="search"
                        prepend-inner-icon="mdi-magnify"
                        label="Cari SKU atau Nama Produk..."
                        variant="outlined"
                        density="compact"
                        hide-details
                        rounded="lg"
                    />
                </v-card-title>
                
                <v-table class="px-4">
                    <thead>
                        <tr class="text-overline">
                            <th class="font-weight-black">Produk</th>
                            <th class="text-center font-weight-black">Stok Sistem</th>
                            <th class="text-center font-weight-black">Update Terakhir</th>
                            <th class="text-right font-weight-black">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="inv in filteredInventories" :key="inv.id">
                            <td>
                                <div class="font-weight-bold">{{ inv.product.name }}</div>
                                <div class="text-caption text-primary">{{ inv.product.sku }}</div>
                            </td>
                            <td class="text-center">
                                <v-chip color="primary" variant="tonal" class="font-weight-black">
                                    {{ inv.quantity }} Unit
                                </v-chip>
                            </td>
                            <td class="text-center text-caption text-grey">
                                {{ new Date(inv.updated_at).toLocaleString('id-ID') }}
                            </td>
                            <td class="text-right">
                                <v-btn 
                                    variant="flat" 
                                    color="secondary" 
                                    size="small" 
                                    rounded="lg" 
                                    prepend-icon="mdi-sync"
                                    @click="openModal(inv)"
                                >
                                    Sesuaikan
                                </v-btn>
                            </td>
                        </tr>
                        <tr v-if="filteredInventories.length === 0">
                            <td colspan="4" class="text-center py-8 text-grey">Data stok tidak ditemukan.</td>
                        </tr>
                    </tbody>
                </v-table>
            </v-card>

            <v-dialog v-model="dialog" max-width="500" persistent scrollable>
                <v-card rounded="xl">
                    <v-card-title class="font-weight-black text-h5 pa-6">
                        Koreksi Stok Fisik
                    </v-card-title>
                    <v-divider />
                    <v-card-text class="pa-6">
                        <v-row>
                            <v-col cols="12">
                                <v-label class="font-weight-bold mb-2">Pilih Produk</v-label>
                                <v-select 
                                    v-model="form.product_id" 
                                    :items="products" 
                                    item-title="name" 
                                    item-value="id" 
                                    variant="outlined" 
                                    rounded="lg" 
                                    placeholder="Cari barang yang akan dihitung"
                                />
                            </v-col>
                            <v-col cols="12">
                                <v-label class="font-weight-bold mb-2">Jumlah Fisik Sebenarnya</v-label>
                                <v-text-field 
                                    v-model="form.actual_quantity" 
                                    type="number" 
                                    variant="outlined" 
                                    rounded="lg" 
                                    color="primary"
                                    suffix="Unit"
                                />
                            </v-col>
                            <v-col cols="12">
                                <v-label class="font-weight-bold mb-2">Catatan Penyesuaian</v-label>
                                <v-textarea 
                                    v-model="form.note" 
                                    placeholder="Contoh: Barang rusak atau salah hitung..." 
                                    variant="outlined" 
                                    rounded="lg" 
                                    rows="2"
                                />
                            </v-col>
                        </v-row>
                    </v-card-text>
                    <v-divider />
                    <v-card-actions class="pa-6">
                        <v-spacer />
                        <v-btn variant="text" color="grey" @click="dialog = false">Batal</v-btn>
                        <v-btn 
                            color="primary" 
                            variant="flat" 
                            class="px-6 font-weight-bold" 
                            rounded="lg" 
                            @click="submit"
                            :loading="form.processing"
                        >
                            Update Stok Fisik
                        </v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog>
        </template>
    </AppLayout>
</template>