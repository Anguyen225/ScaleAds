<x-app-review-layout>
<div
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
                  name: 'Binance', 
                  category: 'EXCHANGE', 
                  rating: 4.8, 
                  reviewsCount: 1250, 
                  badge: 'Top Sàn Giao Dịch', 
                  summary: 'Sàn giao dịch tiền mã hóa lớn nhất thế giới với khối lượng thanh khoản và hệ sinh thái Web3 toàn diện.', 
                  image: 'https://images.unsplash.com/photo-1621416894569-0f39ed31d247?auto=format&fit=crop&w=800&q=80',
                  logo: 'https://images.unsplash.com/photo-1622630998477-20aa696ecb05?auto=format&fit=crop&w=100&q=80',
                  url: 'https://example.com',
                  pricing: 'Phí giao dịch từ 0.1%',
                  easeOfUse: '4.8/5',
                  support: '4.7/5',
                  pros: ['Thanh khoản cực kỳ cao, khớp lệnh tức thì', 'Hỗ trợ hàng trăm cặp giao dịch Spot & Futures', 'Bảo hiểm SAFU bảo vệ tài sản người dùng'],
                  cons: ['Yêu cầu xác minh danh tính (KYC) nghiêm ngặt', 'Giao diện nhiều tính năng có thể gây rối cho người mới'],
                  fullDescription: 'Binance cung cấp giải pháp giao dịch tài sản số toàn diện với các công cụ tài chính đa dạng, bảo mật nhiều lớp và hệ sinh thái blockchain hàng đầu.'
              },
              { 
                  id: 2, 
                  name: 'MetaMask', 
                  category: 'WALLET', 
                  rating: 4.7, 
                  reviewsCount: 890, 
                  badge: 'Phổ biến', 
                  summary: 'Ví Web3 phi tập trung hàng đầu giúp tương tác mượt mà với các dApp và mạng lưới EVM.', 
                  image: 'https://images.unsplash.com/photo-1639762681485-074b7f938ba0?auto=format&fit=crop&w=800&q=80',
                  logo: 'https://images.unsplash.com/photo-1642104704074-907c0698cbd9?auto=format&fit=crop&w=100&q=80',
                  url: 'https://example.com',
                  pricing: 'Miễn phí (Phí gas mạng)',
                  easeOfUse: '4.5/5',
                  support: '4.6/5',
                  pros: ['Tương thích rộng rãi với hầu hết các mạng lưới EVM', 'Kiểm soát tuyệt đối khóa bảo mật (Private Key)', 'Tích hợp tính năng swap token trực tiếp'],
                  cons: ['Cần bảo quản cụm từ khôi phục cẩn thận (mất là mất tài sản)', 'Phí swap trực tiếp trong ví đôi khi cao hơn sàn'],
                  fullDescription: 'MetaMask là cầu nối không thể thiếu để người dùng tham gia thế giới tài chính phi tập trung (DeFi), NFT và các ứng dụng Web3.'
              },
              { 
                  id: 3, 
                  name: 'Uniswap V3', 
                  category: 'DEFI', 
                  rating: 4.6, 
                  reviewsCount: 610, 
                  badge: 'Đã Audit', 
                  summary: 'Giao thức thanh khoản tự động (AMM) hàng đầu trên nền tảng Ethereum và đa chuỗi.', 
                  image: 'https://images.unsplash.com/photo-1639762681485-074b7f938ba0?auto=format&fit=crop&w=800&q=80',
                  logo: 'https://images.unsplash.com/photo-1622630998477-20aa696ecb05?auto=format&fit=crop&w=100&q=80',
                  url: 'https://example.com',
                  pricing: 'Phí pool từ 0.01% - 1%',
                  easeOfUse: '4.4/5',
                  support: '4.5/5',
                  pros: ['Giao dịch phi tập trung không cần trung gian', 'Cơ chế tập trung thanh khoản (Concentrated Liquidity) tối ưu lợi nhuận', 'Mã nguồn minh bạch đã được kiểm toán'],
                  cons: ['Rủi ro biến động giá tạm thời (Impermanent Loss) cho người cung cấp thanh khoản', 'Phí gas mạng Ethereum có thể cao khi mạng bận'],
                  fullDescription: 'Uniswap mang lại giải pháp trao đổi token tự động hoàn toàn phi tập trung, cho phép bất kỳ ai cũng có thể kết nối ví và giao dịch nhanh chóng.'
              },
              { 
                  id: 4, 
                  name: 'Ledger Nano X', 
                  category: 'SECURITY', 
                  rating: 4.9, 
                  reviewsCount: 740, 
                  badge: 'Bảo mật tuyệt đối', 
                  summary: 'Ví cứng phần cứng lưu trữ khóa bí mật ngoại tuyến, chống mọi hình thức tấn công trực tuyến.', 
                  image: 'https://images.unsplash.com/photo-1642104704074-907c0698cbd9?auto=format&fit=crop&w=800&q=80',
                  logo: 'https://images.unsplash.com/photo-1639762681485-074b7f938ba0?auto=format&fit=crop&w=100&q=80',
                  url: 'https://example.com',
                  pricing: '$149',
                  easeOfUse: '4.7/5',
                  support: '4.8/5',
                  pros: ['Độ an toàn cao cấp với chip Secure Element', 'Hỗ trợ quản lý hàng nghìn loại tiền mã hóa qua ứng dụng Ledger Live', 'Kết nối Bluetooth tiện lợi với điện thoại'],
                  cons: ['Thiết bị phần cứng có chi phí mua ban đầu', 'Cần thao tác trực tiếp trên thiết bị để xác nhận giao dịch'],
                  fullDescription: 'Ledger Nano X là giải pháp vàng để bảo vệ tài sản số khỏi các nguy cơ hack ví nóng hay mã độc trình duyệt.'
              },
              { 
                  id: 5, 
                  name: 'Bybit', 
                  category: 'EXCHANGE', 
                  rating: 4.7, 
                  reviewsCount: 920, 
                  badge: 'Top Phái Sinh', 
                  summary: 'Sàn giao dịch phái sinh và spot chuyên nghiệp, tốc độ khớp lệnh cực nhanh và ổn định.', 
                  image: 'https://images.unsplash.com/photo-1621416894569-0f39ed31d247?auto=format&fit=crop&w=800&q=80',
                  logo: 'https://images.unsplash.com/photo-1622630998477-20aa696ecb05?auto=format&fit=crop&w=100&q=80',
                  url: 'https://example.com',
                  pricing: 'Phí maker/taker cạnh tranh',
                  easeOfUse: '4.6/5',
                  support: '4.7/5',
                  pros: ['Hệ thống giao dịch phái sinh mượt mà, không giật lag', 'Chương trình thưởng và Launchpad hấp dẫn', 'Hỗ trợ khách hàng 24/7 chuyên nghiệp'],
                  cons: ['Rủi ro đòn bẩy cao nếu thiếu kinh nghiệm quản lý vốn', 'Yêu cầu hoàn thành KYC để sử dụng đầy đủ tính năng'],
                  fullDescription: 'Bybit là lựa chọn hàng đầu của các trader chuyên nghiệp nhờ vào công cụ phân tích kỹ thuật sâu và hạ tầng kỹ thuật vững chắc.'
              },
              { 
                  id: 6, 
                  name: 'Phantom Wallet', 
                  category: 'WALLET', 
                  rating: 4.6, 
                  reviewsCount: 510, 
                  badge: 'Phổ biến', 
                  summary: 'Ví Web3 thân thiện, mượt mà tối ưu hóa riêng cho hệ sinh thái Solana và đa chuỗi.', 
                  image: 'https://images.unsplash.com/photo-1639762681485-074b7f938ba0?auto=format&fit=crop&w=800&q=80',
                  logo: 'https://images.unsplash.com/photo-1642104704074-907c0698cbd9?auto=format&fit=crop&w=100&q=80',
                  url: 'https://example.com',
                  pricing: 'Miễn phí',
                  easeOfUse: '4.9/5',
                  support: '4.6/5',
                  pros: ['Giao diện cực kỳ trực quan và dễ sử dụng', 'Tốc độ xử lý giao dịch cực nhanh trên mạng lưới Solana', 'Tích hợp quản lý NFT và staking trực tiếp'],
                  cons: ['Bảo mật phụ thuộc vào thiết bị cá nhân', 'Hạn chế một số chuỗi EVM phức tạp ở các phiên bản cũ'],
                  fullDescription: 'Phantom đem lại trải nghiệm lưu trữ và giao dịch tài sản số tối ưu, nhanh chóng với chi phí giao dịch siêu rẻ.'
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

    <!-- MAIN DYNAMIC VIEWS -->
    <main class="flex-grow">

        <!-- VIEW 1: TRANG CHỦ CRYPTO (HOME) -->
        <div x-show="currentTab === 'home'" class="space-y-16 pb-16">
            
            

            <!-- Hero Section Tối Ưu Cho Crypto -->
            <div class="bg-gradient-to-b from-white via-slate-50 to-slate-100 border-b border-slate-200/60 py-16">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                    <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-brand-50 text-brand-700 border border-brand-100">
                            🛡️ Dữ liệu Audit, Review Sàn Giao Dịch & Dự Án Web3 Độc Lập
                        </span>
                        <h1 class="text-4xl sm:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                            Đầu tư Crypto thông minh, <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-600 to-indigo-600">Tránh xa rủi ro lừa đảo</span>
                        </h1>
                        <p class="text-sm sm:text-base text-slate-600 max-w-xl mx-auto lg:mx-0 leading-relaxed">
                            Hệ thống đánh giá chuyên sâu về độ an toàn bảo mật, phí giao dịch, thanh khoản và phân tích minh bạch từ cộng đồng trader chuyên nghiệp.
                        </p>
                        <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4 pt-2">
                            <button @click="switchTab('catalog')" class="bg-brand-600 hover:bg-brand-700 text-white font-semibold text-xs px-7 py-3.5 rounded-xl shadow-md shadow-brand-600/30 transition-all">Khám phá danh sách Sàn & Token</button>
                            <button @click="switchTab('leaderboard')" class="bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold text-xs px-6 py-3.5 rounded-xl transition-all">Bảng xếp hạng bảo mật</button>
                        </div>
                    </div>
                    <div class="lg:col-span-5">
                        <div class="relative bg-slate-900 p-2 rounded-2xl shadow-xl border border-slate-800">
                            <img src="https://images.unsplash.com/photo-1621416894569-0f39ed31d247?auto=format&fit=crop&w=800&q=80" alt="Crypto Dashboard" class="rounded-xl object-cover w-full h-72 opacity-90">
                            <div class="absolute bottom-4 left-4 right-4 bg-slate-900/90 backdrop-blur-md p-3 rounded-xl border border-slate-800 flex items-center justify-between">
                                <div class="text-xs text-slate-100">
                                    <p class="font-bold text-brand-400">Trạng thái thị trường</p>
                                    <p class="text-[10px] text-slate-400">Độ tin cậy tổng thể hệ thống: 98.4%</p>
                                </div>
                                <span class="px-2.5 py-1 rounded-lg bg-brand-500/20 text-brand-400 text-xs font-bold">An toàn</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Danh sách Sàn giao dịch & Ví tiêu biểu -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-extrabold text-slate-900">Sàn giao dịch & Ví Web3 tiêu biểu</h2>
                        <p class="text-xs text-slate-500">Được kiểm định kỹ thuật và chấm điểm an toàn bởi chuyên gia</p>
                    </div>
                    <button @click="switchTab('catalog')" class="text-xs font-bold text-brand-600 hover:text-brand-700 transition-colors">Xem tất cả &rarr;</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <template x-for="item in reviews.slice(0, 3)" :key="item.id">
                        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-xl hover:border-brand-200 transition-all duration-300 flex flex-col justify-between overflow-hidden group">
                            <div>
                                <div @click="openDetail(item)" class="relative h-44 overflow-hidden bg-slate-100 cursor-pointer">
                                    <img :src="item.image" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    <span class="absolute top-3 right-3 bg-white/90 backdrop-blur-xs px-2.5 py-1 rounded-full text-xs font-bold text-amber-700 shadow-xs flex items-center gap-1">
                                        <span>🛡️</span> <span x-text="item.rating"></span>
                                    </span>
                                </div>
                                <div class="p-6 space-y-3">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-2.5 cursor-pointer" @click="openDetail(item)">
                                            <img :src="item.logo" class="w-6 h-6 rounded-lg object-cover border border-slate-200 shrink-0">
                                            <h3 class="font-bold text-slate-900 text-base group-hover:text-brand-600 transition-colors" x-text="item.name"></h3>
                                        </div>
                                        <span class="px-2.5 py-0.5 rounded text-[10px] font-bold bg-brand-50 text-brand-700 uppercase" x-text="item.category"></span>
                                    </div>
                                    <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed" x-text="item.summary"></p>
                                </div>
                            </div>
                            <div class="px-6 py-4 bg-slate-50/50 border-t border-slate-100 flex items-center justify-between gap-3">
                                <button @click="openDetail(item)" class="text-xs font-semibold text-slate-700 hover:text-brand-600 transition-colors">
                                    Xem chi tiết
                                </button>
                                <a :href="item.url" target="_blank" class="bg-brand-600 hover:bg-brand-700 text-white text-xs font-semibold px-5 py-2.5 rounded-xl shadow-xs transition-all hover:scale-105 flex items-center gap-1.5 shrink-0">
                                    <span>Trang chính thức</span>
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                </a>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

    </main>
</div>
</x-app-review-layout>