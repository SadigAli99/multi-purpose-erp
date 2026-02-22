@extends('layouts.master')

@section('page-title', 'UI elementlər')

@section('content')
    <!-- Page header -->
    <section class="page-header">
        <h1>UI Elementlər</h1>
    </section>

    <!-- Page content -->
    <section class="page-content">

        <!-- Colors -->
        <div class="card mb-3">
            <div class="card-header">
                <h4 class="card-title">Rənglər</h4>
            </div>
            <div class="card-body">
                <div class="color-grid">
                    <div class="color-item">
                        <div class="color-box bg-primary"></div>
                        <span class="color-name">Primary</span>
                        <span class="color-code">#6b4eff</span>
                    </div>
                    <div class="color-item">
                        <div class="color-box bg-success"></div>
                        <span class="color-name">Success</span>
                        <span class="color-code">#22c55e</span>
                    </div>
                    <div class="color-item">
                        <div class="color-box bg-danger"></div>
                        <span class="color-name">Danger</span>
                        <span class="color-code">#ef4444</span>
                    </div>
                    <div class="color-item">
                        <div class="color-box bg-warning"></div>
                        <span class="color-name">Warning</span>
                        <span class="color-code">#f59e0b</span>
                    </div>
                    <div class="color-item">
                        <div class="color-box bg-info"></div>
                        <span class="color-name">Info</span>
                        <span class="color-code">#3b82f6</span>
                    </div>
                    <div class="color-item">
                        <div class="color-box bg-dark"></div>
                        <span class="color-name">Dark</span>
                        <span class="color-code">#2e2e3a</span>
                    </div>
                    <div class="color-item">
                        <div class="color-box bg-muted"></div>
                        <span class="color-name">Muted</span>
                        <span class="color-code">#7a7a9d</span>
                    </div>
                    <div class="color-item">
                        <div class="color-box bg-light"></div>
                        <span class="color-name">Light</span>
                        <span class="color-code">#f6f7fb</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-2 gap-3">

            <!-- Buttons -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Buttonlar</h4>
                </div>
                <div class="card-body">

                    <div class="mb-2">
                        <p class="text-muted mb-1">Solid</p>
                        <div class="btn-group-demo">
                            <button class="btn btn-primary">Primary</button>
                            <button class="btn btn-success">Success</button>
                            <button class="btn btn-danger">Danger</button>
                            <button class="btn btn-warning">Warning</button>
                            <button class="btn btn-info">Info</button>
                            <button class="btn btn-dark">Dark</button>
                        </div>
                    </div>

                    <div class="mb-2">
                        <p class="text-muted mb-1">Outline</p>
                        <div class="btn-group-demo">
                            <button class="btn btn-outline">Default</button>
                            <button class="btn btn-outline-primary">Primary</button>
                            <button class="btn btn-outline-success">Success</button>
                            <button class="btn btn-outline-danger">Danger</button>
                        </div>
                    </div>

                    <div class="mb-2">
                        <p class="text-muted mb-1">Ölçülər</p>
                        <div class="btn-group-demo">
                            <button class="btn btn-primary btn-sm">Kiçik</button>
                            <button class="btn btn-primary">Normal</button>
                            <button class="btn btn-primary btn-lg">Böyük</button>
                        </div>
                    </div>

                    <div class="mb-2">
                        <p class="text-muted mb-1">İkonlu</p>
                        <div class="btn-group-demo">
                            <button class="btn btn-primary">
                                <i data-lucide="plus"></i>
                                <span>Əlavə et</span>
                            </button>
                            <button class="btn btn-success">
                                <i data-lucide="check"></i>
                                <span>Yadda saxla</span>
                            </button>
                            <button class="btn btn-danger">
                                <i data-lucide="trash-2"></i>
                                <span>Sil</span>
                            </button>
                        </div>
                    </div>

                    <div class="mb-2">
                        <p class="text-muted mb-1">Yalnız ikon</p>
                        <div class="btn-group-demo">
                            <button class="btn btn-primary btn-icon">
                                <i data-lucide="plus"></i>
                            </button>
                            <button class="btn btn-outline btn-icon">
                                <i data-lucide="edit-3"></i>
                            </button>
                            <button class="btn btn-danger btn-icon">
                                <i data-lucide="trash-2"></i>
                            </button>
                            <button class="icon-btn">
                                <i data-lucide="more-vertical"></i>
                            </button>
                        </div>
                    </div>

                    <div>
                        <p class="text-muted mb-1">Disabled</p>
                        <div class="btn-group-demo">
                            <button class="btn btn-primary" disabled>Disabled</button>
                            <button class="btn btn-outline" disabled>Disabled</button>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Badges -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Badge-lər</h4>
                </div>
                <div class="card-body">

                    <div class="mb-2">
                        <p class="text-muted mb-1">Solid</p>
                        <div class="badge-group-demo">
                            <span class="badge badge-primary">Primary</span>
                            <span class="badge badge-success">Success</span>
                            <span class="badge badge-danger">Danger</span>
                            <span class="badge badge-warning">Warning</span>
                            <span class="badge badge-info">Info</span>
                            <span class="badge badge-dark">Dark</span>
                        </div>
                    </div>

                    <div class="mb-2">
                        <p class="text-muted mb-1">Soft (default)</p>
                        <div class="badge-group-demo">
                            <span class="badge badge-soft-primary">Primary</span>
                            <span class="badge badge-soft-success">Success</span>
                            <span class="badge badge-soft-danger">Danger</span>
                            <span class="badge badge-soft-warning">Warning</span>
                            <span class="badge badge-soft-info">Info</span>
                        </div>
                    </div>

                    <div class="mb-2">
                        <p class="text-muted mb-1">Dot ilə</p>
                        <div class="badge-group-demo">
                            <span class="badge badge-soft-success">
                                <span class="badge-dot"></span>
                                Aktiv
                            </span>
                            <span class="badge badge-soft-danger">
                                <span class="badge-dot"></span>
                                Deaktiv
                            </span>
                            <span class="badge badge-soft-warning">
                                <span class="badge-dot"></span>
                                Gözləmədə
                            </span>
                        </div>
                    </div>

                    <div>
                        <p class="text-muted mb-1">İkonlu</p>
                        <div class="badge-group-demo">
                            <span class="badge badge-soft-primary">
                                <i data-lucide="user"></i>
                                Admin
                            </span>
                            <span class="badge badge-soft-success">
                                <i data-lucide="check"></i>
                                Təsdiqləndi
                            </span>
                            <span class="badge badge-soft-danger">
                                <i data-lucide="x"></i>
                                Ləğv edildi
                            </span>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Alerts -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Alert-lər</h4>
                </div>
                <div class="card-body">

                    <div class="alert alert-primary">
                        <i data-lucide="info"></i>
                        <div class="alert-content">
                            <strong>Məlumat!</strong> Bu primary alert nümunəsidir.
                        </div>
                    </div>

                    <div class="alert alert-success">
                        <i data-lucide="check-circle"></i>
                        <div class="alert-content">
                            <strong>Uğurlu!</strong> Əməliyyat müvəffəqiyyətlə tamamlandı.
                        </div>
                    </div>

                    <div class="alert alert-danger">
                        <i data-lucide="alert-circle"></i>
                        <div class="alert-content">
                            <strong>Xəta!</strong> Nəsə səhv getdi, yenidən cəhd edin.
                        </div>
                    </div>

                    <div class="alert alert-warning">
                        <i data-lucide="alert-triangle"></i>
                        <div class="alert-content">
                            <strong>Diqqət!</strong> Bu əməliyyat geri qaytarıla bilməz.
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <i data-lucide="info"></i>
                        <div class="alert-content">
                            <strong>İpucu:</strong> Daha çox məlumat üçün sənədlərə baxın.
                        </div>
                        <button class="alert-close">
                            <i data-lucide="x"></i>
                        </button>
                    </div>

                </div>
            </div>

            <!-- Cards -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Card Nümunələri</h4>
                </div>
                <div class="card-body">

                    <div class="mini-card-grid">
                        <div class="card stat-card stat-primary">
                            <h4>Primary</h4>
                            <p class="card-value">1,245</p>
                        </div>

                        <div class="card stat-card stat-success">
                            <h4>Success</h4>
                            <p class="card-value">320</p>
                        </div>

                        <div class="card stat-card stat-warning">
                            <h4>Warning</h4>
                            <p class="card-value">87</p>
                        </div>

                        <div class="card stat-card stat-danger">
                            <h4>Danger</h4>
                            <p class="card-value">12</p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Progress -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Progress Bar</h4>
                </div>
                <div class="card-body">

                    <div class="form-group">
                        <div class="progress-label">
                            <span>Default</span>
                            <span>45%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar" style="width: 45%"></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="progress-label">
                            <span>Success</span>
                            <span>70%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-success" style="width: 70%"></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="progress-label">
                            <span>Warning</span>
                            <span>55%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-warning" style="width: 55%"></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="progress-label">
                            <span>Danger</span>
                            <span>30%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-danger" style="width: 30%"></div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Avatars -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Avatar-lar</h4>
                </div>
                <div class="card-body">

                    <div class="mb-2">
                        <p class="text-muted mb-1">Ölçülər</p>
                        <div class="avatar-group-demo">
                            <div class="avatar avatar-xs">XS</div>
                            <div class="avatar avatar-sm">SM</div>
                            <div class="avatar">MD</div>
                            <div class="avatar avatar-lg">LG</div>
                            <div class="avatar avatar-xl">XL</div>
                        </div>
                    </div>

                    <div class="mb-2">
                        <p class="text-muted mb-1">Rənglər</p>
                        <div class="avatar-group-demo">
                            <div class="avatar avatar-primary">AB</div>
                            <div class="avatar avatar-success">CD</div>
                            <div class="avatar avatar-danger">EF</div>
                            <div class="avatar avatar-warning">GH</div>
                            <div class="avatar avatar-info">IJ</div>
                        </div>
                    </div>

                    <div class="mb-2">
                        <p class="text-muted mb-1">Status ilə</p>
                        <div class="avatar-group-demo">
                            <div class="avatar-wrap">
                                <div class="avatar">AB</div>
                                <span class="avatar-status status-online"></span>
                            </div>
                            <div class="avatar-wrap">
                                <div class="avatar">CD</div>
                                <span class="avatar-status status-offline"></span>
                            </div>
                            <div class="avatar-wrap">
                                <div class="avatar">EF</div>
                                <span class="avatar-status status-busy"></span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <p class="text-muted mb-1">Avatar group</p>
                        <div class="avatar-stack">
                            <div class="avatar">A</div>
                            <div class="avatar">B</div>
                            <div class="avatar">C</div>
                            <div class="avatar">D</div>
                            <div class="avatar avatar-more">+5</div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Tooltips & Dropdowns -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Dropdown</h4>
                </div>
                <div class="card-body">

                    <div class="dropdown-demo-wrap">
                        <div class="dropdown">
                            <button class="btn btn-outline dropdown-toggle" type="button">
                                <span>Dropdown</span>
                                <i data-lucide="chevron-down"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a href="#" class="dropdown-item">
                                    <i data-lucide="user"></i>
                                    Profil
                                </a>
                                <a href="#" class="dropdown-item">
                                    <i data-lucide="settings"></i>
                                    Ayarlar
                                </a>
                                <div class="dropdown-divider"></div>
                                <a href="#" class="dropdown-item text-danger">
                                    <i data-lucide="log-out"></i>
                                    Çıxış
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Typography -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Typography</h4>
                </div>
                <div class="card-body">

                    <h1>Heading 1</h1>
                    <h2>Heading 2</h2>
                    <h3>Heading 3</h3>
                    <h4>Heading 4</h4>
                    <h5>Heading 5</h5>
                    <h6>Heading 6</h6>

                    <p class="mt-2">Normal mətn paraqrafı. Lorem ipsum dolor sit amet, consectetur
                        adipiscing elit.</p>

                    <p class="text-muted">Muted mətn</p>
                    <p class="text-primary">Primary mətn</p>
                    <p class="text-success">Success mətn</p>
                    <p class="text-danger">Danger mətn</p>
                    <p class="text-warning">Warning mətn</p>

                    <p><strong>Bold mətn</strong></p>
                    <p><em>İtalik mətn</em></p>
                    <p><small>Kiçik mətn</small></p>

                </div>
            </div>

        </div>

    </section>
@endsection
