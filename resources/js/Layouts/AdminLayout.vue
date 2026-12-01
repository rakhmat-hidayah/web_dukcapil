<template>
  <div :class="{ 'dark': isDark }" class="min-h-screen bg-gray-50 dark:bg-zinc-950 text-gray-900 dark:text-zinc-50 flex transition-colors duration-200">
    <!-- Mobile Backdrop Overlay -->
    <div 
      v-if="sidebarOpen" 
      @click="sidebarOpen = false" 
      class="fixed inset-0 bg-black/50 z-20 md:hidden transition-opacity"
    ></div>

    <!-- Sidebar for Desktop -->
    <aside 
      class="fixed inset-y-0 left-0 bg-white dark:bg-zinc-900 border-r border-gray-100 dark:border-zinc-800 z-30 transition-all duration-300 flex flex-col"
      :class="[
        sidebarOpen 
          ? 'translate-x-0 w-64' 
          : '-translate-x-full md:translate-x-0 md:w-20'
      ]"
    >
      <!-- Sidebar Header -->
      <div class="h-16 flex items-center justify-between px-4 border-b border-gray-100 dark:border-zinc-800 overflow-hidden">
        <div class="flex items-center gap-2.5 px-2 py-1 rounded-xl dark:bg-white/95 dark:shadow-sm">
          <img src="/img/logo-dompu.png" @error="$event.target.src = '/images/logo-dompu.png'" alt="Logo Dompu" style="height: 40px; max-height: 40px; width: auto; object-fit: contain;" class="h-10 w-auto object-contain shrink-0" />
          <img v-if="sidebarOpen" src="/img/logo-dukcapil.png" @error="$event.target.src = '/images/logo-dukcapil.png'" alt="Logo Dukcapil" style="height: 36px; max-height: 36px; width: auto; object-fit: contain;" class="h-9 w-auto object-contain shrink-0" />
        </div>
        <button 
          @click="toggleSidebar"
          class="p-1 hover:bg-gray-50 dark:hover:bg-zinc-800 rounded-lg text-gray-400 hover:text-gray-600 dark:hover:text-zinc-200 hidden md:block"
        >
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12" />
          </svg>
        </button>
      </div>

      <!-- Navigation links -->
      <nav ref="sidebarNavRef" @scroll="handleSidebarScroll" class="flex-1 overflow-y-auto p-4 space-y-6 scrollbar-thin">
        <div v-for="(group, gIdx) in filteredMenuGroups" :key="gIdx" class="space-y-1">
          <p v-if="sidebarOpen" class="px-3 text-[10px] font-bold uppercase tracking-wider text-gray-400 dark:text-zinc-500 mb-2">
            {{ group.title }}
          </p>
          <div class="space-y-1">
            <Link 
              v-for="(item, iIdx) in group.items" 
              :key="iIdx"
              :href="item.url || safeRoute(item.route)"
              preserve-scroll
              class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 group"
              :class="[
                isActiveRoute(item) 
                  ? 'bg-primary-50 dark:bg-primary-950/40 text-primary-600 dark:text-primary-400 font-bold' 
                  : 'text-gray-500 hover:text-gray-900 dark:text-zinc-400 dark:hover:text-zinc-100 hover:bg-gray-50 dark:hover:bg-zinc-800/50'
              ]"
              :title="item.label"
            >
              <component :is="item.icon" class="w-5 h-5 shrink-0" />
              <span v-if="sidebarOpen" class="whitespace-nowrap transition-opacity duration-300 flex-1 min-w-0 truncate">
                {{ item.label }}
              </span>
              <!-- Realtime Count Badge when sidebar is open -->
              <span
                v-if="sidebarOpen && getItemBadge(item) > 0"
                class="ml-auto inline-flex items-center justify-center px-2 py-0.5 text-[10px] font-black rounded-full bg-rose-500 text-white shadow-xs animate-pulse shrink-0"
              >
                {{ getItemBadge(item) }}
              </span>
              <!-- Dot Indicator when sidebar is collapsed -->
              <span
                v-else-if="!sidebarOpen && getItemBadge(item) > 0"
                class="absolute top-2 right-2 w-2.5 h-2.5 bg-rose-500 rounded-full ring-2 ring-white dark:ring-zinc-900 animate-pulse"
              ></span>
            </Link>
          </div>
        </div>
      </nav>

      <!-- Sidebar Footer -->
      <div class="p-4 border-t border-gray-100 dark:border-zinc-800 flex items-center justify-between gap-3 overflow-hidden">
        <Link
          :href="route('admin.security.index')"
          class="flex items-center gap-3 min-w-0 group hover:opacity-80 transition cursor-pointer"
          title="Kelola Keamanan Akun & 2FA"
        >
          <div class="w-9 h-9 bg-primary-600 rounded-full flex items-center justify-center text-white font-bold shrink-0 shadow-sm group-hover:scale-105 transition-transform">
            {{ $page.props.auth?.user ? $page.props.auth.user.name.charAt(0) : 'A' }}
          </div>
          <div v-if="sidebarOpen" class="min-w-0 text-left">
            <p class="text-xs font-semibold text-gray-800 dark:text-zinc-200 truncate group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors">
              {{ $page.props.auth?.user ? $page.props.auth.user.name : 'Administrator' }}
            </p>
            <p class="text-[10px] text-gray-400 dark:text-zinc-500 truncate flex items-center gap-1">
              <span>{{ $page.props.auth?.roles?.[0] || 'Operator' }}</span>
              <span class="text-zinc-300 dark:text-zinc-700">•</span>
              <span class="text-blue-500 font-semibold underline">2FA</span>
            </p>
          </div>
        </Link>
        <Link 
          v-if="sidebarOpen"
          :href="route('admin.logout')" 
          method="post" 
          as="button"
          class="p-2 hover:bg-red-50 dark:hover:bg-red-950/20 text-red-500 hover:text-red-600 dark:hover:text-red-400 rounded-xl transition"
          title="Keluar (Logout)"
        >
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
          </svg>
        </Link>
      </div>
    </aside>

    <!-- Main Wrapper -->
    <div 
      class="flex-1 flex flex-col min-w-0 transition-all duration-300 pl-0"
      :class="[sidebarOpen ? 'md:pl-64' : 'md:pl-20']"
    >
      <!-- Top navbar -->
      <header class="h-16 bg-white dark:bg-zinc-900 border-b border-gray-100 dark:border-zinc-800 flex items-center justify-between px-6 sticky top-0 z-20">
        <!-- Toggle button mobile -->
        <button 
          @click="toggleSidebar"
          class="p-2 hover:bg-gray-50 dark:hover:bg-zinc-800 rounded-xl text-gray-500 dark:text-zinc-400 md:hidden"
        >
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
          </svg>
        </button>

        <div class="hidden md:flex items-center gap-2 text-xs text-gray-400">
          <span class="font-medium text-gray-500 dark:text-zinc-400">Portal CMS</span>
          <span>/</span>
          <span class="font-semibold text-primary-600 dark:text-primary-400 capitalize">
            {{ activePageName }}
          </span>
        </div>

        <!-- Right Side: User Menu & Notification -->
        <div class="flex items-center gap-3">
          <!-- Notification Bell -->
          <div class="relative">
            <button 
              @click="toggleNotifications"
              class="p-2 hover:bg-gray-50 dark:hover:bg-zinc-800 rounded-xl text-gray-400 hover:text-gray-600 dark:hover:text-zinc-200 relative transition cursor-pointer"
              title="Notifikasi & Antrian Butuh Verifikasi"
            >
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
              </svg>
              <!-- Total Notification & Verification Badge -->
              <span 
                v-if="totalNotificationCount > 0" 
                class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 bg-rose-600 text-white text-[10px] font-black rounded-full flex items-center justify-center ring-2 ring-white dark:ring-zinc-900 shadow-sm animate-pulse"
              >
                {{ totalNotificationCount > 99 ? '99+' : totalNotificationCount }}
              </span>
            </button>

            <!-- Backdrop to close dropdown on click outside -->
            <div 
              v-if="notificationsOpen"
              class="fixed inset-0 z-30"
              @click="notificationsOpen = false"
            ></div>

            <!-- Notifications Dropdown -->
            <div 
              v-if="notificationsOpen"
              class="absolute right-0 mt-3 w-84 sm:w-96 bg-white dark:bg-zinc-900 border border-gray-100 dark:border-zinc-800 rounded-2xl shadow-2xl overflow-hidden z-40 animate-in fade-in duration-150"
            >
              <div class="px-4 py-3 border-b border-gray-100 dark:border-zinc-800 flex justify-between items-center bg-slate-50/50 dark:bg-zinc-850/50">
                <div class="flex items-center gap-2">
                  <span class="font-black text-xs text-slate-800 dark:text-zinc-100">Pusat Notifikasi</span>
                  <span 
                    v-if="totalNotificationCount > 0" 
                    class="px-2 py-0.5 rounded-full text-[10px] font-black bg-rose-500 text-white"
                  >
                    {{ totalNotificationCount }}
                  </span>
                </div>
                <button 
                  v-if="unreadCount > 0"
                  @click="markAllRead" 
                  class="text-[10px] text-primary-600 dark:text-primary-400 font-semibold hover:underline cursor-pointer"
                >
                  Tandai semua dibaca
                </button>
              </div>

              <!-- NOTIFIKASI KHUSUS: ANTRIAN BUTUH VERIFIKASI OPERATOR -->
              <div class="p-3 border-b border-slate-100 dark:border-zinc-800 bg-gradient-to-b from-blue-50/40 to-transparent dark:from-blue-950/20">
                <div class="flex items-center justify-between mb-2 px-1">
                  <div class="flex items-center gap-1.5">
                    <span 
                      class="w-2 h-2 rounded-full" 
                      :class="pendingVerifications.total > 0 ? 'bg-rose-500 animate-ping' : 'bg-emerald-500'"
                    ></span>
                    <span class="font-black text-[11px] text-slate-800 dark:text-zinc-200 uppercase tracking-wider">
                      Antrian Butuh Verifikasi
                    </span>
                  </div>
                  <span 
                    class="text-[9.5px] font-black px-2 py-0.5 rounded-full"
                    :class="pendingVerifications.total > 0 ? 'bg-rose-100 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300' : 'bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300'"
                  >
                    {{ pendingVerifications.total > 0 ? `${pendingVerifications.total} Perlu Aksi` : 'Semua Selesai' }}
                  </span>
                </div>

                <div class="space-y-1.5">
                  <!-- Item 1: Verifikasi Pendaftar Baru -->
                  <Link
                    :href="route('admin.queue.applicants.index', { identity_status: 'PENDING' })"
                    @click="notificationsOpen = false"
                    class="flex items-center justify-between p-2.5 rounded-xl transition group border cursor-pointer"
                    :class="pendingVerifications.applicants_count > 0 ? 'bg-amber-500/10 hover:bg-amber-500/20 border-amber-300/80 dark:border-amber-700/60' : 'bg-white dark:bg-zinc-900 hover:bg-gray-50 dark:hover:bg-zinc-800 border-slate-200/60 dark:border-zinc-800'"
                  >
                    <div class="flex items-center gap-2.5 min-w-0">
                      <div 
                        class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 shadow-xs" 
                        :class="pendingVerifications.applicants_count > 0 ? 'bg-amber-500 text-white' : 'bg-slate-100 dark:bg-zinc-800 text-slate-400'"
                      >
                        <UserCheck class="w-4 h-4" />
                      </div>
                      <div class="min-w-0 text-left">
                        <p class="text-xs font-bold text-slate-900 dark:text-white truncate">
                          Verifikasi Pendaftar Baru
                        </p>
                        <p class="text-[10px] text-slate-500 dark:text-slate-400 truncate">
                          {{ pendingVerifications.applicants_count > 0 ? `${pendingVerifications.applicants_count} akun pendaftar menunggu validasi NIK` : 'Tidak ada akun menunggu verifikasi' }}
                        </p>
                      </div>
                    </div>
                    <span 
                      v-if="pendingVerifications.applicants_count > 0"
                      class="shrink-0 ml-2 px-2 py-0.5 rounded-full text-[10px] font-black bg-amber-500 text-white shadow-xs animate-pulse"
                    >
                      {{ pendingVerifications.applicants_count }}
                    </span>
                    <span v-else class="text-[11px] text-emerald-600 dark:text-emerald-400 font-bold shrink-0">✓</span>
                  </Link>

                  <!-- Item 2: Permohonan KTP El -->
                  <Link
                    :href="route('admin.queue.applications.index', { status: 'SUBMITTED' })"
                    @click="notificationsOpen = false"
                    class="flex items-center justify-between p-2.5 rounded-xl transition group border cursor-pointer"
                    :class="pendingVerifications.applications_count > 0 ? 'bg-blue-500/10 hover:bg-blue-500/20 border-blue-300/80 dark:border-blue-700/60' : 'bg-white dark:bg-zinc-900 hover:bg-gray-50 dark:hover:bg-zinc-800 border-slate-200/60 dark:border-zinc-800'"
                  >
                    <div class="flex items-center gap-2.5 min-w-0">
                      <div 
                        class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 shadow-xs" 
                        :class="pendingVerifications.applications_count > 0 ? 'bg-blue-600 text-white' : 'bg-slate-100 dark:bg-zinc-800 text-slate-400'"
                      >
                        <FileCheck class="w-4 h-4" />
                      </div>
                      <div class="min-w-0 text-left">
                        <p class="text-xs font-bold text-slate-900 dark:text-white truncate">
                          Permohonan KTP El
                        </p>
                        <p class="text-[10px] text-slate-500 dark:text-slate-400 truncate">
                          {{ pendingVerifications.applications_count > 0 ? `${pendingVerifications.applications_count} permohonan online menunggu verifikasi berkas` : 'Semua berkas telah diverifikasi' }}
                        </p>
                      </div>
                    </div>
                    <span 
                      v-if="pendingVerifications.applications_count > 0"
                      class="shrink-0 ml-2 px-2 py-0.5 rounded-full text-[10px] font-black bg-blue-600 text-white shadow-xs animate-pulse"
                    >
                      {{ pendingVerifications.applications_count }}
                    </span>
                    <span v-else class="text-[11px] text-emerald-600 dark:text-emerald-400 font-bold shrink-0">✓</span>
                  </Link>
                </div>
              </div>

              <!-- Daftar Notifikasi Umum -->
              <div class="px-4 py-2 border-b border-gray-100 dark:border-zinc-800 flex justify-between items-center bg-slate-50/30 dark:bg-zinc-800/20">
                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Aktivitas Sistem & Pesan</span>
              </div>
              <div class="max-h-48 overflow-y-auto divide-y divide-gray-50 dark:divide-zinc-800">
                <div v-if="notifications.length === 0" class="p-4 text-center text-xs text-gray-400">
                  Tidak ada pesan notifikasi baru
                </div>
                <div 
                  v-for="notif in notifications" 
                  :key="notif.id" 
                  @click="readAndRedirect(notif)"
                  class="p-3 hover:bg-gray-50 dark:hover:bg-zinc-800/50 flex gap-3 transition cursor-pointer"
                >
                  <div class="shrink-0 w-2 h-2 bg-primary-500 rounded-full mt-2" v-if="!notif.read_at"></div>
                  <div class="text-left flex-1 min-w-0">
                    <p class="text-xs font-semibold text-gray-700 dark:text-zinc-200 truncate">
                      {{ notif.data.title }}
                    </p>
                    <p class="text-[10px] text-gray-500 dark:text-zinc-400 mt-0.5 line-clamp-2">
                      {{ notif.data.message }}
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Dark mode toggle -->
          <button 
            @click="toggleDark" 
            class="p-2 hover:bg-gray-50 dark:hover:bg-zinc-800 rounded-xl text-gray-400 hover:text-gray-600 dark:hover:text-zinc-200 transition"
            title="Ganti Mode Gelap/Terang"
          >
            <svg v-if="isDark" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
            </svg>
            <svg v-else xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
            </svg>
          </button>
        </div>
      </header>

      <!-- Maintenance Mode Warning Banner in Admin CMS -->
      <div
        v-if="$page.props.queue_maintenance?.is_active"
        class="bg-amber-500 text-slate-950 px-4 sm:px-6 py-2.5 text-xs font-bold flex flex-col sm:flex-row sm:items-center justify-between gap-2 sm:gap-3 shadow-md border-b border-amber-600"
      >
        <div class="flex items-center gap-2 min-w-0">
          <svg class="w-4 h-4 text-slate-950 shrink-0 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
          <span class="leading-snug">PERINGATAN: Mode Pemeliharaan Layanan Online KTP-el sedang <strong>AKTIF</strong>. Pendaftaran online publik saat ini ditutup sementara.</span>
        </div>
        <Link
          :href="route('admin.queue.settings.index')"
          class="shrink-0 self-start sm:self-auto px-3 py-1 bg-slate-950 hover:bg-slate-800 text-white rounded-lg text-[11px] font-bold transition shadow-xs"
        >
          Kelola Pengaturan &rarr;
        </Link>
      </div>

      <!-- Main Content Area -->
      <main class="flex-1 p-2 sm:p-3 md:p-4">
        <slot />
      </main>
    </div>

    <!-- Toast Notification Banner -->
    <transition name="slide-fade">
      <div 
        v-if="toast" 
        class="fixed bottom-5 right-5 z-50 flex items-center gap-3 px-4 py-3.5 rounded-2xl shadow-xl border text-sm max-w-sm transition-all"
        :class="[
          toast.type === 'success' 
            ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300 border-emerald-100 dark:border-emerald-900' 
            : 'bg-red-50 dark:bg-red-950/60 text-red-800 dark:text-red-300 border-red-100 dark:border-red-900'
        ]"
      >
        <div class="shrink-0">
          <svg v-if="toast.type === 'success'" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 text-emerald-500">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
          </svg>
          <svg v-else xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 text-red-500">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
          </svg>
        </div>
        <p class="font-medium text-xs leading-relaxed">{{ toast.message }}</p>
      </div>
    </transition>

    <!-- Idle Timeout Warning Modal (14th Minute Inactivity Alert) -->
    <Teleport to="body">
      <transition
        enter-active-class="transition duration-200 ease-out"
        enter-from-class="opacity-0 scale-95"
        enter-to-class="opacity-100 scale-100"
        leave-active-class="transition duration-150 ease-in"
        leave-from-class="opacity-100 scale-100"
        leave-to-class="opacity-0 scale-95"
      >
        <div
          v-if="showTimeoutWarning"
          class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-sm"
        >
          <div class="relative w-full max-w-md p-6 bg-white dark:bg-slate-900 rounded-3xl shadow-2xl border border-amber-500/30 text-center space-y-4">
            <div class="w-16 h-16 mx-auto rounded-full bg-amber-500/10 dark:bg-amber-500/20 flex items-center justify-center text-amber-500 ring-8 ring-amber-500/10 animate-pulse">
              <Clock class="w-8 h-8" />
            </div>

            <div class="space-y-2">
              <h3 class="text-lg font-bold text-slate-800 dark:text-white">
                Peringatan Sesi Tidak Aktif
              </h3>
              <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                Tidak ada aktivitas selama <strong class="font-semibold text-slate-900 dark:text-white">14 menit</strong>. Demi keamanan data sistem kependudukan Disdukcapil, sesi akun Anda akan otomatis ditutup dalam:
              </p>
              <div class="inline-flex items-center justify-center px-4 py-2 bg-amber-50 dark:bg-amber-950/50 border border-amber-200 dark:border-amber-800 rounded-2xl">
                <span class="text-2xl font-black font-mono tracking-wider text-amber-600 dark:text-amber-400">
                  {{ formatCountdown(countdownSeconds) }}
                </span>
              </div>
            </div>

            <p class="text-[11px] text-slate-600 dark:text-slate-300">
              Klik tombol di bawah jika Anda masih bekerja untuk melanjutkan sesi Anda.
            </p>

            <div class="pt-2 flex flex-col sm:flex-row gap-2.5 justify-center">
              <button
                type="button"
                @click="extendSession"
                :disabled="isExtending"
                class="w-full sm:w-auto px-5 py-2.5 bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white text-xs font-bold rounded-xl transition shadow-md shadow-blue-500/20 focus:outline-none focus:ring-2 focus:ring-blue-500"
              >
                <span v-if="isExtending">Menghubungkan...</span>
                <span v-else>Tetap Masuk (Lanjutkan Sesi)</span>
              </button>
              <button
                type="button"
                @click="logoutDueToInactivity"
                class="w-full sm:w-auto px-4 py-2.5 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 text-xs font-semibold rounded-xl transition focus:outline-none"
              >
                Logout Sekarang
              </button>
            </div>
          </div>
        </div>
      </transition>
    </Teleport>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted, onUnmounted, nextTick } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';
usePage;
import axios from 'axios';
import { 
  LayoutDashboard, FileText, BellRing, ClipboardList, 
  FolderLock, Image, LibraryBig, Milestone, ShieldAlert, Globe, MapPin,
  Settings, UsersRound, Users, Network, Palette, BarChart3, Radio, Activity, Sliders,
  Map, BarChart2, DatabaseZap, MessageSquareWarning, ShieldCheck, ArrowDownUp, HelpCircle, Bell,
  FileCheck, CalendarDays, UserCheck, Clock, CheckCircle2, History, AlertTriangle, PackageCheck,
  FolderArchive, HardDrive, FileArchive, Inbox, Layers, FileSpreadsheet, CreditCard
} from '@lucide/vue';

const page = usePage();

// 15-Minute Inactivity Auto-Logout Logic
const IDLE_TIMEOUT_MS = 15 * 60 * 1000; // 15 menit (900.000 ms)
const WARNING_BEFORE_MS = 60 * 1000;    // Peringatan 1 menit terakhir (menit ke-14)
const showTimeoutWarning = ref(false);
const countdownSeconds = ref(60);
const isExtending = ref(false);
let idleTimer = null;
let lastRecordedTime = 0;
let removeNavListener = null;
const activityEvents = ['mousemove', 'mousedown', 'keydown', 'scroll', 'touchstart', 'click'];

const formatCountdown = (seconds) => {
  const m = Math.floor(seconds / 60);
  const s = seconds % 60;
  return `${m}:${s < 10 ? '0' : ''}${s}`;
};

const recordActivity = () => {
  if (!showTimeoutWarning.value) {
    const now = Date.now();
    // Throttle writing to localStorage to prevent high I/O on rapid events (e.g. mousemove)
    if (now - lastRecordedTime > 2000) {
      lastRecordedTime = now;
      try {
        localStorage.setItem('admin_last_activity_time', now.toString());
      } catch (e) {}
    }
  }
};

const extendSession = async () => {
  if (isExtending.value) return;
  isExtending.value = true;
  try {
    await axios.post(route('admin.keep-alive'));
    const now = Date.now();
    lastRecordedTime = now;
    try {
      localStorage.setItem('admin_last_activity_time', now.toString());
    } catch (e) {}
    showTimeoutWarning.value = false;
    countdownSeconds.value = 60;
  } catch (err) {
    console.error('Gagal memperpanjang sesi:', err);
    if (err.response && err.response.status === 401) {
      logoutDueToInactivity();
    }
  } finally {
    isExtending.value = false;
  }
};

const logoutDueToInactivity = () => {
  showTimeoutWarning.value = false;
  try {
    localStorage.removeItem('admin_last_activity_time');
  } catch (e) {}
  router.post(route('admin.logout'), {}, {
    onFinish: () => {
      window.location.href = route('admin.login', { timeout: 1 });
    }
  });
};

const checkIdleStatus = () => {
  if (!page.props.auth?.user) return;

  const now = Date.now();
  let rawLastActivity = null;
  try {
    rawLastActivity = localStorage.getItem('admin_last_activity_time');
  } catch (e) {}

  // If no timestamp yet, initialize it with current time and skip timeout check
  if (!rawLastActivity) {
    lastRecordedTime = now;
    try {
      localStorage.setItem('admin_last_activity_time', now.toString());
    } catch (e) {}
    return;
  }

  const lastActivity = parseInt(rawLastActivity, 10);
  // If invalid or in future, correct it
  if (isNaN(lastActivity) || lastActivity > now) {
    lastRecordedTime = now;
    try {
      localStorage.setItem('admin_last_activity_time', now.toString());
    } catch (e) {}
    return;
  }

  const elapsed = now - lastActivity;

  if (elapsed >= IDLE_TIMEOUT_MS) {
    logoutDueToInactivity();
    return;
  }

  const remainingMs = IDLE_TIMEOUT_MS - elapsed;
  if (remainingMs <= WARNING_BEFORE_MS) {
    showTimeoutWarning.value = true;
    countdownSeconds.value = Math.max(1, Math.ceil(remainingMs / 1000));
  } else {
    showTimeoutWarning.value = false;
    countdownSeconds.value = 60;
  }
};

const handleStorageEvent = (event) => {
  if (event.key === 'admin_last_activity_time') {
    checkIdleStatus();
  }
};

// Sidebar state
const sidebarOpen = ref(true);
const toggleSidebar = () => {
  sidebarOpen.value = !sidebarOpen.value;
  localStorage.setItem('admin-sidebar-open', sidebarOpen.value ? 'true' : 'false');
};

// Dark mode state
const isDark = ref(false);
const toggleDark = () => {
  isDark.value = !isDark.value;
  if (isDark.value) {
    document.documentElement.classList.add('dark');
    localStorage.setItem('dark-mode', 'true');
  } else {
    document.documentElement.classList.remove('dark');
    localStorage.setItem('dark-mode', 'false');
  }
};

// Notifications & Pending Verification State
const notificationsOpen = ref(false);
const notifications = ref([]);
const unreadCount = ref(0);
let verificationPollTimer = null;

const pendingVerifications = ref({
  applicants_count: page.props.pending_verifications?.applicants_count || 0,
  applications_count: page.props.pending_verifications?.applications_count || 0,
  total: page.props.pending_verifications?.total || 0,
});

const previousPendingTotal = ref(pendingVerifications.value.total || 0);

watch(() => page.props.pending_verifications, (val) => {
  if (val) {
    pendingVerifications.value = {
      applicants_count: val.applicants_count || 0,
      applications_count: val.applications_count || 0,
      total: val.total || 0,
    };
    previousPendingTotal.value = val.total || 0;
  }
}, { deep: true, immediate: true });

const totalNotificationCount = computed(() => {
  return (unreadCount.value || 0) + (pendingVerifications.value.total || 0);
});

const getItemBadge = (item) => {
  if (item.route === 'admin.queue.applicants.index') {
    return pendingVerifications.value.applicants_count || 0;
  }
  if (item.route === 'admin.queue.applications.index') {
    return pendingVerifications.value.applications_count || 0;
  }
  return 0;
};

// Web Audio API chime tone for instant officer alert
const playNotificationChime = () => {
  try {
    const AudioContextClass = window.AudioContext || window.webkitAudioContext;
    if (!AudioContextClass) return;
    const ctx = new AudioContextClass();
    const osc = ctx.createOscillator();
    const gain = ctx.createGain();
    osc.type = 'sine';
    osc.connect(gain);
    gain.connect(ctx.destination);
    
    // Tone 1: 587.33 Hz (D5)
    osc.frequency.setValueAtTime(587.33, ctx.currentTime);
    // Tone 2: 880 Hz (A5)
    osc.frequency.setValueAtTime(880, ctx.currentTime + 0.12);
    
    gain.gain.setValueAtTime(0.12, ctx.currentTime);
    gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.38);
    
    osc.start(ctx.currentTime);
    osc.stop(ctx.currentTime + 0.38);
  } catch (e) {
    // Audio autoplay fallback
  }
};

const toggleNotifications = () => {
  notificationsOpen.value = !notificationsOpen.value;
};

const fetchNotifications = async (isBackgroundPoll = false) => {
  try {
    const res = await axios.get(route('admin.notifications.index'));
    notifications.value = res.data.notifications || [];
    unreadCount.value = res.data.unreadCount || 0;

    if (res.data.pending_verifications) {
      const newTotal = res.data.pending_verifications.total || 0;

      if (isBackgroundPoll && newTotal > previousPendingTotal.value) {
        playNotificationChime();
        showToast(
          `🔔 Antrian Baru: Ada ${newTotal} antrian yang membutuhkan verifikasi petugas!`,
          'info'
        );
      }

      previousPendingTotal.value = newTotal;
      pendingVerifications.value = res.data.pending_verifications;
    }
  } catch (err) {
    console.error('Failed to fetch notifications', err);
  }
};

const markAllRead = async () => {
  try {
    await axios.post(route('admin.notifications.read-all'));
    fetchNotifications();
  } catch (err) {
    console.error('Failed to mark notifications read', err);
  }
};

const readAndRedirect = async (notif) => {
  try {
    if (!notif.read_at) {
      await axios.post(route('admin.notifications.read', notif.id));
    }
    notificationsOpen.value = false;
    fetchNotifications();
    
    if (notif.data.url) {
      router.visit(notif.data.url);
    }
  } catch (err) {
    console.error('Failed to read notification', err);
  }
};

// Toasts state
const toast = ref(null);

watch(() => page.props.flash, (newFlash) => {
  if (newFlash?.success) {
    showToast(newFlash.success, 'success');
  } else if (newFlash?.error) {
    showToast(newFlash.error, 'error');
  }
}, { immediate: true, deep: true });

const showToast = (message, type) => {
  toast.value = { message, type };
  setTimeout(() => {
    toast.value = null;
  }, 4000);
};

// Sidebar Nav Menu Mapping
const menuGroups = [
  {
    title: 'Dashboard',
    items: [
      { label: 'Ikhtisar', route: 'admin.dashboard', icon: LayoutDashboard },
    ]
  },
  {
    title: 'Profil Instansi (CMS)',
    items: [
      { label: 'Dashboard Profil', route: 'admin.profile.dashboard', icon: LayoutDashboard },
      { label: 'Penyusun Halaman Profil', route: 'admin.profile.builder', icon: FileText },
      { label: 'Direktori Pejabat & Pegawai', route: 'admin.profile.officials.index', icon: Users },
      { label: 'Editor Struktur Organisasi', route: 'admin.profile.org-chart.index', icon: Network },
    ]
  },
  {
    title: 'Konten & Media',
    items: [
      { label: 'Manajer Berkas & Media', route: 'admin.files.index', icon: FolderLock },
      { label: 'Menu Navigasi', route: 'admin.menus.index', icon: Radio },
      { label: 'Halaman Dinamis', route: 'admin.pages.index', icon: FileText },
      { label: 'Berita & Artikel', route: 'admin.news.index', icon: LibraryBig },
      { label: 'Pengumuman', route: 'admin.announcements.index', icon: BellRing },
      { label: 'Banner Slider', route: 'admin.banners.index', icon: Image },
      { label: 'Splash Screen', route: 'admin.splash-screens.index', icon: Layers },
      { label: 'Galeri Foto & Video', route: 'admin.gallery.index', icon: LibraryBig },
    ]
  },
  {
    title: 'Layanan Publik',
    items: [
      { label: 'Survei Kepuasan (IKM)', route: 'admin.surveys.index', icon: BarChart2 },
      { label: 'Daftar Pengaduan', route: 'admin.complaints.index', icon: MessageSquareWarning },
      { label: 'Kategori Pengaduan', route: 'admin.complaints.categories', icon: ClipboardList },
      { label: 'Persyaratan Layanan', route: 'admin.service-requirements.index', icon: FileText },
      { label: 'Inovasi Pelayanan', route: 'admin.innovations.index', icon: DatabaseZap },
      { label: 'Informasi Layanan (CMS)', route: 'admin.informasi-layanan.index', icon: HelpCircle },
      { label: 'Pusat Unduhan', route: 'admin.downloads.index', icon: Milestone },
      { label: 'Tanya Jawab (FAQ)', route: 'admin.faqs.index', icon: ClipboardList },
    ]
  },
  {
    title: 'Antrian Online KTP-el',
    items: [
      { label: 'Dashboard Antrian', route: 'admin.queue.dashboard', icon: LayoutDashboard },
      { label: 'Verifikasi Pendaftar Baru', route: 'admin.queue.applicants.index', icon: UserCheck },
      { label: 'Permohonan KTP El', route: 'admin.queue.applications.index', icon: FileCheck },
      { label: 'Jenis Layanan KTP-el', route: 'admin.queue.service-types.index', icon: FileText },
      { label: 'Jadwal & Kuota', route: 'admin.queue.schedules.index', icon: CalendarDays },
      { label: 'Pengaturan Antrian', route: 'admin.queue.settings.index', icon: Settings },
    ]
  },
  {
    title: 'Serah Terima KTP-el',
    items: [
      { label: 'Dashboard Serah Terima', route: 'admin.handover.dashboard', url: '/admin/handover/dashboard', icon: LayoutDashboard },
      { label: 'Permohonan KTP El', route: 'admin.handover.registrations', url: '/admin/handover/registrations', icon: UserCheck },
      { label: 'Menunggu Ketersediaan KTP-el', route: 'admin.handover.pending', url: '/admin/handover/pending', icon: Clock },
      { label: 'Siap Diambil', route: 'admin.handover.ready', url: '/admin/handover/ready', icon: CheckCircle2 },
      { label: 'Riwayat Penyerahan', route: 'admin.handover.history', url: '/admin/handover/history', icon: History },
      { label: 'Kendala Pengambilan', route: 'admin.handover.exceptions', url: '/admin/handover/exceptions', icon: AlertTriangle },
    ]
  },
  {
    title: 'Persediaan Blangko KTP-el',
    items: [
      { label: 'Dashboard Persediaan', route: 'admin.blank-stocks.dashboard', icon: LayoutDashboard },
      { label: 'Penerimaan Blangko', route: 'admin.blank-stocks.receipts.index', icon: Inbox },
      { label: 'Laporan Penggunaan', route: 'admin.blank-stocks.usage.index', icon: ClipboardList },
      { label: 'Kartu Persediaan', route: 'admin.blank-stocks.ledger.index', icon: History },
      { label: 'Stok Opname Fisik', route: 'admin.blank-stocks.opname.index', icon: PackageCheck },
      { label: 'Penyesuaian & Koreksi', route: 'admin.blank-stocks.adjustments.index', icon: Layers },
      { label: 'Laporan & Rekapitulasi', route: 'admin.blank-stocks.reports.index', icon: FileSpreadsheet },
      { label: 'Pengaturan Batas Stok', route: 'admin.blank-stocks.settings.index', icon: Settings },
    ]
  },
  {
    title: 'Pengarsipan',
    items: [
      { label: 'Dashboard Pengarsipan', route: 'admin.archive.dashboard', icon: LayoutDashboard },
      { label: 'Permohonan Siap Diarsipkan', route: 'admin.archive.ready-applications', icon: FileCheck },
      { label: 'Paket Arsip ZIP', route: 'admin.archive.packages.index', icon: FolderArchive },
      { label: 'Riwayat Pengarsipan', route: 'admin.archive.history', icon: History },
      { label: 'Status Penyimpanan Permanen', route: 'admin.archive.permanent-storage', icon: HardDrive },
      { label: 'Pengaturan Pengarsipan', route: 'admin.archive.settings.index', icon: Settings },
    ]
  },
  {
    title: 'Layanan PPID',
    items: [
      { label: 'Halaman Statis PPID', route: 'admin.ppid.pages.index', icon: FileText },
      { label: 'Dokumen Publik PPID', route: 'admin.ppid.documents.index', icon: ShieldCheck },
      { label: 'Permohonan Informasi', route: 'admin.ppid.requests.index', icon: MessageSquareWarning },
    ]
  },
  {
    title: 'Demografi',
    items: [
      { label: 'Hierarki Wilayah', route: 'admin.demographics.hierarchy', icon: Map },
      { label: 'Dataset Kependudukan', route: 'admin.demographics.datasets', icon: DatabaseZap },
      { label: 'Dashboard Statistik', route: 'admin.demographics.dashboard', icon: BarChart2 },
    ]
  },
  {
    title: 'Pengaturan Akun',
    items: [
      { label: 'Keamanan Akun (2FA)', route: 'admin.security.index', icon: ShieldCheck },
    ]
  },
  {
    title: 'Analitik & Pengunjung',
    items: [
      { label: 'Analisis Pengunjung', route: 'admin.visitor-analytics.index', icon: Activity },
      { label: 'Retensi & Pembersihan Data', route: 'admin.visitor-analytics-retention.index', icon: DatabaseZap },
    ]
  },
  {
    title: 'Pengaturan Sistem',
    items: [
      { label: 'Notifikasi & Integrasi', route: 'admin.notification-settings.index', icon: Bell },
      { label: 'Kontak & Lokasi Kantor', route: 'admin.office-contact.index', icon: MapPin },
      { label: 'Pengguna & Peran', route: 'admin.users.index', icon: UsersRound },
      { label: 'Layanan SANAI (CMS)', route: 'admin.external-services.index', icon: Globe },
      { label: 'Kustomisasi Tema', route: 'admin.theme.index', icon: Palette },
      { label: 'Kunci API & Hak Akses', route: 'admin.api-keys.index', icon: BarChart3 },
      { label: 'Monitor Trafik API', route: 'admin.api-dashboard.index', icon: Activity },
      { label: 'Pengaturan API & Ketentuan', route: 'admin.api-settings.index', icon: Sliders },
      { label: 'Keamanan & Perangkat (2FA)', route: 'admin.security.index', icon: ShieldCheck },
      { label: 'Proteksi & Anti-Phishing', route: 'admin.security.threats.index', icon: ShieldAlert },
      { label: 'Log Audit Aktivitas', route: 'admin.audit-logs.index', icon: ShieldAlert },
    ]
  }
];

const userRoles = computed(() => page.props.auth?.roles || []);
const isSuperAdmin = computed(() => userRoles.value.includes('Super Administrator') || userRoles.value.includes('Administrator Utama'));
const isWebsiteAdmin = computed(() => userRoles.value.includes('Website Administrator') || userRoles.value.includes('Administrator Website'));
const isContentEditor = computed(() => userRoles.value.includes('Content Editor') || userRoles.value.includes('Editor Konten'));
const isNewsOperator = computed(() => userRoles.value.includes('News Operator') || userRoles.value.includes('Operator Berita'));
const isPubOperator = computed(() => userRoles.value.includes('Publication Operator') || userRoles.value.includes('Operator Publikasi'));
const isMediaManager = computed(() => userRoles.value.includes('Media Manager') || userRoles.value.includes('Pengelola Media'));
const isComplaintOfficer = computed(() => userRoles.value.includes('Complaint Officer') || userRoles.value.includes('Petugas Pengaduan'));
const isPpidAdmin = computed(() => userRoles.value.includes('PPID Admin') || userRoles.value.includes('Admin PPID'));
const isQueueOfficer = computed(() => userRoles.value.includes('Queue Officer') || userRoles.value.includes('Petugas Verifikasi / Registrasi KTP-el'));
const isQueueVerifier = computed(() => userRoles.value.includes('Queue Verifier') || userRoles.value.includes('Petugas Verifikasi / Registrasi KTP-el'));
const isHandoverOfficer = computed(() => userRoles.value.includes('petugas_pengambilan_ktpel') || userRoles.value.includes('Petugas Pengambilan KTP-el'));
const isArchiveOperator = computed(() => userRoles.value.includes('operator_arsip') || userRoles.value.includes('Petugas Pengarsipan'));
const isKtpSupervisor = computed(() => userRoles.value.includes('Supervisor Layanan KTP-el') || userRoles.value.includes('supervisor_layanan_ktpel'));
const isBendaharaBarang = computed(() => userRoles.value.includes('Bendahara Barang') || userRoles.value.includes('bendahara_barang'));
const isOperatorCetak = computed(() => userRoles.value.includes('Operator Cetak KTP-el') || userRoles.value.includes('operator_cetak_ktpel'));
const userPermissions = computed(() => page.props.auth?.permissions || []);

const filteredMenuGroups = computed(() => {
  if (isSuperAdmin.value) {
    return menuGroups;
  }

  // Website Administrator sees EVERYTHING except User & Roles management
  if (isWebsiteAdmin.value) {
    return menuGroups.map(group => ({
      ...group,
      items: group.items.filter(item => item.route !== 'admin.users.index')
    })).filter(group => group.items.length > 0);
  }

  return menuGroups.map(group => {
    const items = group.items.filter(item => {
      const r = item.route;

      // Always allow Account Security (2FA) page to all authenticated operators
      if (r === 'admin.security.index') {
        return true;
      }

      // Overview system dashboard is ONLY visible to Super Administrator and Website Administrator
      if (r === 'admin.dashboard') {
        return isSuperAdmin.value || isWebsiteAdmin.value;
      }

      // Content Editor allowed items
      if (isContentEditor.value) {
        if ([
          'admin.files.index',
          'admin.pages.index',
          'admin.news.index',
          'admin.announcements.index',
          'admin.banners.index',
          'admin.splash-screens.index',
          'admin.gallery.index',
          'admin.downloads.index',
          'admin.faqs.index',
        ].includes(r)) {
          return true;
        }
      }

      // News Operator allowed items
      if (isNewsOperator.value) {
        if (['admin.files.index', 'admin.news.index'].includes(r)) {
          return true;
        }
      }

      // Media Manager allowed items
      if (isMediaManager.value) {
        if (['admin.files.index'].includes(r)) {
          return true;
        }
      }

      // Publication Operator allowed items
      if (isPubOperator.value) {
        if (['admin.files.index', 'admin.downloads.index'].includes(r)) {
          return true;
        }
      }

      // Complaint Officer allowed items
      if (isComplaintOfficer.value) {
        if ([
          'admin.complaints.index',
          'admin.complaints.categories',
          'admin.surveys.index',
        ].includes(r)) {
          return true;
        }
      }

      // PPID Admin allowed items
      if (isPpidAdmin.value) {
        if (r && (r.startsWith('admin.ppid.') || r === 'admin.downloads.index')) {
          return true;
        }
      }

      // Supervisor Layanan KTP-el allowed items (All KTP-el modules active: Antrian, Serah Terima, Pengarsipan)
      if (isKtpSupervisor.value) {
        if (r && (r.startsWith('admin.queue.') || r.startsWith('admin.handover.') || r.startsWith('admin.archive.'))) {
          return true;
        }
      }

      // Queue Officer allowed items
      if (isQueueOfficer.value) {
        if (r && r.startsWith('admin.queue.')) {
          return true;
        }
      }

      // Queue Verifier allowed items
      if (isQueueVerifier.value) {
        if ([
          'admin.queue.dashboard',
          'admin.queue.applications.index',
          'admin.queue.applications.show',
          'admin.queue.applicants.index',
          'admin.queue.applicants.show'
        ].includes(r)) {
          return true;
        }
      }

      // Serah Terima KTP-el allowed items
      if (isHandoverOfficer.value || isQueueOfficer.value || userPermissions.value.some(p => p.startsWith('handover.'))) {
        if (r && r.startsWith('admin.handover.')) {
          return true;
        }
      }

      // Pengarsipan Permohonan Online allowed items
      if (isArchiveOperator.value || isQueueOfficer.value || userPermissions.value.some(p => p.startsWith('archive.'))) {
        if (r && r.startsWith('admin.archive.')) {
          if (r === 'admin.archive.settings.index') {
            return isSuperAdmin.value || isWebsiteAdmin.value || userPermissions.value.includes('archive.settings.manage');
          }
          return true;
        }
      }

      // Persediaan Blangko KTP-el allowed items
      if (r && r.startsWith('admin.blank-stocks.')) {
        if (isSuperAdmin.value || isWebsiteAdmin.value) return true;
        if (isKtpSupervisor.value) {
          return r !== 'admin.blank-stocks.settings.index';
        }
        if (isBendaharaBarang.value) {
          return [
            'admin.blank-stocks.dashboard',
            'admin.blank-stocks.receipts.index',
            'admin.blank-stocks.usage.index',
            'admin.blank-stocks.ledger.index',
            'admin.blank-stocks.opname.index',
            'admin.blank-stocks.adjustments.index',
            'admin.blank-stocks.reports.index',
          ].includes(r);
        }
        if (isOperatorCetak.value) {
          return [
            'admin.blank-stocks.dashboard',
            'admin.blank-stocks.usage.index',
          ].includes(r);
        }
        return userPermissions.value.some(p => p.startsWith('blank_stocks.'));
      }

      // Generic permission-based access mapping for custom / dynamically configured roles
      if (r === 'admin.news.index' && userPermissions.value.includes('manage_news')) return true;
      if (r === 'admin.pages.index' && userPermissions.value.includes('manage_pages')) return true;
      if (r === 'admin.announcements.index' && userPermissions.value.includes('manage_announcements')) return true;
      if (r === 'admin.banners.index' && userPermissions.value.includes('manage_banners')) return true;
      if (r === 'admin.splash-screens.index' && (userPermissions.value.includes('manage_banners') || userPermissions.value.includes('manage_announcements'))) return true;
      if (r === 'admin.gallery.index' && userPermissions.value.includes('manage_gallery')) return true;
      if (r === 'admin.files.index' && userPermissions.value.includes('manage_file_manager')) return true;
      if (r === 'admin.downloads.index' && userPermissions.value.includes('manage_downloads')) return true;
      if (r === 'admin.faqs.index' && userPermissions.value.includes('manage_faq')) return true;
      if ((r === 'admin.complaints.index' || r === 'admin.complaints.categories' || r === 'admin.surveys.index') && userPermissions.value.includes('manage_complaints')) return true;
      if (r && r.startsWith('admin.ppid.') && userPermissions.value.includes('manage_ppid')) return true;
      if (r && r.startsWith('admin.demographics.') && userPermissions.value.includes('manage_demographic')) return true;
      if (r === 'admin.audit-logs.index' && userPermissions.value.includes('view_audit_logs')) return true;
      if (r && r.startsWith('admin.visitor-analytics') && userPermissions.value.includes('view_analytics')) return true;
      if (r === 'admin.users.index' && (userPermissions.value.includes('manage_users') || userPermissions.value.includes('manage_roles'))) return true;
      if (r === 'admin.theme.index' && userPermissions.value.includes('manage_themes')) return true;
      if (r === 'admin.notification-settings.index' && userPermissions.value.includes('notifications.manage')) return true;
      if (r && r.startsWith('admin.profile.') && (userPermissions.value.includes('manage_pages') || userPermissions.value.includes('manage_settings'))) return true;

      return false;
    });

    return { ...group, items };
  }).filter(group => group.items.length > 0);
});

const activePageName = computed(() => {
  const currentRouteName = route().current();
  if (currentRouteName === 'admin.dashboard') return 'Ikhtisar';
  if (currentRouteName?.startsWith('admin.handover.')) return 'Serah Terima KTP-el';
  if (currentRouteName?.startsWith('admin.queue.')) return 'Antrian Online KTP-el';
  if (currentRouteName?.startsWith('admin.archive.')) return 'Pengarsipan Permohonan';
  if (currentRouteName?.startsWith('admin.blank-stocks.')) return 'Persediaan Blangko KTP-el';
  if (currentRouteName?.startsWith('admin.complaints.')) return 'Layanan Pengaduan';
  if (currentRouteName?.startsWith('admin.ppid.')) return 'Layanan PPID';
  if (currentRouteName?.startsWith('admin.news.')) return 'Berita & Artikel';
  if (currentRouteName?.startsWith('admin.profile.')) return 'Profil Instansi';
  if (currentRouteName?.startsWith('admin.visitor-analytics')) return 'Analisis Pengunjung';
  if (currentRouteName?.startsWith('admin.users.')) return 'Pengguna & Peran';
  if (currentRouteName?.startsWith('admin.theme.')) return 'Kustomisasi Tema';
  if (currentRouteName?.startsWith('admin.files.')) return 'Manajer Berkas';
  if (currentRouteName?.startsWith('admin.downloads.')) return 'Pusat Unduhan';
  if (currentRouteName?.startsWith('admin.audit-logs.')) return 'Log Audit Aktivitas';
  return 'Admin';
});

const safeRoute = (name, params) => {
  if (!name) return '#';
  try {
    if (typeof route === 'function') {
      try {
        if (route().has && route().has(name)) {
          return route(name, params);
        }
      } catch (e) {}
      try {
        return route(name, params);
      } catch (e) {}
    }
  } catch (e) {}

  // Fallback for admin routes so links never default to '#'
  if (name.startsWith('admin.')) {
    const segments = name.replace(/^admin\./, '').split('.');
    const lastSeg = segments[segments.length - 1];
    if (lastSeg === 'index') segments.pop();
    let url = '/admin/' + segments.join('/');
    if (params && typeof params === 'object') {
      const query = new URLSearchParams(params).toString();
      if (query) url += '?' + query;
    } else if (params) {
      url += '/' + params;
    }
    return url;
  }

  return '#';
};

const isActiveRoute = (itemOrRouteName) => {
  const routeName = typeof itemOrRouteName === 'string' ? itemOrRouteName : itemOrRouteName?.route;
  const itemUrl = typeof itemOrRouteName === 'object' ? itemOrRouteName?.url : null;

  if (routeName) {
    try {
      if (typeof route === 'function' && route().has && route().has(routeName)) {
        if (route().current(routeName)) return true;
      }
    } catch (e) {}
  }

  const currentPath = typeof window !== 'undefined' ? window.location.pathname : (page.url || '');
  const targetPath = itemUrl || (routeName ? safeRoute(routeName) : null);

  if (targetPath && targetPath !== '#' && targetPath !== '/admin') {
    return currentPath === targetPath || currentPath.startsWith(targetPath + '?');
  }

  if (targetPath === '/admin' && (currentPath === '/admin' || currentPath === '/admin/dashboard')) {
    return true;
  }

  return false;
};

// Sidebar scroll position preservation
const sidebarNavRef = ref(null);

const handleSidebarScroll = () => {
  if (sidebarNavRef.value) {
    sessionStorage.setItem('admin_sidebar_scroll', sidebarNavRef.value.scrollTop);
  }
};

const restoreSidebarScroll = () => {
  const savedScroll = sessionStorage.getItem('admin_sidebar_scroll');
  if (savedScroll !== null && sidebarNavRef.value) {
    sidebarNavRef.value.scrollTop = parseInt(savedScroll, 10);
  }
};

watch(() => page.url, () => {
  if (window.innerWidth < 768) {
    sidebarOpen.value = false;
  }
  nextTick(() => {
    restoreSidebarScroll();
  });
});

onMounted(() => {
  // Load sidebar config (default closed on mobile)
  if (window.innerWidth < 768) {
    sidebarOpen.value = false;
  } else if (localStorage.getItem('admin-sidebar-open') === 'false') {
    sidebarOpen.value = false;
  }
  
  // Load dark mode
  isDark.value = localStorage.getItem('dark-mode') === 'true' || 
                 (!('dark-mode' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches);
  if (isDark.value) {
    document.documentElement.classList.add('dark');
  } else {
    document.documentElement.classList.remove('dark');
  }

  // Load Notifications & Start 30s Polling
  if (page.props.auth?.user) {
    fetchNotifications();
    verificationPollTimer = setInterval(() => {
      fetchNotifications(true);
    }, 30000);
  }

  // Restore sidebar scroll position
  nextTick(() => {
    restoreSidebarScroll();
  });

  // 15-Minute Inactivity Auto-Logout Watcher
  if (page.props.auth?.user) {
    // ALWAYS reset activity timestamp on fresh page mount.
    // A fresh mount of AdminLayout means the user just logged in or loaded an authenticated page from the server.
    // Stale timestamps from previous sessions or other devices must NEVER trigger an immediate logout!
    const now = Date.now();
    lastRecordedTime = now;
    try {
      localStorage.setItem('admin_last_activity_time', now.toString());
    } catch (e) {}

    activityEvents.forEach(evt => {
      window.addEventListener(evt, recordActivity, { passive: true });
    });
    window.addEventListener('storage', handleStorageEvent);

    // Refresh activity on any Inertia page navigation
    removeNavListener = router.on('navigate', () => {
      const navNow = Date.now();
      lastRecordedTime = navNow;
      try {
        localStorage.setItem('admin_last_activity_time', navNow.toString());
      } catch (e) {}
      showTimeoutWarning.value = false;
      countdownSeconds.value = 60;
    });

    idleTimer = setInterval(checkIdleStatus, 1000);
  }
});

onUnmounted(() => {
  if (idleTimer) clearInterval(idleTimer);
  if (verificationPollTimer) clearInterval(verificationPollTimer);
  if (removeNavListener) removeNavListener();
  activityEvents.forEach(evt => {
    window.removeEventListener(evt, recordActivity);
  });
  window.removeEventListener('storage', handleStorageEvent);
});
</script>

<style>
.slide-fade-enter-active {
  transition: all 0.3s ease-out;
}
.slide-fade-leave-active {
  transition: all 0.3s cubic-bezier(1, 0.5, 0.8, 1);
}
.slide-fade-enter-from,
.slide-fade-leave-to {
  transform: translateY(20px);
  opacity: 0;
}
</style>
