@extends('layouts.app')
@section('title', 'Layanan')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="position-relative d-flex justify-content-end align-items-center mb-4">
                    <h5 class="card-title fw-bold fs-5 mb-0 position-absolute start-50 translate-middle-x text-primary"><i class="ti ti-wash-machine me-1"></i>Layanan Laundry</h5>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addServiceModal">Tambah Layanan</button>
                </div>
                <div id="service-table-container">
                    @include('master.services.tables')
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH LAYANAN --}}
<div class="modal fade" id="addServiceModal" tabindex="-1" aria-labelledby="addServiceModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addServiceModalLabel">Tambah Layanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="form-add-service" action="{{ route('master.services.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="service_name" class="form-label">Nama Layanan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="service_name" name="service_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">Harga <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" step="0.01" min="0" class="form-control" id="price" name="price" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="description" name="description" rows="2"></textarea>
                    </div>
                    <div class="mb-2 p-3 bg-light rounded border">
                        <div class="form-check form-switch mb-1">
                            <input class="form-check-input" type="checkbox" id="is_addon" name="is_addon" value="1" style="cursor: pointer; transform: scale(1.1);">
                            <label class="form-check-label fw-semibold" for="is_addon" style="cursor: pointer;">Jadikan sebagai Add-on</label>
                        </div>
                        <small class="text-muted d-block" style="font-size:12px;">Centang ini jika layanan adalah tambahan (misal: Express, Pewangi).</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btn-save-service">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
{{-- MODAL EDIT LAYANAN --}}
<div class="modal fade" id="editServiceModal" tabindex="-1" aria-labelledby="editServiceModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editServiceModalLabel">Edit Layanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="form-edit-service" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_service_name" class="form-label">Nama Layanan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_service_name" name="service_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_price" class="form-label">Harga <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" step="0.01" min="0" class="form-control" id="edit_price" name="price" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_description" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="edit_description" name="description" rows="2"></textarea>
                    </div>
                    <div class="mb-2 p-3 bg-light rounded border">
                        <div class="form-check form-switch mb-1">
                            <input class="form-check-input" type="checkbox" id="edit_is_addon" name="is_addon" value="1" style="cursor: pointer; transform: scale(1.1);">
                            <label class="form-check-label fw-semibold" for="edit_is_addon" style="cursor: pointer;">Jadikan sebagai Add-on</label>
                        </div>
                        <small class="text-muted d-block" style="font-size:12px;">Centang ini jika layanan adalah tambahan (misal: Express, Pewangi).</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btn-update-service">Perbarui</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('modernize_v5/modernize-bootstrap/dist/assets/libs/sweetalert2/dist/sweetalert2.all.min.js') }}"></script>
<link rel="stylesheet" href="{{ asset('modernize_v5/modernize-bootstrap/dist/assets/libs/sweetalert2/dist/sweetalert2.min.css') }}">
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const csrfToken = '{{ csrf_token() }}';
        
        // Add Modal
        const formAddService = document.getElementById('form-add-service');
        const modalAddService = new bootstrap.Modal(document.getElementById('addServiceModal'));
        const btnSave = document.getElementById('btn-save-service');

        // Edit Modal
        const formEditService = document.getElementById('form-edit-service');
        const modalEditService = new bootstrap.Modal(document.getElementById('editServiceModal'));
        const btnUpdate = document.getElementById('btn-update-service');

        function reloadTables() {
            const tableContainer = document.getElementById('service-table-container');
            const url = '{{ route("master.services.index") }}' + '?_t=' + new Date().getTime();
            
            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(res => res.text())
            .then(html => {
                tableContainer.innerHTML = html;
            });
        }

        formAddService.addEventListener('submit', function(e) {
            e.preventDefault();
            btnSave.disabled = true;
            btnSave.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Menyimpan...';

            const formData = new FormData(this);

            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    modalAddService.hide();
                    formAddService.reset();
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

        // Delegate Edit & Delete clicks
        document.addEventListener('click', function(e) {
            // Edit Click
            const btnEdit = e.target.closest('.btn-edit-service');
            if (btnEdit) {
                const id = btnEdit.getAttribute('data-id');
                const name = btnEdit.getAttribute('data-name');
                const price = btnEdit.getAttribute('data-price');
                const desc = btnEdit.getAttribute('data-desc');
                const isAddon = btnEdit.getAttribute('data-addon') === '1';

                document.getElementById('edit_service_name').value = name;
                document.getElementById('edit_price').value = price;
                document.getElementById('edit_description').value = desc;
                document.getElementById('edit_is_addon').checked = isAddon;

                formEditService.action = '{{ url("master/services") }}/' + id;
                modalEditService.show();
            }

            // Delete Click
            const btnDelete = e.target.closest('.btn-delete-service');
            if (btnDelete) {
                const url = btnDelete.getAttribute('data-url');
                const name = btnDelete.getAttribute('data-name');

                Swal.fire({
                    title: 'Hapus Layanan?',
                    text: `Anda yakin ingin menghapus layanan "${name}"?`,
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
                            body: new URLSearchParams({
                                '_method': 'DELETE'
                            })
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
        formEditService.addEventListener('submit', function(e) {
            e.preventDefault();
            btnUpdate.disabled = true;
            btnUpdate.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Menyimpan...';

            const formData = new FormData(this);

            fetch(this.action, {
                method: 'POST', // the form has _method=PUT
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    modalEditService.hide();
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
