<?php

namespace App\Http\Controllers;

use App\Http\Requests\Role\CreateRequest;
use App\Http\Requests\Role\EditRequest;
use App\Http\Requests\Role\PermissionRequest;
use App\Http\Resources\RoleResource;
use App\Repositories\Interfaces\PermissionInterface;
use App\Repositories\Interfaces\RoleInterface;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    protected $roleRepository;
    protected $permissionRepository;
    public function __construct(
        RoleInterface $roleRepository,
        PermissionInterface $permissionRepository,
    ) {
        $this->roleRepository = $roleRepository;
        $this->permissionRepository = $permissionRepository;

        $this->middleware('permission:Role.List')->only(['index', 'filter', 'show', 'export']);
        $this->middleware('permission:Role.Create')->only(['store']);
        $this->middleware('permission:Role.Edit')->only(['update']);
        $this->middleware('permission:Role.Delete')->only(['destroy']);
        $this->middleware('permission:Role.AssignPermission')->only(['get_permission', 'assign_permissions']);
    }

    public function index(Request $request)
    {
        $data = $this->roleRepository->filter($request->all());
        $roles = RoleResource::collection($data);
        return view('pages.roles.index', compact('roles'));
    }

    public function show($id)
    {
        $data = $this->roleRepository->getById($id);
        $role = new RoleResource($data);
        return response()->json([
            'success' => true,
            'data' => $role,
        ]);
    }

    public function store(CreateRequest $request)
    {
        $data = $request->validated();
        $response = $this->roleRepository->create($data);
        return response()->json($response);
    }

    public function update(int $id, EditRequest $request)
    {
        $role = $this->roleRepository->getById($id);
        $data = $request->validated();
        $response = $this->roleRepository->update($role, $data);
        return response()->json($response);
    }

    public function destroy(int $id)
    {
        $role = $this->roleRepository->getById($id);
        $response  = $this->roleRepository->hardDelete($role);
        return response()->json($response);
    }

    public function filter(Request $request)
    {
        $data = $this->roleRepository->filter($request->all());
        $roles = RoleResource::collection($data);
        $view = view('pages.roles.partials.filter', compact('roles'))->render();
        return response()->json([
            'success' => true,
            'view' => $view,
        ]);
    }

    public function export(Request $request)
    {
        return $this->roleRepository->export($request->all());
    }

    public function get_permission(int $id)
    {
        $grouped = $this->permissionRepository->getByGroup();
        $assigned = $this->roleRepository->getPermissions($id);

        return response()->json([
            'success' => true,
            'data' => [
                'grouped' => $grouped,
                'assigned' => $assigned,
            ]
        ]);
    }

    public function assign_permissions(PermissionRequest $request, int $id)
    {
        $data = $request->validated();
        $this->roleRepository->assignPermissions($id, $data);

        return response()->json([
            'success' => true,
            'message' => 'İcazələr uğurla təyin edildi',
        ]);
    }
}
