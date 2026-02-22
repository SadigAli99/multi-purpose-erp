@extends('layouts.master')


@section('page-title', 'Profil')

@section('content')
    <!-- Page header -->
    <section class="page-header">
        <h1>Profil Ayarları</h1>
    </section>

    <!-- Page content -->
    <section class="page-content">

        <div class="profile-layout">

            <!-- Profile Sidebar -->
            <div class="profile-sidebar">
                <div class="card">
                    <div class="card-body text-center">

                        <!-- Avatar -->
                        <div class="profile-avatar-wrap">
                            <div class="profile-avatar">
                                <img src="https://ui-avatars.com/api/?name=Admin+User&size=120&background=6b4eff&color=fff"
                                    alt="Avatar" id="avatarPreview">
                            </div>
                            <button class="profile-avatar-edit" type="button" id="avatarEditBtn">
                                <i data-lucide="camera"></i>
                            </button>
                            <input type="file" id="avatarInput" accept="image/*" hidden>
                        </div>

                        <h4 class="profile-name">{{ auth()->user()->name }}</h4>
                        <p class="profile-role">{{ auth()->user()->roles->first()?->name }}</p>

                        <div class="profile-stats">
                            <div class="profile-stat">
                                <span class="stat-value">0</span>
                                <span class="stat-label">Post</span>
                            </div>
                            <div class="profile-stat">
                                <span class="stat-value">0</span>
                                <span class="stat-label">Şərh</span>
                            </div>
                            <div class="profile-stat">
                                <span class="stat-value">{{ now()->diffInDays(auth()->user()->created_at) }}</span>
                                <span class="stat-label">Gün</span>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Profile Nav -->
                <div class="card mt-3">
                    <div class="profile-nav">
                        <a href="#personal" class="profile-nav-item active" data-tab="personal">
                            <i data-lucide="user"></i>
                            <span>Şəxsi məlumatlar</span>
                        </a>
                        <a href="#password" class="profile-nav-item" data-tab="password">
                            <i data-lucide="lock"></i>
                            <span>Şifrə dəyişdir</span>
                        </a>
                        <a href="#notifications" class="profile-nav-item" data-tab="notifications">
                            <i data-lucide="bell"></i>
                            <span>Bildirişlər</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Profile Content -->
            <div class="profile-content">

                <!-- Personal Info Tab -->
                <div class="profile-tab active" id="personal">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Şəxsi Məlumatlar</h4>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('update.profile') }}" id="personalForm" method="POST">
                                @csrf
                                <div class="form-row">
                                    <div class="form-group @error('name') has-error @enderror">
                                        <label class="form-label">Ad <span class="required">*</span></label>
                                        <input type="text" class="form-control" name="name"
                                            value="{{ auth()->user()->name }}" placeholder="Adınız">
                                        @error('name')
                                            <div class="form-error">
                                                <i data-lucide="alert-circle"></i>
                                                <span>{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="form-group @error('name') has-error @enderror">
                                        <label class="form-label">Email <span class="required">*</span></label>
                                        <div class="form-input-icon icon-left">
                                            <i data-lucide="mail" class="input-icon"></i>
                                            <input type="email" class="form-control" name="email"
                                                value="{{ auth()->user()->email }}" placeholder="Email ünvanınız">
                                        </div>
                                        @error('email')
                                            <div class="form-error">
                                                <i data-lucide="alert-circle"></i>
                                                <span>{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>


                                {{-- <div class="form-group">
                                    <label class="form-label">Telefon</label>
                                    <div class="form-input-icon icon-left">
                                        <i data-lucide="phone" class="input-icon"></i>
                                        <input type="tel" class="form-control" name="phone" value="+994 50 123 45 67"
                                            placeholder="+994 XX XXX XX XX">
                                    </div>
                                </div> --}}

                                {{-- <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label">Doğum tarixi</label>
                                        <input type="date" class="form-control" name="birthday" value="1990-05-15">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Cins</label>
                                        <select class="form-select" name="gender">
                                            <option value="">Seçin...</option>
                                            <option value="male" selected>Kişi</option>
                                            <option value="female">Qadın</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Ünvan</label>
                                    <textarea class="form-control" name="address" rows="3" placeholder="Tam ünvanınız">Bakı şəhəri, Nəsimi rayonu</textarea>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Haqqımda</label>
                                    <textarea class="form-control" name="bio" rows="4" placeholder="Özünüz haqqında qısa məlumat">Full-stack developer. 5+ il təcrübə.</textarea>
                                </div> --}}

                                <div class="form-actions">
                                    <button type="button" class="btn btn-outline">Ləğv et</button>
                                    <button type="submit" class="btn btn-primary">
                                        <i data-lucide="check"></i>
                                        <span>Yadda saxla</span>
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>

                <!-- Password Tab -->
                <div class="profile-tab" id="password">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Şifrə Dəyişdir</h4>
                        </div>
                        <div class="card-body">
                            <form id="passwordForm">

                                <div class="form-group">
                                    <label class="form-label">Cari şifrə <span class="required">*</span></label>
                                    <div class="form-input-icon">
                                        <input type="password" class="form-control" name="current_password"
                                            placeholder="Cari şifrənizi daxil edin">
                                        <button type="button" class="input-icon-btn" data-toggle="password">
                                            <i data-lucide="eye"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Yeni şifrə <span class="required">*</span></label>
                                    <div class="form-input-icon">
                                        <input type="password" class="form-control" name="new_password"
                                            placeholder="Yeni şifrənizi daxil edin">
                                        <button type="button" class="input-icon-btn" data-toggle="password">
                                            <i data-lucide="eye"></i>
                                        </button>
                                    </div>
                                    <div class="form-hint">Minimum 8 simvol, ən azı 1 böyük hərf və 1 rəqəm
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Şifrəni təsdiqlə <span class="required">*</span></label>
                                    <div class="form-input-icon">
                                        <input type="password" class="form-control" name="confirm_password"
                                            placeholder="Yeni şifrəni təkrar daxil edin">
                                        <button type="button" class="input-icon-btn" data-toggle="password">
                                            <i data-lucide="eye"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Password Strength -->
                                <div class="password-strength mb-3">
                                    <div class="password-strength-label">
                                        <span>Şifrə gücü:</span>
                                        <span class="strength-text">Orta</span>
                                    </div>
                                    <div class="password-strength-bar">
                                        <div class="strength-fill strength-medium" style="width: 60%">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-actions">
                                    <button type="button" class="btn btn-outline">Ləğv et</button>
                                    <button type="submit" class="btn btn-primary">
                                        <i data-lucide="check"></i>
                                        <span>Şifrəni dəyişdir</span>
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>

                <!-- Notifications Tab -->
                <div class="profile-tab" id="notifications">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Bildiriş Ayarları</h4>
                        </div>
                        <div class="card-body">
                            <form id="notificationsForm">

                                <div class="notification-group">
                                    <div class="notification-group-header">
                                        <h5>Email Bildirişləri</h5>
                                        <p class="text-muted">Email ilə hansı bildirişləri almaq
                                            istəyirsiniz</p>
                                    </div>

                                    <div class="notification-item">
                                        <div class="notification-item-info">
                                            <span class="notification-item-title">Yeni mesajlar</span>
                                            <span class="notification-item-desc">Yeni mesaj gəldikdə email
                                                alın</span>
                                        </div>
                                        <label class="form-switch">
                                            <input type="checkbox" name="email_messages" checked>
                                            <span class="switch-slider"></span>
                                        </label>
                                    </div>

                                    <div class="notification-item">
                                        <div class="notification-item-info">
                                            <span class="notification-item-title">Sifariş
                                                yeniləmələri</span>
                                            <span class="notification-item-desc">Sifariş statusu
                                                dəyişdikdə</span>
                                        </div>
                                        <label class="form-switch">
                                            <input type="checkbox" name="email_orders" checked>
                                            <span class="switch-slider"></span>
                                        </label>
                                    </div>

                                    <div class="notification-item">
                                        <div class="notification-item-info">
                                            <span class="notification-item-title">Marketing</span>
                                            <span class="notification-item-desc">Yeniliklər və
                                                təkliflər</span>
                                        </div>
                                        <label class="form-switch">
                                            <input type="checkbox" name="email_marketing">
                                            <span class="switch-slider"></span>
                                        </label>
                                    </div>
                                </div>

                                <div class="notification-group">
                                    <div class="notification-group-header">
                                        <h5>Push Bildirişləri</h5>
                                        <p class="text-muted">Brauzerdə hansı bildirişləri almaq
                                            istəyirsiniz</p>
                                    </div>

                                    <div class="notification-item">
                                        <div class="notification-item-info">
                                            <span class="notification-item-title">Bütün bildirişlər</span>
                                            <span class="notification-item-desc">Bütün push bildirişlərini
                                                aktivləşdir</span>
                                        </div>
                                        <label class="form-switch">
                                            <input type="checkbox" name="push_all" checked>
                                            <span class="switch-slider"></span>
                                        </label>
                                    </div>

                                    <div class="notification-item">
                                        <div class="notification-item-info">
                                            <span class="notification-item-title">Səs</span>
                                            <span class="notification-item-desc">Bildiriş gəldikdə səs
                                                çıxsın</span>
                                        </div>
                                        <label class="form-switch">
                                            <input type="checkbox" name="push_sound">
                                            <span class="switch-slider"></span>
                                        </label>
                                    </div>
                                </div>

                                <div class="form-actions">
                                    <button type="button" class="btn btn-outline">Ləğv et</button>
                                    <button type="submit" class="btn btn-primary">
                                        <i data-lucide="check"></i>
                                        <span>Yadda saxla</span>
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </section>

    @push('js')
        <script>
            // Profile tabs
            document.querySelectorAll('.profile-nav-item').forEach(item => {
                item.addEventListener('click', function(e) {
                    e.preventDefault();

                    const tabId = this.dataset.tab;

                    // Remove active from all
                    document.querySelectorAll('.profile-nav-item').forEach(i => i.classList.remove('active'));
                    document.querySelectorAll('.profile-tab').forEach(t => t.classList.remove('active'));

                    // Add active to current
                    this.classList.add('active');
                    document.getElementById(tabId).classList.add('active');
                });
            });

            // Avatar change
            document.getElementById('avatarEditBtn').addEventListener('click', function() {
                document.getElementById('avatarInput').click();
            });

            document.getElementById('avatarInput').addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        document.getElementById('avatarPreview').src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Password toggle
            document.querySelectorAll('[data-toggle="password"]').forEach(btn => {
                btn.addEventListener('click', function() {
                    const input = this.closest('.form-input-icon').querySelector('input');
                    const icon = this.querySelector('i');

                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.setAttribute('data-lucide', 'eye-off');
                    } else {
                        input.type = 'password';
                        icon.setAttribute('data-lucide', 'eye');
                    }
                    lucide.createIcons();
                });
            });
        </script>
    @endpush
@endsection
