@extends('layouts.app')
@section('title', 'Pengguna')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="position-relative d-flex justify-content-end align-items-center mb-4">
                    <h5 class="card-title fw-bold fs-5 mb-0 position-absolute start-50 translate-middle-x text-primary"><i class="ti ti-users me-1"></i>Pengguna</h5>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">Tambah Pengguna</button>
                </div>
                <div id="user-table-container">
                    @include('master.users.table')
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH PENGGUNA --}}
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addUserModalLabel">Tambah Pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="form-add-user" action="{{ route('master.users.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                        <div class="password-wrapper">
                            <input type="password" class="form-control" id="password" name="password" required placeholder="Masukkan kata sandi">
                            <i class="ti ti-eye-off toggle-password" id="togglePassword"></i>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span class="text-muted fw-semibold" style="font-size: 13px;">Kekuatan Kata Sandi</span>
                            <span id="strengthText" class="fw-bold" style="font-size: 13px;"></span>
                        </div>
                        <div class="strength-meter">
                            <div class="strength-meter-fill" id="strengthBar"></div>
                        </div>
                        <div class="password-rules">
                            <div class="rule-item" id="rule-length"><i class="ti ti-circle-check"></i> 8 Karakter</div>
                            <div class="rule-item" id="rule-upper"><i class="ti ti-circle-check"></i> A-Z</div>
                            <div class="rule-item" id="rule-lower"><i class="ti ti-circle-check"></i> a-z</div>
                            <div class="rule-item" id="rule-number"><i class="ti ti-circle-check"></i> 123</div>
                            <div class="rule-item" id="rule-special"><i class="ti ti-circle-check"></i> @#$</div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_level" class="form-label">Peran (Role) <span class="text-danger">*</span></label>
                        <select class="form-select" id="id_level" name="id_level" required>
                            <option value="">Pilih Peran...</option>
                            @foreach($levels as $level)
                                <option value="{{ $level->id }}">{{ $level->level_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btn-save-user">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL EDIT PENGGUNA --}}
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editUserModalLabel">Edit Pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="form-edit-user" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label">Nama <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="edit_email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_password" class="form-label">Password <small class="text-muted">(Kosongkan jika tidak ingin mengubah)</small></label>
                        <div class="password-wrapper">
                            <input type="password" class="form-control" id="edit_password" name="password" placeholder="Masukkan kata sandi baru">
                            <i class="ti ti-eye-off toggle-password" id="toggleEditPassword"></i>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span class="text-muted fw-semibold" style="font-size: 13px;">Kekuatan Kata Sandi</span>
                            <span id="editStrengthText" class="fw-bold" style="font-size: 13px;"></span>
                        </div>
                        <div class="strength-meter">
                            <div class="strength-meter-fill" id="editStrengthBar"></div>
                        </div>
                        <div class="password-rules">
                            <div class="rule-item" id="edit-rule-length"><i class="ti ti-circle-check"></i> 8 Karakter</div>
                            <div class="rule-item" id="edit-rule-upper"><i class="ti ti-circle-check"></i> A-Z</div>
                            <div class="rule-item" id="edit-rule-lower"><i class="ti ti-circle-check"></i> a-z</div>
                            <div class="rule-item" id="edit-rule-number"><i class="ti ti-circle-check"></i> 123</div>
                            <div class="rule-item" id="edit-rule-special"><i class="ti ti-circle-check"></i> @#$</div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_password_confirmation" class="form-label">Konfirmasi Password</label>
                        <input type="password" class="form-control" id="edit_password_confirmation" name="password_confirmation">
                    </div>
                    <div class="mb-3">
                        <label for="edit_id_level" class="form-label">Peran (Role) <span class="text-danger">*</span></label>
                        <select class="form-select" id="edit_id_level" name="id_level" required>
                            <option value="">Pilih Peran...</option>
                            @foreach($levels as $level)
                                <option value="{{ $level->id }}">{{ $level->level_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btn-update-user">Perbarui</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<style>
    .password-wrapper { position: relative; }
    .password-wrapper .toggle-password { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #6c757d; font-size: 1.2rem; }
    .strength-meter { height: 6px; background-color: #e9ecef; border-radius: 3px; margin-top: 8px; overflow: hidden; }
    .strength-meter-fill { height: 100%; width: 0; transition: width 0.4s ease, background-color 0.4s ease; }
    .password-rules { display: flex; flex-wrap: wrap; gap: 15px; margin-top: 12px; font-size: 13px; font-weight: 600; }
    .rule-item { display: flex; align-items: center; color: #adb5bd; transition: color 0.3s ease; }
    .rule-item i { margin-right: 5px; font-size: 16px; }
    .rule-item.valid { color: #13deb9; }
    .rule-item.invalid { color: #fa896b; }
</style>
<script src="{{ asset('modernize_v5/modernize-bootstrap/dist/assets/libs/sweetalert2/dist/sweetalert2.all.min.js') }}"></script>
<link rel="stylesheet" href="{{ asset('modernize_v5/modernize-bootstrap/dist/assets/libs/sweetalert2/dist/sweetalert2.min.css') }}">
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const csrfToken = '{{ csrf_token() }}';
        
        // --- Password Strength Logic ---
        function initPasswordStrength(inputId, toggleId, barId, textId, rulePrefix) {
            const passwordInput = document.getElementById(inputId);
            const togglePassword = document.getElementById(toggleId);
            const strengthBar = document.getElementById(barId);
            const strengthText = document.getElementById(textId);
            
            if(!passwordInput) return;

            const rules = {
                length: { regex: /.{8,}/, el: document.getElementById(rulePrefix + 'length') },
                upper: { regex: /[A-Z]/, el: document.getElementById(rulePrefix + 'upper') },
                lower: { regex: /[a-z]/, el: document.getElementById(rulePrefix + 'lower') },
                number: { regex: /[0-9]/, el: document.getElementById(rulePrefix + 'number') },
                special: { regex: /[^A-Za-z0-9]/, el: document.getElementById(rulePrefix + 'special') }
            };

            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                this.classList.toggle('ti-eye');
                this.classList.toggle('ti-eye-off');
            });

            passwordInput.addEventListener('input', function() {
                const val = this.value;
                let passedCount = 0;

                for (const key in rules) {
                    const isValid = rules[key].regex.test(val);
                    if (isValid) {
                        rules[key].el.classList.add('valid');
                        rules[key].el.classList.remove('invalid');
                        rules[key].el.querySelector('i').classList.replace('ti-circle-check', 'ti-circle-check-filled');
                        passedCount++;
                    } else {
                        rules[key].el.classList.remove('valid');
                        if (val.length > 0) rules[key].el.classList.add('invalid');
                        else rules[key].el.classList.remove('invalid');
                        rules[key].el.querySelector('i').classList.replace('ti-circle-check-filled', 'ti-circle-check');
                    }
                }

                if (val.length === 0) {
                    strengthBar.style.width = '0%';
                    strengthBar.style.backgroundColor = 'transparent';
                    strengthText.textContent = '';
                } else if (passedCount <= 2) {
                    strengthBar.style.width = '33%';
                    strengthBar.style.backgroundColor = '#fa896b';
                    strengthText.textContent = 'Lemah';
                    strengthText.style.color = '#fa896b';
                } else if (passedCount <= 4) {
                    strengthBar.style.width = '66%';
                    strengthBar.style.backgroundColor = '#ffae1f';
                    strengthText.textContent = 'Bagus';
                    strengthText.style.color = '#ffae1f';
                } else {
                    strengthBar.style.width = '100%';
                    strengthBar.style.backgroundColor = '#13deb9';
                    strengthText.textContent = 'Kuat';
                    strengthText.style.color = '#13deb9';
                }
            });
        }

        // Initialize for Add Modal
        initPasswordStrength('password', 'togglePassword', 'strengthBar', 'strengthText', 'rule-');
        
        // Initialize for Edit Modal
        initPasswordStrength('edit_password', 'toggleEditPassword', 'editStrengthBar', 'editStrengthText', 'edit-rule-');
        // -------------------------------
        
        const formAddUser = document.getElementById('form-add-user');
        const modalAddUser = new bootstrap.Modal(document.getElementById('addUserModal'));
        const btnSave = document.getElementById('btn-save-user');

        const formEditUser = document.getElementById('form-edit-user');
        const modalEditUser = new bootstrap.Modal(document.getElementById('editUserModal'));
        const btnUpdate = document.getElementById('btn-update-user');

        let currentUrl = '{{ route("master.users.index") }}';

        function reloadTables() {
            const tableContainer = document.getElementById('user-table-container');
            const url = currentUrl + (currentUrl.includes('?') ? '&' : '?') + '_t=' + new Date().getTime();
            
            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(res => res.text())
            .then(html => {
                tableContainer.innerHTML = html;
            });
        }

        formAddUser.addEventListener('submit', function(e) {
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
                    modalAddUser.hide();
                    formAddUser.reset();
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
                    document.getElementById('user-table-container').innerHTML = html;
                });
                return;
            }

            // Edit
            const btnEdit = e.target.closest('.btn-edit-user');
            if (btnEdit) {
                const id = btnEdit.getAttribute('data-id');
                const name = btnEdit.getAttribute('data-name');
                const email = btnEdit.getAttribute('data-email');
                const id_level = btnEdit.getAttribute('data-level');

                document.getElementById('edit_name').value = name;
                document.getElementById('edit_email').value = email;
                document.getElementById('edit_id_level').value = id_level;
                document.getElementById('edit_password').value = '';
                document.getElementById('edit_password_confirmation').value = '';

                // Reset strength bar
                const editStrengthBar = document.getElementById('editStrengthBar');
                const editStrengthText = document.getElementById('editStrengthText');
                if(editStrengthBar) {
                    editStrengthBar.style.width = '0%';
                    editStrengthBar.style.backgroundColor = 'transparent';
                    editStrengthText.textContent = '';
                }

                formEditUser.action = '{{ url("master/users") }}/' + id;
                modalEditUser.show();
            }

            // Delete
            const btnDelete = e.target.closest('.btn-delete-user');
            if (btnDelete) {
                const url = btnDelete.getAttribute('data-url');
                const name = btnDelete.getAttribute('data-name');

                Swal.fire({
                    title: 'Hapus Pengguna?',
                    text: `Anda yakin ingin menghapus pengguna "${name}"?`,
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
        formEditUser.addEventListener('submit', function(e) {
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
                    modalEditUser.hide();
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
