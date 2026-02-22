<!-- SINGLE CRUD MODAL -->
<div class="modal" id="editModal">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3 class="modal-title" id="editModalTitle">Modal</h3>
            <button class="icon-btn" type="button" data-modal-close>
                <i data-lucide="x"></i>
            </button>
        </div>

        <div class="modal-body">
            <div class="form-group">
                <label for="name" class="form-label">Ad</label>
                <input type="text" id="name" name="name" class="form-control">
                <div class="form-error">
                    <i data-lucide="alert-circle"></i>
                    <span id="name_error">Bu sahə düzgün doldurulmayıb</span>
                </div>
            </div>
            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input type="text" id="email" name="email" class="form-control">
                <div class="form-error">
                    <i data-lucide="alert-circle"></i>
                    <span id="email_error">Bu sahə düzgün doldurulmayıb</span>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Rol</label>
                <select class="form-select" name="role_id">
                    <option value="">Seçin</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                    @endforeach
                </select>
                <div class="form-error">
                    <i data-lucide="alert-circle"></i>
                    <span id="role_id_error">Bu sahə düzgün doldurulmayıb</span>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Şifrə</label>
                <div class="form-input-icon">
                    <input type="password" name="password" class="form-control" placeholder="Şifrə">
                    <button type="button" class="input-icon-btn" data-toggle="password">
                        <i data-lucide="eye"></i>
                    </button>
                </div>
                <div class="form-error">
                    <i data-lucide="alert-circle"></i>
                    <span id="email_error">Bu sahə düzgün doldurulmayıb</span>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select class="form-select" name="status">
                    <option value="1">Aktiv</option>
                    <option value="0">Deaktiv</option>
                </select>
                <div class="form-error">
                    <i data-lucide="alert-circle"></i>
                    <span id="status_error">Bu sahə düzgün doldurulmayıb</span>
                </div>
            </div>
        </div>

        <div class="modal-footer">
            <button class="btn btn-primary" id="editItem" data-action="" onclick="editItem(this)">Yadda saxla</button>
            <button class="btn btn-outline" type="button" data-modal-close>Bağla</button>
        </div>
    </div>
</div>
