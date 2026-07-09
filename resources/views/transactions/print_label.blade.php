<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Label - {{ $order->order_code }}</title>
    <script src="https://cdn.jsdelivr.net/npm/bwip-js@3.3.0/dist/bwip-js-min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #fff;
            color: #000;
        }
        .label-container {
            width: 80mm; /* Standard thermal width */
            padding: 10px;
            box-sizing: border-box;
            margin: 0 auto;
            border: 1px dashed #ccc;
        }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        .fs-large { font-size: 24px; letter-spacing: 2px; }
        .mb-1 { margin-bottom: 5px; }
        .mb-2 { margin-bottom: 10px; }
        .mt-2 { margin-top: 10px; }
        .barcode-container {
            display: flex;
            justify-content: center;
            margin-top: 10px;
            margin-bottom: 10px;
        }
        canvas {
            max-width: 100%;
            height: auto;
        }
        .box-laci {
            border: 2px solid #000;
            padding: 10px;
            text-align: center;
            margin-top: 15px;
            font-size: 16px;
            font-weight: bold;
        }
        .box-laci-space {
            display: block;
            height: 30px;
            margin-top: 5px;
        }
        hr { border-top: 1px dashed #000; border-bottom: none; }
        
        @media print {
            body { padding: 0; margin: 0; }
            .label-container { border: none; width: 100%; }
        }
    </style>
</head>
<body onload="initBarcode()">

    <div class="label-container">
        <div class="text-center mb-2">
            <div class="fw-bold fs-large mb-1">{{ $order->order_code }}</div>
            <div style="font-size: 12px;">{{ \Carbon\Carbon::parse($order->created_at)->format('d-M-Y H:i') }}</div>
        </div>

        <div class="barcode-container">
            <canvas id="barcodeCanvas"></canvas>
        </div>

        <hr>

        <div class="mb-1 fw-bold" style="font-size: 18px;">
            {{ $order->customer->customer_name ?? '-' }}
        </div>
        <div class="mb-2" style="font-size: 14px;">
            {{ $order->customer->phone ?? '-' }}
        </div>

        <div style="font-size: 14px; margin-bottom: 5px;" class="fw-bold">Layanan:</div>
        <ul style="margin: 0; padding-left: 20px; font-size: 14px;">
            @foreach($order->transOrderDetails as $detail)
                <li>{{ $detail->typeOfService->service_name }} ({{ $detail->qty }} kg)</li>
            @endforeach
            @php
                $rawNotes = $order->transOrderDetails->first()->notes ?? '';
                $notesParts = explode('|||', $rawNotes);
                $addonNotes = $notesParts[0] ?? '';
                $selectedAddons = array_filter(array_map('trim', explode(',', $addonNotes)));
            @endphp
            @if(count($selectedAddons) > 0)
                @foreach($selectedAddons as $addonName)
                    <li style="font-size: 12px; font-style: italic; color: #333;">+ {{ $addonName }}</li>
                @endforeach
            @endif
        </ul>

        <div class="box-laci">
            RAK / LACI:
            <span class="box-laci-space"></span>
        </div>
        
        <div class="text-center mt-2" style="font-size: 10px;">
            Tempelkan label ini pada keranjang/plastik pelanggan.
        </div>
    </div>

    <script>
        function initBarcode() {
            try {
                let canvas = bwipjs.toCanvas('barcodeCanvas', {
                    bcid: 'code128',       // Barcode type
                    text: '{{ $order->order_code }}',    // Text to encode
                    scale: 3,               // 3x scaling factor
                    height: 10,              // Bar height, in millimeters
                    includetext: false,            // Show human-readable text
                    textxalign: 'center',        // Always good to set this
                });
                
                setTimeout(() => {
                    window.print();
                }, 500);
            } catch (e) {
                console.error(e);
                window.print(); // print anyway
            }
        }
    </script>
</body>
</html>
