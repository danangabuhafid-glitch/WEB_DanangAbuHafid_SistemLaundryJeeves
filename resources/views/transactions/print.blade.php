<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk - {{ $order->order_code }}</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 14px;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 20px;
        }
        .receipt-container {
            max-width: 350px;
            margin: 0 auto;
            border: 1px dashed #ccc;
            padding: 15px;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: bold; }
        .mb-1 { margin-bottom: 5px; }
        .mb-2 { margin-bottom: 10px; }
        .mb-4 { margin-bottom: 20px; }
        .mt-4 { margin-top: 20px; }
        .w-100 { width: 100%; }
        hr { border-top: 1px dashed #000; border-bottom: none; }
        table { width: 100%; border-collapse: collapse; }
        table th, table td { padding: 4px 0; }
        @media print {
            body { padding: 0; }
            .receipt-container { border: none; max-width: 100%; width: 100%; padding: 0; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="receipt-container">
        <div class="text-center mb-4">
            <h2 class="mb-1 mt-0">JEEVES LAUNDRY</h2>
            <div>Jl. Bersih Indah No. 123</div>
            <div>Telp: 0812-3456-7890</div>
        </div>

        <hr>
        
        <table class="mb-2">
            <tr>
                <td><strong>Kode Pesanan</strong></td>
                <td class="text-right">{{ $order->order_code }}</td>
            </tr>
            <tr>
                <td><strong>Tanggal</strong></td>
                <td class="text-right">{{ \Carbon\Carbon::parse($order->created_at)->format('d-m-Y H:i') }}</td>
            </tr>
            <tr>
                <td><strong>Estimasi Selesai</strong></td>
                <td class="text-right">{{ $order->order_end_date ? \Carbon\Carbon::parse($order->order_end_date)->format('d-m-Y H:i') : '-' }}</td>
            </tr>
            @if($order->finished_at)
            <tr>
                <td><strong>Selesai Aktual</strong></td>
                <td class="text-right">{{ \Carbon\Carbon::parse($order->finished_at)->format('d-m-Y H:i') }}</td>
            </tr>
            @endif
            <tr>
                <td><strong>Pelanggan</strong></td>
                <td class="text-right">{{ $order->customer->customer_name ?? '-' }}</td>
            </tr>
            <tr>
                <td><strong>Status</strong></td>
                <td class="text-right">
                    {{ $order->order_status == 0 ? 'Baru' : 'Sudah Diambil' }}
                    @if($order->order_status == 1 && $order->transLaundryPickup && $order->transLaundryPickup->notes)
                        <br><small style="font-style: italic;">({{ $order->transLaundryPickup->notes }})</small>
                    @endif
                </td>
            </tr>
            <tr>
                <td><strong>Pembayaran</strong></td>
                <td class="text-right">{{ $order->order_pay > 0 ? 'Sudah Bayar' : 'Belum Bayar' }}</td>
            </tr>
        </table>

        <hr>

        <table class="mb-2">
            <thead>
                <tr>
                    <th style="text-align: left;">Layanan</th>
                    <th style="text-align: center;">Qty</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $calculatedSubtotal = 0;
                @endphp
                @foreach($order->transOrderDetails as $detail)
                @php
                    $calculatedSubtotal += $detail->subtotal;
                @endphp
                <tr>
                    <td>{{ $detail->typeOfService->service_name ?? '-' }}</td>
                    <td class="text-center">{{ $detail->qty }} kg</td>
                    <td class="text-right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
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
                    
                    $addonPrices = \App\Models\TypeOfService::where('description', 'like', '%[ADDON]%')
                        ->pluck('price', 'service_name')
                        ->toArray();
                    $selectedAddons = array_filter(array_map('trim', explode(',', $addonNotes)));
                    $mappedTotal = 0;
                @endphp
                
                @foreach($selectedAddons as $addonName)
                    @php
                        $price = $addonPrices[$addonName] ?? 0;
                        $mappedTotal += $price;
                    @endphp
                    @if($price > 0)
                    <tr>
                        <td style="font-style: italic; color: #555;">&nbsp;&nbsp;&bull; {{ $addonName }}</td>
                        <td class="text-center">-</td>
                        <td class="text-right fw-bold">+ Rp {{ number_format($price, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                @endforeach
                
                @php
                    $unmappedAddons = $addonsAmount - $mappedTotal;
                @endphp
                @if($unmappedAddons > 0)
                    <tr>
                        <td style="font-style: italic; color: #555;">&nbsp;&nbsp;&bull; Tambahan Lainnya</td>
                        <td class="text-center">-</td>
                        <td class="text-right fw-bold">+ Rp {{ number_format($unmappedAddons, 0, ',', '.') }}</td>
                    </tr>
                @endif
                
                @if($promoAmount > 0)
                <tr>
                    <td style="font-style: italic; color: #555;">Promo ({{ $storedPromoText }})</td>
                    <td class="text-center">-</td>
                    <td class="text-right fw-bold">- Rp {{ number_format($promoAmount, 0, ',', '.') }}</td>
                </tr>
                @endif
                
                @if($taxAmount > 0)
                <tr>
                    <td style="font-style: italic; color: #555;">Pajak ({{ config('laundry.tax_percentage', 10) }}%)</td>
                    <td class="text-center">-</td>
                    <td class="text-right fw-bold">+ Rp {{ number_format($taxAmount, 0, ',', '.') }}</td>
                </tr>
                @endif
            </tbody>
        </table>

        <hr>

        <table>
            <tr>
                <td class="fw-bold fs-5">TOTAL</td>
                <td class="text-right fw-bold fs-5">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
            </tr>
            @if($order->order_pay > 0)
            <tr>
                <td>Bayar</td>
                <td class="text-right">Rp {{ number_format($order->order_pay, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Kembali</td>
                <td class="text-right">Rp {{ number_format($order->order_change, 0, ',', '.') }}</td>
            </tr>
            @endif
        </table>

        <hr class="mt-4">

        @if(!empty($orderNotes))
        <div style="margin-top: 10px; padding: 8px; border: 1px dashed #999; border-radius: 4px;">
            <strong>Catatan:</strong><br>
            <span style="font-style: italic;">{{ $orderNotes }}</span>
        </div>
        @endif
        
        <div class="text-center mt-4">
            <div>Terima kasih telah menggunakan</div>
            <div class="fw-bold">Jeeves Laundry</div>
            <div>Layanan Laundry Terbaik</div>
        </div>
    </div>

</body>
</html>
