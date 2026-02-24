<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    purchases: Array,
    suppliers: Array,
    products: Array
});

const dialog = ref(false);

// Form transaksi PO
const form = useForm({
    supplier_id: null,
    total_amount: 0,
    items: [] // Array untuk menampung banyak produk
});

// State untuk input item sementara
const selectedProduct = ref(null);
const tempQty = ref(1);
const tempPrice = ref(0);

// Tambah item ke "Keranjang" PO
const addItem = () => {
    if (!selectedProduct.value) return;
    
    form.items.push({
        product_id: selectedProduct.value.id,
        name: selectedProduct.value.name,
        quantity: tempQty.value,
        cost_price: tempPrice.value,
        subtotal: tempQty.value * tempPrice.value
    });

    // Hitung ulang total
    form.total_amount = form.items.reduce((acc, item) => acc + item.subtotal, 0);
    
    // Reset input sementara
    selectedProduct.value = null;
    tempQty.value = 1;
    tempPrice.value = 0;
};

const removeItem = (index) => {
    form.items.splice(index, 1);
    form.total_amount = form.items.reduce((acc, item) => acc + item.subtotal, 0);
};

const submit = () => {
    form.post(route('purchases.store'), {
        onSuccess: () => {
            dialog.value = false;
            form.reset();
        }
    });
};

const formatIDR = (val) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(val);
</script>

<template>
    <AppLayout title="Stok Masuk (PO)">
        <div class="d-flex align-center mb-6">
            <div>
                <h2 class="text-h4 font-weight-black text-slate-900">Stok Masuk (PO)</h2>
                <p class="text-grey-darken-1">Pencatatan barang masuk dari supplier ke gudang aktif.</p>
            </div>
            <v-spacer />
            <v-btn color="primary" prepend-icon="mdi-plus" rounded="lg" size="large" @click="dialog = true">Buat PO Baru</v-btn>
        </div>

        <v-card rounded="xl" border elevation="0">
            <v-table>
                <thead>
                    <tr class="text-overline">
                        <th>Tanggal</th>
                        <th>No. Referensi</th>
                        <th>Supplier</th>
                        <th>Total Transaksi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="po in purchases" :key="po.id">
                        <td>{{ new Date(po.created_at).toLocaleDateString('id-ID') }}</td>
                        <td class="font-weight-bold text-primary">{{ po.reference_number }}</td>
                        <td>{{ po.supplier?.name }}</td>
                        <td class="font-weight-bold">{{ formatIDR(po.total_amount) }}</td>
                        <td><v-chip size="x-small" color="success">{{ po.status }}</v-chip></td>
                    </tr>
                </tbody>
            </v-table>
        </v-card>

        <v-dialog v-model="dialog" fullscreen persistent>
            <v-card class="bg-slate-50">
                <v-toolbar color="white" border="b">
                    <v-btn icon="mdi-close" @click="dialog = false" />
                    <v-toolbar-title class="font-weight-black text-h6">Formulir Stok Masuk Baru</v-toolbar-title>
                    <v-spacer />
                    <v-btn color="primary" variant="flat" rounded="lg" class="px-6 me-4" @click="submit" :loading="form.processing">Simpan Transaksi</v-btn>
                </v-toolbar>

                <v-container fluid class="pa-8">
                    <v-row>
                        <v-col cols="12" md="4">
                            <v-card rounded="xl" border elevation="0" class="pa-6 mb-4">
                                <div class="text-subtitle-1 font-weight-bold mb-4">Informasi Utama</div>
                                <v-select v-model="form.supplier_id" :items="suppliers" item-title="name" item-value="id" label="Pilih Supplier" variant="outlined" rounded="lg" color="primary" />
                                <v-divider class="my-4" />
                                <div class="d-flex justify-space-between align-center">
                                    <span class="text-grey">Total Tagihan:</span>
                                    <span class="text-h5 font-weight-black text-primary">{{ formatIDR(form.total_amount) }}</span>
                                </div>
                            </v-card>
                        </v-col>

                        <v-col cols="12" md="8">
                            <v-card rounded="xl" border elevation="0" class="pa-6">
                                <div class="text-subtitle-1 font-weight-bold mb-4">Input Item Barang</div>
                                <v-row class="align-center">
                                    <v-col cols="12" md="5">
                                        <v-select v-model="selectedProduct" :items="products" item-title="name" return-object label="Cari Produk" variant="outlined" rounded="lg" hide-details />
                                    </v-col>
                                    <v-col cols="12" md="2">
                                        <v-text-field v-model="tempQty" type="number" label="Qty" variant="outlined" rounded="lg" hide-details />
                                    </v-col>
                                    <v-col cols="12" md="3">
                                        <v-text-field v-model="tempPrice" type="number" label="Harga Beli" variant="outlined" rounded="lg" hide-details prefix="Rp" />
                                    </v-col>
                                    <v-col cols="12" md="2">
                                        <v-btn block color="primary" height="56" rounded="lg" @click="addItem">Tambah</v-btn>
                                    </v-col>
                                </v-row>

                                <v-divider class="my-6" />

                                <v-table>
                                    <thead>
                                        <tr class="text-uppercase text-caption font-weight-bold">
                                            <th>Nama Produk</th>
                                            <th>Quantity</th>
                                            <th>Harga Satuan</th>
                                            <th>Subtotal</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(item, index) in form.items" :key="index">
                                            <td>{{ item.name }}</td>
                                            <td>{{ item.quantity }}</td>
                                            <td>{{ formatIDR(item.cost_price) }}</td>
                                            <td class="font-weight-bold">{{ formatIDR(item.subtotal) }}</td>
                                            <td><v-btn icon="mdi-close-circle" variant="text" color="error" size="small" @click="removeItem(index)" /></td>
                                        </tr>
                                    </tbody>
                                </v-table>
                            </v-card>
                        </v-col>
                    </v-row>
                </v-container>
            </v-card>
        </v-dialog>
    </AppLayout>
</template>