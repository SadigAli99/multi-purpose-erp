<table class="table" id="dataTable">
    <thead>
        <tr>
            <th class="th-check">
                <input type="checkbox" class="form-checkbox" id="selectAll">
            </th>
            <th>#</th>
            <th>Ad</th>
            <th>Qrup</th>
            <th>Status</th>
            <th>Yaranma tarixi</th>
            <th class="th-actions"></th>
        </tr>
    </thead>
    <tbody>
        @forelse ($permissions as $permission)
            <tr>
                <td><input type="checkbox" class="form-checkbox row-check"></td>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $permission->name }}</td>
                <td>{{ $permission->group_name }}</td>
                <td>
                    @if ($permission->status == 1)
                        <span class="badge badge-success">Aktiv</span>
                    @else
                        <span class="badge badge-danger">Deaktiv</span>
                    @endif
                </td>
                <td>{{ $permission->created_at->format('d.m.Y') }}</td>
                <td>
                    <div class="dropdown">
                        <button class="icon-btn dropdown-toggle" type="button">
                            <i data-lucide="more-vertical"></i>
                        </button>
                        <div class="dropdown-menu">
                            @can('Permission.Edit')
                                <button class="dropdown-item" data-modal-open="editModal"
                                    onclick="viewItem({{ $permission->id }})">
                                    <i data-lucide="edit-3"></i> Yenilə
                                </button>
                            @endcan
                            <button class="dropdown-item" data-modal-open="viewModal"
                                onclick="viewItem({{ $permission->id }})">
                                <i data-lucide="eye"></i> Bax
                            </button>
                            @can('Permission.Delete')
                                <button class="dropdown-item text-danger delete-item" data-modal-open="deleteModal"
                                    data-action="{{ route('permissions.destroy', $permission->id) }}">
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
        Cəmi <strong>{{ $permissions->total() }}</strong> nəticədən
        <strong>{{ $permissions->firstItem() ?? 0 }}-{{ $permissions->lastItem() ?? 0 }}</strong> göstərilir
    </div>
    @include('components.pagination', ['paginator' => $permissions])
</div>
