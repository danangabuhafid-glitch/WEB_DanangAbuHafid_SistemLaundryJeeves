<div class="table-responsive">
    <table class="table text-nowrap mb-0 align-middle table-hover">
        <thead class="text-dark fs-3 bg-light">
            <tr>
                <th class="border-bottom-0 rounded-start">Kode Pesanan</th>
                <th class="border-bottom-0 rounded-end">Waktu Pengambilan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td class="border-bottom-0">
                    <a href="{{ route('transactions.show', $order->id) }}" class="link-show-detail text-primary fw-semibold">{{ $order->order_code }}</a>
                    <br><small class="text-muted"><i class="ti ti-user me-1"></i>{{ $order->customer->customer_name ?? '-' }}</small>
                </td>
                <td class="border-bottom-0 text-end">
                    @if($order->transLaundryPickup)
                        <div class="fw-semibold text-success" style="font-size: 12px;">{{ \Carbon\Carbon::parse($order->transLaundryPickup->pickup_date)->format('d-M H:i') }}</div>
                    @else
                        <div class="fw-semibold text-success" style="font-size: 12px;">{{ \Carbon\Carbon::parse($order->updated_at)->format('d-M H:i') }}</div>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="2" class="text-center text-muted py-4">
                    <i class="ti ti-history fs-6 d-block mb-2 text-muted opacity-50"></i>
                    Belum ada riwayat.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">
    {{ $orders->appends(['processing_page' => request('processing_page'), 'ready_page' => request('ready_page'), 'search' => request('search')])->links('pagination::bootstrap-5') }}
</div>
