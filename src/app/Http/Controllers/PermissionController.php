<?php

namespace App\Http\Controllers;

use App\Services\PermissionService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PermissionController extends Controller
{
    protected $permissionService;

    public function __construct(PermissionService $permissionService)
    {
        $this->permissionService = $permissionService;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $permissions = $this->permissionService->getAllPermissions();
            return DataTables::of($permissions)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $canEdit = auth()->user()->can('permission-edit');
                    $canDelete = auth()->user()->can('permission-delete');

                    if (!$canEdit && !$canDelete) {
                        return '<span class="badge bg-soft-secondary text-secondary">No Action</span>';
                    }

                    $html = '<div class="dropdown">
                                <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="mdi mdi-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">';

                    if ($canEdit) {
                        $html .= '<li><a class="dropdown-item editPermission" href="javascript:void(0);" data-id="' . $row->id . '"><i class="mdi mdi-pencil font-size-16 text-success me-1"></i> Edit</a></li>';
                    }
                    if ($canDelete) {
                        $html .= '<li><a class="dropdown-item deletePermission" href="javascript:void(0);" data-id="' . $row->id . '"><i class="mdi mdi-trash-can font-size-16 text-danger me-1"></i> Delete</a></li>';
                    }

                    $html .= '</ul></div>';
                    return $html;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('permissions.index');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|unique:permissions,name',
        ]);

        $this->permissionService->createPermission($data);

        return response()->json(['success' => 'Permission created successfully']);
    }

    public function edit($id)
    {
        $permission = $this->permissionService->getPermissionById($id);
        return response()->json($permission);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|unique:permissions,name,' . $id,
        ]);

        $this->permissionService->updatePermission($id, $data);

        return response()->json(['success' => 'Permission updated successfully']);
    }

    public function destroy($id)
    {
        $this->permissionService->deletePermission($id);
        return response()->json(['success' => 'Permission deleted successfully']);
    }
}
