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
            <button class="btn btn-danger" type="button" id="deleteConfirm" data-action="" onclick="deleteItem(this)">
                <i data-lucide="trash-2"></i>
                <span>Bəli, sil</span>
            </button>
        </div>
    </div>
</div>
