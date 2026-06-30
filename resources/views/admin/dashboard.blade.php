{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.master')

@section('title', 'Admin Dashboard')

@push('styles')
<style>
    /* Topbar */
    .dashboard-topbar { background:#fff; border-radius:.9rem; padding:1.25rem; box-shadow:0 12px 24px rgba(0,0,0,.06); margin-bottom:1.75rem; }
    .dashboard-topbar .small { color:#6c757d; }

    /* Filter Bar */
    .filter-bar { background:#fff; border-radius:.8rem; padding:1.15rem 1.5rem;
        box-shadow:0 8px 18px rgba(0,0,0,.05); margin-bottom:1.75rem; }
    .filter-bar .form-label { font-size:.75rem; font-weight:700; text-transform:uppercase;
        letter-spacing:.04em; color:#6c757d; margin-bottom:.35rem; }
    .period-btn { border:1.5px solid #dee2e6; background:#fff; color:#495057;
        padding:.4rem 1rem; border-radius:.45rem; font-size:.85rem; cursor:pointer; transition:.15s ease; min-width:88px; }
    .period-btn:hover { border-color:#1a3c5e; color:#1a3c5e; }
    .period-btn.active { background:#1a3c5e; border-color:#1a3c5e; color:#fff; font-weight:600; }
    .filter-divider { width:1px; background:#dee2e6; margin:0 .75rem; align-self:stretch; }
    .filter-bar select, .filter-bar input { min-width:170px; }

    /* Cards */
    .card-stat { background:#fff; border-radius:.8rem; padding:1.35rem 1.4rem;
        box-shadow:0 10px 18px rgba(0,0,0,.05); border:none; min-height:125px; }
    .card-stat .icon { width:50px; height:50px; border-radius:.8rem;
        display:flex; align-items:center; justify-content:center; font-size:1.35rem; }
    .card-stat .value { font-size:1.4rem; font-weight:700; color:#1a3c5e; }
    .card-stat .label { font-size:.82rem; color:#6c757d; margin-top:.25rem; }

    /* Section cards */
    .section-card { background:#fff; border-radius:.9rem; padding:1.6rem;
        box-shadow:0 10px 22px rgba(0,0,0,.05); margin-bottom:1.75rem; transition:.2s ease; }
    .section-card:hover { transform:translateY(-2px); box-shadow:0 16px 32px rgba(0,0,0,.07); }
    .section-title { font-size:1rem; font-weight:700; color:#1a3c5e;
        padding-bottom:.85rem; margin-bottom:1rem; border-bottom:2px solid #e9ecef;
        display:flex; align-items:center; gap:.65rem; }
    .section-title i { font-size:1.15rem; }

    /* Table */
    .table-responsive { overflow-x:auto; }
    .table { font-size:.875rem; }
    .table thead th { background:#1a3c5e; color:#fff; font-weight:600; font-size:.8rem;
        text-transform:uppercase; letter-spacing:.04em; border:none; padding:.75rem 1rem; }
    .table tbody tr:hover { background:#f8f9ff; }
    .table td { padding:.7rem 1rem; vertical-align:middle; border-color:#f0f2f5; }

    /* Rank badges */
    .badge-rank { width:28px; height:28px; border-radius:50%; display:inline-flex;
        align-items:center; justify-content:center; font-size:.75rem; font-weight:700; }

    /* Misc */
    .stars { color:#f4a820; font-size:.9rem; }
    .bar-wrap { height:6px; border-radius:3px; background:#e9ecef; }
    .bar-fill { height:100%; border-radius:3px; background:linear-gradient(90deg,#1a3c5e,#2e86c1); }
    .rev-bar { height:8px; border-radius:4px; background:#e9ecef; min-width:80px; }
    .rev-fill { height:100%; border-radius:4px; }
    #customRange { display:none; }

    @media (max-width: 992px) {
        .filter-bar .d-flex.align-items-end { flex-direction: column; align-items: stretch; }
        .filter-bar .d-flex.gap-1, .filter-bar .d-flex.gap-2 { width:100%; }
        .filter-divider { display:none; }
        .filter-bar select, .filter-bar input { min-width: 100%; }
    }
</style>
@endpush

@section('content')
<div>
    {{-- Topbar --}}
    <div class="dashboard-topbar">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div>
                <h5 class="mb-1 fw-bold">Dashboard Laporan</h5>
                <small class="text-muted">{{ now()->translatedFormat('l, d F Y') }}</small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <small class="text-muted">
                    {{ $startDate->format('d M Y') }} – {{ $endDate->format('d M Y') }}
                </small>
                <span class="badge bg-success">● Live</span>
            </div>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.dashboard') }}" id="filterForm" class="mb-4">
        <div class="filter-bar">
            <div class="d-flex flex-wrap align-items-end gap-3">

                {{-- Period buttons --}}
                <div>
                    <div class="form-label">Periode</div>
                    <div class="d-flex gap-1" id="periodBtns">
                        @foreach (['7' => '7 Hari', '30' => '30 Hari', '90' => '90 Hari', 'custom' => 'Custom'] as $val => $label)
                            <button type="button"
                                class="period-btn {{ $period === $val ? 'active' : '' }}"
                                data-period="{{ $val }}">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                    <input type="hidden" name="period" id="periodInput" value="{{ $period }}">
                </div>

                {{-- Custom range --}}
                <div id="customRange" class="d-flex gap-2 align-items-end">
                    <div>
                        <div class="form-label">Dari</div>
                        <input type="date" name="start_date" class="form-control form-control-sm"
                            value="{{ request('start_date', $startDate->format('Y-m-d')) }}">
                    </div>
                    <div>
                        <div class="form-label">Sampai</div>
                        <input type="date" name="end_date" class="form-control form-control-sm"
                            value="{{ request('end_date', $endDate->format('Y-m-d')) }}">
                    </div>
                </div>

                <div class="filter-divider"></div>

                {{-- Filter Kategori --}}
                <div>
                    <div class="form-label">Kategori</div>
                    <select name="category_id" class="form-select form-select-sm" style="min-width:160px">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $categoryFilter == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Status --}}
                <div>
                    <div class="form-label">Status Order</div>
                    <select name="status" class="form-select form-select-sm" style="min-width:150px">
                        <option value="all" {{ !$statusFilter || $statusFilter === 'all' ? 'selected' : '' }}>
                            Semua (non-cancelled)
                        </option>
                        @foreach ($statuses as $s)
                            <option value="{{ $s }}" {{ $statusFilter === $s ? 'selected' : '' }}>
                                {{ ucfirst($s) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-divider"></div>

                {{-- Tombol --}}
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm px-3">
                        <i class="bi bi-funnel-fill me-1"></i> Terapkan
                    </button>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm px-3">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>

            </div>
        </div>
    </form>

    <div class="row g-4 mb-4">
        <div class="col-xl-5">
            <div class="section-card">
                <div class="section-title">
                    <i class="bi bi-emoji-smile-fill text-success"></i> Analisis Sentimen Rating
                </div>
                <div style="position: relative; height: 280px; width: 100%;">
                    <canvas id="sentimentChart"></canvas>
                </div>
                <div class="d-flex justify-content-around mt-3">
                    <small>🟢 Positif: {{ $sentimentSummary['Positif'] }}</small>
                    <small>🟡 Netral: {{ $sentimentSummary['Netral'] }}</small>
                    <small>🔴 Negatif: {{ $sentimentSummary['Negatif'] }}</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">
        @php
        $cards = [
            ['label'=>'Total Revenue','value'=>'Rp '.number_format((float)$summary['total_revenue'],0,',','.'),'icon'=>'bi-currency-dollar','bg'=>'#e8f4fd','color'=>'#1a6fad'],
            ['label'=>'Total Order','value'=>number_format($summary['total_orders'],0,',','.'),'icon'=>'bi-cart-check','bg'=>'#eafaf1','color'=>'#1a7a4a'],
            ['label'=>'Produk Aktif','value'=>number_format($summary['total_products'],0,',','.'),'icon'=>'bi-box-seam','bg'=>'#fef9e7','color'=>'#b7950b'],
            ['label'=>'User Bertransaksi','value'=>number_format($summary['total_users'],0,',','.'),'icon'=>'bi-people-fill','bg'=>'#fdf2f8','color'=>'#8e44ad'],
        ];
        @endphp
        @foreach ($cards as $card)
        <div class="col-sm-6 col-xl-3">
            <div class="card-stat d-flex align-items-center gap-3">
                <div class="icon" style="background:{{ $card['bg'] }};color:{{ $card['color'] }}">
                    <i class="bi {{ $card['icon'] }}"></i>
                </div>
                <div>
                    <div class="value" style="font-size:1.2rem;word-break:break-word;">{{ $card['value'] }}</div>
                    <div class="label">{{ $card['label'] }}</div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    {{-- ── KUPON STATS ─────────────────────────────────────────────────── --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-4">
            <div class="card-stat d-flex align-items-center gap-3">
                <div class="icon" style="background:#eafaf1;color:#1a7a4a">
                    <i class="bi bi-ticket-perforated-fill"></i>
                </div>
                <div>
                    <div class="value">{{ $couponStats['active'] }}</div>
                    <div class="label">Kupon Aktif</div>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card-stat d-flex align-items-center gap-3">
                <div class="icon" style="background:#fdecea;color:#c0392b">
                    <i class="bi bi-ticket-detailed"></i>
                </div>
                <div>
                    <div class="value">{{ $couponStats['expired'] }}</div>
                    <div class="label">Kupon Kadaluarsa</div>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card-stat d-flex align-items-center gap-3">
                <div class="icon" style="background:#e8f4fd;color:#1a6fad">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
                <div>
                    <div class="value">{{ number_format($couponStats['total_used']) }}</div>
                    <div class="label">Total Penggunaan Kupon</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Row 1: Top Produk + Revenue Kategori --}}
    <div class="row g-4">

        {{-- Top 10 Produk --}}
        <div class="col-xl-7">
            <div class="section-card">
                <div class="section-title">
                    <i class="bi bi-trophy-fill text-warning"></i> Top 10 Produk Terlaris
                </div>
                @if($topProducts->isEmpty())
                    <p class="text-muted text-center py-4">Tidak ada data untuk filter ini.</p>
                @else
                <table class="table table-borderless mb-0">
                    <thead>
                        <tr><th>#</th><th>Produk</th><th class="text-end">Qty</th><th class="text-end">Revenue</th><th>Bar</th></tr>
                    </thead>
                    <tbody>
                        @php $maxQty = $topProducts->max('total_qty') ?: 1; @endphp
                        @foreach ($topProducts as $i => $p)
                        <tr>
                            <td>
                                @php $rc = match($i){0=>'rank-1',1=>'rank-2',2=>'rank-3',default=>'rank-n'}; @endphp
                                <span class="badge-rank {{ $rc }}">{{ $i+1 }}</span>
                            </td>
                            <td>
                                <div class="fw-semibold" style="color:#1a3c5e">{{ $p->name }}</div>
                                <small class="text-muted">{{ $p->category_name }} · {{ $p->total_orders }} order</small>
                            </td>
                            <td class="text-end fw-semibold">{{ number_format($p->total_qty) }}</td>
                            <td class="text-end text-success fw-semibold">Rp {{ number_format($p->total_revenue,0,',','.') }}</td>
                            <td style="width:90px">
                                <div class="bar-wrap">
                                    <div class="bar-fill" style="width:{{ round(($p->total_qty/$maxQty)*100) }}%"></div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            </div>
        </div>

        {{-- Revenue per Kategori --}}
        <div class="col-xl-5">
            <div class="section-card">
                <div class="section-title">
                    <i class="bi bi-pie-chart-fill text-primary"></i> Revenue per Kategori
                </div>
                @if($revenueByCategory->isEmpty())
                    <p class="text-muted text-center py-4">Tidak ada data untuk filter ini.</p>
                @else
                <div style="position: relative; height: 250px; width: 100%; margin-bottom: 1rem;">
                    <canvas id="revenueChart"></canvas>
                </div>
                @php
                    $maxRev  = $revenueByCategory->max('total_revenue') ?: 1;
                    $totalRev = $revenueByCategory->sum('total_revenue');
                    $palette = ['#1a3c5e','#2e86c1','#117a65','#b7950b','#8e44ad','#c0392b','#d35400'];
                @endphp
                <div class="d-flex flex-column gap-3">
                    @foreach ($revenueByCategory as $i => $cat)
                    <div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-semibold" style="font-size:.875rem">{{ $cat->category_name }}</span>
                            <span class="fw-semibold" style="color:{{ $palette[$i % 7] }}">
                                Rp {{ number_format($cat->total_revenue,0,',','.') }}
                            </span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <div class="rev-bar flex-grow-1">
                                <div class="rev-fill" style="width:{{ round(($cat->total_revenue/$maxRev)*100) }}%;background:{{ $palette[$i % 7] }}"></div>
                            </div>
                            <small class="text-muted" style="width:36px;text-align:right">
                                {{ round(($cat->total_revenue/$totalRev)*100) }}%
                            </small>
                        </div>
                        <small class="text-muted">{{ number_format($cat->total_qty) }} item · {{ $cat->total_orders }} order</small>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>

    </div>

    {{-- Row 2: Rating + User Aktif --}}
    <div class="row g-4 mt-0">

        {{-- Rating Produk --}}
        <div class="col-xl-5">
            <div class="section-card">
                <div class="section-title">
                    <i class="bi bi-star-fill text-warning"></i> Rating Produk Teratas
                </div>
                @if($productRatings->isEmpty())
                    <p class="text-muted text-center py-4">Tidak ada data untuk filter ini.</p>
                @else
                <table class="table table-borderless mb-0">
                    <thead>
                        <tr><th>Produk</th><th>Kategori</th><th class="text-center">Rating</th><th class="text-end">Reviews</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($productRatings as $p)
                        <tr>
                            <td class="fw-semibold" style="color:#1a3c5e">{{ $p->name }}</td>
                            <td><span class="badge bg-light text-dark">{{ $p->category_name }}</span></td>
                            <td class="text-center">
                                <div class="stars">
                                    @for ($s=1;$s<=5;$s++)
                                        <i class="bi bi-star{{ $s<=round($p->avg_rating)?'-fill':'' }}"></i>
                                    @endfor
                                </div>
                                <small class="fw-semibold">{{ number_format($p->avg_rating,1) }}</small>
                            </td>
                            <td class="text-end text-muted">{{ number_format($p->total_reviews) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            </div>
        </div>

        {{-- Top 10 User Aktif --}}
        <div class="col-xl-7">
            <div class="section-card">
                <div class="section-title">
                    <i class="bi bi-person-fill-check text-success"></i> Top 10 User Paling Aktif
                </div>
                @if($activeUsers->isEmpty())
                    <p class="text-muted text-center py-4">Tidak ada data untuk filter ini.</p>
                @else
                <table class="table table-borderless mb-0">
                    <thead>
                        <tr><th>#</th><th>User</th><th class="text-center">Order</th><th class="text-end">Total Belanja</th><th class="text-end">Avg/Order</th><th>Terakhir</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($activeUsers as $i => $u)
                        <tr>
                            <td>
                                @php $rc = match($i){0=>'rank-1',1=>'rank-2',2=>'rank-3',default=>'rank-n'}; @endphp
                                <span class="badge-rank {{ $rc }}">{{ $i+1 }}</span>
                            </td>
                            <td>
                                <div class="fw-semibold" style="color:#1a3c5e">{{ $u->name }}</div>
                                <small class="text-muted">{{ $u->email }}</small>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-primary rounded-pill">{{ $u->total_orders }}</span>
                            </td>
                            <td class="text-end fw-semibold text-success">
                                Rp {{ number_format($u->total_spent,0,',','.') }}
                            </td>
                            <td class="text-end text-muted">
                                Rp {{ number_format($u->avg_order_value,0,',','.') }}
                            </td>
                            <td>
                                <small class="text-muted">
                                    {{ \Carbon\Carbon::parse($u->last_order_at)->diffForHumans() }}
                                </small>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            </div>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.period-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.period-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const period = this.dataset.period;
            document.getElementById('periodInput').value = period;
            document.getElementById('customRange').style.display =
                period === 'custom' ? 'flex' : 'none';
            if (period !== 'custom') document.getElementById('filterForm').submit();
        });
    });

    if (document.getElementById('periodInput').value === 'custom') {
        document.getElementById('customRange').style.display = 'flex';
    }

    // Tunggu hingga DOM siap sebelum menjalankan Chart.js
    document.addEventListener('DOMContentLoaded', function() {
        // ── Donut Chart: Analisis Sentimen Rating ───────────────────────────
        const sentimentCtx = document.getElementById('sentimentChart');
        if (sentimentCtx) {
            new Chart(sentimentCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Positif', 'Netral', 'Negatif'],
                    datasets: [{
                        data: [
                            {{ $sentimentSummary['Positif'] }},
                            {{ $sentimentSummary['Netral'] }},
                            {{ $sentimentSummary['Negatif'] }}
                        ],
                        backgroundColor: ['#2ecc71', '#f1c40f', '#e74c3c'],
                        borderWidth: 0,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom' } }
                }
            });
        }

        // ── Bar Chart: Revenue per Kategori ──────────────────────────────────
        @if($revenueByCategory->isNotEmpty())
        const revenueCtx = document.getElementById('revenueChart');
        if (revenueCtx) {
            new Chart(revenueCtx, {
                type: 'bar',
                data: {
                    labels: [@foreach($revenueByCategory as $cat) '{{ $cat->category_name }}', @endforeach],
                    datasets: [{
                        label: 'Revenue',
                        data: [@foreach($revenueByCategory as $cat) {{ $cat->total_revenue }}, @endforeach],
                        backgroundColor: '#1a3c5e',
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true } }
                }
            });
        }
        @endif
    });
</script>
@endpush