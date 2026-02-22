<table class="table" id="dataTable">
    <thead>
        <tr>
            <th class="th-check">
                <input type="checkbox" class="form-checkbox" id="selectAll">
            </th>
            <th>#</th>
            <th>Ad</th>
            <th>Email</th>
            <th>Rol</th>
            <th>Status</th>
            <th>Yaranma tarixi</th>
            <th class="th-actions"></th>
        </tr>
    </thead>
    <tbody>
        @forelse ($users as $user)
            <tr>
                <td><input type="checkbox" class="form-checkbox row-check"></td>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->roles->first()->name ?? ' - ' }}</td>
                <td>
                    @if ($user->status == 1)
                        <span class="badge badge-success">Aktiv</span>
                    @else
                        <span class="badge badge-danger">Deaktiv</span>
                    @endif
                </td>
                <td>{{ $user->created_at->format('d.m.Y') }}</td>
                <td>
                    <div class="dropdown">
                        <button class="icon-btn dropdown-toggle" type="button">
                            <i data-lucide="more-vertical"></i>
                        </button>
                        <div class="dropdown-menu">
                            @can('User.Edit')
                                <button class="dropdown-item" data-modal-open="editModal"
                                    onclick="viewItem({{ $user->id }})">
                                    <i data-lucide="edit-3"></i> Yenilə
                                </button>
                            @endcan
                            <button class="dropdown-item" data-modal-open="viewModal"
                                onclick="viewItem({{ $user->id }})">
                                <i data-lucide="eye"></i> Bax
                            </button>
                            @can('User.Delete')
                                <button class="dropdown-item text-danger delete-item" data-modal-open="deleteModal"
                                    data-action="{{ route('users.destroy', $user->id) }}">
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
        Cəmi <strong>{{ $users->total() }}</strong> nəticədən
        <strong>{{ $users->firstItem() ?? 0 }}-{{ $users->lastItem() ?? 0 }}</strong> göstərilir
    </div>
    @include('components.pagination', ['paginator' => $users])
</div>
