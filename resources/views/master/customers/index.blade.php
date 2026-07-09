@extends('layouts.app')
@section('title', 'Pelanggan')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="position-relative d-flex justify-content-end align-items-center mb-4">
                    <h5 class="card-title fw-bold fs-5 mb-0 position-absolute start-50 translate-middle-x text-primary"><i class="ti ti-user me-1"></i>Pelanggan</h5>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCustomerModal">Tambah Pelanggan</button>
                </div>
                <div id="customer-table-container">
                    @include('master.customers.table')
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH PELANGGAN --}}
<div class="modal fade" id="addCustomerModal" tabindex="-1" aria-labelledby="addCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addCustomerModalLabel">Tambah Pelanggan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="form-add-customer" action="{{ route('master.customers.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="customer_name" class="form-label">Nama Pelanggan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="customer_name" name="customer_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">No. HP <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="phone" name="phone" required>
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Alamat</label>
                        <textarea class="form-control" id="address" name="address" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btn-save-customer">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL EDIT PELANGGAN --}}
<div class="modal fade" id="editCustomerModal" tabindex="-1" aria-labelledby="editCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editCustomerModalLabel">Edit Pelanggan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="form-edit-customer" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_customer_name" class="form-label">Nama Pelanggan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_customer_name" name="customer_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_phone" class="form-label">No. HP <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_phone" name="phone" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_address" class="form-label">Alamat</label>
                        <textarea class="form-control" id="edit_address" name="address" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btn-update-customer">Perbarui</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('modernize_v5/modernize-bootstrap/dist/assets/libs/sweetalert2/dist/sweetalert2.all.min.js') }}"></script>
<link rel="stylesheet" href="{{ asset('modernize_v5/modernize-bootstrap/dist/assets/libs/sweetalert2/dist/sweetalert2.min.css') }}">
@php
    $allCustomers = \App\Models\Customer::select('id', 'customer_name', 'phone')->get();
@endphp
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const csrfToken = '{{ csrf_token() }}';
        
        // Cache all customers for real-time validation without DB
        const allCustomers = @json($allCustomers);
        let currentEditId = null;

        const formAddCustomer = document.getElementById('form-add-customer');
        const modalAddCustomer = new bootstrap.Modal(document.getElementById('addCustomerModal'));
        const btnSave = document.getElementById('btn-save-customer');

        const formEditCustomer = document.getElementById('form-edit-customer');
        const modalEditCustomer = new bootstrap.Modal(document.getElementById('editCustomerModal'));
        const btnUpdate = document.getElementById('btn-update-customer');

        let currentUrl = '{{ route("master.customers.index") }}';

        function reloadTables() {
            const tableContainer = document.getElementById('customer-table-container');
            const url = currentUrl + (currentUrl.includes('?') ? '&' : '?') + '_t=' + new Date().getTime();
            
            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(res => res.text())
            .then(html => {
                tableContainer.innerHTML = html;
            });
        }

        formAddCustomer.addEventListener('submit', function(e) {
            e.preventDefault();
            btnSave.disabled = true;
            btnSave.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Menyimpan...';

            const formData = new FormData(this);

            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    modalAddCustomer.hide();
                    formAddCustomer.reset();
                    Swal.fire({ icon: 'success', title: 'Berhasil!', text: data.message, timer: 1500, showConfirmButton: false });
                    reloadTables();
                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal menyimpan data.' });
                }
            })
            .catch(err => {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Terjadi kesalahan sistem.' });
            })
            .finally(() => {
                btnSave.disabled = false;
                btnSave.textContent = 'Simpan';
            });
        });

        // ==========================================
        // REAL-TIME VALIDATION LOGIC
        // ==========================================
        function validatePhone(inputElement, btnElement, ignoreId = null) {
            const inputPhone = inputElement.value.trim();
            let phoneExists = false;
            let existingName = '';
            
            const oldWarning = document.getElementById(inputElement.id + '_warning');
            if (oldWarning) oldWarning.remove();
            inputElement.classList.remove('is-invalid');
            if (btnElement) btnElement.disabled = false;
            
            if (inputPhone.length > 0) {
                for (let i = 0; i < allCustomers.length; i++) {
                    const c = allCustomers[i];
                    if (c.phone === inputPhone && c.id != ignoreId) {
                        phoneExists = true;
                        existingName = c.customer_name;
                        break;
                    }
                }
                
                if (phoneExists) {
                    inputElement.classList.add('is-invalid');
                    const warning = document.createElement('div');
                    warning.id = inputElement.id + '_warning';
                    warning.className = 'invalid-feedback fw-bold';
                    warning.style.display = 'block';
                    warning.innerHTML = `<i class="ti ti-alert-circle"></i> Nomor ini sudah dipakai oleh <b>${existingName}</b>.`;
                    inputElement.parentNode.appendChild(warning);
                    
                    if (btnElement) btnElement.disabled = true;
                }
            }
        }

        const addPhoneInput = document.getElementById('phone');
        addPhoneInput.addEventListener('input', function() {
            validatePhone(this, btnSave, null);
        });

        const editPhoneInput = document.getElementById('edit_phone');
        editPhoneInput.addEventListener('input', function() {
            validatePhone(this, btnUpdate, currentEditId);
        });
        // ==========================================

        // Event Delegation for Table actions
        document.addEventListener('click', function(e) {
            // Pagination
            const pageLink = e.target.closest('.pagination a');
            if (pageLink) {
                e.preventDefault();
                currentUrl = pageLink.getAttribute('href');
                fetch(currentUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(response => response.text())
                .then(html => {
                    document.getElementById('customer-table-container').innerHTML = html;
                });
                return;
            }

            // Edit
            const btnEdit = e.target.closest('.btn-edit-customer');
            if (btnEdit) {
                const id = btnEdit.getAttribute('data-id');
                const name = btnEdit.getAttribute('data-name');
                const phone = btnEdit.getAttribute('data-phone');
                const address = btnEdit.getAttribute('data-address');
                
                currentEditId = id; // Set ID yang sedang diedit agar tidak tervalidasi nomornya sendiri

                document.getElementById('edit_customer_name').value = name;
                document.getElementById('edit_phone').value = phone;
                document.getElementById('edit_address').value = address;

                formEditCustomer.action = '{{ url("master/customers") }}/' + id;
                modalEditCustomer.show();
            }

            // Delete
            const btnDelete = e.target.closest('.btn-delete-customer');
            if (btnDelete) {
                const url = btnDelete.getAttribute('data-url');
                const name = btnDelete.getAttribute('data-name');

                Swal.fire({
                    title: 'Hapus Pelanggan?',
                    text: `Anda yakin ingin menghapus pelanggan "${name}"?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch(url, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: new URLSearchParams({ '_method': 'DELETE' })
                        })
                        .then(res => res.json())
                        .then(data => {
                            if(data.success) {
                                Swal.fire({ icon: 'success', title: 'Terhapus!', text: data.message, timer: 1500, showConfirmButton: false });
                                reloadTables();
                            } else {
                                Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal menghapus data.' });
                            }
                        })
                        .catch(err => {
                            Swal.fire({ icon: 'error', title: 'Error', text: 'Terjadi kesalahan sistem.' });
                        });
                    }
                });
            }
        });

        // Edit Submit
        formEditCustomer.addEventListener('submit', function(e) {
            e.preventDefault();
            btnUpdate.disabled = true;
            btnUpdate.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Menyimpan...';

            const formData = new FormData(this);

            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    modalEditCustomer.hide();
                    Swal.fire({ icon: 'success', title: 'Berhasil!', text: data.message, timer: 1500, showConfirmButton: false });
                    reloadTables();
                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal memperbarui data.' });
                }
            })
            .catch(err => {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Terjadi kesalahan sistem.' });
            })
            .finally(() => {
                btnUpdate.disabled = false;
                btnUpdate.textContent = 'Perbarui';
            });
        });
    });
</script>
@endpush
