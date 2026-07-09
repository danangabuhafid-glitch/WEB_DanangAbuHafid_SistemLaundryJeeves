@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="row">
    <!-- Welcome Card -->
    <div class="col-12 mb-4">
        <div class="card bg-primary-subtle text-primary border-0 shadow-sm">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="ms-3">
                    <h4 class="fw-semibold mb-1 text-primary">Selamat datang kembali, {{ auth()->user()->name }}!</h4>
                    <p class="mb-1 fs-4">Anda masuk sebagai <strong>{{ auth()->user()->level->level_name }}</strong>.</p>
                    <p class="mb-0 fs-3 fw-medium text-muted" id="dashboard-clock"></p>
                    @if(auth()->user()->level->level_name == 'Operator')
                    <p class="mb-0 mt-2 fs-3 text-primary bg-white px-3 py-2 rounded-3 shadow-sm d-inline-block">
                        <i class="ti ti-heart-handshake me-1"></i> Selamat bekerja, jangan lupa sholat, dan telitilah saat bekerja! ✨
                    </p>
                    @endif
                   
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Access Panel -->
    <div class="col-12 mb-4">
        <div class="card border-0 shadow-sm mb-0">
            <div class="card-body p-3 d-flex gap-3 align-items-center flex-wrap">
                <h6 class="fw-semibold mb-0 me-2"><i class="ti ti-bolt text-warning fs-5 me-1"></i>Akses Cepat:</h6>
                @if(auth()->user()->level->level_name == 'Administrator' || auth()->user()->level->level_name == 'Operator')
                <a href="{{ route('transactions.create') }}" class="btn btn-primary d-flex align-items-center gap-2 px-3 py-2">
                    <i class="ti ti-plus fs-4"></i> Transaksi Baru
                </a>
                <a href="{{ route('pickups.index') }}" class="btn btn-warning text-dark fw-semibold d-flex align-items-center gap-2 px-3 py-2">
                    <i class="ti ti-package fs-4"></i> Pengambilan
                </a>
                @endif
                <a href="{{ route('transactions.index') }}" class="btn btn-outline-primary d-flex align-items-center gap-2 px-3 py-2">
                    <i class="ti ti-list fs-4"></i> Daftar Transaksi
                </a>
            </div>
        </div>
    </div>

    <!-- Metrics -->
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="fw-semibold text-muted mb-1">Total Omzet</h6>
                        <h4 class="fw-semibold mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h4>
                    </div>
                    <div class="bg-primary-subtle text-primary p-2 rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="ti ti-currency-dollar fs-6"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="fw-semibold text-muted mb-1">Transaksi</h6>
                        <h4 class="fw-semibold mb-0">{{ $totalTransactions }}</h4>
                    </div>
                    <div class="bg-success-subtle text-success p-2 rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="ti ti-shopping-cart fs-6"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="fw-semibold text-muted mb-1">Pengambilan Tertunda</h6>
                        <h4 class="fw-semibold mb-0">{{ $pendingPickups }}</h4>
                    </div>
                    <div class="bg-warning-subtle text-warning p-2 rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="ti ti-truck fs-6"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="fw-semibold text-muted mb-1">Pelanggan</h6>
                        <h4 class="fw-semibold mb-0">{{ $totalCustomers }}</h4>
                    </div>
                    <div class="bg-info-subtle text-info p-2 rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="ti ti-users fs-6"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Chart -->
    <div class="col-lg-8 d-flex align-items-stretch">
        <div class="card w-100 border-0 shadow-sm">
            <div class="card-body">
                <div class="d-sm-flex d-block align-items-center justify-content-between mb-9">
                    <div class="mb-3 mb-sm-0">
                        <h5 class="card-title fw-semibold">Ringkasan Pendapatan</h5>
                        <p class="card-subtitle mb-0">7 Hari Terakhir</p>
                    </div>
                </div>
                <div id="revenue-chart"></div>
            </div>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="col-lg-4 d-flex align-items-stretch">
        <div class="card w-100 border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="mb-4">
                    <h5 class="card-title fw-semibold">Transaksi Terbaru</h5>
                </div>
                <ul class="timeline-widget mb-0 position-relative mb-n5">
                    @forelse($recentTransactions as $tx)
                    <li class="timeline-item d-flex position-relative overflow-hidden">
                        <div class="timeline-time text-dark flex-shrink-0 text-end" style="width: 70px;">
                            <span class="d-block">{{ \Carbon\Carbon::parse($tx->created_at)->format('H:i') }}</span>
                            <small class="text-muted" style="font-size: 11px;">{{ \Carbon\Carbon::parse($tx->created_at)->format('d M') }}</small>
                        </div>
                        <div class="timeline-badge-wrap d-flex flex-column align-items-center">
                            <span class="timeline-badge border-2 border border-{{ $tx->order_status == 1 ? 'success' : 'primary' }} flex-shrink-0 my-8"></span>
                            <span class="timeline-badge-border d-block flex-shrink-0"></span>
                        </div>
                        <div class="timeline-desc fs-3 text-dark mt-n1 mb-3">
                            <a href="javascript:void(0)" class="fw-semibold text-{{ $tx->order_status == 1 ? 'success' : 'primary' }} d-block open-transaction-modal" data-id="{{ $tx->id }}">{{ $tx->order_code }}</a>
                            <div class="mb-1">{{ $tx->customer->customer_name ?? '-' }} (Rp {{ number_format($tx->total, 0, ',', '.') }})</div>
                            @if($tx->order_status == 1)
                                <span class="badge bg-success-subtle text-success rounded-3 fw-semibold">Sudah Diambil</span>
                            @else
                                <span class="badge bg-warning-subtle text-warning rounded-3 fw-semibold">Baru</span>
                            @endif
                        </div>
                    </li>
                    @empty
                    <li class="text-center text-muted">Tidak ada transaksi terbaru.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Global Modal for Transaction Detail -->
<div class="modal fade" id="transactionModal" tabindex="-1" aria-labelledby="transactionModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" id="transactionModalContent">
      <!-- Loaded via AJAX -->
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('modernize_v5/modernize-bootstrap/dist/assets/libs/apexcharts/dist/apexcharts.min.js') }}"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var chartData = @json($chartData);
        
        var options = {
            series: [{
                name: 'Pendapatan',
                data: chartData.series
            }],
            chart: {
                type: 'area',
                height: 350,
                toolbar: { show: false },
                fontFamily: "'Plus Jakarta Sans', sans-serif",
                foreColor: '#adb0bb',
                zoom: { enabled: false }
            },
            colors: ['#5d87ff'],
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.5,
                    opacityTo: 0.0,
                    stops: [0, 90, 100]
                }
            },
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 2 },
            xaxis: {
                categories: chartData.labels,
                axisBorder: { show: false },
                axisTicks: { show: false },
            },
            yaxis: {
                labels: {
                    formatter: function (value) {
                        return "Rp " + value.toLocaleString('id-ID');
                    }
                }
            },
            tooltip: {
                theme: 'dark',
                y: {
                    formatter: function (val) {
                        return "Rp " + val.toLocaleString('id-ID');
                    }
                }
            },
        };

        var chart = new ApexCharts(document.querySelector("#revenue-chart"), options);
        chart.render();

        // Realtime Clock
        function updateClock() {
            const now = new Date();
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            
            const dayName = days[now.getDay()];
            const day = String(now.getDate()).padStart(2, '0');
            const month = months[now.getMonth()];
            const year = now.getFullYear();
            
            const h = String(now.getHours()).padStart(2, '0');
            const m = String(now.getMinutes()).padStart(2, '0');
            const s = String(now.getSeconds()).padStart(2, '0');
            
            const timeString = `${dayName}, ${day} ${month} ${year} - ${h}:${m}:${s}`;
            const clockEl = document.getElementById('dashboard-clock');
            if (clockEl) {
                clockEl.textContent = timeString;
            }
        }
        setInterval(updateClock, 1000);
        updateClock();

        // Transaction Modal Logic
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('open-transaction-modal')) {
                e.preventDefault();
                const txId = e.target.getAttribute('data-id');
                const modalEl = document.getElementById('transactionModal');
                const modalContent = document.getElementById('transactionModalContent');
                
                modalContent.innerHTML = '<div class="modal-body text-center py-5"><div class="spinner-border text-primary" role="status"></div><div class="mt-2 text-muted">Memuat data...</div></div>';
                
                const modal = new bootstrap.Modal(modalEl);
                modal.show();
                
                fetch(`/transactions/${txId}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(res => res.text())
                .then(html => {
                    modalContent.innerHTML = html;
                    
                    // Animasi progress bar (jika ada)
                    setTimeout(() => {
                        const bars = modalContent.querySelectorAll('.tracking-progress-bar');
                        bars.forEach(bar => {
                            bar.style.width = bar.getAttribute('data-target-width');
                        });
                    }, 150);
                })
                .catch(err => {
                    modalContent.innerHTML = '<div class="modal-body text-center text-danger py-5">Gagal memuat data transaksi.</div>';
                });
            }
        });
    });
</script>
@endpush
