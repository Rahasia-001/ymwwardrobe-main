@extends('admin.layouts.admin')

@section('title', 'Ringkasan Dashboard')
@section('page_title', 'Ringkasan Toko')
@section('page_description', 'Pantau metrik penjualan, grafik pendapatan, pesanan masuk, dan status inventori YMW Wardrobe.')

@section('header_actions')
    <a href="{{ route('admin.products.create') }}" 
       class="inline-flex items-center space-x-2 px-4 py-2 bg-[#8B5E3C] hover:bg-[#724b2f] text-white text-xs font-semibold rounded-lg shadow-xs transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        <span>Tambah Produk Baru</span>
    </a>
@endsection

@section('content')
    <!-- Store Brand Banner -->
    <div class="mb-8 bg-white p-5 sm:p-6 rounded-2xl border border-stone-200/90 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-5">
        <div class="flex items-center space-x-4">
            <!-- High-contrast framed badge for the logo -->
            <div class="bg-[#FAF8F5] p-3 rounded-2xl border border-stone-200/80 shadow-2xs shrink-0 flex items-center justify-center">
                <img src="{{ asset('images/logo-admin.png') }}" alt="YMW Collection" class="h-10 sm:h-12 w-auto object-contain">
            </div>
            <div>
                <h2 class="font-serif-brand text-lg font-bold text-stone-900">YMW Collection Dashboard</h2>
                <p class="text-xs text-stone-500 mt-0.5">Kelola operasional butik, pantau tren penjualan, pesanan pelanggan, dan inventori produk secara real-time.</p>
            </div>
        </div>
        <div class="flex items-center space-x-3 shrink-0 w-full sm:w-auto justify-end">
            <a href="{{ route('home') }}" target="_blank" 
               class="px-4 py-2 text-xs bg-[#FAF8F5] hover:bg-stone-100 text-stone-700 font-semibold rounded-xl border border-stone-200/80 transition-colors flex items-center space-x-1.5 shadow-xs">
                <svg class="w-3.5 h-3.5 text-[#8B5E3C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
                <span>Lihat Toko Utama</span>
            </a>
        </div>
    </div>

    <!-- KPI Metric Cards Grid (Sesuai Komposisi Referensi) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8" style="display: grid; gap: 16px;">
        <!-- Card 1: Total Pendapatan -->
        <div class="bg-white p-5 rounded-2xl border border-stone-200/90 shadow-2xs hover:shadow-xs transition-all flex flex-col justify-between min-h-[136px]">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="inline-flex items-center space-x-1 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100/60">
                    <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                    <span>+12%</span>
                </span>
            </div>
            <div>
                <p class="text-xs sm:text-sm font-medium text-stone-500">Total Pendapatan</p>
                <p class="text-lg sm:text-xl lg:text-lg xl:text-xl 2xl:text-2xl font-bold text-stone-900 font-serif-brand mt-1 tracking-tight whitespace-nowrap" title="Rp {{ number_format($totalRevenue, 0, ',', '.') }}">
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </p>
            </div>
        </div>

        <!-- Card 2: Total Pesanan -->
        <div class="bg-white p-5 rounded-2xl border border-stone-200/90 shadow-2xs hover:shadow-xs transition-all flex flex-col justify-between min-h-[136px]">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
                <span class="inline-flex items-center space-x-1 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100/60">
                    <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                    <span>+5%</span>
                </span>
            </div>
            <div>
                <p class="text-xs sm:text-sm font-medium text-stone-500">Total Pesanan</p>
                <p class="text-lg sm:text-xl lg:text-lg xl:text-xl 2xl:text-2xl font-bold text-stone-900 font-serif-brand mt-1 tracking-tight whitespace-nowrap">
                    {{ $totalOrders }}
                </p>
            </div>
        </div>

        <!-- Card 3: Katalog Produk -->
        <div class="bg-white p-5 rounded-2xl border border-stone-200/90 shadow-2xs hover:shadow-xs transition-all flex flex-col justify-between min-h-[136px]">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <span class="inline-flex items-center space-x-1 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100/60">
                    <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                    <span>+8%</span>
                </span>
            </div>
            <div>
                <p class="text-xs sm:text-sm font-medium text-stone-500">Katalog Produk</p>
                <p class="text-lg sm:text-xl lg:text-lg xl:text-xl 2xl:text-2xl font-bold text-stone-900 font-serif-brand mt-1 tracking-tight whitespace-nowrap">
                    {{ $totalProducts }}
                </p>
            </div>
        </div>

        <!-- Card 4: Pelanggan Terdaftar -->
        <div class="bg-white p-5 rounded-2xl border border-stone-200/90 shadow-2xs hover:shadow-xs transition-all flex flex-col justify-between min-h-[136px]">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <span class="inline-flex items-center space-x-1 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100/60">
                    <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                    <span>+15%</span>
                </span>
            </div>
            <div>
                <p class="text-xs sm:text-sm font-medium text-stone-500">Pelanggan Terdaftar</p>
                <p class="text-lg sm:text-xl lg:text-lg xl:text-xl 2xl:text-2xl font-bold text-stone-900 font-serif-brand mt-1 tracking-tight whitespace-nowrap">
                    {{ $totalUsers }}
                </p>
            </div>
        </div>
    </div>

    <!-- Grafik Penjualan (Sales Analytics Chart) -->
    <div class="mb-8 bg-white p-5 sm:p-6 rounded-2xl border border-stone-200/90 shadow-xs">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5 mb-6 pb-4 border-b border-stone-100">
            <!-- Judul & Omset Periode di sebelah kiri -->
            <div class="min-w-0 space-y-2">
                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 rounded-xl bg-amber-50 border border-amber-200/80 flex items-center justify-center text-[#8B5E3C] shrink-0">
                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="font-bold text-stone-900 text-sm sm:text-base leading-tight">Grafik Tren Penjualan Butik</h2>
                        <p class="text-[11px] text-stone-500 mt-0.5">Visualisasi transaksi penjualan berdasarkan data aktual pesanan lunas & diproses.</p>
                    </div>
                </div>
                <div class="flex items-center flex-wrap gap-2 text-xs pl-0.5">
                    <span class="text-stone-500 font-medium">Omset Periode:</span>
                    <span id="chartRevenueText" class="font-bold text-stone-900 font-serif-brand text-sm">
                        {{ $initialChartData['total_revenue_formatted'] }}
                    </span>
                    <span class="text-stone-300">•</span>
                    <span id="chartOrdersText" class="font-semibold text-[#8B5E3C]">
                        {{ $initialChartData['total_orders'] }} Transaksi
                    </span>
                    <span class="text-stone-400 text-[11px]">(<span id="chartPeriodTitle">{{ $initialChartData['period_title'] }}</span>)</span>
                </div>
            </div>

            <!-- Filter tanggal (Date Picker) & tab (Harian/Mingguan/Bulanan/Tahunan) dalam satu baris rapi -->
            <div class="flex items-center justify-end flex-wrap sm:flex-nowrap gap-3 shrink-0 self-start lg:self-auto" style="display: flex; justify-content: flex-end; align-items: center; gap: 12px;">
                <!-- Date Picker Dropdown Trigger & Modal -->
                <div class="relative" id="datePickerContainer">
                    <button type="button" 
                            id="datePickerBtn" 
                            onclick="toggleDatePicker()" 
                            class="inline-flex items-center space-x-2 px-3 py-1.5 bg-stone-100 hover:bg-white text-stone-700 text-xs font-semibold rounded-xl border border-stone-200/80 transition-all shadow-2xs">
                        <svg class="w-4 h-4 text-[#8B5E3C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span id="datePickerLabel" class="whitespace-nowrap">{{ $initialChartData['date_range'] ?? 'Pilih Rentang Tanggal' }}</span>
                        <svg class="w-3.5 h-3.5 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <!-- Date Picker Popup / Dropdown -->
                    <div id="datePickerDropdown" 
                         class="hidden absolute right-0 mt-2 w-72 sm:w-80 bg-white rounded-2xl shadow-xl border border-stone-200/90 p-4 z-50 transition-all text-left">
                        <div class="flex items-center justify-between pb-3 border-b border-stone-100">
                            <div class="flex items-center space-x-1.5">
                                <svg class="w-4 h-4 text-[#8B5E3C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span class="text-xs font-bold text-stone-900">Rentang Tanggal Penjualan</span>
                            </div>
                            <button type="button" onclick="toggleDatePicker(false)" class="text-stone-400 hover:text-stone-600 text-xs font-bold p-1">✕</button>
                        </div>

                        <!-- Quick Presets -->
                        <div class="mt-3">
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-stone-400 mb-1.5">Pilihan Cepat</p>
                            <div class="grid grid-cols-4 gap-1.5 text-[11px]">
                                <button type="button" onclick="setQuickDateRange(7)" class="px-2 py-1.5 rounded-lg bg-stone-50 hover:bg-amber-50 hover:text-[#8B5E3C] text-stone-600 font-medium transition-colors border border-stone-200/60 text-center">7 Hari</button>
                                <button type="button" onclick="setQuickDateRange(14)" class="px-2 py-1.5 rounded-lg bg-stone-50 hover:bg-amber-50 hover:text-[#8B5E3C] text-stone-600 font-medium transition-colors border border-stone-200/60 text-center">14 Hari</button>
                                <button type="button" onclick="setQuickDateRange(30)" class="px-2 py-1.5 rounded-lg bg-stone-50 hover:bg-amber-50 hover:text-[#8B5E3C] text-stone-600 font-medium transition-colors border border-stone-200/60 text-center">30 Hari</button>
                                <button type="button" onclick="setQuickDateRange(90)" class="px-2 py-1.5 rounded-lg bg-stone-50 hover:bg-amber-50 hover:text-[#8B5E3C] text-stone-600 font-medium transition-colors border border-stone-200/60 text-center">3 Bulan</button>
                            </div>
                        </div>

                        <!-- Form Tanggal Spesifik -->
                        <div class="mt-3.5 space-y-2.5">
                            <div>
                                <label for="inputStartDate" class="block text-[11px] font-medium text-stone-600 mb-1">Tanggal Mulai</label>
                                <input type="date" id="inputStartDate" value="{{ $initialChartData['start_date'] ?? '' }}" class="w-full text-xs px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl focus:ring-2 focus:ring-[#8B5E3C]/20 focus:border-[#8B5E3C] outline-none font-sans">
                            </div>
                            <div>
                                <label for="inputEndDate" class="block text-[11px] font-medium text-stone-600 mb-1">Tanggal Selesai</label>
                                <input type="date" id="inputEndDate" value="{{ $initialChartData['end_date'] ?? '' }}" class="w-full text-xs px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl focus:ring-2 focus:ring-[#8B5E3C]/20 focus:border-[#8B5E3C] outline-none font-sans">
                            </div>
                        </div>

                        <!-- Aksi Popup -->
                        <div class="mt-4 pt-3 flex items-center justify-between gap-2 border-t border-stone-100">
                            <button type="button" onclick="resetDateRange()" class="px-3 py-1.5 text-xs text-stone-500 hover:text-stone-800 font-semibold transition-colors">Reset</button>
                            <button type="button" onclick="applyCustomDateRange()" class="px-4 py-1.5 bg-[#8B5E3C] hover:bg-[#724b2f] text-white text-xs font-semibold rounded-lg shadow-xs transition-colors">Terapkan</button>
                        </div>
                    </div>
                </div>

                <!-- Periode Filter Buttons (Harian/Mingguan/Bulanan/Tahunan) -->
                <div class="flex items-center space-x-1 bg-stone-100 p-1 rounded-xl border border-stone-200/60 shrink-0">
                    <button type="button" 
                            onclick="switchChartPeriod('daily')" 
                            id="btn-period-daily"
                            class="chart-period-btn px-3 py-1.5 text-xs font-semibold rounded-lg transition-all shadow-xs bg-[#8B5E3C] text-white">
                        Harian
                    </button>
                    <button type="button" 
                            onclick="switchChartPeriod('weekly')" 
                            id="btn-period-weekly"
                            class="chart-period-btn px-3 py-1.5 text-xs font-semibold rounded-lg transition-all text-stone-600 hover:text-stone-900 hover:bg-white/80">
                        Mingguan
                    </button>
                    <button type="button" 
                            onclick="switchChartPeriod('monthly')" 
                            id="btn-period-monthly"
                            class="chart-period-btn px-3 py-1.5 text-xs font-semibold rounded-lg transition-all text-stone-600 hover:text-stone-900 hover:bg-white/80">
                        Bulanan
                    </button>
                    <button type="button" 
                            onclick="switchChartPeriod('yearly')" 
                            id="btn-period-yearly"
                            class="chart-period-btn px-3 py-1.5 text-xs font-semibold rounded-lg transition-all text-stone-600 hover:text-stone-900 hover:bg-white/80">
                        Tahunan
                    </button>
                </div>
            </div>
        </div>

        <!-- Canvas Container & Empty State Alert (Continuous Smooth Horizontal Scroll with Inertia) -->
        <div class="relative w-full h-80 sm:h-96">
            <!-- Scroll Wrapper with Smooth Horizontal Drag -->
            <div id="chartScrollWrapper" 
                 class="w-full h-full overflow-x-auto overflow-y-hidden select-none cursor-grab active:cursor-grabbing"
                 style="scroll-behavior: smooth; -webkit-overflow-scrolling: touch; {{ $initialChartData['has_data'] ? '' : 'visibility: hidden;' }}">
                <!-- Inner Container dynamically sized to fit data points continuously -->
                <div id="chartInnerContainer" class="h-full relative min-w-full">
                    <canvas id="salesTrendChart"></canvas>
                </div>
            </div>

            <!-- Tampilan Bersih Ketika Belum Ada Data Penjualan (Centered Empty State Overlay) -->
            <div id="chartEmptyOverlay" 
                 class="{{ $initialChartData['has_data'] ? 'hidden' : 'flex' }} absolute inset-0 bg-white rounded-2xl border border-stone-200/70 text-center z-20 transition-all flex-col items-center justify-center p-10"
                 style="background-color: #ffffff; padding: 40px; display: {{ $initialChartData['has_data'] ? 'none' : 'flex' }}; flex-direction: column; align-items: center; justify-content: center; gap: 16px;">
                <div class="w-14 h-14 rounded-2xl bg-amber-50 border border-amber-200/80 flex items-center justify-center text-[#8B5E3C] shadow-2xs shrink-0">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <div class="space-y-1.5 max-w-sm">
                    <h3 class="text-sm font-bold text-stone-800">Belum Ada Data Penjualan</h3>
                    <p class="text-xs text-stone-500 leading-relaxed">
                        Tidak ditemukan transaksi penjualan berstatus lunas atau diproses pada periode <span id="emptyPeriodName" class="font-semibold text-stone-700">{{ $initialChartData['period_title'] }}</span>.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Grid: Recent Orders & Low Stock Alert -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Recent Orders Table (2 cols) -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-stone-200/90 shadow-xs overflow-hidden">
            <div class="p-5 border-b border-stone-200/80 flex items-center justify-between">
                <div>
                    <h2 class="font-bold text-stone-900 text-sm">Pesanan Terbaru Masuk</h2>
                    <p class="text-[11px] text-stone-500">6 transaksi terakhir yang perlu dipantau</p>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-[#8B5E3C] hover:underline">
                    Lihat Semua Pesanan &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-stone-600">
                    <thead class="bg-stone-50 text-stone-400 uppercase text-[10px] font-semibold border-b border-stone-200">
                        <tr>
                            <th class="px-5 py-3">No. Pesanan</th>
                            <th class="px-5 py-3">Pelanggan</th>
                            <th class="px-5 py-3">Total</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($recentOrders as $order)
                            <tr class="hover:bg-stone-50/70 transition-colors">
                                <td class="px-5 py-3.5 font-mono font-medium text-stone-900">
                                    {{ $order->order_number }}
                                    <span class="block text-[10px] text-stone-400 font-sans">{{ $order->created_at->format('d M Y, H:i') }}</span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center space-x-2.5">
                                        @if ($order->user?->avatar_url)
                                            <img src="{{ $order->user->avatar_url }}"
                                                 alt="{{ $order->user->name }}"
                                                 class="w-8 h-8 rounded-full object-cover border border-stone-200 shrink-0">
                                        @else
                                            <div class="w-8 h-8 rounded-full bg-[#8B5E3C] text-white flex items-center justify-center font-bold text-[11px] shrink-0">
                                                {{ strtoupper(mb_substr($order->user?->name ?? 'U', 0, 1)) }}
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <span class="font-medium text-stone-800 block truncate">{{ $order->user?->name ?? '-' }}</span>
                                            <span class="block text-[10px] text-stone-400">{{ $order->user?->phone ?? '-' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 font-semibold text-stone-900">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold border {{ $order->status_badge_class }}">
                                        {{ $order->status_label }}
                                    </span>
                                    @if ($order->payment_status === 'paid')
                                    @elseif ($order->status !== 'cancelled')
                                        <span class="block text-[9px] text-amber-600 font-medium mt-0.5">○ Belum Bayar</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <a href="{{ route('admin.orders.show', $order) }}" 
                                       class="inline-block px-2.5 py-1 bg-stone-100 hover:bg-[#8B5E3C] hover:text-white text-stone-700 font-medium rounded transition-colors">
                                        Rincian
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-stone-400">
                                    Belum ada pesanan masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Low Stock Alert Sidebar (1 col) -->
        <div class="bg-white rounded-2xl border border-stone-200/90 shadow-xs p-5 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-2">
                        <h2 class="font-bold text-stone-900 text-sm">Peringatan Stok Menipis</h2>
                    </div>
                </div>
                <p class="text-[11px] text-stone-500 mb-4">Produk berikut membutuhkan penambahan kuantiti stok segera:</p>

                <div class="space-y-3">
                    @forelse ($lowStockProducts as $prod)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-stone-50 border border-stone-200/70 hover:border-amber-300 transition-colors">
                            <div class="flex items-center space-x-3 overflow-hidden">
                                @if ($prod->image)
                                    <img src="{{ $prod->image }}" alt="{{ $prod->name }}" class="w-10 h-10 rounded-lg object-cover bg-stone-200 shrink-0">
                                @else
                                    <div class="w-10 h-10 rounded-lg bg-stone-200 flex items-center justify-center text-stone-400 text-xs shrink-0 font-mono">No Img</div>
                                @endif
                                <div class="truncate">
                                    <p class="text-xs font-semibold text-stone-900 truncate">{{ $prod->name }}</p>
                                    <p class="text-[10px] text-stone-500">{{ $prod->category->name ?? 'Uncategorized' }}</p>
                                </div>
                            </div>
                            <div class="text-right shrink-0 pl-2">
                                <span class="font-bold text-xs {{ $prod->stock == 0 ? 'text-rose-600' : 'text-amber-600' }}">
                                    {{ $prod->stock }} unit
                                </span>
                                <a href="{{ route('admin.products.edit', $prod) }}" class="block text-[10px] text-[#8B5E3C] hover:underline mt-0.5">
                                    Update
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-stone-400 text-xs">
                            Semua stok produk dalam kondisi aman!
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-stone-100">
                <a href="{{ route('admin.products.index') }}" class="block w-full py-2 text-center text-xs font-medium text-stone-600 hover:text-stone-900 bg-stone-100 hover:bg-stone-200 rounded-lg transition-colors">
                    Lihat Seluruh Inventori Produk
                </a>
            </div>
        </div>
    </div>

    <!-- Ulasan Pelanggan Terbaru -->
    <div class="mt-8 bg-white rounded-2xl border border-stone-200/90 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-stone-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2.5">
                    <h2 class="font-bold text-stone-900 text-sm">Ulasan Pelanggan Terbaru</h2>
                    @if ($unrepliedReviewsCount > 0)
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-[#8B5E3C] border border-amber-200/80">
                            {{ $unrepliedReviewsCount }} belum dibalas
                        </span>
                    @endif
                </div>
                <p class="text-[11px] text-stone-500 mt-0.5">
                    Total {{ $totalReviews }} ulasan dengan rata-rata rating {{ number_format($averageReviewRating, 1) }} ★
                </p>
            </div>
            <a href="{{ route('admin.reviews.index') }}" class="text-xs font-semibold text-[#8B5E3C] hover:underline shrink-0">
                Kelola Semua Ulasan &rarr;
            </a>
        </div>

        <div class="divide-y divide-stone-100">
            @forelse ($recentReviews as $review)
                <div class="px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-stone-50/70 transition-colors">
                    <div class="flex items-start gap-3 min-w-0">
                        @if ($review->user?->avatar_url)
                            <img src="{{ $review->user->avatar_url }}" alt="{{ $review->user->name }}"
                                 class="w-9 h-9 rounded-full object-cover border border-stone-200 shrink-0">
                        @else
                            <div class="w-9 h-9 rounded-full bg-[#8B5E3C] text-white flex items-center justify-center font-bold text-xs shrink-0">
                                {{ strtoupper(mb_substr($review->user?->name ?? 'U', 0, 1)) }}
                            </div>
                        @endif
                        <div class="min-w-0">
                            <div class="flex items-center flex-wrap gap-2">
                                <span class="text-xs font-semibold text-stone-900">{{ $review->user?->name ?? 'Pengguna' }}</span>
                                <span class="text-stone-300">•</span>
                                <span class="text-xs font-medium text-[#8B5E3C] truncate">{{ $review->product?->name ?? 'Produk' }}</span>
                                <span class="text-amber-500 text-xs font-semibold">{{ $review->rating }} ★</span>
                            </div>
                            <p class="text-xs text-stone-600 mt-1 line-clamp-1">
                                {{ $review->comment ?: 'Tanpa komentar tertulis.' }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        @if (! $review->is_visible)
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-stone-100 text-stone-600">
                                Disembunyikan
                            </span>
                        @endif
                        @if ($review->admin_reply)
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-emerald-50 text-emerald-700">
                                Dibalas
                            </span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-amber-50 text-[#8B5E3C]">
                                Perlu Balasan
                            </span>
                        @endif
                        <a href="{{ route('admin.reviews.index') }}"
                           class="px-2.5 py-1 bg-stone-100 hover:bg-[#8B5E3C] hover:text-white text-stone-700 text-xs font-medium rounded transition-colors">
                            Kelola
                        </a>
                    </div>
                </div>
            @empty
                <div class="px-5 py-8 text-center text-xs text-stone-400">
                    Belum ada ulasan pelanggan yang masuk.
                </div>
            @endforelse
        </div>
    </div>
@endsection

@push('scripts')
    <!-- Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const initialData = @json($initialChartData);
            let currentOrdersCount = initialData.orders_count || [];
            let chartInstance = null;

            const ctx = document.getElementById('salesTrendChart').getContext('2d');

            // Setup Gradient Fill
            const gradient = ctx.createLinearGradient(0, 0, 0, 300);
            gradient.addColorStop(0, 'rgba(139, 94, 60, 0.28)');
            gradient.addColorStop(1, 'rgba(139, 94, 60, 0.01)');

            chartInstance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: initialData.labels,
                    datasets: [{
                        label: 'Pendapatan Penjualan (Rp)',
                        data: initialData.data,
                        borderColor: '#8B5E3C',
                        backgroundColor: gradient,
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.38,
                        pointBackgroundColor: '#8B5E3C',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        pointHoverBackgroundColor: '#5C3D26',
                        pointHoverBorderColor: '#ffffff',
                        pointHoverBorderWidth: 2.5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#1c1917',
                            titleColor: '#f5f5f4',
                            titleFont: {
                                size: 12,
                                weight: '600',
                                family: 'Inter, sans-serif'
                            },
                            bodyColor: '#e7e5e4',
                            bodyFont: {
                                size: 12,
                                family: 'Inter, sans-serif'
                            },
                            padding: 10,
                            boxPadding: 4,
                            cornerRadius: 8,
                            displayColors: false,
                            callbacks: {
                                label: function (context) {
                                    const value = context.parsed.y || 0;
                                    return 'Pendapatan: Rp ' + new Intl.NumberFormat('id-ID').format(value);
                                },
                                afterLabel: function (context) {
                                    const count = currentOrdersCount[context.dataIndex] || 0;
                                    return 'Jumlah Transaksi: ' + count + ' pesanan';
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: {
                                    size: 11,
                                    family: 'Inter, sans-serif'
                                },
                                color: '#78716c',
                                maxRotation: 0,
                                autoSkip: false
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(231, 229, 228, 0.7)',
                                borderDash: [4, 4]
                            },
                            ticks: {
                                font: {
                                    size: 11,
                                    family: 'Inter, sans-serif'
                                },
                                color: '#78716c',
                                callback: function (value) {
                                    if (value >= 1000000) {
                                        return 'Rp ' + (value / 1000000).toLocaleString('id-ID') + ' jt';
                                    } else if (value >= 1000) {
                                        return 'Rp ' + (value / 1000).toLocaleString('id-ID') + ' rb';
                                    }
                                    return 'Rp ' + value;
                                }
                            }
                        }
                    }
                }
            });

            let currentPeriod = 'daily';
            let customStartDate = null;
            let customEndDate = null;
            let isFetching = false;

            // Pengaturan adaptif per mode periode grafik (Continuous Smooth Scroll)
            const periodSettings = {
                daily: { pointRadius: 4, pointWidth: 50 },
                weekly: { pointRadius: 4, pointWidth: 58 },
                monthly: { pointRadius: 5, pointWidth: 65 },
                yearly: { pointRadius: 5, pointWidth: 90 }
            };

            // Menghitung lebar canvas dinamis agar data points continuous dapat di-scroll
            function updateChartInnerWidth(labelsCount) {
                const wrapper = document.getElementById('chartScrollWrapper');
                const inner = document.getElementById('chartInnerContainer');
                if (!wrapper || !inner) return;

                const cfg = periodSettings[currentPeriod] || periodSettings.daily;
                const minWidth = Math.max(wrapper.clientWidth, labelsCount * cfg.pointWidth);
                inner.style.width = minWidth + 'px';
            }

            // Scroll otomatis ke posisi paling kanan (tanggal terkini)
            function scrollToLatest(immediate = false) {
                const wrapper = document.getElementById('chartScrollWrapper');
                if (!wrapper) return;
                const targetLeft = Math.max(0, wrapper.scrollWidth - wrapper.clientWidth);
                if (immediate) {
                    wrapper.style.scrollBehavior = 'auto';
                    wrapper.scrollLeft = targetLeft;
                    wrapper.style.scrollBehavior = 'smooth';
                } else {
                    setTimeout(function () {
                        wrapper.scrollLeft = targetLeft;
                    }, 50);
                }
            }

            // Inisialisasi lebar dan posisi scroll grafik awal
            updateChartInnerWidth(initialData.labels.length);
            scrollToLatest(true);

            // Handler Momentum Scroll (Inertia Drag) pada container grafik
            const scrollWrapper = document.getElementById('chartScrollWrapper');
            if (scrollWrapper) {
                let isDown = false;
                let startX = 0;
                let scrollStartLeft = 0;
                let velX = 0;
                let lastX = 0;
                let lastTime = 0;
                let momentumID = null;

                scrollWrapper.addEventListener('mousedown', function (e) {
                    if (momentumID) {
                        cancelAnimationFrame(momentumID);
                        momentumID = null;
                    }
                    isDown = true;
                    scrollWrapper.classList.add('cursor-grabbing');
                    scrollWrapper.classList.remove('cursor-grab');
                    scrollWrapper.style.scrollBehavior = 'auto';

                    startX = e.pageX;
                    scrollStartLeft = scrollWrapper.scrollLeft;
                    lastX = e.pageX;
                    lastTime = Date.now();
                    velX = 0;
                });

                window.addEventListener('mousemove', function (e) {
                    if (!isDown) return;
                    e.preventDefault();

                    const now = Date.now();
                    const dt = now - lastTime || 16;
                    const currentX = e.pageX;
                    const deltaX = currentX - lastX;

                    velX = deltaX / dt;
                    scrollWrapper.scrollLeft = scrollStartLeft - (currentX - startX);

                    lastX = currentX;
                    lastTime = now;
                });

                function endDrag() {
                    if (!isDown) return;
                    isDown = false;
                    scrollWrapper.classList.remove('cursor-grabbing');
                    scrollWrapper.classList.add('cursor-grab');
                    scrollWrapper.style.scrollBehavior = 'smooth';

                    // Terapkan physics inertia (momentum scroll) saat dilepas
                    if (Math.abs(velX) > 0.08) {
                        let currentVelocity = velX * 16;
                        const friction = 0.94;

                        function stepMomentum() {
                            if (Math.abs(currentVelocity) < 0.3) {
                                momentumID = null;
                                return;
                            }
                            scrollWrapper.scrollLeft -= currentVelocity;
                            currentVelocity *= friction;
                            momentumID = requestAnimationFrame(stepMomentum);
                        }

                        momentumID = requestAnimationFrame(stepMomentum);
                    }
                }

                window.addEventListener('mouseup', endDrag);
                scrollWrapper.addEventListener('mouseleave', endDrag);

                // Mouse Wheel Horizontal Scroll
                scrollWrapper.addEventListener('wheel', function (e) {
                    if (Math.abs(e.deltaX) > 0) return;
                    if (scrollWrapper.scrollWidth > scrollWrapper.clientWidth) {
                        e.preventDefault();
                        scrollWrapper.scrollLeft += e.deltaY;
                    }
                }, { passive: false });
            }

            // Fungsi Toggle Popup Date Range Picker
            window.toggleDatePicker = function (force) {
                const dropdown = document.getElementById('datePickerDropdown');
                if (!dropdown) return;
                if (typeof force === 'boolean') {
                    if (force) {
                        dropdown.classList.remove('hidden');
                    } else {
                        dropdown.classList.add('hidden');
                    }
                } else {
                    dropdown.classList.toggle('hidden');
                }
            };

            // Menutup dropdown saat klik di luar kontainer date picker
            document.addEventListener('click', function (e) {
                const container = document.getElementById('datePickerContainer');
                if (container && !container.contains(e.target)) {
                    window.toggleDatePicker(false);
                }
            });

            // Preset Cepat Tanggal
            window.setQuickDateRange = function (days) {
                const today = new Date();
                const endStr = today.toISOString().split('T')[0];
                const past = new Date();
                past.setDate(today.getDate() - (days - 1));
                const startStr = past.toISOString().split('T')[0];

                document.getElementById('inputStartDate').value = startStr;
                document.getElementById('inputEndDate').value = endStr;
                window.applyCustomDateRange();
            };

            // Terapkan Rentang Tanggal Kustom
            window.applyCustomDateRange = function () {
                const s = document.getElementById('inputStartDate').value;
                const e = document.getElementById('inputEndDate').value;
                if (!s || !e) {
                    alert('Silakan pilih tanggal mulai dan tanggal selesai.');
                    return;
                }
                customStartDate = s;
                customEndDate = e;
                window.toggleDatePicker(false);
                fetchChartData();
            };

            // Reset Rentang Tanggal ke Default Mode
            window.resetDateRange = function () {
                customStartDate = null;
                customEndDate = null;
                document.getElementById('inputStartDate').value = '';
                document.getElementById('inputEndDate').value = '';
                window.toggleDatePicker(false);
                fetchChartData();
            };

            // Ganti Mode Tab (Harian, Mingguan, Bulanan, Tahunan)
            window.switchChartPeriod = function (period) {
                currentPeriod = period;

                ['daily', 'weekly', 'monthly', 'yearly'].forEach(function (p) {
                    const btn = document.getElementById('btn-period-' + p);
                    if (btn) {
                        if (p === period) {
                            btn.className = 'chart-period-btn px-3 py-1.5 text-xs font-semibold rounded-lg transition-all shadow-xs bg-[#8B5E3C] text-white';
                        } else {
                            btn.className = 'chart-period-btn px-3 py-1.5 text-xs font-semibold rounded-lg transition-all text-stone-600 hover:text-stone-900 hover:bg-white/80';
                        }
                    }
                });

                fetchChartData();
            };

            // Fetch Data Grafik dari Endpoint API
            function fetchChartData() {
                if (isFetching) return;
                isFetching = true;

                const canvas = document.getElementById('salesTrendChart');
                if (canvas) canvas.style.opacity = '0.5';

                let url = '{{ route("admin.sales-chart") }}?period=' + currentPeriod;
                if (customStartDate && customEndDate) {
                    url += '&start_date=' + customStartDate + '&end_date=' + customEndDate;
                }

                fetch(url)
                    .then(function (res) {
                        if (!res.ok) throw new Error('Gagal memuat data penjualan');
                        return res.json();
                    })
                    .then(function (res) {
                        currentOrdersCount = res.orders_count || [];

                        // Update label tombol date picker
                        const label = document.getElementById('datePickerLabel');
                        if (label && res.date_range) {
                            label.textContent = res.date_range;
                        }

                        // Update input form tanggal jika belum diisi kustom
                        if (!customStartDate && res.start_date) {
                            document.getElementById('inputStartDate').value = res.start_date;
                        }
                        if (!customEndDate && res.end_date) {
                            document.getElementById('inputEndDate').value = res.end_date;
                        }

                        // Resize lebar container agar continuous scroll tetap mulus
                        updateChartInnerWidth(res.labels.length);

                        // Update dataset grafik
                        const cfg = periodSettings[currentPeriod] || periodSettings.daily;
                        chartInstance.data.labels = res.labels;
                        chartInstance.data.datasets[0].data = res.data;
                        chartInstance.data.datasets[0].pointRadius = cfg.pointRadius;
                        chartInstance.update();

                        // Scroll ke posisi kanan (data terbaru)
                        scrollToLatest();

                        // Update teks omset & jumlah transaksi
                        document.getElementById('chartRevenueText').textContent = res.total_revenue_formatted;
                        document.getElementById('chartOrdersText').textContent = res.total_orders + ' Transaksi';
                        document.getElementById('chartPeriodTitle').textContent = res.period_title;
                        document.getElementById('emptyPeriodName').textContent = res.period_title;

                        // Toggle Empty State Overlay & Canvas Visibility
                        const overlay = document.getElementById('chartEmptyOverlay');
                        const scrollWrapper = document.getElementById('chartScrollWrapper');
                        if (overlay) {
                            if (res.has_data) {
                                overlay.classList.add('hidden');
                                overlay.classList.remove('flex');
                                overlay.style.display = 'none';
                                if (scrollWrapper) {
                                    scrollWrapper.style.visibility = 'visible';
                                }
                            } else {
                                overlay.classList.remove('hidden');
                                overlay.classList.add('flex');
                                overlay.style.display = 'flex';
                                if (scrollWrapper) {
                                    scrollWrapper.style.visibility = 'hidden';
                                }
                            }
                        }
                    })
                    .catch(function (err) {
                        console.error('Error fetching sales chart:', err);
                    })
                    .finally(function () {
                        isFetching = false;
                        if (canvas) canvas.style.opacity = '1';
                    });
            }
        });
    </script>
@endpush
