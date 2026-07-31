<!-- Footer -->
<footer class="bg-white border-t border-slate-200/60 py-12 mt-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-8 text-xs text-slate-500 pb-8 border-b border-slate-100">
        <div class="space-y-3">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-xl bg-brand-600 text-white font-black flex items-center justify-center text-sm shadow-sm shadow-brand-600/30">S</div>
                <span class="font-extrabold text-slate-900 text-sm tracking-wider">SCALEADS</span>
            </div>
            <p class="text-slate-400 leading-relaxed">Nền tảng kiểm định và đánh giá công nghệ doanh nghiệp hàng đầu.</p>
        </div>
        <div>
            <h4 class="font-bold text-slate-800 text-xs uppercase tracking-wider mb-3">Khám phá</h4>
            <ul class="space-y-2">
                <li><a href="{{ route('catalog') }}" class="transition-colors hover:text-brand-600">Danh mục Review</a></li>
                <li><a href="{{ route('leaderboard') }}" class="transition-colors hover:text-brand-600">Bảng xếp hạng</a></li>
            </ul>
        </div>
        <div>
            <h4 class="font-bold text-slate-800 text-xs uppercase tracking-wider mb-3">Hỗ trợ</h4>
            <ul class="space-y-2">
                <li><a href="{{ route('contact') }}" class="transition-colors hover:text-brand-600">Gửi yêu cầu đánh giá</a></li>
                <li><a href="{{ route('about') }}" class="transition-colors hover:text-brand-600">Chính sách kiểm định</a></li>
            </ul>
        </div>
        <div>
            <h4 class="font-bold text-slate-800 text-xs uppercase tracking-wider mb-3">Liên hệ</h4>
            <p class="text-slate-400 mb-1">Email: support@scaleads.com</p>
            <p class="text-slate-400">Hotline: (+84) 123 456 789</p>
        </div>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 text-center text-xs text-slate-400">
        ScaleAds &copy; 2026. Tất cả các quyền được bảo lưu.
    </div>
</footer>