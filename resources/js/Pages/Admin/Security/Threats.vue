<template>
  <Head title="Proteksi Intrusi & Anti-Phishing" />

  <AdminLayout>
    <div class="space-y-6 text-left">
      <!-- Header -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
          <h1 class="text-2xl font-bold text-gray-900 dark:text-zinc-50 tracking-tight flex items-center gap-2">
            <ShieldAlert class="w-6 h-6 text-rose-500 shrink-0" />
            <span>Proteksi Intrusi &amp; Anti-Phishing</span>
          </h1>
          <p class="text-xs text-gray-500 dark:text-zinc-400 mt-1">
            Pantau percobaan masuk ilegal, pemindaian kerentanan, indikasi phishing, serta kelola pemblokiran IP otomatis dan manual.
          </p>
        </div>
        <div class="text-[11px] font-mono px-3 py-1.5 rounded-xl bg-gray-100 dark:bg-zinc-800 text-gray-600 dark:text-zinc-300 border border-gray-200 dark:border-zinc-700 shrink-0">
          IP Anda saat ini: <strong class="text-gray-900 dark:text-white">{{ currentIp }}</strong>
        </div>
      </div>

      <!-- Flash Success -->
      <div v-if="$page.props.flash?.success" class="p-4 bg-emerald-50 border border-emerald-200 dark:bg-emerald-950/30 dark:border-emerald-800/40 rounded-2xl text-xs font-semibold text-emerald-800 dark:text-emerald-300 flex items-center gap-2 shadow-sm">
        <CheckCircle2 class="w-4 h-4 text-emerald-600 dark:text-emerald-400 shrink-0" />
        <span>{{ $page.props.flash.success }}</span>
      </div>

      <!-- KPI Stats -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="bg-white dark:bg-zinc-900 border border-gray-100 dark:border-zinc-800 rounded-2xl p-4 shadow-sm">
          <div class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Percobaan Ilegal (24 Jam)</div>
          <div class="text-2xl font-black font-mono text-rose-600 dark:text-rose-400 mt-1">{{ stats.attempts_24h }}</div>
        </div>
        <div class="bg-white dark:bg-zinc-900 border border-gray-100 dark:border-zinc-800 rounded-2xl p-4 shadow-sm">
          <div class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Percobaan Ilegal (7 Hari)</div>
          <div class="text-2xl font-black font-mono text-amber-600 dark:text-amber-400 mt-1">{{ stats.attempts_7d }}</div>
        </div>
        <div class="bg-white dark:bg-zinc-900 border border-gray-100 dark:border-zinc-800 rounded-2xl p-4 shadow-sm">
          <div class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Penguncian Akun / 2FA (7 Hari)</div>
          <div class="text-2xl font-black font-mono text-purple-600 dark:text-purple-400 mt-1">{{ stats.lockouts_7d }}</div>
        </div>
        <div class="bg-white dark:bg-zinc-900 border border-gray-100 dark:border-zinc-800 rounded-2xl p-4 shadow-sm">
          <div class="text-[10px] font-bold uppercase tracking-wider text-gray-400">IP Diblokir Aktif</div>
          <div class="text-2xl font-black font-mono text-slate-900 dark:text-white mt-1">{{ stats.blocked_active }}</div>
        </div>
      </div>

      <!-- Settings & Manual IP Block Grid -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Auto-Block & Alert Settings -->
        <div class="bg-white dark:bg-zinc-900 border border-gray-100 dark:border-zinc-800 rounded-3xl p-5 sm:p-6 shadow-sm space-y-4">
          <div class="flex items-center gap-2.5 border-b border-gray-100 dark:border-zinc-800 pb-3">
            <ShieldCheck class="w-5 h-5 text-blue-600 dark:text-blue-400 shrink-0" />
            <div>
              <h2 class="text-sm font-bold text-gray-900 dark:text-zinc-100">Aturan Blokir Otomatis &amp; Peringatan</h2>
              <p class="text-[11px] text-gray-500 dark:text-zinc-400">Blokir IP penyerang secara otomatis jika melewati ambang batas percobaan gagal.</p>
            </div>
          </div>

          <form @submit.prevent="saveSettings" class="space-y-3.5 text-xs">
            <label class="flex items-center justify-between gap-3 p-3 rounded-xl bg-gray-50 dark:bg-zinc-800/40 border border-gray-100 dark:border-zinc-800 cursor-pointer">
              <span class="font-bold text-gray-800 dark:text-zinc-200">Aktifkan Blokir IP Otomatis</span>
              <input type="checkbox" v-model="settingsForm.auto_block_enabled" class="accent-blue-600 w-4 h-4 rounded" />
            </label>

            <label class="flex items-center justify-between gap-3 p-3 rounded-xl bg-gray-50 dark:bg-zinc-800/40 border border-gray-100 dark:border-zinc-800 cursor-pointer">
              <span class="font-bold text-gray-800 dark:text-zinc-200">Kirim Notifikasi Admin saat Ada Indikasi Serangan</span>
              <input type="checkbox" v-model="settingsForm.notify_on_suspicious" class="accent-blue-600 w-4 h-4 rounded" />
            </label>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
              <div>
                <label class="block text-[11px] font-semibold text-gray-500 mb-1">Maks. Percobaan Gagal</label>
                <input
                  type="number"
                  min="3"
                  max="100"
                  v-model.number="settingsForm.max_failed_attempts"
                  class="w-full px-3 py-2 bg-gray-50 dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 rounded-xl font-bold"
                />
              </div>
              <div>
                <label class="block text-[11px] font-semibold text-gray-500 mb-1">Jendela Waktu (Menit)</label>
                <input
                  type="number"
                  min="1"
                  max="1440"
                  v-model.number="settingsForm.window_minutes"
                  class="w-full px-3 py-2 bg-gray-50 dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 rounded-xl font-bold"
                />
              </div>
              <div>
                <label class="block text-[11px] font-semibold text-gray-500 mb-1">Durasi Blokir (Menit, 0=Permanen)</label>
                <input
                  type="number"
                  min="0"
                  max="525600"
                  v-model.number="settingsForm.block_duration_minutes"
                  class="w-full px-3 py-2 bg-gray-50 dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 rounded-xl font-bold"
                />
              </div>
            </div>

            <div class="flex justify-end pt-1">
              <button
                type="submit"
                :disabled="settingsForm.processing"
                class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 dark:bg-white dark:text-slate-900 text-white font-bold rounded-xl transition cursor-pointer disabled:opacity-50"
              >
                {{ settingsForm.processing ? 'Menyimpan...' : 'Simpan Aturan Proteksi' }}
              </button>
            </div>
          </form>
        </div>

        <!-- Manual IP Blocker -->
        <div class="bg-white dark:bg-zinc-900 border border-gray-100 dark:border-zinc-800 rounded-3xl p-5 sm:p-6 shadow-sm space-y-4">
          <div class="flex items-center gap-2.5 border-b border-gray-100 dark:border-zinc-800 pb-3">
            <Ban class="w-5 h-5 text-rose-600 dark:text-rose-400 shrink-0" />
            <div>
              <h2 class="text-sm font-bold text-gray-900 dark:text-zinc-100">Blokir Alamat IP Secara Manual</h2>
              <p class="text-[11px] text-gray-500 dark:text-zinc-400">Blokir langsung IP pelaku phishing atau percobaan akses ilegal.</p>
            </div>
          </div>

          <form @submit.prevent="submitManualBlock" class="space-y-3 text-xs">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-[11px] font-semibold text-gray-500 mb-1">Alamat IP *</label>
                <input
                  type="text"
                  v-model="blockForm.ip"
                  required
                  placeholder="Contoh: 103.xx.xx.xx"
                  class="w-full px-3 py-2 bg-gray-50 dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 rounded-xl font-mono"
                />
                <span v-if="blockForm.errors.ip" class="text-[11px] text-rose-500 mt-1 block">{{ blockForm.errors.ip }}</span>
              </div>
              <div>
                <label class="block text-[11px] font-semibold text-gray-500 mb-1">Durasi Blokir</label>
                <select
                  v-model.number="blockForm.duration_minutes"
                  class="w-full px-3 py-2 bg-gray-50 dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 rounded-xl font-bold"
                >
                  <option :value="60">1 Jam</option>
                  <option :value="360">6 Jam</option>
                  <option :value="1440">24 Jam (1 Hari)</option>
                  <option :value="10080">7 Hari</option>
                  <option :value="43200">30 Hari</option>
                  <option :value="0">Permanen</option>
                </select>
              </div>
            </div>

            <div>
              <label class="block text-[11px] font-semibold text-gray-500 mb-1">Alasan Pemblokiran *</label>
              <input
                type="text"
                v-model="blockForm.reason"
                required
                placeholder="Misal: Indikasi phishing / brute-force login admin"
                class="w-full px-3 py-2 bg-gray-50 dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 rounded-xl"
              />
            </div>

            <div class="flex justify-end pt-1">
              <button
                type="submit"
                :disabled="blockForm.processing"
                class="px-4 py-2.5 bg-rose-600 hover:bg-rose-500 text-white font-bold rounded-xl transition cursor-pointer disabled:opacity-50"
              >
                {{ blockForm.processing ? 'Memblokir...' : 'Blokir IP Sekarang' }}
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Active Blocked IPs List -->
      <div class="bg-white dark:bg-zinc-900 border border-gray-100 dark:border-zinc-800 rounded-3xl p-5 sm:p-6 shadow-sm space-y-4">
        <div class="flex items-center justify-between">
          <h2 class="text-sm font-bold text-gray-900 dark:text-zinc-100">Daftar IP Diblokir Aktif ({{ blockedIps.length }})</h2>
        </div>

        <div v-if="blockedIps.length === 0" class="py-6 text-center text-xs text-gray-400 bg-gray-50/70 dark:bg-zinc-800/30 rounded-2xl border border-dashed border-gray-200 dark:border-zinc-800">
          Tidak ada alamat IP yang sedang diblokir.
        </div>

        <div v-else class="overflow-x-auto">
          <table class="w-full text-left text-xs border-collapse">
            <thead>
              <tr class="bg-gray-50 dark:bg-zinc-800/40 text-gray-500 uppercase tracking-wider font-semibold border-b border-gray-100 dark:border-zinc-800">
                <th class="px-4 py-3">IP Address</th>
                <th class="px-4 py-3">Alasan</th>
                <th class="px-4 py-3">Tipe</th>
                <th class="px-4 py-3">Berakhir</th>
                <th class="px-4 py-3 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-zinc-800">
              <tr v-for="b in blockedIps" :key="b.ip">
                <td class="px-4 py-3 font-mono font-bold text-rose-600 dark:text-rose-400">{{ b.ip }}</td>
                <td class="px-4 py-3 text-gray-700 dark:text-zinc-300">{{ b.reason }}</td>
                <td class="px-4 py-3">
                  <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase" :class="b.auto ? 'bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300' : 'bg-slate-100 text-slate-700 dark:bg-zinc-800 dark:text-zinc-300'">
                    {{ b.auto ? 'Otomatis' : 'Manual' }}
                  </span>
                </td>
                <td class="px-4 py-3 text-gray-500">
                  {{ b.expires_at ? new Date(b.expires_at * 1000).toLocaleString('id-ID') : 'Permanen' }}
                </td>
                <td class="px-4 py-3 text-right">
                  <button
                    @click="unblockIp(b.ip)"
                    class="px-3 py-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/50 rounded-lg text-[11px] font-bold transition cursor-pointer"
                  >
                    Buka Blokir
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Threat Logs Table -->
      <div class="bg-white dark:bg-zinc-900 border border-gray-100 dark:border-zinc-800 rounded-3xl shadow-sm overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-gray-100 dark:border-zinc-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div>
            <h2 class="text-sm font-bold text-gray-900 dark:text-zinc-100">Log Percobaan Masuk Ilegal &amp; Indikasi Phishing</h2>
            <p class="text-[11px] text-gray-500 dark:text-zinc-400">Riwayat percobaan login gagal, penguncian akun/2FA, honeypot bot, dan probe path terlarang.</p>
          </div>
          <div class="flex flex-wrap gap-2 text-xs">
            <input
              type="text"
              v-model="searchQuery"
              @keyup.enter="applyFilters"
              placeholder="Cari IP / username..."
              class="px-3 py-1.5 bg-gray-50 dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 rounded-xl"
            />
            <select
              v-model="eventFilter"
              @change="applyFilters"
              class="px-3 py-1.5 bg-gray-50 dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 rounded-xl"
            >
              <option value="">Semua Event</option>
              <option value="login_failed">Gagal Login</option>
              <option value="account_locked">Akun Terkunci</option>
              <option value="2fa_failed">Gagal 2FA</option>
              <option value="2fa_locked">2FA Terkunci</option>
              <option value="honeypot_triggered">Honeypot Bot</option>
              <option value="phishing_probe">Probe Phishing/Scanner</option>
              <option value="ip_blocked">IP Diblokir</option>
            </select>
          </div>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-left text-xs border-collapse">
            <thead>
              <tr class="bg-gray-50 dark:bg-zinc-800/40 text-gray-500 uppercase tracking-wider font-semibold border-b border-gray-100 dark:border-zinc-800">
                <th class="px-5 py-3.5">Waktu</th>
                <th class="px-4 py-3.5">Event</th>
                <th class="px-4 py-3.5">IP &amp; Target</th>
                <th class="px-4 py-3.5">Keterangan</th>
                <th class="px-5 py-3.5 text-right">Tindakan</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-zinc-800">
              <tr v-if="logs.data.length === 0">
                <td colspan="5" class="px-6 py-8 text-center text-gray-400">Belum ada catatan percobaan masuk ilegal.</td>
              </tr>
              <tr v-for="log in logs.data" :key="log.id" class="hover:bg-gray-50/60 dark:hover:bg-zinc-800/30">
                <td class="px-5 py-3.5 whitespace-nowrap">
                  <div class="font-semibold text-gray-800 dark:text-zinc-200">{{ log.date }}</div>
                  <div class="text-[10px] text-gray-400">{{ log.relative_time }}</div>
                </td>
                <td class="px-4 py-3.5 whitespace-nowrap">
                  <span
                    class="px-2 py-0.5 rounded-full text-[9.5px] font-extrabold uppercase tracking-wider border"
                    :class="eventBadgeClass(log.event)"
                  >
                    {{ log.event }}
                  </span>
                </td>
                <td class="px-4 py-3.5">
                  <div class="font-mono font-bold text-gray-900 dark:text-zinc-100">{{ log.ip }}</div>
                  <div class="text-[10.5px] text-gray-500">User: {{ log.username }}</div>
                </td>
                <td class="px-4 py-3.5 max-w-md">
                  <div class="text-gray-700 dark:text-zinc-300">{{ log.description }}</div>
                  <div v-if="log.user_agent" class="text-[10px] text-gray-400 truncate max-w-xs mt-0.5">{{ log.user_agent }}</div>
                </td>
                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                  <span v-if="blockedSet.includes(log.ip)" class="px-2.5 py-1 rounded-lg bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 text-[10px] font-bold">
                    Sudah Diblokir
                  </span>
                  <button
                    v-else-if="log.ip && log.ip !== '-' && log.ip !== currentIp"
                    @click="quickBlock(log.ip, log.description)"
                    class="px-2.5 py-1 rounded-lg bg-rose-600 hover:bg-rose-500 text-white text-[10.5px] font-bold transition cursor-pointer"
                  >
                    Blokir IP
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { ShieldAlert, ShieldCheck, Ban, CheckCircle2 } from '@lucide/vue';

const props = defineProps({
  logs:       Object,
  blockedIps: Array,
  blockedSet: Array,
  settings:   Object,
  stats:      Object,
  filters:    Object,
  currentIp:  String,
});

const searchQuery = ref(props.filters?.search || '');
const eventFilter = ref(props.filters?.event || '');

const settingsForm = useForm({
  auto_block_enabled:     props.settings?.auto_block_enabled ?? true,
  max_failed_attempts:    props.settings?.max_failed_attempts ?? 10,
  window_minutes:         props.settings?.window_minutes ?? 15,
  block_duration_minutes: props.settings?.block_duration_minutes ?? 1440,
  notify_on_suspicious:   props.settings?.notify_on_suspicious ?? true,
});

const saveSettings = () => {
  settingsForm.post(route('admin.security.threats.settings'), { preserveScroll: true });
};

const blockForm = useForm({
  ip: '',
  reason: 'Indikasi phishing / percobaan masuk ilegal',
  duration_minutes: 1440,
});

const submitManualBlock = () => {
  blockForm.post(route('admin.security.threats.block-ip'), {
    preserveScroll: true,
    onSuccess: () => blockForm.reset('ip'),
  });
};

const quickBlock = (ip, desc) => {
  if (confirm(`Blokir alamat IP ${ip} selama 24 jam?`)) {
    router.post(route('admin.security.threats.block-ip'), {
      ip,
      reason: `Blokir cepat: ${desc}`.slice(0, 200),
      duration_minutes: 1440,
    }, { preserveScroll: true });
  }
};

const unblockIp = (ip) => {
  if (confirm(`Buka blokir untuk IP ${ip}?`)) {
    router.post(route('admin.security.threats.unblock-ip'), { ip }, { preserveScroll: true });
  }
};

const applyFilters = () => {
  router.get(route('admin.security.threats.index'), {
    search: searchQuery.value,
    event: eventFilter.value,
  }, { preserveState: true, preserveScroll: true });
};

const eventBadgeClass = (ev) => {
  if (['account_locked', '2fa_locked', 'honeypot_triggered', 'phishing_probe', 'ip_blocked'].includes(ev)) {
    return 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-950/40 dark:text-rose-300 dark:border-rose-800/50';
  }
  if (['login_failed', '2fa_failed'].includes(ev)) {
    return 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/40 dark:text-amber-300 dark:border-amber-800/50';
  }
  return 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-300 dark:border-emerald-800/50';
};
</script>
