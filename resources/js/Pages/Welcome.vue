<script setup>
import { Head, Link } from '@inertiajs/vue3';
import {
  VApp, VAppBar, VContainer, VRow, VCol, VCard, VBtn, VSpacer, VMain, VImg, VIcon, VChip, VDivider, VAvatar
} from 'vuetify/components';

defineProps({
  canLogin: Boolean,
});

const themeColors = {
  primary: '#0D7C7D',   // Enterprise Emerald
  dark: '#0F172A',      // Slate Dark
  background: '#F1F5F9',// Light Grayish Blue (Industrial feel)
};
</script>

<template>
  <Head title="Internal Portal - Exploral Inventory System" />
  
  <v-app :style="{ backgroundColor: themeColors.background }">
    <v-app-bar flat class="px-md-12 border-b" color="white" height="70">
      <div class="d-flex align-center">
        <v-avatar color="primary" size="36" class="me-3" rounded="lg">
          <v-icon icon="mdi-shield-key-outline" color="white" size="20" />
        </v-avatar>
        <div class="d-flex flex-column">
          <span class="text-subtitle-1 font-weight-black text-dark" style="letter-spacing: 1px; line-height: 1;">
            EXPLORAL <span :style="{ color: themeColors.primary }">CORP</span>
          </span>
          <span class="text-super-small font-weight-bold text-grey-darken-1 uppercase">Centralized Inventory System</span>
        </div>
      </div>

      <v-spacer />

      <div class="d-none d-md-flex align-center">
        <v-btn variant="text" class="text-capitalize font-weight-bold" color="grey-darken-2">IT Support</v-btn>
        <v-btn variant="text" class="text-capitalize font-weight-bold" color="grey-darken-2">System Status</v-btn>
        <v-divider vertical inset class="mx-4 my-4" />
        
        <v-btn 
          v-if="canLogin"
          :color="themeColors.primary"
          variant="flat"
          rounded="lg"
          class="text-capitalize font-weight-black px-8 elevation-0"
          @click="$inertia.visit('/login')"
        >
          Masuk ke Dashboard
          <v-icon end icon="mdi-login-variant" />
        </v-btn>
      </div>
    </v-app-bar>

    <v-main>
      <v-container class="py-16">
        <v-row align="center" justify="center" class="mt-10">
          <v-col cols="12" md="8" class="text-center">
            <v-chip variant="outlined" color="primary" class="mb-6 font-weight-black px-6">
              SISTEM MANAJEMEN STOK MULTI-CABANG (VERSI 1.0)
            </v-chip>
            
            <h1 class="text-h2 font-weight-black mb-6 text-dark" style="line-height: 1.1;">
              Portal Operasional <br>
              <span :style="{ color: themeColors.primary }">Logistik & Inventaris</span>
            </h1>
            
            <p class="text-h6 text-grey-darken-1 mb-10 mx-auto" style="max-width: 700px; opacity: 0.8;">
              Gunakan portal ini untuk mengelola stok, mutasi barang antar gudang, dan pemantauan aset secara real-time di seluruh cabang perusahaan.
            </p>

            <v-row class="mt-10">
              <v-col cols="12" md="4">
                <v-card variant="flat" border class="pa-6 text-left hover-card" rounded="xl">
                  <v-icon icon="mdi-shield-lock-outline" color="primary" size="32" class="mb-4" />
                  <div class="text-h6 font-weight-black mb-1">Akses Terpusat</div>
                  <div class="text-caption text-grey-darken-1">Login tunggal untuk akses seluruh gudang dan cabang yang diizinkan.</div>
                </v-card>
              </v-col>
              <v-col cols="12" md="4">
                <v-card variant="flat" border class="pa-6 text-left hover-card" rounded="xl">
                  <v-icon icon="mdi-history" color="primary" size="32" class="mb-4" />
                  <div class="text-h6 font-weight-black mb-1">Audit Terintegrasi</div>
                  <div class="text-caption text-grey-darken-1">Setiap perpindahan stok dicatat dalam sistem audit log perusahaan.</div>
                </v-card>
              </v-col>
              <v-col cols="12" md="4">
                <v-card variant="flat" border class="pa-6 text-left hover-card" rounded="xl">
                  <v-icon icon="mdi-server-network" color="primary" size="32" class="mb-4" />
                  <div class="text-h6 font-weight-black mb-1">Real-time Data</div>
                  <div class="text-caption text-grey-darken-1">Sinkronisasi data otomatis antar cabang tanpa jeda waktu.</div>
                </v-card>
              </v-col>
            </v-row>

            <div class="mt-12">
              <v-btn 
                :color="themeColors.primary" 
                size="x-large" 
                rounded="xl" 
                class="px-12 font-weight-black elevation-8"
                @click="$inertia.visit('/login')"
              >
                MULAI SESI KERJA
              </v-btn>
            </div>
          </v-col>
        </v-row>
      </v-container>

      <v-footer color="transparent" class="mt-16 py-10">
        <v-container>
          <v-divider class="mb-6" />
          <v-row class="text-caption text-grey-darken-1 font-weight-bold uppercase" style="letter-spacing: 1px;">
            <v-col cols="12" md="6">
              © 2026 PT. EXPLORAL INDONESIA Tbk. All Rights Reserved.
            </v-col>
            <v-col cols="12" md="6" class="text-md-right">
              Privileged & Confidential Information
            </v-col>
          </v-row>
        </v-container>
      </v-footer>
    </v-main>
  </v-app>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

:deep(.v-application) {
  font-family: 'Plus Jakarta Sans', sans-serif !important;
}

.text-super-small {
  font-size: 10px;
  letter-spacing: 1px;
}

.hover-card {
  transition: all 0.3s ease;
  background-color: white !important;
}

.hover-card:hover {
  border-color: #0D7C7D !important;
  transform: translateY(-5px);
  box-shadow: 0 10px 30px rgba(0,0,0,0.05) !important;
}

.text-dark {
  color: #0F172A !important;
}
</style>