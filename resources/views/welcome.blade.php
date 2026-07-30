<!DOCTYPE html>
<html lang="vi" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ScaleAds - Nền tảng Đánh giá & Xếp hạng Công nghệ Uy tín</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Google Fonts Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col justify-between selection:bg-purple-600 selection:text-white"
      x-data="{ 
          currentTab: 'home', 
          activeReview: null,
          searchQuery: '',
          selectedCategory: 'all',
          minRating: 1,
          currentPage: 1,
          itemsPerPage: 6,
          mobileMenuOpen: false,

          reviews: [
              { 
                  id: 1, 
                  name: 'ActiveCampaign', 
                  category: 'MARKETING', 
                  rating: 4.8, 
                  reviewsCount: 210, 
                  badge: 'Top Đánh giá', 
                  summary: 'Nền tảng tự động hóa marketing và CRM tích hợp AI mạnh mẽ cho doanh nghiệp.', 
                  image: 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80',
                  logo: 'https://images.unsplash.com/photo-1572044162444-ad60f128bdea?auto=format&fit=crop&w=100&q=80',
                  url: 'https://example.com',
                  pricing: 'Từ $29/tháng',
                  easeOfUse: '4.7/5',
                  support: '4.9/5',
                  pros: ['Giao diện trực quan, dễ làm quen', 'Hệ thống kịch bản automation cực mạnh', 'Tích hợp AI dự đoán hành vi khách hàng'],
                  cons: ['Chi phí tăng nhanh khi mở rộng contact', 'Báo cáo nâng cấp hơi phức tạp ở bản đầu'],
                  fullDescription: 'ActiveCampaign kết hợp tính năng email marketing, marketing automation, bán hàng và CRM vào trong một nền tảng duy nhất. Công cụ này phù hợp cho các doanh nghiệp vừa và nhỏ muốn tối ưu hóa tỷ lệ chuyển đổi khách hàng tự động.'
              },
              { 
                  id: 2, 
                  name: 'Paylocity', 
                  category: 'PAYROLL', 
                  rating: 4.7, 
                  reviewsCount: 95, 
                  badge: 'Phổ biến', 
                  summary: 'Giải pháp quản lý nhân sự, chấm công và bảng lương tự động chuyên sâu.', 
                  image: 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=800&q=80',
                  logo: 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=100&q=80',
                  url: 'https://example.com',
                  pricing: 'Liên hệ báo giá',
                  easeOfUse: '4.5/5',
                  support: '4.8/5',
                  pros: ['Quản lý bảng lương cực kỳ chính xác', 'Cổng thông tin nhân viên (Employee Self-Service) tốt', 'Bảo mật dữ liệu tuyệt đối'],
                  cons: ['Thời gian triển khai ban đầu lâu', 'Hỗ trợ kỹ thuật giờ cao điểm phản hồi chậm'],
                  fullDescription: 'Paylocity cung cấp hệ thống HCM toàn diện giúp tự động hóa mọi quy trình nhân sự từ khâu tuyển dụng, tính lương đến quản lý phúc lợi.'
              },
              { 
                  id: 3, 
                  name: 'Bricks Masons', 
                  category: 'E-COMMERCE', 
                  rating: 4.6, 
                  reviewsCount: 120, 
                  badge: 'Đã xác thực', 
                  summary: 'Nền tảng thương mại điện tử giúp tối ưu hóa chuỗi cung ứng và đơn hàng.', 
                  image: 'https://images.unsplash.com/photo-1556742049-0a67d553c2a5?auto=format&fit=crop&w=800&q=80',
                  logo: 'https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=100&q=80',
                  url: 'https://example.com',
                  pricing: 'Từ $49/tháng',
                  easeOfUse: '4.4/5',
                  support: '4.6/5',
                  pros: ['Quản lý kho hàng đa kênh thông minh', 'Đồng bộ đơn hàng thời gian thực'],
                  cons: ['Giao diện trang quản trị hơi rối cho người mới'],
                  fullDescription: 'Giải pháp toàn diện giúp các cửa hàng thương mại điện tử quản lý nguồn hàng, vận chuyển và tối ưu doanh thu hiệu quả.'
              },
              { 
                  id: 4, 
                  name: 'Success.co', 
                  category: 'PRODUCTIVITY', 
                  rating: 4.9, 
                  reviewsCount: 150, 
                  badge: 'Đã xác thực', 
                  summary: 'Phần mềm quản lý cộng tác nhóm thông minh, tối ưu hóa năng suất làm việc từ xa.', 
                  image: 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800&q=80',
                  logo: 'https://images.unsplash.com/photo-1531403009284-440f080d1e12?auto=format&fit=crop&w=100&q=80',
                  url: 'https://example.com',
                  pricing: 'Miễn phí / $12 user',
                  easeOfUse: '5.0/5',
                  support: '4.8/5',
                  pros: ['Tốc độ tải cực nhanh', 'Bố cục quản lý dự án linh hoạt (Kanban, List, Timeline)'],
                  cons: ['Thiếu một số tính năng báo cáo chuyên sâu nâng cao'],
                  fullDescription: 'Success.co mang lại trải nghiệm làm việc nhóm liền mạch, giúp các team phân chia công việc và theo dõi tiến độ dễ dàng.'
              },
              { 
                  id: 5, 
                  name: 'HubSpot CRM', 
                  category: 'MARKETING', 
                  rating: 4.7, 
                  reviewsCount: 340, 
                  badge: 'Top Đánh giá', 
                  summary: 'Hệ thống CRM toàn diện cho đội ngũ bán hàng, marketing và dịch vụ khách hàng.', 
                  image: 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=800&q=80',
                  logo: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80',
                  url: 'https://example.com',
                  pricing: 'Miễn phí / Từ $45',
                  easeOfUse: '4.8/5',
                  support: '4.7/5',
                  pros: ['Dễ dàng bắt đầu với gói miễn phí', 'Giao diện quản lý pipeline cực kỳ trực quan'],
                  cons: ['Chi phí bản Enterprise khá cao'],
                  fullDescription: 'HubSpot cung cấp bộ công cụ mạnh mẽ giúp đồng bộ hóa dữ liệu khách hàng từ lúc tiếp cận đến khi chốt deal thành công.'
              },
              { 
                  id: 6, 
                  name: 'Gusto Payroll', 
                  category: 'PAYROLL', 
                  rating: 4.6, 
                  reviewsCount: 180, 
                  badge: 'Phổ biến', 
                  summary: 'Dịch vụ tính lương, thuế và quản lý phúc lợi tối ưu cho doanh nghiệp nhỏ.', 
                  image: 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=800&q=80',
                  logo: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=100&q=80',
                  url: 'https://example.com',
                  pricing: 'Từ $40 + $6/user',
                  easeOfUse: '4.6/5',
                  support: '4.5/5',
                  pros: ['Tự động hóa tờ khai thuế hoàn hảo', 'Thiết lập nhanh chóng'],
                  cons: ['Tính năng nhân sự nâng cao còn hạn chế'],
                  fullDescription: 'Gusto giúp các công ty vừa và nhỏ xử lý bảng lương, bảo hiểm y tế và các khoản đóng góp phúc lợi một cách nhanh chóng.'
              },
              { 
                  id: 7, 
                  name: 'Shopify Plus', 
                  category: 'E-COMMERCE', 
                  rating: 4.8, 
                  reviewsCount: 290, 
                  badge: 'Cao cấp', 
                  summary: 'Nền tảng thương mại điện tử quy mô lớn cho các thương hiệu toàn cầu.', 
                  image: 'https://images.unsplash.com/photo-1472851294608-062f824d29cc?auto=format&fit=crop&w=800&q=80',
                  logo: 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=100&q=80',
                  url: 'https://example.com',
                  pricing: 'Từ $2,000/tháng',
                  easeOfUse: '4.7/5',
                  support: '4.9/5',
                  pros: ['Băng thông chịu tải cực lớn vào mùa cao điểm', 'Hệ sinh thái app mở rộng khổng lồ'],
                  cons: ['Phí duy trì hàng tháng cao'],
                  fullDescription: 'Shopify Plus là giải pháp thương mại điện tử doanh nghiệp giúp tự động hóa vận hành bán hàng đa kênh với độ ổn định tuyệt đối.'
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
              let end = start + parseInt(this.itemsPerPage);
              return this.filteredReviews.slice(start, end);
          },

          init() {
              this.$watch('searchQuery', () => this.currentPage = 1);
              this.$watch('selectedCategory', () => this.currentPage = 1);
              this.$watch('minRating', () => this.currentPage = 1);
              this.$watch('itemsPerPage', () => this.currentPage = 1);
          },

          openDetail(review) {
              this.activeReview = review;
              this.currentTab = 'detail';
              this.mobileMenuOpen = false;
              window.scrollTo({ top: 0, behavior: 'smooth' });
          },

          switchTab(tab) {
              this.currentTab = tab;
              this.mobileMenuOpen = false;
              window.scrollTo({ top: 0, behavior: 'smooth' });
          }
      }">

    <!-- Header / Navbar -->
    <header class="bg-white/95 backdrop-blur-md border-b border-slate-100 sticky top-0 z-50 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="#" @click.prevent="switchTab('home')" class="flex items-center gap-3 group cursor-pointer">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-purple-600 to-indigo-600 text-white font-black flex items-center justify-center text-lg shadow-md shadow-purple-600/30 group-hover:scale-105 transition-transform">
                    S
                </div>
                <div>
                    <span class="font-extrabold text-slate-900 tracking-wider text-base block leading-none">SCALEADS</span>
                    <span class="text-[10px] font-semibold text-purple-600 tracking-widest uppercase">Review & Ratings</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-8 text-xs font-semibold text-slate-600">
                <a href="#" @click.prevent="switchTab('home')" :class="currentTab === 'home' ? 'text-purple-600' : 'hover:text-purple-600'" class="transition-colors">Trang chủ</a>
                <a href="#" @click.prevent="switchTab('catalog')" :class="currentTab === 'catalog' ? 'text-purple-600' : 'hover:text-purple-600'" class="transition-colors">Danh sách Review</a>
                <a href="#" @click.prevent="switchTab('leaderboard')" :class="currentTab === 'leaderboard' ? 'text-purple-600' : 'hover:text-purple-600'" class="transition-colors">Bảng xếp hạng</a>
                <a href="#" @click.prevent="switchTab('about')" :class="currentTab === 'about' ? 'text-purple-600' : 'hover:text-purple-600'" class="transition-colors">Về chúng tôi</a>
                <a href="#" @click.prevent="switchTab('contact')" :class="currentTab === 'contact' ? 'text-purple-600' : 'hover:text-purple-600'" class="transition-colors">Liên hệ</a>
            </nav>

            <div class="hidden md:flex items-center gap-3">
                <a href="#" @click.prevent="switchTab('contact')" class="text-xs font-semibold text-slate-600 hover:text-purple-600 px-3 py-2 transition-colors">Gửi yêu cầu review</a>
                <a href="#" @click.prevent="switchTab('catalog')" class="bg-purple-600 hover:bg-purple-700 text-white text-xs font-semibold px-6 py-2.5 rounded-xl shadow-sm shadow-purple-600/30 transition-all hover:scale-[1.02]">Khám phá ngay</a>
            </div>

            <div class="md:hidden flex items-center">
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center text-slate-700 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>

        <div x-show="mobileMenuOpen" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="md:hidden bg-white border-b border-slate-200 px-4 pt-3 pb-6 space-y-3 shadow-lg">
            <nav class="flex flex-col space-y-3 text-xs font-semibold text-slate-700">
                <a href="#" @click.prevent="switchTab('home')" :class="currentTab === 'home' ? 'text-purple-600 bg-purple-50' : ''" class="px-3 py-2 rounded-xl transition-colors">Trang chủ</a>
                <a href="#" @click.prevent="switchTab('catalog')" :class="currentTab === 'catalog' ? 'text-purple-600 bg-purple-50' : ''" class="px-3 py-2 rounded-xl transition-colors">Danh sách Review</a>
                <a href="#" @click.prevent="switchTab('leaderboard')" :class="currentTab === 'leaderboard' ? 'text-purple-600 bg-purple-50' : ''" class="px-3 py-2 rounded-xl transition-colors">Bảng xếp hạng</a>
                <a href="#" @click.prevent="switchTab('about')" :class="currentTab === 'about' ? 'text-purple-600 bg-purple-50' : ''" class="px-3 py-2 rounded-xl transition-colors">Về chúng tôi</a>
                <a href="#" @click.prevent="switchTab('contact')" :class="currentTab === 'contact' ? 'text-purple-600 bg-purple-50' : ''" class="px-3 py-2 rounded-xl transition-colors">Liên hệ</a>
            </nav>
            <div class="pt-3 border-t border-slate-100 flex flex-col gap-2">
                <a href="#" @click.prevent="switchTab('contact')" class="w-full text-center py-2.5 text-xs font-semibold text-slate-700 bg-slate-100 rounded-xl">Gửi yêu cầu review</a>
                <a href="#" @click.prevent="switchTab('catalog')" class="w-full text-center py-2.5 text-xs font-semibold text-white bg-purple-600 rounded-xl shadow-sm">Khám phá ngay</a>
            </div>
        </div>
    </header>

    <!-- MAIN DYNAMIC VIEWS -->
    <main class="flex-grow">

        <!-- VIEW 1: TRANG CHỦ (HOME) -->
        <div x-show="currentTab === 'home'" class="space-y-16 pb-16">
            <div class="bg-gradient-to-b from-white via-slate-50 to-slate-100 border-b border-slate-200/60 py-20">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                    <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-purple-50 text-purple-700 border border-purple-100">
                            ⭐ Nền tảng kiểm định và chấm điểm phần mềm minh bạch
                        </span>
                        <h1 class="text-4xl sm:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                            Đánh giá chân thực, <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-indigo-600">Lựa chọn thông minh</span>
                        </h1>
                        <p class="text-sm sm:text-base text-slate-600 max-w-xl mx-auto lg:mx-0 leading-relaxed">
                            Cung cấp thông số phân tích kỹ thuật chi tiết, ưu nhược điểm khách quan và đánh giá từ cộng đồng chuyên gia công nghệ.
                        </p>
                        <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4 pt-2">
                            <button @click="switchTab('catalog')" class="bg-purple-600 hover:bg-purple-700 text-white font-semibold text-xs px-7 py-3.5 rounded-xl shadow-md shadow-purple-600/30 transition-all">Khám phá ngay</button>
                            <button @click="switchTab('leaderboard')" class="bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold text-xs px-6 py-3.5 rounded-xl transition-all">Bảng xếp hạng Top</button>
                        </div>
                    </div>
                    <div class="lg:col-span-5">
                        <img src="https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=800&q=80" alt="Review Dashboard" class="rounded-2xl shadow-xl border border-slate-200 object-cover w-full h-80">
                    </div>
                </div>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-extrabold text-slate-900">Bài đánh giá nổi bật</h2>
                        <p class="text-xs text-slate-500">Các phần mềm và dịch vụ được chuyên gia chấm điểm cao gần đây</p>
                    </div>
                    <button @click="switchTab('catalog')" class="text-xs font-bold text-purple-600 hover:text-purple-700 transition-colors">Xem tất cả &rarr;</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <template x-for="item in reviews.slice(0, 3)" :key="item.id">
                        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-xl hover:border-purple-200 transition-all duration-300 flex flex-col justify-between overflow-hidden group">
                            <div>
                                <div @click="openDetail(item)" class="relative h-44 overflow-hidden bg-slate-100 cursor-pointer">
                                    <img :src="item.image" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    <span class="absolute top-3 right-3 bg-white/90 backdrop-blur-xs px-2.5 py-1 rounded-full text-xs font-bold text-amber-700 shadow-xs flex items-center gap-1">
                                        <span>★</span> <span x-text="item.rating"></span>
                                    </span>
                                </div>
                                <div class="p-6 space-y-3">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-2.5 cursor-pointer" @click="openDetail(item)">
                                            <img :src="item.logo" class="w-6 h-6 rounded-lg object-cover border border-slate-200 shrink-0">
                                            <h3 class="font-bold text-slate-900 text-base group-hover:text-purple-600 transition-colors" x-text="item.name"></h3>
                                        </div>
                                        <span class="px-2.5 py-0.5 rounded text-[10px] font-bold bg-purple-50 text-purple-700 uppercase" x-text="item.category"></span>
                                    </div>
                                    <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed" x-text="item.summary"></p>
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
                    </template>
                </div>
            </div>
        </div>

        <!-- VIEW 2: DANH SÁCH REVIEW (CATALOG) -->
        <div x-show="currentTab === 'catalog'" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
            <div class="text-center space-y-2">
                <h2 class="text-3xl font-extrabold text-slate-900">Thư viện Đánh giá Công nghệ</h2>
                <p class="text-xs sm:text-sm text-slate-500">Tra cứu thông số, ưu nhược điểm và lựa chọn công cụ phù hợp</p>
            </div>

            <!-- Bảng bộ lọc (Đồng bộ chiều cao input, select, slider) -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200 grid grid-cols-1 lg:grid-cols-12 gap-4 items-center">
                <div class="lg:col-span-5">
                    <input type="text" x-model="searchQuery" placeholder="Tìm kiếm tên phần mềm, công cụ..." class="w-full h-[42px] px-4 text-xs bg-slate-50 border border-slate-200 focus:bg-white focus:border-purple-500 rounded-xl outline-none" />
                </div>
                <div class="lg:col-span-3">
                    <select x-model="selectedCategory" class="w-full h-[42px] px-3.5 border border-slate-200 rounded-xl text-xs text-slate-700 bg-slate-50 outline-none">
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
                        <span class="text-purple-600 font-bold" x-text="minRating + ' ⭐'"></span>
                    </div>
                    <input type="range" x-model="minRating" min="1" max="5" step="0.1" class="w-full h-1 accent-purple-600 cursor-pointer">
                </div>
            </div>

            <!-- KHU VỰC PHÂN TRANG ĐẶT Ở ĐẦU DANH SÁCH -->
            <div x-show="filteredReviews.length > 0" class="flex flex-col sm:flex-row items-center justify-between gap-4 bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
                <!-- Bên trái: Chọn số lượng hiển thị (5, 10, 15, 20, 50) -->
                <div class="flex items-center gap-2 text-xs text-slate-600 font-medium w-full sm:w-auto justify-center sm:justify-start">
                    <span>Hiển thị:</span>
                    <select x-model="itemsPerPage" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-1.5 text-xs text-slate-800 font-semibold outline-none focus:border-purple-500">
                        <option value="5">5</option>
                        <option value="10">10</option>
                        <option value="15">15</option>
                        <option value="20">20</option>
                        <option value="50">50</option>
                    </select>
                    <span>trên tổng số <span class="font-bold text-slate-900" x-text="filteredReviews.length"></span> kết quả</span>
                </div>

                <!-- Bên phải: Điều hướng chuyển trang -->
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
                                    :class="currentPage === p ? 'bg-purple-600 text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50'"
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

            <!-- Danh sách sản phẩm -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 min-h-[380px]">
                <template x-for="item in paginatedReviews" :key="item.id">
                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-xl hover:border-purple-200 transition-all duration-300 flex flex-col justify-between overflow-hidden group">
                        <div>
                            <div @click="openDetail(item)" class="relative h-44 overflow-hidden bg-slate-100 cursor-pointer">
                                <img :src="item.image" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <span class="absolute top-3 right-3 bg-white/90 backdrop-blur-xs px-2.5 py-1 rounded-full text-xs font-bold text-amber-700 shadow-xs flex items-center gap-1">
                                    <span>★</span> <span x-text="item.rating"></span>
                                </span>
                            </div>
                            <div class="p-6 space-y-3">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2.5 cursor-pointer" @click="openDetail(item)">
                                        <img :src="item.logo" class="w-6 h-6 rounded-lg object-cover border border-slate-200 shrink-0">
                                        <h3 class="font-bold text-slate-900 text-base group-hover:text-purple-600 transition-colors" x-text="item.name"></h3>
                                    </div>
                                    <span class="px-2.5 py-0.5 rounded text-[10px] font-bold bg-purple-50 text-purple-700 uppercase" x-text="item.category"></span>
                                </div>
                                <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed" x-text="item.summary"></p>
                                <div class="text-[11px] text-slate-400" x-text="item.reviewsCount + ' lượt đánh giá thực tế'"></div>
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
                </template>

                <!-- Thông báo nếu không tìm thấy kết quả -->
                <div x-show="filteredReviews.length === 0" class="col-span-full py-16 text-center space-y-2">
                    <p class="text-sm font-semibold text-slate-600">Không tìm thấy phần mềm phù hợp với tiêu chí lọc.</p>
                    <p class="text-xs text-slate-400">Vui lòng thử lại với từ khóa hoặc thay đổi khoảng sao.</p>
                </div>
            </div>
        </div>

        <!-- VIEW 3: CHI TIẾT BÀI REVIEW (DETAIL PAGE) -->
        <div x-show="currentTab === 'detail' && activeReview" class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
            <button @click="switchTab('catalog')" class="text-xs font-bold text-purple-600 hover:underline">&larr; Quay lại danh sách</button>
            
            <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-sm space-y-6">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 border-b border-slate-100 pb-6">
                    <div class="flex items-start gap-4">
                        <img :src="activeReview?.logo" class="w-12 h-12 rounded-2xl object-cover border border-slate-200 shrink-0 mt-1">
                        <div>
                            <span class="px-2.5 py-0.5 rounded text-[10px] font-bold bg-purple-50 text-purple-700 uppercase" x-text="activeReview?.category"></span>
                            <h1 class="text-3xl font-extrabold text-slate-900 mt-1" x-text="activeReview?.name"></h1>
                            <p class="text-xs text-slate-500 mt-1" x-text="activeReview?.summary"></p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 bg-amber-50 border border-amber-200 px-4 py-3 rounded-2xl">
                        <span class="text-2xl font-black text-amber-600" x-text="activeReview?.rating"></span>
                        <div class="text-[11px] text-amber-800 font-medium">
                            <div>Điểm đánh giá chuẩn</div>
                            <div class="text-slate-500" x-text="'Dựa trên ' + activeReview?.reviewsCount + ' review'"></div>
                        </div>
                    </div>
                </div>

                <div class="h-80 rounded-2xl overflow-hidden border border-slate-200">
                    <img :src="activeReview?.image" class="w-full h-full object-cover">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 text-center">
                        <div class="text-xs text-slate-400">Mức giá tham khảo</div>
                        <div class="text-sm font-bold text-slate-800 mt-1" x-text="activeReview?.pricing"></div>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 text-center">
                        <div class="text-xs text-slate-400">Độ dễ sử dụng</div>
                        <div class="text-sm font-bold text-slate-800 mt-1" x-text="activeReview?.easeOfUse"></div>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 text-center">
                        <div class="text-xs text-slate-400">Hỗ trợ khách hàng</div>
                        <div class="text-sm font-bold text-slate-800 mt-1" x-text="activeReview?.support"></div>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="text-lg font-bold text-slate-900">Đánh giá chi tiết chuyên gia</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed" x-text="activeReview?.fullDescription"></p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4">
                    <div class="p-6 bg-emerald-50/50 rounded-2xl border border-emerald-100 space-y-3">
                        <h4 class="font-bold text-emerald-800 text-sm">✅ Ưu điểm nổi bật</h4>
                        <ul class="space-y-2 text-xs text-slate-700">
                            <template x-for="pro in activeReview?.pros">
                                <li class="flex items-start gap-2"><span>•</span> <span x-text="pro"></span></li>
                            </template>
                        </ul>
                    </div>
                    <div class="p-6 bg-rose-50/50 rounded-2xl border border-rose-100 space-y-3">
                        <h4 class="font-bold text-rose-800 text-sm">❌ Nhược điểm cần lưu ý</h4>
                        <ul class="space-y-2 text-xs text-slate-700">
                            <template x-for="con in activeReview?.cons">
                                <li class="flex items-start gap-2"><span>•</span> <span x-text="con"></span></li>
                            </template>
                        </ul>
                    </div>
                </div>

                <div class="pt-6 border-t border-slate-100 flex justify-end">
                    <a :href="activeReview?.url" target="_blank" class="bg-purple-600 hover:bg-purple-700 text-white text-xs font-semibold px-6 py-3 rounded-xl shadow-md transition-all">Truy cập trang chủ chính thức &rarr;</a>
                </div>
            </div>
        </div>

        <!-- VIEW 4: BẢNG XẾP HẠNG (LEADERBOARD) -->
        <div x-show="currentTab === 'leaderboard'" class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
            <div class="text-center space-y-2">
                <h2 class="text-3xl font-extrabold text-slate-900">Bảng Xếp Hạng Top Software</h2>
                <p class="text-xs sm:text-sm text-slate-500">Xếp hạng dựa trên điểm bình chọn thực tế và kiểm duyệt kỹ thuật</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                <div class="divide-y divide-slate-100">
                    <template x-for="(item, index) in reviews" :key="item.id">
                        <div class="p-4 sm:p-6 flex items-center justify-between gap-4 hover:bg-slate-50/50 transition-colors">
                            <div class="flex items-center gap-4">
                                <div class="w-8 h-8 rounded-xl font-black text-xs flex items-center justify-center shrink-0"
                                     :class="index === 0 ? 'bg-amber-400 text-white' : (index === 1 ? 'bg-slate-300 text-slate-800' : (index === 2 ? 'bg-amber-700 text-white' : 'bg-slate-100 text-slate-600'))"
                                     x-text="'#' + (index + 1)">
                                </div>
                                <div class="flex items-center gap-3">
                                    <img :src="item.logo" class="w-8 h-8 rounded-lg object-cover border border-slate-200 shrink-0">
                                    <div>
                                        <h4 class="font-bold text-slate-900 text-sm" x-text="item.name"></h4>
                                        <span class="text-[10px] text-purple-600 font-semibold uppercase" x-text="item.category"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-6">
                                <div class="text-right">
                                    <div class="text-xs font-bold text-amber-600">⭐ <span x-text="item.rating"></span></div>
                                    <div class="text-[10px] text-slate-400" x-text="item.reviewsCount + ' đánh giá'"></div>
                                </div>
                                <button @click="openDetail(item)" class="px-3.5 py-2 bg-purple-50 text-purple-700 hover:bg-purple-100 rounded-xl text-xs font-semibold transition-colors">Xem review</button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- VIEW 5: VỀ CHÚNG TÔI (ABOUT) -->
        <div x-show="currentTab === 'about'" class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-6">
            <h2 class="text-3xl font-extrabold text-slate-900 text-center">Về ScaleAds Review</h2>
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed text-center max-w-2xl mx-auto">
                ScaleAds là nền tảng độc lập chuyên cung cấp thông tin kiểm định, đánh giá phần mềm và giải pháp công nghệ kinh doanh. Mục tiêu của chúng tôi là mang lại dữ liệu minh bạch, giúp doanh nghiệp tiết kiệm thời gian và chi phí khi lựa chọn công nghệ.
            </p>
        </div>

        <!-- VIEW 6: LIÊN HỆ (CONTACT) -->
        <div x-show="currentTab === 'contact'" class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
                <div class="text-center space-y-2">
                    <h2 class="text-2xl font-extrabold text-slate-900">Liên hệ hoặc Đăng ký Review</h2>
                    <p class="text-xs text-slate-500">Gửi thông tin phần mềm hoặc sản phẩm của bạn để đội ngũ ScaleAds kiểm định.</p>
                </div>
                <form @submit.prevent="alert('Gửi thông tin thành công! Chúng tôi sẽ liên hệ lại sớm.')" class="space-y-4">
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Họ và tên</label>
                        <input type="text" required class="w-full mt-1 px-4 py-2.5 text-xs bg-slate-50 border border-slate-200 rounded-xl outline-none">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Email doanh nghiệp</label>
                        <input type="email" required class="w-full mt-1 px-4 py-2.5 text-xs bg-slate-50 border border-slate-200 rounded-xl outline-none">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Nội dung yêu cầu</label>
                        <textarea rows="4" required class="w-full mt-1 px-4 py-2.5 text-xs bg-slate-50 border border-slate-200 rounded-xl outline-none"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white text-xs font-semibold py-3 rounded-xl shadow-md transition-all">Gửi yêu cầu</button>
                </form>
            </div>
        </div>

    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200/60 py-12 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-8 text-xs text-slate-500 pb-8 border-b border-slate-100">
            <div class="space-y-3">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-xl bg-purple-600 text-white font-black flex items-center justify-center text-sm">S</div>
                    <span class="font-extrabold text-slate-900 text-sm tracking-wider">SCALEADS</span>
                </div>
                <p class="text-slate-400 leading-relaxed">Nền tảng kiểm định và đánh giá công nghệ doanh nghiệp hàng đầu.</p>
            </div>
            <div>
                <h4 class="font-bold text-slate-800 text-xs uppercase tracking-wider mb-3">Khám phá</h4>
                <ul class="space-y-2">
                    <li><a href="#" @click.prevent="switchTab('catalog')" class="hover:text-purple-600">Danh mục Review</a></li>
                    <li><a href="#" @click.prevent="switchTab('leaderboard')" class="hover:text-purple-600">Bảng xếp hạng</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold text-slate-800 text-xs uppercase tracking-wider mb-3">Hỗ trợ</h4>
                <ul class="space-y-2">
                    <li><a href="#" @click.prevent="switchTab('contact')" class="hover:text-purple-600">Gửi yêu cầu đánh giá</a></li>
                    <li><a href="#" @click.prevent="switchTab('about')" class="hover:text-purple-600">Chính sách kiểm định</a></li>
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

</body>
</html>