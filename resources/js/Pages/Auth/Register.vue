<template>
  <v-app :style="{ backgroundColor: '#F9F7F2' }">
    <Head title="Daftar Akun Baru" />
    
    <v-container class="d-flex justify-center align-center py-10" style="min-height: 100vh;">
      <div style="width: 100%; max-width: 450px;">
        
        <div class="text-center mb-6">
          <v-avatar color="#0D7C7D" size="64" class="mb-4 elevation-4">
            <v-icon icon="mdi-account-plus-outline" color="white" size="32" />
          </v-avatar>
          <h1 class="text-h4 font-weight-black text-dark mb-1">Mulai Belajar</h1>
          <p class="text-grey-darken-1 font-weight-medium">
            Gabung bersama 500rb+ siswa di <span style="color: #0D7C7D;">Exploral</span>
          </p>
        </div>

        <v-card rounded="xl" elevation="12" class="pa-6 border-0 shadow-xl">
          <v-card-text>
            <form @submit.prevent="submit">
              <div class="mb-1 font-weight-bold text-caption text-uppercase text-grey-darken-2">Nama Lengkap</div>
              <v-text-field
                v-model="form.name"
                placeholder="Masukkan nama lengkap"
                variant="outlined"
                color="#0D7C7D"
                prepend-inner-icon="mdi-account-outline"
                :error-messages="form.errors.name"
                required
                autofocus
                rounded="lg"
                class="mb-2"
              />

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
                rounded="lg"
                class="mb-2"
              />

              <div class="mb-1 font-weight-bold text-caption text-uppercase text-grey-darken-2">Kata Sandi</div>
              <v-text-field
                v-model="form.password"
                :type="showPassword ? 'text' : 'password'"
                placeholder="Buat kata sandi kuat"
                variant="outlined"
                color="#0D7C7D"
                prepend-inner-icon="mdi-lock-outline"
                :append-inner-icon="showPassword ? 'mdi-eye-off-outline' : 'mdi-eye-outline'"
                @click:append-inner="showPassword = !showPassword"
                :error-messages="form.errors.password"
                required
                rounded="lg"
                class="mb-2"
              />

              <div class="mb-1 font-weight-bold text-caption text-uppercase text-grey-darken-2">Konfirmasi Sandi</div>
              <v-text-field
                v-model="form.password_confirmation"
                :type="showPasswordConfirmation ? 'text' : 'password'"
                placeholder="Ulangi kata sandi"
                variant="outlined"
                color="#0D7C7D"
                prepend-inner-icon="mdi-lock-check-outline"
                :append-inner-icon="showPasswordConfirmation ? 'mdi-eye-off-outline' : 'mdi-eye-outline'"
                @click:append-inner="showPasswordConfirmation = !showPasswordConfirmation"
                :error-messages="form.errors.password_confirmation"
                required
                rounded="lg"
              />

              <p class="text-caption text-grey-darken-1 mb-4">
                Dengan mendaftar, Anda menyetujui <span class="text-primary font-weight-bold">Syarat & Ketentuan</span> yang berlaku.
              </p>

              <v-btn
                block
                :loading="form.processing"
                :disabled="form.processing"
                color="#E67E51" 
                size="x-large"
                type="submit"
                rounded="lg"
                class="text-capitalize font-weight-bold elevation-4"
                theme="dark"
              >
                Daftar Sekarang
              </v-btn>
            </form>
          </v-card-text>
        </v-card>

        <div class="text-center mt-8">
          <p class="text-grey-darken-1">
            Sudah punya akun? 
            <Link :href="route('login')" class="text-decoration-none font-weight-black" style="color: #0D7C7D;">
              Masuk di sini
            </Link>
          </p>
        </div>
      </div>
    </v-container>
  </v-app>
</template>

<script setup>
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { 
  VApp, VContainer, VCard, VCardText, VTextField, VBtn, VIcon, VAvatar 
} from 'vuetify/components';

const form = useForm({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
});

const showPassword = ref(false);
const showPasswordConfirmation = ref(false);

const submit = () => {
  form.post(route('register'), {
    onFinish: () => form.reset('password', 'password_confirmation'),
  });
};
</script>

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