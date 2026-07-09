<?php

namespace App\Http\Controllers\Transaction;

use App\Http\Controllers\Controller;
use App\Models\TransOrder;
use App\Models\Customer;
use App\Models\TypeOfService;
use App\Http\Requests\StoreOrderRequest;
use App\Models\TransOrderDetail;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{

    public function index(\Illuminate\Http\Request $request)
    {
        $query = TransOrder::with(['customer'])->latest();
        
        if ($request->has('status')) {
            $query->where('order_status', $request->status);
        }
        
        $orders = $query->paginate(5);
        
        if ($request->ajax()) {
            return view('transactions.table', compact('orders'))->render();
        }
        
        return view('transactions.index', compact('orders'));
    }

    public function create()
    {
        $customers = Customer::all();
        $allServices = TypeOfService::all();
        
        $services = $allServices->filter(function($s) {
            return !str_contains($s->description, '[ADDON]');
        });
        
        $addonServices = $allServices->filter(function($s) {
            return str_contains($s->description, '[ADDON]');
        });

        return view('transactions.create', compact('customers', 'services', 'addonServices'));
    }

    public function store(StoreOrderRequest $request)
    {
        try {
            $data = $request->validated();
            
            $order = DB::transaction(function () use ($data) {
                if ($data['id_customer'] === 'new') {
                    $customer = \App\Models\Customer::create([
                        'customer_name' => $data['new_customer_name'],
                        'phone' => $data['new_customer_phone'],
                        'address' => $data['new_customer_address'] ?? null,
                    ]);
                    $data['id_customer'] = $customer->id;
                }

                $service = TypeOfService::findOrFail($data['id_service']);
                
                // 1. Hitung Subtotal Dasar (Harga Layanan dikali Jumlah/Qty)
                $pureSubtotal = $service->price * $data['qty'];
                
                // =========================================================================
                // [TANDA: LOGIKA ADD-ONS BACKEND (PENGHITUNGAN HARGA)]
                // 2. Hitung ulang biaya Add-ons dari database (TIDAK percaya angka dari frontend)
                $addonPrices = \App\Models\TypeOfService::where('description', 'like', '%[ADDON]%')
                    ->pluck('price', 'service_name')
                    ->toArray();
                $addonsList = array_filter(array_map('trim', explode(',', request('addons_list', ''))));
                $addonsTotal = 0;
                foreach ($addonsList as $name) {
                    $addonsTotal += $addonPrices[$name] ?? 0;
                }
                $subtotal = $pureSubtotal + $addonsTotal;
                // =========================================================================
                
                // 3. Kalkulasi Pajak (Jika tombol switch tax dinyalakan)
                $taxEnabled = request('tax_enabled') === '1';
                $taxRate = config('laundry.tax_rate', 0.10);
                $taxAmount = $taxEnabled ? round($subtotal * $taxRate) : 0;
                
                // =========================================================================
                // [TANDA: LOGIKA PROMO BACKEND]
                $promoAmount = 0;
                $promoEnabled = request()->has('promo_toggle');
                $promoInput = request('promo_input', '');
                if ($promoEnabled && !empty($promoInput)) {
                    if (str_contains($promoInput, '%')) {
                        $percent = (float) str_replace('%', '', $promoInput);
                        $promoAmount = round(($subtotal + $taxAmount) * ($percent / 100));
                    } else {
                        $promoAmount = (float) $promoInput;
                    }
                }
                // Catatan: Karena dilarang mengubah DB, Anda bisa menyimpan info promo ini ke field notes
                // Ini akan digabungkan dengan notes dari frontend nanti.
                // =========================================================================

                // 4. Hitung Total Akhir Keseluruhan (Grand Total)
                $grandTotal = max(0, $subtotal + $taxAmount - $promoAmount);
                
                $orderCode = $this->generateOrderCode();
                
                // 5. Penanganan Waktu Pembayaran (Bayar Sekarang atau Nanti Saat Diambil)
                $isPayLater = request('pay_timing') === 'later';
                
                // Jika bayar nanti, set uang bayar jadi 0. Jika bayar sekarang, ambil uang yang diinputkan kasir.
                $orderPay = $isPayLater ? 0 : $data['order_pay'];
                
                // Hitung Kembalian: Jika bayar nanti, kembalian 0. Jika bayar sekarang, hitung kembalian (uang bayar dikurangi total harga).
                $orderChange = $isPayLater ? 0 : max(0, $data['order_pay'] - $grandTotal);

                $order = TransOrder::create([
                    'id_customer' => $data['id_customer'],
                    'order_code' => $orderCode,
                    'order_date' => now(),
                    'order_end_date' => request('order_end_date') ?: null,
                    'order_status' => 0, // 0 = Baru
                    'total' => $grandTotal,
                    'order_pay' => $orderPay,
                    'order_change' => $orderChange,
                ]);

                // =========================================================================
                // [TANDA: LOGIKA ADD-ONS + CATATAN BACKEND (PENYIMPANAN KE DB)]
                // Format: addons ||| catatan_kasir ||| nominal_pajak ||| nominal_promo ||| teks_promo
                $addonsPart = implode(', ', $addonsList);
                $notesPart = trim(request('order_notes', ''));
                
                if (!$isPayLater) {
                    $paymentMethod = request('payment_method', 'Cash');
                    if ($notesPart !== '') {
                        $notesPart .= " | ";
                    }
                    $notesPart .= "Metode: " . $paymentMethod;
                }
                $promoText = "";
                
                if ($promoAmount > 0) {
                    $promoText = request('promo_input', '');
                }
                
                $combinedNotes = implode('|||', [
                    $addonsPart,
                    $notesPart,
                    $taxAmount,
                    $promoAmount,
                    $promoText
                ]);
                // =========================================================================

                TransOrderDetail::create([
                    'id_order' => $order->id,
                    'id_service' => $service->id,
                    'qty' => $data['qty'],
                    'subtotal' => $pureSubtotal,
                    'notes' => $combinedNotes,
                ]);

                return $order;
            });

            return redirect()->route('transactions.create')->with([
                'success_order_id' => $order->id,
                'success_order_code' => $order->order_code,
                'success_order_total' => $order->total,
                'success_customer_name' => $order->customer->customer_name,
                'success_customer_phone' => $order->customer->phone,
                'success' => 'Transaksi berhasil dibuat.'
            ]);
        } catch (\Exception $e) {
            return back()->with('error', 'Error creating transaction: ' . $e->getMessage())->withInput();
        }
    }

    private function generateOrderCode()
    {
        $datePrefix = date('dmy');
        $lastOrder = TransOrder::whereDate('created_at', today())->latest('id')->first();
        if (!$lastOrder) {
            $number = 1;
        } else {
            $lastCode = $lastOrder->order_code;
            $number = (int) substr($lastCode, -4) + 1;
        }
        return 'LAUNDRY-' . $datePrefix . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    public function show($id)
    {
        $order = TransOrder::with(['customer', 'transOrderDetails.typeOfService', 'transLaundryPickup'])->findOrFail($id);
        return view('transactions.show', compact('order'));
    }

    public function print($id)
    {
        $order = TransOrder::with(['customer', 'transOrderDetails.typeOfService', 'transLaundryPickup'])->findOrFail($id);
        return view('transactions.print', compact('order'));
    }

    public function printLabel($id)
    {
        $order = TransOrder::with(['customer', 'transOrderDetails.typeOfService'])->findOrFail($id);
        return view('transactions.print_label', compact('order'));
    }
}
