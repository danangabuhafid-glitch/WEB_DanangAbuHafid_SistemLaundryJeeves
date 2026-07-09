<div class="table-responsive">
    <table class="table text-nowrap mb-0 align-middle">
        <thead class="text-dark fs-4">
            <tr>
                <th class="border-bottom-0">Kode Pesanan</th>
                <th class="border-bottom-0">Tanggal</th>
                <th class="border-bottom-0">Pelanggan</th>
                <th class="border-bottom-0">Total</th>
                <th class="border-bottom-0">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td class="border-bottom-0">
                    <a href="{{ route('transactions.show', $order->id) }}" class="link-show-detail text-primary fw-semibold">{{ $order->order_code }}</a>
                </td>
                <td class="border-bottom-0">{{ \Carbon\Carbon::parse($order->created_at)->format('d-M-Y H:i') }}</td>
                <td class="border-bottom-0">{{ $order->customer->customer_name ?? '-' }}</td>
                <td class="border-bottom-0">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                <td class="border-bottom-0">
                    <a href="{{ route('transactions.show', $order->id) }}" class="btn btn-sm btn-outline-info link-show-detail">Detail</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Tidak ada transaksi ditemukan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">
    {{ $orders->links('pagination::bootstrap-5') }}
</div>
