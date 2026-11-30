<template>
  <Head title="Beranda Dinas Kependudukan dan Pencatatan Sipil Kabupaten Dompu" />

  <PublicLayout>
    <div class="space-y-12 text-left">
      
      <!-- Running Announcements Ticker -->
      <div 
        v-if="safeTickers.length > 0" 
        class="bg-amber-500 text-white py-2 px-4 rounded-2xl flex items-center overflow-hidden gap-3 font-semibold text-xs shadow-sm shadow-amber-500/10"
      >
        <span class="bg-amber-700 px-2 py-0.5 rounded font-black text-[9px] uppercase tracking-wider shrink-0 animate-pulse">
          Pengumuman
        </span>
        <marquee class="flex-1 select-none" scrollamount="4">
          <span v-for="(t, idx) in safeTickers" :key="idx" class="mr-12">{{ stripHtml(t) }}</span>
        </marquee>
      </div>

      <!-- Hero Slider Section -->
      <div class="relative h-64 sm:h-96 md:h-[28rem] rounded-2xl sm:rounded-[2.5rem] overflow-hidden border border-blue-900/30 dark:border-zinc-800 shadow-xl shadow-blue-950/20 bg-gradient-to-br from-slate-950 via-blue-950 to-indigo-950 flex items-center">
        
        <!-- Institutional Identity Background Layer (Opacity ~10%) -->
        <!-- 1. Government Public Service Ambient Glow (Zero external network latency) -->
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-blue-700/25 via-transparent to-transparent pointer-events-none z-0"></div>

        <!-- 2. Modern Grid Line Pattern (10% Opacity) -->
        <div class="absolute inset-0 opacity-10 bg-[linear-gradient(to_right,#ffffff_1px,transparent_1px),linear-gradient(to_bottom,#ffffff_1px,transparent_1px)] bg-[size:28px_28px] pointer-events-none z-0"></div>

        <!-- 3. KTP-el Smartcard Watermark Illustration (Opacity ~10%) -->
        <div class="absolute right-6 top-1/2 -translate-y-1/2 opacity-10 pointer-events-none hidden lg:block z-0">
          <svg width="420" height="260" viewBox="0 0 420 260" fill="none" xmlns="http://www.w3.org/2000/svg" class="text-blue-100">
            <rect x="2" y="2" width="416" height="256" rx="20" stroke="currentColor" stroke-width="4" stroke-dasharray="8 4" />
            <rect x="36" y="60" width="56" height="44" rx="8" stroke="currentColor" stroke-width="3" />
            <path d="M56 60v44M72 60v44M36 82h56" stroke="currentColor" stroke-width="2" />
            <rect x="36" y="124" width="70" height="85" rx="10" stroke="currentColor" stroke-width="3" />
            <circle cx="71" cy="154" r="18" stroke="currentColor" stroke-width="3" />
            <path d="M46 199c0-14 11-25 25-25s25 11 25 25" stroke="currentColor" stroke-width="3" />
            <rect x="120" y="35" width="260" height="12" rx="4" fill="currentColor" />
            <rect x="140" y="55" width="220" height="8" rx="3" fill="currentColor" />
            <rect x="130" y="90" width="180" height="8" rx="3" fill="currentColor" />
            <rect x="130" y="110" width="240" height="6" rx="2" fill="currentColor" />
            <rect x="130" y="126" width="200" height="6" rx="2" fill="currentColor" />
            <rect x="130" y="142" width="220" height="6" rx="2" fill="currentColor" />
            <rect x="130" y="158" width="190" height="6" rx="2" fill="currentColor" />
            <rect x="130" y="174" width="210" height="6" rx="2" fill="currentColor" />
            <circle cx="340" cy="180" r="32" stroke="currentColor" stroke-width="3" />
            <circle cx="340" cy="180" r="24" stroke="currentColor" stroke-width="1.5" stroke-dasharray="3 3" />
          </svg>
        </div>

        <!-- 4. Dompu Map Outline Watermark (Opacity ~10%) -->
        <div class="absolute right-1/3 top-1/2 -translate-y-1/2 opacity-10 pointer-events-none hidden md:block z-0">
          <svg width="360" height="260" viewBox="0 0 360 260" fill="none" xmlns="http://www.w3.org/2000/svg" class="text-indigo-200">
            <path d="M30 70 Q 80 15, 140 40 T 260 35 T 330 110 T 290 200 T 200 240 T 90 215 T 20 140 Z" stroke="currentColor" stroke-width="3" stroke-dasharray="5 5" fill="currentColor" fill-opacity="0.08" />
            <circle cx="140" cy="100" r="5" fill="currentColor" />
            <circle cx="210" cy="130" r="7" fill="currentColor" />
            <circle cx="170" cy="175" r="5" fill="currentColor" />
            <line x1="140" y1="100" x2="210" y2="130" stroke="currentColor" stroke-width="2" />
            <line x1="210" y1="130" x2="170" y2="175" stroke="currentColor" stroke-width="2" />
            <line x1="140" y1="100" x2="170" y2="175" stroke="currentColor" stroke-width="2" />
          </svg>
        </div>

        <!-- Render banners slide -->
        <div 
          v-for="(banner, idx) in safeBanners" 
          :key="banner.id || idx"
          v-show="currentSlide === idx"
          class="absolute inset-0 transition duration-500 z-10"
        >
          <!-- Soft Glassmorphic Gradient Overlay -->
          <div class="absolute inset-0 bg-gradient-to-r from-slate-950/85 via-blue-950/50 to-transparent z-10"></div>
          <img 
            v-if="banner.image_url"
            :src="banner.image_url" 
            class="w-full h-full object-cover mix-blend-overlay opacity-80"
            alt="Hero Slide" 
            loading="lazy"
            decoding="async"
          />

          <!-- Text content overlay -->
          <div class="absolute inset-0 z-20 flex flex-col justify-center px-5 sm:px-12 md:px-16 max-w-2xl text-white space-y-2 sm:space-y-4">
            <h2 class="text-xl sm:text-3xl md:text-4xl font-extrabold tracking-tight leading-tight line-clamp-2 sm:line-clamp-none drop-shadow-md">
              {{ banner.title }}
            </h2>
            <p class="text-xs sm:text-sm text-blue-100/90 leading-relaxed font-medium line-clamp-2 sm:line-clamp-none drop-shadow-sm" v-if="banner.subtitle">
              {{ banner.subtitle }}
            </p>
            <a 
              v-if="banner.url"
              :href="banner.url" 
              :target="banner.url_target || '_self'"
              class="px-4 py-2 sm:px-5 sm:py-2.5 bg-amber-500 hover:bg-amber-400 text-gray-900 text-[11px] sm:text-xs font-black rounded-xl w-fit transition shadow-md shadow-amber-500/20 active:scale-95 mt-1"
            >
              {{ banner.button_text || 'Selengkapnya →' }}
            </a>
          </div>
        </div>

        <!-- Slider Dots navigation -->
        <div class="absolute bottom-4 sm:bottom-6 left-1/2 -translate-x-1/2 flex gap-2 z-30" v-if="safeBanners.length > 1">
          <button 
            v-for="(b, i) in safeBanners" 
            :key="i"
            @click="currentSlide = i"
            class="w-2.5 h-2.5 rounded-full transition"
            :class="[currentSlide === i ? 'bg-white scale-125' : 'bg-white/40']"
          ></button>
        </div>
      </div>

      <!-- Antrian Online KTP-el Dedicated Promotional Card -->
      <div 
        class="relative overflow-hidden bg-gradient-to-br from-emerald-900 via-teal-950 to-slate-900 text-white rounded-3xl sm:rounded-[2.5rem] p-6 sm:p-10 shadow-xl shadow-teal-950/20 border border-teal-800/40 group"
      >
        <!-- Background Decorative Ambient Overlay -->
        <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-emerald-500/10 rounded-full blur-3xl group-hover:bg-teal-500/20 transition duration-500"></div>

        <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
          <!-- Left details & typography -->
          <div class="space-y-3 max-w-2xl text-left">
            <div class="flex items-center gap-2">
              <span class="px-2.5 py-1 bg-white/10 text-white text-[10px] font-bold rounded-lg backdrop-blur-sm">
                Pelayanan KTP-el
              </span>
            </div>

            <h3 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white leading-tight">
              Layanan Online KTP-el Disdukcapil Dompu
            </h3>

            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed font-medium">
              Daftar layanan cetak KTP-el hilang, rusak, perubahan elemen data, dan perekaman baru secara online. Unggah foto berkas langsung dari kamera HP, diverifikasi sebelum datang ke kantor, tanpa antre panjang.
            </p>
          </div>

          <!-- Right Action Buttons -->
          <div class="flex flex-wrap items-center gap-3 shrink-0 w-full md:w-auto">
            <Link 
              href="/layanan/antrian/daftar" 
              class="px-6 py-3.5 bg-gradient-to-r from-emerald-500 to-teal-400 hover:from-emerald-400 hover:to-teal-300 text-slate-950 text-xs sm:text-sm font-black rounded-2xl shadow-lg shadow-emerald-500/25 hover:shadow-emerald-500/40 hover:-translate-y-0.5 active:scale-95 transition-all duration-200 flex items-center justify-center gap-2 flex-1 md:flex-initial"
            >
              <Ticket class="w-4 h-4 text-slate-950" />
              <span>Daftar Layanan Online</span>
              <ArrowRight class="w-4 h-4 text-slate-950" />
            </Link>

            <Link 
              href="/layanan" 
              class="px-5 py-3.5 bg-white/10 hover:bg-white/20 border border-white/20 text-white text-xs sm:text-sm font-bold rounded-2xl backdrop-blur-md transition flex items-center justify-center gap-1.5 flex-1 md:flex-initial cursor-pointer"
            >
              <FileText class="w-4 h-4 text-white" />
              <span>Cek Syarat Layanan</span>
            </Link>
          </div>
        </div>
      </div>

      <!-- SANAI Online Dedicated Promotional Card -->
      <div 
        v-if="sanaiConfig.sanai_is_active && sanaiConfig.sanai_display_homepage"
        class="relative overflow-hidden bg-gradient-to-br from-blue-900 via-indigo-950 to-slate-900 text-white rounded-3xl sm:rounded-[2.5rem] p-6 sm:p-10 shadow-xl shadow-blue-950/20 border border-blue-800/40 group"
      >
        <!-- Background Decorative Ambient Overlay -->
        <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-blue-500/10 rounded-full blur-3xl group-hover:bg-amber-500/10 transition duration-500"></div>

        <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
          <!-- Left details & typography -->
          <div class="space-y-3 max-w-2xl text-left">
            <div class="flex items-center gap-2">
              <span class="px-3 py-1 bg-amber-500 text-slate-950 text-[10px] font-black uppercase tracking-wider rounded-lg shadow-sm flex items-center gap-1">
                <Monitor class="w-3.5 h-3.5" />
                Layanan Digital
              </span>
              <span class="px-2.5 py-1 bg-white/10 text-white text-[10px] font-bold rounded-lg backdrop-blur-sm">
                24/7 Online Access
              </span>
            </div>

            <h3 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white leading-tight">
              {{ sanaiConfig.sanai_name || 'Layanan Online Dukcapil (SANAI)' }}
            </h3>

            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed font-medium">
              {{ sanaiConfig.sanai_description || 'Urus dokumen kependudukan secara online dengan mudah, cepat, dan tanpa harus datang ke kantor.' }}
            </p>
          </div>

          <!-- Right Action Buttons -->
          <div class="flex flex-wrap items-center gap-3 shrink-0 w-full md:w-auto">
            <a 
              :href="sanaiConfig.sanai_url"
              :target="sanaiConfig.sanai_open_new_tab ? '_blank' : '_self'"
              rel="noopener noreferrer"
              aria-label="Buka Portal Layanan Online SANAI Dukcapil Dompu"
              class="px-6 py-3.5 bg-gradient-to-r from-amber-500 to-amber-400 hover:from-amber-400 hover:to-yellow-300 text-slate-950 text-xs sm:text-sm font-black rounded-2xl shadow-lg shadow-amber-500/25 hover:shadow-amber-500/40 hover:-translate-y-0.5 active:scale-95 transition-all duration-200 flex items-center justify-center gap-2 flex-1 md:flex-initial"
            >
              <Globe class="w-4 h-4 text-slate-950" />
              <span>Buka SANAI Online</span>
              <ArrowUpRight class="w-4 h-4 text-slate-950" />
            </a>

            <Link 
              :href="route('public.services.index')" 
              class="px-5 py-3.5 bg-white/10 hover:bg-white/20 border border-white/20 text-white text-xs sm:text-sm font-bold rounded-2xl backdrop-blur-md transition flex items-center justify-center gap-1.5 flex-1 md:flex-initial"
            >
              <span>Pelajari Layanan</span>
            </Link>
          </div>
        </div>
      </div>

      <!-- Public Statistics highlights panel -->
      <div class="bg-white dark:bg-zinc-900 border border-gray-100 dark:border-zinc-800 rounded-3xl sm:rounded-[2.5rem] p-5 sm:p-8 shadow-lg shadow-gray-100/70 dark:shadow-none space-y-4">
        <!-- Data Period Header Badge -->
        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-gray-100 dark:border-zinc-800">
          <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
            <h4 class="text-xs font-black text-gray-800 dark:text-zinc-200 uppercase tracking-widest font-mono">
              Statistik Agregat Kependudukan
            </h4>
          </div>
          <div class="px-3 py-1 bg-indigo-50 dark:bg-indigo-900/30 border border-indigo-100 dark:border-indigo-800/50 rounded-xl text-[10px] font-bold text-indigo-700 dark:text-indigo-300 font-mono flex items-center gap-1.5 shadow-sm">
            <Calendar class="w-3.5 h-3.5 text-indigo-500" />
            <span>Periode Data: {{ stats.period_label || 'Semester 1 (s.d. Juni 2026)' }}</span>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-6 lg:divide-x lg:divide-gray-100 lg:dark:divide-zinc-800/80 pt-1">
          <!-- Total Penduduk -->
          <div class="flex flex-col items-center text-center sm:flex-row sm:text-left sm:items-center gap-4 p-4 sm:p-4 rounded-2xl bg-gray-50/70 dark:bg-zinc-800/40 border border-gray-100 dark:border-zinc-800/60 lg:border-none lg:bg-transparent lg:p-0 lg:px-4">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-primary-600 to-indigo-600 text-white shadow-md shadow-primary-500/25 flex items-center justify-center shrink-0">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
              </svg>
            </div>
            <div class="min-w-0">
              <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest font-mono">Total Penduduk</p>
              <p class="text-2xl font-black text-gray-900 dark:text-zinc-50 font-sans tracking-tight leading-tight">{{ formatNumber(stats.total_population) }}</p>
              <p class="text-[9px] text-gray-400 font-semibold mt-0.5">Jiwa Terdaftar</p>
            </div>
          </div>

          <!-- Laki-Laki -->
          <div class="flex flex-col items-center text-center sm:flex-row sm:text-left sm:items-center gap-4 p-4 sm:p-4 rounded-2xl bg-gray-50/70 dark:bg-zinc-800/40 border border-gray-100 dark:border-zinc-800/60 lg:border-none lg:bg-transparent lg:p-0 lg:px-4">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-blue-600 to-cyan-500 text-white shadow-md shadow-blue-500/25 flex items-center justify-center shrink-0 relative overflow-hidden">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="10" cy="14" r="5"></circle>
                <line x1="19" y1="5" x2="13.6" y2="10.4"></line>
                <polyline points="14 5 19 5 19 10"></polyline>
              </svg>
            </div>
            <div class="min-w-0">
              <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest font-mono">Laki-Laki</p>
              <p class="text-2xl font-black text-blue-600 dark:text-blue-400 font-sans tracking-tight leading-tight">{{ formatNumber(stats.total_male) }}</p>
              <p class="text-[9px] text-gray-400 font-semibold mt-0.5">Jiwa (Pria)</p>
            </div>
          </div>

          <!-- Perempuan -->
          <div class="flex flex-col items-center text-center sm:flex-row sm:text-left sm:items-center gap-4 p-4 sm:p-4 rounded-2xl bg-gray-50/70 dark:bg-zinc-800/40 border border-gray-100 dark:border-zinc-800/60 lg:border-none lg:bg-transparent lg:p-0 lg:px-4">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-pink-600 to-rose-500 text-white shadow-md shadow-pink-500/25 flex items-center justify-center shrink-0 relative overflow-hidden">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="9" r="5"></circle>
                <line x1="12" y1="14" x2="12" y2="21"></line>
                <line x1="9" y1="18" x2="15" y2="18"></line>
              </svg>
            </div>
            <div class="min-w-0">
              <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest font-mono">Perempuan</p>
              <p class="text-2xl font-black text-rose-600 dark:text-rose-400 font-sans tracking-tight leading-tight">{{ formatNumber(stats.total_female) }}</p>
              <p class="text-[9px] text-gray-400 font-semibold mt-0.5">Jiwa (Wanita)</p>
            </div>
          </div>

          <!-- Kepala Keluarga -->
          <div class="flex flex-col items-center text-center sm:flex-row sm:text-left sm:items-center gap-4 p-4 sm:p-4 rounded-2xl bg-gray-50/70 dark:bg-zinc-800/40 border border-gray-100 dark:border-zinc-800/60 lg:border-none lg:bg-transparent lg:p-0 lg:px-4">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-emerald-600 to-teal-500 text-white shadow-md shadow-emerald-500/25 flex items-center justify-center shrink-0">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                <polyline points="9 22 9 12 15 12 15 22"></polyline>
              </svg>
            </div>
            <div class="min-w-0">
              <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest font-mono">Kepala Keluarga</p>
              <p class="text-2xl font-black text-emerald-600 dark:text-emerald-400 font-sans tracking-tight leading-tight">{{ formatNumber(stats.total_households) }}</p>
              <p class="text-[9px] text-gray-400 font-semibold mt-0.5">KK Terbit</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Informasi Ketersediaan Blangko KTP-el Real-Time Widget (Executive GovTech Design) -->
      <div 
        v-if="blankStock && blankStock.is_active"
        class="relative bg-gradient-to-b from-white via-white to-slate-50/70 dark:from-zinc-900 dark:via-zinc-900 dark:to-zinc-950/80 border border-slate-200/90 dark:border-zinc-800 rounded-3xl sm:rounded-[2.5rem] p-6 sm:p-9 shadow-xl shadow-slate-200/40 dark:shadow-black/40 space-y-6 text-left relative overflow-hidden transition-all"
      >
        <!-- Top Multi-Tone Accent Gradient Line -->
        <div 
          class="absolute top-0 inset-x-0 h-1.5"
          :class="{
            'bg-gradient-to-r from-emerald-500 via-teal-400 to-sky-500': blankStock.status === 'TERSEDIA',
            'bg-gradient-to-r from-amber-500 via-orange-400 to-yellow-500': blankStock.status === 'PERSEDIAAN TERBATAS',
            'bg-gradient-to-r from-rose-500 via-red-500 to-pink-500': blankStock.status === 'STOK KOSONG',
          }"
        ></div>

        <!-- Watermark Graphic: Oversized CreditCard SVG in Background -->
        <div class="absolute -right-8 -bottom-10 pointer-events-none opacity-[0.035] dark:opacity-[0.06] transform -rotate-12 select-none">
          <CreditCard class="w-80 h-80 sm:w-96 sm:h-96 text-emerald-900 dark:text-emerald-300" />
        </div>

        <!-- Ambient Color Radial Glow -->
        <div 
          class="absolute -top-16 right-1/4 w-72 h-72 rounded-full blur-3xl pointer-events-none opacity-20 dark:opacity-15"
          :class="{
            'bg-emerald-400': blankStock.status === 'TERSEDIA',
            'bg-amber-400': blankStock.status === 'PERSEDIAAN TERBATAS',
            'bg-rose-400': blankStock.status === 'STOK KOSONG',
          }"
        ></div>

        <!-- Top Status & Timestamp Live Bar -->
        <div class="relative z-10 flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-slate-100 dark:border-zinc-800/80">
          <div class="flex items-center gap-2.5">
            <!-- Pulsing Status Radar Indicator -->
            <span class="relative flex h-3 w-3">
              <span 
                class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75"
                :class="{
                  'bg-emerald-400': blankStock.status === 'TERSEDIA',
                  'bg-amber-400': blankStock.status === 'PERSEDIAAN TERBATAS',
                  'bg-rose-400': blankStock.status === 'STOK KOSONG',
                }"
              ></span>
              <span 
                class="relative inline-flex rounded-full h-3 w-3"
                :class="{
                  'bg-emerald-500': blankStock.status === 'TERSEDIA',
                  'bg-amber-500': blankStock.status === 'PERSEDIAAN TERBATAS',
                  'bg-rose-500': blankStock.status === 'STOK KOSONG',
                }"
              ></span>
            </span>

            <div class="flex items-center gap-2">
              <CreditCard class="w-4 h-4 text-emerald-600 dark:text-emerald-400" />
              <h4 class="text-xs sm:text-sm font-black text-slate-800 dark:text-zinc-100 uppercase tracking-widest font-mono">
                Ketersediaan Blangko KTP-el
              </h4>
            </div>

            <!-- Live SIAK Badge -->
            <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-emerald-50 dark:bg-emerald-950/70 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/80 hidden sm:inline-flex items-center gap-1">
              <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
              SIAK Terpadu
            </span>
          </div>

          <!-- Timestamp Pill -->
          <div class="flex items-center gap-2 px-3 py-1 rounded-full bg-slate-100/80 dark:bg-zinc-800/80 border border-slate-200/60 dark:border-zinc-700/60 text-[10.5px] sm:text-xs font-mono text-slate-500 dark:text-zinc-400">
            <Clock class="w-3.5 h-3.5 text-slate-400 shrink-0" />
            <span>Pembaruan: <strong class="text-slate-700 dark:text-zinc-200 font-bold">{{ blankStock.last_updated_formatted }}</strong></span>
          </div>
        </div>

        <!-- Main Content Grid -->
        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">
          <!-- Left: Stock Number, Badges, Visual Stock Health Level Bar (Col 7) -->
          <div class="lg:col-span-7 space-y-4">
            <div class="flex items-center gap-2 flex-wrap">
              <!-- Status Pill with Glow -->
              <span 
                class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-black uppercase tracking-wider border shadow-xs"
                :class="{
                  'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800 shadow-emerald-500/10': blankStock.status === 'TERSEDIA',
                  'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/60 dark:text-amber-300 dark:border-amber-800 shadow-amber-500/10': blankStock.status === 'PERSEDIAAN TERBATAS',
                  'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-950/60 dark:text-rose-300 dark:border-rose-800 shadow-rose-500/10': blankStock.status === 'STOK KOSONG',
                }"
              >
                <span 
                  class="w-2 h-2 rounded-full animate-ping"
                  :class="{
                    'bg-emerald-500': blankStock.status === 'TERSEDIA',
                    'bg-amber-500': blankStock.status === 'PERSEDIAAN TERBATAS',
                    'bg-rose-500': blankStock.status === 'STOK KOSONG',
                  }"
                ></span>
                <span>STATUS: {{ blankStock.status }}</span>
              </span>

              <!-- Verified Institution Pill -->
              <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-slate-100 dark:bg-zinc-800 text-[10px] text-slate-600 dark:text-zinc-400 font-semibold font-mono border border-slate-200 dark:border-zinc-700">
                <ShieldCheck class="w-3 h-3 text-emerald-600 dark:text-emerald-400" />
                Disdukcapil Kabupaten Dompu
              </span>
            </div>

            <!-- Hero Big Number Display -->
            <div class="flex items-baseline gap-3.5 pt-1">
              <span class="text-5xl sm:text-7xl font-black font-mono tracking-tight text-slate-900 dark:text-white leading-none">
                {{ formatNumber(blankStock.available_stock || blankStock.current_stock) }}
              </span>
              <div class="text-left space-y-0.5">
                <span class="text-lg sm:text-2xl font-black font-sans text-slate-800 dark:text-zinc-200 block leading-tight">
                  Keping Blangko
                </span>
                <span class="text-[11px] sm:text-xs text-slate-500 dark:text-zinc-400 font-medium">
                  Persediaan Fisik Siap Cetak
                </span>
              </div>
            </div>

            <!-- Visual Stock Health Meter Bar -->
            <div class="pt-1 space-y-1.5 max-w-lg">
              <div class="flex items-center justify-between text-[11px] font-bold">
                <span 
                  class="flex items-center gap-1.5"
                  :class="{
                    'text-emerald-700 dark:text-emerald-400': blankStock.status === 'TERSEDIA',
                    'text-amber-700 dark:text-amber-400': blankStock.status === 'PERSEDIAAN TERBATAS',
                    'text-rose-700 dark:text-rose-400': blankStock.status === 'STOK KOSONG',
                  }"
                >
                  <ShieldCheck class="w-3.5 h-3.5" />
                  <span>Kondisi Persediaan: {{ blankStock.status === 'TERSEDIA' ? 'Sangat Aman & Terpenuhi' : (blankStock.status === 'PERSEDIAAN TERBATAS' ? 'Terbatas / Prioritas' : 'Kosong') }}</span>
                </span>
                <span class="font-mono text-slate-400 text-[10.5px]">Kapasitas Pelayanan Normal</span>
              </div>
              <div class="h-2.5 w-full bg-slate-100 dark:bg-zinc-800 rounded-full overflow-hidden p-0.5 border border-slate-200/80 dark:border-zinc-700">
                <div 
                  class="h-full rounded-full transition-all duration-1000"
                  :class="{
                    'bg-gradient-to-r from-emerald-500 to-teal-400 w-full shadow-xs shadow-emerald-500/50': blankStock.status === 'TERSEDIA',
                    'bg-gradient-to-r from-amber-500 to-orange-400 w-2/5 shadow-xs shadow-amber-500/50': blankStock.status === 'PERSEDIAAN TERBATAS',
                    'bg-gradient-to-r from-rose-500 to-red-500 w-0': blankStock.status === 'STOK KOSONG',
                  }"
                ></div>
              </div>
            </div>

            <!-- Advisory message -->
            <p class="text-xs sm:text-sm text-slate-600 dark:text-zinc-300 leading-relaxed font-medium">
              <template v-if="blankStock.status === 'TERSEDIA'">
                Persediaan blangko KTP-el mencukupi untuk melayani seluruh permohonan baru, rusak, dan perubahan elemen data di kantor Disdukcapil Kabupaten Dompu.
              </template>
              <template v-else-if="blankStock.status === 'PERSEDIAAN TERBATAS'">
                Persediaan blangko KTP-el dalam jumlah terbatas. Layanan pencetakan diutamakan untuk kebutuhan darurat, perekaman pemula, dan kepentingan mendesak.
              </template>
              <template v-else>
                Persediaan fisik blangko KTP-el saat ini kosong. Disdukcapil sedang dalam proses pengajuan alokasi tambahan ke Ditjen Dukcapil Kemendagri.
              </template>
            </p>
          </div>

          <!-- Right: Elevated Highlights & Action Buttons (Col 5) -->
          <div class="lg:col-span-5 flex flex-col justify-between gap-4 bg-slate-50/90 dark:bg-zinc-850/60 border border-slate-200/90 dark:border-zinc-800/80 rounded-2xl p-4 sm:p-5 shadow-xs">
            <div class="grid grid-cols-2 gap-3 text-left">
              <!-- Penerimaan Bulan Ini -->
              <div class="p-3.5 rounded-xl bg-white dark:bg-zinc-900 border border-emerald-100 dark:border-emerald-950/50 shadow-xs relative overflow-hidden group hover:border-emerald-300 transition">
                <div class="flex items-center justify-between">
                  <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider font-mono">Masuk ({{ blankStock.month_name }})</span>
                  <div class="w-6 h-6 rounded-lg bg-emerald-50 dark:bg-emerald-950/70 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                    <ArrowDownLeft class="w-3.5 h-3.5" />
                  </div>
                </div>
                <p class="text-lg sm:text-2xl font-black text-emerald-600 dark:text-emerald-400 font-mono mt-1 tracking-tight">
                  +{{ formatNumber(blankStock.month_received || blankStock.received_this_month || 0) }}
                </p>
                <span class="text-[10px] text-slate-400 dark:text-zinc-500 font-medium">Keping Diterima</span>
              </div>

              <!-- Penggunaan Bulan Ini -->
              <div class="p-3.5 rounded-xl bg-white dark:bg-zinc-900 border border-blue-100 dark:border-blue-950/50 shadow-xs relative overflow-hidden group hover:border-blue-300 transition">
                <div class="flex items-center justify-between">
                  <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider font-mono">Cetak ({{ blankStock.month_name }})</span>
                  <div class="w-6 h-6 rounded-lg bg-blue-50 dark:bg-blue-950/70 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                    <Printer class="w-3.5 h-3.5" />
                  </div>
                </div>
                <p class="text-lg sm:text-2xl font-black text-blue-600 dark:text-blue-400 font-mono mt-1 tracking-tight">
                  -{{ formatNumber(blankStock.month_used || blankStock.used_this_month || 0) }}
                </p>
                <span class="text-[10px] text-slate-400 dark:text-zinc-500 font-medium">Keping Tercetak</span>
              </div>

              <!-- Blangko Rusak / Cacat Bulan Ini -->
              <div class="col-span-2 p-3 sm:p-3.5 rounded-xl bg-white dark:bg-zinc-900 border border-rose-100 dark:border-rose-950/50 shadow-xs flex items-center justify-between gap-3 hover:border-rose-300 transition">
                <div class="flex items-center gap-2.5 min-w-0">
                  <div class="w-8 h-8 rounded-lg bg-rose-50 dark:bg-rose-950/70 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0">
                    <AlertTriangle class="w-4 h-4" />
                  </div>
                  <div class="min-w-0">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider font-mono block truncate">
                      Blangko Rusak ({{ blankStock.month_name }})
                    </span>
                    <span class="text-[10.5px] text-slate-500 dark:text-zinc-400 font-medium block truncate">
                      Total Penggunaan: <strong class="font-mono text-slate-700 dark:text-zinc-200">{{ formatNumber((blankStock.month_used || blankStock.used_this_month || 0) + (blankStock.month_damaged || blankStock.damaged_this_month || 0)) }}</strong> keping
                    </span>
                  </div>
                </div>
                <div class="text-right shrink-0">
                  <span class="text-base sm:text-lg font-black text-rose-600 dark:text-rose-400 font-mono tracking-tight block leading-none">
                    -{{ formatNumber(blankStock.month_damaged || blankStock.damaged_this_month || 0) }}
                  </span>
                  <span class="text-[9.5px] text-slate-400 dark:text-zinc-500 font-medium">Keping Rusak</span>
                </div>
              </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row items-center gap-2 pt-1">
              <Link
                href="/layanan/ketersediaan-blangko"
                class="w-full sm:flex-1 py-3 px-4 rounded-xl bg-white dark:bg-zinc-900 hover:bg-slate-100 dark:hover:bg-zinc-800 border border-slate-200 dark:border-zinc-700 text-slate-800 dark:text-zinc-200 font-bold text-xs text-center transition flex items-center justify-center gap-1.5 active:scale-95 cursor-pointer shadow-xs"
              >
                <span>Detail Ketersediaan</span>
                <ArrowRight class="w-3.5 h-3.5 text-slate-400" />
              </Link>

              <Link
                href="/layanan/antrian/daftar"
                class="w-full sm:flex-1 py-3 px-4 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-black text-xs text-center shadow-md shadow-emerald-600/25 transition flex items-center justify-center gap-2 active:scale-95 cursor-pointer"
              >
                <Ticket class="w-4 h-4 text-white" />
                <span>Daftar Layanan</span>
              </Link>
            </div>
          </div>
        </div>
      </div>

      <!-- Dynamic Emergency Alert Popup Modal (client-controlled) -->
      <div 
        v-if="popup && popupOpen" 
        @click.self="popupOpen = false"
        class="fixed inset-0 bg-black/65 backdrop-blur-sm z-50 flex items-center justify-center p-3 sm:p-4"
      >
        <div class="bg-white dark:bg-zinc-900 border border-gray-100 dark:border-zinc-800 rounded-2xl sm:rounded-3xl w-full max-w-lg max-h-[90vh] flex flex-col shadow-2xl overflow-hidden relative">
          <!-- Modal Header -->
          <div class="px-5 pt-5 pb-3 sm:px-6 sm:pt-6 border-b border-gray-100 dark:border-zinc-800/80 flex items-start justify-between gap-3 shrink-0">
            <div>
              <span
                class="inline-block px-2.5 py-0.5 border text-[9px] font-extrabold rounded-full uppercase tracking-wider"
                :class="{
                  'bg-red-50 text-red-700 dark:bg-red-950/40 dark:text-red-400 border-red-200 dark:border-red-900/40': popup.priority === 'urgent',
                  'bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-400 border-amber-200 dark:border-amber-900/40': popup.priority === 'high',
                  'bg-sky-50 text-sky-700 dark:bg-sky-950/40 dark:text-sky-400 border-sky-200 dark:border-sky-900/40': popup.priority !== 'urgent' && popup.priority !== 'high'
                }"
              >
                {{ popup.priority === 'urgent' ? 'Pengumuman Darurat' : (popup.priority === 'high' ? 'Pengumuman Penting' : 'Pengumuman Resmi') }}
              </span>
              <h3 class="font-extrabold text-gray-900 dark:text-zinc-50 text-base sm:text-lg mt-2 leading-snug">
                {{ popup.title }}
              </h3>
            </div>
            <button 
              @click="popupOpen = false" 
              aria-label="Tutup pengumuman"
              class="w-8 h-8 rounded-full flex items-center justify-center text-gray-400 hover:text-gray-700 hover:bg-gray-100 dark:hover:text-zinc-200 dark:hover:bg-zinc-800 transition shrink-0 cursor-pointer"
            >
              ✕
            </button>
          </div>

          <!-- Modal Scrollable Body (renders HTML & images properly) -->
          <div class="px-5 py-4 sm:px-6 overflow-y-auto flex-1">
            <div 
              v-html="popup.content"
              class="prose prose-sm dark:prose-invert max-w-none text-xs sm:text-sm text-gray-600 dark:text-zinc-300 leading-relaxed [&_img]:w-full [&_img]:h-auto [&_img]:max-h-[55vh] [&_img]:object-contain [&_img]:rounded-2xl [&_img]:mx-auto [&_img]:my-2 [&_p:empty]:hidden"
            ></div>
          </div>

          <!-- Modal Footer -->
          <div class="px-5 py-3.5 sm:px-6 sm:py-4 border-t border-gray-100 dark:border-zinc-800/80 bg-gray-50/70 dark:bg-zinc-900/80 flex justify-end shrink-0">
            <button 
              @click="popupOpen = false"
              class="w-full sm:w-auto px-5 py-2.5 bg-gray-900 dark:bg-white hover:bg-gray-800 dark:hover:bg-gray-100 text-white dark:text-gray-900 text-xs font-bold rounded-xl transition cursor-pointer active:scale-95"
            >
              Saya Mengerti
            </button>
          </div>
        </div>
      </div>

      <!-- Main Home Layout Grids -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Recent News & Innovations Feed (Col Span 2) -->
        <div class="lg:col-span-2 space-y-8">
          <!-- News Section -->
          <div class="space-y-5">
            <div class="flex justify-between items-baseline">
              <h3 class="text-lg font-black text-gray-900 dark:text-zinc-50 tracking-tight flex items-center gap-2">
                📰 Berita Terkini
              </h3>
              <Link :href="route('public.news.index')" class="text-xs font-bold text-primary-600 hover:underline">
                Lihat Semua →
              </Link>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-5">
              <div v-if="safeNews.length === 0" class="col-span-3 text-center py-12 text-gray-400 text-xs">
                Belum ada berita dipublikasikan.
              </div>

              <Link 
                v-for="item in safeNews" 
                :key="item.id"
                :href="item && item.slug ? route('public.news.show', item.slug) : route('public.news.index')"
                class="bg-white dark:bg-zinc-900 border border-gray-100 dark:border-zinc-800 rounded-2xl shadow-sm overflow-hidden flex flex-col group hover:shadow-md hover:-translate-y-0.5 transition duration-200"
              >
                <div class="h-32 bg-gradient-to-br from-primary-500/10 via-indigo-500/5 to-amber-500/10 dark:bg-zinc-950 overflow-hidden flex items-center justify-center relative">
                  <img 
                    v-if="item.thumbnail"
                    :src="storageUrl(item.thumbnail)" 
                    class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                    :alt="item.title" 
                    loading="lazy"
                    decoding="async"
                  />
                  <div v-else class="flex flex-col items-center justify-center space-y-1 text-gray-400 dark:text-zinc-600">
                    <span class="text-2xl">📰</span>
                    <span class="text-[9px] font-bold font-mono tracking-wider uppercase text-gray-400 dark:text-zinc-500">Dukcapil News</span>
                  </div>
                </div>
                <div class="p-4 flex-1 flex flex-col justify-between space-y-3">
                  <div>
                    <span 
                      v-if="item.category" 
                      class="text-[9px] font-bold font-mono uppercase tracking-wider border px-1.5 py-0.5 rounded"
                      :style="{ 
                        color: item.category.color, 
                        backgroundColor: item.category.color + '15',
                        borderColor: item.category.color + '30'
                      }"
                    >
                      {{ item.category.name }}
                    </span>
                    <h4 class="font-bold text-gray-800 dark:text-zinc-100 text-xs mt-2 line-clamp-2 leading-snug group-hover:text-primary-600 transition">
                      {{ item.title }}
                    </h4>
                  </div>
                  <p class="text-[9px] text-gray-400 font-semibold font-mono">
                    {{ formatDate(item.published_at) }}
                  </p>
                </div>
              </Link>
            </div>
          </div>

          <!-- Featured Innovations Section (Upgraded Premium Cards) -->
          <div v-if="safeInnovations.length > 0" class="space-y-4 pt-2">
            <div class="flex flex-wrap items-end justify-between gap-2">
              <div>
                <span class="px-2.5 py-0.5 bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 border border-amber-500/20 text-[9px] font-black uppercase rounded-md tracking-wider">
                  Program Terobosan
                </span>
                <h3 class="text-xl font-black text-gray-900 dark:text-zinc-50 tracking-tight flex items-center gap-2 mt-1">
                  💡 Inovasi Pelayanan Unggulan
                </h3>
              </div>
              <Link 
                :href="route('public.innovations.index')" 
                class="px-3.5 py-1.5 bg-primary-50 dark:bg-primary-950/40 hover:bg-primary-100 dark:hover:bg-primary-900/60 text-primary-700 dark:text-primary-300 border border-primary-200/60 dark:border-primary-800/50 rounded-xl text-xs font-black transition flex items-center gap-1.5 shadow-sm group"
              >
                <span>Lihat Semua Inovasi</span>
                <span class="group-hover:translate-x-0.5 transition-transform">→</span>
              </Link>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div 
                v-for="item in safeInnovations" 
                :key="item.id"
                class="group relative overflow-hidden bg-white dark:bg-zinc-900 border border-gray-100 dark:border-zinc-800/80 rounded-3xl p-5 shadow-sm hover:shadow-xl hover:shadow-blue-900/10 dark:hover:shadow-black/40 hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between"
              >
                <!-- Glowing Ambient Accent Background on Hover -->
                <div 
                  class="absolute -right-12 -top-12 w-36 h-36 rounded-full blur-2xl opacity-15 group-hover:opacity-30 transition duration-500 pointer-events-none"
                  :style="{ backgroundColor: item.color || '#3b82f6' }"
                ></div>

                <!-- Top Accent Line -->
                <div 
                  class="absolute top-0 left-6 right-6 h-[3px] rounded-b-full opacity-60 group-hover:opacity-100 transition duration-300"
                  :style="{ backgroundColor: item.color || '#3b82f6' }"
                ></div>

                <div class="relative z-10 space-y-3">
                  <!-- Header: Icon & Category Tag -->
                  <div class="flex items-center justify-between">
                    <div 
                      class="w-11 h-11 rounded-2xl flex items-center justify-center text-xl shadow-md transition-transform duration-300 group-hover:scale-110"
                      :style="{ 
                        backgroundColor: (item.color || '#3b82f6') + '15',
                        border: '1.5px solid ' + (item.color || '#3b82f6') + '30',
                        boxShadow: '0 8px 18px -4px ' + (item.color || '#3b82f6') + '35'
                      }"
                    >
                      {{ item.icon || '✨' }}
                    </div>
                    <span 
                      class="text-[9px] font-extrabold uppercase font-mono tracking-wider px-2.5 py-1 rounded-full border shadow-2xs"
                      :style="{ 
                        color: item.color || '#3b82f6',
                        backgroundColor: (item.color || '#3b82f6') + '10',
                        borderColor: (item.color || '#3b82f6') + '25'
                      }"
                    >
                      Inovasi Dukcapil
                    </span>
                  </div>

                  <!-- Title & Description -->
                  <div>
                    <h4 class="font-black text-gray-900 dark:text-zinc-50 text-base leading-snug group-hover:text-primary-600 dark:group-hover:text-primary-400 transition">
                      {{ item.title }}
                    </h4>
                    <p class="text-xs text-gray-500 dark:text-zinc-400 line-clamp-2 leading-relaxed mt-1.5 font-medium">
                      {{ item.description }}
                    </p>
                  </div>
                </div>

                <!-- Footer Action Button -->
                <div class="relative z-10 pt-4 mt-3 border-t border-gray-100 dark:border-zinc-800/80 flex items-center justify-between">
                  <span class="text-[10px] font-bold text-gray-400 dark:text-zinc-500">
                    Layanan Publik
                  </span>
                  <Link 
                    :href="route('public.innovations.show', item.slug || item.id)"
                    class="px-3.5 py-1.5 rounded-xl text-xs font-black transition-all duration-200 flex items-center gap-1.5"
                    :style="{ 
                      color: item.color || '#3b82f6',
                      backgroundColor: (item.color || '#3b82f6') + '10'
                    }"
                  >
                    <span>Selengkapnya</span>
                    <span class="group-hover:translate-x-1 transition-transform">→</span>
                  </Link>
                </div>
              </div>
            </div>
          </div>

          <!-- Paling Sering Diunduh (Balancing Left Column) -->
          <div class="space-y-4 pt-2">
            <div class="flex items-center justify-between">
              <div>
                <span class="px-2.5 py-0.5 bg-primary-50 text-primary-700 dark:bg-primary-950/50 dark:text-primary-300 text-[9px] font-extrabold rounded-md uppercase tracking-wider border border-primary-200/50">
                  Paling Banyak Diunduh
                </span>
                <h3 class="text-xl font-black text-gray-900 dark:text-zinc-50 tracking-tight flex items-center gap-2 mt-1">
                  📥 Formulir &amp; Dokumen
                </h3>
              </div>
              <Link 
                :href="route('public.downloads.index')" 
                class="px-3.5 py-1.5 bg-primary-50 dark:bg-primary-950/40 hover:bg-primary-100 dark:hover:bg-primary-900/60 text-primary-700 dark:text-primary-300 border border-primary-200/60 dark:border-primary-800/50 rounded-xl text-xs font-black transition flex items-center gap-1.5 shadow-xs group"
              >
                <span>Lihat Semua Berkas</span>
                <ArrowRight class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" />
              </Link>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div v-if="safeDownloads.length === 0" class="col-span-2 py-8 text-center text-gray-400 text-xs bg-white dark:bg-zinc-900 rounded-3xl border border-gray-100 dark:border-zinc-800">
                Belum ada berkas unduhan terdaftar.
              </div>
              <a 
                v-for="doc in safeDownloads" 
                :key="doc.id"
                :href="doc.file_path ? doc.file_path : route('public.downloads.index')"
                target="_blank"
                class="bg-white dark:bg-zinc-900 border border-gray-100 dark:border-zinc-800/80 rounded-3xl p-5 shadow-sm hover:shadow-md hover:border-primary-200/60 dark:hover:border-primary-800/50 transition duration-200 flex items-center justify-between gap-3 group"
              >
                <div class="flex items-center gap-3.5 min-w-0 flex-1">
                  <div class="w-11 h-11 rounded-2xl bg-primary-50 text-primary-600 dark:bg-primary-950/50 dark:text-primary-400 flex items-center justify-center shrink-0 border border-primary-100 dark:border-primary-900/40 group-hover:bg-primary-600 group-hover:text-white dark:group-hover:bg-primary-500 transition duration-200 shadow-xs">
                    <FileText class="w-5 h-5" />
                  </div>
                  <div class="min-w-0 flex-1">
                    <h4 class="font-bold text-gray-900 dark:text-zinc-100 text-xs group-hover:text-primary-600 dark:group-hover:text-primary-400 transition leading-snug line-clamp-2">
                      {{ doc.title }}
                    </h4>
                    <div class="flex items-center gap-2 mt-1.5">
                      <span class="px-2 py-0.5 bg-gray-100 dark:bg-zinc-800 text-gray-600 dark:text-zinc-300 text-[9px] font-mono font-bold uppercase rounded-md border border-gray-200/60 dark:border-zinc-700/50">
                        {{ doc.file_type || 'PDF' }}
                      </span>
                      <span v-if="doc.download_count" class="text-[10px] text-gray-400 font-semibold">
                        {{ formatNumber(doc.download_count) }}x diunduh
                      </span>
                    </div>
                  </div>
                </div>
                <div class="w-9 h-9 rounded-2xl bg-gray-50 text-gray-500 dark:bg-zinc-800 dark:text-zinc-400 flex items-center justify-center group-hover:bg-primary-600 group-hover:text-white dark:group-hover:bg-primary-500 transition duration-200 shadow-xs shrink-0 border border-gray-200/60 dark:border-zinc-700/60">
                  <Download class="w-4 h-4" />
                </div>
              </a>
            </div>
          </div>
        </div>

        <!-- Quick Access Widgets: Complaints & IKM (Col Span 1) -->
        <div class="space-y-8 text-left">
          <!-- Public Complaint CTA -->
          <div class="bg-gradient-to-br from-primary-600 via-primary-700 to-indigo-800 text-white rounded-3xl p-6 shadow-md flex flex-col justify-between space-y-4">
            <div class="space-y-1.5">
              <span class="px-2.5 py-0.5 bg-white/20 backdrop-blur-xs text-[9px] font-extrabold uppercase rounded-md tracking-wider w-fit inline-block">
                Layanan Pengaduan
              </span>
              <h3 class="text-sm font-black tracking-tight pt-1">Aspirasi &amp; Pengaduan Rakyat (Lapor!)</h3>
              <p class="text-[10px] text-white/85 leading-relaxed font-medium">
                Sampaikan keluhan pelayanan KTP, KK, Akta, atau pungutan liar secara online &amp; anonim.
              </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1">
              <Link 
                :href="route('public.complaint.create')" 
                class="w-full text-center py-2.5 bg-amber-500 hover:bg-amber-400 active:scale-95 text-gray-950 text-xs font-black rounded-xl transition shadow-xs flex items-center justify-center gap-1"
              >
                <span>Ajukan Pengaduan</span>
                <span>→</span>
              </Link>
              <Link 
                :href="route('public.complaint.track')" 
                class="w-full text-center py-2.5 bg-white/15 hover:bg-white/25 active:scale-95 text-white text-xs font-extrabold rounded-xl transition border border-white/25 backdrop-blur-xs flex items-center justify-center gap-1.5"
              >
                <span>🔍 Lacak Tiket</span>
              </Link>
            </div>
          </div>

          <!-- Indeks Kepuasan Masyarakat (IKM) Widget Card -->
          <div v-if="ikmWidget" class="bg-white dark:bg-zinc-900 border border-gray-100 dark:border-zinc-800 rounded-3xl p-6 shadow-sm space-y-4">
            <div class="flex items-center justify-between gap-2 flex-wrap">
              <span 
                v-if="ikmWidget.survey_mechanism === 'panrb'" 
                class="px-2 py-0.5 bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300 border border-blue-200 dark:border-blue-900/50 text-[9px] font-black uppercase rounded tracking-wider flex items-center gap-1 shadow-xs"
              >
                <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-pulse"></span>
                SKM Online KemenPAN-RB
              </span>
              <span 
                v-else 
                class="px-2 py-0.5 bg-amber-50 text-amber-700 dark:bg-amber-950/50 dark:text-amber-300 border border-amber-200 dark:border-amber-900/40 text-[9px] font-black uppercase rounded tracking-wider"
              >
                Indeks Kepuasan Masyarakat
              </span>
              <span class="text-[10px] font-mono font-extrabold text-gray-400">Tahun {{ ikmWidget.year }}</span>
            </div>

            <!-- If Mechanism is PAN-RB -->
            <template v-if="ikmWidget.survey_mechanism === 'panrb'">
              <div v-if="ikmWidget.score > 0" class="flex items-center justify-between pt-1">
                <div>
                  <h4 class="text-xs font-extrabold text-gray-900 dark:text-zinc-50">{{ ikmWidget.period_title }}</h4>
                  <p class="text-[11px] font-semibold text-emerald-600 dark:text-emerald-400 mt-0.5">
                    Mutu {{ ikmWidget.category }} — {{ ikmWidget.category_label }}
                  </p>
                  <span class="text-[9px] text-blue-600 dark:text-blue-400 font-mono font-bold">Terintegrasi skm.go.id</span>
                </div>

                <div class="text-right shrink-0 ml-3">
                  <span class="text-3xl font-black text-blue-600 dark:text-blue-400 font-mono tracking-tight">{{ ikmWidget.score }}</span>
                  <span class="text-[9px] block text-gray-400 font-mono">Skala 25-100</span>
                </div>
              </div>

              <div v-else class="space-y-2 pt-1">
                <div class="flex items-center justify-between">
                  <h4 class="text-xs font-extrabold text-gray-900 dark:text-zinc-50">{{ ikmWidget.period_title }}</h4>
                  <span class="px-2 py-0.5 bg-amber-50 text-amber-700 dark:bg-amber-950/50 dark:text-amber-300 border border-amber-200 dark:border-amber-900/50 text-[9px] font-black uppercase rounded tracking-wider">
                    Survei Belum Tuntas
                  </span>
                </div>
                <div class="p-3 bg-blue-50/70 dark:bg-blue-950/40 rounded-2xl border border-blue-100 dark:border-blue-900/40 space-y-1">
                  <p class="text-[11px] font-bold text-blue-900 dark:text-blue-200 flex items-center gap-1.5">
                    <Globe class="w-3.5 h-3.5 text-blue-600 shrink-0" />
                    <span>Penilaian Berlangsung di KemenPAN-RB</span>
                  </p>
                  <p class="text-[10px] text-blue-800/80 dark:text-blue-300/80 leading-relaxed">
                    Nilai IKM belum terbit karena survei periode ini masih berjalan di portal Kementerian PAN-RB. Berikan opini &amp; penilaian Anda melalui tombol di bawah.
                  </p>
                </div>
              </div>

              <!-- Action buttons for PAN-RB -->
              <div class="space-y-2 pt-1">
                <a 
                  v-if="ikmWidget.external_survey_url"
                  :href="ikmWidget.external_survey_url" 
                  target="_blank" 
                  rel="noopener noreferrer" 
                  class="w-full py-2.5 px-4 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white text-xs font-black rounded-xl transition shadow-sm hover:shadow flex items-center justify-center gap-2 cursor-pointer text-center"
                >
                  <span>Beri Penilaian di SKM PAN-RB</span>
                  <ExternalLink class="w-3.5 h-3.5" />
                </a>

                <Link 
                  href="/layanan/survei" 
                  class="w-full block text-center py-2 bg-gray-50 dark:bg-zinc-800 hover:bg-gray-100 dark:hover:bg-zinc-700 text-gray-700 dark:text-zinc-300 text-[11px] font-extrabold rounded-xl transition border border-gray-200 dark:border-zinc-700"
                >
                  Informasi &amp; Mekanisme SKM →
                </Link>
              </div>
            </template>

            <!-- If Mechanism is Internal -->
            <template v-else>
              <div class="flex items-center justify-between pt-1">
                <div>
                  <h4 class="text-xs font-extrabold text-gray-900 dark:text-zinc-50">{{ ikmWidget.period_title }}</h4>
                  <p v-if="ikmWidget.score > 0" class="text-[11px] font-semibold text-emerald-600 dark:text-emerald-400 mt-0.5">
                    Mutu {{ ikmWidget.category }} — {{ ikmWidget.category_label }}
                  </p>
                  <p v-else class="text-[11px] font-semibold text-amber-600 dark:text-amber-400 mt-0.5">
                    {{ ikmWidget.category_label || 'Dalam Evaluasi' }}
                  </p>
                </div>

                <div class="text-right shrink-0 ml-3">
                  <span class="text-3xl font-black text-primary-600 dark:text-primary-400 font-mono tracking-tight">{{ ikmWidget.score }}</span>
                  <span class="text-[9px] block text-gray-400 font-mono">Skala 25-100</span>
                </div>
              </div>

              <Link 
                href="/layanan/survei" 
                class="w-full block text-center py-2.5 bg-gray-50 dark:bg-zinc-800 hover:bg-gray-100 dark:hover:bg-zinc-700 text-gray-900 dark:text-zinc-100 text-xs font-extrabold rounded-xl transition border border-gray-200 dark:border-zinc-700"
              >
                Lihat Detail Survei IKM →
              </Link>
            </template>
          </div>

          <!-- Dynamic Informasi Layanan Widget (Mobil Pelayanan & Bantuan Cepat) -->
          <InformasiLayananWidget />
        </div>
      </div>
    </div>

    <!-- Splash Screen Popup -->
    <SplashScreen v-if="splashScreen" :splash="splashScreen" :ikm-widget="ikmWidget" />
  </PublicLayout>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import InformasiLayananWidget from '@/Components/InformasiLayananWidget.vue';
import SplashScreen from '@/Components/SplashScreen.vue';
import { storageUrl } from '@/utils/storage';
import { Users, User, UserRound, Home as HomeIcon, Globe, ArrowUpRight, Monitor, Calendar, Download, FileText, ArrowRight, Ticket, CreditCard, Clock, ExternalLink, ArrowDownLeft, Printer, ShieldCheck, Check, Activity, Sparkles, AlertTriangle } from '@lucide/vue';

const props = defineProps({
  banners: [Array, Object],
  tickers: [Array, Object],
  popup: Object,
  recentNews: [Array, Object],
  innovations: [Array, Object],
  downloadShortcuts: [Array, Object],
  stats: Object,
  ikmWidget: Object,
  blankStock: Object,
  splashScreen: Object,
});

const safeBanners = computed(() => Array.isArray(props.banners) ? props.banners : []);
const safeTickers = computed(() => Array.isArray(props.tickers) ? props.tickers : []);
const safeNews = computed(() => Array.isArray(props.recentNews) ? props.recentNews : []);
const safeInnovations = computed(() => Array.isArray(props.innovations) ? props.innovations : []);
const safeDownloads = computed(() => Array.isArray(props.downloadShortcuts) ? props.downloadShortcuts : []);

const page = usePage();
const sanaiConfig = computed(() => {
  const ws = page.props.website_settings || {};
  return {
    sanai_name: ws.sanai_name || 'Layanan Online Dukcapil (SANAI)',
    sanai_url: ws.sanai_url || 'https://sanai-dukcapil.dompukab.go.id',
    sanai_description: ws.sanai_description || 'Urus dokumen kependudukan secara online dengan mudah, cepat, dan tanpa harus datang ke kantor.',
    sanai_button_label: ws.sanai_button_label || 'Buka SANAI Online',
    sanai_is_active: ws.sanai_is_active !== '0',
    sanai_open_new_tab: ws.sanai_open_new_tab !== '0',
    sanai_display_navbar: ws.sanai_display_navbar !== '0',
    sanai_display_homepage: ws.sanai_display_homepage !== '0',
    sanai_display_footer: ws.sanai_display_footer !== '0',
  };
});

const currentSlide = ref(0);
const popupOpen = ref(true);
let slideInterval = null;

const stripHtml = (html) => {
  if (!html) return '';
  return html.replace(/<[^>]*>?/gm, '').replace(/&nbsp;/g, ' ').trim();
};

const formatDate = (dateStr) => {
  if (!dateStr) return '';
  const d = new Date(dateStr);
  return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
};

const formatNumber = (num) => {
  return new Intl.NumberFormat('id-ID').format(num || 0);
};

const goToComplaints = () => {
  router.get(route('public.complaint.create'));
};

onMounted(() => {
  if (safeBanners.value.length > 1) {
    slideInterval = setInterval(() => {
      currentSlide.value = (currentSlide.value + 1) % safeBanners.value.length;
    }, 5000);
  }
});

onBeforeUnmount(() => {
  if (slideInterval) clearInterval(slideInterval);
});
</script>
