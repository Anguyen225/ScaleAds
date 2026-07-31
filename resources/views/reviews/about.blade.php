<x-app-review-layout>
<!-- VIEW 5: VỀ CHÚNG TÔI (ABOUT) -->
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-12"
     x-data="{
         stats: [
             { label: 'Phần mềm kiểm định', value: '500+' },
             { label: 'Đánh giá thực tế', value: '15,000+' },
             { label: 'Doanh nghiệp tin dùng', value: '10,000+' },
             { label: 'Độ chính xác', value: '99.8%' }
         ],
         coreValues: [
             {
                 title: 'Minh bạch tuyệt đối',
                 description: 'Mọi thông số đánh giá và xếp hạng đều dựa trên tiêu chuẩn kiểm định kỹ thuật khách quan và dữ liệu người dùng thực tế.',
                 icon: 'shield'
             },
             {
                 title: 'Chuyên môn sâu',
                 description: 'Đội ngũ chuyên gia công nghệ nhiều năm kinh nghiệm trực tiếp trải nghiệm, phân tích ưu nhược điểm của từng phần mềm.',
                 icon: 'cpu'
             },
             {
                 title: 'Đồng hành phát triển',
                 description: 'Giúp các doanh nghiệp tối ưu hóa chi phí và lựa chọn đúng công nghệ cốt lõi để bứt phá quy mô kinh doanh.',
                 icon: 'trending-up'
             }
         ],
         team: [
             {
                 name: 'Alex Nguyen',
                 role: 'Founder & Tech Lead',
                 avatar: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=200&auto=format&fit=crop&q=80'
             },
             {
                 name: 'Jessica Tran',
                 role: 'Head of Quality Assurance',
                 avatar: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?w=200&auto=format&fit=crop&q=80'
             },
             {
                 name: 'David Hoang',
                 role: 'Senior Software Analyst',
                 avatar: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200&auto=format&fit=crop&q=80'
             }
         ]
     }">
    
    <!-- Header Giới thiệu -->
    <div class="text-center space-y-4">
        <span class="text-xs font-bold text-brand-600 bg-brand-50 px-3.5 py-1.5 rounded-full uppercase tracking-widest">Về ScaleAds Review</span>
        <h2 class="text-3xl font-extrabold text-slate-900">Kiểm định minh bạch - Lựa chọn thông minh</h2>
        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed max-w-2xl mx-auto">
            ScaleAds là nền tảng độc lập chuyên cung cấp thông tin kiểm định, đánh giá phần mềm và giải pháp công nghệ kinh doanh. Mục tiêu của chúng tôi là mang lại dữ liệu minh bạch, giúp doanh nghiệp tiết kiệm thời gian và chi phí khi lựa chọn công nghệ.
        </p>
    </div>

    <!-- Khối Số liệu thống kê (Stats Grid) -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <template x-for="stat in stats" :key="stat.label">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 text-center space-y-1 shadow-xs hover:border-brand-200 transition-colors">
                <div class="text-2xl sm:text-3xl font-black text-brand-600" x-text="stat.value"></div>
                <div class="text-[11px] font-semibold text-slate-500" x-text="stat.label"></div>
            </div>
        </template>
    </div>

    <!-- Khối Giá trị cốt lõi -->
    <div class="space-y-6">
        <h3 class="text-xl font-bold text-slate-900 text-center">Giá trị cốt lõi của chúng tôi</h3>
        <div class="grid md:grid-cols-3 gap-6">
            <template x-for="value in coreValues" :key="value.title">
                <div class="bg-white p-6 rounded-2xl border border-slate-200 space-y-3 shadow-xs hover:shadow-md transition-shadow">
                    <div class="w-10 h-10 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center font-bold">
                        ✦
                    </div>
                    <h4 class="font-bold text-slate-900 text-sm" x-text="value.title"></h4>
                    <p class="text-xs text-slate-600 leading-relaxed" x-text="value.description"></p>
                </div>
            </template>
        </div>
    </div>

    <!-- Khối Đội ngũ chuyên gia -->
    <div class="bg-slate-50 rounded-3xl p-8 border border-slate-200/80 space-y-6">
        <div class="text-center space-y-1">
            <h3 class="text-xl font-bold text-slate-900">Đội ngũ chuyên gia kiểm định</h3>
            <p class="text-xs text-slate-500">Những chuyên gia tận tâm đứng sau mỗi bài đánh giá chất lượng</p>
        </div>
        <div class="grid sm:grid-cols-3 gap-6">
            <template x-for="member in team" :key="member.name">
                <div class="bg-white p-5 rounded-2xl border border-slate-200 text-center space-y-3 shadow-xs">
                    <img :src="member.avatar" :alt="member.name" class="w-16 h-16 rounded-full object-cover mx-auto border-2 border-brand-100 shadow-sm">
                    <div>
                        <h4 class="font-bold text-slate-900 text-sm" x-text="member.name"></h4>
                        <span class="text-[10px] text-brand-600 font-semibold" x-text="member.role"></span>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>
</x-app-review-layout>