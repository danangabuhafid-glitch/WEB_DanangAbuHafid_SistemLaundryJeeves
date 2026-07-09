@extends('layouts.app')
@section('title', 'Transaksi Baru')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h5 class="card-title fw-bold mb-0">
                        <i class="ti ti-receipt fs-5 me-2 text-primary"></i>Transaksi Baru
                    </h5>
                    <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-light-secondary">
                        <i class="ti ti-arrow-left me-1"></i> Kembali
                    </a>
                </div>

                <form action="{{ route('transactions.store') }}" method="POST" id="form-create-transaction">
                    @csrf

                    {{-- ===== TOP ROW: Customer Info + Services Cart ===== --}}
                    <div class="row g-4 mb-4">
                        {{-- LEFT: Customer Info --}}
                        <div class="col-12 col-lg-4">
                            <div class="p-3 border rounded-3 bg-light-subtle h-100">
                                <h6 class="fw-semibold mb-3"><i class="ti ti-user fs-5 me-1 text-primary"></i> Info Pelanggan</h6>
                                <select class="form-select @error('id_customer') is-invalid @enderror" id="id_customer" name="id_customer" required>
                                    <option value="">Pilih Pelanggan</option>
                                    <option value="new" {{ old('id_customer') == 'new' ? 'selected' : '' }}>+ Buat Pelanggan Baru</option>
                                    @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" data-phone="{{ $customer->phone }}" data-address="{{ $customer->address }}" {{ old('id_customer') == $customer->id ? 'selected' : '' }}>{{ $customer->customer_name }} ({{ $customer->phone }})</option>
                                    @endforeach
                                </select>
                                @error('id_customer')<div class="invalid-feedback">{{ $message }}</div>@enderror

                                <!-- Existing Customer Info Card -->
                                <div id="existing_customer_info" class="mt-3 d-none">
                                    <div class="p-3 border rounded-3 bg-primary-subtle text-primary border-primary">
                                        <div class="fs-3 mb-1"><i class="ti ti-phone fs-4 me-1"></i> <span id="info_phone">-</span></div>
                                        <div class="fs-3"><i class="ti ti-map-pin fs-4 me-1"></i> <span id="info_address">-</span></div>
                                    </div>
                                </div>

                                <!-- New Customer Fields (Hidden by default) -->
                                <div id="new_customer_fields" class="mt-3 {{ old('id_customer') == 'new' ? '' : 'd-none' }}">
                                    <div class="p-3 border rounded-3 bg-white">
                                        <h6 class="fw-semibold mb-3 text-muted fs-3">Detail Pelanggan Baru</h6>
                                        <div class="mb-2">
                                            <label for="new_customer_name" class="form-label fs-3">Nama</label>
                                            <input type="text" class="form-control form-control-sm @error('new_customer_name') is-invalid @enderror" id="new_customer_name" name="new_customer_name" value="{{ old('new_customer_name') }}">
                                            @error('new_customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="mb-2">
                                            <label for="new_customer_phone" class="form-label fs-3">No. HP</label>
                                            <input type="text" class="form-control form-control-sm @error('new_customer_phone') is-invalid @enderror" id="new_customer_phone" name="new_customer_phone" value="{{ old('new_customer_phone') }}">
                                            @error('new_customer_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="mb-0">
                                            <label for="new_customer_address" class="form-label fs-3">Alamat</label>
                                            <textarea class="form-control form-control-sm @error('new_customer_address') is-invalid @enderror" id="new_customer_address" name="new_customer_address" rows="2">{{ old('new_customer_address') }}</textarea>
                                            @error('new_customer_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- RIGHT: Services Cart --}}
                        <div class="col-12 col-lg-8">
                            <div class="p-3 border rounded-3 bg-light-subtle h-100">
                                <h6 class="fw-semibold mb-3"><i class="ti ti-shopping-cart fs-5 me-1 text-primary"></i> Keranjang Layanan</h6>

                                {{-- Add Service Row --}}
                                <div class="d-flex gap-2 mb-3 flex-wrap align-items-end">
                                    <div class="flex-grow-1" style="min-width: 200px;">
                                        <select class="form-select form-select-sm" id="cart_service_select">
                                            <option value="">Pilih Layanan untuk Ditambahkan</option>
                                            @foreach($services as $service)
                                            <option value="{{ $service->id }}" data-name="{{ $service->service_name }}" data-price="{{ $service->price }}">{{ $service->service_name }} - Rp {{ number_format($service->price, 0, ',', '.') }}/kg</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div style="width: 110px;">
                                        <div class="input-group input-group-sm">
                                            <input type="number" step="0.1" min="0.1" class="form-control" id="cart_qty_input" placeholder="Qty">
                                            <span class="input-group-text fw-semibold">Kg</span>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-primary" id="btn_add_cart">
                                        <i class="ti ti-plus me-1"></i> Tambah
                                    </button>
                                </div>

                                {{-- Cart Table --}}
                                <div class="table-responsive" style="min-height: 120px;">
                                    <table class="table table-sm table-hover mb-0 align-middle" id="cart_table">
                                        <thead>
                                            <tr class="bg-light">
                                                <th class="fw-semibold fs-3 ps-2" style="width: 35%;">Layanan</th>
                                                <th class="fw-semibold fs-3 text-end" style="width: 20%;">Harga</th>
                                                <th class="fw-semibold fs-3 text-center" style="width: 15%;">Qty</th>
                                                <th class="fw-semibold fs-3 text-end" style="width: 22%;">Subtotal</th>
                                                <th class="fw-semibold fs-3 text-center" style="width: 8%;">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody id="cart_body">
                                            <tr id="cart_empty_row">
                                                <td colspan="5" class="text-center text-muted py-4 fs-3">
                                                    <i class="ti ti-shopping-cart-off fs-5 d-block mb-1"></i>
                                                    Keranjang kosong
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ===== ADDONS + CATATAN ===== --}}
                    <div class="row g-3 mb-3">
                        <div class="col-12">
                            <div class="p-3 border rounded-3 bg-white shadow-sm d-flex flex-wrap gap-4 align-items-center">
                                <h6 class="fw-semibold mb-0 me-3"><i class="ti ti-puzzle fs-5 me-1 text-primary"></i> Tambahan</h6>
                                @foreach($addonServices as $addon)
                                @php
                                    $name = $addon->service_name;
                                    $price = $addon->price;
                                @endphp
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input addon-toggle" type="checkbox" id="addon_{{ Str::slug($name) }}" data-price="{{ $price }}" data-name="{{ $name }}" style="cursor:pointer;">
                                    <label class="form-check-label fw-semibold" for="addon_{{ Str::slug($name) }}" style="cursor:pointer;">{{ $name }} <span class="text-primary">(+{{ number_format($price / 1000, 0) }}k)</span></label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="p-3 border rounded-3 bg-white shadow-sm">
                                <h6 class="fw-semibold mb-2"><i class="ti ti-note fs-5 me-1 text-primary"></i> Catatan</h6>
                                <textarea class="form-control form-control-sm" id="order_notes" name="order_notes" rows="2" placeholder="Catatan untuk pesanan ini (opsional)" style="resize: none;"></textarea>
                            </div>
                        </div>
                    </div>

                    {{-- ===== ESTIMASI SELESAI ===== --}}
                    <div class="row g-3 mb-3">
                        <div class="col-12">
                            <div class="p-3 border rounded-3 bg-white shadow-sm">
                                <h6 class="fw-semibold mb-3"><i class="ti ti-calendar-time fs-5 me-1 text-primary"></i> Estimasi Selesai</h6>
                                <div class="d-flex flex-wrap gap-3 align-items-start">
                                    {{-- Jumlah Hari --}}
                                    <div style="min-width: 140px;">
                                        <label class="form-label fw-semibold fs-3 text-muted mb-1">Jumlah Hari</label>
                                        <div class="input-group input-group-sm">
                                            <input type="number" class="form-control fw-bold text-center" id="estimate_days" value="2" min="1" max="30" style="font-size: 16px;">
                                            <span class="input-group-text fw-semibold">Hari</span>
                                        </div>
                                        <small class="text-muted mt-1 d-block" id="estimate_days_hint">Reguler: 2 hari</small>
                                    </div>

                                    {{-- Time Picker --}}
                                    <div style="min-width: 200px;">
                                        <label class="form-label fw-semibold fs-3 text-muted mb-1">Jam Estimasi</label>
                                        <div class="estimate-time-picker-wrapper position-relative">
                                            <div class="input-group input-group-sm" id="estimate_time_display_group" style="cursor: pointer;">
                                                <span class="input-group-text"><i class="ti ti-clock"></i></span>
                                                <input type="text" class="form-control fw-bold" id="estimate_time_display" value="05:00 PM" readonly style="cursor: pointer; font-size: 16px; background: #fff;">
                                            </div>
                                            {{-- Dropdown Time Picker --}}
                                            <div class="estimate-time-dropdown shadow-lg border rounded-3 bg-white p-2 d-none" id="estimate_time_dropdown" style="position: absolute; top: 100%; left: 0; z-index: 1050; margin-top: 4px; width: 230px;">
                                                <div class="d-flex gap-1 align-items-stretch" style="height: 200px;">
                                                    {{-- Hour Column --}}
                                                    <div class="flex-fill text-center position-relative">
                                                        <div class="fw-bold text-muted mb-1" style="font-size: 11px;">JAM</div>
                                                        <div class="time-scroll-col" id="hour_scroll" style="height: 160px; overflow-y: auto; scroll-snap-type: y mandatory;">
                                                            @for($h = 1; $h <= 12; $h++)
                                                            <div class="time-scroll-item py-1 {{ $h == 5 ? 'active' : '' }}" data-value="{{ str_pad($h, 2, '0', STR_PAD_LEFT) }}" style="scroll-snap-align: center; cursor: pointer; font-size: 15px; font-weight: 600; border-radius: 6px;">{{ str_pad($h, 2, '0', STR_PAD_LEFT) }}</div>
                                                            @endfor
                                                        </div>
                                                    </div>
                                                    {{-- Minute Column --}}
                                                    <div class="flex-fill text-center position-relative">
                                                        <div class="fw-bold text-muted mb-1" style="font-size: 11px;">MENIT</div>
                                                        <div class="time-scroll-col" id="minute_scroll" style="height: 160px; overflow-y: auto; scroll-snap-type: y mandatory;">
                                                            @for($m = 0; $m <= 55; $m += 5)
                                                            <div class="time-scroll-item py-1 {{ $m == 0 ? 'active' : '' }}" data-value="{{ str_pad($m, 2, '0', STR_PAD_LEFT) }}" style="scroll-snap-align: center; cursor: pointer; font-size: 15px; font-weight: 600; border-radius: 6px;">{{ str_pad($m, 2, '0', STR_PAD_LEFT) }}</div>
                                                            @endfor
                                                        </div>
                                                    </div>
                                                    {{-- AM/PM Column --}}
                                                    <div class="flex-fill text-center position-relative">
                                                        <div class="fw-bold text-muted mb-1" style="font-size: 11px;">AM/PM</div>
                                                        <div class="time-scroll-col" id="ampm_scroll" style="height: 160px; overflow-y: auto; scroll-snap-type: y mandatory;">
                                                            <div class="time-scroll-item py-1" data-value="AM" style="scroll-snap-align: center; cursor: pointer; font-size: 15px; font-weight: 600; border-radius: 6px;">AM</div>
                                                            <div class="time-scroll-item py-1 active" data-value="PM" style="scroll-snap-align: center; cursor: pointer; font-size: 15px; font-weight: 600; border-radius: 6px;">PM</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="d-flex gap-2 mt-2">
                                                    <button type="button" class="btn btn-sm btn-primary flex-fill fw-bold" id="btn_time_done"><i class="ti ti-check me-1"></i> OK</button>
                                                    <button type="button" class="btn btn-sm btn-outline-secondary flex-fill" id="btn_time_cancel">Batal</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Preview Estimasi --}}
                                    <div class="flex-grow-1" style="min-width: 200px;">
                                        <label class="form-label fw-semibold fs-3 text-muted mb-1">Estimasi Tanggal Selesai</label>
                                        <div class="p-2 border rounded-3 bg-primary-subtle text-primary fw-bold d-flex align-items-center gap-2" style="min-height: 38px;">
                                            <i class="ti ti-calendar-check fs-5"></i>
                                            <span id="estimate_preview">-</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    {{-- ===== BOTTOM ROW: Payment Summary ===== --}}
                    <div class="p-3 border rounded-3 bg-primary-subtle">
                        <div class="row g-3 align-items-end">
                            {{-- Payment Timing --}}
                            <div class="col-12 col-md-6 col-lg-auto">
                                <label class="form-label fw-bold fs-3 text-muted mb-2">Waktu Bayar</label>
                                <div class="btn-group w-100" role="group">
                                    <input type="radio" class="btn-check" name="pay_timing" id="pay_now" value="now" checked>
                                    <label class="btn btn-outline-primary py-2 text-nowrap" for="pay_now">Di Awal</label>
                                    <input type="radio" class="btn-check" name="pay_timing" id="pay_later" value="later">
                                    <label class="btn btn-outline-warning py-2 text-nowrap" for="pay_later">Di Akhir</label>
                                </div>
                            </div>

                            {{-- Subtotal --}}
                            <div class="col-6 col-md-3 col-lg-2">
                                <label class="form-label fw-bold fs-3 text-muted mb-2">Subtotal</label>
                                <div class="input-group">
                                    <span class="input-group-text fw-bold">Rp</span>
                                    <input type="text" class="form-control fw-semibold" id="display_subtotal" value="0" readonly>
                                </div>
                            </div>

                            {{-- Tax Toggle --}}
                            <div class="col-6 col-md-3 col-lg-2">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <label class="form-label fw-bold fs-3 text-muted mb-0">Pajak ({{ config('laundry.tax_percentage', 10) }}%)</label>
                                    <div class="form-check form-switch mb-0">
                                        <input class="form-check-input" type="checkbox" id="tax_toggle" style="cursor: pointer; transform: scale(1.1);">
                                    </div>
                                </div>
                                <div class="input-group">
                                    <span class="input-group-text fw-bold">Rp</span>
                                    <input type="text" class="form-control fw-semibold" id="display_tax" value="0" readonly>
                                </div>
                            </div>

                            <!-- PROMO BOX -->
                            <div class="col-6 col-md-3 col-lg-2">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <label class="form-label fw-bold fs-3 text-muted mb-0">Promo (-)</label>
                                    <div class="form-check form-switch mb-0">
                                        <input class="form-check-input" type="checkbox" id="promo_toggle" name="promo_toggle" style="cursor: pointer; transform: scale(1.1);">
                                    </div>
                                </div>
                                <div class="input-group">
                                    <input type="text" class="form-control fw-semibold" id="promo_input" name="promo_input" placeholder="Rp / % (cth: 5000 / 10%)" disabled>
                                </div>
                            </div> 

                            {{-- Grand Total --}}
                            <div class="col-6 col-md-3 col-lg-2">
                                <label class="form-label fw-bold fs-3 mb-2 text-primary">Grand Total</label>
                                <div class="input-group">
                                    <span class="input-group-text fw-bold bg-primary text-white border-primary">Rp</span>
                                    <input type="text" class="form-control fw-bold text-primary border-primary" id="display_grand_total" value="0" readonly style="background-color: transparent;">
                                </div>
                            </div>

                            {{-- Pay Now Fields --}}
                            <div class="col-12 col-md-4 col-lg-auto pay-now-field">
                                <label class="form-label fw-bold fs-3 mb-2">Metode Pembayaran</label>
                                <div class="btn-group w-100" role="group">
                                    <input type="radio" class="btn-check" name="payment_method" id="method_cash" value="Cash" checked>
                                    <label class="btn btn-outline-success py-2 text-nowrap" for="method_cash">Cash</label>
                                    <input type="radio" class="btn-check" name="payment_method" id="method_qris" value="QRIS">
                                    <label class="btn btn-outline-primary py-2 text-nowrap" for="method_qris">QRIS</label>
                                </div>
                            </div>
                            
                            <div class="col-6 col-md-4 col-lg-3 pay-now-field" id="pay_nominal_container">
                                <label class="form-label fw-bold fs-3 mb-2 text-success">Uang Bayar</label>
                                <div class="input-group">
                                    <span class="input-group-text fw-bold">Rp</span>
                                    <input type="text" class="form-control fw-bold @error('order_pay') is-invalid @enderror" id="display_order_pay" value="{{ old('order_pay') ? number_format(old('order_pay'), 0, ',', '.') : '' }}" placeholder="0">
                                    <input type="hidden" id="order_pay" name="order_pay" value="{{ old('order_pay') }}">
                                    <button class="btn btn-primary px-3 fw-bold" type="button" id="btn_uang_pas">Uang Pas</button>
                                </div>
                                @error('order_pay')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-6 col-md-3 col-lg-2 pay-now-field" id="pay_change_container">
                                <label class="form-label fw-bold fs-3 text-muted mb-2">Kembalian</label>
                                <div class="input-group">
                                    <span class="input-group-text fw-bold">Rp</span>
                                    <input type="text" class="form-control fw-bold text-success" id="display_change" value="0" readonly>
                                </div>
                            </div>

                            {{-- Pay Later Info --}}
                            <div class="col-12 col-lg-4 pay-later-field d-none">
                                <div class="alert alert-warning mb-0 py-2 px-3 fs-3">
                                    <i class="ti ti-info-circle me-1"></i>
                                    <strong>Bayar di Akhir</strong> — Pembayaran dilakukan saat pengambilan laundry.
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Hidden inputs for form submission --}}
                    <input type="hidden" name="id_service" id="hidden_service_id">
                    <input type="hidden" name="qty" id="hidden_qty">
                    <input type="hidden" name="tax_enabled" id="hidden_tax_enabled" value="0">
                    <input type="hidden" name="pay_timing" id="hidden_pay_timing" value="now">
                    <input type="hidden" name="addons_total" id="hidden_addons_total" value="0">
                    <input type="hidden" name="addons_list" id="hidden_addons_list" value="">
                    <input type="hidden" name="order_notes" id="hidden_order_notes" value="">
                    <input type="hidden" name="order_end_date" id="hidden_order_end_date" value="">

                    {{-- ===== Action Buttons ===== --}}
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('transactions.index') }}" class="btn btn-outline-danger px-4">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary px-4" id="btn_submit" disabled>
                            <i class="ti ti-check me-1"></i> Proses Transaksi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
<script src="{{ asset('modernize_v5/modernize-bootstrap/dist/assets/libs/sweetalert2/dist/sweetalert2.all.min.js') }}"></script>
<link rel="stylesheet" href="{{ asset('modernize_v5/modernize-bootstrap/dist/assets/libs/sweetalert2/dist/sweetalert2.min.css') }}">
<style>
    /* Custom Tom Select */
    .ts-control { border-radius: 0.375rem; border-color: var(--bs-border-color); padding: 0.375rem 0.75rem; min-height: 38px; }
    .ts-control.is-invalid { border-color: var(--bs-danger); }
    /* Custom Scroll Time Picker */
    .time-scroll-col::-webkit-scrollbar { width: 3px; }
    .time-scroll-col::-webkit-scrollbar-thumb { background: #ccc; border-radius: 3px; }
    .time-scroll-item {
        padding: 6px 4px;
        transition: all 0.2s ease;
        color: #999;
        user-select: none;
    }
    .time-scroll-item:hover {
        background: #e8f4fd;
        color: #5d87ff;
    }
    .time-scroll-item.active {
        background: #5d87ff;
        color: #fff !important;
        box-shadow: 0 2px 8px rgba(93, 135, 255, 0.3);
    }
    #estimate_days:read-only {
        background-color: #e9ecef;
        cursor: not-allowed;
    }
</style>
<script>
    // Konfigurasi Pajak
    const LAUNDRY_TAX_RATE = {{ config('laundry.tax_rate', 0.10) }};
    const LAUNDRY_TAX_PERCENTAGE = {{ config('laundry.tax_percentage', 10) }};

    document.addEventListener('DOMContentLoaded', function() {
        @if(session('success_order_id'))
            @php
                $phone = session('success_customer_phone') ?? '';
                if (str_starts_with($phone, '0')) {
                    $phone = '62' . substr($phone, 1);
                }
                
                $message = "Halo Bapak/Ibu " . session('success_customer_name') . ",\n\n";
                $message .= "Cucian Anda dengan kode pesanan *" . session('success_order_code') . "* sudah kami terima.\n";
                $message .= "Total tagihan Anda adalah *Rp " . number_format(session('success_order_total'), 0, ',', '.') . "*.\n\n";
                $message .= "Terima kasih telah mempercayakan laundry Anda kepada Jeeves Laundry!";
                
                $waUrl = "https://wa.me/{$phone}?text=" . urlencode($message);
            @endphp
            
            Swal.fire({
                title: 'Transaksi Berhasil!',
                html: `
                    <div class="mb-4">Pesanan <b class="text-primary">{{ session('success_order_code') }}</b> atas nama <b>{{ session('success_customer_name') }}</b> telah disimpan.</div>
                    <div class="d-flex flex-column gap-2">
                        <a href="{{ route('transactions.print', session('success_order_id')) }}" target="_blank" class="btn btn-primary"><i class="ti ti-printer"></i> Cetak Struk</a>
                        <a href="{{ route('transactions.print_label', session('success_order_id')) }}" target="_blank" class="btn btn-warning text-dark"><i class="ti ti-tags"></i> Cetak Label</a>
                        @if(!empty(session('success_customer_phone')))
                            <a href="{{ $waUrl }}" target="_blank" class="btn btn-success"><i class="ti ti-brand-whatsapp"></i> Kirim WA</a>
                        @endif
                    </div>
                `,
                icon: 'success',
                showConfirmButton: true,
                confirmButtonText: '<i class="ti ti-plus"></i> Transaksi Baru',
                confirmButtonColor: '#13deb9',
                allowOutsideClick: true
            });
        @endif

        // === Customer Logic ===
        const customerSelect = document.getElementById('id_customer');
        const newCustomerFields = document.getElementById('new_customer_fields');
        const nameInput = document.getElementById('new_customer_name');
        const phoneInput = document.getElementById('new_customer_phone');
        const addressInput = document.getElementById('new_customer_address');
        const existingCustomerInfo = document.getElementById('existing_customer_info');
        const infoPhone = document.getElementById('info_phone');
        const infoAddress = document.getElementById('info_address');

        function toggleNewCustomerFields() {
            if (customerSelect.value === 'new') {
                newCustomerFields.classList.remove('d-none');
                existingCustomerInfo.classList.add('d-none');
                nameInput.setAttribute('required', 'required');
                phoneInput.setAttribute('required', 'required');
                addressInput.setAttribute('required', 'required');
            } else if (customerSelect.value !== '') {
                newCustomerFields.classList.add('d-none');
                const selectedOption = customerSelect.options[customerSelect.selectedIndex];
                infoPhone.textContent = selectedOption.getAttribute('data-phone') || '-';
                infoAddress.textContent = selectedOption.getAttribute('data-address') || '-';
                existingCustomerInfo.classList.remove('d-none');
                nameInput.removeAttribute('required');
                phoneInput.removeAttribute('required');
                addressInput.removeAttribute('required');
            } else {
                newCustomerFields.classList.add('d-none');
                existingCustomerInfo.classList.add('d-none');
                nameInput.removeAttribute('required');
                phoneInput.removeAttribute('required');
                addressInput.removeAttribute('required');
            }
        }

        customerSelect.addEventListener('change', toggleNewCustomerFields);
        toggleNewCustomerFields();
        
        // Initialize Tom Select for Customer
        if (customerSelect) {
            new TomSelect(customerSelect, {
                create: false,
                sortField: {
                    field: "text",
                    direction: "asc"
                },
                placeholder: 'Ketik Nama / No HP Pelanggan...'
            });
        }
        
        // Real-time validation for new customer phone
        if (phoneInput) {
            phoneInput.addEventListener('input', function() {
                const inputPhone = this.value.trim();
                let phoneExists = false;
                let existingName = '';
                
                // Hapus warning lama jika ada
                const oldWarning = document.getElementById('phone_warning_msg');
                if (oldWarning) oldWarning.remove();
                this.classList.remove('is-invalid');
                if (btnSubmit) btnSubmit.disabled = false;
                
                if (inputPhone.length > 0 && customerSelect.value === 'new') {
                    for (let i = 0; i < customerSelect.options.length; i++) {
                        const opt = customerSelect.options[i];
                        if (opt.value && opt.value !== 'new') {
                            if (opt.getAttribute('data-phone') === inputPhone) {
                                phoneExists = true;
                                existingName = opt.text.split('(')[0].trim();
                                break;
                            }
                        }
                    }
                    
                    if (phoneExists) {
                        this.classList.add('is-invalid');
                        const warning = document.createElement('div');
                        warning.id = 'phone_warning_msg';
                        warning.className = 'invalid-feedback fw-bold';
                        warning.style.display = 'block';
                        warning.innerHTML = `<i class="ti ti-alert-circle"></i> Nomor ini sudah dipakai oleh <b>${existingName}</b>.`;
                        this.parentNode.appendChild(warning);
                        
                        if (btnSubmit) btnSubmit.disabled = true;
                    }
                }
            });
        }

        // === Cart Logic ===
        let cart = []; // { id, name, price, qty }
        const cartBody = document.getElementById('cart_body');
        const cartEmptyRow = document.getElementById('cart_empty_row');
        const cartServiceSelect = document.getElementById('cart_service_select');
        const cartQtyInput = document.getElementById('cart_qty_input');
        const btnAddCart = document.getElementById('btn_add_cart');
        const taxToggle = document.getElementById('tax_toggle');
        const orderPayInput = document.getElementById('order_pay');
        const btnSubmit = document.getElementById('btn_submit');
        const payNowRadio = document.getElementById('pay_now');
        const payLaterRadio = document.getElementById('pay_later');

        function formatRupiah(num) {
            return Math.round(num).toLocaleString('id-ID');
        }

        // Pembulatan ke atas per 0.5 Kg
        // 0.1-0.4 → 0.5 | 0.6-0.9 → 1.0
        function billedQty(qty) {
            return Math.ceil(qty * 2) / 2;
        }

        function renderCart() {
            // Clear existing rows except empty row
            const rows = cartBody.querySelectorAll('tr:not(#cart_empty_row)');
            rows.forEach(r => r.remove());

            if (cart.length === 0) {
                cartEmptyRow.classList.remove('d-none');
                btnSubmit.setAttribute('disabled', 'disabled');
            } else {
                cartEmptyRow.classList.add('d-none');
                btnSubmit.removeAttribute('disabled');

                cart.forEach((item, idx) => {
                    const billed = billedQty(item.qty);
                    const qtyLabel = (item.qty !== billed)
                        ? `${item.qty} <span class="text-muted">&rarr; ${billed}</span> Kg`
                        : `${item.qty} Kg`;
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td class="ps-2 fs-3 fw-semibold">${item.name}</td>
                        <td class="text-end fs-3">Rp ${formatRupiah(item.price)}</td>
                        <td class="text-center fs-3">${qtyLabel}</td>
                        <td class="text-end fs-3 fw-semibold">Rp ${formatRupiah(item.price * billed)}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-outline-danger btn-cart-remove py-0 px-1" data-idx="${idx}">
                                <i class="ti ti-trash fs-4"></i>
                            </button>
                        </td>
                    `;
                    cartBody.insertBefore(tr, cartEmptyRow);
                });
            }

            recalculate();
        }

        // ==================================================
        // LOGIKA PERHITUNGAN TRANSAKSI (FRONTEND)
        // ==================================================
        function recalculate() {
            let subtotal = 0;
            
            // 1. Hitung Total Harga dari Keranjang (Cart)
            // Harga per layanan dikalikan dengan berat yang sudah dibulatkan (per 0.5 Kg)
            cart.forEach(item => {
                subtotal += item.price * billedQty(item.qty);
            });

            // =========================================================================
            // [TANDA: LOGIKA ADD-ONS FRONTEND (MENGHITUNG BIAYA TAMBAHAN)]
            // 2. Hitung Total Biaya Layanan Tambahan (Add-ons)
            // Mengecek semua tombol switch Add-ons yang aktif (checked) dan menjumlahkan harganya
            let addonsTotal = 0;
            let addonsListArray = [];
            document.querySelectorAll('.addon-toggle:checked').forEach(cb => {
                addonsTotal += parseFloat(cb.getAttribute('data-price'));
                addonsListArray.push(cb.getAttribute('data-name'));
            });
            
            // Tambahkan biaya Add-ons ke Subtotal
            subtotal += addonsTotal;
            // =========================================================================

            // 3. Hitung Pajak (Tax)
            // Jika tombol pajak aktif, hitung 10% dari Subtotal. Jika tidak, pajaknya 0.
            const taxEnabled = taxToggle.checked;
            const taxAmount = taxEnabled ? subtotal * LAUNDRY_TAX_RATE : 0;
            
            // =========================================================================
            // [TANDA: LOGIKA PROMO FRONTEND]
            // Menghitung promo berdasarkan input % atau Nominal Rp
            let promoAmount = 0;
            const promoToggleIsChecked = document.getElementById('promo_toggle') ? document.getElementById('promo_toggle').checked : false;
            const promoInput = document.getElementById('promo_input') ? document.getElementById('promo_input').value.trim() : '';
            if (promoToggleIsChecked && promoInput) {
                if (promoInput.includes('%')) {
                    const percent = parseFloat(promoInput.replace('%', ''));
                    if (!isNaN(percent)) {
                        promoAmount = (subtotal + taxAmount) * (percent / 100);
                    }
                } else {
                    promoAmount = parseFloat(promoInput) || 0;
                }
            }
            // =========================================================================

            // 4. Hitung Total Akhir Keseluruhan (Grand Total)
            let grandTotal = subtotal + taxAmount;
            
            // Terapkan promo:
            grandTotal = grandTotal - promoAmount;
            if(grandTotal < 0) grandTotal = 0;

            // Tampilkan hasil perhitungan ke dalam form (format Rupiah)
            document.getElementById('display_subtotal').value = formatRupiah(subtotal);
            document.getElementById('display_tax').value = formatRupiah(taxAmount);
            document.getElementById('display_grand_total').value = formatRupiah(grandTotal);
            
            // =========================================================================
            // [TANDA: LOGIKA ADD-ONS FRONTEND (MENYIMPAN DATA UNTUK DIKIRIM KE BACKEND)]
            // Simpan data kalkulasi ke hidden input untuk dikirim ke Backend
            document.getElementById('hidden_tax_enabled').value = taxEnabled ? '1' : '0';
            document.getElementById('hidden_addons_total').value = addonsTotal;
            document.getElementById('hidden_addons_list').value = addonsListArray.join(', ');
            // =========================================================================

            // 5. Hitung Kembalian Uang Pelanggan
            calculateChange(grandTotal);
        }

        // Jalankan ulang fungsi hitung (recalculate) ketika tombol switch Add-ons ditekan
        document.querySelectorAll('.addon-toggle').forEach(cb => {
            cb.addEventListener('change', recalculate);
        });

        // Event listener jika input promo diubah, otomatis update kalkulasi:
        if (document.getElementById('promo_input')) {
            document.getElementById('promo_input').addEventListener('input', function() {
                this.value = this.value.replace(/[^0-9%]/g, '');
                recalculate();
            });
        }
        
        // Event listener untuk toggle promo:
        const promoToggle = document.getElementById('promo_toggle');
        const promoInputEl = document.getElementById('promo_input');
        if (promoToggle && promoInputEl) {
            promoToggle.addEventListener('change', function() {
                if (this.checked) {
                    promoInputEl.removeAttribute('disabled');
                    promoInputEl.focus();
                } else {
                    promoInputEl.setAttribute('disabled', 'disabled');
                    promoInputEl.value = ''; // kosongkan jika di-disable
                }
                recalculate();
            });
        }

        // ==================================================
        // LOGIKA PERHITUNGAN UANG KEMBALIAN
        // ==================================================
        function calculateChange(grandTotal) {
            if (typeof grandTotal === 'undefined') {
                let subtotal = 0;
                cart.forEach(item => subtotal += item.price * billedQty(item.qty));
                let addonsTotal = parseFloat(document.getElementById('hidden_addons_total').value) || 0;
                subtotal += addonsTotal;
                const taxEnabled = taxToggle.checked;
                const taxAmount = taxEnabled ? subtotal * LAUNDRY_TAX_RATE : 0;
                
                let promoAmount = 0;
                const promoToggleIsChecked = document.getElementById('promo_toggle') ? document.getElementById('promo_toggle').checked : false;
                const promoInput = document.getElementById('promo_input') ? document.getElementById('promo_input').value.trim() : '';
                if (promoToggleIsChecked && promoInput) {
                    if (promoInput.includes('%')) {
                        const percent = parseFloat(promoInput.replace('%', ''));
                        if (!isNaN(percent)) {
                            promoAmount = (subtotal + taxAmount) * (percent / 100);
                        }
                    } else {
                        promoAmount = parseFloat(promoInput) || 0;
                    }
                }
                
                grandTotal = subtotal + taxAmount - promoAmount;
                if(grandTotal < 0) grandTotal = 0;
            }

            // QRIS auto-fill exact amount
            const methodQris = document.getElementById('method_qris');
            if (methodQris && methodQris.checked) {
                orderPayInput.value = grandTotal;
                if(typeof displayOrderPay !== 'undefined') displayOrderPay.value = formatRupiah(grandTotal);
            }


            const pay = parseFloat(orderPayInput.value) || 0;
            const change = pay - grandTotal;
            const changeDisplay = document.getElementById('display_change');

            if (pay === 0) {
                changeDisplay.value = '0';
                changeDisplay.classList.remove('text-danger');
                changeDisplay.classList.add('text-success');
            } else if (change >= 0) {
                changeDisplay.value = formatRupiah(change);
                changeDisplay.classList.remove('text-danger');
                changeDisplay.classList.add('text-success');
            } else {
                changeDisplay.value = 'Kurang ' + formatRupiah(Math.abs(change));
                changeDisplay.classList.remove('text-success');
                changeDisplay.classList.add('text-danger');
            }
        }

        // Uang Pas Button Logic
        const btnUangPas = document.getElementById('btn_uang_pas');
        if (btnUangPas) {
            btnUangPas.addEventListener('click', function() {
                // Calculate current grand total
                let subtotal = 0;
                cart.forEach(item => subtotal += item.price * billedQty(item.qty));
                let addonsTotal = parseFloat(document.getElementById('hidden_addons_total').value) || 0;
                subtotal += addonsTotal;
                const taxEnabled = taxToggle.checked;
                const taxAmount = taxEnabled ? subtotal * LAUNDRY_TAX_RATE : 0;
                
                let promoAmount = 0;
                const promoToggleIsChecked = document.getElementById('promo_toggle') ? document.getElementById('promo_toggle').checked : false;
                const promoInput = document.getElementById('promo_input') ? document.getElementById('promo_input').value.trim() : '';
                if (promoToggleIsChecked && promoInput) {
                    if (promoInput.includes('%')) {
                        const percent = parseFloat(promoInput.replace('%', ''));
                        if (!isNaN(percent)) {
                            promoAmount = (subtotal + taxAmount) * (percent / 100);
                        }
                    } else {
                        promoAmount = parseFloat(promoInput) || 0;
                    }
                }

                let grandTotal = subtotal + taxAmount - promoAmount;
                if(grandTotal < 0) grandTotal = 0;
                
                // Fill the input and recalculate change
                orderPayInput.value = grandTotal;
                if(typeof displayOrderPay !== 'undefined') displayOrderPay.value = formatRupiah(grandTotal);
                calculateChange(grandTotal);
            });
        }

        // Add to cart
        btnAddCart.addEventListener('click', function() {
            const selectedOption = cartServiceSelect.options[cartServiceSelect.selectedIndex];
            if (!cartServiceSelect.value) {
                Swal.fire({ icon: 'warning', title: 'Oops', text: 'Pilih service terlebih dahulu!' });
                return;
            }
            const qty = parseFloat(cartQtyInput.value);
            if (!qty || qty <= 0) {
                Swal.fire({ icon: 'warning', title: 'Oops', text: 'Masukkan jumlah qty yang valid!' });
                return;
            }

            const serviceId = parseInt(cartServiceSelect.value);
            const serviceName = selectedOption.getAttribute('data-name');
            const servicePrice = parseFloat(selectedOption.getAttribute('data-price'));

            // Check if already in cart, if so update qty
            const existingIdx = cart.findIndex(c => c.id === serviceId);
            if (existingIdx >= 0) {
                cart[existingIdx].qty += qty;
            } else {
                cart.push({ id: serviceId, name: serviceName, price: servicePrice, qty: qty });
            }

            // Reset inputs
            cartServiceSelect.value = '';
            cartQtyInput.value = '';
            renderCart();
        });

        // Remove from cart (event delegation)
        cartBody.addEventListener('click', function(e) {
            const btn = e.target.closest('.btn-cart-remove');
            if (btn) {
                const idx = parseInt(btn.getAttribute('data-idx'));
                cart.splice(idx, 1);
                renderCart();
            }
        });

        // Tax toggle
        taxToggle.addEventListener('change', recalculate);

        // Payment input
        const displayOrderPay = document.getElementById('display_order_pay');
        displayOrderPay.addEventListener('input', function() {
            let val = this.value.replace(/[^0-9]/g, '');
            orderPayInput.value = val;
            this.value = val ? formatRupiah(val) : '';
            calculateChange();
        });

        // Payment Method Logic
        const methodCash = document.getElementById('method_cash');
        const methodQris = document.getElementById('method_qris');
        const payNominalContainer = document.getElementById('pay_nominal_container');
        const payChangeContainer = document.getElementById('pay_change_container');
        
        function handlePaymentMethod() {
            if (methodQris && methodQris.checked) {
                calculateChange(); // This will auto-fill exact amount now
                if (payNominalContainer) payNominalContainer.style.display = 'none';
                if (payChangeContainer) payChangeContainer.style.display = 'none';
            } else {
                if (payNominalContainer) payNominalContainer.style.display = 'block';
                if (payChangeContainer) payChangeContainer.style.display = 'block';
            }
        }
        
        if (methodCash && methodQris) {
            methodCash.addEventListener('change', handlePaymentMethod);
            methodQris.addEventListener('change', handlePaymentMethod);
        }

        // Pay timing toggle
        function togglePayTiming() {
            const isPayLater = payLaterRadio.checked;
            document.querySelectorAll('.pay-now-field').forEach(el => {
                el.classList.toggle('d-none', isPayLater);
            });
            document.querySelectorAll('.pay-later-field').forEach(el => {
                el.classList.toggle('d-none', !isPayLater);
            });
            document.getElementById('hidden_pay_timing').value = isPayLater ? 'later' : 'now';
            if (isPayLater) {
                orderPayInput.value = '';
                if(typeof displayOrderPay !== 'undefined') displayOrderPay.value = '';
                orderPayInput.removeAttribute('required');
            }
        }
        payNowRadio.addEventListener('change', togglePayTiming);
        payLaterRadio.addEventListener('change', togglePayTiming);

        // === Form Submission ===
        const form = document.getElementById('form-create-transaction');
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            if (!this.checkValidity()) {
                this.reportValidity();
                return;
            }

            // Validasi Nomor HP agar tidak ganda (1 nama 1 orang) tanpa perlu DB query
            if (customerSelect.value === 'new') {
                const inputPhone = document.getElementById('new_customer_phone').value.trim();
                let phoneExists = false;
                let existingName = '';
                
                // Cek semua option di dropdown pelanggan
                for (let i = 0; i < customerSelect.options.length; i++) {
                    const opt = customerSelect.options[i];
                    if (opt.value && opt.value !== 'new') {
                        if (opt.getAttribute('data-phone') === inputPhone) {
                            phoneExists = true;
                            // Ambil nama dari text option (menghapus nomor HP di dalam kurung)
                            existingName = opt.text.split('(')[0].trim();
                            break;
                        }
                    }
                }
                
                if (phoneExists) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Nomor Sudah Terdaftar!',
                        text: `Nomor HP ${inputPhone} sudah digunakan oleh pelanggan bernama ${existingName}. Silakan pilih dari daftar pelanggan yang sudah ada.`
                    });
                    return;
                }
            }

            if (cart.length === 0) {
                Swal.fire({ icon: 'error', title: 'Cart Kosong', text: 'Tambahkan minimal 1 service ke cart!' });
                return;
            }

            // Since the backend currently expects single service, take the first item
            // Send the billed (ceiling) qty to backend
            document.getElementById('hidden_service_id').value = cart[0].id;
            document.getElementById('hidden_qty').value = billedQty(cart[0].qty);

            // Calculate grand total using billed qty and addons
            let subtotal = 0;
            cart.forEach(item => subtotal += item.price * billedQty(item.qty));
            let addonsTotal = 0;
            let addonsList = [];
            document.querySelectorAll('.addon-toggle:checked').forEach(cb => {
                addonsTotal += parseFloat(cb.getAttribute('data-price'));
                addonsList.push(cb.getAttribute('data-name'));
            });
            subtotal += addonsTotal;
            
            const taxEnabled = taxToggle.checked;
            const taxAmount = taxEnabled ? subtotal * LAUNDRY_TAX_RATE : 0;
            
            let promoAmount = 0;
            const promoToggleIsChecked = document.getElementById('promo_toggle') ? document.getElementById('promo_toggle').checked : false;
            const promoInput = document.getElementById('promo_input') ? document.getElementById('promo_input').value.trim() : '';
            if (promoToggleIsChecked && promoInput) {
                if (promoInput.includes('%')) {
                    const percent = parseFloat(promoInput.replace('%', ''));
                    if (!isNaN(percent)) {
                        promoAmount = (subtotal + taxAmount) * (percent / 100);
                    }
                } else {
                    promoAmount = parseFloat(promoInput) || 0;
                }
            }

            let grandTotal = subtotal + taxAmount - promoAmount;
            if (grandTotal < 0) grandTotal = 0;
            const isPayLater = payLaterRadio.checked;
            const pay = isPayLater ? 0 : (parseFloat(orderPayInput.value) || 0);

            // Set order_pay to 0 for pay later
            if (isPayLater) {
                orderPayInput.value = 0;
                if(typeof displayOrderPay !== 'undefined') displayOrderPay.value = '0';
            }

            if (!isPayLater && pay < grandTotal) {
                Swal.fire({
                    icon: 'error',
                    title: 'Uang Kurang',
                    text: 'Uang bayar tidak boleh kurang dari grand total!'
                });
                return;
            }

            // Build summary
            let customerName = '';
            if (customerSelect.value === 'new') {
                customerName = nameInput.value + ' (Baru)';
            } else {
                customerName = customerSelect.options[customerSelect.selectedIndex].text;
            }

            let cartHtml = '';
            cart.forEach(item => {
                cartHtml += `<tr>
                    <td class="text-start">${item.name}</td>
                    <td class="text-end">${billedQty(item.qty)} Kg</td>
                    <td class="text-end">Rp ${formatRupiah(item.price * billedQty(item.qty))}</td>
                </tr>`;
            });

            let addonsHtml = '';
            if (addonsList.length > 0) {
                addonsHtml = `<p class="mb-1"><strong>Add-ons:</strong> ${addonsList.join(', ')} <span class="text-primary">(+Rp ${formatRupiah(addonsTotal)})</span></p>`;
            }

            const orderNotes = document.getElementById('order_notes').value.trim();
            document.getElementById('hidden_order_notes').value = orderNotes;
            let notesHtml = '';
            if (orderNotes) {
                notesHtml = `<p class="mb-1"><strong>Catatan:</strong> <em>${orderNotes}</em></p>`;
            }

            let promoHtml = '';
            if (promoAmount > 0) {
                promoHtml = `<p class="mb-1 text-danger">Promo: -Rp ${formatRupiah(promoAmount)}</p>`;
            }

            const paymentInfo = isPayLater
                ? `<div class="alert alert-warning py-2 px-3 mb-0 mt-2"><i class="ti ti-clock me-1"></i><strong>Bayar di Akhir</strong> — Pembayaran saat pengambilan</div>`
                : `<p class="mb-1 fw-bold text-dark">Bayar: Rp ${formatRupiah(pay)}</p>
                   <p class="mb-0 text-success fw-bold fs-5">Kembali: Rp ${formatRupiah(pay - grandTotal)}</p>`;

            const summaryHtml = `
                <div class="text-start mt-3 p-3 border rounded bg-light">
                    <p class="mb-2"><strong>Customer:</strong> ${customerName}</p>
                    <table class="table table-sm table-borderless mb-2">
                        <thead><tr><th class="text-start">Service</th><th class="text-end">Qty</th><th class="text-end">Subtotal</th></tr></thead>
                        <tbody>${cartHtml}</tbody>
                    </table>
                    ${addonsHtml}
                    ${notesHtml}
                    <p class="mb-1"><i class="ti ti-calendar-time me-1"></i><strong>Estimasi Selesai:</strong> ${estimatePreview.textContent}</p>
                    <hr class="my-2">
                    <p class="mb-1">Subtotal: Rp ${formatRupiah(subtotal)}</p>
                    ${taxEnabled ? `<p class="mb-1">Tax (${LAUNDRY_TAX_PERCENTAGE}%): Rp ${formatRupiah(taxAmount)}</p>` : ''}
                    ${promoHtml}
                    <p class="mb-1 text-primary fw-bold fs-5">Grand Total: Rp ${formatRupiah(grandTotal)}</p>
                    ${paymentInfo}
                </div>
                <p class="mt-3 mb-0">Apakah data di atas sudah benar?</p>
            `;

            Swal.fire({
                title: 'Konfirmasi Pesanan',
                html: summaryHtml,
                icon: 'info',
                showCancelButton: true,
                confirmButtonColor: '#5d87ff',
                cancelButtonColor: '#fa896b',
                confirmButtonText: 'Ya, Proses!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });

        // ==================================================
        // LOGIKA ESTIMASI SELESAI + CUSTOM TIME PICKER
        // ==================================================
        const estimateDaysInput = document.getElementById('estimate_days');
        const estimatePreview = document.getElementById('estimate_preview');
        const estimateTimeDisplay = document.getElementById('estimate_time_display');
        const estimateTimeDropdown = document.getElementById('estimate_time_dropdown');
        const estimateTimeDisplayGroup = document.getElementById('estimate_time_display_group');
        const hiddenOrderEndDate = document.getElementById('hidden_order_end_date');
        const estimateDaysHint = document.getElementById('estimate_days_hint');

        let selectedHour = '05';
        let selectedMinute = '00';
        let selectedAmPm = 'PM';

        // Helper: Nama hari Indonesia
        const dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];

        function updateEstimatePreview() {
            const days = parseInt(estimateDaysInput.value) || 2;
            const now = new Date();
            const estDate = new Date(now);
            estDate.setDate(estDate.getDate() + days);

            // Convert 12h to 24h for hidden input
            let hour24 = parseInt(selectedHour);
            if (selectedAmPm === 'AM' && hour24 === 12) hour24 = 0;
            if (selectedAmPm === 'PM' && hour24 !== 12) hour24 += 12;

            estDate.setHours(hour24, parseInt(selectedMinute), 0, 0);

            // Format preview: "Rabu, 09-Jul-2026 17:00"
            const dayName = dayNames[estDate.getDay()];
            const dd = String(estDate.getDate()).padStart(2, '0');
            const mmm = monthNames[estDate.getMonth()];
            const yyyy = estDate.getFullYear();
            const hh = String(estDate.getHours()).padStart(2, '0');
            const mm = String(estDate.getMinutes()).padStart(2, '0');

            estimatePreview.textContent = `${dayName}, ${dd}-${mmm}-${yyyy} ${hh}:${mm}`;

            // Format hidden input: "YYYY-MM-DD HH:MM:SS"
            const m = String(estDate.getMonth() + 1).padStart(2, '0');
            hiddenOrderEndDate.value = `${yyyy}-${m}-${dd} ${hh}:${mm}:00`;
        }

        // Estimate days change
        estimateDaysInput.addEventListener('input', updateEstimatePreview);

        // Detect Express add-on toggle
        function checkExpressAddon() {
            let isExpress = false;
            document.querySelectorAll('.addon-toggle').forEach(cb => {
                const name = cb.getAttribute('data-name').toLowerCase();
                if (name.includes('express') && cb.checked) {
                    isExpress = true;
                }
            });

            if (isExpress) {
                estimateDaysInput.value = 1;
                estimateDaysInput.setAttribute('readonly', 'readonly');
                estimateDaysHint.innerHTML = '<i class="ti ti-bolt text-warning"></i> <strong class="text-warning">Express: H+1 (otomatis)</strong>';
            } else {
                if (estimateDaysInput.hasAttribute('readonly')) {
                    estimateDaysInput.value = 2;
                    estimateDaysInput.removeAttribute('readonly');
                    estimateDaysHint.textContent = 'Reguler: 2 hari';
                }
            }
            updateEstimatePreview();
        }

        // Listen to addon toggles for express detection
        document.querySelectorAll('.addon-toggle').forEach(cb => {
            cb.addEventListener('change', checkExpressAddon);
        });

        // === Custom Time Picker Logic ===
        // Open/close dropdown
        estimateTimeDisplayGroup.addEventListener('click', function(e) {
            e.stopPropagation();
            estimateTimeDropdown.classList.toggle('d-none');
            if (!estimateTimeDropdown.classList.contains('d-none')) {
                // Scroll to active items
                scrollToActive('hour_scroll');
                scrollToActive('minute_scroll');
                scrollToActive('ampm_scroll');
            }
        });

        function scrollToActive(colId) {
            const col = document.getElementById(colId);
            const activeItem = col.querySelector('.time-scroll-item.active');
            if (activeItem) {
                col.scrollTop = activeItem.offsetTop - col.offsetTop - (col.clientHeight / 2) + (activeItem.clientHeight / 2);
            }
        }

        // Click on time items
        document.querySelectorAll('.time-scroll-item').forEach(item => {
            item.addEventListener('click', function() {
                const parent = this.parentElement;
                parent.querySelectorAll('.time-scroll-item').forEach(s => s.classList.remove('active'));
                this.classList.add('active');

                const colId = parent.id;
                const val = this.getAttribute('data-value');
                if (colId === 'hour_scroll') selectedHour = val;
                else if (colId === 'minute_scroll') selectedMinute = val;
                else if (colId === 'ampm_scroll') selectedAmPm = val;
            });
        });

        // OK button
        document.getElementById('btn_time_done').addEventListener('click', function() {
            estimateTimeDisplay.value = `${selectedHour}:${selectedMinute} ${selectedAmPm}`;
            estimateTimeDropdown.classList.add('d-none');
            updateEstimatePreview();
        });

        // Cancel button
        document.getElementById('btn_time_cancel').addEventListener('click', function() {
            estimateTimeDropdown.classList.add('d-none');
        });

        // Close on outside click
        document.addEventListener('click', function(e) {
            if (!estimateTimeDropdown.contains(e.target) && !estimateTimeDisplayGroup.contains(e.target)) {
                estimateTimeDropdown.classList.add('d-none');
            }
        });

        // Initial estimation update
        updateEstimatePreview();

        // Initial render
        renderCart();
    });
</script>
@endpush
