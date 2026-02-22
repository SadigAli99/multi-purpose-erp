<table class="table" id="dataTable">
    <thead>
        <tr>
            <th class="th-check">
                <input type="checkbox" class="form-checkbox" id="selectAll">
            </th>
            <th>#</th>
            <th>Ad</th>
            <th>Status</th>
            <th>Yaranma tarixi</th>
            <th class="th-actions"></th>
        </tr>
    </thead>
    <tbody>
        @forelse ($roles as $role)
            <tr>
                <td><input type="checkbox" class="form-checkbox row-check"></td>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $role->name }}</td>
                <td>
                    @if ($role->status == 1)
                        <span class="badge badge-success">Aktiv</span>
                    @else
                        <span class="badge badge-danger">Deaktiv</span>
                    @endif
                </td>
                <td>{{ $role->created_at->format('d.m.Y') }}</td>
                <td>
                    <div class="dropdown">
                        <button class="icon-btn dropdown-toggle" type="button">
                            <i data-lucide="more-vertical"></i>
                        </button>
                        <div class="dropdown-menu">
                            @can('Role.AssignPermission')
                                <button class="dropdown-item" data-modal-open="permissionModal"
                                    onclick="openPermissionModal({{ $role->id }})">
                                    <i data-lucide="shield"></i>
                                    İcazə təyin et
                                </button>
                            @endcan
                            @can('Role.Edit')
                                <button class="dropdown-item" data-modal-open="editModal"
                                    onclick="viewItem({{ $role->id }})">
                                    <i data-lucide="edit-3"></i> Yenilə
                                </button>
                            @endcan
                            <button class="dropdown-item" data-modal-open="viewModal"
                                onclick="viewItem({{ $role->id }})">
                                <i data-lucide="eye"></i> Bax
                            </button>
                            @can('Role.Delete')
                                <button class="dropdown-item text-danger delete-item" data-modal-open="deleteModal"
                                    data-action="{{ route('roles.destroy', $role->id) }}">
                                    <i data-lucide="trash-2"></i> Sil
                                </button>
                            @endcan
                        </div>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" style="text-align:center; padding:16px; color: var(--muted);">
                    Məlumat tapılmadı
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<!-- Pagination -->
<div class="table-footer">
    <div class="table-info">
        Cəmi <strong>{{ $roles->total() }}</strong> nəticədən
        <strong>{{ $roles->firstItem() ?? 0 }}-{{ $roles->lastItem() ?? 0 }}</strong> göstərilir
    </div>
    @include('components.pagination', ['paginator' => $roles])
</div>
