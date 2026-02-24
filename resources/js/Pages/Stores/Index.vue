<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    stores: Array
});

// State UI
const search = ref('');
const dialog = ref(false);
const isEdit = ref(false);

// Form Management (Inertia)
const form = useForm({
    id: null,
    code: '',
    name: '',
    address: '',
    is_active: true
});

// Fungsi Buka Modal
const openModal = (item = null) => {
    isEdit.value = !!item;
    if (item) {
        form.id = item.id;
        form.code = item.code;
        form.name = item.name;
        form.address = item.address;
        form.is_active = item.is_active === 1 || item.is_active === true;
    } else {
        form.reset();
        form.is_active = true;
    }
    dialog.value = true;
};

// Simpan atau Update Data
const submit = () => {
    if (isEdit.value) {
        form.put(route('stores.update', form.id), {
            onSuccess: () => {
                dialog.value = false;
                form.reset();
            }
        });
    } else {
        form.post(route('stores.store'), {
            onSuccess: () => {
                dialog.value = false;
                form.reset();
            }
        });
    }
};

// Filter Pencarian
const filteredStores = computed(() => {
    return props.stores.filter(s => 
        s.name.toLowerCase().includes(search.value.toLowerCase()) || 
        s.code.toLowerCase().includes(search.value.toLowerCase())
    );
});
</script>

<template>
    <AppLayout title="Manajemen Lokasi & Toko">
        <template #default>
            <div class="d-flex align-center mb-6">
                <div>
                    <h2 class="text-h4 font-weight-black text-slate-900">Lokasi & Toko</h2>
                    <p class="text-grey-darken-1">Kelola daftar gudang dan cabang di seluruh wilayah.</p>
                </div>
                <v-spacer />
                <v-btn 
                    color="primary" 
                    prepend-icon="mdi-plus" 
                    class="text-capitalize font-weight-bold" 
                    rounded="lg" 
                    size="large"
                    elevation="4"
                    @click="openModal()"
                >
                    Tambah Cabang
                </v-btn>
            </div>

            <v-card rounded="xl" elevation="0" border class="mb-6 pa-4">
                <v-text-field
                    v-model="search"
                    prepend-inner-icon="mdi-magnify"
                    placeholder="Cari berdasarkan nama atau kode cabang..."
                    variant="outlined"
                    density="compact"
                    hide-details
                    rounded="lg"
                    color="primary"
                />
            </v-card>

            <v-row>
                <v-col v-for="store in filteredStores" :key="store.id" cols="12" md="4">
                    <v-card rounded="xl" elevation="0" border class="pa-4 store-card h-100">
                        <div class="d-flex align-center mb-4">
                            <v-avatar color="primary-lighten-5" rounded="lg" size="48" class="me-3">
                                <v-icon icon="mdi-storefront" color="primary" />
                            </v-avatar>
                            <div class="overflow-hidden">
                                <div class="text-overline text-primary font-weight-black leading-tight">{{ store.code }}</div>
                                <div class="text-h6 font-weight-black text-truncate">{{ store.name }}</div>
                            </div>
                            <v-spacer />
                            <v-chip :color="store.is_active ? 'success' : 'error'" size="x-small" variant="tonal" class="font-weight-black">
                                {{ store.is_active ? 'AKTIF' : 'NON-AKTIF' }}
                            </v-chip>
                        </div>
                        
                        <p class="text-caption text-grey-darken-1 mb-6">
                            <v-icon icon="mdi-map-marker-outline" size="small" class="me-1" />
                            {{ store.address || 'Alamat belum diatur' }}
                        </p>

                        <v-divider class="mb-4" />
                        <v-btn block variant="tonal" color="primary" rounded="lg" prepend-icon="mdi-pencil" @click="openModal(store)">
                            Edit Data
                        </v-btn>
                    </v-card>
                </v-col>
            </v-row>

            <v-dialog v-model="dialog" max-width="500" persistent scrollable>
                <v-card rounded="xl">
                    <v-card-title class="font-weight-black text-h5 pa-6">
                        {{ isEdit ? 'Update Data Cabang' : 'Daftarkan Cabang Baru' }}
                    </v-card-title>
                    
                    <v-divider />

                    <v-card-text style="max-height: 400px;" class="pa-6">
                        <v-row>
                            <v-col cols="12">
                                <v-label class="font-weight-bold mb-2">Kode Cabang</v-label>
                                <v-text-field v-model="form.code" placeholder="Contoh: WH-JKT-01" variant="outlined" rounded="lg" color="primary" :error-messages="form.errors.code" />
                            </v-col>
                            <v-col cols="12">
                                <v-label class="font-weight-bold mb-2">Nama Toko/Gudang</v-label>
                                <v-text-field v-model="form.name" placeholder="Masukkan nama lokasi" variant="outlined" rounded="lg" color="primary" :error-messages="form.errors.name" />
                            </v-col>
                            <v-col cols="12">
                                <v-label class="font-weight-bold mb-2">Alamat Lengkap</v-label>
                                <v-textarea v-model="form.address" placeholder="Tuliskan alamat lengkap..." variant="outlined" rounded="lg" color="primary" rows="3" />
                            </v-col>
                            <v-col cols="12" v-if="isEdit">
                                <v-switch v-model="form.is_active" label="Status Cabang Aktif" color="success" inset hide-details />
                                <div class="text-caption text-grey mt-1">Non-aktifkan gudang jika sedang dalam masa maintenance.</div>
                            </v-col>
                        </v-row>
                    </v-card-text>

                    <v-divider />

                    <v-card-actions class="pa-6">
                        <v-spacer />
                        <v-btn variant="text" color="grey" class="text-capitalize font-weight-bold" @click="dialog = false">
                            Batal
                        </v-btn>
                        <v-btn color="primary" variant="flat" class="text-capitalize font-weight-bold px-6" rounded="lg" @click="submit" :loading="form.processing">
                            {{ isEdit ? 'Simpan Perubahan' : 'Daftarkan Sekarang' }}
                        </v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog>
        </template>
    </AppLayout>
</template>

<style scoped>
.store-card {
    transition: all 0.2s ease;
}
.store-card:hover {
    transform: translateY(-4px);
    border-color: #0D7C7D !important;
    box-shadow: 0 10px 25px -5px rgba(13, 124, 125, 0.1) !important;
}
</style>