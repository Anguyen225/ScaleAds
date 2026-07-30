<x-app-layout>
    <div x-data="{ 
        searchQuery: '',
        selectedPlatform: 'all',
        selectedStatus: 'all',
        
        // Quản lý sắp xếp
        sortColumn: 'name',
        sortDirection: 'asc',

        // Quản lý phân trang
        currentPage: 1,
        perPage: '5',

        campaigns: [
            { id: 1, code: '#CAM-89210', name: 'ScaleAds - Retargeting Mùa Hè', platform: 'Facebook Ads', platformBg: 'bg-blue-50 text-blue-700', budgetNum: 500000, budget: '500.000đ', spentNum: 3450000, spent: '3.450.000đ', status: 'Đang chạy' },
            { id: 2, code: '#CAM-89211', name: 'Google Search - Từ khóa Thương hiệu', platform: 'Google Ads', platformBg: 'bg-amber-50 text-amber-700', budgetNum: 800000, budget: '800.000đ', spentNum: 5800000, spent: '5.800.000đ', status: 'Đang chạy' },
            { id: 3, code: '#CAM-89212', name: 'TikTok Video Viral - Phễu Lạnh', platform: 'TikTok Ads', platformBg: 'bg-gray-100 text-gray-800', budgetNum: 1000000, budget: '1.000.000đ', spentNum: 3200000, spent: '3.200.000đ', status: 'Tạm dừng' },
            { id: 4, code: '#CAM-89213', name: 'Facebook Lead - Bất động sản', platform: 'Facebook Ads', platformBg: 'bg-blue-50 text-blue-700', budgetNum: 1500000, budget: '1.500.000đ', spentNum: 12100000, spent: '12.100.000đ', status: 'Đang chạy' },
            { id: 5, code: '#CAM-89214', name: 'Google Display - Remarketing Web', platform: 'Google Ads', platformBg: 'bg-amber-50 text-amber-700', budgetNum: 600000, budget: '600.000đ', spentNum: 2100000, spent: '2.100.000đ', status: 'Đang chạy' },
            { id: 6, code: '#CAM-89215', name: 'TikTok Showcase - Flash Sale', platform: 'TikTok Ads', platformBg: 'bg-gray-100 text-gray-800', budgetNum: 2000000, budget: '2.000.000đ', spentNum: 8500000, spent: '8.500.000đ', status: 'Đang chạy' },
            { id: 7, code: '#CAM-89216', name: 'Facebook Messenger - Tư vấn da', platform: 'Facebook Ads', platformBg: 'bg-blue-50 text-blue-700', budgetNum: 1200000, budget: '1.200.000đ', spentNum: 4100000, spent: '4.100.000đ', status: 'Tạm dừng' }
        ],

        editForm: { id: null, code: '', name: '', platform: 'Facebook Ads', budgetNum: 0, budget: '', status: 'Đang chạy' },

        // Hàm xử lý Lọc + Sắp xếp
        get filteredCampaigns() {
            let result = this.campaigns.filter(item => {
                let matchSearch = item.name.toLowerCase().includes(this.searchQuery.toLowerCase()) || item.code.toLowerCase().includes(this.searchQuery.toLowerCase());
                let matchPlatform = this.selectedPlatform === 'all' || item.platform === this.selectedPlatform;
                let matchStatus = this.selectedStatus === 'all' || item.status === this.selectedStatus;
                return matchSearch && matchPlatform && matchStatus;
            });

            result.sort((a, b) => {
                let modifier = this.sortDirection === 'asc' ? 1 : -1;
                let valA = a[this.sortColumn];
                let valB = b[this.sortColumn];

                if (typeof valA === 'string') {
                    return valA.localeCompare(valB) * modifier;
                }
                return (valA - valB) * modifier;
            });

            return result;
        },

        // Dữ liệu phân trang hiển thị trên bảng
        get paginatedCampaigns() {
            let limit = parseInt(this.perPage);
            let start = (this.currentPage - 1) * limit;
            let end = start + limit;
            return this.filteredCampaigns.slice(start, end);
        },

        // Tổng số trang
        get totalPages() {
            let limit = parseInt(this.perPage);
            return Math.ceil(this.filteredCampaigns.length / limit) || 1;
        },

        sortBy(column) {
            if (this.sortColumn === column) {
                this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc';
            } else {
                this.sortColumn = column;
                this.sortDirection = 'asc';
            }
            this.currentPage = 1;
        },

        editCampaign(item) {
            this.editForm = { ...item };
            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'edit-campaign' }));
        },

        deleteCampaign(id) {
            if (confirm('Bạn có chắc chắn muốn xóa chiến dịch này không?')) {
                this.campaigns = this.campaigns.filter(item => item.id !== id);
            }
        }
    }" class="min-h-screen">
        
        <x-slot name="header">
            <h2 class="font-bold text-2xl text-gray-900 leading-tight">
                📊 Tổng quan chiến dịch Ads
            </h2>
        </x-slot>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                
                <!-- Thanh công cụ: Tìm kiếm, Bộ lọc & Nút Tạo mới trên 1 hàng -->
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between gap-3">
                    
                    <!-- Nhóm bên trái: Tìm kiếm + Bộ lọc + Nút làm mới -->
                    <div class="flex items-center gap-2.5 flex-1">
                        <!-- Ô tìm kiếm -->
                        <div class="relative w-72">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </span>
                            <x-text-input type="text" x-model="searchQuery" @input="currentPage = 1" placeholder="Tìm theo tên hoặc mã #CAM..." class="w-full pl-10 text-xs py-2" />
                        </div>

                        <!-- Bộ lọc Nền tảng -->
                        <div class="relative">
                            <select x-model="selectedPlatform" @change="currentPage = 1" class="appearance-none px-3.5 py-2 pr-8 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-xs text-gray-700 font-medium cursor-pointer">
                                <option value="all">🌐 Tất cả nền tảng</option>
                                <option value="Facebook Ads">Facebook Ads</option>
                                <option value="Google Ads">Google Ads</option>
                                <option value="TikTok Ads">TikTok Ads</option>
                            </select>
                        </div>

                        <!-- Bộ lọc Trạng thái -->
                        <div class="relative">
                            <select x-model="selectedStatus" @change="currentPage = 1" class="appearance-none px-3.5 py-2 pr-8 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-xs text-gray-700 font-medium cursor-pointer">
                                <option value="all">📌 Tất cả trạng thái</option>
                                <option value="Đang chạy">Đang chạy</option>
                                <option value="Tạm dừng">Tạm dừng</option>
                            </select>
                        </div>

                        <!-- Nút Reset bộ lọc nhanh -->
                        <button @click="resetFilters()" title="Làm mới bộ lọc" class="p-2 border border-gray-300 rounded-md text-gray-500 hover:bg-gray-50 hover:text-gray-700 transition-colors flex items-center justify-center cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Nhóm bên phải: Nút Tạo mới -->
                    <div class="shrink-0">
                        <x-primary-button @click="$dispatch('open-modal', 'create-campaign')" class="justify-center gap-1.5 py-2 text-xs cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                            </svg>
                            <span>Tạo chiến dịch mới</span>
                        </x-primary-button>
                    </div>
                </div>

                <!-- Datatable Danh sách chiến dịch -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Danh sách chiến dịch quảng cáo</h3>
                            <p class="text-xs text-gray-400 mt-0.5" x-text="'Tổng số: ' + filteredCampaigns.length + ' chiến dịch phù hợp'"></p>
                        </div>

                        <!-- Điều khiển Phân trang -->
                        <div class="flex flex-wrap items-center gap-4 w-full md:w-auto justify-between md:justify-end">
                            <div class="flex items-center gap-2 text-xs text-gray-500">
                                <span>Hiển thị:</span>
                                <select x-model="perPage" @change="currentPage = 1" class="px-2.5 py-1.5 border border-gray-300 rounded-md text-xs text-gray-700 bg-white focus:outline-none focus:ring-indigo-500 font-semibold cursor-pointer">
                                    <option value="5">5</option>
                                    <option value="10">10</option>
                                    <option value="15">15</option>
                                </select>
                                <span>dòng</span>
                            </div>

                            <div class="flex items-center gap-1">
                                <button @click="if (currentPage > 1) currentPage--" :disabled="currentPage === 1" class="px-2.5 py-1.5 border border-gray-300 text-xs font-semibold rounded-md bg-white text-gray-700 hover:bg-gray-50 disabled:opacity-40 disabled:cursor-not-allowed transition-colors cursor-pointer">‹ Trước</button>
                                <span class="px-2 text-xs font-semibold text-gray-600" x-text="currentPage + ' / ' + totalPages"></span>
                                <button @click="if (currentPage < totalPages) currentPage++" :disabled="currentPage === totalPages" class="px-2.5 py-1.5 border border-gray-300 text-xs font-semibold rounded-md bg-white text-gray-700 hover:bg-gray-50 disabled:opacity-40 disabled:cursor-not-allowed transition-colors cursor-pointer">Sau ›</button>
                            </div>
                        </div>
                    </div>

                    <!-- Bảng dữ liệu -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50/75 text-gray-500 text-xs uppercase tracking-wider font-semibold border-b border-gray-100">
                                    <th @click="sortBy('name')" class="py-4 px-6 cursor-pointer hover:bg-gray-100/60 transition-colors">
                                        <div class="flex items-center gap-1.5">
                                            Tên chiến dịch
                                            <span class="text-xs" x-text="sortColumn === 'name' ? (sortDirection === 'asc' ? '▲' : '▼') : '↕'"></span>
                                        </div>
                                    </th>
                                    <th class="py-4 px-6">Nền tảng</th>
                                    <th @click="sortBy('budgetNum')" class="py-4 px-6 cursor-pointer hover:bg-gray-100/60 transition-colors">
                                        <div class="flex items-center gap-1.5">
                                            Ngân sách / Ngày
                                            <span class="text-xs" x-text="sortColumn === 'budgetNum' ? (sortDirection === 'asc' ? '▲' : '▼') : '↕'"></span>
                                        </div>
                                    </th>
                                    <th @click="sortBy('spentNum')" class="py-4 px-6 cursor-pointer hover:bg-gray-100/60 transition-colors">
                                        <div class="flex items-center gap-1.5">
                                            Đã chi tiêu
                                            <span class="text-xs" x-text="sortColumn === 'spentNum' ? (sortDirection === 'asc' ? '▲' : '▼') : '↕'"></span>
                                        </div>
                                    </th>
                                    <th class="py-4 px-6">Trạng thái</th>
                                    <th class="py-4 px-6 text-right">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-sm text-gray-700 font-medium">
                                <template x-for="item in paginatedCampaigns" :key="item.id">
                                    <tr class="hover:bg-gray-50/50 transition-colors">
                                        <td class="py-4 px-6">
                                            <div class="font-bold text-gray-900" x-text="item.name"></div>
                                            <span class="text-xs text-gray-400 font-normal" x-text="'ID: ' + item.code"></span>
                                        </td>
                                        <td class="py-4 px-6">
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold" :class="item.platformBg" x-text="item.platform"></span>
                                        </td>
                                        <td class="py-4 px-6" x-text="item.budget"></td>
                                        <td class="py-4 px-6 font-semibold text-gray-900" x-text="item.spent"></td>
                                        <td class="py-4 px-6">
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold" :class="item.status === 'Đang chạy' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700'">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse" x-show="item.status === 'Đang chạy'"></span> 
                                                <span x-text="item.status"></span>
                                            </span>
                                        </td>
                                        
                                        <td class="py-4 px-6 text-right">
                                            <x-dropdown align="right" width="48">
                                                <x-slot name="trigger">
                                                    <button class="p-2 text-gray-400 hover:text-gray-600 rounded-xl hover:bg-gray-100 transition-colors cursor-pointer focus:outline-none">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                                                        </svg>
                                                    </button>
                                                </x-slot>

                                                <x-slot name="content">
                                                    <div class="py-1">
                                                        <button @click="editCampaign(item)" class="w-full text-left px-4 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-100 flex items-center gap-2 transition-colors cursor-pointer">
                                                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                                            Chỉnh sửa
                                                        </button>
                                                        <button @click="deleteCampaign(item.id)" class="w-full text-left px-4 py-2 text-xs font-semibold text-red-600 hover:bg-red-50 flex items-center gap-2 transition-colors cursor-pointer">
                                                            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                            Xóa chiến dịch
                                                        </button>
                                                    </div>
                                                </x-slot>
                                            </x-dropdown>
                                        </td>
                                    </tr>
                                </template>

                                <template x-if="filteredCampaigns.length === 0">
                                    <tr>
                                        <td colspan="6" class="py-12 text-center text-gray-400 text-sm">
                                            Không tìm thấy chiến dịch nào phù hợp.
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= MODAL TẠO MỚI ================= -->
        <x-modal name="create-campaign" maxWidth="lg">
            <div class="p-6 space-y-6">
                <div class="flex items-center justify-between border-b border-gray-100 pb-4">
                    <h3 class="text-lg font-bold text-gray-900">🚀 Tạo chiến dịch quảng cáo mới</h3>
                    <button @click="$dispatch('close-modal', 'create-campaign')" class="text-gray-400 hover:text-gray-600 text-lg font-bold cursor-pointer">✕</button>
                </div>

                <form action="#" method="POST" class="space-y-4" @submit.prevent="alert('Tạo chiến dịch thành công!'); $dispatch('close-modal', 'create-campaign');">
                    <div>
                        <x-input-label for="create_name" value="Tên chiến dịch" />
                        <x-text-input id="create_name" type="text" required placeholder="Nhập tên chiến dịch..." class="w-full mt-1" />
                    </div>
                    <div>
                        <x-input-label value="Nền tảng quảng cáo" />
                        <select class="w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                            <option>Facebook Ads</option>
                            <option>Google Ads</option>
                            <option>TikTok Ads</option>
                        </select>
                    </div>
                    <div>
                        <x-input-label value="Ngân sách mỗi ngày (VND)" />
                        <x-text-input type="text" required placeholder="500.000đ" class="w-full mt-1" />
                    </div>
                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                        <x-secondary-button type="button" @click="$dispatch('close-modal', 'create-campaign')">Hủy</x-secondary-button>
                        <x-primary-button type="submit">Lưu chiến dịch</x-primary-button>
                    </div>
                </form>
            </div>
        </x-modal>

        <!-- ================= MODAL SỬA (EDIT) ================= -->
        <x-modal name="edit-campaign" maxWidth="lg">
            <div class="p-6 space-y-6">
                <div class="flex items-center justify-between border-b border-gray-100 pb-4">
                    <h3 class="text-lg font-bold text-gray-900">✏️ Chỉnh sửa chiến dịch</h3>
                    <button @click="$dispatch('close-modal', 'edit-campaign')" class="text-gray-400 hover:text-gray-600 text-lg font-bold cursor-pointer">✕</button>
                </div>

                <form action="#" method="POST" class="space-y-4" @submit.prevent="
                    let index = campaigns.findIndex(c => c.id === editForm.id);
                    if (index !== -1) {
                        campaigns[index].name = editForm.name;
                        campaigns[index].platform = editForm.platform;
                        campaigns[index].budget = editForm.budget;
                        campaigns[index].status = editForm.status;
                        campaigns[index].platformBg = editForm.platform === 'Facebook Ads' ? 'bg-blue-50 text-blue-700' : (editForm.platform === 'Google Ads' ? 'bg-amber-50 text-amber-700' : 'bg-gray-100 text-gray-800');
                    }
                    alert('Cập nhật chiến dịch thành công!');
                    $dispatch('close-modal', 'edit-campaign');
                ">
                    <div>
                        <x-input-label value="Tên chiến dịch" />
                        <x-text-input type="text" x-model="editForm.name" required class="w-full mt-1" />
                    </div>
                    <div>
                        <x-input-label value="Nền tảng quảng cáo" />
                        <select x-model="editForm.platform" class="w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                            <option value="Facebook Ads">Facebook Ads</option>
                            <option value="Google Ads">Google Ads</option>
                            <option value="TikTok Ads">TikTok Ads</option>
                        </select>
                    </div>
                    <div>
                        <x-input-label value="Ngân sách mỗi ngày (VND)" />
                        <x-text-input type="text" x-model="editForm.budget" required class="w-full mt-1" />
                    </div>
                    <div>
                        <x-input-label value="Trạng thái" />
                        <select x-model="editForm.status" class="w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                            <option value="Đang chạy">Đang chạy</option>
                            <option value="Tạm dừng">Tạm dừng</option>
                        </select>
                    </div>
                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                        <x-secondary-button type="button" @click="$dispatch('close-modal', 'edit-campaign')">Hủy</x-secondary-button>
                        <x-primary-button type="submit">Lưu thay đổi</x-primary-button>
                    </div>
                </form>
            </div>
        </x-modal>

    </div>
</x-app-layout>