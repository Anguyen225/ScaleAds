<x-app-review-layout>
    <!-- VIEW 6: LIÊN HỆ (CONTACT) -->
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
            <div class="text-center space-y-2">
                <h2 class="text-2xl font-extrabold text-slate-900">Liên hệ hoặc Đăng ký Review</h2>
                <p class="text-xs text-slate-500">Gửi thông tin phần mềm hoặc sản phẩm của bạn để đội ngũ ScaleAds kiểm định.</p>
            </div>
            <form @submit.prevent="alert('Gửi thông tin thành công! Chúng tôi sẽ liên hệ lại sớm.')" class="space-y-4">
                <div>
                    <label class="text-xs font-semibold text-slate-700">Họ và tên</label>
                    <input type="text" required class="w-full mt-1 px-4 py-2.5 text-xs bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-brand-500 focus:bg-white transition-colors">
                </div>
                <div>
                    <label class="text-xs font-semibold text-slate-700">Email doanh nghiệp</label>
                    <input type="email" required class="w-full mt-1 px-4 py-2.5 text-xs bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-brand-500 focus:bg-white transition-colors">
                </div>
                <div>
                    <label class="text-xs font-semibold text-slate-700">Nội dung yêu cầu</label>
                    <textarea rows="4" required class="w-full mt-1 px-4 py-2.5 text-xs bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-brand-500 focus:bg-white transition-colors"></textarea>
                </div>
                <button type="submit" class="w-full bg-brand-600 hover:bg-brand-700 text-white text-xs font-semibold py-3 rounded-xl shadow-md transition-all">Gửi yêu cầu</button>
            </form>
        </div>
    </div>
</x-app-review-layout>