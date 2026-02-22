<?php

namespace App\Http\Controllers;

use App\Http\Requests\Permission\CreateRequest;
use App\Http\Requests\Permission\EditRequest;
use App\Http\Resources\PermissionResource;
use App\Repositories\Interfaces\PermissionInterface;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    protected $permissionRepository;
    public function __construct(
        PermissionInterface $permissionRepository
    ) {
        $this->permissionRepository = $permissionRepository;
        $this->middleware('permission:Permission.List')->only(['index', 'filter', 'show', 'export']);
        $this->middleware('permission:Permission.Create')->only(['store']);
        $this->middleware('permission:Permission.Edit')->only(['update']);
        $this->middleware('permission:Permission.Delete')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $data = $this->permissionRepository->filter($request->all());
        $permissions = PermissionResource::collection($data);
        return view('pages.permissions.index', compact('permissions'));
    }

    public function show($id)
    {
        $data = $this->permissionRepository->getById($id);
        $permission = new PermissionResource($data);
        return response()->json([
            'success' => true,
            'data' => $permission,
        ]);
    }

    public function store(CreateRequest $request)
    {
        $data = $request->validated();
        $response = $this->permissionRepository->create($data);
        return response()->json($response);
    }

    public function update(int $id, EditRequest $request)
    {
        $permission = $this->permissionRepository->getById($id);
        $data = $request->validated();
        $response = $this->permissionRepository->update($permission, $data);
        return response()->json($response);
    }

    public function destroy(int $id)
    {
        $permission = $this->permissionRepository->getById($id);
        $response  = $this->permissionRepository->hardDelete($permission);
        return response()->json($response);
    }

    public function filter(Request $request)
    {
        $data = $this->permissionRepository->filter($request->all());
        $permissions = PermissionResource::collection($data);
        $view = view('pages.permissions.partials.filter', compact('permissions'))->render();
        return response()->json([
            'success' => true,
            'view' => $view,
        ]);
    }

    public function export(Request $request)
    {
        return $this->permissionRepository->export($request->all());
    }
}
