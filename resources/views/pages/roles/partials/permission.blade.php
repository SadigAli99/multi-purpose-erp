<div class="modal" id="permissionModal">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3 class="modal-title">İcazə təyin et</h3>
            <button type="button" class="icon-btn" onclick="closeModal(document.getElementById('permissionModal'))">
                <i data-lucide="x"></i>
            </button>
        </div>

        <div class="modal-body">
            <input type="hidden" id="perm_role_id" />

            <div class="form-group">
                <label class="form-label">Hamısı</label>
                <label class="form-switch">
                    <input type="checkbox" id="perm_all">
                    <span class="switch-slider"></span>
                    <span class="switch-label">Select / Unselect all</span>
                </label>
            </div>

            <div id="perm_container" class="perm-grid"></div>
        </div>

        <div class="modal-footer">
            <button class="btn btn-outline" type="button"
                onclick="closeModal(document.getElementById('permissionModal'))">Bağla</button>
            <button class="btn btn-primary" type="button" id="perm_save_btn" onclick="saveRolePermissions()">
                Yadda saxla
            </button>
        </div>
    </div>
</div>
