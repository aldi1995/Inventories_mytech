<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import {
  VApp, VNavigationDrawer, VAppBar, VMain, VList, VListItem, 
  VIcon, VAvatar, VBtn, VSpacer, VDivider, VListItemTitle, VMenu
} from 'vuetify/components';

const drawer = ref(true);
const themeColors = { primary: '#0D7C7D', dark: '#1A2E2E', background: '#F4F7F6' };

// Daftar Menu Lengkap untuk Admin
const menuItems = [
  { title: 'Dashboard', icon: 'mdi-view-dashboard-outline', route: 'dashboard' },
  { type: 'subheader', title: 'LMS MANAGEMENT' },
  { title: 'Kategori Kursus', icon: 'mdi-tag-outline', route: 'categories.index' },
  { title: 'Manajemen Kursus', icon: 'mdi-book-open-variant', route: 'courses.index' },
  { title: 'Materi & Video', icon: 'mdi-play-circle-outline', route: 'lessons.index' },
  { type: 'subheader', title: 'USER & ACCESS' },
  { title: 'Data Siswa', icon: 'mdi-account-group-outline', route: 'students.index' },
  { title: 'Instruktur', icon: 'mdi-teach', route: 'instructors.index' },
  { title: 'Role & Permission', icon: 'mdi-shield-key-outline', route: 'roles.index' },
  { type: 'subheader', title: 'FINANCE' },
  { title: 'Transaksi', icon: 'mdi-credit-card-outline', route: 'transactions.index' },
  { title: 'Laporan Penjualan', icon: 'mdi-chart-bar', route: 'reports.index' },
];

const logout = () => {
  router.post(route('logout'));
};
</script>

<template>
  <v-app :style="{ backgroundColor: themeColors.background }">
    <Head :title="title" />

    <v-navigation-drawer v-model="drawer" elevation="0" border="0" class="admin-sidebar">
      <div class="pa-6 d-flex align-center">
        <v-avatar color="primary" size="32" class="me-3">
          <v-icon icon="mdi-earth" color="white" size="small" />
        </v-avatar>
        <span class="text-h6 font-weight-black" style="color: #1A2E2E;">Exploral <span class="text-primary">Admin</span></span>
      </div>

      <v-divider class="mb-4 mx-4" />

      <v-list density="compact" nav color="primary">
        <template v-for="(item, i) in menuItems" :key="i">
          <div v-if="item.type === 'subheader'" class="text-caption font-weight-bold text-grey-darken-1 pa-4 pb-2">
            {{ item.title }}
          </div>
          
          <v-list-item
            v-else
            :prepend-icon="item.icon"
            :title="item.title"
            :active="route().current(item.route)"
            rounded="lg"
            class="mb-1 py-3"
            @click="router.get(route(item.route))"
          />
        </template>
      </v-list>

      <template v-slot:append>
        <div class="pa-4">
          <v-card color="grey-lighten-4" flat rounded="lg" class="pa-3 d-flex align-center">
            <v-avatar size="32" color="primary" class="me-3">
              <span class="text-white text-caption">AD</span>
            </v-avatar>
            <div class="overflow-hidden">
              <div class="text-caption font-weight-bold text-truncate">Mas Aldi</div>
              <div class="text-super-small text-grey text-truncate">Super Admin</div>
            </div>
            <v-spacer />
            <v-btn icon="mdi-logout" size="small" variant="text" color="error" @click="logout" />
          </v-card>
        </div>
      </template>
    </v-navigation-drawer>

    <v-app-bar flat border="b" color="white" class="px-4">
      <v-btn icon="mdi-menu" variant="text" color="grey-darken-2" @click="drawer = !drawer" />
      
      <v-spacer />
      
      <v-btn icon class="me-2">
        <v-badge color="error" content="3" dot>
          <v-icon icon="mdi-bell-outline" color="grey-darken-2" />
        </v-badge>
      </v-btn>

      <v-menu rounded="lg">
        <template v-slot:activator="{ props }">
          <v-btn v-bind="props" variant="text" class="text-capitalize font-weight-bold">
            Pengaturan
            <v-icon end icon="mdi-chevron-down" />
          </v-btn>
        </template>
        <v-list elevation="10" width="200" class="mt-2">
          <v-list-item prepend-icon="mdi-account-circle-outline" title="Profil Saya" />
          <v-list-item prepend-icon="mdi-cog-outline" title="Konfigurasi Web" />
          <v-divider class="my-2" />
          <v-list-item prepend-icon="mdi-logout" title="Keluar" color="error" @click="logout" />
        </v-list>
      </v-menu>
    </v-app-bar>

    <v-main>
      <v-container fluid class="pa-md-8">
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

.admin-sidebar {
  background-color: white !important;
}

.text-super-small {
  font-size: 10px;
}

:deep(.v-list-item--active) {
  background-color: rgba(13, 124, 125, 0.1) !important;
  color: #0D7C7D !important;
}

:deep(.v-list-item__prepend .v-icon) {
  opacity: 0.8;
}
</style>