<!-- SINGLE CRUD MODAL -->
<div class="modal" id="viewModal">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3 class="modal-title" id="viewModalTitle">Modal</h3>
            <button class="icon-btn" type="button" data-modal-close>
                <i data-lucide="x"></i>
            </button>
        </div>

        <div class="modal-body">
            <div class="crud-view" id="crudView">
                <div class="detail-grid">
                    <div class="detail-item">
                        <div class="detail-label">Başlıq</div>
                        <div class="detail-value" id="name">-</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Qrup</div>
                        <div class="detail-value" id="group_name">-</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Status</div>
                        <div class="detail-value" id="status">-</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal-footer">
            <button class="btn btn-outline" type="button" data-modal-close>Bağla</button>
        </div>
    </div>
</div>
