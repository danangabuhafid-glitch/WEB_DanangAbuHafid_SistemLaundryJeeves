@extends('layouts.app')
@section('title', 'Laporan')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title fw-semibold mb-4">Laporan Transaksi</h5>
                <form action="{{ route('reports.index') }}" method="GET" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label for="start_date" class="form-label">Tanggal Mulai</label>
                        <input type="text" class="form-control datepicker" id="start_date" name="start_date" value="{{ request('start_date') }}" placeholder="Pilih tanggal">
                    </div>
                    <div class="col-md-3">
                        <label for="end_date" class="form-label">Tanggal Akhir</label>
                        <input type="text" class="form-control datepicker" id="end_date" name="end_date" value="{{ request('end_date') }}" placeholder="Pilih tanggal">
                    </div>
                    <div class="col-md-3">
                        <label for="payment_status" class="form-label">Status Pembayaran</label>
                        <select class="form-select" id="payment_status" name="payment_status">
                            <option value="">Semua Status</option>
                            <option value="lunas" {{ request('payment_status') == 'lunas' ? 'selected' : '' }}>Lunas (Sudah Bayar)</option>
                            <option value="belum" {{ request('payment_status') == 'belum' ? 'selected' : '' }}>Belum Bayar (Piutang)</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary ms-2">Reset</a>
                        <a href="{{ route('reports.print', request()->all()) }}" target="_blank" class="btn btn-success ms-2"><i class="ti ti-printer"></i> Cetak</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 zoom-in bg-primary-subtle shadow-none">
                    <div class="card-body text-center">
                        <i class="ti ti-cash fs-8 text-primary mb-2 d-block"></i>
                        <h4 class="fw-semibold text-primary mb-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h4>
                        <p class="fs-3 mb-0">Total Omzet</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 zoom-in bg-danger-subtle shadow-none">
                    <div class="card-body text-center">
                        <i class="ti ti-report-money fs-8 text-danger mb-2 d-block"></i>
                        <h4 class="fw-semibold text-danger mb-1">Rp {{ number_format($totalUnpaid, 0, ',', '.') }}</h4>
                        <p class="fs-3 mb-0">Total Piutang</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 zoom-in bg-success-subtle shadow-none">
                    <div class="card-body text-center">
                        <i class="ti ti-receipt fs-8 text-success mb-2 d-block"></i>
                        <h4 class="fw-semibold text-success mb-1">{{ number_format($totalTransactions, 0, ',', '.') }}</h4>
                        <p class="fs-3 mb-0">Total Transaksi</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 zoom-in bg-warning-subtle shadow-none">
                    <div class="card-body text-center">
                        <i class="ti ti-scale fs-8 text-warning mb-2 d-block"></i>
                        <h4 class="fw-semibold text-warning mb-1">{{ number_format($totalWeight, 0, ',', '.') }} Kg</h4>
                        <p class="fs-3 mb-0">Total Berat Cucian</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart -->
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title fw-semibold mb-4">Tren Pendapatan Harian</h5>
                <div style="height: 300px;">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Transactions Table -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table text-nowrap mb-0 align-middle">
                        <thead class="text-dark fs-4">
                            <tr>
                                <th class="border-bottom-0">No</th>
                                <th class="border-bottom-0">Kode Order</th>
                                <th class="border-bottom-0">Tanggal</th>
                                <th class="border-bottom-0">Pelanggan</th>
                                <th class="border-bottom-0">Status Pembayaran</th>
                                <th class="border-bottom-0 text-end">Total Tagihan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $index => $order)
                            <tr>
                                <td class="border-bottom-0">{{ $index + 1 }}</td>
                                <td class="border-bottom-0 fw-semibold text-primary">{{ $order->order_code }}</td>
                                <td class="border-bottom-0">{{ \Carbon\Carbon::parse($order->order_date)->format('d-M-Y') }}</td>
                                <td class="border-bottom-0">{{ $order->customer->customer_name ?? '-' }}</td>
                                <td class="border-bottom-0">
                                    @if($order->order_pay >= $order->total)
                                        <span class="badge bg-success rounded-3 fw-semibold">Lunas</span>
                                    @else
                                        <span class="badge bg-danger rounded-3 fw-semibold">Belum Lunas</span>
                                    @endif
                                </td>
                                <td class="border-bottom-0 text-end fw-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada transaksi ditemukan pada periode ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    @media print {
        .left-sidebar, .topbar, .d-print-none, form {
            display: none !important;
        }
        .page-wrapper {
            margin-left: 0 !important;
        }
        body {
            background-color: white !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
        }
    }
</style>
</style>
@endsection

@push('scripts')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        flatpickr(".datepicker", {
            dateFormat: "Y-m-d",
            allowInput: true
        });

        // Initialize Chart
        const ctx = document.getElementById('revenueChart');
        if (ctx) {
            const chartData = @json($chartData);
            new Chart(ctx.getContext('2d'), {
                type: 'line',
                data: {
                    labels: chartData.labels,
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: chartData.values,
                        borderColor: '#5d87ff',
                        backgroundColor: 'rgba(93, 135, 255, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + value.toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                                }
                            }
                        },
                        legend: {
                            display: false
                        }
                    }
                }
            });
        }
    });
</script>
@endpush
