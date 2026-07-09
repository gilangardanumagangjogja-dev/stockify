<x-app-layout>

    {{-- SESSION ALERT --}}
    @if(session('error'))
        <div class="mb-6 flex items-center gap-3 px-5 py-4 rounded-xl
                    bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800
                    text-red-700 dark:text-red-400 font-medium">
            <span class="text-lg">⛔</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if(session('success'))
        <div class="mb-6 flex items-center gap-3 px-5 py-4 rounded-xl
                    bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800
                    text-emerald-700 dark:text-emerald-400 font-medium">
            <span class="text-lg">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="space-y-8">

        {{-- ROLE BANNER --}}
        @if($role === 'staff')
        <div class="flex items-center gap-4 px-5 py-4 rounded-xl border-l-4 border-teal-600
                    bg-teal-50 dark:bg-teal-900/10">
            <div class="w-9 h-9 rounded-lg bg-teal-600 text-white flex items-center justify-center text-sm font-bold flex-shrink-0">
                S
            </div>
            <div>
                <p class="font-bold text-teal-900 dark:text-teal-300">Mode Staff Gudang</p>
                <p class="text-sm text-teal-700/80 dark:text-teal-400/80">Kamu hanya bisa mencatat barang masuk & keluar. Hubungi manager untuk akses lainnya.</p>
            </div>
        </div>
        @elseif($role === 'manager')
        <div class="flex items-center gap-4 px-5 py-4 rounded-xl border-l-4 border-amber-500
                    bg-amber-50 dark:bg-amber-900/10">
            <div class="w-9 h-9 rounded-lg bg-amber-500 text-teal-950 flex items-center justify-center text-sm font-bold flex-shrink-0">
                M
            </div>
            <div>
                <p class="font-bold text-amber-900 dark:text-amber-300">Mode Manajer Gudang</p>
                <p class="text-sm text-amber-700/80 dark:text-amber-400/80">Kamu bisa kelola produk, stok, dan melihat laporan.</p>
            </div>
        </div>
        @endif

        {{-- HEADER --}}
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

            <div>
                <span class="text-teal-700 dark:text-amber-400 text-xs font-bold uppercase tracking-[0.25em]">
                    Ringkasan Operasional
                </span>
                <h1 class="mt-1 text-3xl lg:text-4xl font-bold text-neutral-900 dark:text-white tracking-tight">
                    Dashboard Inventori
                </h1>
                <p class="mt-2 text-neutral-500 dark:text-neutral-400">
                    Selamat datang kembali — pantau aktivitas stok kamu di sini.
                </p>
            </div>

            {{-- QUICK ACTION --}}
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('products.create') }}"
                   class="px-5 py-2.5 rounded-lg bg-teal-700 hover:bg-teal-800
                          text-white font-semibold text-sm shadow-sm
                          transition-colors duration-150">
                    + Tambah Produk
                </a>

                @role('admin|manager')
                <a href="{{ route('reports.index') }}"
                   class="px-5 py-2.5 rounded-lg bg-amber-400 hover:bg-amber-300
                          text-teal-950 font-semibold text-sm shadow-sm
                          transition-colors duration-150">
                    Ekspor Laporan
                </a>
                @endrole
            </div>

        </div>

        {{-- STATS CARD --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

            {{-- PRODUCT --}}
            <div class="rounded-xl bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 border-l-4 border-l-teal-600 p-6">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-neutral-500 dark:text-neutral-400">Total Produk</p>
                    <div class="w-9 h-9 rounded-lg bg-teal-50 dark:bg-teal-900/30 flex items-center justify-center text-teal-700 dark:text-teal-400 text-lg">📦</div>
                </div>
                <h2 class="mt-5 text-4xl font-bold text-neutral-900 dark:text-white tracking-tight">{{ $totalProducts }}</h2>
            </div>

            {{-- CATEGORY --}}
            <div class="rounded-xl bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 border-l-4 border-l-amber-500 p-6">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-neutral-500 dark:text-neutral-400">Total Kategori</p>
                    <div class="w-9 h-9 rounded-lg bg-amber-50 dark:bg-amber-900/30 flex items-center justify-center text-amber-600 dark:text-amber-400 text-lg">🗂</div>
                </div>
                <h2 class="mt-5 text-4xl font-bold text-neutral-900 dark:text-white tracking-tight">{{ $totalCategories }}</h2>
            </div>

            {{-- SUPPLIER --}}
            <div class="rounded-xl bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 border-l-4 border-l-sky-600 p-6">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-neutral-500 dark:text-neutral-400">Total Supplier</p>
                    <div class="w-9 h-9 rounded-lg bg-sky-50 dark:bg-sky-900/30 flex items-center justify-center text-sky-700 dark:text-sky-400 text-lg">🚚</div>
                </div>
                <h2 class="mt-5 text-4xl font-bold text-neutral-900 dark:text-white tracking-tight">{{ $totalSuppliers }}</h2>
            </div>

            {{-- STOCK --}}
            <div class="rounded-xl bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 border-l-4 border-l-rose-600 p-6">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-neutral-500 dark:text-neutral-400">Total Stok</p>
                    <div class="w-9 h-9 rounded-lg bg-rose-50 dark:bg-rose-900/30 flex items-center justify-center text-rose-700 dark:text-rose-400 text-lg">📊</div>
                </div>
                <h2 class="mt-5 text-4xl font-bold text-neutral-900 dark:text-white tracking-tight">{{ $totalStock }}</h2>
            </div>

        </div>

        {{-- TODAY SUMMARY --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

            {{-- STOCK IN --}}
            <div class="rounded-xl bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 p-7">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-neutral-500 dark:text-neutral-400">Barang Masuk Hari Ini</p>
                        <h2 class="mt-3 text-5xl font-bold text-emerald-600 tracking-tight">{{ $todayStockIn }}</h2>
                    </div>
                    <div class="w-16 h-16 rounded-xl bg-emerald-50 dark:bg-emerald-900/30 flex items-center justify-center text-3xl">
                        📥
                    </div>
                </div>
            </div>

            {{-- STOCK OUT --}}
            <div class="rounded-xl bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 p-7">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-neutral-500 dark:text-neutral-400">Barang Keluar Hari Ini</p>
                        <h2 class="mt-3 text-5xl font-bold text-rose-600 tracking-tight">{{ $todayStockOut }}</h2>
                    </div>
                    <div class="w-16 h-16 rounded-xl bg-rose-50 dark:bg-rose-900/30 flex items-center justify-center text-3xl">
                        📤
                    </div>
                </div>
            </div>

        </div>

        {{-- QUICK STATS --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

            {{-- STOCK IN BULAN INI --}}
            <div class="rounded-xl bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-neutral-500 dark:text-neutral-400 text-sm">Stock In Bulan Ini</p>
                        <h2 class="mt-2 text-3xl font-bold text-neutral-900 dark:text-white tracking-tight">{{ $monthlyStockIn }} unit</h2>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-teal-50 dark:bg-teal-900/30 flex items-center justify-center text-2xl">📥</div>
                </div>
                <div class="mt-5">
                    <div class="flex justify-between mb-1.5">
                        <span class="text-xs text-neutral-500 dark:text-neutral-400">vs rata-rata 3 bulan</span>
                        <span class="text-xs font-bold text-teal-700 dark:text-teal-400">{{ $monthlyStockInPct }}%</span>
                    </div>
                    <div class="w-full h-2 bg-neutral-100 dark:bg-neutral-800 rounded-full overflow-hidden">
                        <div class="h-full bg-teal-600 rounded-full transition-all duration-700" style="width: {{ $monthlyStockInPct }}%"></div>
                    </div>
                </div>
            </div>

            {{-- BEST SELLER --}}
            <div class="rounded-xl bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-neutral-500 dark:text-neutral-400 text-sm">Best Seller</p>
                        <h2 class="mt-2 text-xl font-bold text-neutral-900 dark:text-white truncate max-w-[160px]">{{ $bestSellerName }}</h2>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-amber-50 dark:bg-amber-900/30 flex items-center justify-center text-2xl">🔥</div>
                </div>
                <div class="mt-5">
                    <div class="flex justify-between mb-1.5">
                        <span class="text-xs text-neutral-500 dark:text-neutral-400">Dominasi Stock Out</span>
                        <span class="text-xs font-bold text-amber-600 dark:text-amber-400">{{ $bestSellerPct }}%</span>
                    </div>
                    <div class="w-full h-2 bg-neutral-100 dark:bg-neutral-800 rounded-full overflow-hidden">
                        <div class="h-full bg-amber-500 rounded-full transition-all duration-700" style="width: {{ $bestSellerPct }}%"></div>
                    </div>
                </div>
            </div>

            {{-- PERFORMANCE --}}
            <div class="rounded-xl bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-neutral-500 dark:text-neutral-400 text-sm">Stock Health</p>
                        <h2 class="mt-2 text-3xl font-bold text-neutral-900 dark:text-white tracking-tight">{{ $performanceLabel }}</h2>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-emerald-50 dark:bg-emerald-900/30 flex items-center justify-center text-2xl">🚀</div>
                </div>
                <div class="mt-5">
                    <div class="flex justify-between mb-1.5">
                        <span class="text-xs text-neutral-500 dark:text-neutral-400">Produk aman (stok > 5)</span>
                        <span class="text-xs font-bold text-emerald-600 dark:text-emerald-400">{{ $healthPct }}%</span>
                    </div>
                    <div class="w-full h-2 bg-neutral-100 dark:bg-neutral-800 rounded-full overflow-hidden">
                        <div class="h-full bg-emerald-600 rounded-full transition-all duration-700" style="width: {{ $healthPct }}%"></div>
                    </div>
                </div>
            </div>

        </div>

        {{-- REAL CHART.JS --}}
        <div class="bg-white dark:bg-neutral-900 rounded-xl border border-neutral-200 dark:border-neutral-800 overflow-hidden">

            {{-- HEADER --}}
            <div class="px-7 py-5 border-b border-neutral-100 dark:border-neutral-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                <div>
                    <h2 class="text-xl font-bold text-neutral-900 dark:text-white">
                        Analitik Inventori
                    </h2>
                    <p class="text-neutral-500 dark:text-neutral-400 mt-1 text-sm">
                        Stock In vs Stock Out — {{ now()->year }}
                    </p>
                </div>

                {{-- LEGEND --}}
                <div class="flex items-center gap-5 text-sm font-semibold">
                    <span class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-teal-600 inline-block"></span>
                        <span class="text-neutral-600 dark:text-neutral-300">Stock In</span>
                    </span>
                    <span class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-rose-400 inline-block"></span>
                        <span class="text-neutral-600 dark:text-neutral-300">Stock Out</span>
                    </span>
                </div>

            </div>

            {{-- CANVAS --}}
            <div class="p-7">
                <div class="relative h-80">
                    <canvas id="stockChart"></canvas>
                </div>
            </div>

        </div>

        {{-- LOW STOCK --}}
        <div class="bg-white dark:bg-neutral-900 rounded-xl border border-neutral-200 dark:border-neutral-800 overflow-hidden">

            <div class="px-7 py-5 border-b border-neutral-100 dark:border-neutral-800">
                <h2 class="text-xl font-bold text-rose-600 flex items-center gap-2">
                    <span>⚠</span> Stok Menipis
                </h2>
                <p class="text-neutral-500 dark:text-neutral-400 mt-1 text-sm">
                    Produk yang perlu segera direstock
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-neutral-50 dark:bg-neutral-800/50">
                        <tr>
                            <th class="px-7 py-4 text-left text-xs font-bold uppercase tracking-wide text-neutral-500 dark:text-neutral-400">Produk</th>
                            <th class="px-7 py-4 text-left text-xs font-bold uppercase tracking-wide text-neutral-500 dark:text-neutral-400">Stok</th>
                            <th class="px-7 py-4 text-left text-xs font-bold uppercase tracking-wide text-neutral-500 dark:text-neutral-400">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lowStocks as $product)
                            <tr class="border-b border-neutral-100 dark:border-neutral-800 hover:bg-neutral-50 dark:hover:bg-neutral-800/50 transition-colors duration-150">
                                <td class="px-7 py-5 font-semibold text-neutral-900 dark:text-white">
                                    {{ $product->name }}
                                </td>
                                <td class="px-7 py-5">
                                    <span class="px-3 py-1 rounded-md bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 font-bold text-sm">
                                        {{ $product->stock }}
                                    </span>
                                </td>
                                <td class="px-7 py-5">
                                    <span class="px-3 py-1 rounded-md bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 font-bold text-sm">
                                        Stok Rendah
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-7 py-12 text-center text-neutral-500 dark:text-neutral-400">
                                    Tidak ada produk dengan stok menipis 🎉
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

    </div>


{{-- CHART.JS SCRIPT --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
(function () {
    const labels  = @json($chartLabels);
    const dataIn  = @json($chartStockIn);
    const dataOut = @json($chartStockOut);

    const isDark = () => document.documentElement.classList.contains('dark');
    const gridColor  = () => isDark() ? 'rgba(255,255,255,0.07)' : 'rgba(0,0,0,0.06)';
    const labelColor = () => isDark() ? '#9ca3af' : '#6b7280';

    const ctx = document.getElementById('stockChart').getContext('2d');

    const gradIn = ctx.createLinearGradient(0, 0, 0, 300);
    gradIn.addColorStop(0, 'rgba(13,148,136,0.35)');
    gradIn.addColorStop(1, 'rgba(13,148,136,0)');

    const chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels,
            datasets: [
                {
                    type: 'line',
                    label: 'Stock In',
                    data: dataIn,
                    borderColor: '#0d9488',
                    backgroundColor: gradIn,
                    borderWidth: 3,
                    pointBackgroundColor: '#0d9488',
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    tension: 0.4,
                    fill: true,
                    order: 1,
                },
                {
                    type: 'bar',
                    label: 'Stock Out',
                    data: dataOut,
                    backgroundColor: 'rgba(251,113,133,0.75)',
                    borderRadius: 6,
                    borderSkipped: false,
                    order: 2,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: isDark() ? '#171717' : '#fff',
                    titleColor:      isDark() ? '#f5f5f5' : '#111827',
                    bodyColor:       isDark() ? '#d4d4d4' : '#374151',
                    borderColor:     isDark() ? '#404040' : '#e5e7eb',
                    borderWidth: 1,
                    padding: 12,
                    cornerRadius: 8,
                    callbacks: {
                        label: ctx => ` ${ctx.dataset.label}: ${ctx.parsed.y} unit`,
                    },
                },
            },
            scales: {
                x: {
                    grid:  { color: gridColor() },
                    ticks: { color: labelColor(), font: { size: 12, weight: '600' } },
                },
                y: {
                    grid:  { color: gridColor() },
                    ticks: { color: labelColor(), font: { size: 12 }, callback: v => v + ' unit' },
                    beginAtZero: true,
                },
            },
        },
    });

    // Update chart colors on dark mode toggle
    const observer = new MutationObserver(() => {
        chart.options.scales.x.grid.color  = gridColor();
        chart.options.scales.x.ticks.color = labelColor();
        chart.options.scales.y.grid.color  = gridColor();
        chart.options.scales.y.ticks.color = labelColor();
        chart.update();
    });
    observer.observe(document.documentElement, { attributeFilter: ['class'] });
})();
</script>

</x-app-layout>