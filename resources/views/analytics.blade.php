@extends('layouts.app')

@section('title', 'Analytics - BSKJI')

@section('content')
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2 text-sm text-gray-400 mb-1">
                <span>BSKJI</span>
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
                <span class="text-blue-500 font-medium">Analytics</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">
                Analytics <span class="text-blue-600">Dashboard</span>
            </h1>
        </div>
        <a href="{{ route('kerja-sama.export') }}"
           class="flex items-center gap-2 rounded-xl bg-emerald-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-emerald-500/25 hover:bg-emerald-600 transition-all">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
            </svg>
            Export Excel
        </a>
    </div>

    {{-- Filter Bar --}}
    <form id="analyticsFilter" method="GET" action="{{ route('analytics') }}"
          class="rounded-2xl bg-white border border-gray-100 shadow-sm p-4 mb-6">
        <div class="flex flex-col lg:flex-row lg:items-end gap-3 flex-wrap">
            {{-- Icon Filter --}}
            <div class="flex items-center gap-2 text-sm font-semibold text-gray-700 shrink-0">
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50">
                    <svg class="h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 01-.659 1.591l-5.432 5.432a2.25 2.25 0 00-.659 1.591v2.927a2.25 2.25 0 01-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 00-.659-1.591L3.659 7.409A2.25 2.25 0 013 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0112 3z" />
                    </svg>
                </div>
                <span>Filter</span>
            </div>

            {{-- Balai --}}
            <div class="flex-1 min-w-36">
                <label class="block text-xs font-medium text-gray-500 mb-1">Balai</label>
                <select name="balai" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    <option value="">Semua Balai</option>
                    @foreach($balaiList as $b)
                        <option value="{{ $b }}" {{ request('balai') === $b ? 'selected' : '' }}>{{ $b }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Ruang Lingkup --}}
            <div class="flex-1 min-w-36">
                <label class="block text-xs font-medium text-gray-500 mb-1">Ruang Lingkup</label>
                <select name="ruang_lingkup" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    <option value="">Semua Ruang Lingkup</option>
                    @foreach($ruangLingkupList as $rl)
                        <option value="{{ $rl }}" {{ request('ruang_lingkup') === $rl ? 'selected' : '' }}>{{ $rl }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Negara --}}
            <div class="flex-1 min-w-36">
                <label class="block text-xs font-medium text-gray-500 mb-1">Asal Negara</label>
                <select name="negara" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                    <option value="">Semua Negara</option>
                    @foreach($negaraList as $n)
                        <option value="{{ $n }}" {{ request('negara') === $n ? 'selected' : '' }}>{{ $n }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Rentang Tahun --}}
            <div class="flex items-end gap-2">
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Tahun Dari</label>
                    <input type="number" name="tahun_dari" value="{{ request('tahun_dari') }}" placeholder="2015"
                           min="1990" max="{{ date('Y') }}"
                           class="w-24 rounded-xl border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
                <span class="text-gray-400 pb-2">—</span>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Sampai</label>
                    <input type="number" name="tahun_sampai" value="{{ request('tahun_sampai') }}" placeholder="{{ date('Y') }}"
                           min="1990" max="{{ date('Y') }}"
                           class="w-24 rounded-xl border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
                </div>
            </div>

            {{-- Tombol --}}
            <div class="flex items-end gap-2">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2 rounded-xl text-sm transition-colors shadow-sm">
                    Terapkan
                </button>
                @if(request()->hasAny(['balai','ruang_lingkup','negara','tahun_dari','tahun_sampai']))
                    <a href="{{ route('analytics') }}"
                       class="text-sm text-gray-500 hover:text-gray-700 px-4 py-2 rounded-xl hover:bg-gray-100 transition-colors border border-gray-200">
                        Reset
                    </a>
                @endif
            </div>
        </div>

        {{-- Badge filter aktif --}}
        @if(request()->hasAny(['balai','ruang_lingkup','negara','tahun_dari','tahun_sampai']))
            <div class="flex flex-wrap gap-2 mt-3 pt-3 border-t border-gray-100">
                <span class="text-xs text-gray-400 self-center">Filter aktif:</span>
                @if(request('balai'))
                    <span class="inline-flex items-center gap-1 bg-blue-100 text-blue-700 text-xs font-medium px-2.5 py-1 rounded-full">
                        🏛️ {{ request('balai') }}
                    </span>
                @endif
                @if(request('ruang_lingkup'))
                    <span class="inline-flex items-center gap-1 bg-violet-100 text-violet-700 text-xs font-medium px-2.5 py-1 rounded-full">
                        📋 {{ request('ruang_lingkup') }}
                    </span>
                @endif
                @if(request('negara'))
                    <span class="inline-flex items-center gap-1 bg-purple-100 text-purple-700 text-xs font-medium px-2.5 py-1 rounded-full">
                        🌍 {{ request('negara') }}
                    </span>
                @endif
                @if(request('tahun_dari') || request('tahun_sampai'))
                    <span class="inline-flex items-center gap-1 bg-amber-100 text-amber-700 text-xs font-medium px-2.5 py-1 rounded-full">
                        📅 {{ request('tahun_dari', '...') }} — {{ request('tahun_sampai', date('Y')) }}
                    </span>
                @endif
            </div>
        @endif
    </form>

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <div class="stat-card rounded-2xl bg-gradient-to-br from-blue-500 to-blue-700 p-5 shadow-lg shadow-blue-500/20">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-blue-100 uppercase tracking-wider">Total Kerja Sama</p>
                    <p class="text-3xl font-bold text-white mt-2">{{ number_format($totalKerjaSama) }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/20 backdrop-blur-sm">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0" />
                    </svg>
                </div>
            </div>
        </div>
        <div class="stat-card rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-700 p-5 shadow-lg shadow-emerald-500/20">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-emerald-100 uppercase tracking-wider">Aktif</p>
                    <p class="text-3xl font-bold text-white mt-2">{{ number_format($totalActive) }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/20 backdrop-blur-sm">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>
        <div class="stat-card rounded-2xl bg-gradient-to-br from-red-500 to-red-700 p-5 shadow-lg shadow-red-500/20">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-red-100 uppercase tracking-wider">Kadaluarsa</p>
                    <p class="text-3xl font-bold text-white mt-2">{{ number_format($totalExpired) }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/20 backdrop-blur-sm">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>
        <div class="stat-card rounded-2xl bg-gradient-to-br from-amber-500 to-amber-700 p-5 shadow-lg shadow-amber-500/20">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-amber-100 uppercase tracking-wider">Non-Aktif</p>
                    <p class="text-3xl font-bold text-white mt-2">{{ number_format($totalNonActive) }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/20 backdrop-blur-sm">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts Row 1 --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        {{-- Status Distribution (Chart.js - Doughnut) --}}
        <div class="rounded-2xl bg-white border border-gray-100 shadow-sm p-6">
            <h3 class="text-base font-semibold text-gray-900 mb-1">Distribusi Status</h3>
            <p class="text-xs text-gray-400 mb-6">Persentase kerja sama berdasarkan status</p>
            <div class="flex items-center justify-center" style="height: 280px;">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        {{-- Trend per Tahun (ApexCharts - Area) --}}
        <div class="rounded-2xl bg-white border border-gray-100 shadow-sm p-6">
            <h3 class="text-base font-semibold text-gray-900 mb-1">Tren Kerja Sama per Tahun</h3>
            <p class="text-xs text-gray-400 mb-6">Jumlah kerja sama berdasarkan tahun penandatangan</p>
            <div id="trendChart" style="height: 280px;"></div>
        </div>
    </div>

    {{-- Charts Row 2 --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        {{-- Jenis Pihak (Chart.js - Polar Area) --}}
        <div class="rounded-2xl bg-white border border-gray-100 shadow-sm p-6">
            <h3 class="text-base font-semibold text-gray-900 mb-1">Jenis Pihak</h3>
            <p class="text-xs text-gray-400 mb-6">Distribusi kerja sama berdasarkan jenis pihak</p>
            <div class="flex items-center justify-center" style="height: 280px;">
                <canvas id="jenisPihakChart"></canvas>
            </div>
        </div>

        {{-- Unit Kerja (ApexCharts - Horizontal Bar) --}}
        <div class="rounded-2xl bg-white border border-gray-100 shadow-sm p-6">
            <h3 class="text-base font-semibold text-gray-900 mb-1">Kerja Sama per Balai</h3>
            <p class="text-xs text-gray-400 mb-6">Jumlah kerja sama berdasarkan balai</p>
            <div id="unitKerjaChart" style="height: 280px;"></div>
        </div>
    </div>

    {{-- Charts Row 3 --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Ruang Lingkup (ApexCharts - Donut) --}}
        <div class="rounded-2xl bg-white border border-gray-100 shadow-sm p-6">
            <h3 class="text-base font-semibold text-gray-900 mb-1">Distribusi Ruang Lingkup</h3>
            <p class="text-xs text-gray-400 mb-6">Kerja sama berdasarkan ruang lingkup umum</p>
            <div id="ruangLingkupChart" style="height: 280px;"></div>
        </div>

        {{-- Summary Stats --}}
        <div class="rounded-2xl bg-white border border-gray-100 shadow-sm p-6">
            <h3 class="text-base font-semibold text-gray-900 mb-1">Ringkasan per Balai</h3>
            <p class="text-xs text-gray-400 mb-6">Perbandingan jumlah kerja sama tiap balai</p>
            <div class="space-y-4 max-h-[280px] overflow-y-auto custom-scrollbar pr-2">
                @foreach($unitKerjaData as $unit)
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-xs font-medium text-gray-600 truncate max-w-[200px]">{{ $unit->balai }}</span>
                            <span class="text-xs font-bold text-gray-800">{{ $unit->total }}</span>
                        </div>
                        <div class="h-2 w-full rounded-full bg-gray-100 overflow-hidden">
                            <div class="h-full rounded-full bg-gradient-to-r from-blue-400 to-blue-600 transition-all duration-500" 
                                 style="width: {{ $totalKerjaSama > 0 ? ($unit->total / $totalKerjaSama) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ===== Chart.js - Status Doughnut Chart =====
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        const statusLabels = {!! json_encode($statusData->pluck('label')) !!};
        const statusValues = {!! json_encode($statusData->pluck('total')) !!};
        
        const statusColors = statusLabels.map(label => {
            if (label === 'AKTIF') return 'rgba(16, 185, 129, 0.85)';
            if (label === 'Tidak Diketahui') return 'rgba(156, 163, 175, 0.85)';
            return 'rgba(245, 158, 11, 0.85)';
        });
        const statusBorders = statusLabels.map(label => {
            if (label === 'AKTIF') return 'rgba(16, 185, 129, 1)';
            if (label === 'Tidak Diketahui') return 'rgba(156, 163, 175, 1)';
            return 'rgba(245, 158, 11, 1)';
        });

        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: statusLabels,
                datasets: [{
                    data: statusValues,
                    backgroundColor: statusColors,
                    borderColor: statusBorders,
                    borderWidth: 2,
                    hoverOffset: 8,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            pointStyleWidth: 10,
                            font: { family: 'Inter', size: 12, weight: '500' },
                        }
                    }
                },
                animation: {
                    animateRotate: true,
                    duration: 1500,
                }
            }
        });

        // ===== Chart.js - Jenis Pihak Polar Area Chart =====
        const jenisPihakCtx = document.getElementById('jenisPihakChart').getContext('2d');
        const jenisPihakLabels = {!! json_encode($jenisPihakData->pluck('jenis_pihak')) !!};
        const jenisPihakValues = {!! json_encode($jenisPihakData->pluck('total')) !!};
        
        new Chart(jenisPihakCtx, {
            type: 'polarArea',
            data: {
                labels: jenisPihakLabels,
                datasets: [{
                    data: jenisPihakValues,
                    backgroundColor: [
                        'rgba(99, 102, 241, 0.7)',
                        'rgba(16, 185, 129, 0.7)',
                        'rgba(245, 158, 11, 0.7)',
                        'rgba(236, 72, 153, 0.7)',
                        'rgba(139, 92, 246, 0.7)',
                        'rgba(239, 68, 68, 0.7)',
                    ],
                    borderColor: [
                        'rgba(99, 102, 241, 1)',
                        'rgba(16, 185, 129, 1)',
                        'rgba(245, 158, 11, 1)',
                        'rgba(236, 72, 153, 1)',
                        'rgba(139, 92, 246, 1)',
                        'rgba(239, 68, 68, 1)',
                    ],
                    borderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 16,
                            usePointStyle: true,
                            font: { family: 'Inter', size: 12, weight: '500' },
                        }
                    }
                },
                scales: {
                    r: {
                        grid: { color: 'rgba(0,0,0,0.05)' },
                        ticks: { display: false },
                    }
                },
                animation: { duration: 1500 }
            }
        });

        // ===== ApexCharts - Trend Area Chart =====
        const trendOptions = {
            series: [{
                name: 'Kerja Sama',
                data: {!! json_encode($periodeData->pluck('total')) !!}
            }],
            chart: {
                type: 'area',
                height: 280,
                fontFamily: 'Inter, sans-serif',
                toolbar: { show: false },
                zoom: { enabled: false },
            },
            colors: ['#3b82f6'],
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 3 },
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.4,
                    opacityTo: 0.05,
                    stops: [0, 90, 100]
                }
            },
            xaxis: {
                categories: {!! json_encode($periodeData->pluck('tahun')) !!},
                labels: { style: { fontSize: '12px', fontFamily: 'Inter', colors: '#94a3b8' } },
                axisBorder: { show: false },
                axisTicks: { show: false },
            },
            yaxis: {
                labels: { style: { fontSize: '12px', fontFamily: 'Inter', colors: '#94a3b8' } },
            },
            grid: {
                borderColor: '#f1f5f9',
                strokeDashArray: 4,
                xaxis: { lines: { show: false } },
            },
            tooltip: {
                theme: 'dark',
                y: { formatter: function(val) { return val + ' kerja sama'; } }
            },
        };
        new ApexCharts(document.querySelector("#trendChart"), trendOptions).render();

        // ===== ApexCharts - Unit Kerja Horizontal Bar =====
        const unitKerjaOptions = {
            series: [{
                name: 'Jumlah',
                data: {!! json_encode($unitKerjaData->pluck('total')) !!}
            }],
            chart: {
                type: 'bar',
                height: 280,
                fontFamily: 'Inter, sans-serif',
                toolbar: { show: false },
            },
            plotOptions: {
                bar: {
                    horizontal: true,
                    borderRadius: 6,
                    barHeight: '60%',
                    distributed: true,
                }
            },
            colors: ['#3b82f6', '#6366f1', '#8b5cf6', '#a855f7', '#d946ef', '#ec4899', '#f43f5e', '#f97316', '#eab308', '#22c55e', '#14b8a6', '#06b6d4', '#0ea5e9', '#2563eb'],
            dataLabels: {
                enabled: true,
                style: { fontSize: '11px', fontFamily: 'Inter', fontWeight: 600 },
                formatter: function(val) { return val; }
            },
            xaxis: {
                categories: {!! json_encode($unitKerjaData->pluck('balai')) !!},
                labels: { style: { fontSize: '11px', fontFamily: 'Inter', colors: '#94a3b8' } },
            },
            yaxis: {
                labels: {
                    style: { fontSize: '11px', fontFamily: 'Inter', colors: '#64748b' },
                    maxWidth: 150,
                }
            },
            grid: { borderColor: '#f1f5f9', xaxis: { lines: { show: true } }, yaxis: { lines: { show: false } } },
            legend: { show: false },
            tooltip: { theme: 'dark' },
        };
        new ApexCharts(document.querySelector("#unitKerjaChart"), unitKerjaOptions).render();

        // ===== ApexCharts - Ruang Lingkup Donut Chart =====
        const rlData = {!! json_encode($ruangLingkupData) !!};
        const rlOptions = {
            series: rlData.map(item => item.total),
            chart: {
                type: 'donut',
                height: 280,
                fontFamily: 'Inter, sans-serif',
            },
            labels: rlData.map(item => item.ruang_lingkup_umum),
            colors: ['#3b82f6', '#6366f1', '#8b5cf6', '#ec4899', '#f43f5e', '#f97316', '#eab308', '#22c55e', '#14b8a6'],
            plotOptions: {
                pie: {
                    donut: {
                        size: '65%',
                        labels: {
                            show: true,
                            total: {
                                show: true,
                                label: 'Total',
                                fontSize: '14px',
                                fontFamily: 'Inter',
                                color: '#64748b',
                                formatter: function(w) {
                                    return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                }
                            }
                        }
                    }
                }
            },
            dataLabels: { enabled: false },
            legend: {
                position: 'bottom',
                fontSize: '12px',
                fontFamily: 'Inter',
                labels: { colors: '#64748b' },
                markers: { width: 10, height: 10, radius: 3 },
            },
            tooltip: { theme: 'dark' },
            stroke: { width: 2, colors: ['#fff'] },
        };
        new ApexCharts(document.querySelector("#ruangLingkupChart"), rlOptions).render();
    });
</script>
@endpush
