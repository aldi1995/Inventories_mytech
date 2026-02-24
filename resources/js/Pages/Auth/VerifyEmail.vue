<script setup>
import { computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { 
  VApp, VContainer, VCard, VCardText, VBtn, VIcon, VAvatar, VAlert 
} from 'vuetify/components';

const props = defineProps({
    status: {
        type: String,
    },
});

const form = useForm({});

const submit = () => {
    form.post(route('verification.send'));
};

const verificationLinkSent = computed(
    () => props.status === 'verification-link-sent',
);
</script>

<template>
  <v-app :style="{ backgroundColor: '#F9F7F2' }">
    <Head title="Verifikasi Email" />

    <v-container class="d-flex justify-center align-center" style="min-height: 100vh;">
      <div style="width: 100%; max-width: 450px;">
        
        <div class="text-center mb-8">
          <v-avatar color="#0D7C7D" size="72" class="mb-4 elevation-4">
            <v-icon icon="mdi-email-check-outline" color="white" size="36" />
          </v-avatar>
          <h1 class="text-h4 font-weight-black text-dark mb-2">Cek Email Anda</h1>
          <p class="text-grey-darken-1 px-4 leading-normal">
            Terima kasih telah mendaftar! Sebelum memulai, silakan verifikasi email Anda melalui tautan yang baru saja kami kirimkan.
          </p>
        </div>

        <v-card rounded="xl" elevation="12" class="pa-6 border-0 shadow-xl text-center">
          <v-card-text>
            <v-transition>
              <v-alert
                v-if="verificationLinkSent"
                type="success"
                variant="tonal"
                density="compact"
                class="mb-6 rounded-lg text-left font-weight-medium"
                icon="mdi-send-check"
              >
                Tautan verifikasi baru telah dikirim ke alamat email Anda.
              </v-alert>
            </v-transition>

            <p class="text-body-2 text-grey-darken-1 mb-6">
              Tidak menerima email? Kami bisa mengirimkan ulang tautannya untuk Anda.
            </p>

            <form @submit.prevent="submit">
              <v-btn
                block
                :loading="form.processing"
                :disabled="form.processing"
                color="#0D7C7D"
                size="x-large"
                type="submit"
                rounded="lg"
                class="text-capitalize font-weight-bold elevation-4 mb-4"
                theme="dark"
              >
                Kirim Ulang Email Verifikasi
              </v-btn>

              <div class="d-flex justify-center align-center">
                <v-btn
                  variant="text"
                  color="error"
                  class="text-capitalize font-weight-bold"
                  @click="$inertia.post(route('logout'))"
                  prepend-icon="mdi-logout"
                >
                  Keluar / Log Out
                </v-btn>
              </div>
            </form>
          </v-card-text>
        </v-card>

        <div class="text-center mt-10">
          <p class="text-caption text-grey">
            Butuh bantuan? <span class="text-primary font-weight-bold cursor-pointer">Pusat Bantuan Exploral</span>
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

.leading-normal {
  line-height: 1.5 !important;
}

.shadow-xl {
  box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04) !important;
}

.cursor-pointer {
  cursor: pointer;
}
</style>