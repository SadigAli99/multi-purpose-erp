@extends('layouts.master')

@section('page-title', 'Rollar')

@section('content')
    <!-- Page header -->
    <section class="page-header">
        <h1>Rollar</h1>

        <div class="page-actions">
            <a href="{{ route('roles.export') }}?has_export=1&search={{ request('search') }}&status={{ request('status') }}"
                class="btn btn-outline btn-sm" id="exportBtn">
                <i data-lucide="download"></i>
                <span>Export</span>
            </a>
            @can('Role.Create')
                <button type="button" class="btn btn-primary" data-modal-open="createModal">
                    Əlavə et
                </button>
            @endcan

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
                            <input type="text" class="filter-input" id="filterSearch" value="{{ request('search') }}"
                                placeholder="Axtar...">
                        </div>
                    </div>

                    <div class="filter-group">
                        <label class="filter-label">Status</label>
                        <select class="filter-select" id="filterStatus">
                            <option value="">Hamısı</option>
                            <option value="1" {{ request('status') === 1 ? 'selected' : '' }}>Aktiv</option>
                            <option value="0" {{ request('status') === 0 ? 'selected' : '' }}>Deaktiv</option>
                        </select>
                    </div>

                    <div class="filter-actions">
                        <button class="btn btn-primary btn-sm" onclick="filter()" id="applyFilter">
                            <i data-lucide="search"></i>
                        </button>
                        <button class="btn btn-outline btn-sm" onclick="resetFilter()" id="resetFilter">
                            <i data-lucide="x"></i>
                        </button>
                    </div>
                </div>

                <!-- Active filters -->
                <div class="filter-tags" id="filterTags"></div>
            </div>

            <!-- Table -->
            <div class="table-wrap">
                @include('pages.roles.partials.filter')
            </div>


        </div>

    </section>

    @include('pages.roles.partials.create')
    @include('pages.roles.partials.edit')
    @include('pages.roles.partials.view')
    @include('pages.roles.partials.delete')
    @include('pages.roles.partials.permission')
@endsection

@push('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <style>
        .perm-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .perm-group {
            border: 1px solid rgba(0, 0, 0, .08);
            border-radius: 12px;
            padding: 12px;
        }

        .perm-items {
            margin-top: 10px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
    </style>
@endpush

@push('js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
        function resetForm(modal) {
            let inputs = modal.querySelectorAll('input,select');
            inputs.forEach(input => {
                input.value = '';
                input.classList.remove('has-error');
            })
        }
    </script>

    {{-- create js --}}
    <script>
        function createItem() {
            let url = "{{ route('roles.store') }}";
            let name = document.querySelector('#createModal [name="name"]').value;
            let status = document.querySelector('#createModal [name="status"]').value;

            fetch(url, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        '_token': "{{ csrf_token() }}",
                        'name': name,
                        'status': status,
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        resetForm(document.getElementById('createModal'));
                        closeModal(document.getElementById('createModal'));
                        toastr.success(data.message);
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    } else {
                        if (data.errors) {
                            for (let key in data.errors) {
                                document.querySelector(`#createModal [name="${key}"]`).parentElement.classList.add(
                                    'has-error');
                                document.querySelector(`#createModal #${key}_error`).innerText = data.errors[key];
                            }
                        }
                    }
                })
        }
    </script>

    {{-- edit js --}}

    <script>
        function editItem(item) {
            let url = item.getAttribute('data-action');
            let name = document.querySelector('#editModal [name="name"]').value;
            let status = document.querySelector('#editModal [name="status"]').value;

            fetch(url, {
                    method: 'PUT',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        '_token': "{{ csrf_token() }}",
                        'name': name,
                        'status': status,
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        resetForm(document.getElementById('editModal'));
                        closeModal(document.getElementById('editModal'));
                        toastr.success(data.message);
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    } else {
                        if (data.errors) {
                            for (let key in data.errors) {
                                document.querySelector(`#editModal [name="${key}"]`).parentElement.classList.add(
                                    'has-error');
                                document.querySelector(`#editModal #${key}_error`).innerText = data.errors[key];
                            }
                        } else {
                            toastr.error(data.message);
                        }
                    }
                })
        }
    </script>

    {{-- view js --}}

    <script>
        function viewItem(id) {
            let url = "{{ route('roles.show', ['role' => ':id']) }}".replace(':id', id);
            fetch(url)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        let item = data.data;
                        document.querySelector('#crudView #name').innerText = item.name;
                        document.querySelector('#crudView #status').innerHTML =
                            `<span class="badge badge-${item.status == 1 ? "success" : "danger"}" >${item.status == 1 ? 'Aktiv' : 'Deaktiv'}</span>`;

                        document.querySelector('#editModal [name="name"]').value = item.name;
                        document.querySelector('#editModal [name="status"]').value = item.status;

                        document.querySelector('#editItem').setAttribute('data-action',
                            "{{ route('roles.update', ['role' => ':id']) }}".replace(':id', id));

                    }
                })
        }
    </script>

    {{-- delete js --}}

    <script>
        let deletedItems = document.querySelectorAll('.delete-item');
        deletedItems.forEach(item => {
            item.addEventListener('click', function() {
                document.getElementById('deleteConfirm').setAttribute('data-action', item.getAttribute(
                    'data-action'));
            });
        });

        function deleteItem(item) {
            let url = item.getAttribute('data-action');
            fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        '_token': "{{ csrf_token() }}"
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        closeModal(document.getElementById('deleteModal'));
                        toastr.success(data.message);
                        setInterval(() => {
                            window.location.reload();
                        }, 1500);
                    } else {
                        toastr.error(data.message);
                    }
                });
        }
    </script>

    {{-- filter js --}}

    <script>
        let filterTimer = null;

        function filter(page = 1, pushToUrl = true) {
            if (typeof event !== "undefined" && event) event.preventDefault();

            const tableWrap = document.querySelector('.table-wrap');
            const searchEl = document.querySelector('#filterSearch');
            const statusEl = document.querySelector('#filterStatus');

            const search = (searchEl?.value || '').trim();
            const status = (statusEl?.value || '').trim();

            const fetchUrl =
                `{{ route('roles.filter') }}?search=${encodeURIComponent(search)}&status=${encodeURIComponent(status)}&page=${encodeURIComponent(page)}`;

            if (pushToUrl) {
                const current = new URL(window.location.href);
                const exportUrl = new URL(document.getElementById('exportBtn').getAttribute('href'));

                if (search) {
                    current.searchParams.set('search', search);
                    exportUrl.searchParams.set('search', search);
                } else {
                    current.searchParams.delete('search');
                    exportUrl.searchParams.delete('search', search);
                }

                if (status) {
                    current.searchParams.set('status', status);
                    exportUrl.searchParams.set('status', status);
                } else {
                    current.searchParams.delete('status');
                    exportUrl.searchParams.delete('status', status);
                }

                if (Number(page) > 1) {
                    current.searchParams.set('page', page);

                } else {
                    current.searchParams.delete('page');

                }

                history.pushState({}, '', current.toString());

                exportBtn.href = exportUrl.toString();
            }

            tableWrap.innerHTML = `
            <div style="padding:16px; text-align:center;">
                <div style="margin-bottom:8px;">Yüklənir...</div>
                <div style="opacity:.6; font-size:12px;">Zəhmət olmasa gözləyin</div>
            </div>
        `;

            fetch(fetchUrl, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (!data.success) return;

                    if (filterTimer) clearTimeout(filterTimer);

                    filterTimer = setTimeout(() => {
                        tableWrap.innerHTML = data.view;

                        if (window.lucide) {
                            lucide.createIcons();
                        }

                        initTableDropdowns();
                        initModals();
                    }, 1000);
                })
                .catch(() => {
                    tableWrap.innerHTML = `
                    <div style="padding:16px; text-align:center; color:#ef4444;">
                        Xəta baş verdi. Yenidən yoxlayın.
                    </div>
                `;
                });
        }

        function resetFilter() {
            document.querySelector('#filterSearch').value = '';
            document.querySelector('#filterStatus').value = '';
            filter(1, true);
        }

        window.addEventListener('popstate', () => {
            const u = new URL(window.location.href);
            document.querySelector('#filterSearch').value = u.searchParams.get('search') || '';
            document.querySelector('#filterStatus').value = u.searchParams.get('status') || '';
            const page = parseInt(u.searchParams.get('page') || '1', 10);
            filter(page, false);
        });
    </script>

    {{-- assign permission js --}}

    <script>
        async function openPermissionModal(roleId) {
            const modal = document.getElementById('permissionModal');
            document.getElementById('perm_role_id').value = roleId;

            const container = document.getElementById('perm_container');
            container.innerHTML = `
      <div style="grid-column:1/-1; padding:12px; text-align:center; opacity:.7;">
        Yüklənir...
      </div>`;

            // modal aç
            openModal(modal);

            const url = "{{ route('roles.get-permissions', ':id') }}".replace(':id', roleId);

            const res = await fetch(url, {
                headers: {
                    'Accept': 'application/json'
                }
            });
            const json = await res.json();

            if (!json.success) {
                toastr.error('İcazələri yükləmək olmadı');
                return;
            }

            renderPermissionGroups(json.data.grouped, json.data.assigned);

            if (window.lucide) lucide.createIcons();
        }

        function renderPermissionGroups(grouped, assignedIds) {
            const container = document.getElementById('perm_container');
            const assignedSet = new Set((assignedIds || []).map(Number));

            let html = '';

            Object.keys(grouped).forEach(groupName => {
                const perms = grouped[groupName] || [];

                html += `
          <div class="perm-group" data-group="${escapeHtml(groupName)}">
            <label class="form-switch">
              <input type="checkbox" class="perm-group-toggle">
              <span class="switch-slider"></span>
              <span class="switch-label">${escapeHtml(groupName)}</span>
            </label>

            <div class="perm-items">
              ${perms.map(p => `
                        <label class="form-switch">
                          <input type="checkbox" class="perm-item" value="${p.id}" ${assignedSet.has(Number(p.id)) ? 'checked' : ''}>
                          <span class="switch-slider"></span>
                          <span class="switch-label">${escapeHtml(p.name)}</span>
                        </label>
                      `).join('')}
            </div>
          </div>
        `;
            });

            container.innerHTML = html;

            wirePermissionEvents();
            syncAllAndGroups();
        }

        function wirePermissionEvents() {
            // Group toggle => children toggle
            document.querySelectorAll('#perm_container .perm-group').forEach(groupEl => {
                const groupToggle = groupEl.querySelector('.perm-group-toggle');
                const children = groupEl.querySelectorAll('.perm-item');

                groupToggle.addEventListener('change', () => {
                    children.forEach(ch => ch.checked = groupToggle.checked);
                    syncAllAndGroups();
                });

                // Child toggle => group state update
                children.forEach(ch => {
                    ch.addEventListener('change', () => {
                        syncGroup(groupEl);
                        syncAll();
                    });
                });
            });

            // All toggle
            document.getElementById('perm_all').addEventListener('change', (e) => {
                const checked = e.target.checked;
                document.querySelectorAll('#perm_container .perm-group-toggle').forEach(g => g.checked = checked);
                document.querySelectorAll('#perm_container .perm-item').forEach(ch => ch.checked = checked);
                // indeterminate-ləri sıfırla
                document.querySelectorAll('#perm_container .perm-group-toggle').forEach(g => g.indeterminate =
                    false);
            });
        }

        function syncGroup(groupEl) {
            const groupToggle = groupEl.querySelector('.perm-group-toggle');
            const children = Array.from(groupEl.querySelectorAll('.perm-item'));
            const checkedCount = children.filter(x => x.checked).length;

            if (checkedCount === 0) {
                groupToggle.checked = false;
                groupToggle.indeterminate = false;
            } else if (checkedCount === children.length) {
                groupToggle.checked = true;
                groupToggle.indeterminate = false;
            } else {
                groupToggle.checked = false;
                groupToggle.indeterminate = true;
            }
        }

        function syncAll() {
            const all = document.getElementById('perm_all');
            const groups = Array.from(document.querySelectorAll('#perm_container .perm-group-toggle'));

            const allChecked = groups.length && groups.every(g => g.checked && !g.indeterminate);
            const noneChecked = groups.every(g => !g.checked && !g.indeterminate);

            if (allChecked) {
                all.checked = true;
                all.indeterminate = false;
            } else if (noneChecked) {
                all.checked = false;
                all.indeterminate = false;
            } else {
                all.checked = false;
                all.indeterminate = true;
            }
        }

        function syncAllAndGroups() {
            document.querySelectorAll('#perm_container .perm-group').forEach(syncGroup);
            syncAll();
        }

        async function saveRolePermissions() {
            const roleId = document.getElementById('perm_role_id').value;

            const ids = Array.from(document.querySelectorAll('#perm_container .perm-item:checked'))
                .map(x => Number(x.value));

            const url = "{{ route('roles.assign-permissions', ':id') }}".replace(':id', roleId);

            const res = await fetch(url, {
                method: 'PUT',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}",
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({
                    permission_ids: ids
                })
            });

            const json = await res.json().catch(() => null);

            if (!res.ok || !json || !json.success) {
                toastr.error(json?.message || 'Xəta baş verdi');
                return;
            }

            toastr.success(json.message);
            closeModal(document.getElementById('permissionModal'));
        }

        function escapeHtml(str) {
            return String(str ?? '')
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", "&#039;");
        }
    </script>
@endpush
