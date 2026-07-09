<?php

namespace App\Http\Controllers\Transaction;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TransOrder;
use App\Models\TransLaundryPickup;
use Illuminate\Support\Facades\DB;
use Exception;

class PickupController extends Controller
{

    public function index(Request $request)
    {
        $query = TransOrder::with(['customer', 'transLaundryPickup']);
        
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                  ->orWhereHas('customer', function($q2) use ($search) {
                      $q2->where('customer_name', 'like', "%{$search}%");
                  });
            });
        }
        
        $processingOrders = (clone $query)->where('order_status', 0)->where(function($q) {
            $q->where('order_end_date', '>', now())->orWhereNull('order_end_date');
        })->whereNull('finished_at')->latest()->paginate(5, ['*'], 'processing_page');
        $readyOrders = (clone $query)->where('order_status', 0)->where(function($q) {
            $q->whereNotNull('finished_at')->orWhere('order_end_date', '<=', now());
        })->latest()->paginate(5, ['*'], 'ready_page');
        $historyOrders = (clone $query)->where('order_status', 1)->latest('updated_at')->paginate(5, ['*'], 'history_page');
        
        if ($request->ajax()) {
            return view('transactions.pickups.tables', compact('processingOrders', 'readyOrders', 'historyOrders'))->render();
        }

        return view('transactions.pickups.index', compact('processingOrders', 'readyOrders', 'historyOrders'));
    }

    public function finishEarly(Request $request, $id)
    {
        $order = TransOrder::findOrFail($id);
        
        try {
            if ($order->order_status != 0) {
                throw new Exception("Order is already finished or picked up.");
            }

            $order->update(['finished_at' => now()]);

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Pesanan berhasil diselesaikan lebih awal.']);
            }
            return back()->with('success', 'Pesanan berhasil diselesaikan lebih awal.');
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return back()->with('error', $e->getMessage());
        }
    }

    public function store(Request $request, $id)
    {
        $order = TransOrder::findOrFail($id);
        
        try {
            if ($order->order_status != 0) {
                throw new Exception("Order is already picked up or cannot be picked up.");
            }

            // Check if this is an unpaid order (bayar di akhir)
            $isUnpaid = $order->order_pay == 0;

            if ($isUnpaid) {
                $request->validate([
                    'pickup_pay' => 'required|numeric|min:' . $order->total,
                    'pickup_payment_method' => 'required|in:Cash,QRIS',
                ], [
                    'pickup_pay.required' => 'Masukkan nominal pembayaran.',
                    'pickup_pay.min' => 'Pembayaran tidak boleh kurang dari total Rp ' . number_format($order->total, 0, ',', '.'),
                    'pickup_payment_method.required' => 'Pilih metode pembayaran.',
                ]);
            }

            DB::transaction(function () use ($order, $request, $isUnpaid) {
                // If unpaid, update payment info
                if ($isUnpaid) {
                    $pay = $request->input('pickup_pay');
                    $change = max(0, $pay - $order->total);
                    $order->update([
                        'order_status' => 1,
                        'order_pay' => $pay,
                        'order_change' => $change,
                    ]);
                    $paymentMethod = $request->input('pickup_payment_method');
                    $notes = "Bayar saat pickup ({$paymentMethod}) | Confirmed by: " . auth()->user()->name;
                } else {
                    $order->update(['order_status' => 1]);
                    $notes = 'Confirmed by: ' . auth()->user()->name;
                }

                TransLaundryPickup::create([
                    'id_order' => $order->id,
                    'id_customer' => $order->id_customer,
                    'pickup_date' => now(),
                    'notes' => $notes,
                ]);
            });

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Order picked up successfully.']);
            }
            return back()->with('success', 'Order picked up successfully.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $errorMsg = collect($e->errors())->flatten()->first();
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Pembayaran gagal: ' . $errorMsg], 422);
            }
            return back()->withErrors($e->errors())->with('error', 'Pembayaran gagal: ' . $errorMsg);
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return back()->with('error', $e->getMessage());
        }
    }
}
