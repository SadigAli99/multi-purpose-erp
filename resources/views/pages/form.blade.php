@extends('layouts.master')

@section('page-title', 'Form Komponentləri')

@section('content')
    <!-- Page header -->
    <section class="page-header">
        <h1>Form Komponentləri</h1>
    </section>

    <!-- Page content -->
    <section class="page-content">

        <div class="grid grid-2 gap-3">

            <!-- Basic Inputs -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Əsas Inputlar</h4>
                </div>
                <div class="card-body">

                    <div class="form-group">
                        <label class="form-label">Sadə input</label>
                        <input type="text" class="form-control" placeholder="Mətn daxil edin">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Məcburi sahə <span class="required">*</span></label>
                        <input type="text" class="form-control" placeholder="Bu sahə məcburidir">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Disabled</label>
                        <input type="text" class="form-control" placeholder="Deaktiv" disabled>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Readonly</label>
                        <input type="text" class="form-control" value="Dəyişdirilə bilməz" readonly>
                    </div>

                    <div class="form-group">
                        <label class="form-label">İpucu ilə</label>
                        <input type="text" class="form-control" placeholder="Email">
                        <div class="form-hint">Sizinlə əlaqə üçün istifadə ediləcək</div>
                    </div>

                </div>
            </div>

            <!-- Input States -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Validation State-ləri</h4>
                </div>
                <div class="card-body">

                    <div class="form-group has-error">
                        <label class="form-label">Xəta</label>
                        <input type="text" class="form-control" value="Səhv dəyər">
                        <div class="form-error">
                            <i data-lucide="alert-circle"></i>
                            <span>Bu sahə düzgün doldurulmayıb</span>
                        </div>
                    </div>

                    <div class="form-group has-success">
                        <label class="form-label">Uğurlu</label>
                        <input type="text" class="form-control" value="Düzgün dəyər">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Sol ikonlu</label>
                        <div class="form-input-icon icon-left">
                            <i data-lucide="mail" class="input-icon"></i>
                            <input type="email" class="form-control" placeholder="Email">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Şifrə (toggle)</label>
                        <div class="form-input-icon">
                            <input type="password" class="form-control" placeholder="Şifrə">
                            <button type="button" class="input-icon-btn" data-toggle="password">
                                <i data-lucide="eye"></i>
                            </button>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Select & Textarea -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Select & Textarea</h4>
                </div>
                <div class="card-body">

                    <div class="form-group">
                        <label class="form-label">Select</label>
                        <select class="form-select">
                            <option value="" disabled selected>Seçin...</option>
                            <option value="1">Seçim 1</option>
                            <option value="2">Seçim 2</option>
                            <option value="3">Seçim 3</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Textarea</label>
                        <textarea class="form-control" rows="4" placeholder="Mətn yazın..."></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Multi-Select</label>
                        <div class="multi-select-wrap" data-multi-select>
                            <input type="hidden" name="permissions" value="">
                            <div class="multi-select">
                                <input type="text" class="multi-select-input" placeholder="Seçin...">
                            </div>
                            <div class="multi-select-dropdown">
                                <div class="multi-select-option" data-value="create">
                                    <span class="option-check"><i data-lucide="check"></i></span>
                                    <span>Yaratma</span>
                                </div>
                                <div class="multi-select-option" data-value="read">
                                    <span class="option-check"><i data-lucide="check"></i></span>
                                    <span>Oxuma</span>
                                </div>
                                <div class="multi-select-option" data-value="update">
                                    <span class="option-check"><i data-lucide="check"></i></span>
                                    <span>Redaktə</span>
                                </div>
                                <div class="multi-select-option" data-value="delete">
                                    <span class="option-check"><i data-lucide="check"></i></span>
                                    <span>Silmə</span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Checkbox & Radio -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Checkbox & Radio</h4>
                </div>
                <div class="card-body">

                    <div class="form-group">
                        <label class="form-label">Checkbox</label>

                        <label class="form-check">
                            <input type="checkbox" checked>
                            <span class="check-box"><i data-lucide="check"></i></span>
                            <span class="check-label">Seçili</span>
                        </label>

                        <label class="form-check">
                            <input type="checkbox">
                            <span class="check-box"><i data-lucide="check"></i></span>
                            <span class="check-label">Seçilməmiş</span>
                        </label>

                        <label class="form-check">
                            <input type="checkbox" disabled>
                            <span class="check-box"><i data-lucide="check"></i></span>
                            <span class="check-label">Disabled</span>
                        </label>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Radio</label>

                        <label class="form-check">
                            <input type="radio" name="radio1" checked>
                            <span class="radio-box"></span>
                            <span class="check-label">Seçim A</span>
                        </label>

                        <label class="form-check">
                            <input type="radio" name="radio1">
                            <span class="radio-box"></span>
                            <span class="check-label">Seçim B</span>
                        </label>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Toggle Switch</label>

                        <label class="form-switch">
                            <input type="checkbox" checked>
                            <span class="switch-slider"></span>
                            <span class="switch-label">Aktiv</span>
                        </label>

                        <label class="form-switch">
                            <input type="checkbox">
                            <span class="switch-slider"></span>
                            <span class="switch-label">Deaktiv</span>
                        </label>
                    </div>

                </div>
            </div>

            <!-- File Upload -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Fayl Yükləmə</h4>
                </div>
                <div class="card-body">

                    <div class="form-group">
                        <label class="form-label">Şəkil yüklə</label>
                        <div class="file-upload" data-file-upload data-accept="image/*" data-multiple="false">
                            <div class="file-dropzone">
                                <div class="file-dropzone-icon">
                                    <i data-lucide="image"></i>
                                </div>
                                <div class="file-dropzone-text">
                                    Şəkil seçin və ya <span>bura atın</span>
                                </div>
                                <div class="file-dropzone-hint">PNG, JPG (max 2MB)</div>
                                <input type="file" name="avatar" accept="image/*">
                            </div>
                            <div class="file-list"></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Sənəd yüklə</label>
                        <div class="file-upload" data-file-upload data-accept=".pdf,.doc,.docx">
                            <div class="file-dropzone">
                                <div class="file-dropzone-icon">
                                    <i data-lucide="upload-cloud"></i>
                                </div>
                                <div class="file-dropzone-text">
                                    Faylları bura atın və ya <span>seçin</span>
                                </div>
                                <div class="file-dropzone-hint">PDF, DOC (max 10MB)</div>
                                <input type="file" name="documents[]" multiple>
                            </div>
                            <div class="file-list"></div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Form Layout -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Form Layout</h4>
                </div>
                <div class="card-body">

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Ad</label>
                            <input type="text" class="form-control" placeholder="Ad">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Soyad</label>
                            <input type="text" class="form-control" placeholder="Soyad">
                        </div>
                    </div>

                    <div class="form-row form-row-3">
                        <div class="form-group">
                            <label class="form-label">Şəhər</label>
                            <input type="text" class="form-control" placeholder="Şəhər">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Rayon</label>
                            <input type="text" class="form-control" placeholder="Rayon">
                        </div>
                        <div class="form-group">
                            <label class="form-label">İndeks</label>
                            <input type="text" class="form-control" placeholder="İndeks">
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="form-section-title">Əlaqə</div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Telefon</label>
                        <div class="form-input-icon icon-left">
                            <i data-lucide="phone" class="input-icon"></i>
                            <input type="tel" class="form-control" placeholder="+994 XX XXX XX XX">
                        </div>
                    </div>

                    <div class="form-actions">
                        <button class="btn btn-outline" type="button">Ləğv et</button>
                        <button class="btn btn-primary" type="submit">
                            <i data-lucide="check"></i>
                            <span>Yadda saxla</span>
                        </button>
                    </div>

                </div>
            </div>

        </div>

    </section>
@endsection

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('assets/js/charts.js') }}"></script>
@endpush
