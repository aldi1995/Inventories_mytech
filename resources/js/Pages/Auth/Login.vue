<script setup>
import { useForm, Head } from '@inertiajs/vue3';
import { VApp, VContainer, VRow, VCol, VCard, VTextField, VBtn, VIcon, VAvatar, VAlert } from 'vuetify/components';

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
  <v-app :style="{ backgroundColor: '#F1F5F9' }">
    <Head title="Otorisasi Akses - Exploral Corp" />
    
    <v-container class="fill-height" fluid>
      <v-row align="center" justify="center">
        <v-col cols="12" sm="8" md="4">
          <v-card rounded="xl" elevation="24" class="pa-8 border">
            <div class="text-center mb-8">
              <v-avatar color="#0D7C7D" size="64" class="mb-4 elevation-4">
                <v-icon icon="mdi-shield-lock-outline" color="white" size="32" />
              </v-avatar>
              <h2 class="text-h5 font-weight-black text-slate-900">AUTHENTICATION</h2>
              <p class="text-caption font-weight-bold text-grey-darken-1 text-uppercase">Centralized Inventory Portal</p>
            </div>

            <v-alert v-if="form.errors.email" type="error" variant="tonal" density="compact" class="mb-6 rounded-lg text-caption">
              {{ form.errors.email }}
            </v-alert>

            <form @submit.prevent="submit">
              <div class="mb-4">
                <label class="text-caption font-weight-black text-uppercase text-grey-darken-2">Email Korporat</label>
                <v-text-field
                  v-model="form.email"
                  placeholder="name@exploral.corp"
                  variant="outlined"
                  density="comfortable"
                  prepend-inner-icon="mdi-email-outline"
                  color="primary"
                  hide-details
                  class="mt-1"
                />
              </div>

              <div class="mb-6">
                <div class="d-flex justify-space-between align-center">
                  <label class="text-caption font-weight-black text-uppercase text-grey-darken-2">Kata Sandi</label>
                </div>
                <v-text-field
                  v-model="form.password"
                  type="password"
                  placeholder="••••••••"
                  variant="outlined"
                  density="comfortable"
                  prepend-inner-icon="mdi-lock-outline"
                  color="primary"
                  hide-details
                  class="mt-1"
                />
              </div>

              <v-btn
                type="submit"
                color="#0D7C7D"
                block
                size="x-large"
                rounded="lg"
                class="text-capitalize font-weight-black elevation-0"
                :loading="form.processing"
                theme="dark"
              >
                Masuk ke Sistem
              </v-btn>
            </form>

            <div class="mt-8 text-center">
              <p class="text-super-small text-grey font-weight-bold uppercase" style="letter-spacing: 1px;">
                Internal Property of PT. Exploral Indonesia <br>
                Akses tidak sah akan diproses secara hukum.
              </p>
            </div>
          </v-card>
        </v-col>
      </v-row>
    </v-container>
  </v-app>
</template>

<style scoped>
.text-super-small { font-size: 10px; line-height: 1.5; }
</style>