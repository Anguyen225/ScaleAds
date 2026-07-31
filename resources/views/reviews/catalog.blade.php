<x-app-review-layout>
<div x-data="{ 
    currentTab: 'catalog', 
    activeReview: null,
    searchQuery: '',
    selectedCategory: 'all',
    minRating: 1,
    currentPage: 1,
    itemsPerPage: 12,

    reviews: [
        {
            id: 1,
            name: 'QuizMaster Pro',
            category: 'PRODUCTIVITY',
            rating: 4.8,
            reviewsCount: 120,
            summary: 'Hệ thống quản lý học tập và tổ chức thi trực tuyến thông minh dành cho doanh nghiệp và trường học.',
            image: 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600&auto=format&fit=crop&q=60',
            logo: 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=100&auto=format&fit=crop&q=60',
            url: '#',
            pricing: 'Từ 500.000đ/tháng',
            easeOfUse: 'Rất dễ sử dụng',
            support: '24/7 qua Live Chat',
            fullDescription: 'QuizMaster Pro là giải pháp hàng đầu giúp các tổ chức giáo dục và doanh nghiệp số hóa toàn diện quy trình kiểm tra năng lực. Nền tảng cung cấp bộ công cụ trộn đề thông minh, chống gian lận tự động và phân tích phổ điểm trực quan bằng biểu đồ.',
            pros: ['Giao diện trực quan, dễ làm quen', 'Hệ thống chống gian lận khi thi online hiệu quả', 'Tốc độ xử lý kết quả thi trắc nghiệm cực nhanh'],
            cons: ['Chưa hỗ trợ nhiều cổng thanh toán nội địa', 'Gói cơ bản bị giới hạn số lượng thí sinh đồng thời']
        },
        {
            id: 2,
            name: 'CloudCRM Hub',
            category: 'MARKETING',
            rating: 4.6,
            reviewsCount: 95,
            summary: 'Giải pháp chăm sóc khách hàng toàn diện, tích hợp tổng đài thông minh và tự động hóa marketing.',
            image: 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=600&auto=format&fit=crop&q=60',
            logo: 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=100&auto=format&fit=crop&q=60',
            url: '#',
            pricing: 'Từ 1.200.000đ/tháng',
            easeOfUse: 'Khá trực quan',
            support: 'Hỗ trợ qua Email & Ticket',
            fullDescription: 'CloudCRM Hub tối ưu hóa hành trình khách hàng từ khâu tiếp cận Lead đến sau bán hàng. Tích hợp sâu các kênh mạng xã hội, tổng đài VoIP và hệ thống email marketing tự động hóa.',
            pros: ['Tự động hóa quy trình chăm sóc khách hàng đỉnh cao', 'Báo cáo doanh số chi tiết theo thời gian thực', 'Tích hợp sẵn tổng đài điện thoại nội bộ'],
            cons: ['Chi phí triển khai ban đầu tương đối cao', 'Cần thời gian đào tạo nhân sự sử dụng thành thạo']
        },
        {
            id: 3,
            name: 'TaskFlow Manager',
            category: 'PRODUCTIVITY',
            rating: 4.9,
            reviewsCount: 210,
            summary: 'Công cụ quản lý công việc nhóm trực quan, hỗ trợ theo dõi tiến độ theo dạng Kanban và biểu đồ Gantt.',
            image: 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=600&auto=format&fit=crop&q=60',
            logo: 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=100&auto=format&fit=crop&q=60',
            url: '#',
            pricing: 'Miễn phí / Từ 200.000đ',
            easeOfUse: 'Rất dễ sử dụng',
            support: 'Tài liệu hướng dẫn chi tiết',
            fullDescription: 'TaskFlow Manager giúp các đội ngũ remote hoặc làm việc tại văn phòng đồng bộ hóa công việc hằng ngày một cách mượt mà thông qua bảng Kanban, lịch trình thời gian và hệ thống nhắc nhở thông minh.',
            pros: ['Giao diện cực kỳ hiện đại, mượt mà', 'Có gói miễn phí đầy đủ tính năng cơ bản cho nhóm nhỏ', 'Cập nhật tiến độ công việc theo thời gian thực'],
            cons: ['Thiếu tính năng quản lý tài chính dự án chuyên sâu', 'Ứng dụng di động đôi khi còn tải chậm khi mạng yếu']
        },
        {
            id: 4,
            name: 'PayMaster Pro',
            category: 'PAYROLL',
            rating: 4.5,
            reviewsCount: 88,
            summary: 'Phần mềm tính lương tự động, quản lý chấm công khuôn mặt và bảo hiểm xã hội chuẩn xác.',
            image: 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?w=600&auto=format&fit=crop&q=60',
            logo: 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=100&auto=format&fit=crop&q=60',
            url: '#',
            pricing: 'Theo số lượng nhân sự',
            easeOfUse: 'Trung bình',
            support: 'Hỗ trợ trực tiếp 1:1',
            fullDescription: 'PayMaster Pro giải quyết toàn bộ các bài toán phức tạp về thuế thu nhập cá nhân, bảo hiểm xã hội và công thức tính lương tùy biến cho các doanh nghiệp vừa và lớn.',
            pros: ['Cập nhật liên tục theo luật thuế và bảo hiểm mới nhất', 'Tự động hóa hoàn toàn bảng lương hàng tháng', 'Bảo mật dữ liệu nhân sự tuyệt đối'],
            cons: ['Giao diện thiết kế hơi khô khan', 'Cấu hình công thức tính lương phức tạp ban đầu mất nhiều thời gian']
        },
        {
            id: 5,
            name: 'ShopSwift E-Com',
            category: 'E-COMMERCE',
            rating: 4.7,
            reviewsCount: 142,
            summary: 'Nền tảng xây dựng cửa hàng trực tuyến tối ưu chuyển đổi và quản lý đa sàn thương mại điện tử.',
            image: 'https://images.unsplash.com/photo-1472851294608-062f824d29cc?w=600&auto=format&fit=crop&q=60',
            logo: 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=100&auto=format&fit=crop&q=60',
            url: '#',
            pricing: 'Từ 350.000đ/tháng',
            easeOfUse: 'Dễ sử dụng',
            support: 'Hỗ trợ 24/7',
            fullDescription: 'ShopSwift E-Com tích hợp đồng bộ kho hàng, đơn hàng và doanh thu từ Website riêng đến các sàn Shopee, Lazada, TikTok Shop chỉ trên một giao diện quản trị duy nhất.',
            pros: ['Đồng bộ tồn kho đa sàn cực kỳ chính xác', 'Tốc độ tải trang web bán hàng rất nhanh', 'Kho giao diện mẫu phong phú'],
            cons: ['Phí giao dịch qua cổng thanh toán trung gian hơi cao', 'Tùy chỉnh sâu code giao diện cần kiến thức chuyên môn']
        }
    ],

    get filteredReviews() {
        return this.reviews.filter(item => {
            let matchSearch = item.name.toLowerCase().includes(this.searchQuery.toLowerCase()) || item.summary.toLowerCase().includes(this.searchQuery.toLowerCase());
            let matchCategory = this.selectedCategory === 'all' || item.category === this.selectedCategory;
            let matchRating = item.rating >= parseFloat(this.minRating);
            return matchSearch && matchCategory && matchRating;
        });
    },

    get totalPages() {
        return Math.ceil(this.filteredReviews.length / this.itemsPerPage) || 1;
    },

    get paginatedReviews() {
        let start = (this.currentPage - 1) * this.itemsPerPage;
        let end = start + this.itemsPerPage;
        return this.filteredReviews.slice(start, end);
    },

    init() {
        const categories = ['MARKETING', 'PAYROLL', 'E-COMMERCE', 'PRODUCTIVITY'];
        const sampleNames = ['DataMetrics', 'LeadFlow', 'WorkPulse', 'Invoicer', 'SalesBoost', 'OmniDesk', 'LogiTrack', 'AutoChat', 'SecureSign', 'ClientCore', 'MediaSync', 'TimeTracker', 'StockMaster', 'HRConnect', 'WebScale', 'AdManager', 'ProjectX', 'SupportHub', 'BrandWatch', 'CloudFiles'];
        const sampleImages = [
            'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=600&auto=format&fit=crop&q=60',
            'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=600&auto=format&fit=crop&q=60',
            'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=600&auto=format&fit=crop&q=60',
            'https://images.unsplash.com/photo-1531403009284-440f080d1e12?w=600&auto=format&fit=crop&q=60',
            'https://images.unsplash.com/photo-1551836022-d5d88e9218df?w=600&auto=format&fit=crop&q=60'
        ];

        for (let i = 6; i <= 25; i++) {
            let cat = categories[(i - 1) % categories.length];
            let nameItem = sampleNames[(i - 6) % sampleNames.length] + ' ' + i;
            let randomRating = (3.5 + Math.random() * 1.5).toFixed(1);
            let img = sampleImages[(i - 1) % sampleImages.length];

            this.reviews.push({
                id: i,
                name: nameItem,
                category: cat,
                rating: parseFloat(randomRating),
                reviewsCount: Math.floor(40 + Math.random() * 180),
                summary: 'Giải pháp phần mềm chuyên nghiệp giúp tối ưu hóa hiệu suất vận hành và chuyển đổi số cho doanh nghiệp.',
                image: img,
                logo: 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=100&auto=format&fit=crop&q=60',
                url: '#',
                pricing: 'Từ 300.000đ/tháng',
                easeOfUse: 'Dễ sử dụng',
                support: 'Hỗ trợ 24/7',
                fullDescription: 'Đây là giải pháp công nghệ tiên tiến được thiết kế nhằm giải quyết các bài toán vận hành cốt lõi, mang lại trải nghiệm mượt mà và hiệu quả vượt trội cho tổ chức của bạn.',
                pros: ['Giao diện thân thiện, dễ làm quen', 'Hiệu suất hoạt động ổn định', 'Nhiều tính năng tự động hóa'],
                cons: ['Cần thời gian để làm quen với các tính năng nâng cao', 'Chi phí mở rộng gói lớn']
            });
        }

        this.$watch('searchQuery', () => this.currentPage = 1);
        this.$watch('selectedCategory', () => this.currentPage = 1);
        this.$watch('minRating', () => this.currentPage = 1);
    },

    openDetail(review) {
        this.activeReview = review;
        this.currentTab = 'detail';
        window.scrollTo({ top: 0, behavior: 'smooth' });
    },

    switchTab(tab) {
        this.currentTab = tab;
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
}" class="min-h-screen flex flex-col bg-slate-50">    

    <!-- MAIN CONTENT -->
    <main class="flex-grow">

        <!-- VIEW 2: DANH SÁCH REVIEW (CATALOG) -->
        <div x-show="currentTab === 'catalog'" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
            <div class="text-center space-y-2">
                <h2 class="text-3xl font-extrabold text-slate-900">Thư viện Đánh giá Công nghệ</h2>
                <p class="text-xs sm:text-sm text-slate-500">Tra cứu thông số, ưu nhược điểm và lựa chọn công cụ phù hợp</p>
            </div>

            <!-- Bảng bộ lọc -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200 grid grid-cols-1 lg:grid-cols-12 gap-4 items-center">
                <div class="lg:col-span-5">
                    <input type="text" x-model="searchQuery" placeholder="Tìm kiếm tên phần mềm, công cụ..." class="w-full h-[42px] px-4 text-xs bg-slate-50 border border-slate-200 focus:bg-white focus:border-brand-500 rounded-xl outline-none transition-colors" />
                </div>
                <div class="lg:col-span-3">
                    <select x-model="selectedCategory" class="w-full h-[42px] px-3.5 border border-slate-200 rounded-xl text-xs text-slate-700 bg-slate-50 outline-none focus:border-brand-500 transition-colors">
                        <option value="all">📁 Tất cả danh mục</option>
                        <option value="MARKETING">Marketing</option>
                        <option value="PAYROLL">Payroll</option>
                        <option value="E-COMMERCE">E-Commerce</option>
                        <option value="PRODUCTIVITY">Productivity</option>
                    </select>
                </div>
                <!-- Slider chọn sao từ 1 tới 5 -->
                <div class="lg:col-span-4 h-[42px] bg-slate-50 border border-slate-200 rounded-xl px-3.5 flex flex-col justify-center">
                    <div class="flex items-center justify-between text-[11px] font-semibold text-slate-700 leading-none mb-1">
                        <span>Đánh giá từ:</span>
                        <span class="text-brand-600 font-bold" x-text="minRating + ' ⭐'"></span>
                    </div>
                    <input type="range" x-model="minRating" min="1" max="5" step="0.1" class="w-full h-1 accent-brand-600 cursor-pointer">
                </div>
            </div>

            <!-- KHU VỰC PHÂN TRANG -->
            <div x-show="filteredReviews.length > 0" class="flex flex-col sm:flex-row items-center justify-between gap-4 bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
                <div class="text-xs text-slate-600 font-medium w-full sm:w-auto text-center sm:text-left">
                    Hiển thị tổng số <span class="font-bold text-slate-900" x-text="filteredReviews.length"></span> kết quả
                </div>

                <div class="flex items-center gap-1.5">
                    <button @click="if(currentPage > 1) currentPage--" 
                            :disabled="currentPage === 1" 
                            class="px-3 py-1.5 bg-white border border-slate-200 text-xs font-semibold rounded-xl text-slate-700 hover:bg-slate-50 disabled:opacity-40 disabled:cursor-not-allowed transition-colors">
                        &larr; Trước
                    </button>
                    
                    <div class="hidden md:flex items-center gap-1">
                        <template x-for="p in totalPages">
                            <button @click="currentPage = p" 
                                    class="w-8 h-8 rounded-xl text-xs font-bold transition-colors"
                                    :class="currentPage === p ? 'bg-brand-600 text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50'"
                                    x-text="p">
                            </button>
                        </template>
                    </div>

                    <button @click="if(currentPage < totalPages) currentPage++" 
                            :disabled="currentPage === totalPages" 
                            class="px-3 py-1.5 bg-white border border-slate-200 text-xs font-semibold rounded-xl text-slate-700 hover:bg-slate-50 disabled:opacity-40 disabled:cursor-not-allowed transition-colors">
                        Sau &rarr;
                    </button>
                </div>
            </div>

            <!-- Danh sách sản phẩm (Áp dụng Interactive Border: border-slate-200 -> hover:border-brand-400) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 min-h-[380px]">
                <template x-for="item in paginatedReviews" :key="item.id">
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-xl hover:border-brand-400 transition-all duration-300 flex flex-col justify-between overflow-hidden group">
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
                                        <h3 class="font-bold text-slate-900 text-base group-hover:text-brand-600 transition-colors" x-text="item.name"></h3>
                                    </div>
                                    <span class="px-2.5 py-0.5 rounded text-[10px] font-bold bg-brand-50 text-brand-700 uppercase" x-text="item.category"></span>
                                </div>
                                <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed" x-text="item.summary"></p>
                                <div class="text-[11px] text-slate-400" x-text="item.reviewsCount + ' lượt đánh giá thực tế'"></div>
                            </div>
                        </div>
                        <div class="px-6 py-4 bg-slate-50/50 border-t border-slate-100 flex items-center justify-between gap-3">
                            <button @click="openDetail(item)" class="text-xs font-semibold text-slate-700 hover:text-brand-600 transition-colors">
                                Xem chi tiết
                            </button>
                            <a :href="item.url" target="_blank" class="bg-brand-600 hover:bg-brand-700 text-white text-xs font-semibold px-5 py-2.5 rounded-xl shadow-xs transition-all hover:scale-105 flex items-center gap-1.5 shrink-0">
                                <span>Truy cập</span>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                            </a>
                        </div>
                    </div>
                </template>

                <!-- Thông báo nếu không tìm thấy kết quả -->
                <div x-show="filteredReviews.length === 0" class="col-span-full py-16 text-center space-y-2">
                    <p class="text-sm font-semibold text-slate-600">Không tìm thấy phần mềm phù hợp với tiêu chí lọc.</p>
                    <p class="text-xs text-slate-400">Vui lòng thử lại với từ khóa hoặc thay đổi khoảng sao.</p>
                </div>
            </div>
        </div>

        <!-- VIEW 3: CHI TIẾT BÀI REVIEW (DETAIL PAGE) -->
        <div x-show="currentTab === 'detail'" class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
            <button @click="switchTab('catalog')" class="text-xs font-bold text-brand-600 hover:underline">&larr; Quay lại danh sách</button>
            
            <template x-if="activeReview">
                <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-sm space-y-6">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 border-b border-slate-100 pb-6">
                        <div class="flex items-start gap-4">
                            <img :src="activeReview.logo" class="w-12 h-12 rounded-2xl object-cover border border-slate-200 shrink-0 mt-1" alt="">
                            <div>
                                <span class="px-2.5 py-0.5 rounded text-[10px] font-bold bg-brand-50 text-brand-700 uppercase" x-text="activeReview.category"></span>
                                <h1 class="text-3xl font-extrabold text-slate-900 mt-1" x-text="activeReview.name"></h1>
                                <p class="text-xs text-slate-500 mt-1" x-text="activeReview.summary"></p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 bg-amber-50 border border-amber-200 px-4 py-3 rounded-2xl">
                            <span class="text-2xl font-black text-amber-600" x-text="activeReview.rating"></span>
                            <div class="text-[11px] text-amber-800 font-medium">
                                <div>Điểm đánh giá chuẩn</div>
                                <div class="text-slate-500" x-text="'Dựa trên ' + activeReview.reviewsCount + ' review'"></div>
                            </div>
                        </div>
                    </div>

                    <div class="h-80 rounded-2xl overflow-hidden border border-slate-200">
                        <img :src="activeReview.image" class="w-full h-full object-cover" alt="">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 text-center">
                            <div class="text-xs text-slate-400">Mức giá tham khảo</div>
                            <div class="text-sm font-bold text-slate-800 mt-1" x-text="activeReview.pricing"></div>
                        </div>
                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 text-center">
                            <div class="text-xs text-slate-400">Độ dễ sử dụng</div>
                            <div class="text-sm font-bold text-slate-800 mt-1" x-text="activeReview.easeOfUse"></div>
                        </div>
                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 text-center">
                            <div class="text-xs text-slate-400">Hỗ trợ khách hàng</div>
                            <div class="text-sm font-bold text-slate-800 mt-1" x-text="activeReview.support"></div>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <h3 class="text-lg font-bold text-slate-900">Đánh giá chi tiết chuyên gia</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed" x-text="activeReview.fullDescription"></p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4">
                        <div class="p-6 bg-emerald-50/50 rounded-2xl border border-emerald-100 space-y-3">
                            <h4 class="font-bold text-emerald-800 text-sm">✅ Ưu điểm nổi bật</h4>
                            <ul class="space-y-2 text-xs text-slate-700">
                                <template x-for="pro in activeReview.pros">
                                    <li class="flex items-start gap-2"><span>•</span> <span x-text="pro"></span></li>
                                </template>
                            </ul>
                        </div>
                        <div class="p-6 bg-rose-50/50 rounded-2xl border border-rose-100 space-y-3">
                            <h4 class="font-bold text-rose-800 text-sm">❌ Nhược điểm cần lưu ý</h4>
                            <ul class="space-y-2 text-xs text-slate-700">
                                <template x-for="con in activeReview.cons">
                                    <li class="flex items-start gap-2"><span>•</span> <span x-text="con"></span></li>
                                </template>
                            </ul>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-slate-100 flex justify-end">
                        <a :href="activeReview.url" target="_blank" class="bg-brand-600 hover:bg-brand-700 text-white text-xs font-semibold px-6 py-3 rounded-xl shadow-md transition-all">Truy cập trang chủ chính thức &rarr;</a>
                    </div>
                </div>
            </template>
        </div>

    </main>
</div>
</x-app-review-layout>