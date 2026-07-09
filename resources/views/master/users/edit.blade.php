@extends('layouts.app')
@section('title', 'Edit Pengguna')
@section('content')
<div class="row">
    <div class="col-12 col-lg-8 mx-auto">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title fw-semibold mb-4">Edit Pengguna</h5>
                <form action="{{ route('master.users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <style>
                        .password-wrapper { position: relative; }
                        .password-wrapper .toggle-password {
                            position: absolute;
                            right: 15px;
                            top: 50%;
                            transform: translateY(-50%);
                            cursor: pointer;
                            color: #6c757d;
                            font-size: 1.2rem;
                        }
                        .strength-meter {
                            height: 6px;
                            background-color: #e9ecef;
                            border-radius: 3px;
                            margin-top: 8px;
                            overflow: hidden;
                        }
                        .strength-meter-fill {
                            height: 100%;
                            width: 0;
                            transition: width 0.4s ease, background-color 0.4s ease;
                        }
                        .password-rules {
                            display: flex;
                            flex-wrap: wrap;
                            gap: 15px;
                            margin-top: 12px;
                            font-size: 13px;
                            font-weight: 600;
                        }
                        .rule-item {
                            display: flex;
                            align-items: center;
                            color: #adb5bd;
                            transition: color 0.3s ease;
                        }
                        .rule-item i {
                            margin-right: 5px;
                            font-size: 16px;
                        }
                        .rule-item.valid { color: #13deb9; }
                        .rule-item.invalid { color: #fa896b; }
                    </style>

                    <div class="mb-3">
                        <label for="password" class="form-label">Kata Sandi (kosongkan untuk mempertahankan yang sekarang)</label>
                        <div class="password-wrapper">
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Masukkan kata sandi baru (opsional)">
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
                        
                        @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                    </div>
                    <div class="mb-3">
                        <label for="id_level" class="form-label">Peran (Level)</label>
                        <select class="form-select @error('id_level') is-invalid @enderror" id="id_level" name="id_level" required>
                            <option value="">Pilih Peran</option>
                            @foreach($levels as $level)
                            <option value="{{ $level->id }}" {{ old('id_level', $user->id_level) == $level->id ? 'selected' : '' }}>{{ $level->level_name }}</option>
                            @endforeach
                        </select>
                        @error('id_level')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Perbarui</button>
                    <a href="{{ route('master.users.index') }}" class="btn btn-outline-secondary ms-2">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');
        const strengthBar = document.getElementById('strengthBar');
        const strengthText = document.getElementById('strengthText');
        
        const rules = {
            length: { regex: /.{8,}/, el: document.getElementById('rule-length') },
            upper: { regex: /[A-Z]/, el: document.getElementById('rule-upper') },
            lower: { regex: /[a-z]/, el: document.getElementById('rule-lower') },
            number: { regex: /[0-9]/, el: document.getElementById('rule-number') },
            special: { regex: /[^A-Za-z0-9]/, el: document.getElementById('rule-special') }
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

            // Update bar and text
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
    });
</script>
@endpush
