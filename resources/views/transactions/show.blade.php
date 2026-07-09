@extends(request()->ajax() ? 'layouts.empty' : 'layouts.app')
@section('title', 'Detail Transaksi')
@section('content')

<div class="{{ request()->ajax() ? '' : 'row' }}">
    <div class="{{ request()->ajax() ? 'col-12' : 'col-12 col-lg-8 mx-auto' }}">
        <div class="card {{ request()->ajax() ? 'mb-0 shadow-none border-0' : '' }}">
            <div class="card-body {{ request()->ajax() ? 'p-0 p-md-3' : '' }}">
                <h5 class="card-title fw-semibold mb-4">Detail Transaksi: {{ $order->order_code }}</h5>
                <div class="mb-4">
                    <strong>Pelanggan:</strong> {{ $order->customer->customer_name }} <br>
                    <strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($order->created_at)->format('d-M-Y H:i') }} <br>
                    <strong>Estimasi Selesai:</strong> 
                    @if($order->order_end_date)
                        <span class="text-primary">{{ \Carbon\Carbon::parse($order->order_end_date)->format('d-M-Y H:i') }}</span>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                    @if($order->finished_at)
                    <br>
                    <strong>Selesai Aktual:</strong> 
                    <span class="text-success fw-bold">{{ \Carbon\Carbon::parse($order->finished_at)->format('d-M-Y H:i') }}</span>
                    @endif
                    <br>
                    <strong>Status:</strong> 
                    @if($order->order_status == 0)
                        <span class="badge bg-warning rounded-3 fw-semibold">Baru</span>
                    @else
                        <span class="badge bg-success rounded-3 fw-semibold">Sudah Diambil</span>
                    @endif
                    &nbsp;
                    @if($order->order_pay > 0)
                        <span class="badge bg-success rounded-3 fw-semibold">Lunas</span>
                    @else
                        <span class="badge bg-danger rounded-3 fw-semibold">Belum Bayar</span>
                    @endif
                </div>

                @if($order->order_pay == 0 && $order->order_status == 0)
                <div class="alert alert-warning py-2 px-3 mb-4">
                    <i class="ti ti-alert-circle me-1"></i>
                    <strong>Bayar di Akhir</strong> — Pembayaran akan dilakukan saat pengambilan laundry.
                    <span class="fw-bold text-primary ms-2">Total: Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
                @endif

                <div class="mt-2 mb-5 pt-3 border-top">
                    <h6 class="fw-semibold mb-4 text-center">Status Pelacakan</h6>
                    @php
                        $progressPercentage = 0;
                        if ($order->order_status == 1) {
                            $progressPercentage = 100;
                        } else if ($order->order_status == 0 && ($order->order_end_date || $order->finished_at)) {
                            $start = \Carbon\Carbon::parse($order->created_at);
                            $end = \Carbon\Carbon::parse($order->order_end_date ?? $order->finished_at);
                            $now = \Carbon\Carbon::now();
                            
                            if ($order->finished_at || $now->greaterThanOrEqualTo($end)) {
                                $progressPercentage = 100;
                            } else if ($now->lessThanOrEqualTo($start)) {
                                $progressPercentage = 25;
                            } else {
                                $totalDuration = $end->diffInSeconds($start);
                                $elapsed = $now->diffInSeconds($start);
                                if ($totalDuration > 0) {
                                    $progressPercentage = round(($elapsed / $totalDuration) * 100);
                                    if ($progressPercentage < 25) $progressPercentage = 25;
                                }
                            }
                        } else {
                            $progressPercentage = 50; // Fallback
                        }
                    @endphp
                    <div class="d-flex align-items-center justify-content-between position-relative px-1 px-md-4">
                        <div class="progress position-absolute top-50 start-50 translate-middle w-100" style="height: 4px; z-index: 0; width: 80% !important;">
                            <div class="progress-bar tracking-progress-bar {{ $progressPercentage >= 100 ? 'bg-success' : 'bg-primary progress-bar-striped progress-bar-animated' }}" role="progressbar" style="width: 0%; transition: width 1.5s ease-in-out;" data-target-width="{{ $progressPercentage }}%"></div>
                        </div>
                        
                        <div class="position-relative text-center bg-white px-2" style="z-index: 1;">
                            <div class="rounded-circle d-flex align-items-center justify-content-center text-white {{ $order->order_status >= 0 ? 'bg-primary' : 'bg-secondary' }}" style="width: 45px; height: 45px; margin: 0 auto;">
                                <i class="ti ti-receipt fs-6"></i>
                            </div>
                            <small class="d-block mt-2 fw-bold text-primary">Pesanan Diterima</small>
                            <small class="text-muted" style="font-size: 11px;">{{ \Carbon\Carbon::parse($order->created_at)->format('d-M H:i') }}</small>
                        </div>
                        
                        <div class="position-relative text-center bg-white px-2" style="z-index: 1;">
                            <div class="rounded-circle d-flex align-items-center justify-content-center text-white {{ $order->order_status == 1 ? 'bg-success' : 'bg-primary' }}" style="width: 45px; height: 45px; margin: 0 auto;">
                                <i class="ti ti-wash-machine fs-6"></i>
                            </div>
                            <small class="d-block mt-2 fw-bold {{ $order->order_status == 1 ? 'text-success' : 'text-primary' }}">Proses Laundry</small>
                            <small class="text-muted" style="font-size: 11px;">Sedang Dikerjakan</small>
                        </div>
                        
                        <div class="position-relative text-center bg-white px-2" style="z-index: 1;">
                            <div class="rounded-circle d-flex align-items-center justify-content-center text-white {{ $order->order_status == 1 ? 'bg-success' : 'bg-secondary' }}" style="width: 45px; height: 45px; margin: 0 auto;">
                                <i class="ti ti-check fs-6"></i>
                            </div>
                            <small class="d-block mt-2 fw-bold {{ $order->order_status == 1 ? 'text-success' : 'text-muted' }}">Sudah Diambil</small>
                            @if($order->order_status == 1)
                                <small class="text-muted" style="font-size: 11px;">{{ \Carbon\Carbon::parse($order->transLaundryPickup->pickup_date)->format('d-M H:i') }}</small>
                            @else
                                <small class="text-muted" style="font-size: 11px;">Menunggu</small>
                            @endif
                        </div>
                    </div>
                    @if($order->order_status == 1 && $order->transLaundryPickup && $order->transLaundryPickup->notes)
                        <div class="mt-3 text-center"><small class="text-muted fst-italic"><i class="ti ti-info-circle"></i> {{ $order->transLaundryPickup->notes }}</small></div>
                    @endif
                </div>

                

                <h6 class="fw-semibold">Detail</h6>
                <div class="table-responsive">
                    <table class="table text-nowrap mb-0 align-middle">
                        <thead class="text-dark fs-4">
                            <tr>
                                <th class="border-bottom-0">Layanan</th>
                                <th class="border-bottom-0 text-end">Harga</th>
                                <th class="border-bottom-0 text-end">Qty</th>
                                <th class="border-bottom-0 text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $calculatedSubtotal = 0;
                            @endphp
                            @foreach($order->transOrderDetails as $detail)
                            @php
                                $calculatedSubtotal += $detail->subtotal;
                                $historicalPrice = $detail->qty > 0 ? $detail->subtotal / $detail->qty : 0;
                            @endphp
                            <tr>
                                <td class="border-bottom-0">{{ $detail->typeOfService->service_name }}</td>
                                <td class="border-bottom-0 text-end">Rp {{ number_format($historicalPrice, 0, ',', '.') }}</td>
                                <td class="border-bottom-0 text-end">{{ $detail->qty }}</td>
                                <td class="border-bottom-0 text-end">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                            
                            @php
                                $rawNotes = $order->transOrderDetails->first()->notes ?? '';
                                $notesParts = explode('|||', $rawNotes);
                                
                                $addonNotes = $notesParts[0] ?? '';
                                $orderNotes = trim($notesParts[1] ?? '');
                                $storedTax = $notesParts[2] ?? null;
                                $storedPromoAmount = $notesParts[3] ?? null;
                                $storedPromoText = $notesParts[4] ?? '';
                                
                                $taxAmount = 0;
                                $promoAmount = 0;
                                $addonsAmount = 0;
                                
                                if ($storedTax !== null) {
                                    $taxAmount = (float) $storedTax;
                                    $promoAmount = (float) $storedPromoAmount;
                                    $addonsAmount = $order->total - $taxAmount + $promoAmount - $calculatedSubtotal;
                                } else {
                                    // Backward compatibility for old format
                                    $taxRate = config('laundry.tax_rate', 0.10);
                                    $taxMultiplier = 1 + $taxRate;
                                    $possibleBase = round($order->total / $taxMultiplier);
                                    
                                    if (round($possibleBase * $taxMultiplier) == $order->total && $possibleBase >= $calculatedSubtotal) {
                                        $taxAmount = $order->total - $possibleBase;
                                        $addonsAmount = $possibleBase - $calculatedSubtotal;
                                    } else {
                                        $addonsAmount = $order->total - $calculatedSubtotal;
                                    }
                                }
                                // =========================================================================
                                
                                // =========================================================================
                                // [TANDA: LOGIKA ADD-ONS VIEW (MENGURAI NAMA & HARGA MASING-MASING)]
                                // Mapping Harga Addons dari database
                                $addonPrices = \App\Models\TypeOfService::where('description', 'like', '%[ADDON]%')
                                    ->pluck('price', 'service_name')
                                    ->toArray();
                                $selectedAddons = array_filter(array_map('trim', explode(',', $addonNotes)));
                                $mappedTotal = 0;
                                // =========================================================================
                            @endphp
                            
                            @foreach($selectedAddons as $addonName)
                                @php
                                    $price = $addonPrices[$addonName] ?? 0;
                                    $mappedTotal += $price;
                                @endphp
                                @if($price > 0)
                                <tr>
                                    <td class="border-bottom-0 text-muted"><em><i class="ti ti-plus me-1 text-success"></i> {{ $addonName }}</em></td>
                                    <td class="border-bottom-0 text-end text-muted">-</td>
                                    <td class="border-bottom-0 text-end text-muted">-</td>
                                    <td class="border-bottom-0 text-end text-primary fw-semibold">+ Rp {{ number_format($price, 0, ',', '.') }}</td>
                                </tr>
                                @endif
                            @endforeach
                            
                            @php
                                // Jika ada sisa selisih (misal harga berubah), tampilkan sebagai Biaya Lainnya
                                $unmappedAddons = $addonsAmount - $mappedTotal;
                            @endphp
                            @if($unmappedAddons > 0 && empty($selectedAddons))
                                <tr>
                                    <td class="border-bottom-0 text-muted"><em><i class="ti ti-puzzle me-1"></i> Tambahan Lainnya</em></td>
                                    <td class="border-bottom-0 text-end text-muted">-</td>
                                    <td class="border-bottom-0 text-end text-muted">-</td>
                                    <td class="border-bottom-0 text-end text-primary fw-semibold">+ Rp {{ number_format($unmappedAddons, 0, ',', '.') }}</td>
                                </tr>
                            @elseif($unmappedAddons > 0)
                                <tr>
                                    <td class="border-bottom-0 text-muted"><em><i class="ti ti-puzzle me-1"></i> Selisih Tambahan / Harga Lama</em></td>
                                    <td class="border-bottom-0 text-end text-muted">-</td>
                                    <td class="border-bottom-0 text-end text-muted">-</td>
                                    <td class="border-bottom-0 text-end text-primary fw-semibold">+ Rp {{ number_format($unmappedAddons, 0, ',', '.') }}</td>
                                </tr>
                            @endif
                            
                            @if($promoAmount > 0)
                            <tr>
                                <td class="border-bottom-0 text-muted"><em><i class="ti ti-discount me-1 text-danger"></i> Promo ({{ $storedPromoText }})</em></td>
                                <td class="border-bottom-0 text-end text-muted">-</td>
                                <td class="border-bottom-0 text-end text-muted">-</td>
                                <td class="border-bottom-0 text-end text-danger fw-semibold">- Rp {{ number_format($promoAmount, 0, ',', '.') }}</td>
                            </tr>
                            @endif
                            
                            @if($taxAmount > 0)
                            <tr>
                                <td class="border-bottom-0 text-muted"><em><i class="ti ti-receipt-tax me-1"></i> Pajak ({{ config('laundry.tax_percentage', 10) }}%)</em></td>
                                <td class="border-bottom-0 text-end text-muted">-</td>
                                <td class="border-bottom-0 text-end text-muted">-</td>
                                <td class="border-bottom-0 text-end text-primary fw-semibold">+ Rp {{ number_format($taxAmount, 0, ',', '.') }}</td>
                            </tr>
                            @endif
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end border-top">Total</th>
                                <th class="text-end border-top fs-4 text-primary">Rp {{ number_format($order->total, 0, ',', '.') }}</th>
                            </tr>
                            @if($order->order_pay > 0)
                            <tr>
                                <th colspan="3" class="text-end">Bayar</th>
                                <th class="text-end border-top text-primary">Rp {{ number_format($order->order_pay, 0, ',', '.') }}</th>
                            </tr>
                            <tr>
                                <th colspan="3" class="text-end">Kembali</th>
                                <th class="text-end border-top text-success">Rp {{ number_format($order->order_change, 0, ',', '.') }}</th>
                            </tr>
                            @endif
                        </tfoot>
                    </table>
                </div>

                @if(!empty($orderNotes))
                <div class="mt-3 p-3 border rounded-3 bg-light-subtle">
                    <h6 class="fw-semibold mb-2"><i class="ti ti-note fs-5 me-1 text-primary"></i> Catatan</h6>
                    <p class="mb-0 text-muted fst-italic">{{ $orderNotes }}</p>
                </div>
                @endif
                
                <div class="mt-4 d-flex justify-content-end align-items-stretch flex-wrap gap-2">
                    @php
                        $phone = $order->customer->phone ?? '';
                        if (str_starts_with($phone, '0')) {
                            $phone = '62' . substr($phone, 1);
                        }
                        
                        $message = "Halo Bapak/Ibu {$order->customer->customer_name},\n\n";
                        $message .= "Cucian Anda dengan kode pesanan *{$order->order_code}* sudah selesai dan siap diambil.\n";
                        $message .= "Total tagihan Anda adalah *Rp " . number_format($order->total, 0, ',', '.') . "*.\n\n";
                        $message .= "Terima kasih telah mempercayakan laundry Anda kepada Jeeves Laundry!";
                        
                        $waUrl = "https://wa.me/{$phone}?text=" . urlencode($message);
                    @endphp

                    @if(!empty($order->customer->phone))
                    <a href="{{ $waUrl }}" target="_blank" class="btn btn-success d-flex align-items-center justify-content-center px-3 py-2"><i class="ti ti-brand-whatsapp fs-5 me-1"></i> Kirim WA</a>
                    @endif
                    <a href="{{ route('transactions.print_label', $order->id) }}" target="_blank" class="btn btn-warning text-dark fw-semibold d-flex align-items-center justify-content-center px-3 py-2"><i class="ti ti-tags fs-5 me-1"></i> Cetak Label</a>
                    <a href="{{ route('transactions.print', $order->id) }}" target="_blank" class="btn btn-primary d-flex align-items-center justify-content-center px-3 py-2"><i class="ti ti-printer fs-5 me-1"></i> Cetak Struk</a>
                    @if(!request()->ajax())
                    <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary d-flex align-items-center justify-content-center px-3 py-2">Kembali</a>
                    @else
                    <button type="button" class="btn btn-outline-secondary d-flex align-items-center justify-content-center px-3 py-2" data-bs-dismiss="modal">Tutup</button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
