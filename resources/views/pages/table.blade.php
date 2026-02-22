@extends('layouts.master')

@section('page-title', 'Cədvəllər')

@section('content')
    <!-- Page header -->
    <section class="page-header">
        <h1>İstifadəçilər</h1>

        <div class="page-actions">
            <button class="btn btn-outline btn-sm" id="exportBtn">
                <i data-lucide="download"></i>
                <span>Export</span>
            </button>
            <button class="btn btn-primary" data-modal-open="crudModal" data-mode="create">
                <i data-lucide="plus"></i>
                <span>Əlavə et</span>
            </button>
        </div>
    </section>

    <!-- Page content -->
    <section class="page-content">

        <div class="card">
            <!-- Filter -->
            <div class="table-filter">
                <div class="filter-row">
                    <div class="filter-group filter-search">
                        <label class="filter-label">Axtarış</label>
                        <div class="filter-input-wrap">
                            <i data-lucide="search" class="filter-input-icon"></i>
                            <input type="text" class="filter-input" id="filterSearch" placeholder="Ad, email...">
                        </div>
                    </div>

                    <div class="filter-group">
                        <label class="filter-label">Rol</label>
                        <select class="filter-select" id="filterRole">
                            <option value="">Hamısı</option>
                            <option value="admin">Admin</option>
                            <option value="moderator">Moderator</option>
                            <option value="user">İstifadəçi</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label class="filter-label">Status</label>
                        <select class="filter-select" id="filterStatus">
                            <option value="">Hamısı</option>
                            <option value="active">Aktiv</option>
                            <option value="inactive">Deaktiv</option>
                            <option value="pending">Gözləmədə</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label class="filter-label">Tarixdən</label>
                        <input type="date" class="filter-date" id="filterDateFrom">
                    </div>

                    <div class="filter-group">
                        <label class="filter-label">Tarixə</label>
                        <input type="date" class="filter-date" id="filterDateTo">
                    </div>

                    <div class="filter-actions">
                        <button class="btn btn-primary btn-sm" id="applyFilter">
                            <i data-lucide="search"></i>
                        </button>
                        <button class="btn btn-outline btn-sm" id="resetFilter">
                            <i data-lucide="x"></i>
                        </button>
                    </div>
                </div>

                <!-- Active filters -->
                <div class="filter-tags" id="filterTags"></div>
            </div>

            <!-- Table -->
            <div class="table-wrap">
                <table class="table" id="dataTable">
                    <thead>
                        <tr>
                            <th class="th-check">
                                <input type="checkbox" class="form-checkbox" id="selectAll">
                            </th>
                            <th>#</th>
                            <th>İstifadəçi</th>
                            <th>Rol</th>
                            <th>Status</th>
                            <th>Qeydiyyat</th>
                            <th class="th-actions"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr data-id="1" data-role="admin" data-status="active">
                            <td><input type="checkbox" class="form-checkbox row-check"></td>
                            <td>1</td>
                            <td>
                                <div class="user-cell">
                                    <div class="user-avatar-sm">ƏH</div>
                                    <div class="user-cell-info">
                                        <span class="user-cell-name">Əli Həsənov</span>
                                        <span class="user-cell-email">ali@mail.com</span>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge badge-primary">Admin</span></td>
                            <td><span class="badge badge-success">Aktiv</span></td>
                            <td>12.01.2024</td>
                            <td>
                                <div class="dropdown">
                                    <button class="icon-btn dropdown-toggle" type="button">
                                        <i data-lucide="more-vertical"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <button class="dropdown-item" data-modal-open="crudModal" data-mode="edit"
                                            data-id="1" data-name="Əli Həsənov" data-email="ali@mail.com"
                                            data-role="admin" data-status="active">
                                            <i data-lucide="edit-3"></i>
                                            Redaktə
                                        </button>
                                        <button class="dropdown-item">
                                            <i data-lucide="eye"></i>
                                            Bax
                                        </button>
                                        <button class="dropdown-item text-danger" data-modal-open="deleteModal"
                                            data-id="1" data-name="Əli Həsənov">
                                            <i data-lucide="trash-2"></i>
                                            Sil
                                        </button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr data-id="2" data-role="moderator" data-status="active">
                            <td><input type="checkbox" class="form-checkbox row-check"></td>
                            <td>2</td>
                            <td>
                                <div class="user-cell">
                                    <div class="user-avatar-sm">NM</div>
                                    <div class="user-cell-info">
                                        <span class="user-cell-name">Nigar Məmmədova</span>
                                        <span class="user-cell-email">nigar@mail.com</span>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge badge-primary">Moderator</span></td>
                            <td><span class="badge badge-success">Aktiv</span></td>
                            <td>15.02.2024</td>
                            <td>
                                <div class="dropdown">
                                    <button class="icon-btn dropdown-toggle" type="button">
                                        <i data-lucide="more-vertical"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <button class="dropdown-item" data-modal-open="crudModal" data-mode="edit"
                                            data-id="2" data-name="Nigar Məmmədova" data-email="nigar@mail.com"
                                            data-role="moderator" data-status="active">
                                            <i data-lucide="edit-3"></i>
                                            Redaktə
                                        </button>
                                        <button class="dropdown-item">
                                            <i data-lucide="eye"></i>
                                            Bax
                                        </button>
                                        <button class="dropdown-item text-danger" data-modal-open="deleteModal"
                                            data-id="2" data-name="Nigar Məmmədova">
                                            <i data-lucide="trash-2"></i>
                                            Sil
                                        </button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr data-id="3" data-role="user" data-status="pending">
                            <td><input type="checkbox" class="form-checkbox row-check"></td>
                            <td>3</td>
                            <td>
                                <div class="user-cell">
                                    <div class="user-avatar-sm">TƏ</div>
                                    <div class="user-cell-info">
                                        <span class="user-cell-name">Tural Əliyev</span>
                                        <span class="user-cell-email">tural@mail.com</span>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge badge-primary">İstifadəçi</span></td>
                            <td><span class="badge badge-warning">Gözləmədə</span></td>
                            <td>20.03.2024</td>
                            <td>
                                <div class="dropdown">
                                    <button class="icon-btn dropdown-toggle" type="button">
                                        <i data-lucide="more-vertical"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <button class="dropdown-item" data-modal-open="crudModal" data-mode="edit"
                                            data-id="3" data-name="Tural Əliyev" data-email="tural@mail.com"
                                            data-role="user" data-status="pending">
                                            <i data-lucide="edit-3"></i>
                                            Redaktə
                                        </button>
                                        <button class="dropdown-item">
                                            <i data-lucide="eye"></i>
                                            Bax
                                        </button>
                                        <button class="dropdown-item text-danger" data-modal-open="deleteModal"
                                            data-id="3" data-name="Tural Əliyev">
                                            <i data-lucide="trash-2"></i>
                                            Sil
                                        </button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr data-id="4" data-role="user" data-status="inactive">
                            <td><input type="checkbox" class="form-checkbox row-check"></td>
                            <td>4</td>
                            <td>
                                <div class="user-cell">
                                    <div class="user-avatar-sm">LQ</div>
                                    <div class="user-cell-info">
                                        <span class="user-cell-name">Leyla Quliyeva</span>
                                        <span class="user-cell-email">leyla@mail.com</span>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge badge-primary">İstifadəçi</span></td>
                            <td><span class="badge badge-danger">Deaktiv</span></td>
                            <td>05.04.2024</td>
                            <td>
                                <div class="dropdown">
                                    <button class="icon-btn dropdown-toggle" type="button">
                                        <i data-lucide="more-vertical"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <button class="dropdown-item" data-modal-open="crudModal" data-mode="edit"
                                            data-id="4" data-name="Leyla Quliyeva" data-email="leyla@mail.com"
                                            data-role="user" data-status="inactive">
                                            <i data-lucide="edit-3"></i>
                                            Redaktə
                                        </button>
                                        <button class="dropdown-item">
                                            <i data-lucide="eye"></i>
                                            Bax
                                        </button>
                                        <button class="dropdown-item text-danger" data-modal-open="deleteModal"
                                            data-id="4" data-name="Leyla Quliyeva">
                                            <i data-lucide="trash-2"></i>
                                            Sil
                                        </button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr data-id="5" data-role="user" data-status="active">
                            <td><input type="checkbox" class="form-checkbox row-check"></td>
                            <td>5</td>
                            <td>
                                <div class="user-cell">
                                    <div class="user-avatar-sm">OR</div>
                                    <div class="user-cell-info">
                                        <span class="user-cell-name">Orxan Rəhimov</span>
                                        <span class="user-cell-email">orxan@mail.com</span>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge badge-primary">İstifadəçi</span></td>
                            <td><span class="badge badge-success">Aktiv</span></td>
                            <td>18.05.2024</td>
                            <td>
                                <div class="dropdown">
                                    <button class="icon-btn dropdown-toggle" type="button">
                                        <i data-lucide="more-vertical"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <button class="dropdown-item" data-modal-open="crudModal" data-mode="edit"
                                            data-id="5" data-name="Orxan Rəhimov" data-email="orxan@mail.com"
                                            data-role="user" data-status="active">
                                            <i data-lucide="edit-3"></i>
                                            Redaktə
                                        </button>
                                        <button class="dropdown-item">
                                            <i data-lucide="eye"></i>
                                            Bax
                                        </button>
                                        <button class="dropdown-item text-danger" data-modal-open="deleteModal"
                                            data-id="5" data-name="Orxan Rəhimov">
                                            <i data-lucide="trash-2"></i>
                                            Sil
                                        </button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="table-footer">
                <div class="table-info">
                    Cəmi <strong>24</strong> nəticədən <strong>1-5</strong> göstərilir
                </div>
                <div class="pagination">
                    <button class="pagination-btn" disabled>
                        <i data-lucide="chevron-left"></i>
                    </button>
                    <button class="pagination-btn active">1</button>
                    <button class="pagination-btn">2</button>
                    <button class="pagination-btn">3</button>
                    <button class="pagination-btn">4</button>
                    <button class="pagination-btn">5</button>
                    <button class="pagination-btn">
                        <i data-lucide="chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>

    </section>

    <!-- CREATE/EDIT MODAL -->
    <div class="modal" id="crudModal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h3 class="modal-title" id="crudModalTitle">Əlavə et</h3>
                <button class="icon-btn" type="button" data-modal-close>
                    <i data-lucide="x"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="crudForm">
                    <input type="hidden" name="id" id="formId">

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Ad <span class="required">*</span></label>
                            <input type="text" class="form-control" name="name" id="formName"
                                placeholder="Adı daxil edin">
                            <div class="form-error">
                                <i data-lucide="alert-circle"></i>
                                <span>Ad mütləq daxil edilməlidir</span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Soyad</label>
                            <input type="text" class="form-control" name="surname" id="formSurname"
                                placeholder="Soyadı daxil edin">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email <span class="required">*</span></label>
                        <input type="email" class="form-control" name="email" id="formEmail"
                            placeholder="example@mail.com">
                        <div class="form-error">
                            <i data-lucide="alert-circle"></i>
                            <span>Düzgün email daxil edin</span>
                        </div>
                    </div>

                    <div class="form-group" id="passwordGroup">
                        <label class="form-label">Şifrə <span class="required">*</span></label>
                        <div class="form-input-icon">
                            <input type="password" class="form-control" name="password" id="formPassword"
                                placeholder="Minimum 8 simvol">
                            <button type="button" class="input-icon-btn" data-toggle="password">
                                <i data-lucide="eye"></i>
                            </button>
                        </div>
                        <div class="form-error">
                            <i data-lucide="alert-circle"></i>
                            <span>Şifrə minimum 8 simvol olmalıdır</span>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Rol <span class="required">*</span></label>
                            <select class="form-select" name="role" id="formRole">
                                <option value="" disabled selected>Rol seçin</option>
                                <option value="admin">Admin</option>
                                <option value="moderator">Moderator</option>
                                <option value="user">İstifadəçi</option>
                            </select>
                            <div class="form-error">
                                <i data-lucide="alert-circle"></i>
                                <span>Rol seçmək mütləqdir</span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status" id="formStatus">
                                <option value="active">Aktiv</option>
                                <option value="inactive">Deaktiv</option>
                                <option value="pending">Gözləmədə</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-switch">
                            <input type="checkbox" name="email_verified" id="formEmailVerified">
                            <span class="switch-slider"></span>
                            <span class="switch-label">Email təsdiqlənib</span>
                        </label>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline" type="button" data-modal-close>Ləğv et</button>
                <button class="btn btn-primary" type="button" id="crudSubmit">
                    <i data-lucide="check"></i>
                    <span>Yadda saxla</span>
                </button>
            </div>
        </div>
    </div>

    <!-- DELETE MODAL -->
    <div class="modal" id="deleteModal">
        <div class="modal-dialog modal-sm">
            <div class="modal-header">
                <h3 class="modal-title">Silmə təsdiqi</h3>
                <button class="icon-btn" type="button" data-modal-close>
                    <i data-lucide="x"></i>
                </button>
            </div>
            <div class="modal-body text-center">
                <div class="modal-icon modal-icon-danger">
                    <i data-lucide="trash-2"></i>
                </div>
                <h4>Silmək istədiyinizə əminsiniz?</h4>
                <p class="text-muted"><strong id="deleteItemName"></strong> silinəcək. Bu əməliyyat geri qaytarıla
                    bilməz.</p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline" type="button" data-modal-close>Xeyr</button>
                <button class="btn btn-danger" type="button" id="deleteConfirm">
                    <i data-lucide="trash-2"></i>
                    <span>Bəli, sil</span>
                </button>
            </div>
        </div>
    </div>
@endsection
