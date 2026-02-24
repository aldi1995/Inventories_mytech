<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3';
import { 
  VApp, VContainer, VCard, VCardText, VTextField, VBtn, VIcon, VAvatar, VAlert 
} from 'vuetify/components';

defineProps({
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
});

const submit = () => {
    form.post(route('password.email'));
};
</script>

<template>
  <v-app :style="{ backgroundColor: '#F9F7F2' }">
    <Head title="Lupa Kata Sandi" />

    <v-container class="d-flex justify-center align-center" style="min-height: 100vh;">
      <div style="width: 100%; max-width: 420px;">
        
        <div class="text-center mb-8">
          <v-avatar color="#0D7C7D" size="64" class="mb-4 elevation-4">
            <v-icon icon="mdi-lock-reset" color="white" size="32" />
          </v-avatar>
          <h1 class="text-h4 font-weight-black text-dark mb-1">Atur Ulang Sandi</h1>
          <p class="text-grey-darken-1 px-4">
            Masukkan email terdaftar dan kami akan mengirimkan tautan reset kata sandi.
          </p>
        </div>

        <v-card rounded="xl" elevation="12" class="pa-6 border-0 shadow-xl">
          <v-card-text>
            <v-alert
              v-if="status"
              type="success"
              variant="tonal"
              density="compact"
              class="mb-6 rounded-lg font-weight-medium"
              icon="mdi-check-circle"
            >
              {{ status }}
            </v-alert>

            <form @submit.prevent="submit">
              <div class="mb-1 font-weight-bold text-caption text-uppercase text-grey-darken-2">Alamat Email</div>
              <v-text-field
                v-model="form.email"
                placeholder="nama@email.com"
                type="email"
                variant="outlined"
                color="#0D7C7D"
                prepend-inner-icon="mdi-email-outline"
                :error-messages="form.errors.email"
                required
                autofocus
                autocomplete="username"
                rounded="lg"
              />

              <v-btn
                block
                :loading="form.processing"
                :disabled="form.processing"
                color="#0D7C7D"
                size="x-large"
                type="submit"
                rounded="lg"
                class="mt-4 text-capitalize font-weight-bold elevation-4"
                theme="dark"
              >
                Kirim Tautan Reset
              </v-btn>

              <v-btn
                block
                variant="text"
                class="mt-4 text-capitalize font-weight-bold"
                color="grey-darken-1"
                @click="$inertia.visit('/login')"
                prepend-icon="mdi-arrow-left"
              >
                Kembali ke Login
              </v-btn>
            </form>
          </v-card-text>
        </v-card>

        <div class="text-center mt-8">
          <p class="text-caption text-grey">
            Butuh bantuan lebih lanjut? 
            <span class="text-primary font-weight-bold cursor-pointer">Hubungi Support</span>
          </p>
        </div>
      </div>
    </v-container>
  </v-app>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

:deep(.v-application) {
  font-family: 'Plus Jakarta Sans', sans-serif !important;
}

.shadow-xl {
  box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04) !important;
}

:deep(.v-field--variant-outlined) {
  background: #ffffff;
}

.cursor-pointer {
  cursor: pointer;
}
</style>