<x-app-review-layout>
<!-- VIEW 4: BẢNG XẾP HẠNG (LEADERBOARD) -->
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8" 
     x-data="{
         reviews: [
             {
                 id: 1,
                 name: 'ScaleAds Automation',
                 category: 'Marketing Tech',
                 logo: 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=100&auto=format&fit=crop&q=80',
                 rating: 4.9,
                 reviewsCount: 1240
             },
             {
                 id: 2,
                 name: 'Metrical Analytics',
                 category: 'Data & BI',
                 logo: 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=100&auto=format&fit=crop&q=80',
                 rating: 4.8,
                 reviewsCount: 980
             },
             {
                 id: 3,
                 name: 'OptiFlow CRM',
                 category: 'Sales & CRM',
                 logo: 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=100&auto=format&fit=crop&q=80',
                 rating: 4.7,
                 reviewsCount: 856
             },
             {
                 id: 4,
                 name: 'CloudScale Hosting',
                 category: 'Cloud Infrastructure',
                 logo: 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=100&auto=format&fit=crop&q=80',
                 rating: 4.6,
                 reviewsCount: 642
             },
             {
                 id: 5,
                 name: 'TaskZen Workspace',
                 category: 'Productivity',
                 logo: 'https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?w=100&auto=format&fit=crop&q=80',
                 rating: 4.5,
                 reviewsCount: 512
             }
         ],
         openDetail(item) {
             alert('Xem chi tiết phần mềm: ' + item.name);
         }
     }">
    
    <div class="text-center space-y-2">
        <h2 class="text-3xl font-extrabold text-slate-900">Bảng Xếp Hạng Top Software</h2>
        <p class="text-xs sm:text-sm text-slate-500">Xếp hạng dựa trên điểm bình chọn thực tế và kiểm duyệt kỹ thuật</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="divide-y divide-slate-100">
            <template x-for="(item, index) in reviews" :key="item.id">
                <div class="p-4 sm:p-6 flex items-center justify-between gap-4 hover:bg-slate-50/50 transition-colors">
                    <div class="flex items-center gap-4">
                        <!-- Huy hiệu xếp hạng: #1 Vàng, #2 Bạc, #3 Đồng, Các vị trí còn lại xám -->
                        <div class="w-8 h-8 rounded-xl font-black text-xs flex items-center justify-center shrink-0 shadow-sm"
                                :class="index === 0 ? 'bg-amber-400 text-white' : (index === 1 ? 'bg-slate-300 text-slate-800' : (index === 2 ? 'bg-amber-700 text-white' : 'bg-slate-100 text-slate-600'))"
                                x-text="'#' + (index + 1)">
                        </div>
                        <div class="flex items-center gap-3">
                            <img :src="item.logo" :alt="item.name" class="w-10 h-10 rounded-xl object-cover border border-slate-200 shrink-0 shadow-xs">
                            <div>
                                <h4 class="font-bold text-slate-900 text-sm" x-text="item.name"></h4>
                                <span class="text-[10px] text-purple-600 font-semibold uppercase tracking-wider" x-text="item.category"></span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-6">
                        <div class="text-right">
                            <div class="text-xs font-bold text-amber-600">⭐ <span x-text="item.rating"></span></div>
                            <div class="text-[10px] text-slate-400" x-text="item.reviewsCount + ' đánh giá'"></div>
                        </div>
                        <button @click="openDetail(item)" class="px-3.5 py-2 bg-purple-50 text-purple-700 hover:bg-purple-100 rounded-xl text-xs font-semibold transition-colors shadow-xs">Xem review</button>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>
</x-app-review-layout>