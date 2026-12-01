<template>
  <Head title="Admin Portal Login — Dukcapil Dompu" />

  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-950 via-blue-950 to-zinc-950 p-4 sm:p-6 relative overflow-hidden font-sans">
    <!-- Decorative Glowing Radial Blobs -->
    <div class="absolute -top-32 -left-32 w-96 h-96 bg-blue-600/20 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-indigo-600/20 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-primary-500/10 rounded-full blur-[140px] pointer-events-none"></div>

    <div class="w-full max-w-md z-10">
      <!-- Outer Premium Glass Card Container -->
      <div class="bg-zinc-900/90 backdrop-blur-2xl border border-zinc-800/90 rounded-3xl shadow-2xl shadow-black/80 overflow-hidden transition-all duration-300">
        <div class="p-8 sm:p-10">
          
          <!-- Brand Logo Header (Official Dual Logo: Pemkab Dompu & Disdukcapil) -->
          <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center gap-3.5 px-6 py-3.5 bg-white rounded-2xl shadow-xl shadow-black/30 border border-zinc-200/60 mb-3 transition-transform hover:scale-[1.02]">
              <!-- Logo 1: Logo Pemkab Dompu -->
              <img src="/img/logo-dompu.png" @error="$event.target.src = '/images/logo-dompu.png'" alt="Logo Kabupaten Dompu" class="h-10 sm:h-11 w-auto object-contain drop-shadow-sm" />
              <!-- Vertical Divider Line -->
              <div class="h-8 w-px bg-zinc-300"></div>
              <!-- Logo 2: Logo Disdukcapil Dompu -->
              <img src="/img/logo-dukcapil.png" @error="$event.target.src = '/images/logo-dukcapil.png'" alt="Logo Disdukcapil Dompu" class="h-10 sm:h-11 w-auto object-contain drop-shadow-sm" />
            </div>
            <p class="text-xs font-semibold text-zinc-400">Portal Admin Website Disdukcapil Kab. Dompu</p>
          </div>

          <!-- Login Form -->
          <form @submit.prevent="submit" class="space-y-5">
            <!-- Session Idle Timeout Alert Banner -->
            <div
              v-if="isTimeout || $page.props.flash?.warning"
              class="p-4 bg-amber-500/10 border border-amber-500/30 rounded-2xl text-xs font-semibold text-amber-300 flex items-start gap-2.5 shadow-sm"
            >
              <Clock class="w-4 h-4 text-amber-400 shrink-0 mt-0.5" />
              <span>{{ $page.props.flash?.warning || 'Sesi Anda telah berakhir otomatis karena tidak ada aktivitas selama 15 menit. Silakan login kembali demi keamanan.' }}</span>
            </div>

            <!-- Rate Limit / Global Error Banner -->
            <div
              v-if="form.errors.username && (form.errors.username.includes('Terlalu banyak') || form.errors.username.includes('dikunci'))"
              class="p-3.5 bg-rose-950/80 border border-rose-500/40 rounded-2xl text-xs font-semibold text-rose-300 shadow-sm"
            >
              ⚠️ {{ form.errors.username }}
            </div>

            <!-- Honeypot (hidden field for bots) -->
            <div class="hidden" aria-hidden="true">
              <input type="text" v-model="form.honeypot" tabindex="-1" autocomplete="off" name="website" />
            </div>

            <!-- Username Field -->
            <div>
              <label for="login-username" class="block text-[11px] font-extrabold uppercase tracking-wider text-zinc-300 mb-1.5">
                Username
              </label>
              <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-zinc-400 pointer-events-none">
                  <!-- User icon -->
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                  </svg>
                </span>
                <input
                  id="login-username"
                  type="text"
                  v-model="form.username"
                  required
                  autocomplete="username"
                  placeholder="Masukkan username Anda"
                  spellcheck="false"
                  class="w-full pl-11 pr-4 py-3 bg-zinc-950/90 border border-zinc-700/80 rounded-2xl text-white placeholder-zinc-500 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-inner lowercase"
                  @input="form.username = form.username.toLowerCase().replace(/[^a-z0-9_]/g, '')"
                />
              </div>
              <span
                v-if="form.errors.username && !form.errors.username.includes('Terlalu banyak') && !form.errors.username.includes('dikunci')"
                class="text-xs font-semibold text-rose-400 mt-1.5 block"
              >
                {{ form.errors.username }}
              </span>
              <p class="text-[10px] text-zinc-600 mt-1">Huruf kecil, angka, dan underscore (_). Min. 4 karakter.</p>
            </div>

            <!-- Password Field -->
            <div>
              <label for="login-password" class="block text-[11px] font-extrabold uppercase tracking-wider text-zinc-300 mb-1.5">Kata Sandi</label>
              <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-zinc-400 pointer-events-none">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                  </svg>
                </span>
                <input
                  id="login-password"
                  :type="showPassword ? 'text' : 'password'"
                  v-model="form.password"
                  required
                  autocomplete="current-password"
                  placeholder="••••••••"
                  class="w-full pl-11 pr-11 py-3 bg-zinc-950/90 border border-zinc-700/80 rounded-2xl text-white placeholder-zinc-500 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-inner"
                />
                <button
                  type="button"
                  @click="showPassword = !showPassword"
                  class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-zinc-400 hover:text-white transition focus:outline-none"
                  :title="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                >
                  <Eye v-if="!showPassword" class="w-5 h-5" />
                  <EyeOff v-else class="w-5 h-5" />
                </button>
              </div>
              <span v-if="form.errors.password" class="text-xs font-semibold text-rose-400 mt-1.5 block">
                {{ form.errors.password }}
              </span>
            </div>

            <!-- Security Captcha Verification Field -->
            <div>
              <label class="block text-[11px] font-extrabold uppercase tracking-wider text-zinc-300 mb-1.5">Verifikasi Keamanan</label>
              <div class="grid grid-cols-2 gap-3 items-center">
                <!-- Crisp High-Contrast White CAPTCHA Frame -->
                <div class="bg-white border border-zinc-300 rounded-2xl p-1 flex items-center justify-between gap-1 shadow-inner group">
                  <img :src="currentCaptcha" class="h-11 flex-1 object-contain rounded-xl bg-white select-none min-w-0" alt="Kode CAPTCHA Verifikasi" />
                  <button
                    type="button"
                    @click="refreshCaptcha"
                    class="p-2.5 bg-zinc-900 hover:bg-zinc-800 text-white rounded-xl shadow-md transition-transform hover:scale-105 active:scale-95 shrink-0 flex items-center justify-center"
                    title="Perbarui Kode CAPTCHA"
                  >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 7.89M9 11l3-3 3 3" />
                    </svg>
                  </button>
                </div>

                <!-- Input CAPTCHA Code -->
                <input
                  type="text"
                  v-model="form.captcha"
                  required
                  placeholder="Kode CAPTCHA"
                  autocomplete="off"
                  class="w-full px-4 py-3 bg-zinc-950/90 border border-zinc-700/80 rounded-2xl text-white placeholder-zinc-500 uppercase tracking-widest text-center font-mono font-bold text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-inner"
                />
              </div>
              <span v-if="form.errors.captcha" class="text-xs font-semibold text-rose-400 mt-1.5 block">
                {{ form.errors.captcha }}
              </span>
            </div>

            <!-- Remember Me Option -->
            <div class="flex items-center justify-between text-xs pt-1">
              <label class="flex items-center gap-2 cursor-pointer text-zinc-400 hover:text-white transition select-none font-medium">
                <input type="checkbox" v-model="form.remember" class="accent-blue-500 rounded border-zinc-700 w-4 h-4 cursor-pointer" />
                <span v-if="trustedDeviceMinutes > 0">Ingat saya (bebas OTP selama {{ trustedDeviceLabel }})</span>
                <span v-else>Ingat sesi masuk saya</span>
              </label>
            </div>

            <!-- Submit Login Button -->
            <button
              type="submit"
              :disabled="form.processing"
              class="w-full py-3.5 bg-gradient-to-r from-blue-600 via-primary-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-black text-sm rounded-2xl shadow-xl shadow-blue-600/30 active:scale-[0.98] transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-400 disabled:opacity-50 disabled:scale-100 cursor-pointer"
            >
              <span v-if="form.processing" class="flex items-center justify-center gap-2">
                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Memproses Log Masuk...
              </span>
              <span v-else>Masuk ke Portal Administrator</span>
            </button>

            <!-- Anti-Phishing Domain Verification Notice -->
            <div class="mt-3 px-3 py-2 rounded-xl bg-emerald-950/40 border border-emerald-800/40 text-[10.5px] text-emerald-300/90 text-center leading-relaxed">
              🔒 Pastikan alamat browser Anda adalah <strong class="text-emerald-200 font-mono">https://dukcapil.dompukab.go.id</strong> sebelum masuk. Waspadai tautan phishing.
            </div>
          </form>
        </div>
      </div>
      
      <!-- Footer Copyright -->
      <div class="text-center mt-6 text-xs font-semibold text-zinc-500 tracking-wide">
        Dinas Kependudukan &amp; Pencatatan Sipil Kabupaten Dompu © 2026
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useForm, Head } from '@inertiajs/vue3';
import axios from 'axios';
import { Eye, EyeOff, Clock } from '@lucide/vue';

const props = defineProps({
  captchaImage: String,
  trustedDeviceMinutes: {
    type: Number,
    default: 360,
  },
  trustedDeviceLabel: {
    type: String,
    default: '6 jam',
  },
});

const isTimeout = ref(false);

onMounted(() => {
  // Clear any stale inactivity timestamp from previous sessions/devices
  try {
    localStorage.removeItem('admin_last_activity_time');
  } catch (e) {}

  if (typeof window !== 'undefined') {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('timeout') === '1') {
      isTimeout.value = true;
    }
  }
});

const currentCaptcha = ref(props.captchaImage);
const showPassword = ref(false);

const form = useForm({
  username: '',
  password: '',
  captcha:  '',
  honeypot: '',
  remember: true,
});

const refreshCaptcha = async () => {
  try {
    const res = await axios.get(route('captcha.image'));
    if (res.data && res.data.image) {
      currentCaptcha.value = res.data.image;
      form.captcha = '';
    }
  } catch (err) {
    console.error('Failed to refresh CAPTCHA', err);
  }
};

const submit = () => {
  try {
    localStorage.removeItem('admin_last_activity_time');
  } catch (e) {}

  form.post('/admin/login', {
    onFinish: () => {
      form.password = '';
      form.captcha  = '';
      refreshCaptcha();
    },
  });
};
</script>
