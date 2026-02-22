@extends('layouts.master')

@section('page-title', 'İstifadəçilər')

@section('content')
    <!-- Page header -->
    <section class="page-header">
        <h1>İstifadəçilər</h1>

        <div class="page-actions">
            <a href="{{ route('users.export') }}?has_export=1&search={{ request('search') }}&status={{ request('status') }}"
                class="btn btn-outline btn-sm" id="exportBtn">
                <i data-lucide="download"></i>
                <span>Export</span>
            </a>
            @can('User.Create')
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
                        <label for="filterRole" class="filter-label">Rol</label>
                        <select id="filterRole" class="filter-select">
                            <option value="">Hamısı</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}" {{ request('role_id') == $role->id ? 'selected' : '' }}>
                                    {{ $role->name }}</option>
                            @endforeach
                        </select>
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
                @include('pages.users.partials.filter')
            </div>


        </div>

    </section>

    @include('pages.users.partials.create')
    @include('pages.users.partials.edit')
    @include('pages.users.partials.view')
    @include('pages.users.partials.delete')
@endsection

@push('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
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
            let url = "{{ route('users.store') }}";
            let name = document.querySelector('#createModal [name="name"]').value;
            let email = document.querySelector('#createModal [name="email"]').value;
            let role_id = document.querySelector('#createModal [name="role_id"]').value;
            let password = document.querySelector('#createModal [name="password"]').value;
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
                        'email': email,
                        'role_id': role_id,
                        'status': status,
                        'password': password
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
            let email = document.querySelector('#editModal [name="email"]').value;
            let role_id = document.querySelector('#editModal [name="role_id"]').value;
            let password = document.querySelector('#editModal [name="password"]').value;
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
                        'email': email,
                        'role_id': role_id,
                        'password': password,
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
            let url = "{{ route('users.show', ['user' => ':id']) }}".replace(':id', id);
            fetch(url)
                .then(res => res.json())
                .then(data => {
                    console.log(data);
                    if (data.success) {
                        let item = data.data;
                        document.querySelector('#crudView #name').innerText = item.name;
                        document.querySelector('#crudView #email').innerText = item.email;
                        document.querySelector('#crudView #role').innerText = item.role;
                        document.querySelector('#crudView #status').innerHTML =
                            `<span class="badge badge-${item.status == 1 ? "success" : "danger"}" >${item.status == 1 ? 'Aktiv' : 'Deaktiv'}</span>`;

                        document.querySelector('#editModal [name="name"]').value = item.name;
                        document.querySelector('#editModal [name="email"]').value = item.email;
                        document.querySelector('#editModal [name="role_id"]').value = item.role_id;
                        document.querySelector('#editModal [name="status"]').value = item.status;

                        document.querySelector('#editItem').setAttribute('data-action',
                            "{{ route('users.update', ['user' => ':id']) }}".replace(':id', id));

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
            const roleEl = document.querySelector('#filterRole');

            const search = (searchEl?.value || '').trim();
            const roleId = (roleEl?.value || '').trim();
            const status = (statusEl?.value || '').trim();

            const fetchUrl =
                `{{ route('users.filter') }}?search=${encodeURIComponent(search)}&role_id=${encodeURIComponent(roleId)}&status=${encodeURIComponent(status)}&page=${encodeURIComponent(page)}`;

            if (pushToUrl) {
                const current = new URL(window.location.href);
                const exportUrl = new URL(document.getElementById('exportBtn').getAttribute('href'));

                if (search) {
                    current.searchParams.set('search', search);
                    exportUrl.searchParams.set('search', search);
                } else {
                    current.searchParams.delete('search');
                    exportUrl.searchParams.delete('search');
                }

                if (roleId) {
                    current.searchParams.set('role_id', roleId);
                    exportUrl.searchParams.set('role_id', roleId);
                } else {
                    current.searchParams.delete('role_id');
                    exportUrl.searchParams.delete('role_id');
                }

                if (status) {
                    current.searchParams.set('status', status);
                    exportUrl.searchParams.set('status', status);
                } else {
                    current.searchParams.delete('status');
                    exportUrl.searchParams.delete('status');
                }

                if (Number(page) > 1) {
                    current.searchParams.set('page', page);

                } else {
                    current.searchParams.delete('page');

                }

                history.pushState({}, '', current.toString());

                exportBtn.href = exportUrl.toString();

                updateExportBtn(search, roleId, status);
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
            document.querySelector('#filterRole').value = '';
            document.querySelector('#filterStatus').value = '';
            filter(1, true);
            updateExportBtn('', '', '');
        }

        function updateExportBtn(search, roleId, status) {
            const exportBtn = document.getElementById('exportBtn');
            if (!exportBtn) return;

            const exportUrl = new URL(exportBtn.href);

            if (search) exportUrl.searchParams.set('search', search);
            else exportUrl.searchParams.delete('search');

            if (roleId) exportUrl.searchParams.set('role_id', roleId);
            else exportUrl.searchParams.delete('role_id');

            if (status !== '') exportUrl.searchParams.set('status', status);
            else exportUrl.searchParams.delete('status');

            exportUrl.searchParams.delete('page');

            exportBtn.href = exportUrl.toString();
        }

        window.addEventListener('popstate', () => {
            const u = new URL(window.location.href);
            document.querySelector('#filterSearch').value = u.searchParams.get('search') || '';
            document.querySelector('#filterStatus').value = u.searchParams.get('status') || '';
            const page = parseInt(u.searchParams.get('page') || '1', 10);
            filter(page, false);
        });
    </script>
@endpush
