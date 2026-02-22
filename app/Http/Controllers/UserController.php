<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\CreateRequest;
use App\Http\Requests\User\EditRequest;
use App\Http\Resources\RoleResource;
use App\Http\Resources\UserResource;
use App\Repositories\Interfaces\RoleInterface;
use App\Repositories\Interfaces\UserInterface;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected $userRepository;
    protected $roleRepository;
    public function __construct(
        UserInterface $userRepository,
        RoleInterface $roleRepository,
    ) {
        $this->userRepository = $userRepository;
        $this->roleRepository = $roleRepository;
        $this->middleware('permission:User.List')->only(['index', 'filter', 'show', 'export']);
        $this->middleware('permission:User.Create')->only(['store']);
        $this->middleware('permission:User.Edit')->only(['update']);
        $this->middleware('permission:User.Delete')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $data = $this->userRepository->filter($request->all());
        $users = UserResource::collection($data);
        $roles = RoleResource::collection($this->roleRepository->all());
        return view('pages.users.index', compact('users', 'roles'));
    }

    public function show($id)
    {
        $data = $this->userRepository->getById($id);
        $user = new UserResource($data);
        return response()->json([
            'success' => true,
            'data' => $user,
        ]);
    }

    public function store(CreateRequest $request)
    {
        $data = $request->validated();
        $response = $this->userRepository->create($data);
        return response()->json($response);
    }

    public function update(int $id, EditRequest $request)
    {
        $user = $this->userRepository->getById($id);
        $data = $request->validated();
        $response = $this->userRepository->update($user, $data);
        return response()->json($response);
    }

    public function destroy(int $id)
    {
        $user = $this->userRepository->getById($id);
        $response  = $this->userRepository->hardDelete($user);
        return response()->json($response);
    }

    public function filter(Request $request)
    {
        $data = $this->userRepository->filter($request->all());
        $users = UserResource::collection($data);
        $view = view('pages.users.partials.filter', compact('users'))->render();
        return response()->json([
            'success' => true,
            'view' => $view,
        ]);
    }

    public function export(Request $request)
    {
        return $this->userRepository->export($request->all());
    }
}
