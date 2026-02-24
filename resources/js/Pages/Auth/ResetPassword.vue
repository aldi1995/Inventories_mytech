<script setup>
import { ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import { 
  VApp, VContainer, VCard, VCardText, VTextField, VBtn, VIcon, VAvatar 
} from 'vuetify/components';

const props = defineProps({
    email: {
        type: String,
        required: true,
    },
    token: {
        type: String,
        required: true,
    },
});

const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
});

const showPassword = ref(false);
const showPasswordConfirm = ref(false);

const submit = () => {
    form.post(route('password.store'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
  <v-app :style="{ backgroundColor: '#F9F7F2' }">
    <Head title="Reset Kata Sandi" />

    <v-container class="d-flex justify-center align-center py-10" style="min-height: 100vh;">
      <div style="width: 100%; max-width: 450px;">
        
        <div class="text-center mb-8">
          <v-avatar color="#0D7C7D" size="64" class="mb-4 elevation-4">
            <v-icon icon="mdi-key-reset" color="white" size="32" />
          </v-avatar>
          <h1 class="text-h4 font-weight-black text-dark mb-1">Buat Sandi Baru</h1>
          <p class="text-grey-darken-1 px-4">
            Langkah terakhir untuk mengamankan kembali akun <span style="color: #0D7C7D;">Exploral</span> Anda.
          </p>
        </div>

        <v-card rounded="xl" elevation="12" class="pa-6 border-0 shadow-xl">
          <v-card-text>
            <form @submit.prevent="submit">
              
              <div class="mb-1 font-weight-bold text-caption text-uppercase text-grey-darken-2">Email Anda</div>
              <v-text-field
                v-model="form.email"
                type="email"
                variant="outlined"
                color="#0D7C7D"
                prepend-inner-icon="mdi-email-outline"
                :error-messages="form.errors.email"
                readonly
                disabled
                rounded="lg"
                class="mb-2"
              />

              <div class="mb-1 font-weight-bold text-caption text-uppercase text-grey-darken-2">Kata Sandi Baru</div>
              <v-text-field
                v-model="form.password"
                :type="showPassword ? 'text' : 'password'"
                placeholder="Buat sandi yang kuat"
                variant="outlined"
                color="#0D7C7D"
                prepend-inner-icon="mdi-lock-outline"
                :append-inner-icon="showPassword ? 'mdi-eye-off-outline' : 'mdi-eye-outline'"
                @click:append-inner="showPassword = !showPassword"
                :error-messages="form.errors.password"
                required
                autofocus
                rounded="lg"
                class="mb-2"
              />

              <div class="mb-1 font-weight-bold text-caption text-uppercase text-grey-darken-2">Konfirmasi Sandi</div>
              <v-text-field
                v-model="form.password_confirmation"
                :type="showPasswordConfirm ? 'text' : 'password'"
                placeholder="Ulangi kata sandi baru"
                variant="outlined"
                color="#0D7C7D"
                prepend-inner-icon="mdi-lock-check-outline"
                :append-inner-icon="showPasswordConfirm ? 'mdi-eye-off-outline' : 'mdi-eye-outline'"
                @click:append-inner="showPasswordConfirm = !showPasswordConfirm"
                :error-messages="form.errors.password_confirmation"
                required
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
                class="mt-6 text-capitalize font-weight-bold elevation-4"
                theme="dark"
              >
                Simpan & Atur Ulang
              </v-btn>
            </form>
          </v-card-text>
        </v-card>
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
</style>