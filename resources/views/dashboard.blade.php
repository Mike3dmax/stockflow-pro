@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
{{-- KPI Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
    @php
        $cards = [
            ['label' => 'Total Products', 'value' => $totalProducts, 'icon' => 'package', 'color' => 'bg-blue-500'],
            ['label' => 'Low Stock Items', 'value' => $lowStockItems, 'icon' => 'alert', 'color' => 'bg-red-500'],
            ['label' => 'Pending Inbounds', 'value' => $pendingInbounds, 'icon' => 'inbound', 'color' => 'bg-emerald-500'],
            ['label' => 'Pending Outbounds', 'value' => $pendingOutbounds, 'icon' => 'outbound', 'color' => 'bg-orange-500'],
            ['label' => 'Inventory Value', 'value' => '$' . number_format($totalValue, 0), 'icon' => 'dollar', 'color' => 'bg-violet-500'],
        ];
    @endphp
    @foreach($cards as $card)
    <div class="bg-white rounded-xl border border-slate-200 p-4 flex items-center gap-3 shadow-sm">
        <div class="w-10 h-10 {{ $card['color'] }} rounded-lg flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                @if($card['icon'] === 'package')
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                @elseif($card['icon'] === 'alert')
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                @elseif($card['icon'] === 'inbound')
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75l3 3m0 0l3-3m-3 3v-7.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                @elseif($card['icon'] === 'outbound')
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11.25l-3-3m0 0l-3 3m3-3v7.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                @elseif($card['icon'] === 'dollar')
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                @endif
            </svg>
        </div>
        <div>
            <div class="text-2xl font-bold text-slate-900">{{ $card['value'] }}</div>
            <div class="text-xs text-slate-500">{{ $card['label'] }}</div>
        </div>
    </div>
    @endforeach
</div>

{{-- Charts Row — 2 columns desktop, 1 column mobile --}}
<div class="grid md:grid-cols-2 gap-4 mb-4">
    {{-- Stock Movement Chart --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
        <h3 class="text-sm font-semibold text-slate-700 mb-3">Stock Movement (30 Days)</h3>
        <div class="h-72 relative">
            <canvas id="movementChart"></canvas>
        </div>
    </div>

    {{-- Top Products --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
        <h3 class="text-sm font-semibold text-slate-700 mb-3">Top 5 Products by Movement</h3>
        <div class="h-72 relative">
            <canvas id="topProductsChart"></canvas>
        </div>
    </div>
</div>

{{-- Bottom Row — 3 columns desktop, 1 column mobile --}}
<div class="grid md:grid-cols-3 gap-4 mb-4">
    {{-- Category Distribution --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
        <h3 class="text-sm font-semibold text-slate-700 mb-3">Stock by Category</h3>
        <div class="h-72 relative">
            <canvas id="categoryChart"></canvas>
        </div>
    </div>

    {{-- Low Stock Alerts --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
        <h3 class="text-sm font-semibold text-slate-700 mb-3">Low Stock Alerts</h3>
        <div class="space-y-1.5 overflow-y-auto" style="max-height: 260px">
            @forelse($lowStockAlerts as $item)
                <div class="flex items-center justify-between px-3 py-2 bg-red-50 rounded-lg text-sm">
                    <span class="font-medium text-slate-700">{{ $item->name }}</span>
                    <span class="text-red-600 font-semibold whitespace-nowrap">{{ $item->current_stock }} / {{ $item->reorder_level }}</span>
                </div>
            @empty
                <p class="text-sm text-slate-500">No low stock items.</p>
            @endforelse
        </div>
    </div>

    {{-- Recent Transactions --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
        <h3 class="text-sm font-semibold text-slate-700 mb-3">Recent Transactions</h3>
        <div class="space-y-1.5 overflow-y-auto" style="max-height: 260px">
            @forelse($recentTransactions as $t)
                <div class="flex items-center justify-between px-3 py-2 bg-slate-50 rounded-lg text-sm">
                    <div class="min-w-0">
                        <span class="font-medium text-slate-700">{{ $t->reference_no }}</span>
                        <span class="text-xs text-slate-400 ml-2">{{ $t->user_name }}</span>
                    </div>
                    <span class="px-2 py-0.5 text-xs font-medium rounded-full whitespace-nowrap ml-2
                        @if($t->status === 'completed') bg-emerald-100 text-emerald-700
                        @elseif($t->status === 'draft') bg-slate-100 text-slate-600
                        @elseif($t->status === 'cancelled') bg-red-100 text-red-700
                        @else bg-yellow-100 text-yellow-700 @endif">
                        {{ ucfirst($t->status) }}
                    </span>
                </div>
            @empty
                <p class="text-sm text-slate-500">No recent transactions.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const chartDefaults = {
        responsive: true,
        maintainAspectRatio: false,
    };

    // Stock Movement Chart
    const ctx1 = document.getElementById('movementChart')?.getContext('2d');
    if (ctx1) {
        new Chart(ctx1, {
            type: 'line',
            data: {
                labels: @json($stockMovements->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('M d'))),
                datasets: [
                    { label: 'Inbound', data: @json($stockMovements->pluck('inbound')), borderColor: '#10B981', backgroundColor: 'rgba(16,185,129,0.1)', tension: 0.3, fill: true, pointRadius: 3, pointHoverRadius: 5 },
                    { label: 'Outbound', data: @json($stockMovements->pluck('outbound')), borderColor: '#F97316', backgroundColor: 'rgba(249,115,22,0.1)', tension: 0.3, fill: true, pointRadius: 3, pointHoverRadius: 5 },
                ]
            },
            options: {
                ...chartDefaults,
                plugins: {
                    legend: { position: 'top', labels: { boxWidth: 12, padding: 12, font: { size: 11 } } }
                },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { font: { size: 10 } } },
                    x: { grid: { display: false }, ticks: { font: { size: 9 }, maxRotation: 45 } }
                }
            }
        });
    }

    // Top Products Chart
    const ctx2 = document.getElementById('topProductsChart')?.getContext('2d');
    if (ctx2) {
        new Chart(ctx2, {
            type: 'bar',
            data: {
                labels: @json($topProducts->pluck('product_name')),
                datasets: [{ label: 'Units Moved', data: @json($topProducts->pluck('total_qty')), backgroundColor: '#3B82F6', borderRadius: 4, maxBarThickness: 40 }]
            },
            options: {
                ...chartDefaults,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { font: { size: 10 } } },
                    x: { grid: { display: false }, ticks: { font: { size: 10 } } }
                }
            }
        });
    }

    // Category Distribution Chart
    const ctx3 = document.getElementById('categoryChart')?.getContext('2d');
    if (ctx3) {
        new Chart(ctx3, {
            type: 'doughnut',
            data: {
                labels: @json($categoryDistribution->pluck('category_name')),
                datasets: [{ data: @json($categoryDistribution->pluck('total_stock')), backgroundColor: ['#3B82F6', '#F97316', '#10B981', '#8B5CF6', '#EC4899', '#F59E0B'], borderWidth: 2, borderColor: '#fff' }]
            },
            options: {
                ...chartDefaults,
                cutout: '60%',
                plugins: {
                    legend: { position: 'right', labels: { boxWidth: 12, padding: 8, font: { size: 10 } } }
                }
            }
        });
    }
});
</script>
@endpush
