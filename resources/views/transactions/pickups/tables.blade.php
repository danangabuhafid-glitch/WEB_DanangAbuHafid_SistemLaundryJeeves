<div class="row g-4">
    <div class="col-12 col-lg-4 border-end border-lg-end-0 border-lg-end border-end-sm">
        <h5 class="fw-semibold text-primary mb-3"><i class="ti ti-washer me-1"></i> Sedang Dikerjakan</h5>
        @include('transactions.pickups.table_processing', ['orders' => $processingOrders])
    </div>
    <div class="col-12 col-lg-4 border-end border-lg-end-0 border-lg-end border-end-sm">
        <h5 class="fw-semibold text-warning mb-3"><i class="ti ti-clock-hour-4 me-1"></i> Siap Diambil</h5>
        @include('transactions.pickups.table_ready', ['orders' => $readyOrders])
    </div>
    <div class="col-12 col-lg-4">
        <h5 class="fw-semibold text-success mb-3"><i class="ti ti-check me-1"></i> Riwayat</h5>
        @include('transactions.pickups.table_history', ['orders' => $historyOrders])
    </div>
</div>
