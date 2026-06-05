<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use App\Services\RoleService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    protected $userService;
    protected $roleService;

    public function __construct(UserService $userService, RoleService $roleService)
    {
        $this->userService = $userService;
        $this->roleService = $roleService;
    }

    public function impersonate($id)
    {
        $user = $this->userService->getUserById($id);
        
        // Prevent impersonating self or if not authorized
        if (auth()->id() == $user->id || !auth()->user()->hasRole('Admin')) {
            return redirect()->back()->with('error', 'Anda tidak diizinkan melakukan ini');
        }

        // Store original user ID in session
        session()->put('impersonate', auth()->id());
        
        // Login as the user
        auth()->login($user);

        return redirect()->route('dashboard')->with('success', 'Sekarang Anda masuk sebagai ' . $user->name);
    }

    public function stopImpersonate()
    {
        if (!session()->has('impersonate')) {
            return redirect()->route('dashboard');
        }

        $originalUserId = session()->get('impersonate');
        $user = $this->userService->getUserById($originalUserId);

        auth()->login($user);
        session()->forget('impersonate');

        return redirect()->route('users.index')->with('success', 'Kembali ke akun admin');
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $users = $this->userService->getAllUsers();
            return DataTables::of($users)
                ->addIndexColumn()
                ->addColumn('roles', function ($row) {
                    $badges = '';
                    foreach ($row->getRoleNames() as $role) {
                        $badges .= '<span class="badge bg-soft-primary text-primary me-1">' . $role . '</span>';
                    }
                    return $badges ?: '<span class="text-muted">Tidak ada role</span>';
                })
                ->addColumn('action', function ($row) {
                    // Filter based on permissions
                    $canEdit = auth()->user()->can('user-edit');
                    $canDelete = auth()->user()->can('user-delete');
                    $isImpersonating = session()->has('impersonate');
                    
                    $html = '<div class="dropdown">
                                <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="mdi mdi-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">';
                    
                    if (!$isImpersonating && auth()->id() != $row->id && auth()->user()->hasRole('Admin')) {
                        $html .= '<li><a class="dropdown-item" href="' . route('users.impersonate', $row->id) . '"><i class="mdi mdi-account-switch font-size-16 text-info me-1"></i> Impersonate</a></li>';
                        $html .= '<li><hr class="dropdown-divider"></li>';
                    }

                    if ($canEdit) {
                        $html .= '<li><a class="dropdown-item editUser" href="javascript:void(0);" data-id="' . $row->id . '"><i class="mdi mdi-pencil font-size-16 text-success me-1"></i> Ubah</a></li>';
                    }
                    if ($canDelete) {
                        $html .= '<li><a class="dropdown-item deleteUser" href="javascript:void(0);" data-id="' . $row->id . '"><i class="mdi mdi-trash-can font-size-16 text-danger me-1"></i> Hapus</a></li>';
                    }
                    
                    $html .= '</ul></div>';
                    return $html;
                })
                ->rawColumns(['action', 'roles'])
                ->make(true);
        }

        $roles = $this->roleService->getAllRoles();
        return view('users.index', compact('roles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'roles' => 'nullable|array',
        ]);

        $this->userService->createUser($data);

        return response()->json(['success' => 'User created successfully']);
    }

    public function edit($id)
    {
        $user = $this->userService->getUserById($id);
        $roles = $this->roleService->getAllRoles();
        $userRoles = $user->roles->pluck('name')->toArray();
        return response()->json([
            'user' => $user,
            'userRoles' => $userRoles
        ]);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:6',
            'roles' => 'nullable|array',
        ]);

        $this->userService->updateUser($id, $data);

        return response()->json(['success' => 'User updated successfully']);
    }

    public function destroy($id)
    {
        $this->userService->deleteUser($id);
        return response()->json(['success' => 'User deleted successfully']);
    }
}
