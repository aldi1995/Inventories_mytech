<script setup>
import { ref, computed } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import {
  VApp, VNavigationDrawer, VAppBar, VMain, VList, VListItem, VListSubheader,
  VIcon, VAvatar, VBtn, VSpacer, VDivider, VMenu, VDialog, VCard, VCardText, VCardActions
} from 'vuetify/components';

const props = defineProps({
  title: String
});

const drawer = ref(true);
const logoutDialog = ref(false);
const page = usePage();

const themeColors = { 
  primary: '#0D7C7D', 
  dark: '#0F172A', 
  background: '#F1F5F9' 
};

// Data User & Global Props dari Inertia (Handle null/undefined)
const user = computed(() => page.props.auth?.user || { name: 'Guest' });
const stores = computed(() => page.props.stores || []);
const activeStoreId = computed(() => page.props.active_store_id);

// Menampilkan nama toko aktif di Topbar
const activeStoreName = computed(() => {
  const store = stores.value.find(s => s.id === activeStoreId.value);
  return store ? store.name : 'Pilih Cabang';
});

const confirmLogout = () => {
  logoutDialog.value = false;
  router.post(route('logout'));
};

// Fungsi Ganti Toko
const switchStore = (storeId) => {
  router.post(route('store.switch', storeId), {}, {
    preserveScroll: true,
    onSuccess: () => console.log('Cabang aktif diganti ke:', storeId)
  });
};

const navigateTo = (routeName) => {
  if (routeName && routeName !== '#') {
    router.get(route(routeName));
  }
};
</script>

<template>
  <v-app :style="{ backgroundColor: themeColors.background }">
    <Head :title="title" />

    <v-dialog v-model="logoutDialog" max-width="400" persistent transition="dialog-bottom-transition">
      <v-card rounded="xl" class="pa-4">
        <v-card-text class="text-center pt-6">
          <v-avatar color="red-lighten-5" size="70" class="mb-4">
            <v-icon icon="mdi-power" color="error" size="36" />
          </v-avatar>
          <h3 class="text-h5 font-weight-black mb-2 text-slate-900">Akhiri Sesi?</h3>
          <p class="text-grey-darken-1">Pastikan semua data transaksi hari ini sudah tersimpan.</p>
        </v-card-text>
        <v-card-actions class="pb-6 px-6 d-flex flex-column">
          <v-btn block color="grey-lighten-3" variant="flat" class="text-capitalize font-weight-bold mb-3" rounded="lg" size="large" @click="logoutDialog = false">
            Batal
          </v-btn>
          <v-btn block color="primary" variant="flat" class="text-capitalize font-weight-bold" rounded="lg" size="large" theme="dark" @click="confirmLogout">
            Ya, Keluar
          </v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>

    <v-navigation-drawer v-model="drawer" elevation="0" border="0" class="enterprise-sidebar" width="300">
      <div class="pa-6 d-flex align-center">
        <v-avatar color="primary" size="36" class="me-3 elevation-4" rounded="lg">
          <v-icon icon="mdi-shield-check" color="white" size="20" />
        </v-avatar>
        <div>
          <div class="text-subtitle-1 font-weight-black leading-tight text-slate-900 uppercase">
            EXPLORAL <span class="text-primary">INV</span>
          </div>
          <div class="text-super-small text-grey font-weight-bold uppercase">Enterprise Portal</div>
        </div>
      </div>

      <v-divider class="mx-4 mb-2" />

      <v-list density="compact" nav class="px-4">
        <v-list-item 
          prepend-icon="mdi-view-dashboard-outline" 
          title="Dashboard Ringkasan" 
          :active="route().current('dashboard')"
          rounded="lg" 
          color="primary" 
          class="mb-4 menu-item"
          @click="navigateTo('dashboard')" 
        />

        <v-list-subheader class="text-super-small font-weight-black text-primary text-uppercase px-4 mt-2">Master Data</v-list-subheader>
        <v-list-item 
          prepend-icon="mdi-storefront-outline" title="Lokasi & Toko" rounded="lg" class="mb-1 menu-item" 
          :active="route().current('stores.*')" @click="navigateTo('stores.index')" 
        />
        <v-list-item 
          prepend-icon="mdi-barcode-scan" title="Produk & SKU" rounded="lg" class="mb-1 menu-item" 
          :active="route().current('products.*')" @click="navigateTo('products.index')" 
        />
        <v-list-item 
          prepend-icon="mdi-tag-outline" title="Kategori" rounded="lg" class="mb-1 menu-item" 
          :active="route().current('categories.*')" @click="navigateTo('categories.index')" 
        />
        <v-list-item 
          prepend-icon="mdi-truck-delivery-outline" title="Data Supplier" rounded="lg" class="mb-4 menu-item" 
          :active="route().current('suppliers.*')" @click="navigateTo('suppliers.index')" 
        />

        <v-list-subheader class="text-super-small font-weight-black text-primary text-uppercase px-4">Operasional Stok</v-list-subheader>
        <v-list-item 
          prepend-icon="mdi-arrow-down-bold-circle-outline" title="Stok Masuk (PO)" rounded="lg" class="mb-1 menu-item" 
          :active="route().current('purchases.*')" @click="navigateTo('purchases.index')" 
        />
        <v-list-item 
          prepend-icon="mdi-transit-transfer" title="Mutasi Antar Toko" rounded="lg" class="mb-1 menu-item" 
          :active="route().current('stock-mutations.*')" @click="navigateTo('stock-mutations.index')" 
        />
        <v-list-item 
          prepend-icon="mdi-clipboard-check-outline" title="Stock Opname" rounded="lg" class="mb-4 menu-item" 
          :active="route().current('stock-opname.*')" @click="navigateTo('stock-opname.index')" 
        />

        <v-list-subheader class="text-super-small font-weight-black text-primary text-uppercase px-4">Finance & Laporan</v-list-subheader>
        <v-list-item 
          prepend-icon="mdi-cash-register" title="Penjualan Cabang" rounded="lg" class="mb-1 menu-item" 
          :active="route().current('sales.*')" @click="navigateTo('sales.index')" 
        />
        <v-list-item 
          prepend-icon="mdi-chart-box-outline" title="Laporan Laba Rugi" rounded="lg" class="mb-4 menu-item" 
          :active="route().current('reports.*')" @click="navigateTo('reports.profit-loss')" 
        />

        <v-list-subheader class="text-super-small font-weight-black text-primary text-uppercase px-4">Administration</v-list-subheader>
        <v-list-item prepend-icon="mdi-account-key-outline" title="User & Role Access" rounded="lg" class="mb-1 menu-item" />
        <v-list-item prepend-icon="mdi-history" title="Audit Log Aktivitas" rounded="lg" class="mb-1 menu-item" />
      </v-list>

      <template v-slot:append>
        <div class="pa-4">
          <v-card variant="flat" color="#F8FAFC" rounded="xl" class="pa-3 border shadow-sm">
            <div class="d-flex align-center">
              <v-avatar size="32" color="primary" class="me-3">
                <v-icon icon="mdi-account" color="white" size="20" />
              </v-avatar>
              <div class="overflow-hidden">
                <div class="text-caption font-weight-black text-truncate">{{ user.name }}</div>
                <div class="text-super-small text-grey font-weight-bold uppercase">Super Admin</div>
              </div>
              <v-spacer />
              <v-btn icon="mdi-power" size="x-small" variant="tonal" color="error" @click="logoutDialog = true" />
            </div>
          </v-card>
        </div>
      </template>
    </v-navigation-drawer>

    <v-app-bar flat border="b" color="white" class="px-4">
      <v-btn icon="mdi-menu-open" variant="text" color="grey-darken-1" @click="drawer = !drawer" />
      
      <v-menu rounded="xl" transition="slide-y-transition">
        <template v-slot:activator="{ props }">
          <v-btn v-bind="props" variant="tonal" color="primary" class="text-capitalize font-weight-black ms-4 px-4" rounded="lg">
            <v-icon start icon="mdi-storefront-outline" size="small" />
            {{ activeStoreName }}
            <v-icon end icon="mdi-chevron-down" size="x-small" />
          </v-btn>
        </template>
        <v-list elevation="12" min-width="250" class="pa-2">
          <div class="text-super-small font-weight-black text-grey px-4 py-2 uppercase">Ganti Lokasi Gudang</div>
          <v-list-item 
            v-for="store in stores" 
            :key="store.id" 
            :title="store.name" 
            :active="store.id === activeStoreId"
            rounded="lg" 
            link
            color="primary"
            @click="switchStore(store.id)" 
          >
            <template v-slot:prepend>
              <v-icon :icon="store.id === activeStoreId ? 'mdi-check-circle' : 'mdi-circle-outline'" size="small" />
            </template>
          </v-list-item>
        </v-list>
      </v-menu>

      <v-spacer />
      <v-btn icon size="small" class="me-2"><v-badge color="error" dot><v-icon icon="mdi-bell-outline" /></v-badge></v-btn>
      <v-divider vertical inset class="mx-3 my-4" />
      <div class="text-subtitle-2 font-weight-black px-4">{{ user.name }}</div>
    </v-app-bar>

    <v-main>
      <v-container fluid class="pa-8">
        <slot />
      </v-container>
    </v-main>
  </v-app>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

:deep(.v-application) {
  font-family: 'Plus Jakarta Sans', sans-serif !important;
}

.enterprise-sidebar {
  background-color: white !important;
}

.text-super-small {
  font-size: 10px;
  letter-spacing: 1px;
}

.menu-item {
  cursor: pointer !important;
  transition: all 0.2s ease;
}

.menu-item:hover {
  background-color: rgba(13, 124, 125, 0.04);
}

:deep(.v-list-item--active) {
  background-color: rgba(13, 124, 125, 0.08) !important;
  color: #0D7C7D !important;
  font-weight: 800 !important;
}

:deep(.v-list-item__prepend .v-icon) {
  opacity: 0.8;
  font-size: 20px;
}
</style>