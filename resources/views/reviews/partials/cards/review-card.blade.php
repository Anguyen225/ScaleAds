<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-xl hover:border-purple-200 transition-all duration-300 flex flex-col justify-between overflow-hidden group">
    <div>
        <div @click="openDetail(item)" class="relative h-44 overflow-hidden bg-slate-100 cursor-pointer">
            <img :src="item.image" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="">
            <span class="absolute top-3 right-3 bg-white/90 backdrop-blur-xs px-2.5 py-1 rounded-full text-xs font-bold text-amber-700 shadow-xs flex items-center gap-1">
                <span>★</span> <span x-text="item.rating"></span>
            </span>
        </div>
        <div class="p-6 space-y-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2.5 cursor-pointer" @click="openDetail(item)">
                    <img :src="item.logo" class="w-6 h-6 rounded-lg object-cover border border-slate-200 shrink-0" alt="">
                    <h3 class="font-bold text-slate-900 text-base group-hover:text-purple-600 transition-colors" x-text="item.name"></h3>
                </div>
                <span class="px-2.5 py-0.5 rounded text-[10px] font-bold bg-purple-50 text-purple-700 uppercase" x-text="item.category"></span>
            </div>
            <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed" x-text="item.summary"></p>
            <template x-if="item.reviewsCount">
                <div class="text-[11px] text-slate-400" x-text="item.reviewsCount + ' lượt đánh giá thực tế'"></div>
            </template>
        </div>
    </div>
    <div class="px-6 py-4 bg-slate-50/50 border-t border-slate-100 flex items-center justify-between gap-3">
        <button @click="openDetail(item)" class="text-xs font-semibold text-slate-700 hover:text-purple-600 transition-colors">
            Xem chi tiết
        </button>
        <a :href="item.url" target="_blank" class="bg-purple-600 hover:bg-purple-700 text-white text-xs font-semibold px-5 py-2.5 rounded-xl shadow-xs transition-all hover:scale-105 flex items-center gap-1.5 shrink-0">
            <span>Truy cập</span>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
        </a>
    </div>
</div>