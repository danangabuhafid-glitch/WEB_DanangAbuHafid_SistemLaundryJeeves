@extends('layouts.app')
@section('title', 'Pengambilan')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="position-relative d-flex justify-content-end align-items-center mb-4">
                    <h5 class="card-title fw-bold fs-5 mb-0 position-absolute start-50 translate-middle-x text-primary"><i class="ti ti-package me-1"></i>Pengambilan Laundry</h5>
                    <form action="{{ route('pickups.index') }}" method="GET" class="d-flex" id="form-search-pickup" style="width: 450px;">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white"><i class="ti ti-search text-muted"></i></span>
                            <input type="text" name="search" id="search-input" class="form-control" placeholder="Cari TRX atau Nama..." value="{{ request('search') }}">
                        </div>
                    </form>
                </div>
                <div id="pickup-table-container">
                    @include('transactions.pickups.tables')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<style>
    /* Expand container width specifically for this 3-column layout */
    @media (min-width: 1200px) {
        .container-fluid {
            max-width: 1600px !important;
        }
    }
</style>
<script src="{{ asset('modernize_v5/modernize-bootstrap/dist/assets/libs/sweetalert2/dist/sweetalert2.all.min.js') }}"></script>
<link rel="stylesheet" href="{{ asset('modernize_v5/modernize-bootstrap/dist/assets/libs/sweetalert2/dist/sweetalert2.min.css') }}">
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const csrfToken = '{{ csrf_token() }}';

        function formatRupiah(num) {
            return Math.round(num).toLocaleString('id-ID');
        }

        let currentAjaxUrl = window.location.href;

        function reloadTables() {
            const tableContainer = document.getElementById('pickup-table-container');
            const noCacheUrl = currentAjaxUrl + (currentAjaxUrl.includes('?') ? '&' : '?') + '_t=' + new Date().getTime();
            
            fetch(noCacheUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(res => res.text())
            .then(html => {
                tableContainer.innerHTML = html;
            });
        }

        // 100% ROBUST EVENT DELEGATION
        document.addEventListener('click', function(e) {
            
            // 1. Pagination Clicks
            const pageLink = e.target.closest('.pagination a');
            if (pageLink) {
                e.preventDefault();
                const url = pageLink.getAttribute('href');
                
                fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(response => response.text())
                .then(html => {
                    document.getElementById('pickup-table-container').innerHTML = html;
                    currentAjaxUrl = url; // Simpan URL aktif agar reload otomatis kembali ke page ini
                });
                return;
            }

            // 2. Paid Pickup Clicks
            const paidBtn = e.target.closest('.btn-confirm-pickup-paid');
            if (paidBtn) {
                e.preventDefault();
                const orderCode = paidBtn.getAttribute('data-code');
                const url = paidBtn.getAttribute('data-url');

                Swal.fire({
                    title: 'Konfirmasi Pengambilan?',
                    text: "Tandai pesanan " + orderCode + " sudah diambil?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#5d87ff',
                    cancelButtonColor: '#fa896b',
                    confirmButtonText: 'Ya, Ambil!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch(url, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(res => res.json())
                        .then(data => {
                            if(data.success) {
                                Swal.fire({ icon: 'success', title: 'Berhasil!', text: data.message, timer: 1500, showConfirmButton: false });
                                reloadTables();
                            } else {
                                Swal.fire({ icon: 'error', title: 'Gagal!', text: data.message });
                            }
                        })
                        .catch(err => {
                            Swal.fire({ icon: 'error', title: 'Error', text: 'Terjadi kesalahan sistem.' });
                        });
                    }
                });
                return;
            }

            // 2.5 Finish Early Clicks
            const finishBtn = e.target.closest('.btn-finish-early');
            if (finishBtn) {
                e.preventDefault();
                const orderCode = finishBtn.getAttribute('data-code');
                const url = finishBtn.getAttribute('data-url');

                Swal.fire({
                    title: 'Pindahkan ke Siap Diambil?',
                    text: "Tandai pesanan " + orderCode + " sudah selesai dicuci sekarang?",
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonColor: '#5d87ff',
                    cancelButtonColor: '#fa896b',
                    confirmButtonText: 'Ya, Pindahkan!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch(url, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(res => res.json())
                        .then(data => {
                            if(data.success) {
                                Swal.fire({ icon: 'success', title: 'Berhasil!', text: data.message, timer: 1500, showConfirmButton: false });
                                reloadTables();
                            } else {
                                Swal.fire({ icon: 'error', title: 'Gagal!', text: data.message });
                            }
                        })
                        .catch(err => {
                            Swal.fire({ icon: 'error', title: 'Error', text: 'Terjadi kesalahan sistem.' });
                        });
                    }
                });
                return;
            }

            // 3. Unpaid Pickup Clicks
            const unpaidBtn = e.target.closest('.btn-pickup-unpaid');
            if (unpaidBtn) {
                e.preventDefault();
                const orderId = unpaidBtn.getAttribute('data-id');
                const orderCode = unpaidBtn.getAttribute('data-code');
                const total = parseFloat(unpaidBtn.getAttribute('data-total'));
                const totalFormatted = unpaidBtn.getAttribute('data-total-formatted');
                const url = unpaidBtn.getAttribute('data-url');

                Swal.fire({
                    title: 'Pembayaran & Pengambilan',
                    html: `
                        <div class="text-start">
                            <div class="alert alert-danger py-2 px-3 mb-3">
                                <i class="ti ti-alert-circle me-1"></i>
                                <strong>Belum Bayar!</strong> Order <strong>${orderCode}</strong> belum dibayar.
                            </div>
                            <div class="mb-3 p-3 border rounded bg-light">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Total Tagihan:</span>
                                    <span class="fw-bold text-primary fs-5">${totalFormatted}</span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Metode Pembayaran</label>
                                <div class="btn-group w-100" role="group">
                                    <input type="radio" class="btn-check" name="swal_method" id="swal_cash" value="Cash" checked>
                                    <label class="btn btn-outline-success" for="swal_cash">Cash</label>
                                    <input type="radio" class="btn-check" name="swal_method" id="swal_qris" value="QRIS">
                                    <label class="btn btn-outline-primary" for="swal_qris">QRIS</label>
                                </div>
                            </div>
                            <div class="mb-3" id="swal_pay_container">
                                <label class="form-label fw-semibold">Nominal Pembayaran</label>
                                <div class="input-group">
                                    <span class="input-group-text fw-bold">Rp</span>
                                    <input type="number" id="swal_pay_amount" class="form-control fw-semibold" min="${total}" step="1" placeholder="Masukkan nominal...">
                                    <button class="btn btn-primary" type="button" id="btn-uang-pas">Uang Pas</button>
                                </div>
                            </div>
                            <div class="mb-0" id="swal_change_container">
                                <label class="form-label fw-semibold">Kembalian</label>
                                <div class="input-group">
                                    <span class="input-group-text fw-bold">Rp</span>
                                    <input type="text" id="swal_change" class="form-control fw-bold text-success bg-light" value="0" readonly>
                                </div>
                            </div>
                        </div>
                    `,
                    showCancelButton: true,
                    confirmButtonColor: '#13deb9',
                    cancelButtonColor: '#fa896b',
                    confirmButtonText: '<i class="ti ti-check me-1"></i> Bayar & Ambil',
                    cancelButtonText: 'Batal',
                    didOpen: () => {
                        const payInput = document.getElementById('swal_pay_amount');
                        const changeDisplay = document.getElementById('swal_change');
                        const btnUangPas = document.getElementById('btn-uang-pas');
                        const qrisRadio = document.getElementById('swal_qris');
                        const cashRadio = document.getElementById('swal_cash');
                        const payContainer = document.getElementById('swal_pay_container');
                        const changeContainer = document.getElementById('swal_change_container');

                        const updateChangeDisplay = function() {
                            const pay = parseFloat(payInput.value) || 0;
                            const change = pay - total;
                            if (change >= 0) {
                                changeDisplay.value = formatRupiah(change);
                                changeDisplay.classList.remove('text-danger');
                                changeDisplay.classList.add('text-success');
                            } else {
                                changeDisplay.value = 'Kurang ' + formatRupiah(Math.abs(change));
                                changeDisplay.classList.remove('text-success');
                                changeDisplay.classList.add('text-danger');
                            }
                        };

                        const handleMethodChange = function() {
                            if (qrisRadio.checked) {
                                payInput.value = total;
                                payContainer.style.display = 'none';
                                changeContainer.style.display = 'none';
                                updateChangeDisplay();
                            } else {
                                payContainer.style.display = 'block';
                                changeContainer.style.display = 'block';
                            }
                        };

                        payInput.addEventListener('input', updateChangeDisplay);
                        qrisRadio.addEventListener('change', handleMethodChange);
                        cashRadio.addEventListener('change', handleMethodChange);
                        
                        btnUangPas.addEventListener('click', function() {
                            payInput.value = total;
                            updateChangeDisplay();
                        });

                        payInput.focus();
                    },
                    preConfirm: () => {
                        const pay = parseFloat(document.getElementById('swal_pay_amount').value) || 0;
                        const method = document.querySelector('input[name="swal_method"]:checked')?.value || 'Cash';

                        if (pay < total) {
                            Swal.showValidationMessage('Pembayaran kurang! Minimal Rp ' + formatRupiah(total));
                            return false;
                        }

                        return { pay, method };
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch(url, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: JSON.stringify({
                                pickup_pay: result.value.pay,
                                pickup_payment_method: result.value.method
                            })
                        })
                        .then(res => res.json())
                        .then(data => {
                            if(data.success) {
                                Swal.fire({ icon: 'success', title: 'Berhasil!', text: data.message, timer: 1500, showConfirmButton: false });
                                reloadTables();
                            } else {
                                Swal.fire({ icon: 'error', title: 'Gagal!', text: data.message });
                            }
                        })
                        .catch(err => {
                            Swal.fire({ icon: 'error', title: 'Error', text: 'Terjadi kesalahan jaringan.' });
                        });
                    }
                });
                return;
            }
        });

        // 4. Auto Search on Input with AJAX
        const searchInput = document.getElementById('search-input');
        const searchForm = document.getElementById('form-search-pickup');
        let searchTimeout;

        if (searchInput && searchForm) {
            const val = searchInput.value;
            if (val) {
                searchInput.focus();
                searchInput.setSelectionRange(val.length, val.length);
            }

            searchForm.addEventListener('submit', e => e.preventDefault());

            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    const query = encodeURIComponent(searchInput.value);
                    const url = `${searchForm.action}?search=${query}`;
                    
                    fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(response => response.text())
                    .then(html => {
                        document.getElementById('pickup-table-container').innerHTML = html;
                        currentAjaxUrl = url;
                    });
                }, 500);
            });
        }
    });
</script>
@endpush
