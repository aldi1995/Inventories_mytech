<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { VRow, VCol, VCard, VIcon, VTable, VChip, VBtn } from 'vuetify/components';

const stats = [
  { title: 'Total Aset Stok', value: 'Rp 1.28M', icon: 'mdi-wallet-outline', color: '#0D7C7D' },
  { title: 'Item Hampir Habis', value: '12 SKU', icon: 'mdi-alert-circle-outline', color: '#E67E51' },
  { title: 'Mutasi Berjalan', value: '5 Request', icon: 'mdi-transit-transfer', color: '#334155' },
  { title: 'Total Cabang', value: '8 Lokasi', icon: 'mdi-storefront-outline', color: '#0D7C7D' },
];
</script>

<template>
  <AppLayout title="Dashboard Operasional">
    <v-row>
      <v-col v-for="(stat, i) in stats" :key="i" cols="12" sm="6" md="3">
        <v-card rounded="xl" elevation="0" border class="pa-5">
          <div class="d-flex align-center mb-2">
            <v-avatar :color="stat.color" size="36" variant="tonal" rounded="lg" class="me-3">
              <v-icon :icon="stat.icon" :color="stat.color" size="20" />
            </v-avatar>
            <span class="text-caption font-weight-black text-grey-darken-1 text-uppercase">{{ stat.title }}</span>
          </div>
          <div class="text-h5 font-weight-black text-slate-900">{{ stat.value }}</div>
        </v-card>
      </v-col>
    </v-row>

    <v-row class="mt-6">
      <v-col cols="12" md="8">
        <v-card rounded="xl" elevation="0" border>
          <div class="pa-6 border-b d-flex align-center">
            <v-icon icon="mdi-history" class="me-3" color="primary" />
            <span class="text-h6 font-weight-black">Log Mutasi Stok Antar Cabang</span>
            <v-spacer />
            <v-btn variant="text" color="primary" class="text-capitalize font-weight-bold">Lihat Semua</v-btn>
          </div>
          <v-table class="px-4 pb-4">
            <thead>
              <tr class="text-uppercase text-caption font-weight-black">
                <th>Waktu</th>
                <th>Barang</th>
                <th>Asal</th>
                <th>Tujuan</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="i in 5" :key="i">
                <td class="text-caption text-grey">10:45 AM</td>
                <td class="font-weight-bold">Macbook Pro M3</td>
                <td>Gudang Jakarta</td>
                <td>Store Malang</td>
                <td><v-chip size="x-small" color="warning" class="font-weight-black">IN TRANSIT</v-chip></td>
              </tr>
            </tbody>
          </v-table>
        </v-card>
      </v-col>

      <v-col cols="12" md="4">
        <v-card rounded="xl" elevation="0" border color="#FFFBEB">
          <div class="pa-6 border-b d-flex align-center">
            <v-icon icon="mdi-alert-octagon" class="me-3" color="error" />
            <span class="text-h6 font-weight-black text-error">Critical Stock</span>
          </div>
          <div class="pa-4">
            <v-card v-for="i in 3" :key="i" variant="flat" border class="mb-3 pa-3" rounded="lg">
              <div class="d-flex justify-space-between align-center">
                <div>
                  <div class="text-caption font-weight-black">SKU-00{{ i }}</div>
                  <div class="text-body-2 font-weight-bold">Paper Bag Large</div>
                </div>
                <div class="text-right">
                  <div class="text-caption text-error font-weight-black">Sisa: 2 Pcs</div>
                </div>
              </div>
            </v-card>
          </div>
        </v-card>
      </v-col>
    </v-row>
  </AppLayout>
</template>