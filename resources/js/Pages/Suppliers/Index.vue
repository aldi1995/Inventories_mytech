<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    suppliers: Array
});

// State UI
const search = ref('');
const dialog = ref(false);
const isEdit = ref(false);

// Form Management (Sesuai dengan Model Supplier)
const form = useForm({
    id: null,
    name: '',
    phone: '',
    address: ''
});

const openModal = (item = null) => {
    isEdit.value = !!item;
    if (item) {
        form.id = item.id;
        form.name = item.name;
        form.phone = item.phone;
        form.address = item.address;
    } else {
        form.reset();
    }
    dialog.value = true;
};

const submit = () => {
    if (isEdit.value) {
        form.put(route('suppliers.update', form.id), {
            onSuccess: () => {
                dialog.value = false;
                form.reset();
            }
        });
    } else {
        form.post(route('suppliers.store'), {
            onSuccess: () => {
                dialog.value = false;
                form.reset();
            }
        });
    }
};

const filteredSuppliers = computed(() => {
    return props.suppliers.filter(s => 
        s.name.toLowerCase().includes(search.value.toLowerCase()) || 
        (s.phone && s.phone.includes(search.value))
    );
});
</script>

<template>
    <AppLayout title="Data Supplier">
        <template #default>
            <div class="d-flex align-center mb-6">
                <div>
                    <h2 class="text-h4 font-weight-black text-slate-900">Data Supplier</h2>
                    <p class="text-grey-darken-1">Manajemen mitra pemasok barang untuk rantai pasok Anda.</p>
                </div>
                <v-spacer />
                <v-btn color="primary" prepend-icon="mdi-plus" class="text-capitalize font-weight-bold" rounded="lg" size="large" @click="openModal()">
                    Tambah Supplier
                </v-btn>
            </div>

            <v-card rounded="xl" elevation="0" border class="mb-6 pa-4">
                <v-text-field
                    v-model="search"
                    prepend-inner-icon="mdi-magnify"
                    placeholder="Cari nama supplier atau nomor telepon..."
                    variant="outlined"
                    density="compact"
                    hide-details
                    rounded="lg"
                    color="primary"
                />
            </v-card>

            <v-card rounded="xl" elevation="0" border>
                <v-table>
                    <thead>
                        <tr class="text-overline">
                            <th class="font-weight-black">Nama Supplier</th>
                            <th class="font-weight-black">Kontak / Telepon</th>
                            <th class="font-weight-black">Alamat Lengkap</th>
                            <th class="text-center font-weight-black">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="supplier in filteredSuppliers" :key="supplier.id">
                            <td class="font-weight-bold">{{ supplier.name }}</td>
                            <td>
                                <v-chip size="small" variant="tonal" prepend-icon="mdi-phone" color="primary">
                                    {{ supplier.phone || '-' }}
                                </v-chip>
                            </td>
                            <td class="text-caption text-grey-darken-1">{{ supplier.address || 'Alamat tidak tersedia' }}</td>
                            <td class="text-center">
                                <v-btn icon="mdi-pencil-outline" size="small" variant="text" color="primary" @click="openModal(supplier)" />
                                <v-btn icon="mdi-delete-outline" size="small" variant="text" color="error" />
                            </td>
                        </tr>
                        <tr v-if="filteredSuppliers.length === 0">
                            <td colspan="4" class="text-center py-8 text-grey">Data supplier belum tersedia.</td>
                        </tr>
                    </tbody>
                </v-table>
            </v-card>

            <v-dialog v-model="dialog" max-width="500" persistent scrollable>
                <v-card rounded="xl">
                    <v-card-title class="font-weight-black text-h5 pa-6">
                        {{ isEdit ? 'Update Supplier' : 'Tambah Supplier Baru' }}
                    </v-card-title>
                    <v-divider />
                    <v-card-text class="pa-6" style="max-height: 400px;">
                        <v-row>
                            <v-col cols="12">
                                <v-label class="font-weight-bold mb-2">Nama Perusahaan/Vendor</v-label>
                                <v-text-field v-model="form.name" placeholder="Masukkan nama supplier" variant="outlined" rounded="lg" color="primary" :error-messages="form.errors.name" />
                            </v-col>
                            <v-col cols="12">
                                <v-label class="font-weight-bold mb-2">Nomor Telepon/WA</v-label>
                                <v-text-field v-model="form.phone" placeholder="Contoh: 08123456789" variant="outlined" rounded="lg" color="primary" />
                            </v-col>
                            <v-col cols="12">
                                <v-label class="font-weight-bold mb-2">Alamat Kantor</v-label>
                                <v-textarea v-model="form.address" placeholder="Tuliskan alamat lengkap vendor..." variant="outlined" rounded="lg" color="primary" rows="3" />
                            </v-col>
                        </v-row>
                    </v-card-text>
                    <v-divider />
                    <v-card-actions class="pa-6">
                        <v-spacer />
                        <v-btn variant="text" color="grey" class="text-capitalize font-weight-bold" @click="dialog = false">Batal</v-btn>
                        <v-btn color="primary" variant="flat" class="text-capitalize font-weight-bold px-6" rounded="lg" @click="submit" :loading="form.processing">
                            {{ isEdit ? 'Simpan Perubahan' : 'Simpan Supplier' }}
                        </v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog>
        </template>
    </AppLayout>
</template>