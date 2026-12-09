<template>
  <Head title="Masuk Akun Pemohon - Disdukcapil Kabupaten Dompu" />

  <PublicLayout :hide-footer="true">
    <div class="relative py-4 sm:py-10 max-w-md mx-auto px-3 sm:px-4 space-y-4 w-full">
      <!-- Ambient background decorative glows -->
      <div class="absolute -top-12 -left-12 w-56 h-56 bg-blue-500/10 dark:bg-blue-600/15 rounded-full blur-3xl pointer-events-none"></div>
      <div class="absolute -bottom-10 -right-10 w-56 h-56 bg-emerald-500/10 dark:bg-emerald-600/10 rounded-full blur-3xl pointer-events-none"></div>

      <!-- 1. ALERT BANNER: MAINTENANCE MODE (Jika Layanan Ditutup Sementara) -->
      <div
        v-if="maintenance?.is_active"
        class="p-4 sm:p-5 rounded-2xl sm:rounded-3xl bg-amber-50 dark:bg-amber-950/40 border-2 border-amber-300 dark:border-amber-800 text-amber-950 dark:text-amber-200 shadow-md space-y-2.5 animate-fade-in relative z-10"
      >
        <div class="flex items-start gap-3">
          <div class="w-8 h-8 rounded-xl bg-amber-500 text-white flex items-center justify-center shrink-0 shadow-xs mt-0.5">
            <AlertCircle class="w-4 h-4 animate-bounce" />
          </div>
          <div class="space-y-1.5 min-w-0 flex-1">
            <div class="flex items-center gap-1.5 flex-wrap">
              <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-rose-600 text-white leading-none">
                Layanan Ditutup Sementara
              </span>
              <span class="text-xs sm:text-sm font-black text-amber-900 dark:text-amber-100">
                {{ maintenance.title || 'Layanan Pendaftaran Sedang Dinonaktifkan' }}
              </span>
            </div>
            <p class="text-xs leading-relaxed text-amber-800 dark:text-amber-300">
              {{ maintenance.message }}
            </p>
            <div v-if="maintenance.estimated_end" class="pt-1 flex items-center gap-1.5 text-xs text-amber-900 dark:text-amber-200 font-bold">
              <Clock class="w-4 h-4 text-amber-600 dark:text-amber-400 shrink-0" />
              <span>Estimasi Dibuka: <strong class="underline">{{ maintenance.estimated_end }}</strong></span>
            </div>
          </div>
        </div>
      </div>

      <!-- Login Card (Executive Glassmorphism & High-End Visual) -->
      <div class="relative bg-white/95 dark:bg-slate-900/95 backdrop-blur-xl rounded-3xl p-5 sm:p-7 border border-slate-200/90 dark:border-slate-800/90 shadow-2xl shadow-blue-950/5 dark:shadow-black/50 space-y-4 sm:space-y-5 w-full max-w-full overflow-hidden transition-all z-10">
        <!-- Top Multi-Tone Accent Bar -->
        <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-blue-600 via-indigo-500 to-emerald-400"></div>

        <!-- Optional Fullscreen Toggle & Identity Bar -->
        <div class="flex items-center justify-between text-xs pt-1">
          <div class="flex items-center gap-1.5">
            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-blue-50 dark:bg-blue-950/70 text-blue-700 dark:text-blue-300 border border-blue-200/80 dark:border-blue-800/80">
              <ShieldCheck class="w-3 h-3 text-blue-600 dark:text-blue-400" />
              Portal Pemohon
            </span>
          </div>
          <button
            v-if="!isStandalone"
            type="button"
            @click="handleFullscreenClick"
            class="inline-flex items-center gap-1 text-[10px] sm:text-[11px] font-semibold text-slate-500 hover:text-blue-600 dark:text-slate-400 dark:hover:text-blue-400 transition cursor-pointer"
            title="Tampilkan / Sembunyikan Bilah Browser"
          >
            <Maximize2 v-if="!isFullscreen" class="w-3 h-3" />
            <Minimize2 v-else class="w-3 h-3" />
            <span>{{ isFullscreen ? 'Keluar Layar Penuh' : 'Mode Layar Penuh' }}</span>
          </button>
        </div>

        <!-- Luxury 3D Hero Lock Badge & Title -->
        <div class="text-center space-y-2 pt-1">
          <div class="relative w-14 h-14 mx-auto flex items-center justify-center">
            <div class="absolute inset-0 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-600 opacity-25 blur-md transform rotate-6"></div>
            <div class="relative w-12 h-12 rounded-2xl bg-gradient-to-tr from-blue-600 via-blue-500 to-indigo-600 text-white flex items-center justify-center shadow-lg shadow-blue-500/25 border border-white/20">
              <Lock class="w-6 h-6 stroke-[2.2]" />
            </div>
          </div>
          <h1 class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white tracking-tight">
            Masuk Akun Pemohon
          </h1>
          <p class="text-xs text-slate-500 dark:text-slate-400 font-medium max-w-xs mx-auto leading-relaxed">
            Gunakan NIK dan password akun Anda untuk mengakses layanan online adminduk.
          </p>
        </div>

        <!-- Flash Notice: Registered & Waiting for Identity Verification -->
        <div
          v-if="$page.props.flash?.registered_pending_verification"
          class="p-3.5 sm:p-4 rounded-xl sm:rounded-2xl bg-amber-50/95 dark:bg-amber-950/40 border border-amber-300 dark:border-amber-700/70 shadow-sm animate-fade-in space-y-2.5"
        >
          <div class="flex items-center gap-1.5 flex-wrap">
            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-emerald-100 dark:bg-emerald-900/60 text-emerald-800 dark:text-emerald-200 text-[10px] font-bold border border-emerald-300 dark:border-emerald-700">
              <CheckCircle2 class="w-3 h-3 text-emerald-600 dark:text-emerald-400" />
              Pendaftaran Berhasil
            </span>
            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-amber-100 dark:bg-amber-900/60 text-amber-900 dark:text-amber-200 text-[10px] font-bold border border-amber-300 dark:border-amber-700">
              <Clock class="w-3 h-3 text-amber-600 dark:text-amber-400" />
              Menunggu Verifikasi Petugas
            </span>
          </div>

          <div class="flex items-start gap-2.5">
            <div class="w-8 h-8 rounded-lg bg-amber-200/80 dark:bg-amber-900/60 text-amber-800 dark:text-amber-200 flex items-center justify-center shrink-0 mt-0.5">
              <Clock class="w-4 h-4 text-amber-700 dark:text-amber-300" />
            </div>
            <div class="space-y-1.5 text-slate-800 dark:text-slate-200">
              <p class="text-[11.5px] sm:text-xs font-medium leading-relaxed">
                Data NIK & foto selfie biometrik pendaftaran Anda telah kami terima dan saat ini sedang dalam <strong>antrean verifikasi identitas</strong> oleh petugas Disdukcapil Kab. Dompu.
              </p>
              <div class="text-[10.5px] sm:text-[11px] leading-relaxed text-amber-900 dark:text-amber-200 bg-amber-100/70 dark:bg-amber-900/40 p-2.5 rounded-xl border border-amber-200/80 dark:border-amber-800/60 font-semibold">
                ⏳ <strong>Harap Menunggu:</strong> Demi keamanan data kependudukan, Anda baru dapat masuk (login) ke layanan setelah akun disetujui & diverifikasi oleh petugas.
              </div>
            </div>
          </div>
        </div>

        <!-- Flash Success Notification (Registration / Verification Success) -->
        <div
          v-else-if="$page.props.flash?.success"
          class="p-3 sm:p-4 rounded-xl sm:rounded-2xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 flex items-start gap-2.5 text-emerald-900 dark:text-emerald-100 shadow-sm animate-fade-in"
        >
          <CheckCircle2 class="w-4 h-4 text-emerald-600 dark:text-emerald-400 shrink-0 mt-0.5" />
          <div class="space-y-0.5">
            <h4 class="text-[11px] sm:text-xs font-bold text-emerald-800 dark:text-emerald-200 uppercase tracking-wider">
              Pendaftaran Berhasil!
            </h4>
            <p class="text-[11px] sm:text-xs leading-relaxed text-emerald-700 dark:text-emerald-300">
              {{ $page.props.flash.success }}
            </p>
          </div>
        </div>

        <!-- Flash Warning / Info Notification (Only shown for mobile visitors or when not in desktop restriction mode) -->
        <div
          v-else-if="!isDesktopVisitor && ($page.props.flash?.warning || $page.props.flash?.info)"
          class="p-3 sm:p-4 rounded-xl sm:rounded-2xl bg-amber-50 dark:bg-amber-950/50 border border-amber-200 dark:border-amber-800 flex items-start gap-2.5 text-amber-900 dark:text-amber-100 shadow-sm animate-fade-in"
        >
          <AlertCircle class="w-4 h-4 text-amber-600 dark:text-amber-400 shrink-0 mt-0.5" />
          <div class="space-y-0.5">
            <p class="text-[11px] sm:text-xs leading-relaxed text-amber-800 dark:text-amber-200">
              {{ $page.props.flash.warning || $page.props.flash.info }}
            </p>
          </div>
        </div>

        <!-- Flash Error Notification -->
        <div
          v-else-if="$page.props.flash?.error"
          class="p-3 sm:p-4 rounded-xl sm:rounded-2xl bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800 flex items-start gap-2.5 text-rose-900 dark:text-rose-100 shadow-sm animate-fade-in"
        >
          <AlertCircle class="w-4 h-4 text-rose-600 dark:text-rose-400 shrink-0 mt-0.5" />
          <div class="space-y-0.5">
            <p class="text-[11px] sm:text-xs leading-relaxed text-rose-800 dark:text-rose-200">
              {{ $page.props.flash.error }}
            </p>
          </div>
        </div>

        <!-- RESTRICTION CARD: LOGIN KHUSUS PERANGKAT MOBILE (Desktop Visitor Notice with QR Scanner Bridge) -->
        <div
          v-if="isDesktopVisitor"
          class="p-5 sm:p-6 rounded-2xl bg-gradient-to-br from-slate-50 via-blue-50/50 to-indigo-50/70 dark:from-slate-800/90 dark:via-slate-800/60 dark:to-blue-950/40 border border-blue-200/90 dark:border-blue-800/80 shadow-md space-y-4 animate-fade-in text-slate-800 dark:text-slate-100"
        >
          <!-- Top Badge & Phone Icon -->
          <div class="flex items-center gap-3">
            <div class="relative w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white flex items-center justify-center shrink-0 shadow-md shadow-blue-600/30">
              <Smartphone class="w-6 h-6 animate-pulse" />
              <span class="absolute -top-1 -right-1 w-3.5 h-3.5 bg-amber-400 border-2 border-white dark:border-slate-800 rounded-full flex items-center justify-center">
                <span class="w-1.5 h-1.5 bg-amber-600 rounded-full"></span>
              </span>
            </div>
            <div class="min-w-0 flex-1">
              <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-blue-100 dark:bg-blue-900/70 text-blue-800 dark:text-blue-200 border border-blue-300 dark:border-blue-700">
                <ShieldCheck class="w-3 h-3 text-blue-600 dark:text-blue-400" />
                Akses Terproteksi Smartphone
              </span>
              <h2 class="text-sm sm:text-base font-black text-slate-900 dark:text-white mt-1">
                LOGIN KHUSUS PERANGKAT MOBILE
              </h2>
            </div>
          </div>

          <!-- Description -->
          <p class="text-xs sm:text-[13px] leading-relaxed text-slate-600 dark:text-slate-300 font-medium">
            Untuk menjaga kerahasiaan data kependudukan dan integrasi kamera perekaman wajah, akun pemohon <strong>hanya dapat diakses melalui smartphone</strong>.
          </p>

          <!-- High-Tech QR Code Bridge Card -->
          <div class="p-3.5 sm:p-4 rounded-2xl bg-white dark:bg-slate-900/95 border border-blue-200/80 dark:border-blue-900/60 shadow-sm flex flex-col sm:flex-row items-center gap-4">
            <!-- QR Frame with Corner Accents -->
            <div class="relative p-2 bg-white rounded-xl shadow-xs border border-slate-200/90 dark:border-slate-700 shrink-0">
              <div class="w-28 h-28 sm:w-32 sm:h-32 flex items-center justify-center overflow-hidden">
                <div v-if="device_policy?.qr_code_svg" v-html="device_policy.qr_code_svg" class="w-full h-full text-slate-900 [&>svg]:w-full [&>svg]:h-full"></div>
                <img v-else-if="qrCodeDataUrl" :src="qrCodeDataUrl" alt="QR Code Login Smartphone" class="w-full h-full object-contain" />
              </div>
              <!-- Scanner corner accents -->
              <div class="absolute top-1 left-1 w-2.5 h-2.5 border-t-2 border-l-2 border-blue-600"></div>
              <div class="absolute top-1 right-1 w-2.5 h-2.5 border-t-2 border-r-2 border-blue-600"></div>
              <div class="absolute bottom-1 left-1 w-2.5 h-2.5 border-b-2 border-l-2 border-blue-600"></div>
              <div class="absolute bottom-1 right-1 w-2.5 h-2.5 border-b-2 border-r-2 border-blue-600"></div>
            </div>

            <!-- Steps Guide -->
            <div class="space-y-1.5 text-left flex-1 min-w-0">
              <div class="flex items-center gap-1.5 text-blue-700 dark:text-blue-300 font-bold text-xs">
                <QrCode class="w-4 h-4 text-blue-600 dark:text-blue-400" />
                <span>Pindai Kamera HP untuk Akses Cepat</span>
              </div>
              <ol class="space-y-1.5 text-[11px] text-slate-600 dark:text-slate-300 leading-snug">
                <li class="flex items-start gap-1.5">
                  <span class="w-4 h-4 rounded-full bg-blue-100 dark:bg-blue-900/70 text-blue-700 dark:text-blue-300 font-bold text-[9px] flex items-center justify-center shrink-0 mt-0.5">1</span>
                  <span>Buka kamera atau pemindai QR di HP Anda.</span>
                </li>
                <li class="flex items-start gap-1.5">
                  <span class="w-4 h-4 rounded-full bg-blue-100 dark:bg-blue-900/70 text-blue-700 dark:text-blue-300 font-bold text-[9px] flex items-center justify-center shrink-0 mt-0.5">2</span>
                  <span>Arahkan ke kode QR untuk membuka halaman login.</span>
                </li>
                <li class="flex items-start gap-1.5">
                  <span class="w-4 h-4 rounded-full bg-blue-100 dark:bg-blue-900/70 text-blue-700 dark:text-blue-300 font-bold text-[9px] flex items-center justify-center shrink-0 mt-0.5">3</span>
                  <span>Masuk dengan NIK & Password akun pemohon Anda.</span>
                </li>
              </ol>
            </div>
          </div>

          <!-- Note -->
          <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-relaxed text-center sm:text-left">
            Halaman informasi layanan, persyaratan, dan regulasi tetap dapat diakses bebas melalui komputer atau laptop.
          </p>

          <!-- Quick Navigation Buttons for Desktop Users -->
          <div class="pt-2 flex flex-col sm:flex-row gap-2 border-t border-blue-100 dark:border-slate-800">
            <Link
              :href="route('public.services.index')"
              class="flex-1 py-2.5 px-4 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-bold text-xs text-center transition shadow-sm shadow-blue-600/20 flex items-center justify-center gap-2 cursor-pointer active:scale-95"
            >
              <BookOpen class="w-4 h-4" />
              <span>Lihat Informasi Layanan</span>
            </Link>
            <Link
              href="/"
              class="py-2.5 px-4 rounded-xl bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 font-bold text-xs text-center border border-slate-200 dark:border-slate-700 transition flex items-center justify-center gap-1.5 cursor-pointer active:scale-95"
            >
              <ArrowLeft class="w-4 h-4" />
              <span>Halaman Utama</span>
            </Link>
          </div>
        </div>

        <template v-else>
          <!-- Single Browser Active Security Info Pill -->
          <div class="px-3 py-1.5 sm:py-2 rounded-xl bg-slate-50 dark:bg-slate-800/80 border border-slate-200/80 dark:border-slate-700/80 flex items-center gap-2 text-[10px] sm:text-[11px] text-slate-600 dark:text-slate-300">
            <ShieldAlert class="w-3.5 h-3.5 text-blue-600 dark:text-blue-400 shrink-0" />
            <span class="leading-tight">Akses aman: 1 akun aktif pada <strong>1 perangkat/browser</strong>.</span>
          </div>

          <form @submit.prevent="submitLogin" class="space-y-3 sm:space-y-4">
            <!-- NIK Input -->
            <div class="space-y-1">
              <label class="block text-[11px] sm:text-xs font-bold text-slate-700 dark:text-slate-300">
                Nomor Induk Kependudukan (NIK)
              </label>
              <div class="relative">
                <input
                  v-model="form.nik"
                  type="text"
                  maxlength="16"
                  inputmode="numeric"
                  placeholder="16 digit angka sesuai KTP/KK..."
                  class="w-full px-3.5 py-2.5 sm:py-3 rounded-xl sm:rounded-2xl bg-slate-50 dark:bg-slate-800/90 border border-slate-200 dark:border-slate-700/80 text-xs sm:text-sm font-mono text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition shadow-2xs"
                  required
                />
              </div>
              <!-- NIK Error / Belum Terdaftar Notification -->
              <div
                v-if="form.errors.nik"
                class="mt-1.5 p-3 rounded-xl border text-xs font-medium leading-relaxed space-y-2"
                :class="form.errors.nik.includes('verifikasi')
                  ? 'bg-amber-50 dark:bg-amber-950/50 border-amber-300 dark:border-amber-800 text-amber-900 dark:text-amber-200'
                  : form.errors.nik.toLowerCase().includes('belum terdaftar')
                    ? 'bg-amber-50 dark:bg-amber-950/40 border-amber-300 dark:border-amber-700 text-amber-950 dark:text-amber-200'
                    : 'bg-rose-50 dark:bg-rose-950/40 border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300'"
              >
                <div class="flex items-start gap-2">
                  <Clock v-if="form.errors.nik.includes('verifikasi')" class="w-4 h-4 text-amber-600 dark:text-amber-400 shrink-0 mt-0.5" />
                  <AlertCircle
                    v-else
                    class="w-4 h-4 shrink-0 mt-0.5"
                    :class="form.errors.nik.toLowerCase().includes('belum terdaftar') ? 'text-amber-600 dark:text-amber-400' : 'text-rose-500'"
                  />
                  <span class="leading-relaxed">{{ form.errors.nik }}</span>
                </div>
                <div
                  v-if="form.errors.nik.toLowerCase().includes('belum terdaftar')"
                  class="pt-2 border-t border-amber-200/80 dark:border-amber-800/60 flex items-center justify-between gap-2 flex-wrap"
                >
                  <span class="text-[11px] font-semibold text-amber-900 dark:text-amber-200">Belum punya akun?</span>
                  <Link
                    :href="route('applicant.register', form.nik ? { nik: form.nik } : {})"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-xs transition cursor-pointer"
                  >
                    <UserPlus class="w-3.5 h-3.5" />
                    <span>Daftar Akun Baru</span>
                  </Link>
                </div>
              </div>
            </div>

            <!-- Password Input -->
            <div class="space-y-1">
              <div class="flex items-center justify-between">
                <label class="block text-[11px] sm:text-xs font-bold text-slate-700 dark:text-slate-300">
                  Password
                </label>
                <Link
                  :href="route('applicant.recover')"
                  class="text-[10px] sm:text-[11px] font-bold text-blue-600 dark:text-blue-400 hover:underline"
                >
                  Ganti HP / Lupa Password?
                </Link>
              </div>
              <div class="relative">
                <input
                  v-model="form.password"
                  :type="showPassword ? 'text' : 'password'"
                  placeholder="Masukkan password Anda..."
                  class="w-full pl-3.5 pr-10 py-2.5 sm:py-3 rounded-xl sm:rounded-2xl bg-slate-50 dark:bg-slate-800/90 border border-slate-200 dark:border-slate-700/80 text-xs sm:text-sm text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition shadow-2xs"
                  required
                />
                <button
                  type="button"
                  @click="showPassword = !showPassword"
                  class="absolute right-3 top-2.5 sm:top-3.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition"
                >
                  <EyeOff v-if="showPassword" class="w-4 h-4" />
                  <Eye v-else class="w-4 h-4" />
                </button>
              </div>
              <p v-if="form.errors.password" class="text-xs text-rose-500 font-semibold">
                {{ form.errors.password }}
              </p>
            </div>

            <button
              type="submit"
              :disabled="form.processing"
              class="w-full py-2.5 sm:py-3 rounded-xl sm:rounded-2xl bg-gradient-to-r from-blue-600 via-blue-500 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-black text-xs sm:text-sm transition shadow-lg shadow-blue-600/25 disabled:opacity-50 flex items-center justify-center gap-2 cursor-pointer mt-1 active:scale-[0.99]"
            >
              <span v-if="form.processing">Memeriksa Kredensial...</span>
              <span v-else>Masuk ke Layanan</span>
              <ArrowRight class="w-4 h-4" />
            </button>
          </form>

          <!-- Register Link (Restricted during maintenance) -->
          <div class="pt-2.5 sm:pt-4 border-t border-slate-100 dark:border-slate-800 text-center text-[11px] sm:text-xs text-slate-500 dark:text-slate-400">
            <div v-if="maintenance?.is_active" class="p-2.5 sm:p-3 rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-900/60 text-amber-800 dark:text-amber-300 font-semibold flex items-center justify-center gap-1.5">
              <Lock class="w-3.5 h-3.5 text-amber-600 shrink-0" />
              <span>Pendaftaran akun baru ditutup sementara selama masa pemeliharaan sistem.</span>
            </div>
            <template v-else>
              <span>Belum memiliki akun pemohon? </span>
              <Link :href="route('applicant.register')" class="font-bold text-blue-600 dark:text-blue-400 hover:underline">
                Daftar Sekarang &rarr;
              </Link>
            </template>
          </div>
        </template>
      </div>
    </div>

    <!-- Modal Panduan Mode Layar Penuh -->
    <MobileFullscreenGuideModal v-model="showFullscreenModal" />
  </PublicLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { Head, Link, useForm, usePage } from '@inertiajs/vue3'
import QRCode from 'qrcode'
import PublicLayout from '@/Layouts/PublicLayout.vue'
import MobileFullscreenGuideModal from '@/Components/MobileFullscreenGuideModal.vue'
import { ArrowRight, Lock, Eye, EyeOff, ShieldAlert, CheckCircle2, AlertCircle, Clock, Maximize2, Minimize2, Smartphone, BookOpen, ArrowLeft, ExternalLink, UserPlus, QrCode, ShieldCheck, Sparkles, Check } from '@lucide/vue'

const props = defineProps({
  maintenance: {
    type: Object,
    default: () => ({}),
  },
  device_policy: {
    type: Object,
    default: () => ({ is_mobile: true, category: 'smartphone' }),
  },
})

const page = usePage()

const isDesktopVisitor = computed(() => {
  if (props.device_policy && props.device_policy.is_mobile !== undefined) {
    return !props.device_policy.is_mobile
  }
  return false
})

const qrCodeDataUrl = ref('')

const maintenance = computed(() => {
  if (props.maintenance && props.maintenance.is_active !== undefined) {
    return props.maintenance
  }
  return page.props.queue_maintenance || {}
})

const showPassword = ref(false)
const isFullscreen = ref(false)
const canFullscreen = ref(false)
const isStandalone = ref(false)
const showFullscreenModal = ref(false)

const handleFullscreenClick = () => {
  if (canFullscreen.value) {
    toggleFullscreen()
  } else {
    showFullscreenModal.value = true
  }
}

onMounted(() => {
  if (typeof window !== 'undefined') {
    window.scrollTo({ left: 0, top: 0, behavior: 'instant' })
    isStandalone.value = window.matchMedia('(display-mode: standalone)').matches || 
                         window.navigator.standalone === true ||
                         document.referrer.includes('android-app://')
    canFullscreen.value = typeof document !== 'undefined' && !!(document.fullscreenEnabled || document.webkitFullscreenEnabled)
    
    document.addEventListener('fullscreenchange', () => {
      isFullscreen.value = !!document.fullscreenElement
    })
    document.addEventListener('webkitfullscreenchange', () => {
      isFullscreen.value = !!document.webkitFullscreenElement
    })
  }

  if (!props.device_policy?.qr_code_svg) {
    const target = typeof window !== 'undefined' && window.location?.origin
      ? `${window.location.origin}/layanan/pemohon/masuk`
      : 'https://dukcapil.dompukab.go.id/layanan/pemohon/masuk'
    QRCode.toDataURL(target, { width: 200, margin: 1 })
      .then((url) => {
        qrCodeDataUrl.value = url
      })
      .catch(() => {})
  }
})

const toggleFullscreen = () => {
  if (typeof document === 'undefined') return
  if (!document.fullscreenElement && !document.webkitFullscreenElement) {
    if (document.documentElement.requestFullscreen) {
      document.documentElement.requestFullscreen().catch(() => {})
    } else if (document.documentElement.webkitRequestFullscreen) {
      document.documentElement.webkitRequestFullscreen()
    }
  } else {
    if (document.exitFullscreen) {
      document.exitFullscreen().catch(() => {})
    } else if (document.webkitExitFullscreen) {
      document.webkitExitFullscreen()
    }
  }
}

const getInitialNik = () => {
  if (typeof window !== 'undefined') {
    const params = new URLSearchParams(window.location.search)
    return params.get('nik') || ''
  }
  return ''
}

const form = useForm({
  nik: getInitialNik(),
  password: '',
})

const submitLogin = () => {
  form.post(route('applicant.login.post'), {
    onFinish: () => form.reset('password'),
  })
}
</script>
