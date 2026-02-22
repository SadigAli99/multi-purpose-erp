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
                <label for="name" class="form-label">Başlıq</label>
                <input type="text" id="name" name="name" class="form-control">
                <div class="form-error">
                    <i data-lucide="alert-circle"></i>
                    <span>Bu sahə düzgün doldurulmayıb</span>
                </div>
            </div>
            <div class="form-group">
                <label for="group_name" class="form-label">Qrup</label>
                <input type="text" id="group_name" name="group_name" class="form-control">
                <div class="form-error">
                    <i data-lucide="alert-circle"></i>
                    <span id="name_error">Bu sahə düzgün doldurulmayıb</span>
                </div>
            </div>
            <div class="form-group">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="1">Aktiv</option>
                    <option value="0">Deaktiv</option>
                </select>
            </div>
        </div>

        <div class="modal-footer">
            <button class="btn btn-primary" id="editItem" data-action="" onclick="editItem(this)">Yadda saxla</button>
            <button class="btn btn-outline" type="button" data-modal-close>Bağla</button>
        </div>
    </div>
</div>
