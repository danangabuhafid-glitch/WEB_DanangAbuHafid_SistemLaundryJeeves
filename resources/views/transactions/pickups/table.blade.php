                <div class="table-responsive">
                    <table class="table text-nowrap mb-0 align-top">
                        <thead class="text-dark fs-4">
                            <tr>
                                <th class="border-bottom-0">Order Code</th>
                                <th class="border-bottom-0">Customer</th>
                                <th class="border-bottom-0 text-end">Total</th>
                                <th class="border-bottom-0 text-center">Pembayaran</th>
                                <th class="border-bottom-0">Status</th>
                                <th class="border-bottom-0">Pickup Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                            <tr>
                                <td class="border-bottom-0">
                                    <a href="{{ route('transactions.show', $order->id) }}" class="link-show-detail text-primary fw-semibold">{{ $order->order_code }}</a>
                                </td>
                                <td class="border-bottom-0">{{ $order->customer->customer_name ?? '-' }}</td>
                                <td class="border-bottom-0 text-end fw-semibold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                <td class="border-bottom-0 text-center">
                                    @if($order->order_pay > 0)
                                        <span class="badge bg-success rounded-3 fw-semibold">Lunas</span>
                                    @else
                                        <span class="badge bg-danger rounded-3 fw-semibold">Belum Bayar</span>
                                    @endif
                                </td>
                                <td class="border-bottom-0">
                                    @if($order->order_status == 0)
                                        <span class="badge bg-warning rounded-3 fw-semibold">Baru</span>
                                    @else
                                        <span class="badge bg-success rounded-3 fw-semibold">Sudah Diambil</span>
                                        <br><small>{{ \Carbon\Carbon::parse($order->transLaundryPickup->pickup_date)->format('d-M-Y H:i') }}</small>
                                        @if($order->transLaundryPickup->notes)
                                            <br><small class="text-muted fst-italic">{{ $order->transLaundryPickup->notes }}</small>
                                        @endif
                                    @endif
                                </td>
                                <td class="border-bottom-0">
                                    @if($order->order_status == 0)
                                        @if($order->order_pay == 0)
                                            {{-- UNPAID: Show payment form in SweetAlert --}}
                                            <button type="button" class="btn btn-sm btn-danger btn-pickup-unpaid"
                                                data-id="{{ $order->id }}"
                                                data-code="{{ $order->order_code }}"
                                                data-total="{{ $order->total }}"
                                                data-total-formatted="Rp {{ number_format($order->total, 0, ',', '.') }}"
                                                data-url="{{ route('pickups.store', $order->id) }}">
                                                <i class="ti ti-cash me-1"></i>Bayar & Pickup
                                            </button>
                                        @else
                                            {{-- PAID: Simple confirm --}}
                                            <form action="{{ route('pickups.store', $order->id) }}" method="POST" class="d-inline form-confirm-pickup">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-primary" data-code="{{ $order->order_code }}">Confirm Pickup</button>
                                            </form>
                                        @endif
                                    @else
                                        <button class="btn btn-sm btn-secondary" disabled>Picked Up</button>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">No transactions found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $orders->links('pagination::bootstrap-5') }}
                </div>
