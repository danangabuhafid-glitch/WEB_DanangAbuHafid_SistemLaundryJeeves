<div class="table-responsive">
    <table class="table text-nowrap mb-0 align-middle table-hover">
        <thead class="text-dark fs-3 bg-light">
            <tr>
                <th class="border-bottom-0 rounded-start">Kode Pesanan</th>
                <th class="border-bottom-0">Total</th>
                <th class="border-bottom-0 rounded-end text-end">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td class="border-bottom-0">
                    <a href="{{ route('transactions.show', $order->id) }}" class="link-show-detail text-primary fw-semibold">{{ $order->order_code }}</a>
                    <br><small class="text-muted"><i class="ti ti-user me-1"></i>{{ $order->customer->customer_name ?? '-' }}</small>
                </td>
                <td class="border-bottom-0">
                    <div class="fw-semibold" style="font-size: 13px;">Rp {{ number_format($order->total, 0, ',', '.') }}</div>
                    @if($order->order_pay > 0)
                        <span class="badge bg-success rounded-3 mt-1" style="font-size:0.65rem;">Lunas</span>
                    @else
                        <span class="badge bg-danger rounded-3 mt-1" style="font-size:0.65rem;">Belum Bayar</span>
                    @endif
                </td>
                <td class="border-bottom-0 text-end">
                    @if($order->order_pay == 0)
                        <button type="button" class="btn btn-sm btn-danger btn-pickup-unpaid"
                            data-id="{{ $order->id }}"
                            data-code="{{ $order->order_code }}"
                            data-total="{{ $order->total }}"
                            data-total-formatted="Rp {{ number_format($order->total, 0, ',', '.') }}"
                            data-url="{{ route('pickups.store', $order->id) }}" title="Belum Lunas">
                            <i class="ti ti-cash"></i>
                        </button>
                    @else
                        <button type="button" class="btn btn-sm btn-primary btn-confirm-pickup-paid" 
                            data-code="{{ $order->order_code }}" 
                            data-url="{{ route('pickups.store', $order->id) }}" title="Lunas">
                            <i class="ti ti-check"></i>
                        </button>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center text-muted py-4">
                    <i class="ti ti-check fs-6 d-block mb-2 text-success opacity-50"></i>
                    Semua sudah diambil.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">
    {{ $orders->appends(['processing_page' => request('processing_page'), 'history_page' => request('history_page'), 'search' => request('search')])->links('pagination::bootstrap-5') }}
</div>
