<nav class="bg-white/95 backdrop-blur-md border-b border-slate-100 sticky top-0 z-50 shadow-xs" x-data="{ mobileMenuOpen: false }">
    <!-- Ticker Giá Crypto Trực Tiếp (Siêu nổi bật) -->
    <div class="bg-slate-900 text-slate-200 text-xs py-2.5 border-b border-slate-700/80 shadow-inner relative overflow-hidden">
        <!-- Hiệu ứng sáng nền chạy ngang tạo điểm nhấn công nghệ -->
        <div class="absolute inset-0 bg-gradient-to-r from-brand-600/10 via-indigo-600/10 to-brand-600/10 pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between overflow-x-auto whitespace-nowrap gap-6 scrollbar-none relative z-10">
            
            <!-- BTC Item -->
            <div class="flex items-center gap-2.5 bg-slate-800/90 hover:bg-slate-800 px-3.5 py-1.5 rounded-xl border border-slate-700/80 shadow-sm transition-all shrink-0">
                <div class="w-5 h-5 rounded-full bg-amber-500/20 text-amber-400 flex items-center justify-center font-bold text-[10px] shrink-0 border border-amber-500/40 shadow-xs">
                    ₿
                </div>
                <span class="font-extrabold text-white tracking-wide">BTC</span>
                <span class="text-slate-100 font-bold">$64,820</span>
                <span class="text-emerald-400 text-[11px] font-black bg-emerald-500/20 px-2 py-0.5 rounded-md border border-emerald-500/30">+3.4%</span>
            </div>

            <!-- ETH Item -->
            <div class="flex items-center gap-2.5 bg-slate-800/90 hover:bg-slate-800 px-3.5 py-1.5 rounded-xl border border-slate-700/80 shadow-sm transition-all shrink-0">
                <div class="w-5 h-5 rounded-full bg-indigo-500/20 text-indigo-400 flex items-center justify-center font-bold text-[10px] shrink-0 border border-indigo-500/40 shadow-xs">
                    Ξ
                </div>
                <span class="font-extrabold text-white tracking-wide">ETH</span>
                <span class="text-slate-100 font-bold">$3,450</span>
                <span class="text-emerald-400 text-[11px] font-black bg-emerald-500/20 px-2 py-0.5 rounded-md border border-emerald-500/30">+2.1%</span>
            </div>

            <!-- SOL Item -->
            <div class="flex items-center gap-2.5 bg-slate-800/90 hover:bg-slate-800 px-3.5 py-1.5 rounded-xl border border-slate-700/80 shadow-sm transition-all shrink-0">
                <div class="w-5 h-5 rounded-full bg-purple-500/20 text-purple-400 flex items-center justify-center font-bold text-[10px] shrink-0 border border-purple-500/40 shadow-xs">
                    ◎
                </div>
                <span class="font-extrabold text-white tracking-wide">SOL</span>
                <span class="text-slate-100 font-bold">$142.5</span>
                <span class="text-rose-400 text-[11px] font-black bg-rose-500/20 px-2 py-0.5 rounded-md border border-rose-500/30">-0.8%</span>
            </div>

            <!-- Gas Tracker Item -->
            <div class="flex items-center gap-2.5 bg-slate-800/90 hover:bg-slate-800 px-3.5 py-1.5 rounded-xl border border-slate-700/80 shadow-sm transition-all shrink-0">
                <div class="w-5 h-5 rounded-full bg-amber-500/20 text-amber-400 flex items-center justify-center font-bold text-[10px] shrink-0 border border-amber-500/40 shadow-xs">
                    ⛽
                </div>
                <span class="font-extrabold text-white tracking-wide">Gas</span>
                <span class="text-amber-400 font-bold">18 Gwei</span>
                <span class="text-slate-300 text-[10px] uppercase font-bold tracking-wider bg-slate-700/50 px-1.5 py-0.5 rounded">Fast</span>
            </div>

        </div>
    </div>

    <!-- Main Navigation Bar -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
        <!-- Logo -->
        <a href="{{ route('index') }}" class="flex items-center gap-3 group cursor-pointer">
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-brand-600 to-indigo-600 text-white font-black flex items-center justify-center text-lg shadow-md shadow-brand-600/30 group-hover:scale-105 transition-transform">
                S
            </div>
            <div>
                <span class="font-extrabold text-slate-900 tracking-wider text-base block leading-none">SCALEADS</span>
                <span class="text-[10px] font-semibold text-brand-600 tracking-widest uppercase">Review & Ratings</span>
            </div>
        </a>

        <!-- Desktop Menu -->
        <div class="hidden md:flex items-center gap-8 text-sm font-semibold text-slate-600">
            <a href="{{ route('index') }}" class="transition-colors {{ request()->routeIs('index') ? 'text-brand-600' : 'hover:text-brand-600' }}">Trang chủ</a>
            <a href="{{ route('catalog') }}" class="transition-colors {{ request()->routeIs('catalog') ? 'text-brand-600' : 'hover:text-brand-600' }}">Danh sách Review</a>
            <a href="{{ route('leaderboard') }}" class="transition-colors {{ request()->routeIs('leaderboard') ? 'text-brand-600' : 'hover:text-brand-600' }}">Bảng xếp hạng</a>
            <a href="{{ route('about') }}" class="transition-colors {{ request()->routeIs('about') ? 'text-brand-600' : 'hover:text-brand-600' }}">Về chúng tôi</a>            
            <a href="{{ route('contact') }}" class="transition-colors {{ request()->routeIs('contact') ? 'text-brand-600' : 'hover:text-brand-600' }}">Liên hệ</a>
        </div>

        <!-- Desktop Action Buttons -->
        <div class="hidden md:flex items-center gap-3">
            <a href="{{ route('contact') }}" class="text-sm font-semibold text-slate-700 hover:text-brand-600 hover:border-brand-600 px-4 py-2.5 rounded-xl border border-slate-200 transition-all">
                Gửi yêu cầu review
            </a>
            
            <a href="{{ route('catalog') }}" class="group relative inline-flex items-center gap-2 bg-gradient-to-r from-brand-600 to-indigo-600 hover:from-brand-700 hover:to-indigo-700 text-white text-sm font-semibold px-6 py-2.5 rounded-xl shadow-md shadow-brand-600/25 transition-all duration-300 hover:scale-[1.02] active:scale-95">
                <span>Khám phá ngay</span>
                <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                </svg>
            </a>
        </div>

        <!-- Mobile Menu Button -->
        <div class="md:hidden flex items-center">
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center text-slate-700 focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Dropdown Menu -->
    <div x-show="mobileMenuOpen" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="md:hidden bg-white border-b border-slate-200 px-4 pt-3 pb-6 space-y-3 shadow-lg"
         style="display: none;">
        <div class="flex flex-col space-y-3 text-sm font-semibold text-slate-700">
            <a href="{{ route('index') }}" class="px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('index') ? 'text-brand-600 bg-brand-50' : '' }}">Trang chủ</a>
            <a href="{{ route('catalog') }}" class="px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('catalog') ? 'text-brand-600 bg-brand-50' : '' }}">Danh sách Review</a>
            <a href="{{ route('leaderboard') }}" class="px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('leaderboard') ? 'text-brand-600 bg-brand-50' : '' }}">Bảng xếp hạng</a>
            <a href="{{ route('about') }}" class="px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('about') ? 'text-brand-600 bg-brand-50' : '' }}">Về chúng tôi</a>            
            <a href="{{ route('contact') }}" class="px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('contact') ? 'text-brand-600 bg-brand-50' : '' }}">Liên hệ</a>
        </div>
        <div class="pt-3 border-t border-slate-100 flex flex-col gap-2">
            <a href="{{ route('contact') }}" class="w-full text-center py-2.5 text-sm font-semibold text-slate-700 border border-slate-200 rounded-xl">Gửi yêu cầu review</a>
            
            <a href="{{ route('catalog') }}" class="w-full flex items-center justify-center gap-2 py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-brand-600 to-indigo-600 rounded-xl shadow-sm shadow-brand-600/30">
                <span>Khám phá ngay</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                </svg>
            </a>
        </div>
    </div>
</nav>