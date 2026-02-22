@extends('layouts.master')

@section('page-title', 'İcazələr')

@section('content')
    <!-- Page header -->
    <section class="page-header">
        <h1>İcazələr</h1>

        <div class="page-actions">
            <a href="{{ route('permissions.export') }}?has_export=1&search={{ request('search') }}&status={{ request('status') }}"
                class="btn btn-outline btn-sm" id="exportBtn">
                <i data-lucide="download"></i>
                <span>Export</span>
            </a>
            @can('Permission.Create')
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
                @include('pages.permissions.partials.filter')
            </div>


        </div>

    </section>

    @include('pages.permissions.partials.create')
    @include('pages.permissions.partials.edit')
    @include('pages.permissions.partials.view')
    @include('pages.permissions.partials.delete')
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
            let url = "{{ route('permissions.store') }}";
            let name = document.querySelector('#createModal [name="name"]').value;
            let group_name = document.querySelector('#createModal [name="group_name"]').value;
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
                        'group_name': group_name,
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
            let group_name = document.querySelector('#editModal [name="group_name"]').value;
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
                        'group_name': group_name,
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
            let url = "{{ route('permissions.show', ['permission' => ':id']) }}".replace(':id', id);
            fetch(url)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        let item = data.data;
                        document.querySelector('#crudView #name').innerText = item.name;
                        document.querySelector('#crudView #group_name').innerText = item.group_name;
                        document.querySelector('#crudView #status').innerHTML =
                            `<span class="badge badge-${item.status == 1 ? "success" : "danger"}" >${item.status == 1 ? 'Aktiv' : 'Deaktiv'}</span>`;

                        document.querySelector('#editModal [name="name"]').value = item.name;
                        document.querySelector('#editModal [name="group_name"]').value = item.group_name;
                        document.querySelector('#editModal [name="status"]').value = item.status;

                        document.querySelector('#editItem').setAttribute('data-action',
                            "{{ route('permissions.update', ['permission' => ':id']) }}".replace(':id', id));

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
                `{{ route('permissions.filter') }}?search=${encodeURIComponent(search)}&status=${encodeURIComponent(status)}&page=${encodeURIComponent(page)}`;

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

                updateExportBtn(search, status);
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
            updateExportBtn('', '');
        }

        function updateExportBtn(search, status) {
            const exportBtn = document.getElementById('exportBtn');
            if (!exportBtn) return;

            const exportUrl = new URL(exportBtn.href);

            if (search) exportUrl.searchParams.set('search', search);
            else exportUrl.searchParams.delete('search');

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
