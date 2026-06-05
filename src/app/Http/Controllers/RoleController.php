<?php

namespace App\Http\Controllers;

use App\Services\RoleService;
use App\Services\PermissionService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class RoleController extends Controller
{
    protected $roleService;
    protected $permissionService;

    public function __construct(RoleService $roleService, PermissionService $permissionService)
    {
        $this->roleService = $roleService;
        $this->permissionService = $permissionService;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $roles = $this->roleService->getAllRoles();
            return DataTables::of($roles)
                ->addIndexColumn()
                ->addColumn('permissions', function ($row) {
                    $badges = '';
                    foreach ($row->permissions as $permission) {
                        $badges .= '<span class="badge bg-soft-info text-info me-1 mb-1">' . $permission->name . '</span>';
                    }
                    return '<div style="max-width: 300px; white-space: normal;">' . ($badges ?: '<span class="text-muted">Tidak ada izin</span>') . '</div>';
                })
                ->addColumn('action', function ($row) {
                    $canEdit = auth()->user()->can('role-edit');
                    $canDelete = auth()->user()->can('role-delete');

                    if (!$canEdit && !$canDelete) {
                        return '<span class="badge bg-soft-secondary text-secondary">No Action</span>';
                    }

                    $html = '<div class="dropdown">
                                <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="mdi mdi-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">';

                    if ($canEdit) {
                        $html .= '<li><a class="dropdown-item editRole" href="javascript:void(0);" data-id="' . $row->id . '"><i class="mdi mdi-pencil font-size-16 text-success me-1"></i> Ubah</a></li>';
                    }
                    if ($canDelete) {
                        $html .= '<li><a class="dropdown-item deleteRole" href="javascript:void(0);" data-id="' . $row->id . '"><i class="mdi mdi-trash-can font-size-16 text-danger me-1"></i> Hapus</a></li>';
                    }

                    $html .= '</ul></div>';
                    return $html;
                })
                ->rawColumns(['action', 'permissions'])
                ->make(true);
        }

        $permissions = $this->permissionService->getAllPermissions();
        return view('roles.index', compact('permissions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|unique:roles,name',
            'permissions' => 'nullable|array',
        ]);

        $this->roleService->createRole($data);

        return response()->json(['success' => 'Role created successfully']);
    }

    public function edit($id)
    {
        $role = $this->roleService->getRoleById($id);
        $rolePermissions = $role->permissions->pluck('name')->toArray();
        return response()->json([
            'role' => $role,
            'rolePermissions' => $rolePermissions
        ]);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|unique:roles,name,' . $id,
            'permissions' => 'nullable|array',
        ]);

        $this->roleService->updateRole($id, $data);

        return response()->json(['success' => 'Role updated successfully']);
    }

    public function destroy($id)
    {
        $this->roleService->deleteRole($id);
        return response()->json(['success' => 'Role deleted successfully']);
    }
}
