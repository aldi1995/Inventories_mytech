<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    stores: Array,   // Daftar toko tujuan
    products: Array  // Daftar produk
});

// Form Transaksi Mutasi
const form = useForm({
    to_store_id: null,
    items: [] 
});

// State input item sementara
const selectedProduct = ref(null);
const tempQty = ref(1);

// Tambah ke daftar mutasi
const addItem = () => {
    if (!selectedProduct.value || tempQty.value < 1) return;
    
    const existing = form.items.find(i => i.product_id === selectedProduct.value.id);
    if (existing) {
        existing.quantity += parseInt(tempQty.value);
    } else {
        form.items.push({
            product_id: selectedProduct.value.id,
            name: selectedProduct.value.name,
            sku: selectedProduct.value.sku,
            quantity: parseInt(tempQty.value)
        });
    }

    selectedProduct.value = null;
    tempQty.value = 1;
};

const removeItem = (index) => {
    form.items.splice(index, 1);
};

const submit = () => {
    if (!form.to_store_id) return alert('Pilih toko tujuan terlebih dahulu!');
    if (form.items.length === 0) return alert('Daftar barang mutasi masih kosong!');

    form.post(route('stock-mutations.store'), {
        onSuccess: () => {
            form.reset();
            alert('Mutasi stok berhasil diproses!');
        }
    });
};
</script>

<template>
    <AppLayout title="Mutasi Antar Toko">
        <template #default>
            <div class="d-flex align-center mb-6">
                <div>
                    <h2 class="text-h4 font-weight-black text-slate-900">Mutasi Antar Toko</h2>
                    <p class="text-grey-darken-1">Pindahkan stok barang antar cabang dengan aman dan tercatat.</p>
                </div>
            </div>

            <v-row>
                <v-col cols="12" md="4">
                    <v-card rounded="xl" border elevation="0" class="pa-6">
                        <div class="text-subtitle-1 font-weight-bold mb-4">Pengaturan Mutasi</div>
                        
                        <v-label class="font-weight-bold mb-2">Kirim Ke Cabang:</v-label>
                        <v-select 
                            v-model="form.to_store_id" 
                            :items="stores" 
                            item-title="name" 
                            item-value="id" 
                            placeholder="Pilih Toko Tujuan" 
                            variant="outlined" 
                            rounded="lg" 
                            color="primary"
                            prepend-inner-icon="mdi-map-marker-path"
                        />

                        <v-divider class="my-4" />

                        <div class="text-subtitle-2 font-weight-bold mb-2">Pilih Barang & Jumlah:</div>
                        <v-autocomplete
                            v-model="selectedProduct"
                            :items="products"
                            item-title="name"
                            return-object
                            label="Cari Nama Produk / SKU"
                            variant="outlined"
                            rounded="lg"
                            class="mb-3"
                        />
                        <v-text-field
                            v-model="tempQty"
                            type="number"
                            label="Jumlah Mutasi"
                            variant="outlined"
                            rounded="lg"
                            min="1"
                            class="mb-4"
                        />
                        <v-btn block color="primary" variant="tonal" rounded="lg" @click="addItem" prepend-icon="mdi-plus">
                            Tambah ke Daftar
                        </v-btn>
                    </v-card>
                </v-col>

                <v-col cols="12" md="8">
                    <v-card rounded="xl" border elevation="0" class="h-100 d-flex flex-column">
                        <v-card-title class="pa-6 font-weight-black">Daftar Barang Mutasi</v-card-title>
                        <v-divider />
                        
                        <v-table class="flex-grow-1">
                            <thead>
                                <tr class="text-overline">
                                    <th>SKU</th>
                                    <th>Nama Produk</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in form.items" :key="index">
                                    <td class="font-weight-bold text-primary">{{ item.sku }}</td>
                                    <td>{{ item.name }}</td>
                                    <td class="text-center">
                                        <v-chip size="small" color="primary" variant="flat" class="font-weight-bold">
                                            {{ item.quantity }}
                                        </v-chip>
                                    </td>
                                    <td class="text-right">
                                        <v-btn icon="mdi-trash-can-outline" variant="text" color="error" size="small" @click="removeItem(index)" />
                                    </td>
                                </tr>
                                <tr v-if="form.items.length === 0">
                                    <td colspan="4" class="text-center py-12 text-grey-lighten-1">
                                        <v-icon icon="mdi-package-variant-closed" size="48" class="mb-2" /><br>
                                        Belum ada barang yang dipilih untuk dimutasi.
                                    </td>
                                </tr>
                            </tbody>
                        </v-table>

                        <v-divider />
                        <div class="pa-6">
                            <v-btn 
                                block 
                                color="primary" 
                                size="large" 
                                rounded="lg" 
                                class="font-weight-bold"
                                :disabled="form.items.length === 0 || !form.to_store_id"
                                :loading="form.processing"
                                @click="submit"
                            >
                                Proses Mutasi Stok Sekarang
                            </v-btn>
                        </div>
                    </v-card>
                </v-col>
            </v-row>
        </template>
    </AppLayout>
</template>