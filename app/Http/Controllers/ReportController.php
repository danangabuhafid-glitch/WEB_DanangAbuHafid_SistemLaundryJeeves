<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransOrder;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $data = $this->getReportData($request);
        return view('reports.index', $data);
    }

    public function print(Request $request)
    {
        $data = $this->getReportData($request);
        return view('reports.print', $data);
    }

    private function getReportData(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $paymentStatus = $request->input('payment_status');
        
        $query = TransOrder::with(['customer', 'transOrderDetails.typeOfService']);
        
        if ($startDate && $endDate) {
            $query->whereBetween('order_date', [$startDate, $endDate . ' 23:59:59']);
        }
        
        if ($paymentStatus === 'lunas') {
            $query->whereRaw('order_pay >= total');
        } elseif ($paymentStatus === 'belum') {
            $query->whereRaw('order_pay < total');
        }
        
        $orders = $query->latest()->get();
        
        // Calculate Metrics
        $totalPaid = $orders->filter(function ($order) { return $order->order_pay >= $order->total; })->sum('total'); // Paid orders revenue
        $totalRevenue = $totalPaid; // Omzet bersih = hanya yang sudah bayar
        $totalUnpaid = $orders->filter(function ($order) { return $order->order_pay < $order->total; })->sum(function ($order) { return $order->total - $order->order_pay; }); // Unpaid orders revenue (Piutang)
        $totalTransactions = $orders->count();
        
        // Calculate total weight (kg)
        $totalWeight = 0;
        foreach ($orders as $order) {
            $totalWeight += $order->transOrderDetails->sum('qty');
        }
        
        // Prepare Chart Data (Daily Revenue)
        $chartData = [];
        $grouped = $orders->groupBy(function($date) {
            return \Carbon\Carbon::parse($date->order_date)->format('Y-m-d');
        })->sortKeys();
        
        $chartLabels = [];
        $chartValues = [];
        foreach ($grouped as $date => $dayOrders) {
            $chartLabels[] = \Carbon\Carbon::parse($date)->format('d M');
            $chartValues[] = $dayOrders->filter(function ($order) { return $order->order_pay >= $order->total; })->sum('total');
        }
        $chartData = ['labels' => $chartLabels, 'values' => $chartValues];

        return compact(
            'orders', 'startDate', 'endDate', 'paymentStatus', 
            'totalRevenue', 'totalUnpaid', 'totalPaid', 
            'totalTransactions', 'totalWeight', 'chartData'
        );
    }
}
