@extends('layouts.app')

@section('content')
<div class="space-y-4">
    <!-- Header -->
    <div class="flex flex-col md:flex-row bg-white rounded-sm px-6 py-4 md:items-center md:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-[#2b4031]">Dashboard</h1>
            <p class="mt-1 text-gray-500">Selamat datang di Sistem Informasi Persediaan Bahan Baku.</p>
        </div>
        <div class="mt-4 md:mt-0">
    <form action="{{ route('dashboard') }}" method="GET">
        <div class="flex items-center gap-2">
            <span class="text-sm font-medium text-gray-600">
                Periode
            </span>

            <input
                type="month"
                name="periode"
                id="periode"
                value="{{ $periode }}"
                onchange="this.form.submit()"
                class="px-4 py-2 rounded-lg border border-gray-300
                       bg-white text-gray-700 font-medium
                       focus:outline-none
                       focus:ring-2 focus:ring-[#2b4031]
                       focus:border-[#2b4031]"
            >
        </div>
    </form>
</div>
    </div>

    <!-- Baris 1 -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-2">
        <!-- Total Material -->
        <div class="bg-white rounded-sm shadow-sm border border-gray-100 py-6 hover:shadow-lg transition duration-300">
            <div class="items-center text-center">
                <div class="ml-2">
                    <h2 class="mt-1 text-3xl font-bold text-green-600"><i class="fa-solid fa-box text-[22px] text-green-600 pr-3"></i>{{ $totalMaterial }}</h2>
                    <p class="text-[#2b4031] text-lg border-b border-dashed border-gray-300 inline-block">Total Bahan</p>
                </div>
            </div>
        </div>
        <!-- Total Menu -->
        <div class="bg-white rounded-sm shadow-sm border border-gray-100 py-6 hover:shadow-lg transition duration-300">
            <div class="items-center text-center">
                <div class="ml-2">
                    <h2 class="mt-1 text-3xl font-bold text-yellow-600"><i class="fa-solid fa-mug-saucer text-[22px] text-yellow-600 pr-2"></i>{{ $totalMenu }}</h2>
                    <p class="text-[#2b4031] text-lg border-b border-dashed border-gray-300 inline-block">Total Menu</p>
                </div>
            </div>
        </div>
        <!-- Total Masuk -->
        <div class="bg-white rounded-sm shadow-sm border border-gray-100 py-6 hover:shadow-lg transition duration-300">
            <div class="items-center text-center">
                <div class="ml-2">
                    <h2 class="mt-1 text-3xl font-bold text-blue-600"><i class="fa-solid fa-cart-plus text-[22px] text-blue-600 pr-2"></i>{{ $totalStockIn }}</h2>
                    <p class="text-[#2b4031] text-lg border-b border-dashed border-gray-300 inline-block">Total Stock Masuk</p>
                </div>
            </div>
        </div>
        <!-- Total Keluar -->
        <div class="bg-white rounded-sm shadow-sm border border-gray-100 py-6 hover:shadow-lg transition duration-300">
            <div class="items-center text-center">
                <div class="ml-2">
                    <h2 class="mt-1 text-3xl font-bold text-red-600"><i class="fa-solid fa-box-open text-[22px] text-red-600 pr-2"></i></i>{{ $totalUsage }}</h2>
                    <p class="text-[#2b4031] text-lg border-b border-dashed border-gray-300 inline-block">Total Penggunaan</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Baris 2 -->
    <div class="grid grid-cols-1 xl:grid-cols-4 gap-2 items-stretch">
        <!-- Grafik Pemakaian -->
        <div class="xl:col-span-3">
            <div class="bg-white rounded-sm shadow-sm border border-gray-100 p-6 h-full flex flex-col">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-[#2b4031]">Grafik Pemakaian</h2>
                    <p class="text-sm text-gray-500">Total penggunaan bahan dalam 30 hari terakhir.</p>
                </div>
    
                <div class="bg-white rounded-xl shadow p-6 mt-5 flex-1">
                    <canvas id="usageChart" data-labels="{{ implode(',', $usageChart['labels']) }}"
                        data-values="{{ implode(',', $usageChart['data']) }}">
                    </canvas>
                </div>
            </div>
        </div>

        <!-- Aktifitas Terbaru -->
        <div class="xl:col-span-1">
            <div class="bg-white rounded-sm shadow-sm border border-gray-100 p-10 h-full flex flex-col">
                <h2 class="text-lg font-semibold text-[#2b4031] mb-6">Aktivitas Terbaru</h2>
                <div class="space-y-5">
                    <!-- Stock In -->
                    @foreach($latestStockIn as $stock)
                    <div class="flex gap-4">
                        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                            <span class="text-green-600"><i class="fa-solid fa-plus"></i></span>
                        </div>
                        <div>
                            <h4 class="font-semibold text-[#2b4031]">Stock Masuk</h4>
                            <p class="text-sm text-gray-500">{{ $stock->transaction_code }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ \Carbon\Carbon::parse($stock->transaction_date)->format('d M Y') }}</p>
                        </div>
                    </div>
                    @endforeach

                    <!-- Usage -->
                    @foreach($latestUsage as $usage)
                    <div class="flex gap-4">
                        <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center">
                            <span class="text-red-600"><i class="fa-solid fa-minus"></i></span>
                        </div>

                        <div>
                            <h4 class="font-semibold text-[#2b4031]">Pemakaian</h4>
                            <p class="text-sm text-gray-500">{{ ucfirst($usage->type) }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ \Carbon\Carbon::parse($usage->usage_date)->format('d M Y') }}</p>
                        </div>
                    </div>
                    @endforeach

                    <!-- Stock Opname -->
                    @foreach($latestOpname as $opname)
                    <div class="flex gap-4">
                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                            <span class="text-blue-600"><i class="fa-solid fa-check"></i></span>
                        </div>
                        <div>
                            <h4 class="font-semibold text-[#2b4031]">Stock Opname</h4>
                            <p class="text-sm text-gray-500">{{ $opname->material->material_name ?? '-' }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ \Carbon\Carbon::parse($opname->opname_date)->format('d M Y') }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Baris 3 -->
    <div class="grid grid-cols-1 xl:grid-cols-4 gap-4 items-stretch">
        <!-- Material Hampir Habis -->
        <div class="xl:col-span-2">
            <div class="bg-white rounded-sm shadow-sm border border-gray-100 h-full flex flex-col overflow-hidden">
                <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h2 class="font-semibold text-gray-700">Material Hampir Habis</h2>
                        <p class="text-sm text-gray-500 mt-1">Material dengan stok di bawah Safety Stock.</p>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-red-100 text-red-600 text-sm font-semibold">{{ $lowStock->count() }} Material</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs uppercase tracking-wider text-gray-500">Material</th>
                                <th class="px-6 py-4 text-center text-xs uppercase tracking-wider text-gray-500">Stock</th>
                                <th class="px-6 py-4 text-center text-xs uppercase tracking-wider text-gray-500">Safety Stock</th>
                                <th class="px-6 py-4 text-center text-xs uppercase tracking-wider text-gray-500">Status</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse($lowStock as $item)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 font-medium text-gray-700">
                                        {{ $item->material->material_name }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="font-semibold text-red-600">{{ $item->material->current_stock }}</span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        {{ $item->safety_stock }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-flex px-3 py-1 rounded-full bg-red-100 text-red-600 text-xs font-semibold">Critical</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-8 text-gray-400">
                                        Tidak ada material yang berada di bawah Safety Stock.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Grafik Stock Masuk -->
        <div class="xl:col-span-2">
            <div class="bg-white rounded-sm shadow-sm border border-gray-100 p-6 h-full flex flex-col">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-lg font-semibold text-gray-700">Grafik Stock Masuk</h2>
                    <p class="text-sm text-gray-500">Total pembelian bahan dalam 30 hari terakhir.</p>
                </div>

                <div class="bg-white rounded-xl shadow p-6">
                    <canvas id="stockChart" class="w-full h-64"
                        data-labels="{{ implode(',', $stockInChart['labels']) }}"
                        data-values="{{ implode(',', $stockInChart['data']) }}">
                    </canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Baris 4 -->
    <div class="grid grid-cols-1 xl:grid-cols-6 gap-4 items-stretch">
        <!-- Nilai Persediaan -->
        <div class="xl:col-span-2">
            <div class="bg-white rounded-sm shadow-sm border border-gray-100 p-6 h-full flex flex-col">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-700">Total Nilai Persediaan</h2>
                    <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-emerald-600"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 2v2m0 16v2m10-10h-2M4 12H2"/>
                        </svg>
                    </div>
                </div>

                <div class="mt-8">
                    <p class="text-sm text-gray-500">Total aset persediaan saat ini</p>
                    <h1 class="mt-2 text-4xl font-bold text-emerald-600 break-words">
                        Rp {{ number_format($inventoryValue,0,',','.') }}
                    </h1>
                </div>

                <div class="mt-8 border-t pt-4">
                    <div class="flex justify-between">
                        <span class="text-gray-500 text-sm">Total Material</span>
                        <span class="font-semibold">{{ $totalMaterial }}</span>
                    </div>
                    <div class="flex justify-between mt-3">
                        <span class="text-gray-500 text-sm">Total Menu</span>
                        <span class="font-semibold">{{ $totalMenu }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rekomendasi Pembelian -->
        <div class="xl:col-span-4">
            <div class="bg-white rounded-sm shadow-sm border border-gray-100 h-full flex flex-col overflow-hidden">
                <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h2 class="font-semibold text-gray-700">Rekomendasi Pembelian (EOQ)</h2>
                        <p class="text-sm text-gray-500 mt-1">Material yang telah mencapai Reorder Point.</p>
                    </div>

                    <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-sm font-semibold">
                        {{ $needOrder->count() }} Material
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs uppercase tracking-wider text-gray-500">Material</th>
                                <th class="px-6 py-4 text-center text-xs uppercase tracking-wider text-gray-500">Stock</th>
                                <th class="px-6 py-4 text-center text-xs uppercase tracking-wider text-gray-500">Reorder Point</th>
                                <th class="px-6 py-4 text-center text-xs uppercase tracking-wider text-gray-500">EOQ</th>
                                <th class="px-6 py-4 text-center text-xs uppercase tracking-wider text-gray-500">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($needOrder as $item)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 font-medium text-gray-700">
                                        {{ $item->material->material_name }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        {{ $item->material->current_stock }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        {{ $item->reorder_point }}
                                    </td>
                                    <td class="px-6 py-4 text-center font-semibold text-indigo-600">
                                        {{ number_format($item->eoq,2) }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-flex px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-semibold">
                                            Order
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-8 text-gray-400">
                                        Tidak ada rekomendasi pembelian.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Grafik Pemakaian
    const usageCanvas = document.getElementById("usageChart");
    const usageLabels = usageCanvas.dataset.labels.split(",");
    const usageData = usageCanvas.dataset.values.split(",").map(Number);

    new Chart(usageCanvas, {
        type: 'line',
        data: {
            labels: usageLabels,
            datasets: [{
                label: 'Total Pemakaian',
                data: usageData,
                borderColor: '#EF4444',
                backgroundColor: 'rgba(239,68,68,.15)',
                pointBackgroundColor: '#EF4444',
                pointRadius: 4,
                pointHoverRadius: 6,
                fill: true,
                tension: 0.35
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Jumlah Pemakaian'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Tanggal'
                    }
                }
            }
        }
    });

    // Grafik Stock Masuk
    const stockCanvas = document.getElementById("stockChart");
    const stockLabels = stockCanvas.dataset.labels.split(",");
    const stockData = stockCanvas.dataset.values.split(",").map(Number);

    new Chart(stockCanvas, {
        type: 'bar',
        data: {
            labels: stockLabels,
            datasets: [{
                label: 'Total Bahan Masuk',
                data: stockData,
                backgroundColor: '#3B82F6',
                borderColor: '#2563EB',
                borderWidth: 1,
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 5000
                    },
                    title: {
                        display: true,
                        text: 'Jumlah Bahan Masuk'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Tanggal'
                    }
                }
            }
        }
    });
</script>
@endpush